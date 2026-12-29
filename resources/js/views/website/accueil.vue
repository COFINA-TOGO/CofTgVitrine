<script setup>
import Herosectionenhanced from '@/components/Home-components/Herosectionenhanced.vue'
import AudienceEntry from '@/components/Home-components/AudienceEntry.vue'
import ProductHighlights from '@/components/Home-components/ProductHighlights.vue'
import PiBand from '@/components/Home-components/PiBand.vue'
import Markets from '@/components/Home-components/Markets.vue'
import BecomeClient from '@/components/Home-components/BecomeClient.vue'
import CTA from '@/components/Home-components/CTA.vue'
import ProjectCta from '@/components/Home-components/ProjectCta.vue'
import Blog from '@/components/Home-components/Blog.vue'
import KeyFigures from '@/components/Home-components/KeyFigures.vue'
</script>

<template>
  <!-- Structure reprise des filiales Côte d'Ivoire et Sénégal -->
  <div class="overflow-x-clip">
    <Herosectionenhanced />
    <AudienceEntry />
    <ProductHighlights />
    <PiBand />
    <Markets />
    <BecomeClient />
    <section class="bg-primary text-white px-4 lg:px-10 py-8 flex flex-col lg:flex-row lg:items-center gap-2 lg:gap-8">
      <h2 class="text-xl lg:text-2xl font-bold shrink-0">Notre ambition</h2>
      <p class="text-lg lg:text-2xl">« Être le modèle panafricain de la finance inclusive »</p>
    </section>
    <CTA />
    <ProjectCta />
    <Blog id="actualites" />
    <KeyFigures />
  </div>
</template>
