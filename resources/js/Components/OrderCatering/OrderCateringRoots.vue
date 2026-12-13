<script setup>
import { useParallaxSection } from '@/Composables/useParallaxSection';

const { sectionRef } = useParallaxSection({
    imageSpeed: 0.15,
    contentSpeed: 0.17,
    maxImageOffset: 85,
    maxContentOffset: 40,
});
</script>

<template>
    <section
        ref="sectionRef"
        class="order-roots"
        aria-labelledby="order-roots-heading"
    >
        <div
            class="order-roots__background"
            aria-hidden="true"
        ></div>

        <div
            class="order-roots__overlay"
            aria-hidden="true"
        ></div>

        <div class="order-roots__container">
            <div class="order-roots__content">
                <h2
                    id="order-roots-heading"
                    class="order-roots__heading"
                >
                    <span>West</span>
                    <span>African</span>
                    <span>Roots</span>
                </h2>

                <div class="order-roots__copy">
                    <p>
                        ChòpnBlok is a fast-casual restaurant concept that
                        carefully unveils the West African culinary experience,
                        serving fresh proteins, vegetables, grains, and
                        beverages that are prepared under a West African flavor
                        profile, packaged in a local, contemporary fashion.
                    </p>

                    <p>
                        Freshness and integrity are embedded in our culture. We
                        selectively source our ingredients and work with
                        partners to procure natural, high-quality meats and
                        vegetables.
                    </p>

                    <p>
                        At its core, ChòpnBlok is the cultural crossroads where
                        local communities and West African culinary traditions
                        intersect, to deliver a convenient, hospitable food
                        experience with exquisite taste.
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>