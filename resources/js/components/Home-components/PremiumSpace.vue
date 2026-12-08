<script setup lang="ts">
import { Crown, TrendingUp, UserCheck, Users, ArrowUpRight } from 'lucide-vue-next'
import ScrollReveal from '../ScrollReveal.vue'

// URL de l'Espace Premium : à remplacer par la landing page sur sous-domaine quand elle sera en ligne
// (ex. 'https://premium.cofinatogo.com').
const ESPACE_PREMIUM_URL = '/premium'

const highlights = [
  { icon: TrendingUp, title: 'Marché financier', desc: "Service réservé à l'Espace Premium : accédez aux opportunités d'investissement du marché financier." },
  { icon: UserCheck, title: 'Chargé de compte dédié', desc: 'Un interlocuteur attitré pour toutes vos opérations.' },
  { icon: Users, title: "Club d'affaires", desc: "Un réseau d'entrepreneurs et des événements privés." },
]
</script>

<template>
  <section class="bg-white py-12 md:py-16">
    <div class="max-w-6xl mx-auto px-4 lg:px-8">
      <div class="relative overflow-hidden rounded-3xl bg-linear-to-br from-gray-900 via-background to-black shadow-2xl">
        <!-- Halos décoratifs -->
        <div class="absolute -top-24 -right-24 w-80 h-80 rounded-full bg-accent/20 blur-3xl pointer-events-none" />
        <div class="absolute -bottom-32 -left-20 w-80 h-80 rounded-full bg-primary/25 blur-3xl pointer-events-none" />

        <div class="relative grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 p-6 sm:p-10 lg:p-12 items-center">
          <ScrollReveal animation="fade-left" :duration="700">
            <span class="inline-flex items-center gap-2 text-accent text-xs font-bold uppercase tracking-[0.2em] mb-4">
              <Crown :size="16" />
              Espace Premium
            </span>
            <h2 class="text-white text-2xl md:text-3xl lg:text-4xl font-black leading-tight mb-4">
              Une banque à la hauteur de vos <span class="text-accent">ambitions</span>
            </h2>
            <p class="text-white/80 text-sm md:text-base leading-relaxed mb-6 max-w-lg">
              Dirigeants, entrepreneurs, clients patrimoniaux : l'Espace Premium de COFINA Togo vous réserve
              un accompagnement sur mesure, des solutions de placement exclusives et un accès privilégié au marché financier.
            </p>
            <a
              :href="ESPACE_PREMIUM_URL"
              target="_blank"
              rel="noopener"
              class="inline-flex items-center gap-2 bg-accent text-gray-900 px-7 py-3.5 rounded-lg font-bold text-sm md:text-base hover:bg-white shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-300"
            >
              Découvrir l'Espace Premium
              <ArrowUpRight :size="20" />
            </a>
          </ScrollReveal>

          <ScrollReveal stagger :stagger-delay="120" class="grid grid-cols-1 gap-3 md:gap-4">
            <div
              v-for="item in highlights"
              :key="item.title"
              class="flex items-start gap-4 rounded-2xl bg-white/5 border border-white/10 p-4 md:p-5 backdrop-blur-sm hover:bg-white/10 transition-colors"
            >
              <span class="shrink-0 w-11 h-11 rounded-xl bg-accent/15 text-accent flex items-center justify-center">
                <component :is="item.icon" :size="22" />
              </span>
              <div>
                <h3 class="text-white font-bold text-sm md:text-base">{{ item.title }}</h3>
                <p class="text-white/70 text-xs md:text-sm leading-relaxed">{{ item.desc }}</p>
              </div>
            </div>
          </ScrollReveal>
        </div>
      </div>
    </div>
  </section>
</template>
