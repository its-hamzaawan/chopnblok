<script setup>
import { Head } from '@inertiajs/vue3';
import PublicLayout from '@/Layouts/PublicLayout.vue';

import AboutHero from '@/Components/About/AboutHero.vue';
import AboutPurposeGallery from '@/Components/About/AboutPurposeGallery.vue';
import WestAfricanRoots from '@/Components/About/WestAfricanRoots.vue';
import CulturedCuisine from '@/Components/About/CulturedCuisine.vue';
import CraftBeverages from '@/Components/About/CraftBeverages.vue';
 import OurCharacter from '@/Components/About/OurCharacter.vue';
 import PlantYourFlag from '@/Components/About/PlantYourFlag.vue';
 import AboutCommunityGallery from '@/Components/About/AboutCommunityGallery.vue';
</script>

<template>
    <PublicLayout active-page="about">
        <Head title="About" />

        <AboutHero />

        <AboutPurposeGallery />

        <WestAfricanRoots />

        <CulturedCuisine />

         <CraftBeverages />

          <OurCharacter />

          <PlantYourFlag />

          <AboutCommunityGallery />
    </PublicLayout>
</template>