<script setup>
import { computed } from 'vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    status: {
        type: String,
        default: '',
    },
});

const form = useForm({});

const submit = () => {
    form.post(route('verification.send'));
};

const verificationLinkSent = computed(() => {
    return props.status === 'verification-link-sent';
});
</script>

<template>
    <GuestLayout
        title="Verify your email"
        subtitle="Check your inbox to finish creating your account"
    >
        <Head title="Email Verification" />

        <p class="auth-copy">
            We sent a verification link to your email address. Click the link
            in that email to continue. If you did not receive it, you can send
            another one.
        </p>

        <div v-if="verificationLinkSent" class="auth-success">
            A new verification link has been sent to the email address you
            provided during registration.
        </div>

        <form @submit.prevent="submit">
            <button
                type="submit"
                class="auth-button"
                :disabled="form.processing"
            >
                {{
                    form.processing
                        ? 'Sending verification email...'
                        : 'Resend verification email'
                }}
            </button>

            <p class="auth-secondary">
                <Link
                    :href="route('logout')"
                    method="post"
                    as="button"
                    class="auth-link"
                >
                    Log out
                </Link>
            </p>
        </form>
    </GuestLayout>
</template>