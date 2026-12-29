import { ref, computed } from 'vue'
import api from '@/utils/api'
import { Package, PiggyBank, HandCoins } from 'lucide-vue-next'

// Parcours « Nos Produits & Services » : Profil (particuliers / entreprises) > Catégorie > Produits.
// Aucun tarif n'est affiché (consigne DCOM Groupe).

export type AudienceSlug = 'particuliers' | 'entreprises'
export type CategorySlug = 'packs' | 'epargne' | 'credits'

export const audiences: Record<AudienceSlug, { label: string; customerType: string; tagline: string }> = {
  particuliers: {
    label: 'Particuliers',
    customerType: 'particulier',
    tagline: 'Des solutions pour gérer votre argent, épargner et financer vos projets personnels.',
  },
  entreprises: {
    label: 'Entreprises & PME',
    customerType: 'entreprise',
    tagline: 'Des offres pour accompagner le développement de votre activité, de la TPE à la PME.',
  },
}

export const categories: Record<CategorySlug, { label: string; icon: unknown; description: (a: string) => string }> = {
  packs: {
    label: 'Packs',
    icon: Package,
    description: a => `Découvrez nos packs pour les ${a.toLowerCase()}.`,
  },
  epargne: {
    label: 'Épargne',
    icon: PiggyBank,
    description: a => `Découvrez nos solutions d’épargne pour les ${a.toLowerCase()}.`,
  },
  credits: {
    label: 'Crédits',
    icon: HandCoins,
    description: a => `Découvrez nos offres de crédit pour les ${a.toLowerCase()}.`,
  },
}

export interface CatalogProduct {
  id: number
  name: string
  advantage: string
  section?: string
  service_id: number
}

interface CatalogService {
  id: number
  name: string
  description: string
  customer_type: string | null
  type: 'pack' | 'financial_solution'
  service_product?: CatalogProduct[]
}

export const categoryOfService = (service: CatalogService): CategorySlug => {
  if (service.type === 'pack') return 'packs'
  const name = service.name.toLowerCase()
  if (name.includes('crédit') || name.includes('credit')) return 'credits'
  return 'epargne'
}

// Découpe le champ « advantage » (lignes ou liste séparée par virgules) en puces lisibles
export const advantageLines = (product: CatalogProduct, category: CategorySlug): string[] => {
  const raw = (product.advantage || '').trim()
  if (!raw) return []
  const separator = raw.includes('\n') ? /\n+/ : category === 'credits' ? /\n+/ : /,/
  return raw.split(separator).map(l => l.trim()).filter(Boolean)
}

// Nettoie un nom saisi en majuscules (« PLAN EPARGNE  WOEZON » → « Plan Epargne Woezon »)
export const displayName = (name: string) => {
  const clean = name.replace(/\s+/g, ' ').trim()
  if (clean !== clean.toUpperCase()) return clean
  return clean.toLowerCase().replace(/(^|\s|')\S/g, c => c.toUpperCase())
}

const services = ref<CatalogService[]>([])
const loading = ref(false)
let loaded: Promise<void> | null = null

export function useCatalog() {
  const load = () => {
    if (!loaded) {
      loading.value = true
      loaded = api
        .get('/services?with_service_product=true')
        .then(response => {
          services.value = response.data.data || response.data
        })
        .catch(error => {
          console.error('Erreur lors du chargement des produits', error)
          loaded = null
        })
        .finally(() => {
          loading.value = false
        })
    }
    return loaded
  }

  const productsFor = (audience: AudienceSlug, category: CategorySlug, withPremium = false) =>
    services.value
      .filter(s => s.customer_type === audiences[audience].customerType && categoryOfService(s) === category)
      .flatMap(s => (s.service_product || []).filter(p => withPremium || p.section !== 'premium'))

  const categoriesFor = (audience: AudienceSlug) =>
    (Object.keys(categories) as CategorySlug[]).filter(c => productsFor(audience, c).length > 0)

  return {
    loading: computed(() => loading.value),
    load,
    productsFor,
    categoriesFor,
  }
}
