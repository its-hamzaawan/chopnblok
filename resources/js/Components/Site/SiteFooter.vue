<script setup>
import { Link } from '@inertiajs/vue3';

const footerLinks = [
    {
        label: 'About',
        href: '/about',
    },
    {
        label: 'Dining',
        href: '/reservations',
    },
    {
        label: 'Press',
        href: '/press',
    },
    {
        label: 'Contact',
        href: '/contact',
    },
    {
        label: 'Privacy Policy',
        href: '/privacy-policy',
    },
    {
        label: 'FAQ',
        href: '/faq',
    },
];
</script>

<template>
    <footer class="site-footer">
        <nav
            class="site-footer__navigation"
            aria-label="Footer navigation"
        >
            <Link
                v-for="link in footerLinks"
                :key="link.label"
                :href="link.href"
                class="site-footer__link"
            >
                {{ link.label }}
            </Link>
        </nav>
    </footer>
    

    
</template>