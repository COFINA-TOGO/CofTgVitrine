<script setup lang="ts">
import { ArrowRight } from 'lucide-vue-next'
import ScrollReveal from '../ScrollReveal.vue'
import step1 from '../../assets/images/accueil/devenir-client/etape-1-formulaire.png'
import step2 from '../../assets/images/accueil/devenir-client/etape-2-contact.png'
import step3 from '../../assets/images/accueil/devenir-client/etape-3-agence.png'

// Même destination que le bouton « Devenir client » de l'en-tête (UserLayout.vue)
const DEVENIR_CLIENT_URL = '/services'

const steps = [
  {
    image: step1,
    text: 'Je renseigne le formulaire de préouverture de compte sur le site web de Cofina Togo.',
  },
  {
    image: step2,
    text: "Je suis contacté par l'équipe commerciale pour confirmation de l'ouverture de mon compte.",
  },
  {
    image: step3,
    text: 'Je me rends en agence pour finaliser mon ouverture de compte muni des documents nécessaires.',
  },
]
</script>

<template>
  <section class="bg-gray-50 py-12 md:py-16">
    <div class="max-w-6xl mx-auto px-4 lg:px-8">
      <div class="text-center mb-10 md:mb-12">
        <h2 class="text-gray-900 text-2xl md:text-3xl font-black">
          Comment devenir client chez <span class="text-primary">COFINA Togo</span> ?
        </h2>
        <div class="w-16 h-1 bg-primary mx-auto mt-4 mb-4" />
        <p class="text-gray-600 text-sm md:text-base">
          Vous souhaitez devenir client chez Cofina ? Suivez ces trois étapes :
        </p>
      </div>

      <ScrollReveal stagger :stagger-delay="120" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-10 md:gap-x-8">
        <div
          v-for="(step, index) in steps"
          :key="index"
          class="group relative bg-white rounded-2xl shadow-md hover:shadow-xl border border-gray-100 p-6 pt-8 flex flex-col items-center text-center transition-all duration-300 hover:-translate-y-1"
          :class="{ 'sm:col-span-2 lg:col-span-1 sm:max-w-md sm:mx-auto lg:max-w-none': index === 2 }"
        >
          <span
            class="absolute -top-5 left-1/2 -translate-x-1/2 w-10 h-10 rounded-full bg-primary text-white font-black text-lg flex items-center justify-center shadow-lg ring-4 ring-white"
          >
            {{ index + 1 }}
          </span>
          <img
            :src="step.image"
            :alt="`Étape ${index + 1} : ${step.text}`"
            loading="lazy"
            class="w-full max-w-60 aspect-734/600 object-contain mb-4 transition-transform duration-300 group-hover:scale-105"
          >
          <p class="text-gray-700 text-sm md:text-base leading-relaxed">
            {{ step.text }}
          </p>
        </div>
      </ScrollReveal>

      <div class="text-center mt-10">
        <RouterLink
          :to="DEVENIR_CLIENT_URL"
          class="inline-flex items-center gap-2 bg-primary text-white px-8 py-3.5 rounded-lg font-bold uppercase text-sm md:text-base hover:bg-secondary shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300"
        >
          Devenir client
          <ArrowRight :size="20" />
        </RouterLink>
      </div>
    </div>
  </section>
</template>
