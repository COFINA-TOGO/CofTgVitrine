<script setup lang="ts">

import { ref, onMounted, nextTick } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { ChevronDown } from 'lucide-vue-next'
import api from '../utils/api'
import ChatBot from '../components/ChatBot.vue'
import logoCsf from '../assets/filiale-csf.png'
import logoFerili from '../assets/filiale-ferili.png'
import logoFinelle from '../assets/filiale-finelle.png'
import logoLogilis from '../assets/filiale-logilis.png'


const mobileMenuOpen = ref(false)
const simulateursDropdownOpen = ref(false)
const mobileSimulateursOpen = ref(false)
const route = useRoute()

// Entités du groupe COFINA, classées par ordre alphabétique.
// `flag` : drapeau rond ; `logo` : logo de marque affiché en entier ; `label` : initiales de secours.
const filiales: { name: string; url: string; flag?: string; logo?: string; label?: string }[] = [
  { name: 'COFINA Burkina', flag: 'https://flagcdn.com/w80/bf.png', url: 'https://www.cofinaburkina.com' },
  { name: 'COFINA Congo', flag: 'https://flagcdn.com/w80/cg.png', url: 'https://www.cofinacongo.com' },
  { name: 'COFINA Côte d\'Ivoire', flag: 'https://flagcdn.com/w80/ci.png', url: 'https://www.cofinacotedivoire.com' },
  { name: 'COFINA Gabon', flag: 'https://flagcdn.com/w80/ga.png', url: 'https://www.cofinagabon.com' },
  { name: 'COFINA Guinée', flag: 'https://flagcdn.com/w80/gn.png', url: 'https://www.cofinaguinee.com' },
  { name: 'COFINA Mali', flag: 'https://flagcdn.com/w80/ml.png', url: 'https://www.cofinamali.com' },
  { name: 'COFINA Sénégal', flag: 'https://flagcdn.com/w80/sn.png', url: 'https://www.cofinasenegal.com' },
  { name: 'COFINA Togo', flag: 'https://flagcdn.com/w80/tg.png', url: 'https://www.cofinatogo.com' },
  { name: 'CSF – COFINA Services France', logo: logoCsf, label: 'CSF', url: 'https://www.cofinaservicesfrance.com/' },
  { name: 'FERILI', logo: logoFerili, label: 'FE', url: 'https://www.groupeferili.com/' },
  { name: 'FIN\'Elle', logo: logoFinelle, label: 'FI', url: 'https://www.fin-elle.com/' },
  { name: 'LOGILIS', logo: logoLogilis, label: 'LO', url: 'https://www.logilis-ci.com/' },
]

// Fermer le dropdown
const closeDropdown = () => {
  simulateursDropdownOpen.value = false
}

// Annonce defilante
const filialesScrollRef = ref<HTMLElement | null>(null)
const announcement = ref<any>(null)

const fetchAnnouncement = async () => {
  try {
    const response = await api.get('/announcements')
    const list = response.data.data || response.data
    // Prendre la premiere annonce publiee (la plus recente, l'API trie par id desc)
    const published = list.find((a: any) => a.is_published)
    if (published) {
      announcement.value = published
    }
  } catch (error) {
    console.error('Erreur lors du chargement de l\'annonce', error)
  }
}

onMounted(async () => {
  fetchAnnouncement()
  await nextTick()
  if (filialesScrollRef.value) {
    const children = Array.from(filialesScrollRef.value.children) as HTMLElement[]
    const oneCopyWidth = children
      .slice(0, filiales.length)
      .reduce((sum, child) => sum + child.getBoundingClientRect().width, 0)
    filialesScrollRef.value.style.setProperty('--scroll-distance', `-${Math.ceil(oneCopyWidth)}px`)
  }
})

</script>


<template>
  <div class="min-h-screen flex flex-col font-sans bg-gray-50">
