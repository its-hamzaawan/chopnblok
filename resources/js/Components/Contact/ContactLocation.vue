<script setup>
import ContactLocationCard from '@/Components/Contact/ContactLocationCard.vue';
import SiteSocialLinks from '@/Components/Site/SiteSocialLinks.vue';

const locations = [
    {
        id: 'montrose',
        name: 'Montrose',
        address: '507 Westheimer Road, Houston TX 77006',
        phone: '(832) 962-4500',
        phoneHref: 'tel:+18329624500',
        mapZoom: 12,

        actions: [
            {
                label: 'Make a Reservation',
                href: '/reservations',
            },
            {
                label: 'Order Online',
                href: '/order',
            },
        ],
    },
    {
        id: 'the-post',
        name: 'The Post',
        address: '401 Franklin Street, Houston, TX, 77201',
        phone: '(281) 631-5009',
        phoneHref: 'tel:+12816315009',
        mapZoom: 12,

        actions: [
            {
                label: 'Order Online',
                href: '/order',
            },
        ],
    },
];
</script>

<template>
    <section
        class="contact-locations"
        aria-label="ChopnBlok locations"
    >
        <div class="contact-locations__container">
            <SiteSocialLinks variant="outlined" />

            <div class="contact-locations__list">
                <ContactLocationCard
                    v-for="location in locations"
                    :key="location.id"
                    :location="location"
                />
            </div>
        </div>
    </section>
</template>