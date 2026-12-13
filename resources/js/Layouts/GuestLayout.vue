<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    title: {
        type: String,
        required: true,
    },
    subtitle: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <div class="auth-page">
        <main class="auth-panel">
            <Link
                href="/"
                class="auth-logo-link"
                aria-label="Go to homepage"
            >
                <img
                    src="/images/chopnblok-logo.png"
                    alt="ChopnBlok"
                    class="auth-logo"
                />
            </Link>

            <header class="auth-heading">
                <h1>{{ title }}</h1>

                <p v-if="subtitle">
                    {{ subtitle }}
                </p>
            </header>

            <section class="auth-content">
                <slot />
            </section>
        </main>
    </div>
</template>