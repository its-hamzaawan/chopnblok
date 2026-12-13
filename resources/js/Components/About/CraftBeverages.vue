<script setup>
import { useParallaxSection } from '@/Composables/useParallaxSection';

const { sectionRef } = useParallaxSection({
    imageSpeed: 0.19,
    contentSpeed: 0.22,
    maxImageOffset: 85,
    maxContentOffset: 40,
});
</script>

<template>
    <section
        class="craft-beverages-wrapper"
        aria-labelledby="craft-beverages-heading"
    >
        <div
            ref="sectionRef"
            class="craft-beverages"
        >
            <!--
                The background is kept in a separate layer so it can move
                independently without revealing empty space.
            -->
            <div
                class="craft-beverages__background"
                aria-hidden="true"
            ></div>

            <div
                class="craft-beverages__overlay"
                aria-hidden="true"
            ></div>

            <div class="craft-beverages__content-container">
                <div class="craft-beverages__content">
                    <h2
                        id="craft-beverages-heading"
                        class="craft-beverages__heading"
                    >
                        <span>Craft</span>
                        <span>Beverages</span>
                    </h2>

                    <div class="craft-beverages__description">
                        <p>
                            We take our sips seriously. Our beverages are
                            crafted in-house and are inspired by the various
                            street flavors of West Africa.
                        </p>

                        <p class="craft-beverages__tagline">
                            Fresh, Unique, and Refreshing.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>