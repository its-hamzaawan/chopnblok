<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import ImageLightbox from '@/Components/Common/ImageLightbox.vue';

defineProps({
    title: {
        type: String,
        default: 'CULTURED\nCUISINE',
    },

    firstParagraph: {
        type: String,
        default:
            'Our dishes embody a contemporary approach to traditional, West African, cuisine. The foundations of our recipes are curated from well-revered “home cooks,” chefs, and family members.',
    },

    secondParagraph: {
        type: String,
        default:
            'Each dish is rooted in West African culture, reimagined by our team of “Culinary Creatives,” and showcases a range of flavor and technique.',
    },

    reservationUrl: {
        type: String,
        default: '/reservations',
    },

    images: {
        type: Array,
        default: () => [
            {
                src: '/images/about/cultured-cuisine/cuisine-1.webp',
                alt: 'West African dishes served on white plates',
                caption: 'Contemporary West African cuisine',
                position: 'center',
            },
            {
                src: '/images/about/cultured-cuisine/cuisine-2.webp',
                alt: 'West African meal and appetizers',
                caption: 'Traditional flavors, modern presentation',
                position: 'center',
            },
            {
                src: '/images/about/cultured-cuisine/cuisine-3.webp',
                alt: 'Dessert bites served with coffee',
                caption: 'Desserts and refreshments',
                position: 'center',
            },
            {
                src: '/images/about/cultured-cuisine/cuisine-4.webp',
                alt: 'West African filled pastries',
                caption: 'Freshly prepared small plates',
                position: 'center',
            },
            {
                src: '/images/about/cultured-cuisine/cuisine-5.webp',
                alt: 'West African sliders',
                caption: 'West African inspired sliders',
                position: 'center',
            },
            {
                src: '/images/about/cultured-cuisine/cuisine-6.webp',
                alt: 'People enjoying ChopnBlok drinks',
                caption: 'Food, drinks, and culture',
                position: 'center',
            },
        ],
    },
});

const lightboxOpen = ref(false);
const selectedImageIndex = ref(0);

const openImage = (index) => {
    selectedImageIndex.value = index;
    lightboxOpen.value = true;
};

const closeLightbox = () => {
    lightboxOpen.value = false;
};
</script>

<template>
    <section class="cultured-cuisine-section">
        <div class="cultured-cuisine-container">
            <div class="cultured-cuisine-copy">
                <h2 class="cultured-cuisine-title">
                    {{ title }}
                </h2>

                <div class="cultured-cuisine-text">
                    <p>
                        {{ firstParagraph }}
                    </p>

                    <p>
                        {{ secondParagraph }}
                    </p>
                </div>

                <Link
                    :href="reservationUrl"
                    class="cultured-cuisine-button"
                >
                    DINE WITH US
                </Link>
            </div>

            <div
                class="cultured-cuisine-gallery"
                aria-label="Cultured cuisine gallery"
            >
                <button
                    v-for="(image, index) in images"
                    :key="image.src"
                    type="button"
                    class="cultured-cuisine-image-button"
                    :aria-label="`Open image ${index + 1}: ${image.alt}`"
                    @click="openImage(index)"
                >
                    <img
                        :src="image.src"
                        :alt="image.alt"
                        class="cultured-cuisine-image"
                        :style="{
                            objectPosition:
                                image.position || 'center',
                        }"
                        loading="lazy"
                        decoding="async"
                    />

                    <span
                        class="cultured-cuisine-image-overlay"
                        aria-hidden="true"
                    >
                        <svg viewBox="0 0 24 24">
                            <circle
                                cx="11"
                                cy="11"
                                r="6"
                            />

                            <path d="m16 16 4 4" />
                            <path d="M11 8v6M8 11h6" />
                        </svg>
                    </span>
                </button>
            </div>
        </div>

        <ImageLightbox
            v-model:index="selectedImageIndex"
            :open="lightboxOpen"
            :images="images"
            @close="closeLightbox"
        />
    </section>
</template>