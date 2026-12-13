<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm({
    password: '',
});

const submit = () => {
    form.post(route('password.confirm'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <GuestLayout
        title="Confirm your password"
        subtitle="Please confirm your password before continuing"
    >
        <Head title="Confirm Password" />

        <form class="auth-form" @submit.prevent="submit">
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
                    autofocus
                />

                <p v-if="form.errors.password" class="auth-error">
                    {{ form.errors.password }}
                </p>
            </div>

            <button
                type="submit"
                class="auth-button"
                :disabled="form.processing"
            >
                {{ form.processing ? 'Confirming...' : 'Confirm password' }}
            </button>
        </form>
    </GuestLayout>
</template>