<header class="fixed top-0 ml-0 w-full z-50 bg-primary shadow-lg text-white">
  <!-- Bande annonces + réseaux sociaux -->
  <div
    v-if="announcement"
    id="annonces"
    class="flex items-center justify-between px-4 py-1 bg-[#F3F3F3] text-secondary border-b border-gray-200 overflow-hidden"
  >
    <!-- Annonce défilante : part du bord droit et défile jusqu'à sortir entièrement à gauche
         (padding-left: 100 % du conteneur), durée proportionnelle à la longueur du texte -->
    <div class="flex-1 overflow-hidden marquee-container">
      <div
        class="animate-marquee whitespace-nowrap text-sm font-medium"
        :style="{ animationDuration: `${Math.max(15, (announcement.content?.length || 0) * 0.18)}s` }"
      >
        {{ announcement.content }}
      </div>
    </div>

   <div class="flex gap-2 ml-4 items-center shrink-0">

    <!-- Facebook -->
    <a href="https://www.facebook.com/share/1A8AURXRrs/?mibextid=wwXIfr" target="_blank" rel="noopener"
       aria-label="Facebook"
       class="w-7 h-7 rounded-full bg-[#1877F2] text-white text-sm flex items-center justify-center hover:scale-110 transition-transform duration-200">
        <i class="fab fa-facebook-f"></i>
    </a>

    <!-- LinkedIn -->
    <a href="https://www.linkedin.com/company/101791086/admin/dashboard/" target="_blank" rel="noopener"
       aria-label="LinkedIn"
       class="w-7 h-7 rounded-full bg-[#0A66C2] text-white text-sm flex items-center justify-center hover:scale-110 transition-transform duration-200">
        <i class="fab fa-linkedin-in"></i>
    </a>

    <!-- WhatsApp -->
    <a href="https://wa.me/22892686060" target="_blank" rel="noopener"
       aria-label="WhatsApp"
       class="w-7 h-7 rounded-full bg-[#25D366] text-white text-sm flex items-center justify-center hover:scale-110 transition-transform duration-200">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Application COFINA Mobile+ -->
    <a href="https://play.google.com/store/apps/details?id=com.smartsolutionomb.app&hl=fr" target="_blank" rel="noopener"
        class="ml-2 hover:scale-105 transition-transform duration-200 inline-flex items-center gap-1.5 text-secondary">
        <img src="../assets/cofina-signe.png" alt="COFINA" class="h-5 w-5 object-contain">
        <span class="text-xs font-semibold whitespace-nowrap">COFINA Mobile+</span>
    </a>
