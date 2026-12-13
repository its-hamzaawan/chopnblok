<script setup>
import { Head } from '@inertiajs/vue3';

import PublicLayout from '@/Layouts/PublicLayout.vue';
import ContactHero from '@/Components/Contact/ContactHero.vue';
import ContactLocation from '@/Components/Contact/ContactLocation.vue';
</script>

<template>
    <PublicLayout active-page="contact">
        <Head title="Contact" />

        <div class="contact-page">
            <ContactHero />

            <ContactLocation />
        </div>
    </PublicLayout>
</template>