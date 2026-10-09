// Contenus éditoriaux de la page d'accueil.
// ⚠️ Chiffres clés et FAQ à faire valider par le Marketing / la DCOM Groupe avant mise en production.

export interface KeyFigure {
  value: number
  prefix?: string
  suffix?: string
  // Année : affichée sans séparateur de milliers
  isYear?: boolean
  label: string
}

export const keyFigures: KeyFigure[] = [
  { value: 2020, isYear: true, label: 'Année d’implantation de COFINA au Togo' },
  { value: 4, label: 'Agences à Lomé pour vous accueillir' },
  { value: 10, label: 'Pays de présence du Groupe COFINA' },
  { value: 2014, isYear: true, label: 'Création du Groupe COFINA' },
]

export interface FaqItem {
  question: string
  answer: string
}

export const faqItems: FaqItem[] = [
  {
    question: 'Comment devenir client de COFINA Togo ?',
    answer:
      'Rendez-vous dans la rubrique « Nos Produits & Services », choisissez l’offre adaptée à votre profil (particulier ou entreprise) et effectuez votre pré-souscription en ligne. Un.e conseiller.ère vous recontacte pour finaliser l’ouverture de votre compte en agence.',
  },
  {
    question: 'Quels documents dois-je fournir pour ouvrir un compte ?',
    answer:
      'La liste des pièces dépend de votre profil (particulier, commerçant, entreprise, association). Contactez notre service client ou rendez-vous dans l’agence la plus proche pour obtenir la liste à jour.',
  },
  {
    question: 'Puis-je simuler mon crédit ou mon dépôt à terme avant de me déplacer ?',
    answer:
      'Oui. Nos simulateurs de crédit et de DAT sont disponibles gratuitement et sans engagement depuis le menu « Simulateurs & convertisseur ».',
  },
  {
    question: 'Qu’est-ce que l’application Cofina Mobile+ ?',
    answer:
      'Cofina Mobile+ est l’application qui vous permet de consulter vos comptes et d’effectuer vos opérations en toute sécurité, où que vous soyez. Elle est disponible sur Google Play et l’App Store.',
  },
  {
    question: 'Quels sont les horaires d’ouverture des agences ?',
    answer:
      'Nos agences vous accueillent du lundi au vendredi de 8h00 à 16h00 et le samedi de 9h00 à 12h00.',
  },
  {
    question: 'Comment joindre le service client ?',
    answer:
      'Par téléphone ou WhatsApp au +228 92 68 60 60, ou par e-mail à service-client.tg@cofinacorp.com.',
  },
]
