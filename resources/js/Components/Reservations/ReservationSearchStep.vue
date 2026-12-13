<script setup>
defineProps({
    reservation: {
        type: Object,
        required: true,
    },

    timeOptions: {
        type: Array,
        required: true,
    },

    partyOptions: {
        type: Array,
        required: true,
    },
});

defineEmits(['update', 'submit']);
</script>

<template>
    <div class="reservation-search-step">
        <h1
            id="reservation-booking-title"
            class="reservation-search-step__title"
        >
            Reservation at ChopnBlok
        </h1>

        <form
            class="reservation-search-step__form"
            @submit.prevent="$emit('submit')"
        >
            <div class="reservation-search-step__fields">
                <label class="reservation-control">
                    <span class="visually-hidden">
                        Reservation date
                    </span>

                    <span
                        class="reservation-control__icon"
                        aria-hidden="true"
                    >
                        ◫
                    </span>

                    <input
                        type="date"
                        :value="reservation.date"
                        class="reservation-control__input"
                        required
                        @input="
                            $emit('update', {
                                date: $event.target.value,
                            })
                        "
                    />
                </label>

                <label class="reservation-control">
                    <span class="visually-hidden">
                        Reservation time
                    </span>

                    <span
                        class="reservation-control__icon"
                        aria-hidden="true"
                    >
                        ◷
                    </span>

                    <select
                        :value="reservation.time"
                        class="reservation-control__input"
                        required
                        @change="
                            $emit('update', {
                                time: $event.target.value,
                            })
                        "
                    >
                        <option
                            v-for="option in timeOptions"
                            :key="option.value"
                            :value="option.value"
                        >
                            {{ option.label }}
                        </option>
                    </select>
                </label>

                <label class="reservation-control">
                    <span class="visually-hidden">
                        Number of guests
                    </span>

                    <span
                        class="reservation-control__icon"
                        aria-hidden="true"
                    >
                        ♙
                    </span>

                    <select
                        :value="reservation.partySize"
                        class="reservation-control__input"
                        required
                        @change="
                            $emit('update', {
                                partySize: Number(
                                    $event.target.value,
                                ),
                            })
                        "
                    >
                        <option
                            v-for="number in partyOptions"
                            :key="number"
                            :value="number"
                        >
                            {{ number }}
                            {{ number === 1 ? 'person' : 'people' }}
                        </option>
                    </select>
                </label>
            </div>

            <button
                type="submit"
                class="reservation-primary-button"
            >
                Find a table
            </button>
        </form>

        <div class="reservation-partner">
            <div class="reservation-partner__brand">
                <span
                    class="reservation-partner__mark"
                    aria-hidden="true"
                ></span>

                <strong>OpenTable</strong>
            </div>

            <p>
                ChopnBlok has partnered with OpenTable to provide
                free, secure, and instantly confirmed online
                reservations.

                <a
                    href="https://www.opentable.com/"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Learn more
                </a>
            </p>
        </div>
    </div>
</template>