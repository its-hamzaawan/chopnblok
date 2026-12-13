<script setup>
import { computed, ref } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    images: {
        type: Array,
        default: () => [
            {
                src: '/images/about/about-hero.webp',
                alt: 'West African food bowls',
            },
            {
                src: '/images/about/Menu-1.webp',
                alt: 'Refreshing ChopnBlok drinks',
            },
            {
                src: '/images/about/Menu-2.webp',
                alt: 'West African rice and grilled chicken bowl',
            },
            {
                src: '/images/about/Menu-3.webp',
                alt: 'Fresh ChopnBlok food',
            },
            {
                src: '/images/about/Menu-4.webp',
                alt: 'ChopnBlok dining experience',
            },
              {
                src: '/images/about/Menu-5.webp',
                alt: 'Shopping experience',
            },
        ],
    },

    tagline: {
        type: String,
        default: 'FRESH · HONEST · FRIENDLY · FLAVORFUL',
    },

    purposeTitle: {
        type: String,
        default: 'Our Purpose...',
    },

    purposeText: {
        type: String,
        default:
            'To share the beauty of West African culture through foods that reshape society’s daily routine.',
    },
});

const currentIndex = ref(1);
const direction = ref('next');

const pointerStartX = ref(null);

const normalizeIndex = (index) => {
    const length = props.images.length;

    return ((index % length) + length) % length;
};

const visibleSlides = computed(() => {
    if (!props.images.length) {
        return [];
    }

    const previousIndex = normalizeIndex(currentIndex.value - 1);
    const activeIndex = normalizeIndex(currentIndex.value);
    const nextIndex = normalizeIndex(currentIndex.value + 1);

    return [
        {
            ...props.images[previousIndex],
            originalIndex: previousIndex,
            position: 'previous',
        },
        {
            ...props.images[activeIndex],
            originalIndex: activeIndex,
            position: 'active',
        },
        {
            ...props.images[nextIndex],
            originalIndex: nextIndex,
            position: 'next',
        },
    ];
});

const transitionName = computed(() => {
    return direction.value === 'next'
        ? 'gallery-move-next'
        : 'gallery-move-previous';
});

const goNext = () => {
    if (props.images.length <= 1) {
        return;
    }

    direction.value = 'next';
    currentIndex.value = normalizeIndex(currentIndex.value + 1);
};

const goPrevious = () => {
    if (props.images.length <= 1) {
        return;
    }

    direction.value = 'previous';
    currentIndex.value = normalizeIndex(currentIndex.value - 1);
};

const handleSlideClick = (slide) => {
    if (slide.position === 'previous') {
        goPrevious();
        return;
    }

    if (slide.position === 'next') {
        goNext();
    }
};

const handlePointerDown = (event) => {
    pointerStartX.value = event.clientX;
};

const handlePointerUp = (event) => {
    if (pointerStartX.value === null) {
        return;
    }

    const distance = event.clientX - pointerStartX.value;

    pointerStartX.value = null;

    if (Math.abs(distance) < 45) {
        return;
    }

    if (distance < 0) {
        goNext();
    } else {
        goPrevious();
    }
};
</script>

<template>
    <section class="purpose-gallery-section">
        <div class="purpose-gallery-container">
            <p class="purpose-gallery-tagline">
                {{ tagline }}
            </p>

            <div
                class="purpose-gallery-slider"
                @pointerdown="handlePointerDown"
                @pointerup="handlePointerUp"
                @pointercancel="pointerStartX = null"
            >
                <Transition :name="transitionName" mode="out-in">
                    <div
                        :key="currentIndex"
                        class="purpose-gallery-grid"
                    >
                        <button
                            v-for="slide in visibleSlides"
                            :key="`${currentIndex}-${slide.position}-${slide.originalIndex}`"
                            type="button"
                            class="purpose-gallery-slide"
                            :class="[
                                `purpose-gallery-slide-${slide.position}`,
                            ]"
                            :aria-label="
                                slide.position === 'previous'
                                    ? 'Show previous gallery image'
                                    : slide.position === 'next'
                                      ? 'Show next gallery image'
                                      : slide.alt
                            "
                            @click="handleSlideClick(slide)"
                        >
                            <img
                                :src="slide.src"
                                :alt="slide.alt"
                                class="purpose-gallery-image"
                                draggable="false"
                            />

                   
                        </button>
                    </div>
                </Transition>

                <button
                    type="button"
                    class="purpose-gallery-arrow purpose-gallery-arrow-left"
                    aria-label="Previous gallery image"
                    @click="goPrevious"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M15 18 9 12l6-6" />
                    </svg>
                </button>

                <button
                    type="button"
                    class="purpose-gallery-arrow purpose-gallery-arrow-right"
                    aria-label="Next gallery image"
                    @click="goNext"
                >
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            </div>

            <div class="purpose-gallery-dots" aria-label="Gallery navigation">
                <button
                    v-for="(_, index) in images"
                    :key="index"
                    type="button"
                    class="purpose-gallery-dot"
                    :class="{
                        'purpose-gallery-dot-active':
                            index === currentIndex,
                    }"
                    :aria-label="`Show gallery image ${index + 1}`"
                    @click="
                        direction =
                            index > currentIndex ? 'next' : 'previous';
                        currentIndex = index;
                    "
                ></button>
            </div>

            <div class="purpose-content">
                <h2 class="purpose-title">
                    {{ purposeTitle }}
                </h2>

                <p class="purpose-description">
                    {{ purposeText }}
                </p>

                <nav class="purpose-socials" aria-label="Social media links">
                    <a
                        href="#"
                        class="purpose-social-link"
                        aria-label="Website"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M10.5 13.5a3 3 0 0 0 4.24 0l2.12-2.12a3 3 0 0 0-4.24-4.24l-1.21 1.21"
                            />
                            <path
                                d="M13.5 10.5a3 3 0 0 0-4.24 0l-2.12 2.12a3 3 0 0 0 4.24 4.24l1.21-1.21"
                            />
                        </svg>
                    </a>

                    <a
                        href="mailto:hello@example.com"
                        class="purpose-social-link"
                        aria-label="Email"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect
                                x="3"
                                y="5"
                                width="18"
                                height="14"
                                rx="2"
                            />
                            <path d="m3 7 9 6 9-6" />
                        </svg>
                    </a>

                    <a
                        href="#"
                        class="purpose-social-link"
                        aria-label="Instagram"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <rect
                                x="3"
                                y="3"
                                width="18"
                                height="18"
                                rx="5"
                            />
                            <circle cx="12" cy="12" r="4" />
                            <circle
                                cx="17.5"
                                cy="6.5"
                                r="1"
                                class="purpose-social-fill"
                            />
                        </svg>
                    </a>

                    <a
                        href="#"
                        class="purpose-social-link"
                        aria-label="Facebook"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path
                                d="M14 8h3V4h-3c-3 0-5 2-5 5v3H6v4h3v5h4v-5h3l1-4h-4V9c0-.7.3-1 1-1Z"
                                class="purpose-social-fill"
                            />
                        </svg>
                    </a>
                </nav>

                <div class="purpose-order-wrapper">
    <Link
        href="/order"
        class="purpose-order-button"
    >
        ORDER ONLINE
    </Link>
</div>
            </div>
        </div>
    </section>
</template>