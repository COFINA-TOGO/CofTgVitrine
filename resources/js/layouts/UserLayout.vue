<script setup lang="ts">
import { computed, onMounted, ref, watch } from 'vue'
import { RouterLink, useRoute } from 'vue-router'
import { ChevronDown, Lock, Mail, Menu, Phone, X } from 'lucide-vue-next'
import api from '../utils/api'
import { menu, PREMIUM_URL, type MenuItem } from '../data/menu'
import { filiales } from '../data/filiales'

const route = useRoute()
const mobileOpen = ref(false)
const openSection = ref('')
// Masque le sous-menu après un clic (il resterait ouvert tant que la souris est dessus).
const closed = ref(false)

watch(() => route.fullPath, () => {
  mobileOpen.value = false
  openSection.value = ''
})

const isActive = (item: MenuItem) => {
  if (item.label === 'Notre réseau') return route.hash === '#reseau'
  if (item.to === '/') return route.path === '/'
  const paths = [item.to, ...(item.children || []).map(c => c.to)].filter(Boolean) as string[]
  return route.hash !== '#reseau' && paths.some(p => route.path === p.split('#')[0] || route.path.startsWith(p.split('#')[0] + '/'))
}

const dropdownClick = () => {
  closed.value = true
  ;(document.activeElement as HTMLElement | null)?.blur()
}

const announcement = ref<any>(null)

onMounted(async () => {
  try {
    const response = await api.get('/announcements')
    const list = response.data.data || response.data
    announcement.value = list.find((a: any) => a.is_published) || null
  } catch (error) {
    console.error('Erreur lors du chargement de l\'annonce', error)
  }
})

const year = computed(() => new Date().getFullYear())

const socials = [
  { label: 'Facebook', icon: 'fab fa-facebook-f', url: 'https://www.facebook.com/share/1A8AURXRrs/?mibextid=wwXIfr' },
  { label: 'LinkedIn', icon: 'fab fa-linkedin-in', url: 'https://www.linkedin.com/company/101791086/' },
  { label: 'WhatsApp', icon: 'fab fa-whatsapp', url: 'https://wa.me/22892686060' },
]
</script>

