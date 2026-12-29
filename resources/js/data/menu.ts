// Menu principal, sur le modèle des filiales Côte d'Ivoire et Sénégal.
export type MenuLink = { label: string; to: string }
export type MenuItem = {
  label: string
  to?: string
  children?: MenuLink[]
  columns?: { title: string; to: string; links: MenuLink[] }[]
}

// L'Espace Premium est destiné à un sous-domaine réservé aux clients concernés.
export const PREMIUM_URL: string = import.meta.env.VITE_PREMIUM_URL || '/premium'

const offres = (audience: 'particuliers' | 'entreprises'): MenuLink[] => [
  { label: 'Packs', to: `/services/${audience}/packs` },
  { label: 'Épargne', to: `/services/${audience}/epargne` },
  { label: 'Crédits', to: `/services/${audience}/credits` },
]

export const menu: MenuItem[] = [
  { label: 'Accueil', to: '/' },
  {
    label: 'Nous connaître',
    to: '/a-propos',
    children: [
      { label: 'Qui sommes-nous', to: '/a-propos' },
      { label: 'Comité de direction', to: '/a-propos#codir' },
      { label: 'Vision et mission', to: '/a-propos#vision' },
      { label: 'Nos valeurs', to: '/a-propos#valeurs' },
      { label: 'Notre histoire', to: '/a-propos#histoire' },
      { label: 'Nos engagements', to: '/a-propos#engagements' },
    ],
  },
  {
    label: 'Nos produits',
    to: '/services',
    columns: [
      { title: 'Particuliers', to: '/services/particuliers', links: offres('particuliers') },
      { title: 'Entreprises et PME', to: '/services/entreprises', links: offres('entreprises') },
    ],
  },
  { label: 'Marchés financiers', to: '/marche-financier' },
  { label: 'SPI-PI', to: '/pi' },
  {
    label: 'Simulateurs',
    children: [
      { label: 'Simulateur de crédit', to: '/simulateurs' },
      { label: 'Simulateur de DAT', to: '/simulateurs-dat' },
      { label: 'Convertisseur de devise', to: '/simulateurs-convertisseur-devise' },
    ],
  },
  { label: 'Actualités', to: '/actualites' },
  {
    label: 'Nous rejoindre',
    to: '/carrieres',
    children: [
      { label: 'Nos offres d’emploi', to: '/carrieres' },
      { label: 'Candidature spontanée', to: '/carrieres?onglet=spontanee' },
    ],
  },
  { label: 'Notre réseau', to: '/a-propos#reseau' },
  { label: 'Contact', to: '/contact' },
]
