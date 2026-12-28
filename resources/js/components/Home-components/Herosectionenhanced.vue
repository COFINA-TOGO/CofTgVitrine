<script setup>
import { onMounted, onUnmounted, ref } from 'vue'
import api from '../../utils/api'

// Images du slider
const slides = ref([])

// Charger les slides depuis l'API
const fetchSlides = async () => {
  try {
    const response = await api.get('/sliders?is_published=1')
    const data = response.data.data || response.data
    slides.value = data.map(item => ({
      id: item.id,
      image: item.slide_path,
      text: item.text || '',
      alt: `COFINA Togo - Slide ${item.id}`,
    })).reverse()
  } catch (error) {
    console.error('Erreur lors du chargement des slides', error)
  }
}

const currentSlide = ref(0)
const isTransitioning = ref(false)
let autoplayInterval = null

// Navigation vers la slide suivante
const nextSlide = () => {
  if (isTransitioning.value) return
  isTransitioning.value = true
  currentSlide.value = (currentSlide.value + 1) % slides.value.length
  setTimeout(() => {
    isTransitioning.value = false
  }, 500)
}

// Navigation vers la slide précédente
const prevSlide = () => {
  if (isTransitioning.value) return
  isTransitioning.value = true
  currentSlide.value = currentSlide.value === 0 ? slides.value.length - 1 : currentSlide.value - 1
  setTimeout(() => {
    isTransitioning.value = false
  }, 500)
}

// Aller à une slide spécifique
const goToSlide = index => {
  if (isTransitioning.value || currentSlide.value === index) return
  isTransitioning.value = true
  currentSlide.value = index
  setTimeout(() => {
    isTransitioning.value = false
  }, 500)
}

// Démarrer l'autoplay
const startAutoplay = () => {
  autoplayInterval = setInterval(() => {
    nextSlide()
  }, 5000) // 5 secondes
}

// Arrêter l'autoplay
const stopAutoplay = () => {
  if (autoplayInterval) {
    clearInterval(autoplayInterval)
    autoplayInterval = null
  }
}

// Lifecycle hooks
onMounted(async () => {
  await fetchSlides()
  if (slides.value.length > 0) {
    startAutoplay()
  }
})

onUnmounted(() => {
  stopAutoplay()
})
</script>

<template>
  <section class="relative bg-gray-50">
    <!-- Hero Slider Section : hauteur adaptée à chaque taille d'écran -->
    <div
      class="relative bg-linear-to-br from-secondary via-gray-800 to-black h-[380px] md:h-[440px] lg:h-[500px] 2xl:h-[600px] overflow-hidden"
      @mouseenter="stopAutoplay"
      @mouseleave="startAutoplay"
    >
      <!-- Images du slider -->
      <div class="absolute inset-0">
        <TransitionGroup name="slide">
          <div
            v-for="(slide, index) in slides"
            v-show="currentSlide === index"
            :key="slide.id"
            class="absolute inset-0"
          >
            <!-- object-position haut de cadre : les visages restent visibles quand l'image est recadrée -->
            <img
              :src="slide.image"
              :alt="slide.alt"
              :loading="index === 0 ? 'eager' : 'lazy'"
              class="w-full h-full object-cover object-[70%_25%] md:object-[center_25%]"
            >
            <!-- Dégradés de lisibilité : bas sur mobile, gauche sur tablette/ordinateur (le centre de l'image reste dégagé) -->
            <div class="absolute inset-0 bg-linear-to-t from-black/85 via-black/35 to-black/10 md:hidden" />
            <div class="absolute inset-0 hidden md:block bg-linear-to-r from-black/75 via-black/30 to-transparent" />
            <div class="absolute inset-x-0 bottom-0 h-1/3 hidden md:block bg-linear-to-t from-black/40 to-transparent" />
          </div>
        </TransitionGroup>
      </div>

      <!-- Contenu du Hero : bloc aligné à gauche, en bas, pour ne pas recouvrir les visages -->
      <div class="relative z-10 h-full flex items-end">
        <div class="px-4 lg:px-10 w-full pb-10 sm:pb-12 md:pb-16 lg:pb-20">
          <div class="max-w-md md:max-w-lg lg:max-w-xl text-left">
            <span class="block w-12 h-1 bg-primary mb-4 rounded-full" />
            <!-- Titre principal -->
            <h1
              :key="currentSlide"
              class="text-white font-extrabold text-2xl sm:text-3xl md:text-4xl lg:text-5xl leading-tight drop-shadow-lg animate-fade-in"
            >
              {{ slides[currentSlide]?.text || 'Bienvenue chez COFINA Togo' }}
            </h1>

            <!-- Boutons CTA -->
            <div class="flex flex-col sm:flex-row gap-3 sm:gap-4 pt-5 md:pt-7 animate-fade-in-delay-2">
              <router-link
                to="/services"
                class="inline-flex items-center justify-center bg-primary text-white px-6 py-3 sm:px-7 sm:py-3.5 rounded-lg text-sm sm:text-base font-bold hover:bg-secondary transition-all duration-300"
              >
                Découvrir nos produits
              </router-link>
              <router-link
                to="/contact#map"
                class="inline-flex items-center justify-center bg-transparent text-white px-6 py-3 sm:px-7 sm:py-3.5 rounded-lg text-sm sm:text-base font-bold border-2 border-white hover:bg-white hover:text-primary transition-all duration-300"
              >
                Trouver une agence
              </router-link>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>
</template>

<style scoped>
/* Transitions pour le slider */
.slide-enter-active,
.slide-leave-active {
  transition: all 0.5s ease-in-out;
}

.slide-enter-from {
  transform: translateX(100%);
}

.slide-leave-to {
  transform: translateX(-100%);
}

/* Animations pour le texte */
@keyframes fadeIn {
  from {
    opacity: 0;
    transform: translateY(20px);
  }

  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-fade-in {
  animation: fadeIn 0.8s ease-out;
}

.animate-fade-in-delay {
  animation: fadeIn 0.8s ease-out 0.2s both;
}

.animate-fade-in-delay-2 {
  animation: fadeIn 0.8s ease-out 0.4s both;
}

/* Ombre personnalisée pour les cartes */
.hover\:shadow-3xl:hover {
  box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 30%);
}
</style>
