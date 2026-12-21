<script setup>
import { User, Building2, ArrowRight, Search, FileCheck, Handshake } from 'lucide-vue-next';
import ScrollReveal from '@/components/ScrollReveal.vue';
import { audiences } from '@/composables/useCatalog';
import heroImage from '../../assets/images/dcom/terrain-commercants.jpg';

const audienceCards = [
  { slug: 'particuliers', icon: User, ...audiences.particuliers },
  { slug: 'entreprises', icon: Building2, ...audiences.entreprises },
];

const steps = [
  { icon: Search, title: 'Choisissez votre offre', text: 'Parcourez nos packs, solutions d’épargne et offres de crédit selon votre profil.' },
  { icon: FileCheck, title: 'Pré-souscrivez en ligne', text: 'Remplissez le formulaire de pré-souscription ou simulez votre crédit en quelques minutes.' },
  { icon: Handshake, title: 'Finalisez en agence', text: 'Un.e chargé.e d’affaires vous recontacte et vous accompagne pour finaliser l’ouverture.' },
];
</script>

<template>
  <main class="min-h-screen bg-gray-50">

    <!-- Hero -->
    <section class="relative h-72 md:h-96 flex items-end overflow-hidden">
      <img :src="heroImage" alt="Commerçants accompagnés par COFINA Togo" class="absolute inset-0 w-full h-full object-cover object-[center_10%]" />
      <div class="absolute inset-0 bg-linear-to-r from-black/80 via-black/50 to-transparent"></div>
      <div class="max-w-6xl mx-auto px-6 relative z-10 pb-20 md:pb-24 w-full">
        <nav class="text-white/70 text-sm mb-2">
          <RouterLink to="/" class="hover:text-white">Accueil</RouterLink> » <span class="text-white">Nos Produits &amp; Services</span>
        </nav>
        <h1 class="text-4xl md:text-5xl font-black text-white leading-tight">
          Nos Produits <span class="text-primary">&amp; Services</span>
        </h1>
        <p class="text-white/90 text-base md:text-lg mt-3 max-w-xl">
          Vous êtes un particulier ou une entreprise ? Choisissez votre profil pour découvrir les offres faites pour vous.
        </p>
      </div>
    </section>

    <!-- Choix du profil -->
    <section class="relative z-10 -mt-12 md:-mt-14 px-6">
      <ScrollReveal :stagger="true" :stagger-delay="150" class="max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-6">
        <RouterLink
          v-for="card in audienceCards"
          :key="card.slug"
          :to="{ name: 'products-audience', params: { audience: card.slug } }"
          class="group bg-white rounded-2xl shadow-xl hover:shadow-2xl border-b-4 border-primary p-6 md:p-8 flex flex-col transition-all duration-300 hover:-translate-y-1"
        >
          <div class="w-14 h-14 rounded-xl bg-red-50 group-hover:bg-primary flex items-center justify-center mb-4 transition-colors">
            <component :is="card.icon" class="w-7 h-7 text-primary group-hover:text-white transition-colors" />
          </div>
          <h2 class="text-2xl font-black text-gray-900 mb-2">{{ card.label }}</h2>
          <p class="text-gray-600 text-base leading-relaxed mb-6 flex-1">{{ card.tagline }}</p>
          <span class="inline-flex items-center gap-2 text-primary font-bold">
            C'est par ici <ArrowRight :size="18" class="group-hover:translate-x-1 transition-transform" />
          </span>
        </RouterLink>
      </ScrollReveal>
    </section>

    <!-- Comment devenir client -->
    <section class="max-w-6xl mx-auto px-6 py-14 md:py-20">
      <ScrollReveal animation="fade-up">
        <div class="text-center mb-10">
          <h2 class="text-2xl md:text-3xl font-black uppercase text-gray-900">
            Comment devenir <span class="text-primary">client</span> ?
          </h2>
          <div class="w-16 h-1 bg-primary mx-auto mt-4" />
        </div>
      </ScrollReveal>

      <ScrollReveal :stagger="true" :stagger-delay="150" class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div
          v-for="(step, i) in steps"
          :key="step.title"
          class="relative bg-white rounded-2xl shadow-md p-6 pt-10 text-center"
        >
          <span class="absolute -top-5 left-1/2 -translate-x-1/2 w-10 h-10 rounded-full bg-primary text-white font-black flex items-center justify-center shadow-lg">
            {{ i + 1 }}
          </span>
          <component :is="step.icon" class="w-10 h-10 text-primary mx-auto mb-4" />
          <h3 class="text-lg font-bold text-gray-900 mb-2">{{ step.title }}</h3>
          <p class="text-gray-600 text-base leading-relaxed">{{ step.text }}</p>
        </div>
      </ScrollReveal>

      <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center">
        <RouterLink
          to="/simulateurs"
          class="inline-flex items-center justify-center gap-2 bg-primary text-white px-8 py-3.5 rounded-full font-bold hover:bg-secondary transition-all shadow-md"
        >
          Simuler mon crédit
        </RouterLink>
        <RouterLink
          to="/contact#contact-form"
          class="inline-flex items-center justify-center gap-2 bg-white text-primary border-2 border-primary px-8 py-3.5 rounded-full font-bold hover:bg-primary hover:text-white transition-all"
        >
          Parler à un.e chargé.e d’affaires
        </RouterLink>
      </div>
    </section>
  </main>
</template>
