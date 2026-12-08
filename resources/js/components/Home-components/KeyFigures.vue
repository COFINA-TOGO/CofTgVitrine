<script setup lang="ts">
import { ref, onMounted, onUnmounted } from 'vue'
import { keyFigures } from '@/data/homeContent'

// Valeurs affichées, animées de 0 (ou année de départ) vers la valeur cible
const displayed = ref<number[]>(keyFigures.map(f => (f.isYear ? f.value - 30 : 0)))
const sectionRef = ref<HTMLElement | null>(null)
let observer: IntersectionObserver | null = null
let frame = 0

const animate = () => {
  const duration = 1800
  const start = performance.now()
  const from = [...displayed.value]

  const step = (now: number) => {
    const progress = Math.min((now - start) / duration, 1)
    const eased = 1 - Math.pow(1 - progress, 3)
    displayed.value = keyFigures.map((f, i) => Math.round(from[i] + (f.value - from[i]) * eased))
    if (progress < 1) frame = requestAnimationFrame(step)
  }
  frame = requestAnimationFrame(step)
}

const format = (value: number, isYear?: boolean) =>
  isYear ? String(value) : value.toLocaleString('fr-FR')

onMounted(() => {
  observer = new IntersectionObserver(([entry]) => {
    if (entry.isIntersecting) {
      animate()
      observer?.disconnect()
    }
  }, { threshold: 0.3 })
  if (sectionRef.value) observer.observe(sectionRef.value)
})

onUnmounted(() => {
  observer?.disconnect()
  cancelAnimationFrame(frame)
})
</script>

<template>
  <section ref="sectionRef" class="bg-primary py-12 md:py-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10 pointer-events-none">
      <div class="absolute -top-20 -right-20 w-80 h-80 bg-white rounded-full blur-3xl" />
      <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-white rounded-full blur-3xl" />
    </div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h2 class="text-white text-center text-2xl md:text-3xl font-black uppercase tracking-wide mb-10">
        Nos chiffres clés
      </h2>

      <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8">
        <div
          v-for="(figure, i) in keyFigures"
          :key="figure.label"
          class="figure-card text-center bg-white/10 backdrop-blur-sm rounded-2xl px-4 py-6 border border-white/20"
          :style="{ animationDelay: `${i * 150}ms` }"
        >
          <p class="text-white font-black text-4xl md:text-5xl leading-none mb-3 tabular-nums">
            {{ figure.prefix }}{{ format(displayed[i], figure.isYear) }}{{ figure.suffix }}
          </p>
          <p class="text-white/90 text-sm md:text-base font-medium leading-snug">
            {{ figure.label }}
          </p>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.figure-card {
  animation: pop-in 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
}

@keyframes pop-in {
  from { opacity: 0; transform: translateY(24px) scale(0.95); }
  to { opacity: 1; transform: none; }
}
</style>
