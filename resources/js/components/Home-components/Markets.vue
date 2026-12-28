<script setup lang="ts">
import { computed, onMounted, ref } from 'vue'
import { ArrowRight } from 'lucide-vue-next'
import api from '@/utils/api'

const brvm = ref<any>(null)

onMounted(async () => {
  try {
    const { data } = await api.get('/brvm/latest')
    // Pas de chiffres de secours sur l'accueil : mieux vaut un tiret qu'un cours inventé.
    if (data.success && !data.data.is_fallback) brvm.value = data.data
  } catch (error) {
    console.error('Erreur du chargement des cours BRVM', error)
  }
})

const nombre = (value: number, digits = 0) =>
  value.toLocaleString('fr-FR', { minimumFractionDigits: digits, maximumFractionDigits: digits })

const figures = computed(() => {
  const b = brvm.value
  return [
    { label: 'Indice BRVM Composite', value: b ? nombre(b.index, 2) : '–', change: b?.changePercent },
    { label: 'Capitalisation (milliards F CFA)', value: b ? nombre(b.market_cap / 1e9) : '–' },
    { label: 'Volume échangé (titres)', value: b ? nombre(b.volume) : '–' },
    { label: '1 euro (parité fixe)', value: '655,957 F CFA' },
  ]
})

const date = computed(() =>
  brvm.value?.updatedAt ? new Date(brvm.value.updatedAt).toLocaleDateString('fr-FR', { dateStyle: 'long' }) : '',
)
</script>

<template>
  <section class="bg-gray-900 text-white px-4 lg:px-10 py-12 lg:py-16">
    <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
      <div>
        <h2 class="text-2xl lg:text-3xl font-bold">Marchés financiers</h2>
        <p class="text-gray-400 text-sm mt-1">Bourse régionale des valeurs mobilières<span v-if="date">, cours au {{ date }}</span></p>
      </div>
      <RouterLink to="/marche-financier" class="inline-flex items-center gap-2 bg-primary rounded-full px-5 py-2.5 text-sm font-bold hover:bg-white hover:text-gray-900">
        Voir le marché <ArrowRight :size="16" />
      </RouterLink>
    </div>
    <dl class="grid grid-cols-2 lg:grid-cols-4 gap-px bg-white/15">
      <div v-for="figure in figures" :key="figure.label" class="bg-gray-900 py-5 pr-4" :class="'pl-0 even:pl-4 lg:pl-6 lg:first:pl-0'">
        <dt class="text-xs text-gray-400">{{ figure.label }}</dt>
        <dd class="mt-1 text-xl lg:text-3xl font-bold tabular-nums">
          {{ figure.value }}
          <span v-if="figure.change !== undefined" class="text-sm font-semibold" :class="figure.change < 0 ? 'text-red-400' : 'text-emerald-400'">
            {{ figure.change > 0 ? '+' : '' }}{{ nombre(figure.change, 2) }} %
          </span>
        </dd>
      </div>
    </dl>
  </section>
</template>
