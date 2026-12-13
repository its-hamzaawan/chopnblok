<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: {
        type: Boolean,
        default: false,
    },
    status: {
        type: String,
        default: '',
    },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout
        title="Log in to your account"
        subtitle="Enter your email and password below to log in"
    >
        <Head title="Log in" />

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

            <div class="auth-field">
                <label class="auth-label" for="password">
                    Password
                    <span class="auth-required">*</span>
                </label>

                <input
                    id="password"
                    v-model="form.password"
                    class="auth-input"
                    type="password"
                    placeholder="Password"
                    autocomplete="current-password"
                    required
                />

                <p v-if="form.errors.password" class="auth-error">
                    {{ form.errors.password }}
                </p>

                <div v-if="canResetPassword" class="auth-forgot-row">
                    <Link
                        :href="route('password.request')"
                        class="auth-link"
                    >
                        Forgot password?
                    </Link>
                </div>
            </div>

            <label class="auth-remember">
                <input
                    v-model="form.remember"
                    class="auth-checkbox"
                    type="checkbox"
                    name="remember"
                />

                <span>Remember me</span>
            </label>

            <button
                type="submit"
                class="auth-button auth-button-login"
                :disabled="form.processing"
            >
                {{ form.processing ? 'Logging in...' : 'Log in' }}
            </button>
        </form>
    </GuestLayout>
</template>