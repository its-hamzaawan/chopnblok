<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    email: {
        type: String,
        required: true,
    },
    token: {
        type: String,
        required: true,
    },
});

const form = useForm({
    token: props.token,
    email: props.email,
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('password.store'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation');
        },
    });
};
</script>

<template>
    <GuestLayout
        title="Reset your password"
        subtitle="Enter a new password for your account"
    >
        <Head title="Reset Password" />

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

            <div class="auth-field">
                <label class="auth-label" for="password">
                    New password
                    <span class="auth-required">*</span>
                </label>

                <input
                    id="password"
                    v-model="form.password"
                    class="auth-input"
                    type="password"
                    placeholder="New password"
                    autocomplete="new-password"
                    required
                />

                <p v-if="form.errors.password" class="auth-error">
                    {{ form.errors.password }}
                </p>
            </div>

            <div class="auth-field">
                <label class="auth-label" for="password_confirmation">
                    Confirm new password
                    <span class="auth-required">*</span>
                </label>

                <input
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    class="auth-input"
                    type="password"
                    placeholder="Confirm new password"
                    autocomplete="new-password"
                    required
                />

                <p
                    v-if="form.errors.password_confirmation"
                    class="auth-error"
                >
                    {{ form.errors.password_confirmation }}
                </p>
            </div>

            <button
                type="submit"
                class="auth-button"
                :disabled="form.processing"
            >
                {{ form.processing ? 'Resetting password...' : 'Reset password' }}
            </button>

            <p class="auth-secondary">
                <Link :href="route('login')" class="auth-link">
                    Back to login
                </Link>
            </p>
        </form>
    </GuestLayout>
</template>