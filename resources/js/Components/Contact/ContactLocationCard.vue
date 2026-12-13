<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    location: {
        type: Object,
        required: true,
    },
});

const headingId = computed(() => {
    return `contact-location-${props.location.id}`;
});

const mapUrl = computed(() => {
    const address = encodeURIComponent(props.location.address);
    const zoom = props.location.mapZoom ?? 12;

    return `https://www.google.com/maps?q=${address}&z=${zoom}&output=embed`;
});

const isExternalUrl = (url) => {
    return /^https?:\/\//i.test(url);
};
</script>

<template>
    <article
        class="contact-location-card"
        :aria-labelledby="headingId"
    >
        <h2
            :id="headingId"
            class="contact-location-card__heading"
        >
            {{ location.name }}
        </h2>

        <div class="contact-location-card__map">
            <iframe
                :src="mapUrl"
                :title="`Map showing ${location.name} at ${location.address}`"
                class="contact-location-card__map-frame"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
            ></iframe>
        </div>

        <div class="contact-location-card__details">
            <address class="contact-location-card__address">
                {{ location.address }}
            </address>

            <a
                :href="location.phoneHref"
                class="contact-location-card__phone"
            >
                {{ location.phone }}
            </a>
        </div>

        <div class="contact-location-card__actions">
            <template
                v-for="action in location.actions"
                :key="action.label"
            >
                <a
                    v-if="isExternalUrl(action.href)"
                    :href="action.href"
                    class="contact-location-card__button"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    {{ action.label }}
                </a>

                <Link
                    v-else
                    :href="action.href"
                    class="contact-location-card__button"
                >
                    {{ action.label }}
                </Link>
            </template>
        </div>
    </article>
</template>