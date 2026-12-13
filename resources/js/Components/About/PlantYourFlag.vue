<script setup>
import { Link } from '@inertiajs/vue3';
import { useParallaxSection } from '@/Composables/useParallaxSection';

const { sectionRef } = useParallaxSection({
    imageSpeed: 0.14,
    contentSpeed: 0.08,
    maxImageOffset: 85,
    maxContentOffset: 40,
});
</script>

<template>
    <section class="plant-your-flag">
      

        <!-- Parallax image section -->
        <div
            ref="sectionRef"
            class="plant-your-flag__visual"
            aria-labelledby="plant-your-flag-heading"
        >
            <div
                class="plant-your-flag__background"
                aria-hidden="true"
            ></div>

            <div
                class="plant-your-flag__overlay"
                aria-hidden="true"
            ></div>

            <div class="plant-your-flag__visual-container">
                <div class="plant-your-flag__visual-content">
                    <h2
                        id="plant-your-flag-heading"
                        class="plant-your-flag__heading"
                    >
                        <span>“Plant</span>
                        <span>Your Flag”</span>
                    </h2>

                    <div class="plant-your-flag__description">
                        <p>
                            When you believe in something, PLANT YOUR FLAG and
                            let them know you have arrived!
                        </p>

                        <p class="plant-your-flag__mission">
                            We’re on a mission to deliver the culture!
                        </p>
                    </div>
                </div>
            </div>
        </div>

          <!-- Reservation CTA -->
        <div
            class="plant-your-flag__cta"
            aria-labelledby="plant-your-flag-cta-heading"
        >
            <div class="plant-your-flag__cta-content">
                <h2
                    id="plant-your-flag-cta-heading"
                    class="plant-your-flag__cta-heading"
                >
                    “Wan Chòp” With Us?!
                </h2>

                <p class="plant-your-flag__translation">
                    <em>(Translation:</em> Want to eat with us?<em>)</em>
                </p>

                <Link
                    href="/reservations"
                    class="plant-your-flag__cta-button"
                >
                    Dine With Us
                </Link>

                <div
                    class="plant-your-flag__monogram"
                    aria-label="ChopnBlok"
                >
                    <span>B</span>
                </div>
            </div>
        </div>
    </section>
</template>