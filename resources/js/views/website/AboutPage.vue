<script setup>
import { EyeIcon, TargetIcon, StarIcon, CheckCircleIcon, ArrowDownIcon, UserIcon } from 'lucide-vue-next';
import { codir } from '@/data/codir';
import { filiales } from '@/data/filiales';
import heroImage from '../../assets/images/photos/equipe.jpg';
import engagementImage from '../../assets/images/photos/commercante.jpg';
// Images reprises de la page « Notre identité » de cofinacotedivoire.com (wp-content/uploads/2021)
import visionImage from '../../assets/images/about_images/ci-vision-cofina.jpg';
import missionImage from '../../assets/images/about_images/ci-nos-missions-cofina.jpg';
import fauconImage from '../../assets/images/about_images/ci-faucon-pelerin-cofina-embleme.jpg';
import logoImage from '../../assets/images/about_images/ci-logo-cofina.jpg';
import cultureImage from '../../assets/images/about_images/ci-culture-dentreprise-cofina.jpg';
import serviceImage from '../../assets/images/about_images/ci-culture-du-service-cofina.jpg';
import performanceImage from '../../assets/images/about_images/ci-culture-de-la-performance-cofina.jpg';
// Photos déjà présentes dans le projet
import valeursImage from '../../assets/images/about_images/successful-happy-business-team.jpg';
import emploiImage from '../../assets/images/about_images/people-office-work-day.jpg';
import genreImage from '../../assets/images/about_images/african-american-business-woman-holding-laptop-standing-by-window.jpg';
import climatImage from '../../assets/images/accueil/front-view-stacked-coins-with-dirt-plant.jpg';
import inclusionImage from '../../assets/images/accueil/shallow-focus-woman-with-facemask-holding-pos-machine-market.jpg';
import societalImage from '../../assets/images/about_images/business-hands-joined-together-teamwork.jpg';
import ScrollReveal from '@/components/ScrollReveal.vue';

import PanAfricanMap from '@/components/about/PanAfricanMap.vue';

// Etats réactifs
const showTimeline = true;

// Les 4 piliers de l'ADN, illustrés comme sur le site COFINA Côte d'Ivoire
const pillars = [
  { prefix: 'Notre', title: 'Vision', image: visionImage, anchor: '#vision' },
  { prefix: 'Notre', title: 'Mission', image: missionImage, anchor: '#mission' },
  { prefix: 'Nos', title: 'Symboles', image: fauconImage, anchor: '#symboles' },
  { prefix: 'Nos', title: 'Valeurs', image: valeursImage, anchor: '#valeurs' },
];

const values = [
  { code: '2R', labels: 'Respect & Rigueur', color: 'Gris' },
  { code: '2S', labels: 'Service & Simplicité', color: 'Blanc' },
  { code: '2I', labels: 'Innovation & Intégrité', color: 'Rouge' },
];

const logoMeaning = [
  { title: '3 couleurs', text: 'Gris, blanc et rouge : nos trois paires de valeurs.' },
  { title: '3 blocs', text: 'Les 3 zones monétaires où nous évoluons : XOF, XAF et GNF.' },
  { title: "1 trait d'union", text: 'L’humilité face au succès : aucune réussite n’est acquise.' },
];

const cultures = [
  { title: 'La culture du service', image: serviceImage, text: 'Une équipe formée et motivée, avec la satisfaction du client au cœur de notre stratégie.' },
  { title: 'La culture de la performance', image: performanceImage, text: 'Valoriser chacun dans le respect de l’esprit d’équipe, pour être « The best place to work ».' },
];

const keyCommitments = [
  "Placer les Droits de l'Homme et la lutte contre les inégalités au cœur de notre politique RSE.",
  "Agir contre l'isolement né de la discrimination et de la stigmatisation.",
  'Préserver les patrimoines environnementaux et culturels locaux.',
];

const esPolicy = [
  { title: 'Conditions de travail', text: 'Améliorer l’environnement et l’épanouissement de nos collaborateurs.' },
  { title: 'Place des femmes', text: 'Plus de femmes dans nos instances de direction et nos portefeuilles.' },
  { title: 'Inclusion', text: 'Promouvoir l’inclusion financière et sociale dans nos communautés.' },
  { title: 'Résilience', text: 'Aider nos clients face aux défis économiques et climatiques ; mieux gérer les risques E&S.' },
  { title: 'Responsabilité', text: 'Encourager nos clients à s’engager pour le développement local.' },
];

