<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import HouseRules from '@/Components/Faq/HouseRules.vue';
</script>

<template>
    <PublicLayout active-page="faq">
        <Head title="FAQ" />

        <main class="faq-page">
            <HouseRules />
        </main>
    </PublicLayout>
</template>