<script setup lang="ts">
// SPI-PI : système de paiement instantané de la BCEAO. Faits repris de pispi.bceao.int ; aucun tarif affiché.
import { Zap, Clock, Network, AtSign } from 'lucide-vue-next'

const atouts = [
  { icon: Zap, title: 'En quelques secondes', text: 'Le paiement est traité en moins de 10 secondes.' },
  { icon: Clock, title: 'À toute heure', text: 'Le service fonctionne 24h/24 et 7j/7, week-ends et jours fériés compris.' },
  { icon: Network, title: 'Entre établissements', text: 'Banques, microfinances et mobile money participants sont reliés dans l’UEMOA.' },
  { icon: AtSign, title: 'Avec un simple alias', text: 'Numéro de téléphone, adresse de paiement ou QR code : plus besoin de recopier un numéro de compte.' },
]

const etapes = [
  'Saisissez l’alias du bénéficiaire ou scannez son QR code.',
  'Indiquez le montant.',
  'Vérifiez le nom du bénéficiaire et confirmez : l’argent arrive aussitôt.',
]
</script>

<template>
  <main class="bg-white">
    <section class="bg-gray-900 text-white px-4 lg:px-10 py-12 lg:py-16">
      <p class="text-accent font-bold mb-2">SPI-PI de la BCEAO</p>
      <h1 class="text-3xl lg:text-5xl font-bold">SPI-PI, le paiement instantané</h1>
      <p class="mt-4 max-w-2xl text-lg text-white/80">
        COFINA Togo participe à SPI-PI, la plateforme de la Banque Centrale qui permet d’envoyer et de recevoir de l’argent instantanément.
      </p>
    </section>

    <section class="px-4 lg:px-10 py-12 grid sm:grid-cols-2 xl:grid-cols-4 gap-6">
      <div v-for="atout in atouts" :key="atout.title" class="border border-gray-200 border-t-4 border-t-primary rounded-md p-5">
        <component :is="atout.icon" class="w-8 h-8 text-primary mb-3" />
        <h2 class="font-bold text-gray-900 mb-1">{{ atout.title }}</h2>
        <p class="text-gray-600 text-sm leading-relaxed">{{ atout.text }}</p>
      </div>
    </section>

    <section class="px-4 lg:px-10 pb-14 grid lg:grid-cols-2 gap-10">
      <div>
        <h2 class="text-2xl font-bold text-gray-900 mb-5">Comment payer avec SPI-PI ?</h2>
        <ol class="space-y-4">
          <li v-for="(etape, i) in etapes" :key="etape" class="flex gap-3 text-gray-700">
            <span class="shrink-0 w-8 h-8 rounded-full bg-primary text-white font-bold flex items-center justify-center">{{ i + 1 }}</span>
            <span class="pt-1">{{ etape }}</span>
          </li>
        </ol>
      </div>
      <div class="bg-gray-50 rounded-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-3">Activer SPI-PI sur votre compte</h2>
        <p class="text-gray-700 mb-5">Nos équipes vous indiquent comment créer votre alias et utiliser SPI-PI avec votre compte COFINA.</p>
        <div class="flex flex-wrap gap-3">
          <a href="tel:+22892686060" class="bg-primary hover:bg-secondary text-white font-bold px-6 py-3 rounded-md">+228 92 68 60 60</a>
          <RouterLink to="/contact#map" class="border-2 border-primary text-primary font-bold px-6 py-3 rounded-md">Trouver une agence</RouterLink>
        </div>
        <a href="https://pispi.bceao.int/foire-aux-questions" target="_blank" rel="noopener" class="inline-block mt-5 text-sm text-primary font-semibold hover:underline">
          Questions fréquentes sur le site officiel SPI-PI
        </a>
      </div>
    </section>
  </main>
</template>
