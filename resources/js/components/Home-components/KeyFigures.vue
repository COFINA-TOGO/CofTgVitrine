<script setup lang="ts">
import { keyFigures } from '@/data/homeContent'

const format = (value: number, isYear?: boolean) =>
  isYear ? String(value) : value.toLocaleString('fr-FR')
</script>

<template>
  <section class="bg-primary py-12 md:py-16 relative overflow-hidden">

    <div class="relative w-full lg:px-10! px-4 sm:px-6 lg:px-8">
      <h2 class="text-white text-center text-2xl md:text-3xl font-bold mb-10">
        Nos chiffres clés
      </h2>

      <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
        <div
          v-for="figure in keyFigures"
          :key="figure.label"
          class="text-center bg-white/10 backdrop-blur-sm rounded-lg px-4 py-6 border border-white/20"
        >
          <p class="text-white font-bold text-4xl md:text-5xl leading-none mb-3 tabular-nums">
            {{ figure.prefix }}{{ format(figure.value, figure.isYear) }}{{ figure.suffix }}
          </p>
          <p class="text-white/90 text-sm md:text-base font-medium leading-snug">
            {{ figure.label }}
          </p>
        </div>
      </div>
    </div>
  </section>
</template>

