<script setup>
import { Head, Link } from '@inertiajs/vue3';

import PublicLayout from '@/Layouts/PublicLayout.vue';
import MenuIntro from '@/Components/Menu/MenuIntro.vue';
import MenuPanelGallery from '@/Components/Menu/MenuPanelGallery.vue';
import MenuGroup from '@/Components/Toast/MenuGroup.vue';

defineProps({
    locations: {
        type: Array,
        default: () => [],
    },

    selectedLocation: {
        type: Object,
        default: null,
    },

    menus: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <PublicLayout active-page="menu">
        <Head title="Menu" />

        <div class="menu-page">
            <MenuIntro />

            <section
                v-if="locations.length"
                class="toast-location-selector"
            >
                <div class="toast-location-selector__inner">
                    <Link
                        v-for="location in locations"
                        :key="location.slug"
                        :href="route('menu.location', {
                            toastLocation: location.slug,
                        })"
                        class="toast-location-selector__button"
                        :class="{
                            'toast-location-selector__button--active':
                                selectedLocation?.slug === location.slug,
                        }"
                        preserve-scroll
                    >
                        {{ location.name }}
                    </Link>
                </div>
            </section>

            <section
                v-if="menus.length"
                class="toast-menu-section"
            >
                <div class="toast-menu-section__header">
                    <div>
                        <p class="toast-menu-section__eyebrow">
                            Menu location
                        </p>

                        <h2 class="toast-menu-section__title">
                            {{ selectedLocation?.name }}
                        </h2>
                    </div>

                    <a
                        v-if="selectedLocation?.order_url"
                        :href="selectedLocation.order_url"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="toast-menu-section__order-button"
                    >
                        Order online
                    </a>
                </div>

                <MenuGroup
                    v-for="menu in menus"
                    :key="menu.guid || menu.id || menu.name"
                    :menu="menu"
                />
            </section>

            <MenuPanelGallery v-else />
        </div>
    </PublicLayout>
</template>