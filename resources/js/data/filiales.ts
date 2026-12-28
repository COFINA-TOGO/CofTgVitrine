import logoCsf from '../assets/filiale-csf.png'
import logoFerili from '../assets/filiale-ferili.png'
import logoFinelle from '../assets/filiale-finelle.png'
import logoLogilis from '../assets/filiale-logilis.png'

// Entités du groupe COFINA, classées par ordre alphabétique.
// `flag` : drapeau rond ; `logo` : logo de marque affiché en entier ; `label` : initiales de secours.
export const filiales: { name: string; url: string; flag?: string; logo?: string; label?: string }[] = [
  { name: 'COFINA Burkina', flag: 'https://flagcdn.com/w80/bf.png', url: 'https://www.cofinaburkina.com' },
  { name: 'COFINA Congo', flag: 'https://flagcdn.com/w80/cg.png', url: 'https://www.cofinacongo.com' },
  { name: 'COFINA Côte d\'Ivoire', flag: 'https://flagcdn.com/w80/ci.png', url: 'https://www.cofinacotedivoire.com' },
  { name: 'COFINA Gabon', flag: 'https://flagcdn.com/w80/ga.png', url: 'https://www.cofinagabon.com' },
  { name: 'COFINA Guinée', flag: 'https://flagcdn.com/w80/gn.png', url: 'https://www.cofinaguinee.com' },
  { name: 'COFINA Mali', flag: 'https://flagcdn.com/w80/ml.png', url: 'https://www.cofinamali.com' },
  { name: 'COFINA Sénégal', flag: 'https://flagcdn.com/w80/sn.png', url: 'https://www.cofinasenegal.com' },
  { name: 'COFINA Togo', flag: 'https://flagcdn.com/w80/tg.png', url: 'https://www.cofinatogo.com' },
  { name: 'CSF – COFINA Services France', logo: logoCsf, label: 'CSF', url: 'https://www.cofinaservicesfrance.com/' },
  { name: 'FERILI', logo: logoFerili, label: 'FE', url: 'https://www.groupeferili.com/' },
  { name: 'FIN\'Elle', logo: logoFinelle, label: 'FI', url: 'https://www.fin-elle.com/' },
  { name: 'LOGILIS', logo: logoLogilis, label: 'LO', url: 'https://www.logilis-ci.com/' },
]

