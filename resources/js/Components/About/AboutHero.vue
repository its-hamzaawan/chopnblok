<script setup>
import { useParallaxSection } from '@/Composables/useParallaxSection';

defineProps({
    title: {
        type: String,
        default: 'CHÒPNBLÒK',
    },

    location: {
        type: String,
        default: 'WEST AFRICA | X | HOUSTON, TEXAS',
    },

    image: {
        type: String,
        default: '/images/about/about-hero.webp',
    },
});

const { sectionRef: heroElement } = useParallaxSection({
    imageSpeed: 0.14,
    contentSpeed: -0.18,
    maxImageShift: 90,
    maxContentShift: 110,

    // Keep the variable names used by your current hero CSS.
    imageVariable: '--background-translate',
    contentVariable: '--content-translate',
});
</script>

<template>
    <section
        ref="heroElement"
        class="about-hero"
    >
        <div
            class="about-hero-background"
            :style="{ backgroundImage: `url('${image}')` }"
            aria-hidden="true"
        ></div>

        <div class="about-hero-overlay"></div>

        <div class="about-hero-content">
            <h1 class="about-hero-title">
                {{ title }}
            </h1>

            <p class="about-hero-location">
                | {{ location }} |
            </p>
        </div>
    </section>
</template>