<script setup>
import SiteHeader from '@/Components/Site/SiteHeader.vue';
import SiteFooter from '@/Components/Site/SiteFooter.vue';
import SiteBrandContact from '@/Components/Site/SiteBrandContact.vue';

defineProps({
    activePage: {
        type: String,
        default: '',
    },
});
</script>

<template>
    <div class="public-layout">
        <SiteHeader :active-page="activePage" />

        <main class="public-layout__main">
            <slot />
        </main>

        <SiteFooter />

         <SiteBrandContact />
    </div>
</template>