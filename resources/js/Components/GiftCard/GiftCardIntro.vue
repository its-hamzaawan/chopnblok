<script setup>
const giftCardPurchaseUrl = 'https://example.com/gift-card';

/*
 * Replace the temporary URL above with the actual external gift-card
 * purchase link when it becomes available.
 */
</script>

<template>
    <section
        class="gift-card-intro"
        aria-labelledby="gift-card-heading"
    >
        <div class="gift-card-intro__container">
            <div class="gift-card-intro__content">
                <h1
                    id="gift-card-heading"
                    class="gift-card-intro__heading"
                >
                    Gift Card
                </h1>

                <p class="gift-card-intro__description">
                    Looking for the perfect gift? Treat your loved ones to an
                    unforgettable dining experience with a ChopnBlok gift card!
                    Whether it’s a birthday, anniversary, or just because, our
                    gift cards are the ideal way to share the joy of great food
                    and good vibes.
                </p>

                <a
                    :href="giftCardPurchaseUrl"
                    class="gift-card-intro__button"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Gift Card Purchase
                </a>
            </div>

            <figure class="gift-card-intro__media">
                <img
                    src="/images/gift-card/gift-card-hero.webp"
                    alt="Colorful ChopnBlok artwork featuring a portrait and vibrant restaurant decor"
                    class="gift-card-intro__image"
                    loading="eager"
                    decoding="async"
                />
            </figure>
        </div>
    </section>
</template>