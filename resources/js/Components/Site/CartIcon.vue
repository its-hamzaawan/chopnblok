<script setup>
defineProps({
    count: {
        type: Number,
        default: 0,
    },
});
</script>

<template>
    <span class="cart-icon-wrapper" aria-label="Shopping cart">
        <svg
            class="cart-icon"
            viewBox="0 0 32 32"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
            aria-hidden="true"
        >
            <path
                d="M3 5H7L10.25 20H24.75L28 10H9"
                stroke="currentColor"
                stroke-width="2.8"
                stroke-linecap="round"
                stroke-linejoin="round"
            />

            <circle cx="12" cy="25.5" r="2" fill="currentColor" />
            <circle cx="24" cy="25.5" r="2" fill="currentColor" />
        </svg>

        <span class="cart-count">
            {{ count }}
        </span>
    </span>
</template>