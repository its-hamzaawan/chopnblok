<script setup>
import MenuItemCard from './MenuItemCard.vue';

defineOptions({
    name: 'MenuGroup',
});

defineProps({
    group: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <section class="menu-group">
        <header>
            <h2>{{ group.name }}</h2>

            <p v-if="group.description">
                {{ group.description }}
            </p>
        </header>

        <div
            v-if="group.items?.length"
            class="menu-items-grid"
        >
            <MenuItemCard
                v-for="item in group.items"
                :key="item.guid"
                :item="item"
            />
        </div>

        <div
            v-if="group.groups?.length"
            class="nested-groups"
        >
            <MenuGroup
                v-for="childGroup in group.groups"
                :key="childGroup.guid"
                :group="childGroup"
            />
        </div>
    </section>
</template>

<style scoped>
.menu-group {
    padding-block: 2.5rem;
}

.menu-group > header {
    margin-bottom: 1.5rem;
}

.menu-group > header h2 {
    font-size: clamp(2rem, 4vw, 3.5rem);
}

.menu-group > header p {
    max-width: 45rem;
    margin-top: 0.75rem;
    line-height: 1.6;
}

.menu-items-grid {
    display: grid;
    grid-template-columns:
        repeat(auto-fit, minmax(min(100%, 280px), 1fr));
    gap: 1rem 2rem;
}

.nested-groups {
    margin-top: 2rem;
}
</style>