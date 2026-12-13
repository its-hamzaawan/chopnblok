<script setup>
import { Head } from '@inertiajs/vue3';

import PublicLayout from '@/Layouts/PublicLayout.vue';
import InsidersHero from '@/Components/Insiders/InsidersHero.vue';
import InsidersJoin from '@/Components/Insiders/InsidersJoin.vue';
import InsidersBenefits from '@/Components/Insiders/InsidersBenefits.vue';
import InsidersCommunityVideo from '@/Components/Insiders/InsidersCommunityVideo.vue';
import SiteBrandContact from '@/Components/Site/SiteBrandContact.vue';
</script>

<template>
    <PublicLayout active-page="insiders">
        <Head title="ChopnBlok Insiders" />

        <div class="insiders-page">
            <InsidersHero />

            <InsidersJoin />

             <InsidersBenefits />

             <InsidersCommunityVideo/>

             <SiteBrandContact/>
        </div>
    </PublicLayout>
</template>