</div>


  </div>

  <!-- Bande principale -->
  <div class="bg-primary">
    <div class="mx-auto px-4 lg:px-8">
      <div class="flex items-center justify-between py-3">
        <!-- Logo officiel en couleurs posé sur une pastille blanche (comme le site COFINA Côte d'Ivoire),
             avec une marge autour du logo pour respecter la zone de protection de la charte -->
        <RouterLink
          class="shrink-0 mr-4 bg-white rounded-xl px-3 py-1.5 shadow-sm cursor-pointer"
          to="/"
        >
          <img
            src="../assets/cofina-logo-couleur.png"
            alt="COFINA Togo"
            class="h-9 lg:h-11 w-auto object-contain"
          />
        </RouterLink>

        <!-- Navigation Desktop -->
        <nav class="hidden lg:flex items-center gap-1 xl:gap-1 flex-1 justify-center">

          <RouterLink
              to="/"
              class="text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-white hover:text-primary transition-all duration-300"
              exact-active-class="bg-white !text-primary"
          >
              Accueil
          </RouterLink>


          <RouterLink
            to="/a-propos"
            class="text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-white hover:text-primary transition-all duration-300"
            active-class="bg-white !text-primary"
          >
            Nous connaître
          </RouterLink>

          <!-- Menu déroulant Simulateurs -->
          <div
            class="relative"
            @mouseenter="simulateursDropdownOpen = true"
            @mouseleave="simulateursDropdownOpen = false"
          >
            <button
              class="text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-white hover:text-primary transition-all duration-300 flex items-center gap-1"
              :class="{ 'bg-white! text-primary!': route.path.startsWith('/simulateurs') }"
            >
              Simulateurs & convertisseur
              <ChevronDown :size="16" :class="{'rotate-180': simulateursDropdownOpen}" class="transition-transform duration-300" />
            </button>

            <!-- Dropdown menu - conteneur avec padding pour éviter le gap -->
            <div
              v-show="simulateursDropdownOpen"
              class="absolute top-full left-0 pt-2 z-50"
            >
              <div class="w-56 bg-white rounded-lg shadow-xl border border-gray-200 py-2 animate-dropdown">
                <RouterLink
                  to="/simulateurs-dat"
                  class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors"
                  @click="closeDropdown"
                >
                  <div class="font-medium">Simulateur de DAT</div>
                </RouterLink>

                <div class="border-t border-gray-100 my-1"></div>

                <RouterLink
                  to="/simulateurs"
                  class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors"
                  @click="closeDropdown"
                >
                  <div class="font-medium">Simulateur de crédit</div>
                </RouterLink>

                <div class="border-t border-gray-100 my-1"></div>

                <RouterLink
                  to="/simulateurs-convertisseur-devise"
                  class="block px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 hover:text-primary transition-colors"
                  @click="closeDropdown"
                >
                  <div class="font-medium">Convertisseur de devise</div>
                </RouterLink>

              </div>
            </div>
          </div>


          <RouterLink
            to="/carrieres"
            class="text-white text-sm font-medium px-4 py-2 rounded-lg hover:bg-white hover:text-primary transition-all duration-300"
            active-class="bg-white !text-primary"
          >
            Nous rejoindre
          </RouterLink>

        </nav>

        <!-- Boutons Devenir client + Contact -->
        <div class="hidden lg:flex shrink-0 items-center gap-2">
          <RouterLink
            to="/services"
            class="inline-block text-primary bg-white px-5 py-1.5 rounded-full text-sm font-bold uppercase hover:bg-gray-100 hover:shadow-xl transition-all duration-300"
          >
            Devenir client
          </RouterLink>
          <RouterLink
            to="/contact"
            class="inline-block text-white border-2 border-white px-5 py-1 rounded-full text-sm font-bold hover:bg-white hover:text-primary transition-all duration-300"
          >
            Contact
          </RouterLink>
        </div>

        <!-- Menu Mobile Button -->
        <button
          class="lg:hidden text-white p-2 hover:bg-white hover:text-primary rounded transition-all"
          @click="mobileMenuOpen = !mobileMenuOpen"
        >
          <svg
            class="w-6 h-6"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              v-if="!mobileMenuOpen"
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 6h16M4 12h16M4 18h16"
            />
            <path
              v-else
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M6 18L18 6M6 6l12 12"
            />
          </svg>
        </button>
      </div>

      <!-- Navigation Mobile -->
      <nav
        v-if="mobileMenuOpen"
        class="lg:hidden space-y-2 border-t border-white/20 pt-4"
      >
        <RouterLink
          to="/"
          class="block text-white text-sm font-medium py-2 px-4 rounded hover:bg-white hover:text-primary transition-all"
          exact-active-class="bg-white !text-primary"
          @click="mobileMenuOpen = false"
        >
          Accueil
        </RouterLink>
        <RouterLink
          to="/a-propos"
          class="block text-white text-sm font-medium py-2 px-4 rounded hover:bg-white hover:text-primary transition-all"
          active-class="bg-white !text-primary"
          @click="mobileMenuOpen = false"
        >
          Nous connaître
        </RouterLink>

        <div>
          <button
            class="w-full flex items-center justify-between text-white text-sm font-medium py-2 px-4 rounded hover:bg-white hover:text-primary transition-all"
            :class="{'bg-white text-primary!': mobileSimulateursOpen}"
            @click="mobileSimulateursOpen = !mobileSimulateursOpen"
          >
            Simulateurs et convertisseur
            <ChevronDown :size="16" :class="{'rotate-180': mobileSimulateursOpen}" class="transition-transform duration-300" />
          </button>
          <div v-if="mobileSimulateursOpen" class="ml-4 mt-1 space-y-1">
            <RouterLink
              to="/simulateurs-dat"
              class="block text-white text-sm py-2 px-4 rounded hover:bg-white hover:text-primary transition-all"
              active-class="bg-white !text-primary"
              @click="mobileMenuOpen = false; mobileSimulateursOpen = false"
            >
              Simulateur de DAT
            </RouterLink>
            <RouterLink
              to="/simulateurs"
              class="block text-white text-sm py-2 px-4 rounded hover:bg-white hover:text-primary transition-all"
              active-class="bg-white !text-primary"
              @click="mobileMenuOpen = false; mobileSimulateursOpen = false"
            >
              Simulateur de crédit
            </RouterLink>
            <RouterLink
              to="/simulateurs-convertisseur-devise"
              class="block text-white text-sm py-2 px-4 rounded hover:bg-white hover:text-primary transition-all"
              active-class="bg-white !text-primary"
              @click="mobileMenuOpen = false; mobileSimulateursOpen = false"
            >
              Convertisseur de devise
            </RouterLink>
          </div>
        </div>


        <RouterLink
          to="/carrieres"
          class="block text-white text-sm font-medium py-2 px-4 mb-4 rounded hover:bg-white hover:text-primary transition-all"
          active-class="bg-white !text-primary"
          @click="mobileMenuOpen = false"
        >
          Nous rejoindre
        </RouterLink>


        <RouterLink
          to="/services"
          class="block text-primary text-sm font-bold uppercase py-2 px-4 bg-white rounded-full text-center mt-4"
          @click="mobileMenuOpen = false"
        >
          Devenir client
        </RouterLink>

        <RouterLink
          to="/contact"
          class="block text-white text-sm font-bold py-2 px-4 border-2 border-white rounded-full text-center mt-2 mb-4"
          @click="mobileMenuOpen = false"
        >
          Contact
        </RouterLink>
      </nav>
    </div>
  </div>
</header>


    <!-- Contenu principal -->
    <main class="flex-1 bg-gray-50 pt-24 lg:pt-28">
      <RouterView />
    </main>


    <!-- Chatbot -->
    <!-- <ChatBot /> -->

    <!-- Footer Cofina -->
    <footer class="bg-black text-white relative">
        <!-- Bordure bleue supérieure -->
        <div class="absolute top-0 left-0 right-0 h-1 bg-accent"></div>

        <div class="max-w-350 mx-auto px-4 lg:px-8 py-8 lg:py-10">
            <!-- Contenu principal du footer -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-11">
                <!-- Colonne 1: COFINA Togo -->
                <div>
                   <img src="../assets/images/accueil/loge_dark.png" alt="Logo COFINA Togo" class="w-48 mb-4" />
                   <p class="text-gray-400 text-sm leading-relaxed">
                        COFINA, Compagnie Financière Africaine créée en 2014, est une institution opérant dans le secteur de la mésofinance.
                   </p>
                </div>

                <!-- Colonne 2: Navigation -->
                <div>
                    <h3 class="text-white text-base font-bold mb-4 uppercase">
                        Navigation
                    </h3>
                    <ul class="space-y-2.5">
                        <li>
                            <a href="/" class="text-white text-sm hover:text-accent transition-colors duration-300">
                                Accueil
                            </a>
                        </li>
                        <li>
                            <a href="/a-propos" class="text-white text-sm hover:text-accent transition-colors duration-300">
                                Nous connaître
                            </a>
                        </li>
                        <li>
                            <a href="/services" class="text-white text-sm hover:text-accent transition-colors duration-300">
                                Produits & Services
                            </a>
                        </li>
                        <li>
                            <a href="/simulateurs" class="text-white text-sm hover:text-accent transition-colors duration-300">
                                Simulateurs
                            </a>
                        </li>
                        <li>
                            <a href="/carrieres" class="text-white text-sm hover:text-accent transition-colors duration-300">
                                Devenir Cofinois.e
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Colonne 3: Légal -->
                <div>
                    <h3 class="text-white text-base font-bold mb-4 uppercase">
                       Vous êtes
                    </h3>
                    <ul class="space-y-2.5">
                        <li>
                            <a href="/services/particuliers" class="text-white text-sm hover:text-accent transition-colors duration-300">
                                Particulier
                            </a>
                        </li>
                        <li>
                            <a href="/services/entreprises" class="text-white text-sm hover:text-accent transition-colors duration-300">
                                Entrepreneur
                            </a>
                        </li>
                     <!--    <li>
                            <a href="/cookies" class="text-white text-sm hover:text-accent transition-colors duration-300">
                                Cookies & données
                            </a>
                        </li> -->
                    </ul>
                </div>

                <!-- Colonne 5: Vous êtes -->
                <!-- <div> -->
                    <!-- <h3 class="text-white text-base font-bold mb-4 uppercase">
                         Légal
                    </h3>
                    <ul class="space-y-2.5">
                        <li>
                            <a href="/politique-confidentialite" class="text-white text-sm hover:text-accent transition-colors duration-300">
                                Politique de confidentialité
                            </a>
                        </li>
                        <li>
                            <a href="/mentions-legales" class="text-white text-sm hover:text-accent transition-colors duration-300">
                                Mentions légales
                            </a>
                        </li> -->
                     <!--    <li>
                            <a href="/cookies" class="text-white text-sm hover:text-accent transition-colors duration-300">
                                Cookies & données
                            </a>
                        </li> -->
                    <!-- </ul> -->
                <!-- </div> -->

                <!-- Colonne 4: Contacts -->
                <div>
                    <h3 class="text-white text-base font-bold mb-4 uppercase">
                        Call center
                    </h3>
                    <ul class="space-y-2.5">
                        <li class="text-gray-400 text-sm">
                            <span class="font-medium text-white">WhatsApp :</span>
                        <a href="https://wa.me/22892686060" class="hover:text-accent transition-colors duration-300">
                            +228 92 68 60 60
                        </a>
                        </li>
                        <li class="text-gray-400 text-sm">
                            <span class="font-medium text-white">Tél. :</span>
                        <a href="tel:+22892686060"  class="hover:text-accent transition-colors duration-300">
                            +228 92 68 60 60
                        </a>
                        </li>
                        <li class="text-gray-400 text-sm whitespace-nowrap">
                            <span class="font-medium text-white">Mail :</span>
                            <a href="mailto:service-client.tg@cofinacorp.com" class="hover:text-accent transition-colors duration-300">
                                service-client.tg@cofinacorp.com
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-16">

            <a href="/contact#map"
                class="flex items-center justify-between bg-white/5 border border-white/10 border-l-4 border-l-primary rounded-xl px-6 py-4 hover:bg-white/10 transition-all duration-300 group"
            >
                <div class="flex items-center gap-4">
                <div class="w-2 h-2 rounded-full bg-primary shrink-0" />
                <p class="text-gray-300 text-sm">
                    <span class="text-white font-bold">Trouver une agence près de chez vous</span>
                    — Carte interactive &amp; horaires d'ouverture
                </p>
                </div>
                <span class="text-primary text-sm font-bold whitespace-nowrap ml-6 group-hover:translate-x-1 transition-transform duration-300">
                Voir les agences →
                </span>
            </a>
            </div>

            <!-- Section des filiales COFINA (défilante) -->
            <div class="mt-12 pt-8  overflow-hidden">
                <div ref="filialesScrollRef" class="filiales-scroll">
                    <a
                      v-for="(filiale, index) in [...filiales, ...filiales, ...filiales, ...filiales]"
                      :key="index"
                      :href="filiale.url"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="text-center shrink-0 px-4 hover:opacity-80 transition-opacity"
                    >
                        <!-- Marque du groupe : logo entier, proportions respectées, sur une pastille blanche -->
                        <div
                            v-if="filiale.logo"
                            class="h-10 mx-auto mb-2 bg-white rounded-full px-3 flex items-center justify-center"
                        >
                            <img
                                :src="filiale.logo"
                                :alt="filiale.name"
                                class="h-7 w-auto max-w-[84px] object-contain"
                            />
                        </div>
                        <div v-else class="w-10 h-10 mx-auto mb-2 bg-white rounded-full flex items-center justify-center overflow-hidden">
                            <img
                                v-if="filiale.flag"
                                :src="filiale.flag"
                                :alt="filiale.name"
                                class="w-7 h-7 rounded-full object-cover"
                            />
                            <div
                                v-else
                                class="w-7 h-7 rounded-full bg-linear-to-br from-red-600 to-pink-500 flex items-center justify-center"
                            >
                                <span class="text-white text-[10px] font-bold">{{ filiale.label }}</span>
                            </div>
                        </div>
                        <p class="text-[10px] text-gray-400 font-medium whitespace-nowrap">{{ filiale.name }}</p>
                    </a>
                </div>
            </div>

            <!-- Ligne de séparation et copyright -->
            <div class="border-t border-gray-800 mt-4 pt-6">
                <p class="text-gray-500 text-sm text-center">
                    © {{ new Date().getFullYear() }} COFINA Togo. Tous droits réservés.
                </p>
            </div>
        </div>
    </footer>
  </div>
</template>

<style scoped>
/* Le texte part du bord droit du bandeau (padding-left: 100 % de la largeur du conteneur)
   et défile jusqu'à être entièrement sorti à gauche (-100 % de sa propre largeur, marge comprise) :
   il s'affiche donc toujours en entier, quelle que soit sa longueur. */
@keyframes marquee {
  0% { transform: translateX(0); }
  100% { transform: translateX(-100%); }
}

.animate-marquee {
  display: inline-block;
  white-space: nowrap;
  padding-left: 100%;
  animation: marquee 30s linear infinite;
  will-change: transform;
}

.marquee-container:hover .animate-marquee {
  animation-play-state: paused;
}

@keyframes dropdown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-dropdown {
  animation: dropdown 0.1s ease-out;
}

@keyframes scroll-filiales {
  from { transform: translateX(0); }
  to { transform: translateX(var(--scroll-distance, -50%)); }
}


.filiales-scroll {
  display: flex;
  animation: scroll-filiales 20s linear infinite;
  width: max-content;
}

.filiales-scroll:hover {
  animation-play-state: paused;
}
</style>
