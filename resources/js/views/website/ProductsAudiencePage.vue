<script setup lang="ts">
import { computed, onMounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ArrowRight, Check, User, Building2 } from 'lucide-vue-next'
import ScrollReveal from '@/components/ScrollReveal.vue'
import {
  useCatalog, audiences, categories, advantageLines, displayName,
  type AudienceSlug, type CategorySlug,
} from '@/composables/useCatalog'
import heroParticuliers from '../../assets/images/dcom/terrain-commercante-pagnes.jpg'
import heroEntreprises from '../../assets/images/dcom/terrain-quincaillerie.jpg'

const route = useRoute()
const router = useRouter()
const { loading, load, productsFor, categoriesFor } = useCatalog()

const audience = computed(() => route.params.audience as AudienceSlug)
const category = computed(() => (route.params.category as CategorySlug) || null)
const audienceInfo = computed(() => audiences[audience.value])
const categoryInfo = computed(() => (category.value ? categories[category.value] : null))

const availableCategories = computed(() => categoriesFor(audience.value))
const products = computed(() => (category.value ? productsFor(audience.value, category.value) : []))
const heroImage = computed(() => (audience.value === 'entreprises' ? heroEntreprises : heroParticuliers))

const otherAudiences = [
  { slug: 'particuliers', label: audiences.particuliers.label, icon: User },
  { slug: 'entreprises', label: audiences.entreprises.label, icon: Building2 },
]

// Profil ou catégorie inconnus : retour à l'accueil de la rubrique
const guard = () => {
  if (!audiences[audience.value]) router.replace({ name: 'services' })
  else if (route.params.category && !categories[route.params.category as CategorySlug]) {
    router.replace({ name: 'products-audience', params: { audience: audience.value } })
  }
}
watch(() => route.fullPath, guard)
onMounted(() => {
  guard()
  load()
})
</script>

