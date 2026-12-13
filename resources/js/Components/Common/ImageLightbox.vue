<script setup>
import {
    computed,
    onBeforeUnmount,
    onMounted,
    watch,
} from 'vue';

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },

    images: {
        type: Array,
        default: () => [],
    },

    index: {
        type: Number,
        default: 0,
    },
});

const emit = defineEmits([
    'close',
    'update:index',
]);

let previousBodyOverflow = '';

const normalizedIndex = (index) => {
    const totalImages = props.images.length;

    if (!totalImages) {
        return 0;
    }

    return ((index % totalImages) + totalImages) % totalImages;
};

const currentImage = computed(() => {
    if (!props.images.length) {
        return null;
    }

    return props.images[normalizedIndex(props.index)];
});

const showNextImage = () => {
    if (props.images.length <= 1) {
        return;
    }

    emit(
        'update:index',
        normalizedIndex(props.index + 1),
    );
};

const showPreviousImage = () => {
    if (props.images.length <= 1) {
        return;
    }

    emit(
        'update:index',
        normalizedIndex(props.index - 1),
    );
};

const closeLightbox = () => {
    emit('close');
};

const handleKeyboard = (event) => {
    if (!props.open) {
        return;
    }

    if (event.key === 'Escape') {
        closeLightbox();
    }

    if (event.key === 'ArrowRight') {
        showNextImage();
    }

    if (event.key === 'ArrowLeft') {
        showPreviousImage();
    }
};

watch(
    () => props.open,
    (isOpen) => {
        if (isOpen) {
            previousBodyOverflow =
                document.body.style.overflow;

            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow =
                previousBodyOverflow;
        }
    },
);

onMounted(() => {
    window.addEventListener('keydown', handleKeyboard);
});

onBeforeUnmount(() => {
    window.removeEventListener('keydown', handleKeyboard);

    document.body.style.overflow =
        previousBodyOverflow;
});
</script>

<template>
    <Teleport to="body">
        <Transition name="image-lightbox">
            <div
                v-if="open && currentImage"
                class="image-lightbox"
                role="dialog"
                aria-modal="true"
                aria-label="Image gallery"
                @click.self="closeLightbox"
            >
                <button
                    type="button"
                    class="image-lightbox-close"
                    aria-label="Close slideshow"
                    @click="closeLightbox"
                >
                    <svg
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path d="M6 6l12 12M18 6 6 18" />
                    </svg>
                </button>

                <!-- One previous arrow -->
                <button
                    v-if="images.length > 1"
                    type="button"
                    class="image-lightbox-arrow image-lightbox-arrow-left"
                    aria-label="Show previous image"
                    @click="showPreviousImage"
                >
                    <svg
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path d="M15 18 9 12l6-6" />
                    </svg>
                </button>

                <figure class="image-lightbox-figure">
                    <img
                        :key="currentImage.src"
                        :src="currentImage.src"
                        :alt="currentImage.alt"
                        class="image-lightbox-image"
                        draggable="false"
                    />

                    <figcaption
                        class="image-lightbox-caption"
                    >
                        <span v-if="currentImage.caption">
                            {{ currentImage.caption }}
                        </span>

                        <span class="image-lightbox-counter">
                            {{ normalizedIndex(index) + 1 }}
                            /
                            {{ images.length }}
                        </span>
                    </figcaption>
                </figure>

                <!-- One next arrow -->
                <button
                    v-if="images.length > 1"
                    type="button"
                    class="image-lightbox-arrow image-lightbox-arrow-right"
                    aria-label="Show next image"
                    @click="showNextImage"
                >
                    <svg
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            </div>
        </Transition>
    </Teleport>
</template>