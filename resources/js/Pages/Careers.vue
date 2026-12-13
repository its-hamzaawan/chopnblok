<script setup>
import { Head } from '@inertiajs/vue3';

import PublicLayout from '@/Layouts/PublicLayout.vue';
import CareersOverview from '@/Components/Careers/CareersOverview.vue';
</script>

<template>
    <PublicLayout active-page="careers">
        <Head title="Careers" />

        <div class="careers-page">
            <CareersOverview />
        </div>
    </PublicLayout>
</template>