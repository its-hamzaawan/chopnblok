<script setup>
import { computed } from 'vue';

const props = defineProps({
    destinations: {
        type: Array,
        default: () => [],
    },
});

const pickupDetails = {
    'montrose-pickup': {
        id: 'montrose',
        name: 'ChopnBlok Montrose',
        address: '507 Westheimer Rd, Houston TX, 77006',
        description:
            "Stop by our new location to dine in and enjoy! If you're on the move, order here for a convenient takeaway!",
        hours: [
            'Sun - Wed: 11AM - 9PM',
            'Thurs - Sat: 11AM - 10PM',
        ],
    },

    'post-pickup': {
        id: 'the-post',
        name: 'The Post',
        address: '401 Franklin St, Houston TX, 77201',
        description: '',
        hours: [
            'Sun - Wed: 11AM - 9PM',
            'Thurs - Sat: 11AM - 10PM',
        ],
    },
};

const pickupLocations = computed(() => {
    return props.destinations
        .filter((destination) =>
            ['montrose-pickup', 'post-pickup'].includes(
                destination.slug,
            ),
        )
        .map((destination) => {
            const details = pickupDetails[destination.slug];

            return {
                ...destination,
                ...details,
                buttonLabel: destination.title,
                orderUrl: destination.external_url,
                opensInNewTab:
                    destination.opens_in_new_tab,
            };
        });
});

const cateringActions = computed(() => {
    return props.destinations
        .filter((destination) =>
            ['catering-inquiry', 'event-inquiry'].includes(
                destination.slug,
            ),
        )
        .map((destination) => ({
            id: destination.slug,
            label: destination.title,
            href: destination.external_url,
            opensInNewTab:
                destination.opens_in_new_tab,
        }));
});

const linkTarget = (opensInNewTab) => {
    return opensInNewTab ? '_blank' : undefined;
};

const linkRel = (opensInNewTab) => {
    return opensInNewTab
        ? 'noopener noreferrer'
        : undefined;
};
</script>

<template>
    <section
        class="pickup-catering"
        aria-labelledby="pickup-order-heading"
    >
        <div class="pickup-catering__container">
            <h2
                id="pickup-order-heading"
                class="pickup-catering__heading"
            >
                Place a Pick Up Order
            </h2>

            <div
                v-if="pickupLocations.length"
                class="pickup-catering__locations"
            >
                <article
                    v-for="location in pickupLocations"
                    :key="location.id"
                    class="pickup-location"
                >
                    <div class="pickup-location__identity">
                        <h3 class="pickup-location__name">
                            {{ location.name }}
                        </h3>

                        <span
                            class="pickup-location__divider"
                            aria-hidden="true"
                        >
                            |
                        </span>

                        <address class="pickup-location__address">
                            {{ location.address }}
                        </address>
                    </div>

                    <div class="pickup-location__hours">
                        <h4 class="pickup-location__hours-title">
                            Hours
                        </h4>

                        <p
                            v-for="hour in location.hours"
                            :key="hour"
                        >
                            {{ hour }}
                        </p>
                    </div>

                    <p
                        v-if="location.description"
                        class="pickup-location__description"
                    >
                        {{ location.description }}
                    </p>

                    <a
                        :href="location.orderUrl"
                        class="pickup-catering__button"
                        :target="linkTarget(location.opensInNewTab)"
                        :rel="linkRel(location.opensInNewTab)"
                    >
                        {{ location.buttonLabel }}
                    </a>
                </article>
            </div>

            <div
                v-else
                class="pickup-catering__empty"
            >
                Pickup ordering links are currently unavailable.
            </div>

            <div
                class="pickup-catering__inquiries"
                aria-labelledby="catering-events-heading"
            >
                <h2
                    id="catering-events-heading"
                    class="pickup-catering__heading pickup-catering__heading--inquiries"
                >
                    Catering + Events
                </h2>

                <div
                    v-if="cateringActions.length"
                    class="pickup-catering__inquiry-actions"
                >
                    <a
                        v-for="action in cateringActions"
                        :key="action.id"
                        :href="action.href"
                        class="pickup-catering__button pickup-catering__button--inquiry"
                        :target="linkTarget(action.opensInNewTab)"
                        :rel="linkRel(action.opensInNewTab)"
                    >
                        {{ action.label }}
                    </a>
                </div>

                <div
                    v-else
                    class="pickup-catering__empty"
                >
                    Catering and event inquiry links are currently unavailable.
                </div>
            </div>
        </div>
    </section>
</template>