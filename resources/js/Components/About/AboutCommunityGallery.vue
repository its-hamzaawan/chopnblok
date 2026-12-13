<script setup>
const upperImages = [
    {
        src: '/images/about/community-gallery/community-1.webp',
        alt: 'A guest enjoying freshly prepared ChopnBlok food',
        featured: true,
        position: 'center center',
    },
    {
        src: '/images/about/community-gallery/community-2.webp',
        alt: 'A ChopnBlok plated meal',
        position: 'center center',
    },
    {
        src: '/images/about/community-gallery/community-3.webp',
        alt: 'A guest enjoying ChopnBlok',
        position: 'center center',
    },
];

const lowerImages = [
    {
        src: '/images/about/community-gallery/community-4.webp',
        alt: 'A guest enjoying a ChopnBlok craft beverage',
        position: 'center center',
    },
    {
        src: '/images/about/community-gallery/community-5.webp',
        alt: 'A guest enjoying a ChopnBlok meal',
        position: 'center center',
    },
];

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
</script>

<template>
    <section
        class="about-community-gallery"
        aria-label="ChopnBlok food, community, and contact information"
    >
        <!-- Five-image collage -->
        <div class="about-community-gallery__collage">
            <div class="about-community-gallery__upper">
                <figure
                    v-for="image in upperImages"
                    :key="image.src"
                    class="about-community-gallery__item"
                    :class="{
                        'about-community-gallery__item--featured':
                            image.featured,
                    }"
                >
                    <img
                        :src="image.src"
                        :alt="image.alt"
                        :style="{ objectPosition: image.position }"
                        class="about-community-gallery__image"
                        loading="lazy"
                        decoding="async"
                    />

                    <span
                        class="about-community-gallery__hover-overlay"
                        aria-hidden="true"
                    ></span>
                </figure>
            </div>

            <div class="about-community-gallery__lower">
                <figure
                    v-for="image in lowerImages"
                    :key="image.src"
                    class="about-community-gallery__item about-community-gallery__item--square"
                >
                    <img
                        :src="image.src"
                        :alt="image.alt"
                        :style="{ objectPosition: image.position }"
                        class="about-community-gallery__image"
                        loading="lazy"
                        decoding="async"
                    />

                    <span
                        class="about-community-gallery__hover-overlay"
                        aria-hidden="true"
                    ></span>
                </figure>
            </div>
        </div>

        <!-- About-page brand and social block -->
        <div class="about-community-gallery__brand">
            <div class="about-community-gallery__brand-inner">
                <img
                    src="/images/brand/chopnblok-logo.webp"
                    alt="ChopnBlok"
                    class="about-community-gallery__brand-logo"
                />

                <nav
                    class="about-community-gallery__socials"
                    aria-label="ChopnBlok social links"
                >
                    <a
                        v-for="social in socialLinks"
                        :key="social.label"
                        :href="social.href"
                        class="about-community-gallery__social-link"
                        :aria-label="social.label"
                        :title="social.label"
                        :target="
                            social.href.startsWith('http')
                                ? '_blank'
                                : undefined
                        "
                        :rel="
                            social.href.startsWith('http')
                                ? 'noopener noreferrer'
                                : undefined
                        "
                    >
                        <!-- Link -->
                        <svg
                            v-if="social.icon === 'link'"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path
                                d="M10.6 13.4a1 1 0 0 0 1.4 0l2.8-2.8a1 1 0 1 0-1.4-1.4L10.6 12a1 1 0 0 0 0 1.4Z"
                            />
                            <path
                                d="M8.5 16H7a5 5 0 0 1 0-10h4a5 5 0 0 1 4.6 3"
                            />
                            <path
                                d="M15.5 8H17a5 5 0 1 1 0 10h-4a5 5 0 0 1-4.6-3"
                            />
                        </svg>

                        <!-- Email -->
                        <svg
                            v-else-if="social.icon === 'email'"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path d="M3 5h18v14H3z" />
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
                            <circle cx="12" cy="12" r="4" />
                            <circle cx="17.5" cy="6.5" r="1" />
                        </svg>

                        <!-- Facebook -->
                        <svg
                            v-else
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                            class="about-community-gallery__facebook-icon"
                        >
                            <path
                                d="M14 8h3V4.5c-.7-.1-1.8-.3-3.2-.3-3.2 0-5.3 1.9-5.3 5.5V13H5v4h3.5v7H13v-7h3.5l.6-4H13v-2.9C13 8.9 13.4 8 14 8Z"
                            />
                        </svg>
                    </a>
                </nav>

                <p class="about-community-gallery__location">
                    <span aria-hidden="true">|</span>
                    Houston, TX, USA
                    <span aria-hidden="true">|</span>
                </p>
            </div>
        </div>
    </section>
</template>