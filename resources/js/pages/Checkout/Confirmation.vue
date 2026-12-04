<script setup>
import { onMounted, onUnmounted } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import OrderDetail from '@/components/orders/OrderDetail.vue';

defineOptions({ layout: AppLayout });

const props = defineProps({
    order: { type: Object, required: true },
});

let tries = 0;
let timer = null;

onMounted(() => {
    if (props.order.status === 'pending') {
        timer = setInterval(() => {
            if (tries++ >= 5 || props.order.status !== 'pending') {
                clearInterval(timer);
                return;
            }
            router.reload({ only: ['order'] });
        }, 2000);
    }
});

onUnmounted(() => timer && clearInterval(timer));
</script>

<template>
    <Head title="Order confirmed" />

    <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6">
        <p class="text-sm font-medium uppercase tracking-widest text-ink/50">
            Order {{ order.orderNumber }}
        </p>

        <h1 class="mt-2 font-serif text-3xl font-semibold tracking-tight">
            <template v-if="order.status === 'paid'">Thank you — your order is confirmed.</template>
            <template v-else-if="order.status === 'pending'">Confirming your payment…</template>
            <template v-else>Order {{ order.statusLabel.toLowerCase() }}</template>
        </h1>

        <p v-if="order.status === 'pending'" class="mt-3 text-sm text-ink/50">
            This usually takes a few seconds. This page will update automatically.
        </p>
        <p v-else class="mt-3 text-sm text-ink/70">
            A confirmation has been sent to {{ order.email }}.
        </p>

        <OrderDetail :order="order" />

        <Link href="/new-arrivals" class="mt-10 inline-block text-sm text-ink underline">
            Continue shopping
        </Link>
    </div>
</template>
