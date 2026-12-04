<script setup>
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import Pagination from '@/components/Pagination.vue';

defineOptions({ layout: AppLayout });

defineProps({
    orders: { type: Object, required: true },
});

function goToPage(page) {
    router.get('/account/orders', { page }, {
        preserveState: true,
        preserveScroll: true,
        only: ['orders'],
    });
}
</script>

<template>
    <Head title="Order history" />

    <div class="mx-auto max-w-4xl px-4 py-12 sm:px-6 lg:px-8">
        <Link href="/account" class="text-xs text-ink/50 hover:text-ink">&larr; My account</Link>

        <h1 class="mt-4 font-serif text-2xl font-semibold tracking-tight">Order history</h1>

        <p v-if="orders.data.length === 0" class="mt-6 text-sm text-ink/50">
            No orders yet.
            <Link href="/new-arrivals" class="text-ink underline">Start shopping</Link>
        </p>

        <ul v-else class="mt-8 divide-y divide-stone border-y border-stone">
            <li v-for="order in orders.data" :key="order.orderNumber">
                <Link
                    :href="`/account/orders/${order.orderNumber}`"
                    class="flex items-center justify-between py-4 hover:text-ink"
                >
                    <div>
                        <p class="text-sm font-medium text-ink">{{ order.orderNumber }}</p>
                        <p class="text-xs text-ink/50">{{ order.placedAt }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-ink">{{ order.totals.total.formatted }}</p>
                        <p class="text-xs text-ink/50">{{ order.statusLabel }}</p>
                    </div>
                </Link>
            </li>
        </ul>

        <Pagination :meta="orders.meta" @navigate="goToPage" />
    </div>
</template>
