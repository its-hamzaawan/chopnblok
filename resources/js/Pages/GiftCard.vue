<script setup>
import { Head } from '@inertiajs/vue3';

import PublicLayout from '@/Layouts/PublicLayout.vue';
// import SiteBrandContact from '@/Components/Site/SiteBrandContact.vue';
import GiftCardIntro from '@/Components/GiftCard/GiftCardIntro.vue';
</script>

<template>
    <PublicLayout active-page="gift-card">
        <Head title="Gift Card" />

        <div class="gift-card-page">
            <GiftCardIntro />

            <!-- <SiteBrandContact /> -->
        </div>
    </PublicLayout>
</template>