const impactThemes = [
  { title: 'Emplois et conditions de travail', image: emploiImage, text: 'Créer des emplois de qualité, décents et attractifs.' },
  { title: 'Genre', image: genreImage, text: 'Promouvoir l’émancipation des femmes et l’égalité des chances.' },
  { title: 'Changement climatique', image: climatImage, text: 'Renforcer la résilience de nos clients face au climat.' },
  { title: 'Inclusion financière', image: inclusionImage, text: 'Ouvrir chaque jour davantage l’accès au financement.' },
  { title: 'Engagement sociétal', image: societalImage, text: 'Passer de « ne pas nuire » à « faire du bien », au plus près des communautés.' },
];

const timelineEvents = [
  { year: '2021', text: 'Démarrage des activités' },
  { year: '2022', text: 'Extension du réseau' },
  { year: '2023', text: 'Obtention de la certification RSE Groupe' },
  { year: '2024', text: 'Consolidation de la position sur le marché' },
  { year: '2025', text: 'Croissance' },
];

const scrollTo = (anchor) => {
  if (!anchor) return;
  document.querySelector(anchor)?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

</script>

<template>
  <div class="bg-gray-50 font-sans text-gray-800 pb-10 overflow-x-hidden">

    <!-- ===== HERO ===== -->
    <section class="relative h-64 md:h-80">
      <img :src="heroImage" alt="" class="absolute inset-0 w-full h-full object-cover object-[center_25%]" />
      <div class="absolute inset-0 bg-black/55" />
      <div class="relative h-full flex flex-col justify-end px-4 lg:px-10 py-8 text-white">
        <h1 class="text-3xl md:text-4xl font-bold">Nous connaître</h1>
        <p class="mt-2 max-w-2xl">COFINA Togo, filiale du Groupe COFINA, au service des entrepreneurs, des PME et des particuliers.</p>
      </div>
    </section>

    <!-- ===== COMITÉ DE DIRECTION ===== -->
    <section id="codir" class="px-4 lg:px-10 py-12 bg-white">
      <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Comité de direction</h2>
      <p class="mt-1 text-gray-600">L'équipe qui conduit COFINA Togo.</p>
      <ul class="mt-8 grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4 lg:gap-6">
        <li v-for="member in codir" :key="member.role">
          <div class="aspect-3/4 bg-gray-100 rounded-md overflow-hidden flex items-center justify-center">
            <img v-if="member.photo" :src="member.photo" :alt="member.name" class="w-full h-full object-cover" loading="lazy" />
            <UserIcon v-else class="w-16 h-16 text-gray-300" />
          </div>
          <p class="mt-3 font-bold text-gray-900">{{ member.name || 'Nom à communiquer' }}</p>
          <p class="text-sm text-primary">{{ member.role }}</p>
        </li>
      </ul>
    </section>

    <!-- ===== ADN : 4 piliers illustrés ===== -->
    <section class="py-12 px-6 mx-0 w-full lg:px-10!">
      <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center mb-10">
        <ScrollReveal animation="fade-left">
          <p class="text-sm font-bold uppercase tracking-widest text-primary mb-3">Notre identité</p>
          <h2 class="text-2xl md:text-4xl font-bold text-gray-900 leading-tight">
            Une culture d'entreprise bâtie sur 4 piliers
          </h2>
          <p class="mt-4 text-base md:text-lg text-gray-600">Un positionnement clair, pour une identité forte.</p>
        </ScrollReveal>
        <ScrollReveal animation="fade-right">
          <div class="rounded-lg overflow-hidden shadow-xl aspect-4/3">
            <img :src="cultureImage" alt="Réunion d'équipe COFINA" class="w-full h-full object-cover" loading="lazy" />
          </div>
        </ScrollReveal>
      </div>

      <ScrollReveal :stagger="true" :stagger-delay="120" class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-5">
        <button
          v-for="pillar in pillars"
          :key="pillar.title"
          type="button"
          class="group relative aspect-square md:aspect-3/4 rounded-lg overflow-hidden shadow-md hover:shadow-xl transition-all hover:-translate-y-1 cursor-pointer"
          @click="scrollTo(pillar.anchor)"
        >
          <img :src="pillar.image" :alt="pillar.title" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" loading="lazy" />
          <div class="absolute inset-0 bg-linear-to-t from-primary/90 via-primary/30 to-transparent" />
          <div class="absolute inset-x-0 bottom-0 p-4 text-white text-left">
            <span class="block text-xs uppercase tracking-widest opacity-80">{{ pillar.prefix }}</span>
            <span class="flex items-center justify-between text-lg md:text-xl font-bold uppercase">
              {{ pillar.title }}
              <ArrowDownIcon class="w-5 h-5 transition-transform group-hover:translate-y-1" />
            </span>
          </div>
        </button>
      </ScrollReveal>
    </section>

    <!-- ===== VISION ===== -->
    <section id="vision" class="py-10 md:py-14 px-6 mx-0 w-full lg:px-10! grid md:grid-cols-2 gap-8 md:gap-12 items-center scroll-mt-28">
      <ScrollReveal animation="fade-left">
        <div class="rounded-lg overflow-hidden shadow-xl aspect-square max-w-md mx-auto md:mx-0">
          <img :src="visionImage" alt="Notre vision" class="w-full h-full object-cover" loading="lazy" />
        </div>
      </ScrollReveal>
      <ScrollReveal animation="fade-right" class="text-center md:text-left">
        <EyeIcon class="w-10 h-10 text-primary mx-auto md:mx-0 mb-3" />
        <h2 class="text-2xl md:text-4xl font-bold">Notre vision</h2>
        <div class="w-16 h-1 bg-primary my-4 mx-auto md:mx-0" />
        <p class="text-xl md:text-2xl font-semibold italic text-gray-700">« Être le modèle panafricain de la finance inclusive »</p>
      </ScrollReveal>
    </section>

    <!-- ===== MISSION ===== -->
    <section id="mission" class="bg-white">
      <div class="py-10 md:py-14 px-6 mx-0 w-full lg:px-10! grid md:grid-cols-2 gap-8 md:gap-12 items-center scroll-mt-28">
        <ScrollReveal animation="fade-left" class="text-center md:text-left order-2 md:order-1">
          <TargetIcon class="w-10 h-10 text-primary mx-auto md:mx-0 mb-3" />
          <h2 class="text-2xl md:text-4xl font-bold">Notre mission</h2>
          <div class="w-16 h-1 bg-primary my-4 mx-auto md:mx-0" />
          <p class="text-xl md:text-2xl font-semibold italic text-gray-700">« Créer de la valeur pour nos partenaires et participer durablement au développement de l'Afrique »</p>
        </ScrollReveal>
        <ScrollReveal animation="fade-right" class="order-1 md:order-2">
          <div class="rounded-lg overflow-hidden shadow-xl aspect-square max-w-md mx-auto md:ml-auto md:mr-0">
            <img :src="missionImage" alt="Notre mission" class="w-full h-full object-cover" loading="lazy" />
          </div>
        </ScrollReveal>
      </div>
    </section>

    <!-- ===== SYMBOLES ===== -->
    <section id="symboles" class="py-12 md:py-16 px-6 mx-0 w-full lg:px-10! scroll-mt-28">
      <ScrollReveal animation="fade-up" class="text-center mb-10">
        <h2 class="text-2xl md:text-4xl font-bold">Nos symboles</h2>
        <div class="w-16 h-1 bg-primary mx-auto mt-4" />
      </ScrollReveal>

      <div class="grid md:grid-cols-2 gap-6 md:gap-8">
        <!-- L'emblème -->
        <ScrollReveal animation="fade-left">
          <article class="h-full bg-white rounded-lg shadow-md overflow-hidden flex flex-col">
            <div class="aspect-video md:aspect-4/3 overflow-hidden">
              <img :src="fauconImage" alt="Le faucon pèlerin, emblème de COFINA" class="w-full h-full object-cover" loading="lazy" />
            </div>
            <div class="p-6">
              <p class="text-xs font-bold uppercase tracking-widest text-primary">L'emblème</p>
              <h3 class="text-xl md:text-2xl font-bold mt-1">Le faucon pèlerin</h3>
              <p class="mt-2 text-gray-600">Ni le plus grand ni le plus fort, mais le plus rapide et le plus agile, avec une vision qui anticipe à plus de 6 km.</p>
            </div>
          </article>
        </ScrollReveal>

        <!-- Le logo -->
        <ScrollReveal animation="fade-right">
          <article class="h-full bg-white rounded-lg shadow-md overflow-hidden flex flex-col">
            <div class="aspect-video md:aspect-4/3 bg-gray-50 flex items-center justify-center p-6">
              <img :src="logoImage" alt="Le logo COFINA" class="h-full w-auto object-contain" loading="lazy" />
            </div>
            <div class="p-6">
              <p class="text-xs font-bold uppercase tracking-widest text-primary">Le logo</p>
              <ul class="mt-3 space-y-3">
                <li v-for="item in logoMeaning" :key="item.title" class="flex gap-3">
                  <CheckCircleIcon class="w-5 h-5 text-primary shrink-0 mt-0.5" />
                  <p class="text-gray-600"><span class="font-bold text-gray-900">{{ item.title }} :</span> {{ item.text }}</p>
                </li>
              </ul>
            </div>
          </article>
        </ScrollReveal>
      </div>
    </section>

    <!-- ===== VALEURS ===== -->
    <section id="valeurs" class="bg-white py-12 md:py-16 px-6 scroll-mt-28">
      <div class="mx-0 w-full lg:px-10!">
        <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center">
          <ScrollReveal animation="fade-left">
            <div class="rounded-lg overflow-hidden shadow-md aspect-4/3">
              <img :src="valeursImage" alt="Équipe COFINA" class="w-full h-full object-cover" loading="lazy" />
            </div>
          </ScrollReveal>
          <div>
            <ScrollReveal animation="fade-up">
              <StarIcon class="w-10 h-10 text-primary mb-3" />
              <h2 class="text-2xl md:text-4xl font-bold">Nos valeurs</h2>
              <p class="mt-2 text-sm font-bold text-gray-500 uppercase tracking-widest">Groupe COFINA : 2R – 2S – 2I</p>
            </ScrollReveal>
            <ScrollReveal :stagger="true" :stagger-delay="150" class="mt-6 space-y-4">
              <div v-for="val in values" :key="val.code" class="flex items-center gap-5 group">
                <span class="text-4xl md:text-5xl font-bold text-primary w-16 md:w-20">{{ val.code }}</span>
                <div class="h-10 w-0.5 bg-gray-200 group-hover:bg-primary transition-colors" />
                <span class="text-lg md:text-2xl font-bold text-gray-800">{{ val.labels }}</span>
              </div>
            </ScrollReveal>
          </div>
        </div>

        <!-- Cultures du service et de la performance -->
        <div class="grid md:grid-cols-2 gap-6 mt-12">
          <ScrollReveal v-for="(culture, i) in cultures" :key="culture.title" animation="fade-up" :delay="i * 120">
            <article class="group relative h-64 md:h-72 rounded-lg overflow-hidden shadow-md">
              <img :src="culture.image" :alt="culture.title" class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" loading="lazy" />
              <div class="absolute inset-0 bg-linear-to-t from-black/80 via-black/30 to-transparent" />
              <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                <h3 class="text-xl font-bold">{{ culture.title }}</h3>
                <p class="mt-1 text-sm md:text-base text-gray-100">{{ culture.text }}</p>
              </div>
            </article>
          </ScrollReveal>
        </div>
      </div>
    </section>

    <!-- ===== NOTRE HISTOIRE ===== -->
    <section id="histoire" class="py-12 px-6 bg-gray-900 overflow-hidden">
      <div class="mx-0 w-full lg:px-10! text-center">
        <h2 class="text-2xl md:text-3xl font-bold text-white mb-10">Notre histoire</h2>

        <!-- Desktop : frise horizontale -->
        <div class="relative hidden md:block">
          <div class="absolute top-6 left-0 w-full h-1 bg-white/15 rounded-full">
            <div
              class="h-full bg-primary rounded-full transition-all duration-1500 ease-out"
              :style="{ width: showTimeline ? '100%' : '0%' }"
            />
          </div>

          <div class="relative grid grid-cols-5 gap-4">
            <div
              v-for="(event, index) in timelineEvents"
              :key="event.year"
              class="flex flex-col items-center group transition-all duration-700"
              :class="showTimeline ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-6'"
              :style="{ transitionDelay: (index * 200) + 'ms' }"
            >
              <div class="w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center shadow-lg ring-4 ring-gray-900 transition-transform duration-300 group-hover:scale-110">
                <StarIcon class="w-5 h-5" />
              </div>
              <p class="mt-4 text-3xl font-bold text-white group-hover:text-primary transition-colors">{{ event.year }}</p>
              <p class="mt-2 text-sm font-medium text-gray-300 leading-snug max-w-40">{{ event.text }}</p>
            </div>
          </div>
        </div>

        <!-- Mobile : frise verticale -->
        <ol class="md:hidden relative border-l-4 border-primary ml-4 space-y-6 text-left">
          <li
            v-for="(event, index) in timelineEvents"
            :key="'m-' + event.year"
            class="pl-6 relative transition-all duration-700"
            :class="showTimeline ? 'opacity-100 translate-x-0' : 'opacity-0 -translate-x-4'"
            :style="{ transitionDelay: (index * 150) + 'ms' }"
          >
            <span class="absolute -left-3.5 top-1 w-6 h-6 rounded-full bg-primary ring-4 ring-gray-900" />
            <p class="text-2xl font-bold text-white">{{ event.year }}</p>
            <p class="text-sm text-gray-300">{{ event.text }}</p>
          </li>
        </ol>
      </div>
    </section>

    <!-- ===== NOS ENGAGEMENTS (RSE) ===== -->
    <div id="engagements" class="bg-primary py-4 text-center text-white font-bold text-xl md:text-2xl uppercase tracking-widest shadow-lg">
      Nos engagements
    </div>

    <ScrollReveal animation="fade-zoom" :once="false">
      <section class="bg-linear-to-r from-primary/10 to-transparent py-8 px-6">
        <div class="max-w-4xl mx-auto text-center">
          <p class="text-2xl md:text-3xl font-bold text-primary italic">
            « Nous sommes la mésofinance innovante et responsable »
          </p>
        </div>
      </section>
    </ScrollReveal>

    <!-- Présentation -->
    <section class="mx-0 w-full lg:px-10! py-10 px-6 grid md:grid-cols-2 gap-8 md:gap-12 items-center">
      <ScrollReveal animation="fade-left" :once="false">
        <div class="rounded-lg overflow-hidden shadow-md aspect-4/3">
          <img :src="engagementImage" alt="Une conseillère COFINA Togo sur le terrain avec des producteurs" class="w-full h-full object-cover" loading="lazy" />
        </div>
      </ScrollReveal>
      <ScrollReveal animation="fade-right" :once="false">
        <h3 class="text-2xl md:text-3xl font-bold mb-4">Une démarche RSE volontaire</h3>
        <p class="text-base md:text-lg text-gray-700 leading-relaxed">
          Répondre aux exigences environnementales, sociales (E&S) et de bonne gouvernance envers tous nos partenaires,
          avec une politique E&S qui formalise notre impact positif, en interne comme en externe.
        </p>
        <ul class="mt-6 space-y-3">
          <li v-for="(commitment, i) in keyCommitments" :key="i" class="flex gap-3">
            <CheckCircleIcon class="w-5 h-5 text-primary shrink-0 mt-0.5" />
            <span class="text-gray-700">{{ commitment }}</span>
          </li>
        </ul>
      </ScrollReveal>
    </section>

    <!-- Performance globale -->
    <section class="mx-0 w-full lg:px-10! py-8 px-6">
      <ScrollReveal animation="fade-up" :once="false">
        <h3 class="text-2xl md:text-3xl font-bold mb-8 text-center">Performance globale interne et externe</h3>
      </ScrollReveal>
      <div class="grid md:grid-cols-2 gap-6">
        <ScrollReveal animation="fade-left" :once="false">
          <div class="h-full bg-white rounded-lg shadow-md p-6 border-t-4 border-primary">
            <h4 class="text-lg font-bold text-primary mb-2">En interne</h4>
            <p class="text-gray-700">Une organisation inclusive : égalité des genres, formation continue, emplois de qualité et respect de l'environnement.</p>
          </div>
        </ScrollReveal>
        <ScrollReveal animation="fade-right" :once="false">
          <div class="h-full bg-white rounded-lg shadow-md p-6 border-t-4 border-secondary">
            <h4 class="text-lg font-bold text-secondary mb-2">En externe</h4>
            <p class="text-gray-700">Protection des clients, évaluation de l'impact E&S, coopération avec nos partenaires et développement local.</p>
          </div>
        </ScrollReveal>
      </div>
    </section>

    <!-- Politique E&S -->
    <section class="mx-0 w-full lg:px-10! py-8 px-6">
      <ScrollReveal animation="fade-up" :once="false">
        <h3 class="text-2xl md:text-3xl font-bold mb-8 text-center">Politique de gestion E&S : 5 engagements</h3>
      </ScrollReveal>
      <ScrollReveal :stagger="true" :stagger-delay="100" class="grid sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div v-for="(item, i) in esPolicy" :key="item.title" class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow p-5">
          <span class="inline-flex w-9 h-9 items-center justify-center rounded-full bg-primary text-white font-bold">{{ i + 1 }}</span>
          <h4 class="font-bold text-gray-900 mt-3">{{ item.title }}</h4>
          <p class="text-sm text-gray-600 mt-1">{{ item.text }}</p>
        </div>
      </ScrollReveal>
    </section>

    <!-- Thématiques d'impact -->
    <section class="mx-0 w-full lg:px-10! py-10 px-6">
      <ScrollReveal animation="fade-up" :once="false">
        <h3 class="text-2xl md:text-3xl font-bold mb-2 text-center">Nos 5 thématiques d'impact</h3>
        <p class="text-gray-600 mb-8 text-center">Économique, social et environnemental</p>
      </ScrollReveal>
      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <ScrollReveal
          v-for="(theme, i) in impactThemes"
          :key="theme.title"
          animation="fade-zoom"
          :delay="(i % 3) * 120"
          :once="false"
        >
          <article class="group h-full bg-white rounded-lg shadow-md overflow-hidden hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
            <div class="h-44 md:h-48 overflow-hidden">
              <img :src="theme.image" :alt="theme.title" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105" loading="lazy" />
            </div>
            <div class="p-5 border-t-4 border-primary">
              <h4 class="font-bold text-lg text-primary">{{ theme.title }}</h4>
              <p class="text-gray-700 mt-1">{{ theme.text }}</p>
            </div>
          </article>
        </ScrollReveal>
      </div>
    </section>

    <!-- ===== EMPREINTE PANAFRICAINE ===== -->
    <div id="reseau">
    <ScrollReveal animation="fade-up">
      <div class="text-center mt-6 mb-4 px-6">
        <h2 class="text-3xl md:text-4xl font-bold text-gray-900">
          Notre empreinte panafricaine
        </h2>
        <div class="w-24 h-1 bg-primary mx-auto mt-4"></div>
        <p class="text-gray-600 text-base mt-6 max-w-2xl mx-auto">
          Présent dans 9 pays d'Afrique et en France, le Groupe COFINA accompagne l'émergence des entrepreneurs
          africains.
        </p>
      </div>
    </ScrollReveal>
    <PanAfricanMap></PanAfricanMap>
      <ul class="px-4 lg:px-10 mt-8 grid grid-cols-2 md:grid-cols-4 xl:grid-cols-6 gap-3">
        <li v-for="filiale in filiales" :key="filiale.name">
          <a :href="filiale.url" target="_blank" rel="noopener noreferrer" class="h-full flex items-center gap-3 bg-white border border-gray-200 rounded-md p-3 text-sm font-semibold hover:border-primary hover:text-primary">
            <img v-if="filiale.flag" :src="filiale.flag" alt="" class="w-7 h-7 rounded-full object-cover" />
            <img v-else :src="filiale.logo" alt="" class="h-6 w-auto max-w-14 object-contain" />
            {{ filiale.name }}
          </a>
        </li>
      </ul>
    </div>

  </div>
</template>
