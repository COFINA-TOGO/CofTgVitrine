<script setup lang="ts">
// Tous les produits d'un profil sur une seule page ; la catégorie de l'URL sert de filtre.
import { computed, nextTick, onMounted, watch } from 'vue'
import { useRoute } from 'vue-router'
import { ArrowRight, Check, User, Building2 } from 'lucide-vue-next'
import {
  useCatalog, audiences, categories, advantageLines, displayName,
  type AudienceSlug, type CategorySlug,
} from '@/composables/useCatalog'
import heroParticuliers from '../../assets/images/photos/accueil-client.jpg'
import heroEntreprises from '../../assets/images/photos/commercante.jpg'

const route = useRoute()
const { loading, load, productsFor, categoriesFor } = useCatalog()

const audience = computed(() => (route.params.audience as AudienceSlug) || 'particuliers')
const category = computed(() => (route.params.category as CategorySlug) || null)
const audienceInfo = computed(() => audiences[audience.value])

const availableCategories = computed(() => categoriesFor(audience.value))
const sections = computed(() =>
  availableCategories.value
    .filter(c => !category.value || c === category.value)
    .map(slug => ({ slug, ...categories[slug], products: productsFor(audience.value, slug) })),
)
const heroImage = computed(() => (audience.value === 'entreprises' ? heroEntreprises : heroParticuliers))

const otherAudiences = [
  { slug: 'particuliers', label: audiences.particuliers.label, icon: User },
  { slug: 'entreprises', label: audiences.entreprises.label, icon: Building2 },
]

// Arrivée depuis l'accueil (?produit=12) : on montre directement le produit choisi
const showProduct = async () => {
  await load()
  await nextTick()
  if (route.query.produit) document.getElementById(`produit-${route.query.produit}`)?.scrollIntoView({ block: 'center' })
}
watch(() => route.fullPath, showProduct)
onMounted(showProduct)
</script>

<template>
  <main class="min-h-screen bg-gray-50">

    <!-- Hero -->
    <section class="relative h-48 md:h-64 flex items-end overflow-hidden">
      <img :src="heroImage" alt="" class="absolute inset-0 w-full h-full object-cover" :class="audience === 'entreprises' ? 'object-[center_10%]' : 'object-[center_22%]'" />
      <div class="absolute inset-0 bg-linear-to-r from-black/80 via-black/50 to-transparent" />
      <div class="relative z-10 w-full px-6 lg:px-10 pb-8">
        <h1 class="text-3xl md:text-5xl font-bold text-white leading-tight">Nos produits</h1>
        <p class="text-white/90 mt-2 max-w-xl">{{ audienceInfo.tagline }}</p>
      </div>
    </section>

    <!-- Profil puis filtre par famille -->
    <section class="bg-white border-b border-gray-200">
      <div class="px-6 lg:px-10 flex gap-2 overflow-x-auto">
        <RouterLink
          v-for="a in otherAudiences"
          :key="a.slug"
          :to="{ name: 'products-audience', params: { audience: a.slug } }"
          class="flex items-center gap-2 px-4 py-4 font-bold whitespace-nowrap border-b-4"
          :class="audience === a.slug ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-900'"
        >
          <component :is="a.icon" :size="18" /> {{ a.label }}
        </RouterLink>
      </div>
      <div class="px-6 lg:px-10 py-3 flex flex-wrap gap-2 border-t border-gray-100">
        <RouterLink
          :to="{ name: 'products-audience', params: { audience } }"
          class="px-4 py-2 rounded-full text-sm font-bold border"
          :class="!category ? 'bg-primary border-primary text-white' : 'border-gray-300 text-gray-700'"
        >Tout voir</RouterLink>
        <RouterLink
          v-for="slug in availableCategories"
          :key="slug"
          :to="{ name: 'products-category', params: { audience, category: slug } }"
          class="px-4 py-2 rounded-full text-sm font-bold border"
          :class="category === slug ? 'bg-primary border-primary text-white' : 'border-gray-300 text-gray-700'"
        >{{ categories[slug].label }}</RouterLink>
      </div>
    </section>

    <div class="px-6 lg:px-10 py-8 space-y-10">
      <div v-if="loading" class="flex justify-center py-20">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary"></div>
      </div>
      <p v-else-if="!sections.length" class="text-gray-500 py-16">Aucune offre disponible pour le moment.</p>

      <section v-for="section in sections" v-else :key="section.slug">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ section.label }}</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-5">
          <article
            v-for="product in section.products"
            :id="`produit-${product.id}`"
            :key="product.id"
            class="bg-white rounded-lg border border-gray-200 border-t-4 border-t-primary p-5 flex flex-col"
            :class="{ 'ring-2 ring-primary': String(product.id) === route.query.produit }"
          >
            <h3 class="text-lg font-bold text-gray-900 mb-3">{{ displayName(product.name) }}</h3>
            <ul class="space-y-2 mb-5 flex-1">
              <li v-for="line in advantageLines(product, section.slug)" :key="line" class="flex items-start gap-2 text-gray-700 text-sm">
                <Check :size="16" class="text-primary shrink-0 mt-0.5" /> {{ line }}
              </li>
            </ul>
            <RouterLink
              :to="section.slug === 'credits' ? '/simulateurs' : { name: 'pack-form2', query: { produit: product.id } }"
              class="block text-center px-6 py-3 rounded-lg text-sm font-bold bg-primary text-white hover:bg-secondary"
            >{{ section.slug === 'credits' ? 'Simuler mon crédit' : 'Pré-souscrire' }}</RouterLink>
            <RouterLink to="/contact#contact-form" class="block text-center mt-2 px-6 py-2 rounded-lg text-sm font-bold text-primary hover:bg-red-50">Être rappelé.e</RouterLink>
          </article>
        </div>
      </section>
    </div>

    <!-- Bandeau Devenir client -->
    <section class="bg-primary">
      <div class="mx-0 w-full lg:px-10! px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="text-center md:text-left">
          <h2 class="text-white text-2xl md:text-3xl font-bold">Besoin d'aide pour choisir ?</h2>
          <p class="text-white/90 mt-1">Nos chargé.e.s d’affaires vous orientent vers l'offre la plus adaptée à votre projet.</p>
        </div>
        <RouterLink
          to="/contact#map"
          class="inline-flex items-center gap-2 bg-white text-primary px-8 py-3.5 rounded-full font-bold hover:bg-gray-100 transition-all shadow-lg whitespace-nowrap"
        >
          Trouver une agence <ArrowRight :size="18" />
        </RouterLink>
      </div>
    </section>
  </main>
</template>
