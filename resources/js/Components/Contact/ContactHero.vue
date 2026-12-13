<script setup>
import { useParallaxSection } from '@/Composables/useParallaxSection';

const { sectionRef } = useParallaxSection({
    imageSpeed: 0.22,
    contentSpeed: 0.22,
    maxImageOffset: 100,
    maxContentOffset: 42,
});
</script>

<template>
    <section
        ref="sectionRef"
        class="contact-hero"
        aria-labelledby="contact-page-heading"
    >
        <h1
            id="contact-page-heading"
            class="visually-hidden"
        >
            Contact ChòpnBlọk
        </h1>

        <div
            class="contact-hero__background"
            aria-hidden="true"
        ></div>

        <div
            class="contact-hero__overlay"
            aria-hidden="true"
        ></div>

        <div class="contact-hero__container">
            <blockquote class="contact-hero__quote">
                <p class="contact-hero__quote-text">
                    “The cultural crossroads, where local communities
                    <br class="contact-hero__desktop-break" />
                    and West African culinary traditions intersect”
                </p>

                <footer class="contact-hero__attribution">
                    <span
                        class="contact-hero__attribution-line"
                        aria-hidden="true"
                    ></span>

                    <cite>ChòpnBlọk</cite>
                </footer>
            </blockquote>
        </div>
    </section>
</template>