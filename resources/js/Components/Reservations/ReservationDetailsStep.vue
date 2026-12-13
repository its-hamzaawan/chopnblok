<script setup>
defineProps({
    reservation: {
        type: Object,
        required: true,
    },

    guest: {
        type: Object,
        required: true,
    },

    formattedDate: {
        type: String,
        required: true,
    },

    formattedTime: {
        type: String,
        required: true,
    },

    partyLabel: {
        type: String,
        required: true,
    },

    holdTime: {
        type: String,
        required: true,
    },
     submitting: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['update-guest', 'submit']);

const countryCodes = [
    {
        label: '🇵🇰 +92',
        value: '+92',
    },
    {
        label: '🇺🇸 +1',
        value: '+1',
    },
    {
        label: '🇬🇧 +44',
        value: '+44',
    },
    {
        label: '🇦🇪 +971',
        value: '+971',
    },
];

const occasions = [
    'Birthday',
    'Anniversary',
    'Date night',
    'Business meal',
    'Celebration',
    'Other',
];
</script>

<template>
    <div class="reservation-details-step">
        <p class="reservation-details-step__eyebrow">
            You’re almost done!
        </p>

        <div class="reservation-summary">
            <img
                src="/images/reservations/reservation-restaurant-thumb.jpg"
                alt="ChopnBlok restaurant food"
                class="reservation-summary__image"
            />

            <div class="reservation-summary__content">
                <h1
                    id="reservation-booking-title"
                    class="reservation-summary__title"
                >
                    ChopnBlok
                </h1>

                <div class="reservation-summary__meta">
                    <span>▣ {{ formattedDate }}</span>
                    <span>◷ {{ formattedTime }}</span>
                    <span>
                        ♙ {{ partyLabel }}
                        ({{ reservation.seating }})
                    </span>
                </div>
            </div>
        </div>

        <div
            class="reservation-hold"
            role="status"
        >
            We’re holding this table for you for
            <strong>{{ holdTime }}</strong> minutes
        </div>

        <section class="reservation-information">
            <h2>What to know before you go</h2>

            <h3>Important dining information</h3>

            <p>
                We have a 5-minute grace period. Please call us if
                you are running later than five minutes after your
                reservation time.
            </p>

            <p>
                We may contact you about this reservation, so please
                ensure your email and phone number are up to date.
            </p>

            <p>
                Your table will be reserved for 1 hour 30 minutes
                for parties of up to 6, and 2 hours for parties of
                7 or more.
            </p>

            <h3>A note from the restaurant</h3>

            <p>
                At ChòpnBlọk, we thoughtfully seat all reservations
                for a 90-minute dining window so everyone has the
                chance to gather at our table. Tables are held for
                10 minutes past the reservation time.
            </p>

            <p>
                Thank you for joining us and we truly appreciate you
                choosing ChòpnBlọk.
            </p>
        </section>

        <form
            class="reservation-guest-form"
            @submit.prevent="$emit('submit')"
        >
            <h2>Diner details</h2>

            <div class="reservation-guest-form__grid">
                <input
                    type="text"
                    :value="guest.firstName"
                    placeholder="First name"
                    autocomplete="given-name"
                    required
                    @input="
                        $emit('update-guest', {
                            firstName: $event.target.value,
                        })
                    "
                />

                <input
                    type="text"
                    :value="guest.lastName"
                    placeholder="Last name"
                    autocomplete="family-name"
                    required
                    @input="
                        $emit('update-guest', {
                            lastName: $event.target.value,
                        })
                    "
                />

                <div class="reservation-phone-field">
                    <select
                        :value="guest.countryCode"
                        aria-label="Country calling code"
                        @change="
                            $emit('update-guest', {
                                countryCode: $event.target.value,
                            })
                        "
                    >
                        <option
                            v-for="country in countryCodes"
                            :key="country.value"
                            :value="country.value"
                        >
                            {{ country.label }}
                        </option>
                    </select>

                    <input
                        type="tel"
                        :value="guest.phone"
                        placeholder="Phone number"
                        autocomplete="tel"
                        required
                        @input="
                            $emit('update-guest', {
                                phone: $event.target.value,
                            })
                        "
                    />
                </div>

                <input
                    type="email"
                    :value="guest.email"
                    placeholder="Email"
                    autocomplete="email"
                    required
                    @input="
                        $emit('update-guest', {
                            email: $event.target.value,
                        })
                    "
                />

                <select
                    :value="guest.occasion"
                    @change="
                        $emit('update-guest', {
                            occasion: $event.target.value,
                        })
                    "
                >
                    <option value="">
                        Select an occasion (optional)
                    </option>

                    <option
                        v-for="occasion in occasions"
                        :key="occasion"
                        :value="occasion"
                    >
                        {{ occasion }}
                    </option>
                </select>

                <input
                    type="text"
                    :value="guest.specialRequest"
                    placeholder="Add a special request (optional)"
                    @input="
                        $emit('update-guest', {
                            specialRequest: $event.target.value,
                        })
                    "
                />
            </div>

            <div class="reservation-preferences">
                <label>
                    <input
                        type="checkbox"
                        :checked="guest.restaurantOffers"
                        @change="
                            $emit('update-guest', {
                                restaurantOffers:
                                    $event.target.checked,
                            })
                        "
                    />

                    Sign me up to receive dining offers and news
                    from this restaurant by email.
                </label>

                <label>
                    <input
                        type="checkbox"
                        :checked="guest.openTableOffers"
                        @change="
                            $emit('update-guest', {
                                openTableOffers:
                                    $event.target.checked,
                            })
                        "
                    />

                    Sign me up to receive dining offers and news
                    from OpenTable by email.
                </label>

                <label>
                    <input
                        type="checkbox"
                        :checked="guest.reservationUpdates"
                        @change="
                            $emit('update-guest', {
                                reservationUpdates:
                                    $event.target.checked,
                            })
                        "
                    />

                    Yes, I want to get text updates and reminders
                    about my reservations.
                </label>
            </div>

  <button
    type="submit"
    class="reservation-primary-button"
    :disabled="submitting"
>
    {{
        submitting
            ? 'Submitting...'
            : 'Complete reservation'
    }}
</button>
        </form>
    </div>
</template>