<script setup>
import { computed } from 'vue';

const props = defineProps({
    article: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['back']);

const contentParagraphs = computed(() => {
    if (!props.article.content) {
        return [];
    }

    if (Array.isArray(props.article.content)) {
        return props.article.content;
    }

    return props.article.content
        .split(/\n\s*\n/)
        .map((paragraph) => paragraph.trim())
        .filter(Boolean);
});

const articleSections = computed(() => {
    if (
        Array.isArray(props.article.sections) &&
        props.article.sections.length
    ) {
        return props.article.sections;
    }

    return [];
});
</script>

<template>
    <article class="press-detail">
        <div class="press-detail__container">
            <button
                type="button"
                class="press-detail__back"
                aria-label="Return to all press articles"
                @click="emit('back')"
            >
                <span aria-hidden="true">←</span>
                <span>Back to Press</span>
            </button>

            <header class="press-detail__header">
                <p class="press-detail__feature-title">
                    {{ article.title }}
                </p>

                <time
                    v-if="article.date"
                    class="press-detail__top-date"
                    :datetime="article.publishedAt || undefined"
                >
                    {{ article.date }}
                </time>
            </header>

            <div class="press-detail__article">
                <h1 class="press-detail__headline">
                    {{ article.headline || article.title }}
                </h1>

                <div
                    v-if="article.author || article.authorLabel"
                    class="press-detail__byline"
                >
                    <span>By</span>

                    <span class="press-detail__author">
                        {{ article.author || article.authorLabel }}
                    </span>

                    <template v-if="article.originalPublishedDate">
                        <span>on</span>

                        <time :datetime="article.originalPublishedDate">
                            {{ article.originalPublishedDateFormatted }}
                        </time>
                    </template>
                </div>

                <figure
                    v-if="article.detailImage"
                    class="press-detail__figure"
                >
                    <img
                        class="press-detail__image"
                        :src="article.detailImage"
                        :alt="article.detailImageAlt || article.title"
                    />

                    <figcaption
                        v-if="article.imageCaption"
                        class="press-detail__caption"
                    >
                        {{ article.imageCaption }}
                    </figcaption>
                </figure>

                <div class="press-detail__body">
                    <p
                        v-if="article.excerpt"
                        class="press-detail__introduction"
                    >
                        {{ article.excerpt }}
                    </p>

                    <template v-if="articleSections.length">
                        <section
                            v-for="(section, sectionIndex) in articleSections"
                            :key="`${article.slug}-section-${sectionIndex}`"
                            class="press-detail__section"
                        >
                            <h2
                                v-if="section.heading"
                                class="press-detail__section-heading"
                            >
                                {{ section.heading }}
                            </h2>

                            <p
                                v-for="(paragraph, paragraphIndex) in section.paragraphs"
                                :key="`${article.slug}-${sectionIndex}-${paragraphIndex}`"
                            >
                                {{ paragraph }}
                            </p>
                        </section>
                    </template>

                    <template v-else>
                        <p
                            v-for="(paragraph, index) in contentParagraphs"
                            :key="`${article.slug}-paragraph-${index}`"
                        >
                            {{ paragraph }}
                        </p>
                    </template>
                </div>
            </div>

            <footer class="press-detail__footer">
                <button
                    type="button"
                    class="press-detail__footer-button"
                    @click="emit('back')"
                >
                    <span aria-hidden="true">←</span>
                    View all press
                </button>
            </footer>
        </div>
    </article>
</template>