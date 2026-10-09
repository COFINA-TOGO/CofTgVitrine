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
  <section id="faq" class="bg-white py-12 md:py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="text-center mb-10">
        <h2 class="text-gray-900 text-2xl md:text-3xl font-black uppercase">
          Foire aux <span class="text-primary">questions</span>
        </h2>
        <div class="w-16 h-1 bg-primary mx-auto mt-4" />
      </div>

      <div class="space-y-3">
        <div
          v-for="(item, index) in faqItems"
          :key="item.question"
          class="border border-gray-200 rounded-xl overflow-hidden transition-colors"
          :class="openIndex === index ? 'border-primary/40 bg-red-50/40' : 'bg-white'"
        >
          <button
            type="button"
            class="w-full flex items-center justify-between gap-4 px-5 py-4 text-left"
            :aria-expanded="openIndex === index"
            @click="toggle(index)"
          >
            <span class="font-bold text-gray-900 text-base md:text-lg">{{ item.question }}</span>
            <ChevronDown
              :size="22"
              class="text-primary shrink-0 transition-transform duration-300"
              :class="{ 'rotate-180': openIndex === index }"
            />
          </button>
          <div
            class="grid transition-all duration-300 ease-out"
            :class="openIndex === index ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
          >
            <div class="overflow-hidden">
              <p class="px-5 pb-5 text-gray-600 text-sm md:text-base leading-relaxed">
                {{ item.answer }}
              </p>
            </div>
          </div>
        </div>
      </div>

      <p class="text-center text-gray-600 text-sm mt-8">
        Vous ne trouvez pas votre réponse ?
        <RouterLink to="/contact#contact-form" class="text-primary font-bold hover:underline">Contactez-nous</RouterLink>
      </p>
    </div>
  </section>
</template>
