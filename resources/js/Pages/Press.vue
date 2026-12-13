<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';
import PressHero from '@/Components/Press/PressHero.vue';
import PressArticles from '@/Components/Press/PressArticles.vue';

defineProps({
    articles: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <PublicLayout active-page="press">
        <Head title="Press" />

        <main class="press-page">
            <PressHero />

            <PressArticles :articles="articles" />

   
        </main>
    </PublicLayout>
</template>