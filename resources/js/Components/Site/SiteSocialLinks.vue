<script setup>
defineProps({
    variant: {
        type: String,
        default: 'plain',
        validator: (value) => ['plain', 'outlined'].includes(value),
    },
});

const socialLinks = [
    {
        label: 'ChopnBlok website',
        href: 'https://chopnblok.com',
        icon: 'link',
    },
    {
        label: 'Email ChopnBlok',
        href: 'mailto:info@chopnblok.com',
        icon: 'email',
    },
    {
        label: 'ChopnBlok on Instagram',
        href: 'https://www.instagram.com/chopnblok',
        icon: 'instagram',
    },
    {
        label: 'ChopnBlok on Facebook',
        href: 'https://www.facebook.com/chopnblok',
        icon: 'facebook',
    },
];

const isExternal = (href) => href.startsWith('http');
</script>

<template>
    <nav
        class="site-social-links"
        :class="`site-social-links--${variant}`"
        aria-label="ChopnBlok social links"
    >
        <a
            v-for="social in socialLinks"
            :key="social.label"
            :href="social.href"
            class="site-social-links__link"
            :aria-label="social.label"
            :title="social.label"
            :target="isExternal(social.href) ? '_blank' : undefined"
            :rel="
                isExternal(social.href)
                    ? 'noopener noreferrer'
                    : undefined
            "
        >
            <!-- Website/link -->
            <svg
                v-if="social.icon === 'link'"
                viewBox="0 0 24 24"
                aria-hidden="true"
            >
                <path
                    d="M9.5 13.5a3 3 0 0 0 4.25 0l2-2a3 3 0 0 0-4.25-4.25l-1.1 1.1"
                />
                <path
                    d="M14.5 10.5a3 3 0 0 0-4.25 0l-2 2a3 3 0 0 0 4.25 4.25l1.1-1.1"
                />
            </svg>

            <!-- Email -->
            <svg
                v-else-if="social.icon === 'email'"
                viewBox="0 0 24 24"
                aria-hidden="true"
            >
                <rect
                    x="3"
                    y="5"
                    width="18"
                    height="14"
                    rx="1"
                />
                <path d="m4 6 8 7 8-7" />
            </svg>

            <!-- Instagram -->
            <svg
                v-else-if="social.icon === 'instagram'"
                viewBox="0 0 24 24"
                aria-hidden="true"
            >
                <rect
                    x="3"
                    y="3"
                    width="18"
                    height="18"
                    rx="5"
                />
                <circle
                    cx="12"
                    cy="12"
                    r="4"
                />
                <circle
                    cx="17.4"
                    cy="6.6"
                    r="1"
                    class="site-social-links__filled-shape"
                />
            </svg>

            <!-- Facebook -->
            <svg
                v-else
                viewBox="0 0 24 24"
                aria-hidden="true"
                class="site-social-links__facebook"
            >
                <path
                    d="M14 8h3V4.5c-.7-.1-1.8-.3-3.2-.3-3.2 0-5.3 1.9-5.3 5.5V13H5v4h3.5v7H13v-7h3.5l.6-4H13v-2.9C13 8.9 13.4 8 14 8Z"
                />
            </svg>
        </a>
    </nav>
</template>