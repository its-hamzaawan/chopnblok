<script setup>
import axios from 'axios';
import {
    nextTick,
    onBeforeUnmount,
    onMounted,
    ref,
    watch,
} from 'vue';

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits([
    'close',
    'verified',
]);

const phone = ref('');
const verificationCode = ref('');
const maskedPhone = ref('');

const currentStep = ref('phone');

const sendingCode = ref(false);
const verifyingCode = ref(false);

const errorMessage = ref('');
const successMessage = ref('');

const phoneInput = ref(null);
const codeInput = ref(null);

const normalizePhone = (value) => {
    return value.replace(/[\s\-()]/g, '');
};

const extractErrorMessage = (
    error,
    field = null,
) => {
    if (
        field &&
        error.response?.data?.errors?.[field]?.[0]
    ) {
        return error.response.data.errors[field][0];
    }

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

const resetMessages = () => {
    errorMessage.value = '';
    successMessage.value = '';
};

const resetModal = () => {
    phone.value = '';
    verificationCode.value = '';
    maskedPhone.value = '';

    currentStep.value = 'phone';

    sendingCode.value = false;
    verifyingCode.value = false;

    resetMessages();
};

const closeModal = () => {
    if (
        sendingCode.value ||
        verifyingCode.value
    ) {
        return;
    }

    emit('close');
};

const sendCode = async () => {
    resetMessages();

    const normalizedPhone = normalizePhone(
        phone.value
    );

    if (!normalizedPhone) {
        errorMessage.value =
            'Please enter your phone number.';
        return;
    }

    sendingCode.value = true;

    try {
        const response = await axios.post(
            '/reservation-auth/send-otp',
            {
                phone: normalizedPhone,
            },
        );

        phone.value = normalizedPhone;
        maskedPhone.value =
            response.data.masked_phone;

        successMessage.value =
            response.data.message;

        currentStep.value = 'code';

        await nextTick();
        codeInput.value?.focus();
    } catch (error) {
        errorMessage.value =
            extractErrorMessage(
                error,
                'phone',
            );
    } finally {
        sendingCode.value = false;
    }
};

const verifyCode = async () => {
    resetMessages();

    if (!verificationCode.value.trim()) {
        errorMessage.value =
            'Please enter the verification code.';
        return;
    }

    verifyingCode.value = true;

    try {
        const response = await axios.post(
            '/reservation-auth/verify-otp',
            {
                phone: normalizePhone(
                    phone.value
                ),
                code: verificationCode.value.trim(),
            },
        );

        emit(
            'verified',
            response.data.identity,
        );

        resetModal();
    } catch (error) {
        errorMessage.value =
            extractErrorMessage(
                error,
                'code',
            );
    } finally {
        verifyingCode.value = false;
    }
};

const resendCode = async () => {
    verificationCode.value = '';
    await sendCode();
};

const changePhone = async () => {
    currentStep.value = 'phone';
    verificationCode.value = '';
    maskedPhone.value = '';
    resetMessages();

    await nextTick();
    phoneInput.value?.focus();
};

const handleEscape = (event) => {
    if (
        event.key === 'Escape' &&
        props.open
    ) {
        closeModal();
    }
};

watch(
    () => props.open,
    async (open) => {
        document.body.style.overflow =
            open ? 'hidden' : '';

        if (open) {
            await nextTick();
            phoneInput.value?.focus();
        } else {
            resetModal();
        }
    },
);

onMounted(() => {
    window.addEventListener(
        'keydown',
        handleEscape,
    );
});

onBeforeUnmount(() => {
    document.body.style.overflow = '';

    window.removeEventListener(
        'keydown',
        handleEscape,
    );
});
</script>

<template>
    <Teleport to="body">
        <Transition name="reservation-modal">
            <div
                v-if="open"
                class="reservation-signin-modal"
                role="dialog"
                aria-modal="true"
                aria-labelledby="reservation-signin-title"
                @click.self="closeModal"
            >
                <div class="reservation-signin-modal__card">
                    <button
                        type="button"
                        class="reservation-signin-modal__close"
                        aria-label="Close sign-in dialog"
                        @click="closeModal"
                    >
                        ×
                    </button>

                    <template v-if="currentStep === 'phone'">
                        <h2 id="reservation-signin-title">
                            Sign in
                        </h2>

                        <p class="reservation-signin-modal__description">
                            Enter your phone number and we’ll send
                            you a one-time verification code.
                        </p>

                        <form @submit.prevent="sendCode">
                            <label
                                class="reservation-signin-modal__label"
                                for="reservation-phone"
                            >
                                Phone number
                            </label>

                            <input
                                id="reservation-phone"
                                ref="phoneInput"
                                v-model="phone"
                                type="tel"
                                inputmode="tel"
                                autocomplete="tel"
                                placeholder="+923001234567"
                                :disabled="sendingCode"
                            />

                            <p class="reservation-signin-modal__hint">
                                Include the country code. For Pakistan,
                                use +92 and remove the starting zero.
                            </p>

                            <button
                                type="submit"
                                class="reservation-primary-button"
                                :disabled="sendingCode"
                            >
                                {{
                                    sendingCode
                                        ? 'Sending code...'
                                        : 'Continue'
                                }}
                            </button>
                        </form>
                    </template>

                    <template v-else>
                        <h2 id="reservation-signin-title">
                            Enter verification code
                        </h2>

                        <p class="reservation-signin-modal__description">
                            Enter the code sent to
                            <strong>
                                {{ maskedPhone }}
                            </strong>
                        </p>

                        <form @submit.prevent="verifyCode">
                            <label
                                class="reservation-signin-modal__label"
                                for="reservation-verification-code"
                            >
                                Verification code
                            </label>

                            <input
                                id="reservation-verification-code"
                                ref="codeInput"
                                v-model="verificationCode"
                                type="text"
                                inputmode="numeric"
                                autocomplete="one-time-code"
                                maxlength="10"
                                placeholder="Enter code"
                                :disabled="verifyingCode"
                            />

                            <button
                                type="submit"
                                class="reservation-primary-button"
                                :disabled="verifyingCode"
                            >
                                {{
                                    verifyingCode
                                        ? 'Verifying...'
                                        : 'Verify and sign in'
                                }}
                            </button>
                        </form>

                        <div class="reservation-signin-modal__secondary-actions">
                            <button
                                type="button"
                                :disabled="
                                    sendingCode ||
                                    verifyingCode
                                "
                                @click="resendCode"
                            >
                                Resend code
                            </button>

                            <button
                                type="button"
                                :disabled="
                                    sendingCode ||
                                    verifyingCode
                                "
                                @click="changePhone"
                            >
                                Change phone number
                            </button>
                        </div>
                    </template>

                    <p
                        v-if="successMessage"
                        class="reservation-signin-modal__success"
                        role="status"
                    >
                        {{ successMessage }}
                    </p>

                    <p
                        v-if="errorMessage"
                        class="reservation-signin-modal__error"
                        role="alert"
                    >
                        {{ errorMessage }}
                    </p>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>