<script setup>
import {
    onBeforeUnmount,
    onMounted,
    ref,
} from 'vue';

import SiteSocialLinks from '@/Components/Site/SiteSocialLinks.vue';
import { Link } from '@inertiajs/vue3';

const heroImages = [
    '/images/reservations/reservation-hero-1.webp',
    '/images/reservations/reservation-hero-2.webp',
    '/images/reservations/reservation-hero-3.webp',
    '/images/reservations/reservation-hero-4.webp',
];

const activeSlide = ref(0);

const slideDuration = 7000;

let slideInterval = null;
let reducedMotionQuery = null;

const showNextSlide = () => {
    activeSlide.value =
        (activeSlide.value + 1) % heroImages.length;
};

const stopSlideshow = () => {
    if (slideInterval) {
        window.clearInterval(slideInterval);
        slideInterval = null;
    }
};

const startSlideshow = () => {
    stopSlideshow();

    if (
        reducedMotionQuery?.matches ||
        heroImages.length <= 1
    ) {
        return;
    }

    slideInterval = window.setInterval(
        showNextSlide,
        slideDuration,
    );
};

const handleVisibilityChange = () => {
    if (document.hidden) {
        stopSlideshow();
        return;
    }

    startSlideshow();
};

onMounted(() => {
    /*
     * Preload all slides so later transitions do not flash
     * or wait for the image to download.
     */
    heroImages.forEach((source) => {
        const image = new Image();
        image.src = source;
    });

    reducedMotionQuery = window.matchMedia(
        '(prefers-reduced-motion: reduce)',
    );

    startSlideshow();

    document.addEventListener(
        'visibilitychange',
        handleVisibilityChange,
    );
});

onBeforeUnmount(() => {
    stopSlideshow();

    document.removeEventListener(
        'visibilitychange',
        handleVisibilityChange,
    );
});
</script>

<template>
    <section
        class="reservations-hero"
        aria-labelledby="reservations-heading"
    >
        <!-- Automatic image slideshow -->
        <div
            class="reservations-hero__slides"
            aria-hidden="true"
        >
            <div
                v-for="(image, index) in heroImages"
                :key="image"
                class="reservations-hero__slide"
                :class="{
                    'reservations-hero__slide--active':
                        activeSlide === index,
                }"
                :style="{
                    backgroundImage: `url('${image}')`,
                }"
            ></div>
        </div>

        <div
            class="reservations-hero__overlay"
            aria-hidden="true"
        ></div>

        <div class="reservations-hero__container">
            <div class="reservations-hero__content">
                <h1
                    id="reservations-heading"
                    class="reservations-hero__heading"
                >
                    <span>Accepting</span>
                    <span>Reservations</span>
                </h1>

                <p class="reservations-hero__location">
                    ChòpnBlọk Montrose · 507 Westheimer Road,
                    Houston TX 77006
                </p>

                <div class="reservations-hero__parking">
                    <h2 class="reservations-hero__parking-heading">
                        Parking Information
                    </h2>

                    <p class="reservations-hero__valet">
                        Complimentary Valet
                    </p>

                    <p class="reservations-hero__schedule">
                        <span>Thursday &amp; Friday Evening</span>
                        <span>Saturday &amp; Sunday All Day</span>
                    </p>
                </div>

                <!--
                    Temporary button. Replace this with the real
                    reservation form link in the next step.
                -->
         <Link
    href="/reservation-form"
    class="reservations-hero__button"
    aria-label="Make a reservation"
>
    Make Reservation
</Link>

                <SiteSocialLinks
                    variant="outlined"
                    class="reservations-hero__socials"
                />
            </div>
        </div>
    </section>
</template>