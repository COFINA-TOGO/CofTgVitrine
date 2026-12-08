<script setup>

import Herosectionenhanced from '../../components/Home-components/Herosectionenhanced.vue'
import BecomeClient from '@/components/Home-components/BecomeClient.vue';
import Solutions from '@/components/Home-components/Solutions.vue';
import KeyFigures from '@/components/Home-components/KeyFigures.vue';
import CTA from '@/components/Home-components/CTA.vue';
import ProjectCta from '@/components/Home-components/ProjectCta.vue';
import PremiumSpace from '@/components/Home-components/PremiumSpace.vue';
import Blog from '@/components/Home-components/Blog.vue';
import Faq from '@/components/Home-components/Faq.vue';
import ScrollReveal from '@/components/ScrollReveal.vue';
</script>

<template>
  <!-- Ordre : Hero → Devenir client → Produits & services → Chiffres clés → Cofina Mobile+
       → Un projet en tête ? → Espace Premium → Actualités → FAQ -->
  <div class="overflow-x-hidden">
    <Herosectionenhanced />

    <ScrollReveal animation="fade-up" :duration="500" :threshold="0.05">
      <BecomeClient />
    </ScrollReveal>

    <ScrollReveal animation="fade-up" :duration="500" :threshold="0.05">
      <Solutions />
    </ScrollReveal>

    <ScrollReveal animation="fade-zoom" :duration="600" :threshold="0.1">
      <KeyFigures />
    </ScrollReveal>

    <ScrollReveal animation="fade-zoom" :duration="700">
      <CTA />
    </ScrollReveal>

    <ScrollReveal animation="fade-up" :duration="500" :threshold="0.05">
      <ProjectCta />
    </ScrollReveal>

    <ScrollReveal animation="fade-up" :duration="600" :threshold="0.05">
      <PremiumSpace />
    </ScrollReveal>

    <ScrollReveal id="blog" animation="fade-up" :duration="700" :delay="100">
      <Blog />
    </ScrollReveal>

    <ScrollReveal animation="fade-up" :duration="600">
      <Faq />
    </ScrollReveal>
  </div>
</template>
