<script setup>
import {
    computed,
    onBeforeUnmount,
    onMounted,
    reactive,
    ref,
} from 'vue';
import axios from 'axios';

import ReservationSearchStep from './ReservationSearchStep.vue';
import ReservationDetailsStep from './ReservationDetailsStep.vue';
import ReservationSignInModal from './ReservationSignInModal.vue';

const getLocalDateValue = () => {
    const now = new Date();
    const timezoneOffset = now.getTimezoneOffset() * 60_000;

    return new Date(now.getTime() - timezoneOffset)
        .toISOString()
        .slice(0, 10);
};

const createTimeOptions = () => {
    const options = [];

    for (let hour = 0; hour < 24; hour += 1) {
        for (const minute of [0, 30]) {
            const value =
                `${String(hour).padStart(2, '0')}:` +
                `${String(minute).padStart(2, '0')}`;

            const date = new Date();
            date.setHours(hour, minute, 0, 0);

            options.push({
                value,
                label: date.toLocaleTimeString('en-US', {
                    hour: 'numeric',
                    minute: '2-digit',
                }),
            });
        }
    }

    return options;
};

const currentStep = ref(1);
const signInOpen = ref(false);
const holdSeconds = ref(300);

const statusMessage = ref('');
const statusType = ref('');

const signedInIdentity = ref(null);
const checkingSignIn = ref(true);
const signingOut = ref(false);
const submittingReservation = ref(false);

let holdInterval = null;

const timeOptions = createTimeOptions();

const partyOptions = Array.from(
    { length: 24 },
    (_, index) => index + 1,
);

const reservation = reactive({
    date: getLocalDateValue(),
    time: '19:00',
    partySize: 2,
    seating: 'Outdoor seating',
});

const guest = reactive({
    firstName: '',
    lastName: '',
    countryCode: '+92',
    phone: '',
    email: '',
    occasion: '',
    specialRequest: '',
    restaurantOffers: false,
    openTableOffers: false,
    reservationUpdates: false,
});

const formattedDate = computed(() => {
    if (!reservation.date) {
        return '';
    }

    return new Date(
        `${reservation.date}T00:00:00`,
    ).toLocaleDateString('en-US', {
        weekday: 'short',
        month: 'short',
        day: 'numeric',
    });
});

const formattedTime = computed(() => {
    return (
        timeOptions.find(
            (option) => option.value === reservation.time,
        )?.label ?? reservation.time
    );
});

const partyLabel = computed(() => {
    const noun =
        reservation.partySize === 1
            ? 'person'
            : 'people';

    return `${reservation.partySize} ${noun}`;
});

const formattedHoldTime = computed(() => {
    const minutes = Math.floor(
        holdSeconds.value / 60,
    );

    const seconds =
        holdSeconds.value % 60;

    return `${minutes}:${String(seconds).padStart(2, '0')}`;
});

const extractErrorMessage = (error) => {
    const errors = error.response?.data?.errors;

    if (errors) {
        const firstError = Object.values(errors)[0];

        if (Array.isArray(firstError)) {
            return firstError[0];
        }
    }

    return (
        error.response?.data?.message ??
        'Something went wrong. Please try again.'
    );
};

const setStatus = (message, type = 'error') => {
    statusMessage.value = message;
    statusType.value = type;
};

const clearStatus = () => {
    statusMessage.value = '';
    statusType.value = '';
};

const updateReservation = (changes) => {
    Object.assign(reservation, changes);
};

const updateGuest = (changes) => {
    Object.assign(guest, changes);
};

const stopHoldTimer = () => {
    if (holdInterval) {
        window.clearInterval(holdInterval);
        holdInterval = null;
    }
};

const startHoldTimer = () => {
    stopHoldTimer();
    holdSeconds.value = 300;

    holdInterval = window.setInterval(() => {
        if (holdSeconds.value <= 1) {
            holdSeconds.value = 0;
            stopHoldTimer();

            setStatus(
                'Your temporary table hold has expired. Please search again.',
            );

            return;
        }

        holdSeconds.value -= 1;
    }, 1000);
};

const findTable = () => {
    clearStatus();
    currentStep.value = 2;
    startHoldTimer();
};

const returnToSearch = () => {
    stopHoldTimer();
    currentStep.value = 1;
    clearStatus();
};

const handleOtpVerified = (identity) => {
    signedInIdentity.value = identity;
    signInOpen.value = false;

    if (identity?.phone) {
        guest.phone = identity.phone;
    }

    setStatus(
        'Your phone number has been verified successfully.',
        'success',
    );
};

const loadSignInStatus = async () => {
    checkingSignIn.value = true;

    try {
        const response = await axios.get(
            '/reservation-auth/status',
        );

        if (response.data.verified) {
            signedInIdentity.value =
                response.data.identity;

            if (response.data.identity?.phone) {
                guest.phone =
                    response.data.identity.phone;
            }
        }
    } catch (error) {
        console.error(
            'Unable to load reservation sign-in status.',
            error,
        );
    } finally {
        checkingSignIn.value = false;
    }
};

