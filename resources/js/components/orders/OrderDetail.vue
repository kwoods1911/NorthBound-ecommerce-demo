<script setup>
import OrderSummary from '@/components/cart/OrderSummary.vue';

defineProps({
    order: { type: Object, required: true },
});
</script>

<template>
    <div class="mt-10 divide-y divide-stone border-y border-stone">
        <div v-for="item in order.items" :key="item.name" class="flex justify-between py-4 text-sm">
            <span>
                {{ item.name }}
                <span v-if="item.variantLabel" class="text-ink/50">— {{ item.variantLabel }}</span>
                <span class="text-ink/50"> &times; {{ item.quantity }}</span>
            </span>
            <span>{{ item.lineTotal.formatted }}</span>
        </div>
    </div>

    <div class="mt-6">
        <OrderSummary
            :subtotal="order.totals.subtotal"
            :shipping="order.totals.shipping"
            :tax="order.totals.tax"
            :total="order.totals.total"
        />
    </div>

    <div class="mt-10 text-sm text-ink/70">
        <p class="font-medium text-ink">Shipping to</p>
        <p class="mt-1">{{ order.shipping.name }}</p>
        <p>{{ order.shipping.line1 }}<span v-if="order.shipping.line2">, {{ order.shipping.line2 }}</span></p>
        <p>{{ order.shipping.city }}<span v-if="order.shipping.state">, {{ order.shipping.state }}</span> {{ order.shipping.postalCode }}</p>
        <p>{{ order.shipping.country }}</p>
    </div>
</template>
