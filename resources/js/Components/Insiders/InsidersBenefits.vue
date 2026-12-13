<script setup>
const benefits = [
    {
        id: 'events',
        title: 'Be the First to Know About Exciting Events',
        description:
            'Get insider access to cultural experiences, live events, and community gatherings. From chef-led tastings to themed celebrations, you’ll be the first to reserve your spot at these unforgettable occasions.',
        image: '/images/insiders/benefits/insider-events.webp',
        alt: 'A ChopnBlok West African soup served with rice and coconut',
        imagePosition: 'center center',
    },
    {
        id: 'perks',
        title: 'Exclusive Members-Only Perks',
        description:
            'We’re launching exclusive perks just for Insiders! From special discounts on our signature dishes to curated dining experiences, ChòpnBlok Insiders enjoy benefits that bring more flavor to every visit.',
        image: '/images/insiders/benefits/insider-perks.webp',
        alt: 'ChopnBlok craft drinks served in branded cups',
        imagePosition: 'center center',
    },
    {
        id: 'rewards',
        title: 'Start Earning Delicious Rewards',
        description:
            'Every bite brings you closer to rewards! Earn points for every dollar spent, and redeem them for your favorite West African-inspired dishes and drinks. Loyalty never tasted so good.',
        image: '/images/insiders/benefits/insider-rewards.webp',
        alt: 'A guest enjoying a ChopnBlok drink and meal',
        imagePosition: 'center center',
    },
];
</script>

<template>
    <section
        class="insiders-benefits"
        aria-labelledby="insiders-benefits-heading"
    >
        <h2
            id="insiders-benefits-heading"
            class="visually-hidden"
        >
            ChopnBlok Insider Benefits
        </h2>

        <div class="insiders-benefits__container">
            <article
                v-for="(benefit, index) in benefits"
                :key="benefit.id"
                class="insiders-benefit"
                :class="{
                    'insiders-benefit--reversed': index % 2 === 1,
                }"
            >
                <figure class="insiders-benefit__media">
                    <img
                        :src="benefit.image"
                        :alt="benefit.alt"
                        :style="{ objectPosition: benefit.imagePosition }"
                        class="insiders-benefit__image"
                        loading="lazy"
                        decoding="async"
                    />
                </figure>

                <div class="insiders-benefit__content">
                    <h3 class="insiders-benefit__title">
                        {{ benefit.title }}
                    </h3>

                    <p class="insiders-benefit__description">
                        {{ benefit.description }}
                    </p>
                </div>
            </article>
        </div>
    </section>
</template>