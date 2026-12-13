<script setup>
import { useParallaxSection } from '@/Composables/useParallaxSection';

defineProps({
    image: {
        type: String,
        default: '/images/about/west-african-roots.webp',
    },

    title: {
        type: String,
        default: 'WEST\nAFRICAN\nROOTS',
    },

    paragraphs: {
        type: Array,
        default: () => [
            `ChòpnBlọk is a fast-casual restaurant concept that carefully unveils the West African culinary experience, serving fresh proteins, vegetables, grains, and beverages that are prepared under a West African flavor profile, packaged in a local, contemporary fashion.`,

            `Freshness and integrity are embedded in our culture. We selectively source our ingredients and work with partners to procure natural, high-quality ingredients.`,

            `At its core, ChòpnBlọk is the cultural crossroads where local communities and West African culinary traditions intersect, to deliver a convenient, hospitable food experience with exquisite taste.`,
        ],
    },
});

const { sectionRef: rootsElement } = useParallaxSection({
    imageSpeed: 0.13,
    contentSpeed: -0.18,
    maxImageShift: 90,
    maxContentShift: 120,
});
</script>

<template>
    <section
        ref="rootsElement"
        class="west-roots-section"
    >
        <div
            class="west-roots-background"
            :style="{ backgroundImage: `url('${image}')` }"
            aria-hidden="true"
        ></div>

        <div class="west-roots-overlay"></div>

        <div class="west-roots-container">
            <!-- Empty left column keeps the text on the right -->
            <div
                class="west-roots-image-space"
                aria-hidden="true"
            ></div>

            <div class="west-roots-content">
                <h2 class="west-roots-title">
                    {{ title }}
                </h2>

                <div class="west-roots-body">
                    <p
                        v-for="(paragraph, index) in paragraphs"
                        :key="index"
                        class="west-roots-paragraph"
                    >
                        {{ paragraph }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>