const signOutReservationUser = async () => {
    signingOut.value = true;
    clearStatus();

    try {
        await axios.post(
            '/reservation-auth/sign-out',
        );

        signedInIdentity.value = null;

        setStatus(
            'You have been signed out.',
            'success',
        );
    } catch (error) {
        setStatus(
            extractErrorMessage(error),
        );
    } finally {
        signingOut.value = false;
    }
};

const completeReservation = async () => {
    clearStatus();

    if (holdSeconds.value <= 0) {
        setStatus(
            'Your table hold has expired. Please search again.',
        );

        return;
    }

    if (
        !guest.firstName.trim() ||
        !guest.lastName.trim() ||
        !guest.phone.trim() ||
        !guest.email.trim()
    ) {
        setStatus(
            'Please enter your first name, last name, phone number, and email.',
        );

        return;
    }

    submittingReservation.value = true;

    try {
        const response = await axios.post(
            '/reservations',
            {
                date: reservation.date,
                time: reservation.time,
                party_size: reservation.partySize,
                seating: reservation.seating,

                first_name: guest.firstName.trim(),
                last_name: guest.lastName.trim(),
                country_code: guest.countryCode,
                phone: guest.phone.trim(),
                email: guest.email.trim(),

                occasion:
                    guest.occasion || null,

                special_request:
                    guest.specialRequest.trim() || null,

                restaurant_offers:
                    Boolean(guest.restaurantOffers),

                partner_offers:
                    Boolean(guest.openTableOffers),

                reservation_updates:
                    Boolean(guest.reservationUpdates),
            },
        );

        stopHoldTimer();

        const confirmationCode =
            response.data.reservation
                ?.confirmation_code;

        const message =
            response.data.message ??
            'Your reservation has been submitted successfully.';

        setStatus(
            confirmationCode
                ? `${message} Confirmation code: ${confirmationCode}`
                : message,
            'success',
        );
    } catch (error) {
        setStatus(
            extractErrorMessage(error),
        );
    } finally {
        submittingReservation.value = false;
    }
};

onMounted(() => {
    loadSignInStatus();
});

onBeforeUnmount(() => {
    stopHoldTimer();
});
</script>

<template>
    <section
        class="reservation-booking"
        aria-labelledby="reservation-booking-title"
    >
        <div class="reservation-booking__card">
            <!-- Account/sign-in section -->
            <div class="reservation-booking__account">
                <button
                    v-if="!signedInIdentity"
                    type="button"
                    class="reservation-booking__signin"
                    :disabled="checkingSignIn"
                    @click="signInOpen = true"
                >
                    {{
                        checkingSignIn
                            ? 'Checking...'
                            : 'Sign In'
                    }}
                </button>

                <div
                    v-else
                    class="reservation-booking__signed-in"
                >
                    <span>
                        Signed in
                        {{
                            signedInIdentity.masked_phone ??
                            signedInIdentity.phone
                        }}
                    </span>

                    <button
                        type="button"
                        :disabled="signingOut"
                        @click="signOutReservationUser"
                    >
                        {{
                            signingOut
                                ? 'Signing out...'
                                : 'Sign out'
                        }}
                    </button>
                </div>
            </div>

            <!-- Reservation progress -->
            <div
                class="reservation-progress"
                aria-label="Reservation progress"
            >
                <button
                    type="button"
                    class="reservation-progress__step"
                    :class="{
                        'reservation-progress__step--active':
                            currentStep === 1,

                        'reservation-progress__step--complete':
                            currentStep > 1,
                    }"
                    @click="returnToSearch"
                >
                    <span class="reservation-progress__number">
                        <span v-if="currentStep > 1">
                            ✓
                        </span>

                        <span v-else>
                            1
                        </span>
                    </span>

                    <span>Find a table</span>
                </button>

                <div
                    class="reservation-progress__step"
                    :class="{
                        'reservation-progress__step--active':
                            currentStep === 2,
                    }"
                >
                    <span class="reservation-progress__number">
                        2
                    </span>

                    <span>Add your details</span>
                </div>
            </div>

            <!-- Success/error message -->
            <p
                v-if="statusMessage"
                class="reservation-booking__status"
                :class="{
                    'reservation-booking__status--success':
                        statusType === 'success',

                    'reservation-booking__status--error':
                        statusType === 'error',
                }"
                role="status"
            >
                {{ statusMessage }}
            </p>

            <!-- Step 1 -->
            <ReservationSearchStep
                v-if="currentStep === 1"
                :reservation="reservation"
                :time-options="timeOptions"
                :party-options="partyOptions"
                @update="updateReservation"
                @submit="findTable"
            />

            <!-- Step 2 -->
            <ReservationDetailsStep
                v-else
                :reservation="reservation"
                :guest="guest"
                :formatted-date="formattedDate"
                :formatted-time="formattedTime"
                :party-label="partyLabel"
                :hold-time="formattedHoldTime"
                :submitting="submittingReservation"
                @update-guest="updateGuest"
                @submit="completeReservation"
            />
        </div>

        <ReservationSignInModal
            :open="signInOpen"
            @close="signInOpen = false"
            @verified="handleOtpVerified"
        />
    </section>
</template>