<script setup lang="ts">
import { ref } from 'vue'
import { ChevronDown } from 'lucide-vue-next'
import { faqItems } from '@/data/homeContent'

const openIndex = ref<number | null>(0)

const toggle = (index: number) => {
  openIndex.value = openIndex.value === index ? null : index
}
</script>

<template>
  <section id="faq" class="bg-gray-50 py-10 md:py-14">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-12 items-start">
        <!-- Intro : à gauche sur grand écran, au-dessus sur mobile -->
        <div class="lg:sticky lg:top-28 text-center lg:text-left">
          <h2 class="text-gray-900 text-xl md:text-2xl font-black uppercase">
            Foire aux <span class="text-primary">questions</span>
          </h2>
          <div class="w-12 h-1 bg-primary mx-auto lg:mx-0 mt-3 mb-3" />
          <p class="text-gray-600 text-sm leading-relaxed">
            Les réponses aux questions les plus fréquentes sur nos comptes, nos crédits et nos services.
          </p>
          <p class="text-gray-600 text-sm mt-3">
            Vous ne trouvez pas votre réponse ?
            <RouterLink to="/contact#contact-form" class="text-primary font-bold hover:underline">Contactez-nous</RouterLink>
          </p>
        </div>

        <!-- Accordéon compact -->
        <div class="lg:col-span-2 space-y-2">
          <div
            v-for="(item, index) in faqItems"
            :key="item.question"
            class="border rounded-lg overflow-hidden transition-colors"
            :class="openIndex === index ? 'border-primary/40 bg-white shadow-sm' : 'border-gray-200 bg-white'"
          >
            <button
              type="button"
              class="w-full flex items-center justify-between gap-3 px-4 py-3 text-left"
              :aria-expanded="openIndex === index"
              @click="toggle(index)"
            >
              <span class="font-semibold text-gray-900 text-sm md:text-[15px]">{{ item.question }}</span>
              <ChevronDown
                :size="18"
                class="text-primary shrink-0 transition-transform duration-300"
                :class="{ 'rotate-180': openIndex === index }"
              />
            </button>
            <div
              class="grid transition-all duration-300 ease-out"
              :class="openIndex === index ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
            >
              <div class="overflow-hidden">
                <p class="px-4 pb-3 text-gray-600 text-xs md:text-sm leading-relaxed">
                  {{ item.answer }}
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>
