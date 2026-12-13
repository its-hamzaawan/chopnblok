<script setup>
const menuPanels = [
    {
        id: 'food-menu',
        title: 'ChopnBlok Food Menu',
        src: '/images/menu/Menu-1.webp',
        alt: 'ChopnBlok food menu showing blok pairings, small chops, sides, and meal selections',
    },
    {
        id: 'drinks-menu',
        title: 'ChopnBlok Drinks Menu',
        src: '/images/menu/Menu-2.webp',
        alt: 'ChopnBlok drinks menu showing cocktails, refreshers, frozen drinks, wine, and beer',
    },
];
</script>

<template>
    <section
        class="menu-panels"
        aria-label="ChopnBlok menu panels"
    >
        <div class="menu-panels__container">
            <figure
                v-for="(panel, index) in menuPanels"
                :key="panel.id"
                class="menu-panel"
            >
                <a
                    :href="panel.src"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="menu-panel__link"
                    :aria-label="`Open the full-size ${panel.title}`"
                >
                    <img
                        :src="panel.src"
                        :alt="panel.alt"
                        class="menu-panel__image"
                        :loading="index === 0 ? 'eager' : 'lazy'"
                        decoding="async"
                    />

                    <span
                        class="menu-panel__overlay"
                        aria-hidden="true"
                    ></span>

                    <span class="menu-panel__open-label">
                        View Full Menu
                    </span>
                </a>

                <figcaption class="menu-panel__caption">
                    {{ panel.title }}
                </figcaption>
            </figure>
        </div>
    </section>
</template>