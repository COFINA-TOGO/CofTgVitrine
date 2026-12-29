<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import api from '@/utils/api'
import { displayName } from '@/composables/useCatalog'

const services = ref<any[]>([])

onMounted(async () => {
  try {
    const response = await api.get('/services?with_service_product=true')
    services.value = response.data.data || response.data
  } catch (error) {
    console.error('Erreur du chargement des produits', error)
  }
})

const groups = computed(() =>
  services.value
    .filter(s => s.type === 'pack')
    .sort((a, b) => b.id - a.id)
    .map(s => ({
      id: s.id,
      name: s.name,
      to: `/services/${/entreprise/i.test(s.name) ? 'entreprises' : 'particuliers'}/packs`,
      products: s.service_product || [],
    })),
)
</script>

<template>
  <section v-if="groups.length" class="px-4 lg:px-10 py-12 lg:py-16">
    <div class="flex flex-wrap items-baseline justify-between gap-2 mb-8">
      <h2 class="text-2xl lg:text-3xl font-bold text-gray-900">Nos produits</h2>
      <RouterLink to="/services" class="text-primary font-semibold text-sm hover:underline">Tous les produits et services</RouterLink>
    </div>
    <div class="grid lg:grid-cols-2 gap-10">
      <div v-for="group in groups" :key="group.id">
        <h3 class="font-bold text-secondary mb-3">Packs {{ group.name }}</h3>
        <ul class="grid grid-cols-2 sm:grid-cols-4 gap-3">
          <li v-for="product in group.products" :key="product.id">
            <RouterLink :to="`${group.to}?produit=${product.id}`" class="h-full min-h-28 flex flex-col justify-between border border-gray-200 border-t-4 border-t-primary rounded-md p-4 hover:bg-gray-50">
              <span class="font-bold text-gray-900">{{ displayName(product.name) }}</span>
              <span class="mt-4 text-xs font-semibold text-primary">En savoir plus</span>
            </RouterLink>
          </li>
        </ul>
      </div>
    </div>
  </section>
</template>
