<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue';

defineProps({
    pickupDestinations: {
        type: Array,
        default: () => [],
    },
});

const linkTarget = (opensInNewTab) => {
    return opensInNewTab ? '_blank' : '_self';
};

const linkRel = (opensInNewTab) => {
    return opensInNewTab
        ? 'noopener noreferrer'
        : undefined;
};
</script>

<template>
    <PublicLayout>
        <main class="cart-page">
            <section class="cart-page__container">
                <h1 class="cart-page__title">
                    Shopping Cart
                </h1>

                <p class="cart-page__message">
                    Online ordering and checkout are securely handled
                    through Toast. Select a location to view your menu
                    and continue your order.
                </p>

                <div
                    v-if="pickupDestinations.length"
                    class="cart-page__locations"
                >
                    <a
                        v-for="destination in pickupDestinations"
                        :key="destination.id"
                        :href="destination.external_url"
                        :target="linkTarget(
                            destination.opens_in_new_tab
                        )"
                        :rel="linkRel(
                            destination.opens_in_new_tab
                        )"
                        class="cart-page__button"
                    >
                        {{ destination.title }}
                    </a>
                </div>

                <p
                    v-else
                    class="cart-page__empty"
                >
                    Online ordering links are currently unavailable.
                </p>

                <a
                    href="/order"
                    class="cart-page__continue"
                >
                    Continue Shopping
                </a>
            </section>
        </main>
    </PublicLayout>
</template>

<style scoped>
.cart-page {
    min-height: 540px;
    padding: 100px 24px;
}

.cart-page__container {
    width: min(1100px, 100%);
    margin: 0 auto;
}

.cart-page__title {
    margin: 0 0 20px;
    font-size: clamp(1.75rem, 3vw, 2.5rem);
    font-weight: 400;
    text-transform: uppercase;
}

.cart-page__message {
    max-width: 650px;
    margin-bottom: 32px;
    line-height: 1.7;
}

.cart-page__locations {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 30px;
}

.cart-page__button,
.cart-page__continue {
    display: inline-flex;
    min-height: 46px;
    align-items: center;
    justify-content: center;
    padding: 12px 28px;
    border: 1px solid currentColor;
    border-radius: 999px;
    text-decoration: none;
    text-transform: uppercase;
    letter-spacing: 0.2em;
    transition:
        background-color 180ms ease,
        color 180ms ease;
}

.cart-page__button:hover,
.cart-page__continue:hover {
    background: #a7854f;
    color: #ffffff;
}

.cart-page__empty {
    margin-bottom: 30px;
}
</style>