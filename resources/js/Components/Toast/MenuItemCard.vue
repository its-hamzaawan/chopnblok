<script setup>
defineProps({
    item: {
        type: Object,
        required: true,
    },
});

const formatPrice = (price) => {
    if (price === null || price === undefined) {
        return null;
    }

    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
    }).format(Number(price));
};
</script>

<template>
    <article class="menu-item">
        <img
            v-if="item.image"
            :src="item.image"
            :alt="item.name"
            class="menu-item-image"
            loading="lazy"
        />

        <div class="menu-item-content">
            <div class="menu-item-heading">
                <h3>{{ item.name }}</h3>

                <span v-if="formatPrice(item.price)">
                    {{ formatPrice(item.price) }}
                </span>
            </div>

            <p v-if="item.description">
                {{ item.description }}
            </p>

            <p
                v-if="
                    item.price === null &&
                    item.pricing_strategy
                "
                class="pricing-note"
            >
                Price varies by selection.
            </p>
        </div>
    </article>
</template>

<style scoped>
.menu-item {
    overflow: hidden;
    border-bottom: 1px solid rgb(0 0 0 / 20%);
    padding-block: 1.25rem;
}

.menu-item-image {
    width: 100%;
    aspect-ratio: 4 / 3;
    object-fit: cover;
    margin-bottom: 1rem;
}

.menu-item-heading {
    display: flex;
    align-items: baseline;
    justify-content: space-between;
    gap: 1rem;
}

.menu-item-heading h3 {
    font-size: 1.3rem;
    font-weight: 700;
}

.menu-item-content p {
    margin-top: 0.6rem;
    line-height: 1.55;
}

.pricing-note {
    font-size: 0.85rem;
    font-style: italic;
}
</style>