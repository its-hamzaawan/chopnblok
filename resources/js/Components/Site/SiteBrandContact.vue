<script setup>
defineProps({
    location: {
        type: String,
        default: 'Houston, TX, USA',
    },
});

const socialLinks = [
    {
        label: 'Website',
        href: 'https://chopnblok.com',
        icon: 'link',
    },
    {
        label: 'Email',
        href: 'mailto:info@chopnblok.com',
        icon: 'email',
    },
    {
        label: 'Instagram',
        href: 'https://www.instagram.com/chopnblok',
        icon: 'instagram',
    },
    {
        label: 'Facebook',
        href: 'https://www.facebook.com/chopnblok',
        icon: 'facebook',
    },
];

const isExternalLink = (href) => {
    return href.startsWith('http');
};
</script>

<template>
    <section
        class="site-brand-contact"
        aria-label="ChopnBlok contact and social information"
    >
        <div class="site-brand-contact__inner">
            <img
                src="/images/brand/chopnblok-logo.webp"
                alt="ChopnBlok"
                class="site-brand-contact__logo"
                loading="lazy"
                decoding="async"
            />

            <nav
                class="site-brand-contact__socials"
                aria-label="ChopnBlok social links"
            >
                <a
                    v-for="social in socialLinks"
                    :key="social.label"
                    :href="social.href"
                    class="site-brand-contact__social-link"
                    :aria-label="social.label"
                    :title="social.label"
                    :target="
                        isExternalLink(social.href)
                            ? '_blank'
                            : undefined
                    "
                    :rel="
                        isExternalLink(social.href)
                            ? 'noopener noreferrer'
                            : undefined
                    "
                >
                    <!-- Website link icon -->
                    <svg
                        v-if="social.icon === 'link'"
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                    >
                        <path
                            d="M10.5 13.5a2 2 0 0 0 3 0l2-2a2.12 2.12 0 0 0-3-3l-1.15 1.15"
                        />

                        <path
                            d="M13.5 10.5a2 2 0 0 0-3 0l-2 2a2.12 2.12 0 0 0 3 3l1.15-1.15"
                        />
                    </svg>

                    <!-- Email icon -->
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
                        />

                        <path d="m4 6 8 7 8-7" />
                    </svg>

                    <!-- Instagram icon -->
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
                            cx="17.5"
                            cy="6.5"
                            r="1"
                            class="site-brand-contact__instagram-dot"
                        />
                    </svg>

                    <!-- Facebook icon -->
                    <svg
                        v-else
                        viewBox="0 0 24 24"
                        aria-hidden="true"
                        class="site-brand-contact__facebook-icon"
                    >
                        <path
                            d="M14 8h3V4.5c-.7-.1-1.8-.3-3.2-.3-3.2 0-5.3 1.9-5.3 5.5V13H5v4h3.5v7H13v-7h3.5l.6-4H13v-2.9C13 8.9 13.4 8 14 8Z"
                        />
                    </svg>
                </a>
            </nav>

            <p class="site-brand-contact__location">
                <span aria-hidden="true">|</span>

                {{ location }}

                <span aria-hidden="true">|</span>
            </p>
        </div>
    </section>
</template>