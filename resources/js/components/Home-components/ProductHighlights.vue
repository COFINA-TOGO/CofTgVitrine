<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { useCatalog, categories, displayName, type AudienceSlug, type CategorySlug } from '@/composables/useCatalog'

const { load, productsFor } = useCatalog()
onMounted(load)

const tabs = Object.keys(categories) as CategorySlug[]
const active = ref<CategorySlug>('packs')

const columns: { audience: AudienceSlug; label: string }[] = [
  { audience: 'particuliers', label: 'Particulier' },
  { audience: 'entreprises', label: 'Entreprise' },
]

const groups = computed(() =>
  columns
    .map(c => ({ ...c, products: productsFor(c.audience, active.value, true) }))
    .filter(g => g.products.length),
)

const hasProducts = computed(() =>
  tabs.some(t => columns.some(c => productsFor(c.audience, t).length)),
)
</script>

<template>
  <section v-if="hasProducts" class="px-4 lg:px-10 py-12 lg:py-16">
    <div class="flex flex-wrap items-baseline justify-between gap-2 mb-6">
      <h2 class="text-2xl lg:text-3xl font-bold text-gray-900">Nos produits</h2>
      <RouterLink to="/services" class="text-primary font-semibold text-sm hover:underline">Tous les produits et services</RouterLink>
    </div>

    <div role="tablist" aria-label="Familles de produits" class="flex gap-2 overflow-x-auto border-b border-gray-200 mb-8">
      <button
        v-for="tab in tabs"
        :key="tab"
        type="button"
        role="tab"
        :aria-selected="active === tab"
        class="flex items-center gap-2 px-5 py-3 text-base font-bold whitespace-nowrap border-b-4 -mb-px cursor-pointer transition-colors"
        :class="active === tab ? 'border-primary text-primary' : 'border-transparent text-gray-500 hover:text-gray-900'"
        @click="active = tab"
      >
        <component :is="categories[tab].icon" :size="18" /> {{ categories[tab].label }}
      </button>
    </div>

    <div role="tabpanel" class="grid gap-10" :class="{ 'lg:grid-cols-2': groups.length > 1 }">
      <div v-for="group in groups" :key="group.audience">
        <h3 class="font-bold text-secondary mb-3">{{ categories[active].label }} {{ group.label }}</h3>
        <ul class="grid grid-cols-2 gap-3" :class="active === 'packs' ? 'sm:grid-cols-4' : 'sm:grid-cols-3 lg:grid-cols-2 xl:grid-cols-3'">
          <li v-for="product in group.products" :key="product.id">
            <RouterLink :to="`/services/${group.audience}/${active}`" class="h-full min-h-28 flex flex-col justify-between border border-gray-200 border-t-4 border-t-primary rounded-md p-4 hover:bg-gray-50">
              <span class="font-bold text-gray-900 break-words">{{ displayName(product.name) }}</span>
              <span class="mt-4 text-xs font-semibold text-primary">En savoir plus</span>
            </RouterLink>
          </li>
        </ul>
      </div>
    </div>
  </section>
</template>
