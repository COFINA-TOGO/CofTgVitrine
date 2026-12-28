<script setup lang="ts">
import { ArrowRight } from 'lucide-vue-next'
import particulier from '../../assets/images/photos/conseillere.jpg'
import entreprise from '../../assets/images/photos/commercante.jpg'

const tiles = [
  { title: 'Particuliers', text: 'Découvrez nos offres adaptées à vos besoins.', to: '/services/particuliers', image: particulier, position: 'object-[center_20%]' },
  { title: 'Entreprises et PME', text: 'Des produits et services pour financer votre activité.', to: '/services/entreprises', image: entreprise, position: 'object-center' },
]
</script>

<template>
  <section class="grid md:grid-cols-2 gap-px bg-white">
    <RouterLink v-for="tile in tiles" :key="tile.title" :to="tile.to" class="group relative h-64 lg:h-80 overflow-hidden">
      <img :src="tile.image" alt="" class="absolute inset-0 w-full h-full object-cover" :class="tile.position" />
      <div class="absolute inset-0 bg-black/55 group-hover:bg-primary/80 transition-colors" />
      <div class="relative h-full flex flex-col justify-end p-6 lg:p-10 text-white">
        <h2 class="text-2xl lg:text-3xl font-bold">{{ tile.title }}</h2>
        <p class="mt-1">{{ tile.text }}</p>
        <span class="mt-4 inline-flex items-center gap-2 font-bold text-sm">En savoir plus <ArrowRight :size="16" /></span>
      </div>
    </RouterLink>
  </section>
</template>
