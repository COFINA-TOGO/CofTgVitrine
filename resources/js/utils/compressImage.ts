// Compresse une image dans le navigateur avant envoi, pour rester sous la limite
// de taille des requêtes du serveur web (erreur 413 sinon).

const MAX_BYTES = 900 * 1024
const MAX_WIDTH = 1920

const loadImage = (file: File): Promise<HTMLImageElement> =>
  new Promise((resolve, reject) => {
    const img = new Image()
    img.onload = () => resolve(img)
    img.onerror = reject
    img.src = URL.createObjectURL(file)
  })

const toBlob = (canvas: HTMLCanvasElement, quality: number): Promise<Blob | null> =>
  new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', quality))

export async function compressImage(file: File, maxBytes = MAX_BYTES, maxWidth = MAX_WIDTH): Promise<File> {
  if (!file.type.startsWith('image/') || file.type === 'image/svg+xml' || file.type === 'image/gif') return file

  const img = await loadImage(file)
  if (file.size <= maxBytes && img.naturalWidth <= maxWidth) return file

  let width = Math.min(img.naturalWidth, maxWidth)
  let quality = 0.85
  let blob: Blob | null = null

  // Réduit la qualité puis la largeur jusqu'à passer sous la limite
  for (let attempt = 0; attempt < 10; attempt++) {
    const canvas = document.createElement('canvas')
    canvas.width = width
    canvas.height = Math.round(img.naturalHeight * (width / img.naturalWidth))
    const ctx = canvas.getContext('2d')
    if (!ctx) return file
    ctx.fillStyle = '#ffffff' // fond blanc pour les PNG transparents (JPEG sans transparence)
    ctx.fillRect(0, 0, canvas.width, canvas.height)
    ctx.drawImage(img, 0, 0, canvas.width, canvas.height)

    blob = await toBlob(canvas, quality)
    if (blob && blob.size <= maxBytes) break
    if (quality > 0.6) quality -= 0.1
    else width = Math.round(width * 0.85)
  }

  URL.revokeObjectURL(img.src)
  if (!blob) return file
  const name = file.name.replace(/\.[^.]+$/, '') + '.jpg'
  return new File([blob], name, { type: 'image/jpeg' })
}
