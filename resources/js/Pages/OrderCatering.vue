<script setup>
import PublicLayout from '@/Layouts/PublicLayout.vue'
import OrderCateringIntro from '@/Components/OrderCatering/OrderCateringIntro.vue'
import PickupAndCatering from '@/Components/OrderCatering/PickupAndCatering.vue'
import OrderCateringRoots from '@/Components/OrderCatering/OrderCateringRoots.vue'

defineProps({
    orderDestinations: {
        type: Array,
        default: () => [],
    },
})
</script>

<template>
    <PublicLayout>
        <main>
            <OrderCateringIntro />

            <PickupAndCatering
                :destinations="orderDestinations"
            />

            <OrderCateringRoots />
        </main>
    </PublicLayout>
</template>