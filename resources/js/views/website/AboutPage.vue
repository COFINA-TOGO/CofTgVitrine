<script setup>
import { ref, onMounted } from 'vue';
import {
  EyeIcon, TargetIcon, StarIcon, CheckCircleIcon, BriefcaseIcon, ShapesIcon
} from 'lucide-vue-next';
import cofina_logo from '../../assets/cofina_petit_logo.png';
import heroImage from '../../assets/images/dcom/terrain-quincaillerie.jpg';
import engagementImage from '../../assets/images/dcom/terrain-agriculteurs.jpg';
import ScrollReveal from '@/components/ScrollReveal.vue';

import PanAfricanMap from '@/components/about/PanAfricanMap.vue';

// Etats réactifs
const showTimeline = ref(false);
const timelineRef = ref(null);

// Données
const pillars = [
  { title: 'Notre vision', icon: EyeIcon, anchor: '#vision' },
  { title: 'Notre mission', icon: BriefcaseIcon, anchor: '#vision' },
  { title: 'Nos symboles', icon: ShapesIcon, anchor: null },
  { title: 'Nos valeurs', icon: StarIcon, anchor: '#valeurs' },
];

const values = [
  { code: '2R', labels: 'Respect - Rigueur' },
  { code: '2S', labels: 'Service - Simplicité' },
  { code: '2I', labels: 'Innovation - Intégrité' },
];

const keyCommitments = [
  "Respecter, protéger et défendre la dignité des individus en positionnant les Droits de l'Homme et la lutte contre les inégalités au cœur de la politique RSE.",
  "Agir contre tous les facteurs d'isolement sociétal et familial consécutifs à la discrimination et la stigmatisation.",
  "Participer à la préservation des patrimoines environnementaux et culturels locaux."
];

const esPolicy = [
  { title: 'Conditions de travail', text: 'Améliorer continuellement les conditions de travail de nos collaborateurs, en optimisant leur environnement professionnel et en favorisant leur épanouissement global.' },
  { title: 'Représentation des femmes', text: 'Accroître la représentation des femmes au sein des instances de direction et des portefeuilles de nos entités financières, tout en contribuant à leur autonomisation.' },
  { title: 'Inclusion financière et sociale', text: "Promouvoir l'inclusion financière et sociale au sein des communautés desservies par les entités du Groupe COFINA." },
  { title: 'Résilience et gestion des risques', text: 'Renforcer la résilience de nos clients face aux défis économiques et au changement climatique, tout en améliorant notre capacité à comprendre, surveiller et gérer les risques environnementaux et sociaux au sein de nos opérations.' },
  { title: 'Responsabilités sociétales', text: 'Encourager nos clients à assumer leurs responsabilités sociétales envers leurs parties prenantes et participer au développement local.' },
];

