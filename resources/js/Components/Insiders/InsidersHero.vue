<script setup>
import { useParallaxSection } from '@/Composables/useParallaxSection';

const { sectionRef } = useParallaxSection({
    imageSpeed: 0.22,
    contentSpeed: 0.20,
    maxImageOffset: 100,
    maxContentOffset: 60,
});
</script>

<template>
    <section
        ref="sectionRef"
        class="insiders-hero"
        aria-labelledby="insiders-hero-heading"
    >
        <div
            class="insiders-hero__background"
            aria-hidden="true"
        ></div>

        <div
            class="insiders-hero__overlay"
            aria-hidden="true"
        ></div>

        <div class="insiders-hero__container">
            <div class="insiders-hero__content">
                <h1
                    id="insiders-hero-heading"
                    class="insiders-hero__heading"
                >
                    <span>ChopnBlok</span>
                    <span>Insiders</span>
                </h1>
            </div>
        </div>

        <span
            class="insiders-hero__scroll-indicator"
            aria-hidden="true"
        ></span>
    </section>
</template>