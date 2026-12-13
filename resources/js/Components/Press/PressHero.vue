<script setup>
import { useParallaxSection } from '@/Composables/useParallaxSection.js';

const { sectionRef } = useParallaxSection({
    imageSpeed: 0.17,
    contentSpeed: 0.10,
    maxImageOffset: 90,
    maxContentOffset: 40,
});
</script>

<template>
    <section
        ref="sectionRef"
        class="press-hero"
        aria-labelledby="press-hero-heading"
    >
        <div
            class="press-hero__background"
            aria-hidden="true"
        ></div>

        <div
            class="press-hero__overlay"
            aria-hidden="true"
        ></div>

        <div class="press-hero__container">
            <div class="press-hero__content">
                <h1
                    id="press-hero-heading"
                    class="press-hero__quote"
                >
                    “The Blok is Hot”
                </h1>

                <div class="press-hero__source">
                    <span
                        class="press-hero__source-line"
                        aria-hidden="true"
                    ></span>

                    <p>Houstonia Magazine</p>
                </div>
            </div>
        </div>
    </section>
</template>