<template>
  <main v-if="audienceInfo" class="min-h-screen bg-gray-50">

    <!-- Hero -->
    <section class="relative h-64 md:h-80 flex items-end overflow-hidden">
      <img :src="heroImage" :alt="audienceInfo.label" class="absolute inset-0 w-full h-full object-cover" :class="audience === 'entreprises' ? 'object-[center_10%]' : 'object-[center_22%]'" />
      <div class="absolute inset-0 bg-linear-to-r from-black/80 via-black/50 to-transparent" />
      <div class="relative z-10 max-w-6xl mx-auto px-6 pb-10 w-full">
        <nav class="text-white/70 text-sm mb-2 flex flex-wrap gap-1">
          <RouterLink to="/" class="hover:text-white">Accueil</RouterLink> »
          <RouterLink :to="{ name: 'services' }" class="hover:text-white">Nos Produits &amp; Services</RouterLink> »
          <RouterLink
            v-if="categoryInfo"
            :to="{ name: 'products-audience', params: { audience } }"
            class="hover:text-white"
          >{{ audienceInfo.label }}</RouterLink>
          <span v-else class="text-white">{{ audienceInfo.label }}</span>
          <template v-if="categoryInfo"> » <span class="text-white">{{ categoryInfo.label }}</span></template>
        </nav>
        <h1 class="text-3xl md:text-5xl font-black text-white leading-tight">
          <template v-if="categoryInfo">{{ categoryInfo.label }} <span class="text-primary">{{ audienceInfo.label }}</span></template>
          <template v-else>Nos offres pour les <span class="text-primary">{{ audienceInfo.label }}</span></template>
        </h1>
      </div>
    </section>

    <!-- Bascule de profil -->
    <section class="bg-white border-b border-gray-100">
      <div class="max-w-6xl mx-auto px-6 flex gap-2 overflow-x-auto">
        <RouterLink
          v-for="a in otherAudiences"
          :key="a.slug"
          :to="{ name: 'products-audience', params: { audience: a.slug } }"
          class="flex items-center gap-2 px-5 py-4 text-sm font-bold whitespace-nowrap border-b-4 transition-colors"
          :class="audience === a.slug ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-900'"
        >
          <component :is="a.icon" :size="18" /> {{ a.label }}
        </RouterLink>
      </div>
    </section>

    <div class="max-w-6xl mx-auto px-6 py-10 md:py-14">
      <div v-if="loading" class="flex justify-center py-20">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary"></div>
      </div>

      <!-- ===== Niveau 1 : catégories ===== -->
      <template v-else-if="!categoryInfo">
        <p class="text-gray-700 text-base md:text-lg mb-8 md:whitespace-nowrap">{{ audienceInfo.tagline }}</p>

        <ScrollReveal
          v-if="availableCategories.length"
          :key="audience"
          :stagger="true"
          :stagger-delay="120"
          class="grid grid-cols-1 md:grid-cols-3 gap-6"
        >
          <RouterLink
            v-for="slug in availableCategories"
            :key="slug"
            :to="{ name: 'products-category', params: { audience, category: slug } }"
            class="group bg-white rounded-2xl shadow-md hover:shadow-2xl border-t-4 border-primary p-6 md:p-8 flex flex-col transition-all duration-300 hover:-translate-y-1"
          >
            <div class="w-14 h-14 rounded-xl bg-red-50 group-hover:bg-primary flex items-center justify-center mb-5 transition-colors">
              <component :is="categories[slug].icon" class="w-7 h-7 text-primary group-hover:text-white transition-colors" />
            </div>
            <h2 class="text-2xl font-black text-gray-900 mb-2">{{ categories[slug].label }}</h2>
            <p class="text-gray-600 text-base mb-2">{{ categories[slug].description(audienceInfo.label) }}</p>
            <p class="text-gray-400 text-sm mb-6 flex-1">
              {{ productsFor(audience, slug).length }} offre{{ productsFor(audience, slug).length > 1 ? 's' : '' }}
            </p>
            <span class="inline-flex items-center gap-2 text-primary font-bold">
              En savoir plus <ArrowRight :size="18" class="group-hover:translate-x-1 transition-transform" />
            </span>
          </RouterLink>
        </ScrollReveal>

        <p v-else class="text-center text-gray-500 py-16">Aucune offre disponible pour le moment.</p>
      </template>

      <!-- ===== Niveau 2 : produits d'une catégorie ===== -->
      <div v-else class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Menu des catégories -->
        <aside class="lg:col-span-1">
          <div class="bg-white rounded-2xl shadow-md p-3 lg:sticky lg:top-32 flex lg:flex-col gap-1 overflow-x-auto">
            <RouterLink
              v-for="slug in availableCategories"
              :key="slug"
              :to="{ name: 'products-category', params: { audience, category: slug } }"
              class="flex items-center gap-3 px-4 py-3 rounded-xl font-bold text-sm whitespace-nowrap transition-colors"
              :class="category === slug ? 'bg-primary text-white' : 'text-gray-700 hover:bg-gray-100'"
            >
              <component :is="categories[slug].icon" :size="18" /> {{ categories[slug].label }}
            </RouterLink>
          </div>
        </aside>

        <!-- Produits -->
        <div class="lg:col-span-3">
          <ScrollReveal
            v-if="products.length"
            :key="audience + category"
            :stagger="true"
            :stagger-delay="90"
            class="grid grid-cols-1 md:grid-cols-2 gap-6"
          >
            <article
              v-for="product in products"
              :key="product.id"
              class="bg-white rounded-2xl shadow-md hover:shadow-xl border border-gray-100 overflow-hidden flex flex-col transition-all duration-300 hover:-translate-y-1"
            >
              <div class="h-1.5 bg-primary" />
              <div class="p-6 flex flex-col flex-1">
                <p class="text-xs font-bold uppercase tracking-wider text-primary/70 mb-1">{{ categoryInfo.label.replace(/s$/, '') }}</p>
                <h2 class="text-xl font-black text-gray-900 mb-4">{{ displayName(product.name) }}</h2>

                <ul v-if="advantageLines(product, category!).length" class="space-y-2 mb-6 flex-1">
                  <li
                    v-for="line in advantageLines(product, category!)"
                    :key="line"
                    class="flex items-start gap-2 text-gray-700 text-sm"
                  >
                    <Check :size="16" class="text-primary shrink-0 mt-0.5" /> {{ line }}
                  </li>
                </ul>
                <div v-else class="flex-1" />

                <RouterLink
                  v-if="category === 'credits'"
                  to="/simulateurs"
                  class="block w-full text-center px-6 py-3 rounded-lg text-sm font-bold bg-primary text-white hover:bg-secondary transition-colors"
                >
                  Simuler mon crédit
                </RouterLink>
                <RouterLink
                  v-else
                  :to="{ name: 'pack-form2', query: { produit: product.id } }"
                  class="block w-full text-center px-6 py-3 rounded-lg text-sm font-bold bg-primary text-white hover:bg-secondary transition-colors"
                >
                  Pré-souscrire
                </RouterLink>
                <RouterLink
                  to="/contact#contact-form"
                  class="block w-full text-center mt-2 px-6 py-2.5 rounded-lg text-sm font-bold text-primary hover:bg-red-50 transition-colors"
                >
                  Être rappelé.e par un.e chargé.e d’affaires
                </RouterLink>
              </div>
            </article>
          </ScrollReveal>

          <p v-else class="text-center text-gray-500 py-16">Aucune offre disponible dans cette catégorie.</p>
        </div>
      </div>
    </div>

    <!-- Bandeau Devenir client -->
    <section class="bg-primary">
      <div class="max-w-6xl mx-auto px-6 py-10 flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="text-center md:text-left">
          <h2 class="text-white text-2xl md:text-3xl font-black">Besoin d'aide pour choisir ?</h2>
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
