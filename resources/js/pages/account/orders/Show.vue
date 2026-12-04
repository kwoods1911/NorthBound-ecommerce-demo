<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import OrderDetail from '@/components/orders/OrderDetail.vue';

defineOptions({ layout: AppLayout });

defineProps({
    order: { type: Object, required: true },
});
</script>

<template>
    <Head :title="`Order ${order.orderNumber}`" />

    <div class="mx-auto max-w-2xl px-4 py-12 sm:px-6">
        <Link href="/account/orders" class="text-xs text-ink/50 hover:text-ink">&larr; Order history</Link>

        <p class="mt-4 text-sm font-medium uppercase tracking-widest text-ink/50">
            Order {{ order.orderNumber }}
        </p>
        <h1 class="mt-2 font-serif text-2xl font-semibold tracking-tight">
            {{ order.statusLabel }} &middot; placed {{ order.placedAt }}
        </h1>

        <OrderDetail :order="order" />
    </div>
</template>
