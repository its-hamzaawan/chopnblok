<script setup>
import {
    computed,
    nextTick,
    onBeforeUnmount,
    onMounted,
    ref,
} from 'vue';

import PressArticleCard from '@/Components/Press/PressArticleCard.vue';
import PressArticleDetail from '@/Components/Press/PressArticleDetail.vue';

const props = defineProps({
    articles: {
        type: Array,
        default: () => [],
    },
});

const selectedArticleSlug = ref(null);
const galleryScrollPosition = ref(0);

const selectedArticle = computed(() => {
    if (!selectedArticleSlug.value) {
        return null;
    }

    return (
        props.articles.find(
            (article) => article.slug === selectedArticleSlug.value,
        ) ?? null
    );
});

const readSlugFromUrl = () => {
    const params = new URLSearchParams(window.location.search);
    const slug = params.get('article');

    const articleExists = props.articles.some(
        (article) => article.slug === slug,
    );

    selectedArticleSlug.value = articleExists ? slug : null;
};

const updateBrowserUrl = (slug = null, replace = false) => {
    const url = new URL(window.location.href);

    if (slug) {
        url.searchParams.set('article', slug);
    } else {
        url.searchParams.delete('article');
    }

    const method = replace ? 'replaceState' : 'pushState';

    window.history[method](
        {
            article: slug,
        },
        '',
        `${url.pathname}${url.search}${url.hash}`,
    );
};

const openArticle = async (article) => {
    galleryScrollPosition.value = window.scrollY;
    selectedArticleSlug.value = article.slug;

    updateBrowserUrl(article.slug);

    await nextTick();

    document.querySelector('#press-articles')?.scrollIntoView({
        behavior: 'smooth',
        block: 'start',
    });
};

const closeArticle = async () => {
    selectedArticleSlug.value = null;
    updateBrowserUrl();

    await nextTick();

    window.scrollTo({
        top: galleryScrollPosition.value,
        behavior: 'smooth',
    });
};

const handlePopState = async () => {
    readSlugFromUrl();

    await nextTick();

    if (selectedArticle.value) {
        document.querySelector('#press-articles')?.scrollIntoView({
            behavior: 'smooth',
            block: 'start',
        });
    }
};

onMounted(() => {
    readSlugFromUrl();
    window.addEventListener('popstate', handlePopState);
});

onBeforeUnmount(() => {
    window.removeEventListener('popstate', handlePopState);
});
</script>

<template>
    <section
        id="press-articles"
        class="press-articles-section"
        aria-labelledby="press-articles-title"
    >
        <div class="press-articles-section__container">
            <Transition name="press-content" mode="out-in">
                <PressArticleDetail
                    v-if="selectedArticle"
                    :key="selectedArticle.slug"
                    :article="selectedArticle"
                    @back="closeArticle"
                />

                <div
                    v-else
                    key="press-gallery"
                    class="press-articles-gallery"
                >
                    <header class="press-articles-section__header">
                        <p class="press-articles-section__eyebrow">
                            In the Press
                        </p>

                        <h2
                            id="press-articles-title"
                            class="press-articles-section__title"
                        >
                            Latest Stories
                        </h2>
                    </header>

                    <div
                        v-if="articles.length"
                        class="press-articles-masonry"
                    >
                        <PressArticleCard
                            v-for="article in articles"
                            :key="article.id"
                            :article="article"
                            @open="openArticle"
                        />
                    </div>

                    <div
                        v-else
                        class="press-articles-empty"
                    >
                        <p>No press articles are available yet.</p>
                    </div>

                    <p
                        v-if="articles.length"
                        class="press-articles-section__older"
                    >
                        Older
                    </p>
                </div>
            </Transition>
        </div>
    </section>
</template>