// Comité de direction de COFINA Togo.
// ⚠️ Liste provisoire : noms, fonctions exactes et photos à fournir par la filiale.
// Photo : déposer le fichier dans public/images/codir/ puis renseigner `photo: '/images/codir/nom.jpg'`.
export interface CodirMember {
  role: string
  name?: string
  photo?: string
}

export const codir: CodirMember[] = [
  { role: 'Direction Générale' },
  { role: 'Direction Commerciale' },
  { role: 'Direction des Opérations' },
  { role: 'Direction Financière et Comptable' },
  { role: 'Direction des Risques' },
  { role: 'Direction du Capital Humain' },
]
