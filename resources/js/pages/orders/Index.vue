<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, Package, ShoppingBag } from '@lucide/vue';
import OrderStatusBadge from '@/components/OrderStatusBadge.vue';
import { formatDay, formatPrice } from '@/lib/format';
import type { Order, Paginated } from '@/types';

defineProps<{
    orders: Paginated<Order>;
}>();
</script>

<template>
    <Head title="Mis pedidos" />

    <div class="mx-auto w-full max-w-5xl px-4 py-10">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p
                    class="text-xs font-semibold tracking-wider text-indigo-500 uppercase"
                >
                    Cuenta
                </p>
                <h1 class="text-3xl font-bold tracking-tight">Mis pedidos</h1>
                <p class="text-sm text-muted-foreground">
                    Sigue el estado de envío de cada compra realizada.
                </p>
            </div>
            <Link
                href="/products"
                class="inline-flex items-center gap-2 rounded-xl border border-border px-4 py-2 text-sm font-medium hover:bg-muted"
            >
                <ShoppingBag class="size-4" />
                Explorar catálogo
            </Link>
        </div>

        <div
            v-if="orders.data.length === 0"
            class="flex flex-col items-center gap-4 rounded-3xl border border-dashed border-border py-24 text-center"
        >
            <Package class="size-12 text-muted-foreground" />
            <div>
                <p class="text-lg font-semibold">Todavía no hay pedidos</p>
                <p class="text-sm text-muted-foreground">
                    Tus compras confirmadas aparecerán en esta lista.
                </p>
            </div>
            <Link
                href="/products"
                class="inline-flex items-center gap-2 rounded-xl bg-foreground px-5 py-2.5 text-sm font-semibold text-background"
            >
                Ir a la tienda <ArrowRight class="size-4" />
            </Link>
        </div>

        <div v-else class="space-y-3">
            <Link
                v-for="order in orders.data"
                :key="order.id"
                :href="`/orders/${order.number}`"
                class="group flex flex-col gap-4 rounded-2xl border border-border/70 bg-card p-5 transition-all hover:border-indigo-400/40 hover:shadow-lg sm:flex-row sm:items-center"
            >
                <div
                    class="grid size-12 shrink-0 place-items-center rounded-xl bg-indigo-500/10 text-indigo-500"
                >
                    <Package class="size-6" />
                </div>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="font-semibold">{{ order.number }}</p>
                        <OrderStatusBadge :status="order.status" />
                    </div>
                    <p class="text-xs text-muted-foreground">
                        Realizado el
                        {{ formatDay(order.placed_at ?? order.created_at) }}
                        · {{ order.items_count }}
                        {{ order.items_count === 1 ? 'disco' : 'discos' }}
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    <p class="text-lg font-bold">
                        {{ formatPrice(order.total) }}
                    </p>
                    <ArrowRight
                        class="size-4 text-muted-foreground transition-transform group-hover:translate-x-1 group-hover:text-indigo-500"
                    />
                </div>
            </Link>
        </div>

        <div
            v-if="orders.last_page > 1"
            class="mt-8 flex flex-wrap items-center justify-center gap-1.5"
        >
            <template v-for="link in orders.links" :key="link.label">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    class="grid h-9 min-w-9 place-items-center rounded-lg border px-3 text-sm font-medium"
                    :class="
                        link.active
                            ? 'border-indigo-500 bg-indigo-500 text-white'
                            : 'border-border text-muted-foreground hover:text-foreground'
                    "
                    ><span v-html="link.label"></span
                ></Link>
                <span
                    v-else
                    class="grid h-9 min-w-9 place-items-center rounded-lg border border-border px-3 text-sm text-muted-foreground opacity-50"
                    ><span v-html="link.label"></span
                ></span>
            </template>
        </div>
    </div>
</template>
