<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => {
            form.reset('password', 'password_confirmation');
        },
    });
};
</script>

<template>
    <GuestLayout
        title="Create your account"
        subtitle="Enter your details below to create an account"
    >
        <Head title="Register" />

        <form class="auth-form" @submit.prevent="submit">
            <div class="auth-field">
                <label class="auth-label" for="name">
                    Name
                    <span class="auth-required">*</span>
                </label>

                <input
                    id="name"
                    v-model="form.name"
                    class="auth-input"
                    type="text"
                    placeholder="Your name"
                    autocomplete="name"
                    required
                    autofocus
                />

                <p v-if="form.errors.name" class="auth-error">
                    {{ form.errors.name }}
                </p>
            </div>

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
                    autocomplete="new-password"
                    required
                />

                <p v-if="form.errors.password" class="auth-error">
                    {{ form.errors.password }}
                </p>
            </div>

            <div class="auth-field">
                <label class="auth-label" for="password_confirmation">
                    Confirm password
                    <span class="auth-required">*</span>
                </label>

                <input
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    class="auth-input"
                    type="password"
                    placeholder="Confirm password"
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
                {{ form.processing ? 'Creating account...' : 'Register' }}
            </button>

            <p class="auth-secondary">
                Already have an account?

                <Link :href="route('login')" class="auth-link">
                    Log in
                </Link>
            </p>
        </form>
    </GuestLayout>
</template>