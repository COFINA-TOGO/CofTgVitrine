import api from './api'

// Envoi d'un fichier par morceaux : chaque requête reste sous la limite de taille
// du serveur web (erreur 413 « Request Entity Too Large » au-delà de 1 Mo par défaut).
// Retourne l'identifiant d'upload à transmettre à la ressource (ex. slide_upload_id).

export const CHUNK_SIZE = 512 * 1024
const MAX_RETRIES = 3

const errorMessage = (error: unknown, fallback: string) => {
  const data = (error as { response?: { data?: { errors?: Record<string, string> } } })?.response?.data
  const first = data?.errors && Object.values(data.errors)[0]
  return first || fallback
}

const withRetry = async <T>(task: () => Promise<T>): Promise<T> => {
  let lastError: unknown
  for (let attempt = 0; attempt < MAX_RETRIES; attempt++) {
    try {
      return await task()
    } catch (error) {
      lastError = error
      // Erreur de validation : inutile de réessayer
      const status = (error as { response?: { status?: number } })?.response?.status
      if (status && status >= 400 && status < 500) break
      await new Promise(resolve => setTimeout(resolve, 500 * (attempt + 1)))
    }
  }
  throw lastError
}

export async function uploadInChunks(file: File, onProgress?: (percent: number) => void): Promise<string> {
  let uploadId: string
  try {
    const start = await api.post('/chunked-uploads', {
      filename: file.name,
      size: file.size,
      chunk_size: CHUNK_SIZE,
    })
    uploadId = start.data.data.upload_id
  } catch (error) {
    throw new Error(errorMessage(error, 'Impossible de démarrer l’envoi du fichier.'))
  }

  const totalChunks = Math.ceil(file.size / CHUNK_SIZE)
  try {
    for (let index = 0; index < totalChunks; index++) {
      const chunk = file.slice(index * CHUNK_SIZE, (index + 1) * CHUNK_SIZE)
      const form = new FormData()
      form.append('index', String(index))
      form.append('chunk', chunk, `${file.name}.part${index}`)
      await withRetry(() => api.post(`/chunked-uploads/${uploadId}/chunks`, form))
      onProgress?.(Math.round(((index + 1) / totalChunks) * 100))
    }
    await withRetry(() => api.post(`/chunked-uploads/${uploadId}/complete`))
  } catch (error) {
    api.delete(`/chunked-uploads/${uploadId}`).catch(() => {})
    throw new Error(errorMessage(error, 'L’envoi du fichier a échoué. Vérifiez votre connexion et réessayez.'))
  }

  return uploadId
}