const impactThemes = [
  { title: 'Emplois et conditions de travail', text: "Le Groupe COFINA s'engage fermement à combattre le déficit d'emplois garantissant un minimum décent. Nous considérons la création d'emplois comme une thématique clé du développement durable, visant à créer des emplois de qualité avec un minimum décent, la productivité, le bien-être et l'attractivité." },
  { title: 'Genre', text: "Le Groupe COFINA reconnaît l'importance cruciale de l'égalité des genres. En accord avec notre ambition de devenir le modèle panafricain de la finance inclusive, nous nous engageons à jouer un rôle actif dans la promotion de l'émancipation des femmes et de l'égalité des chances." },
  { title: 'Changement climatique', text: 'Le changement climatique et ses risques pour les activités entrepreneuriales africaines sont des réalités incontournables. Le Groupe COFINA s\'engage à renforcer la résilience de ses clients face à ces défis.' },
  { title: 'Inclusion financière', text: "L'accès difficile au financement pour de nombreux entrepreneurs est la raison de la création de COFINA. Notre ambition est de promouvoir l'inclusion financière sur le continent africain chaque jour davantage." },
  { title: 'Engagement sociétal', text: 'La responsabilité sociétale et la gestion de la performance globale sont cruciales pour passer de « ne pas nuire » à « faire du bien ». Chez COFINA, cet engagement se concrétise quotidiennement par notre proximité avec nos collaborateurs, clients, parties prenantes et communautés locales.', wide: true },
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

onMounted(() => {
  // La frise s'anime quand elle entre à l'écran (et se rejoue en y revenant)
  const observer = new IntersectionObserver(([entry]) => {
    showTimeline.value = entry.isIntersecting;
  }, { threshold: 0.3 });
  if (timelineRef.value) observer.observe(timelineRef.value);
});
</script>

<template>
  <div class="bg-gray-50 font-sans text-gray-800 pb-10 overflow-x-hidden">

    <!-- ===== HERO ===== -->
    <section class="relative">
      <div class="h-80 md:h-120 overflow-hidden">
        <img
          :src="heroImage"
          alt="Une conseillère COFINA Togo accompagne un commerçant"
          class="w-full h-full object-cover object-center"
        />
        <div class="absolute inset-0 bg-linear-to-t from-black/70 via-black/30 to-black/10" />
      </div>
      <div class="absolute inset-x-0 bottom-20 md:bottom-24 text-center px-4">
        <h1 class="text-white text-4xl md:text-6xl font-black uppercase tracking-tight drop-shadow-lg">
          Nous connaître
        </h1>
      </div>
      <div class="absolute -bottom-14 left-1/2 -translate-x-1/2">
        <div class="bg-white p-2 rounded-full shadow-xl">
          <div class="w-28 h-28 md:w-32 md:h-32 rounded-full border-4 border-primary bg-white flex items-center justify-center">
            <img :src="cofina_logo" alt="Logo COFINA Togo" class="w-16 md:w-20 h-auto">
          </div>
        </div>
      </div>
    </section>

    <!-- ===== ADN ===== -->
    <section class="pt-24 pb-12 px-6 max-w-6xl mx-auto text-center">
      <ScrollReveal animation="fade-up">
        <p class="text-xl md:text-2xl font-semibold text-gray-800 max-w-3xl mx-auto mb-10 leading-snug">
          Notre culture d'entreprise repose sur <span class="text-primary">4 composantes principales</span>,
          définies comme les 4 piliers de notre ADN :
        </p>
      </ScrollReveal>

      <ScrollReveal :stagger="true" :stagger-delay="120" class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-5">
        <button
          v-for="pillar in pillars"
          :key="pillar.title"
          type="button"
          class="bg-primary text-white px-4 py-8 rounded-2xl flex flex-col items-center justify-center transition-all hover:-translate-y-1 hover:shadow-xl hover:bg-red-700 shadow-md"
          :class="pillar.anchor ? 'cursor-pointer' : 'cursor-default'"
          @click="scrollTo(pillar.anchor)"
        >
          <component :is="pillar.icon" class="w-10 h-10 mb-3" />
          <span class="text-base md:text-lg font-bold uppercase tracking-wide">{{ pillar.title }}</span>
        </button>
      </ScrollReveal>
    </section>

    <!-- ===== VISION / MISSION ===== -->
    <section id="vision" class="py-12 px-6 max-w-6xl mx-auto grid md:grid-cols-2 gap-10 scroll-mt-28">
      <ScrollReveal animation="fade-left" class="text-center group">
        <div class="w-44 h-44 mx-auto rounded-full overflow-hidden border-8 border-white mb-6 shadow-lg transition-transform group-hover:scale-105 duration-500">
          <img src="../../assets/images/about_images/african-american-business-woman-holding-laptop-standing-by-window.jpg" class="w-full h-full object-cover" alt="Vision" />
        </div>
        <h2 class="text-2xl md:text-3xl font-black uppercase">Notre <span class="text-primary">vision</span></h2>
        <div class="flex items-center justify-center my-3">
          <div class="h-px bg-gray-300 w-12"></div>
          <EyeIcon class="w-5 h-5 mx-3 text-primary" />
          <div class="h-px bg-gray-300 w-12"></div>
        </div>
        <p class="italic text-gray-700 text-lg font-medium px-4">« Être le modèle panafricain de la finance inclusive »</p>
      </ScrollReveal>

      <ScrollReveal animation="fade-right" class="text-center group">
        <div class="w-44 h-44 mx-auto rounded-full overflow-hidden border-8 border-white mb-6 shadow-lg transition-transform group-hover:scale-105 duration-500">
          <img src="../../assets/images/about_images/business-hands-joined-together-teamwork.jpg" class="w-full h-full object-cover" alt="Mission" />
        </div>
        <h2 class="text-2xl md:text-3xl font-black uppercase">Notre <span class="text-primary">mission</span></h2>
        <div class="flex items-center justify-center my-3">
          <div class="h-px bg-gray-300 w-12"></div>
          <TargetIcon class="w-5 h-5 mx-3 text-primary" />
          <div class="h-px bg-gray-300 w-12"></div>
        </div>
        <p class="italic text-gray-700 text-lg font-medium px-4">« Créer de la valeur ajoutée pour nos partenaires et participer durablement au développement du continent africain »</p>
      </ScrollReveal>
    </section>

    <!-- ===== VALEURS ===== -->
    <section id="valeurs" class="bg-white py-12 px-6 scroll-mt-28">
      <div class="max-w-6xl mx-auto">
        <div class="text-center mb-10">
          <h2 class="text-2xl md:text-3xl font-black uppercase">Nos <span class="text-primary">valeurs</span></h2>
          <div class="flex items-center justify-center mt-2">
             <div class="h-px bg-gray-300 w-12"></div>
             <StarIcon class="w-5 h-5 mx-3 text-primary" />
             <div class="h-px bg-gray-300 w-12"></div>
          </div>
        </div>

        <div class="grid md:grid-cols-2 gap-10 items-center">
          <ScrollReveal :stagger="true" :stagger-delay="150" class="space-y-6">
            <h3 class="font-bold text-gray-500 uppercase tracking-widest text-sm">Valeurs du Groupe COFINA : 2R - 2S - 2I</h3>
            <div v-for="val in values" :key="val.code" class="flex items-center gap-6 group">
              <span class="text-5xl font-black text-primary w-20 opacity-90 group-hover:opacity-100 transition-opacity">{{ val.code }}</span>
              <div class="h-12 w-0.5 bg-gray-200 group-hover:bg-primary transition-colors"></div>
              <span class="text-xl md:text-2xl font-bold text-gray-800">{{ val.labels }}</span>
            </div>
          </ScrollReveal>
          <ScrollReveal animation="fade-right">
            <div class="rounded-2xl overflow-hidden shadow-2xl rotate-1 hover:rotate-0 transition-transform duration-700">
              <img src="../../assets/images/about_images/successful-happy-business-team.jpg" alt="Équipe COFINA" />
            </div>
          </ScrollReveal>
        </div>
      </div>
    </section>

    <!-- ===== NOTRE HISTOIRE ===== -->
    <section ref="timelineRef" class="py-12 px-6 bg-gray-900 overflow-hidden">
      <div class="max-w-6xl mx-auto text-center">
        <h2 class="text-2xl md:text-3xl font-black uppercase text-white mb-10">Notre <span class="text-primary">histoire</span></h2>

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
              <p class="mt-4 text-3xl font-black text-white group-hover:text-primary transition-colors">{{ event.year }}</p>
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
            <p class="text-2xl font-black text-white">{{ event.year }}</p>
            <p class="text-sm text-gray-300">{{ event.text }}</p>
          </li>
        </ol>
      </div>
    </section>

    <!-- ===== NOS ENGAGEMENTS (RSE) ===== -->
    <div class="bg-primary py-4 text-center text-white font-black text-xl md:text-2xl uppercase tracking-widest shadow-lg">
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
    <section class="max-w-6xl mx-auto py-10 px-6 grid md:grid-cols-2 gap-10 items-center">
      <ScrollReveal animation="fade-left" :once="false">
        <div class="rounded-2xl overflow-hidden shadow-2xl">
          <img :src="engagementImage" alt="Une conseillère COFINA Togo sur le terrain avec des producteurs" class="w-full h-full object-cover" />
        </div>
      </ScrollReveal>
      <ScrollReveal animation="fade-right" :once="false">
        <div class="text-base text-gray-700 leading-relaxed space-y-4">
          <p class="font-semibold text-gray-900">
            La démarche RSE du Groupe COFINA s'inscrit dans une optique volontariste qui vise à répondre aux exigences environnementales, sociales (E&S) et de bonne gouvernance vis-à-vis de nos clients, nos partenaires, nos actionnaires, nos collaborateurs et toutes nos parties prenantes.
          </p>
          <p>
            Afin de concrétiser sa mission et les engagements d'impact intrinsèques à son cœur de métier, le Groupe COFINA a adopté une Politique de gestion E&S formalisant son intention d'avoir un impact positif interne et externe et spécifiant ses engagements clés.
          </p>
        </div>
      </ScrollReveal>
    </section>

    <!-- Engagements clés -->
    <section class="max-w-6xl mx-auto py-10 px-6">
      <ScrollReveal animation="fade-up" :once="false">
        <h3 class="text-center text-2xl md:text-3xl font-black mb-8 uppercase">Nos engagements <span class="text-primary">clés</span></h3>
      </ScrollReveal>
      <div class="grid md:grid-cols-3 gap-6">
        <ScrollReveal
          v-for="(commitment, i) in keyCommitments"
          :key="i"
          animation="fade-up"
          :delay="i * 120"
          :once="false"
        >
          <div class="group h-full bg-white border-l-4 border-primary px-6 py-5 shadow-sm hover:shadow-md transition-shadow rounded-r-xl">
            <div class="flex items-start gap-4">
              <CheckCircleIcon class="w-6 h-6 text-primary shrink-0 mt-1 group-hover:scale-110 transition-transform" />
              <p class="text-base text-gray-700 leading-snug font-medium">{{ commitment }}</p>
            </div>
          </div>
        </ScrollReveal>
      </div>
    </section>

    <!-- Performance globale -->
    <section class="max-w-6xl mx-auto py-10 px-6">
      <ScrollReveal animation="fade-up" :once="false">
        <h3 class="text-2xl md:text-3xl font-black mb-4 uppercase text-center">Performance globale <span class="text-primary">interne et externe</span></h3>
        <p class="text-base text-gray-600 mb-8 text-center font-semibold">L'engagement RSE du Groupe COFINA se manifeste ainsi à travers une double perspective d'impact positif :</p>
      </ScrollReveal>

      <div class="grid md:grid-cols-2 gap-6">
        <ScrollReveal animation="fade-left" :once="false">
          <div class="h-full bg-white rounded-2xl shadow-md p-6 space-y-3">
            <h4 class="text-lg font-bold text-primary flex items-center gap-2">
              <span class="inline-block w-3 h-3 bg-primary rounded-full"></span> En interne
            </h4>
            <p class="text-base text-gray-700 leading-relaxed">
              Une organisation respectueuse et inclusive, ancrée dans l'égalité des genres, la formation continue, l'emploi de qualité, la préservation de l'environnement, une offre de produits et services qui assurent notre performance sociale.
            </p>
          </div>
        </ScrollReveal>

        <ScrollReveal animation="fade-right" :once="false">
          <div class="h-full bg-white rounded-2xl shadow-md p-6 space-y-3">
            <h4 class="text-lg font-bold text-primary flex items-center gap-2">
              <span class="inline-block w-3 h-3 bg-primary rounded-full"></span> En externe
            </h4>
            <p class="text-base text-gray-700 leading-relaxed">
              La culture de relations fondées sur l'inclusivité, la protection des clients, l'évaluation de l'impact environnemental et social, la sensibilisation, la coopération avec nos clients, fournisseurs et autres parties prenantes et l'engagement pour le développement local.
            </p>
          </div>
        </ScrollReveal>
      </div>
    </section>

    <!-- Politique E&S -->
    <section class="max-w-6xl mx-auto py-10 px-6">
      <ScrollReveal animation="fade-up" :once="false">
        <h3 class="text-2xl md:text-3xl font-black mb-4 uppercase text-center">Politique de gestion <span class="text-primary">E&S</span></h3>
        <p class="text-base text-gray-600 mb-8 text-center">La politique de gestion E&S du Groupe COFINA comprend 5 engagements clés :</p>
      </ScrollReveal>

      <div class="space-y-4">
        <ScrollReveal
          v-for="(item, i) in esPolicy"
          :key="item.title"
          :animation="i % 2 === 0 ? 'fade-left' : 'fade-right'"
          :once="false"
        >
          <div class="bg-white border-l-4 border-primary px-6 py-4 shadow-sm hover:shadow-md transition-shadow rounded-r-xl">
            <h4 class="font-bold text-gray-900 text-lg mb-1">{{ i + 1 }}. {{ item.title }}</h4>
            <p class="text-base text-gray-700">{{ item.text }}</p>
          </div>
        </ScrollReveal>
      </div>
    </section>

    <!-- Thématiques d'impact -->
    <section class="max-w-6xl mx-auto py-10 px-6">
      <ScrollReveal animation="fade-up" :once="false">
        <h3 class="text-2xl md:text-3xl font-black mb-4 uppercase text-center">Nos 5 thématiques <span class="text-primary">d'impact</span></h3>
        <p class="text-base text-gray-600 mb-8 text-center">Notre démarche RSE s'articule autour de 3 axes : économique, social et environnemental</p>
      </ScrollReveal>

      <div class="grid md:grid-cols-3 gap-6">
        <ScrollReveal
          v-for="(theme, i) in impactThemes"
          :key="theme.title"
          animation="fade-zoom"
          :delay="(i % 3) * 120"
          :once="false"
          :class="theme.wide ? 'md:col-span-2' : ''"
        >
          <div class="h-full bg-white p-6 rounded-2xl shadow-md border-t-4 border-primary hover:-translate-y-1 hover:shadow-xl transition-all duration-300">
            <h4 class="font-bold text-lg text-primary mb-2">{{ theme.title }}</h4>
            <p class="text-base text-gray-700 leading-relaxed">{{ theme.text }}</p>
          </div>
        </ScrollReveal>
      </div>
    </section>

    <!-- ===== EMPREINTE PANAFRICAINE ===== -->
    <ScrollReveal animation="fade-up">
      <div class="text-center mt-6 mb-4 px-6">
        <h2 class="text-3xl md:text-4xl font-black text-gray-900 uppercase tracking-tight">
          Notre empreinte <span class="text-primary">panafricaine</span>
        </h2>
        <div class="w-24 h-1 bg-primary mx-auto mt-4"></div>
        <p class="text-gray-600 text-base mt-6 max-w-2xl mx-auto">
          Présent dans 9 pays d'Afrique et en France, le Groupe COFINA accompagne l'émergence des entrepreneurs
          africains.
        </p>
      </div>
    </ScrollReveal>
    <PanAfricanMap></PanAfricanMap>

  </div>
</template>
