<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    status: {
        type: String,
        default: '',
    },
});

const form = useForm({
    email: '',
});

const submit = () => {
    form.post(route('password.email'));
};
</script>

<template>
    <GuestLayout
        title="Forgot your password?"
        subtitle="Enter your email and we will send you a password reset link"
    >
        <Head title="Forgot Password" />

        <div v-if="status" class="auth-success">
            {{ status }}
        </div>

        <form class="auth-form" @submit.prevent="submit">
            <div class="auth-field">
                <label class="auth-label" for="email">
                    Email address
                    <span class="auth-required">*</span>
                </label>

                <input
                    id="email"
                    v-model="form.email"
                    class="auth-input"
                    type="email"
                    placeholder="email@example.com"
                    autocomplete="username"
                    required
                    autofocus
                />

                <p v-if="form.errors.email" class="auth-error">
                    {{ form.errors.email }}
                </p>
            </div>

            <button
                type="submit"
                class="auth-button"
                :disabled="form.processing"
            >
                {{
                    form.processing
                        ? 'Sending reset link...'
                        : 'Send password reset link'
                }}
            </button>

            <p class="auth-secondary">
                Remember your password?

                <Link :href="route('login')" class="auth-link">
                    Log in
                </Link>
            </p>
        </form>
    </GuestLayout>
</template>