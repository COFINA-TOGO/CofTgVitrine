<script setup>
import { useRouter } from 'vue-router'
import identity from '../../assets/images/accueil/27.jpg'
import realization from '../../assets/images/accueil/11.jpg'
import joinUs from '../../assets/images/accueil/4.jpg'
import group from '../../assets/logo-groupe.svg'
import ScrollReveal from '../ScrollReveal.vue'

const router = useRouter()

const blocks = [
  {
    id: 1,
    title: 'Notre identité',
    image: identity,
    link: '/a-propos',
    isExternal: false,
    objectFit: 'object-cover object-top'
  },
  {
    id: 2,
    title: 'Nos réalisations',
    image: realization,
    link: '#blog',
    isExternal: false,
    objectFit: 'object-cover object-top'
  },
  {
    id: 3,
    title: 'Devenir Cofinois.e',
    image: joinUs,
    link: '/carrieres',
    isExternal: false,
    objectFit: 'object-cover object-top'
  },
  {
    id: 4,
    title: 'Le Groupe COFINA',
    image: group,
    link: 'https://www.groupecofina.com/',
    isExternal: true,
    objectFit: 'p-4 bg-white'
  },
]

const navigate = (block) => {
  if (block.isExternal) {
    window.open(block.link, '_blank')
  } else if (block.link.startsWith('#')) {
    // Scroll fluide vers l'ancre sur la même page
    const el = document.querySelector(block.link)
    if (el) el.scrollIntoView({ behavior: 'smooth' })
  } else {
    router.push(block.link)
  }
}
</script>

<template>
  <section class="nous-connaitre-section bg-gray-50 py-12 md:py-16 overflow-hidden">

    <div class="text-center mb-10">
      <h2 class="text-gray-900 text-2xl md:text-3xl font-black uppercase">
        Nous <span class="text-primary">connaître</span>
      </h2>
      <div class="w-16 h-1 bg-primary mx-auto mt-4" />
    </div>

    <!-- ===== GRILLE 4 BLOCS ===== -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <ScrollReveal :stagger="true" :stagger-delay="120" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div
          v-for="block in blocks"
          :key="block.id"
          class="block-card group bg-white rounded-2xl shadow-md hover:shadow-2xl border border-gray-100 overflow-hidden transition-all duration-400 hover:-translate-y-2 cursor-pointer"
          @click="navigate(block)"
        >
        <!-- Image -->
        <div class="relative overflow-hidden h-48">
        <img
            :src="block.image"
            :alt="block.title"
            class="w-full h-full transition-transform duration-700 group-hover:scale-105"
            :class="block.objectFit || 'object-cover'"
            loading="lazy"
        >
        </div>

          <!-- Titre -->
          <div class="p-5">
            <h3 class="text-gray-900 font-bold text-lg text-center md:text-xl leading-tight group-hover:text-primary transition-colors duration-300">
              {{ block.title }}
            </h3>
          </div>

          <!-- Bordure bas colorée -->
          <div class="h-1 bg-primary transform scale-x-0 group-hover:scale-x-100 transition-transform duration-300 origin-left" />
        </div>
      </ScrollReveal>
    </div>
  </section>
</template>

<style scoped>
.block-card {
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.block-card:hover {
  box-shadow: 0 20px 60px -10px rgba(0, 0, 0, 0.15);
}
</style>