<template>
  <div class="min-h-screen flex flex-col font-sans bg-white">
    <!-- Barre de contacts -->
    <div class="bg-gray-100 text-secondary text-xs border-b border-gray-200">
      <div class="px-4 lg:px-10 min-h-9 flex items-center justify-between gap-4">
        <div class="flex items-center gap-5">
          <a href="tel:+22892686060" class="flex items-center gap-1.5 hover:text-primary whitespace-nowrap"><Phone :size="13" />+228 92 68 60 60</a>
          <a href="mailto:service-client.tg@cofinacorp.com" class="hidden md:flex items-center gap-1.5 hover:text-primary"><Mail :size="13" />service-client.tg@cofinacorp.com</a>
        </div>
        <div class="flex items-center gap-4">
          <RouterLink to="/contact#map" class="hidden sm:block hover:text-primary">Trouver une agence</RouterLink>
          <RouterLink to="/faq" class="hover:text-primary">FAQ</RouterLink>
          <a :href="PREMIUM_URL" class="flex items-center gap-1 hover:text-primary whitespace-nowrap"><Lock :size="12" />Accès Premium</a>
          <span class="hidden sm:flex items-center gap-3 pl-1">
            <a v-for="s in socials" :key="s.label" :href="s.url" :aria-label="s.label" target="_blank" rel="noopener" class="text-sm hover:text-primary"><i :class="s.icon"></i></a>
          </span>
        </div>
      </div>
    </div>

    <header class="sticky top-0 z-50 bg-white shadow-sm">
      <div class="px-4 lg:px-10 h-16 lg:h-20 flex items-center justify-between gap-4">
        <RouterLink to="/" class="shrink-0">
          <img src="../assets/cofina-logo-couleur.png" alt="COFINA Togo" class="h-9 lg:h-12 w-auto" />
        </RouterLink>
        <div class="flex items-center gap-2">
          <a href="https://play.google.com/store/apps/details?id=com.smartsolutionomb.app&hl=fr" target="_blank" rel="noopener"
             class="hidden md:inline-flex items-center gap-2 border border-gray-300 rounded-full px-4 py-2 text-sm font-semibold text-gray-800 hover:border-primary hover:text-primary">
            <img src="../assets/cofina-signe.png" alt="" class="h-4 w-4 object-contain" />COFINA Mobile+
          </a>
          <RouterLink to="/services" class="bg-primary text-white rounded-full px-4 lg:px-5 py-2 text-sm font-bold hover:bg-gray-900">Devenir client</RouterLink>
          <button type="button" class="xl:hidden p-2 text-gray-800" :aria-label="mobileOpen ? 'Fermer le menu' : 'Ouvrir le menu'" :aria-expanded="mobileOpen" @click="mobileOpen = !mobileOpen">
            <component :is="mobileOpen ? X : Menu" :size="24" />
          </button>
        </div>
      </div>

      <!-- Menu ordinateur -->
      <nav class="hidden xl:block bg-primary text-white" aria-label="Menu principal">
        <ul class="px-7 flex items-stretch">
          <li v-for="item in menu" :key="item.label" class="relative group" @mouseleave="closed = false">
            <component :is="item.to ? RouterLink : 'button'" :to="item.to" :type="item.to ? undefined : 'button'"
              class="h-11 flex items-center gap-1 px-3 2xl:px-4 text-sm font-semibold hover:bg-black/15 cursor-pointer"
              :class="{ 'bg-black/20': isActive(item) }">
              {{ item.label }}
              <ChevronDown v-if="item.children || item.columns" :size="14" />
            </component>

            <div v-if="(item.children || item.columns) && !closed"
              class="invisible opacity-0 group-hover:visible group-hover:opacity-100 group-focus-within:visible group-focus-within:opacity-100 absolute left-0 top-full bg-white text-gray-800 shadow-xl border-t-2 border-gray-900 z-50">
              <ul v-if="item.children" class="w-64 py-2">
                <li v-for="link in item.children" :key="link.to">
                  <RouterLink :to="link.to" class="block px-4 py-2 text-sm hover:bg-gray-100 hover:text-primary" @click="dropdownClick">{{ link.label }}</RouterLink>
                </li>
              </ul>
              <div v-else class="flex gap-2 p-3">
                <div v-for="column in item.columns" :key="column.title" class="w-52">
                  <RouterLink :to="column.to" class="block px-3 py-2 text-sm font-bold text-primary border-b border-gray-200" @click="dropdownClick">{{ column.title }}</RouterLink>
                  <RouterLink v-for="link in column.links" :key="link.to" :to="link.to" class="block px-3 py-2 text-sm hover:bg-gray-100 hover:text-primary" @click="dropdownClick">{{ link.label }}</RouterLink>
                </div>
              </div>
            </div>
          </li>
        </ul>
      </nav>

      <!-- Menu téléphone et tablette -->
      <nav v-if="mobileOpen" class="xl:hidden border-t border-gray-200 bg-white max-h-[calc(100dvh-4rem)] overflow-y-auto" aria-label="Menu principal">
        <ul>
          <li v-for="item in menu" :key="item.label" class="border-b border-gray-100">
            <RouterLink v-if="!item.children && !item.columns" :to="item.to!" class="block px-4 py-3 font-semibold text-gray-800" :class="{ 'text-primary!': isActive(item) }" @click="mobileOpen = false">{{ item.label }}</RouterLink>
            <template v-else>
              <button type="button" class="w-full flex items-center justify-between px-4 py-3 font-semibold text-gray-800" :class="{ 'text-primary!': isActive(item) }" :aria-expanded="openSection === item.label" @click="openSection = openSection === item.label ? '' : item.label">
                {{ item.label }}<ChevronDown :size="18" :class="{ 'rotate-180': openSection === item.label }" />
              </button>
              <div v-if="openSection === item.label" class="bg-gray-50 pb-2">
                <RouterLink v-for="link in item.children" :key="link.to" :to="link.to" class="block px-7 py-2.5 text-sm text-gray-700" @click="mobileOpen = false">{{ link.label }}</RouterLink>
                <div v-for="column in item.columns" :key="column.title">
                  <RouterLink :to="column.to" class="block px-7 pt-3 pb-1 text-sm font-bold text-primary" @click="mobileOpen = false">{{ column.title }}</RouterLink>
                  <RouterLink v-for="link in column.links" :key="link.to" :to="link.to" class="block px-9 py-2.5 text-sm text-gray-700" @click="mobileOpen = false">{{ link.label }}</RouterLink>
                </div>
              </div>
            </template>
          </li>
        </ul>
      </nav>
    </header>

    <!-- Flash info -->
    <div v-if="announcement" id="annonces" class="flex items-stretch border-b border-gray-200 text-sm text-gray-700">
      <span class="shrink-0 bg-gray-900 text-white font-bold px-4 lg:px-10 py-1.5">Flash info</span>
      <div class="flex-1 overflow-hidden marquee-container py-1.5">
        <div class="animate-marquee" :style="{ animationDuration: `${Math.max(15, (announcement.content?.length || 0) * 0.18)}s` }">{{ announcement.content }}</div>
      </div>
    </div>

    <main class="flex-1">
      <RouterView />
    </main>

    <footer class="bg-gray-900 text-gray-300">
      <div class="px-4 lg:px-10 py-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
          <div>
            <img src="../assets/images/accueil/loge_dark.png" alt="COFINA Togo" class="w-44 mb-4" />
            <p class="text-sm leading-relaxed max-w-xs">COFINA, Compagnie Financière Africaine créée en 2014, est une institution de mésofinance.</p>
          </div>
          <div>
            <h3 class="text-white font-bold mb-3">Navigation</h3>
            <ul class="space-y-2 text-sm">
              <li v-for="item in menu.filter(i => i.to)" :key="item.label"><RouterLink :to="item.to!" class="hover:text-white">{{ item.label }}</RouterLink></li>
            </ul>
          </div>
          <div>
            <h3 class="text-white font-bold mb-3">Vous êtes</h3>
            <ul class="space-y-2 text-sm">
              <li><RouterLink to="/services/particuliers" class="hover:text-white">Particulier</RouterLink></li>
              <li><RouterLink to="/services/entreprises" class="hover:text-white">Entrepreneur ou PME</RouterLink></li>
              <li><a :href="PREMIUM_URL" class="hover:text-white">Client Premium</a></li>
              <li><RouterLink to="/faq" class="hover:text-white">Questions fréquentes</RouterLink></li>
            </ul>
          </div>
          <div>
            <h3 class="text-white font-bold mb-3">Call center</h3>
            <ul class="space-y-2 text-sm">
              <li><a href="tel:+22892686060" class="hover:text-white">+228 92 68 60 60</a></li>
              <li><a href="https://wa.me/22892686060" target="_blank" rel="noopener" class="hover:text-white">WhatsApp</a></li>
              <li class="break-all"><a href="mailto:service-client.tg@cofinacorp.com" class="hover:text-white">service-client.tg@cofinacorp.com</a></li>
              <li><RouterLink to="/contact#map" class="hover:text-white">Trouver une agence</RouterLink></li>
            </ul>
          </div>
        </div>

        <ul class="mt-10 pt-6 border-t border-white/10 flex flex-wrap gap-x-6 gap-y-3">
          <li v-for="filiale in filiales" :key="filiale.name">
            <a :href="filiale.url" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 text-xs hover:text-white">
              <img v-if="filiale.flag" :src="filiale.flag" alt="" class="w-6 h-6 rounded-full object-cover" />
              <span v-else class="h-6 bg-white rounded-full px-2 flex items-center"><img :src="filiale.logo" alt="" class="h-4 w-auto max-w-14 object-contain" /></span>
              {{ filiale.name }}
            </a>
          </li>
        </ul>
        <p class="mt-6 text-xs text-gray-500">© {{ year }} COFINA Togo. Tous droits réservés.</p>
      </div>
    </footer>
  </div>
</template>

<style scoped>
@keyframes marquee {
  0% { transform: translateX(0); }
  100% { transform: translateX(-100%); }
}
.animate-marquee {
  display: inline-block;
  white-space: nowrap;
  padding-left: 100%;
  animation: marquee 30s linear infinite;
}
.marquee-container:hover .animate-marquee { animation-play-state: paused; }
@media (prefers-reduced-motion: reduce) {
  .animate-marquee { animation: none; padding-left: 1rem; white-space: normal; }
}
</style>
