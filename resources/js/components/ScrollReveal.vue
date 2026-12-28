<script setup lang="ts">
// Les animations d'apparition ont été retirées (site plus sobre, contenu visible d'emblée).
// Le composant ne garde que le conteneur pour les pages qui l'utilisent.
defineProps<{
  id?: string
  animation?: string
  delay?: number
  duration?: number
  threshold?: number
  stagger?: boolean
  staggerDelay?: number
  once?: boolean
}>()
</script>

<template>
  <div :id="id"><slot /></div>
</template>
