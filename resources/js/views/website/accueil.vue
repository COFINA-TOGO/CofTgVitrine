<script setup>

import Herosectionenhanced from '../../components/Home-components/Herosectionenhanced.vue'
import ProjectCta from '@/components/Home-components/ProjectCta.vue';
import Solutions from '@/components/Home-components/Solutions.vue';
import KeyFigures from '@/components/Home-components/KeyFigures.vue';
import KnowUs from '@/components/Home-components/KnowUs.vue';
import CTA from '@/components/Home-components/CTA.vue';
import Blog from '@/components/Home-components/Blog.vue';
import Faq from '@/components/Home-components/Faq.vue';
import ScrollReveal from '@/components/ScrollReveal.vue';
</script>

<template>
  <div class="overflow-x-hidden">
    <Herosectionenhanced />

    <!-- « Un projet en tête ? » remonté juste sous le hero -->
    <ScrollReveal animation="fade-up" :duration="500" :threshold="0.05">
      <ProjectCta />
    </ScrollReveal>

    <!-- Produits & Services avant « Nous connaître » -->
    <ScrollReveal animation="fade-up" :duration="500" :threshold="0.05">
      <Solutions />
    </ScrollReveal>

    <ScrollReveal animation="fade-zoom" :duration="600" :threshold="0.1">
      <KeyFigures />
    </ScrollReveal>

    <ScrollReveal animation="fade-up" :duration="500" :threshold="0.05">
      <KnowUs />
    </ScrollReveal>

    <ScrollReveal animation="fade-zoom" :duration="700">
      <CTA />
    </ScrollReveal>

    <ScrollReveal id="blog" animation="fade-up" :duration="700" :delay="100">
      <Blog />
    </ScrollReveal>

    <ScrollReveal animation="fade-up" :duration="600">
      <Faq />
    </ScrollReveal>
  </div>
</template>
