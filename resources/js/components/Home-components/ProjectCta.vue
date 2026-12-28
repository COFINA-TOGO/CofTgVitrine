<script setup lang="ts">
import { Calculator, PiggyBank } from 'lucide-vue-next'
</script>

<template>
  <section class="bg-white border-b border-gray-100">
    <div class="mx-0 w-full lg:px-10! px-4 lg:px-8 py-10 md:py-12">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-16 items-center">
        <div>
          <h2 class="text-gray-900 text-3xl md:text-4xl font-bold mb-3">
            Un projet en tête ?
          </h2>
          <p class="text-gray-600 text-base md:text-lg leading-relaxed">
            Simulez votre prochain crédit ou votre DAT chez nous gratuitement et sans engagement.
          </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <RouterLink
            to="/simulateurs-dat"
            class="group flex items-center gap-3 bg-white border-2 border-gray-900 px-5 py-4 rounded-lg font-bold text-gray-900 hover:bg-gray-900 hover:text-white transition-all duration-300 shadow-md hover:shadow-lg"
          >
            <PiggyBank :size="28" class="text-primary group-hover:text-white transition-colors shrink-0" />
            Tester notre simulateur de DAT
          </RouterLink>
          <RouterLink
            to="/simulateurs"
            class="group flex items-center gap-3 bg-primary border-2 border-primary px-5 py-4 rounded-lg font-bold text-white hover:bg-white hover:text-primary transition-all duration-300 shadow-md hover:shadow-lg"
          >
            <Calculator :size="28" class="shrink-0" />
            Tester notre simulateur de prêt
          </RouterLink>
        </div>
      </div>
    </div>
  </section>
</template>
