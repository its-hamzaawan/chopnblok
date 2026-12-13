<script setup>
defineProps({
    article: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['open']);
</script>

<template>
    <article class="press-article-card">
        <button
            type="button"
            class="press-article-card__button"
            :aria-label="`Read ${article.title}`"
            @click="emit('open', article)"
        >
            <div class="press-article-card__media">
                <img
                    v-if="article.image"
                    class="press-article-card__image"
                    :src="article.image"
                    :alt="article.imageAlt || article.title"
                    loading="lazy"
                />

                <div
                    v-else
                    class="press-article-card__placeholder"
                >
                    <span>Press Feature</span>
                </div>
            </div>

            <div class="press-article-card__content">
                <h2 class="press-article-card__title">
                    {{ article.title }}
                </h2>

                <time
                    v-if="article.date"
                    class="press-article-card__date"
                    :datetime="article.publishedAt || undefined"
                >
                    {{ article.date }}
                </time>
            </div>
        </button>
    </article>
</template>