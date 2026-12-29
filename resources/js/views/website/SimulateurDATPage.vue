<template>
  <main class="min-h-screen bg-gray-50">

    <!-- Hero -->
    <section class="relative h-64 md:h-72 flex items-end overflow-hidden">
      <img src="@/assets/images/accueil/businessman-working-laptop.jpg" class="absolute inset-0 w-full h-full object-cover" alt="Simulateur de DAT COFINA Togo" />
      <div class="absolute inset-0 bg-linear-to-r from-black/85 via-black/55 to-transparent"></div>
      <div class="relative z-10 w-full px-4 lg:px-10 pb-10 w-full">
        <nav class="text-white/70 text-sm mb-2">
          <RouterLink to="/" class="hover:text-white">Accueil</RouterLink> » <span class="text-white">Simulateur de DAT</span>
        </nav>
        <h1 class="text-4xl lg:text-5xl font-bold text-white">Simulateur de DAT</h1>
        <p class="text-white/85 mt-2 text-base md:text-lg max-w-xl">
          Faites fructifier votre épargne avec le Dépôt à Terme, pour une durée minimale de 6 mois.
        </p>
      </div>
    </section>

    <!-- Calculateur -->
    <section class="py-12 md:py-16">
      <div class="w-full px-4 lg:px-10">

        <div class="bg-white rounded-lg shadow-md overflow-hidden">
          <div class="grid grid-cols-1 lg:grid-cols-5">

            <!-- Paramètres -->
            <div class="lg:col-span-3 p-6 md:p-10 space-y-8">
              <div>
                <h2 class="text-2xl font-bold text-gray-900">Paramétrez votre dépôt</h2>
                <p class="text-gray-500 text-sm mt-1">Les résultats se mettent à jour en temps réel.</p>
              </div>

              <StepperField v-model="montant" label="Montant du dépôt *" unit="FCFA" :min="MIN_MONTANT" :max="MAX_MONTANT" :step="100000" />

              <!-- Durée -->
              <div class="space-y-3">
                <p class="text-sm font-bold text-gray-700">Durée *</p>
                <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                  <button
                    v-for="d in durees"
                    :key="d"
                    type="button"
                    class="py-3 rounded-xl border-2 font-bold text-sm transition-all"
                    :class="dureeMois === d ? 'bg-primary border-primary text-white shadow-md' : 'border-gray-200 text-gray-700 hover:border-primary'"
                    @click="dureeMois = d"
                  >
                    {{ d }} mois
                  </button>
                </div>
              </div>

              <!-- Taux -->
              <div class="space-y-2">
                <StepperField v-model="taux" label="Taux annuel indicatif" unit="%" :min="1" :max="7" :step="0.25" decimal />
                <p class="text-xs text-gray-500">
                  Taux négociable,
                  <RouterLink to="/contact#contact-form" class="text-primary font-bold hover:underline">contactez-nous</RouterLink>.
                </p>
              </div>
            </div>

            <!-- Résultats -->
            <div class="lg:col-span-2 bg-primary p-6 md:p-10 flex flex-col">
              <p class="text-white/70 text-xs font-bold uppercase tracking-widest mb-6">Résultats de la simulation</p>

              <dl class="grid grid-cols-2 gap-4">
                <div class="bg-white/10 rounded-xl p-4">
                  <dt class="text-white/70 text-xs uppercase tracking-wide mb-1">Montant</dt>
                  <dd class="text-white text-lg font-bold">{{ formatPrice(montant) }}</dd>
                </div>
                <div class="bg-white/10 rounded-xl p-4">
                  <dt class="text-white/70 text-xs uppercase tracking-wide mb-1">Taux</dt>
                  <dd class="text-white text-lg font-bold">{{ taux.toLocaleString('fr-FR') }} %</dd>
                </div>
                <div class="bg-white/10 rounded-xl p-4 col-span-2">
                  <dt class="text-white/70 text-xs uppercase tracking-wide mb-1">Intérêts</dt>
                  <dd class="text-white text-lg font-bold">+ {{ formatPrice(calculs.interet) }} FCFA</dd>
                </div>
              </dl>

              <div class="mt-6 bg-white rounded-lg p-6 shadow-lg">
                <p class="text-gray-500 text-xs uppercase tracking-widest mb-2">Vous percevrez</p>
                <p class="text-3xl md:text-4xl font-bold text-gray-900 leading-none">{{ formatPrice(calculs.total) }}</p>
                <p class="text-gray-500 text-sm mt-1">FCFA après {{ dureeMois }} mois</p>
              </div>

              <!-- CTA -->
              <div class="mt-6 space-y-3">
                <RouterLink
                  :to="{ name: 'products-category', params: { audience: 'particuliers', category: 'epargne' } }"
                  class="block w-full text-center bg-gray-900 text-white px-6 py-3.5 rounded-xl font-bold hover:bg-black transition-all shadow-md"
                >
                  Ouvrir mon DAT
                </RouterLink>
                <RouterLink
                  to="/contact#contact-form"
                  class="block w-full text-center bg-white/10 text-white border-2 border-white/60 px-6 py-3 rounded-xl font-bold hover:bg-white hover:text-primary transition-all"
                >
                  Être rappelé.e par un.e chargé.e d’affaires
                </RouterLink>
              </div>

              <p class="text-white/80 text-xs mt-6 leading-relaxed">
                Cette simulation est à titre indicatif et ne tient pas compte de l’assurance. Rapprochez-vous de votre agence pour plus d'informations.
              </p>
            </div>

          </div>
        </div>

        <!-- Autres outils -->
        <div class="mt-10 grid grid-cols-1 sm:grid-cols-2 gap-4">
          <RouterLink to="/simulateurs" class="group bg-white rounded-lg shadow-md p-5 flex items-center justify-between hover:shadow-xl transition-all">
            <span class="font-bold text-gray-900">Simuler un crédit</span>
            <span class="text-primary font-bold group-hover:translate-x-1 transition-transform">→</span>
          </RouterLink>
          <RouterLink to="/services" class="group bg-white rounded-lg shadow-md p-5 flex items-center justify-between hover:shadow-xl transition-all">
            <span class="font-bold text-gray-900">Devenir client</span>
            <span class="text-primary font-bold group-hover:translate-x-1 transition-transform">→</span>
          </RouterLink>
        </div>

      </div>
    </section>

  </main>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import StepperField from '@/components/StepperField.vue';

const MIN_MONTANT = 100000;
const MAX_MONTANT = 50000000;
const durees = [6, 12, 18, 24, 36, 60];

const montant = ref<number>(5000000);
const dureeMois = ref<number>(12);
const taux = ref<number>(4);

const calculs = computed(() => {
  if (!montant.value || !dureeMois.value) return { interet: 0, total: 0 };
  const interetGenere = montant.value * (taux.value / 100) * (dureeMois.value / 12);
  return {
    interet: Math.round(interetGenere),
    total: Math.round(montant.value + interetGenere),
  };
});

const formatPrice = (value: number) => new Intl.NumberFormat('fr-FR').format(value);

const formatCompact = (value: number) => {
  if (value >= 1000000) return (value / 1000000).toLocaleString('fr-FR', { maximumFractionDigits: 1 }) + ' M';
  if (value >= 1000) return (value / 1000).toLocaleString('fr-FR', { maximumFractionDigits: 0 }) + ' K';
  return value.toLocaleString('fr-FR');
};

</script>
