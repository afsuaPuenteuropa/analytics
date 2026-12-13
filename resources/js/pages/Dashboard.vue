<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import {
    ArrowRight,
    BarChart3,
    Euro,
    Package,
    ShoppingCart,
    Sparkles,
} from '@lucide/vue';
import { computed } from 'vue';
import OrderStatusBadge from '@/components/OrderStatusBadge.vue';
import { formatDay, formatPrice } from '@/lib/format';
import type { Order } from '@/types';

const props = defineProps<{
    stats: {
        orders: number;
        spent: number;
        cartItems: number;
    };
    recentOrders: Order[];
}>();

const page = usePage();
const user = computed(() => page.props.auth?.user);

const cards = computed(() => [
    {
        label: 'Pedidos realizados',
        value: props.stats.orders,
        icon: Package,
        href: '/orders',
    },
    {
        label: 'Total acumulado',
        value: formatPrice(props.stats.spent),
        icon: Euro,
        href: '/orders',
    },
    {
        label: 'Discos en la cesta',
        value: props.stats.cartItems,
        icon: ShoppingCart,
        href: '/cart',
    },
]);
</script>

<template>
    <Head title="Mi cuenta" />

    <div class="mx-auto w-full max-w-6xl px-4 py-10">
        <div
            class="relative mb-8 overflow-hidden rounded-3xl border border-border/70 bg-gradient-to-br from-indigo-500/10 via-card to-fuchsia-500/10 p-8"
        >
            <div
                class="pointer-events-none absolute -top-20 -right-16 size-64 rounded-full bg-indigo-500/20 blur-3xl"
            />
            <div class="relative">
                <p
                    class="text-xs font-semibold tracking-wider text-indigo-500 uppercase"
                >
                    Resumen de cuenta
                </p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight">
                    Hola, {{ user?.name?.split(' ')[0] ?? 'coleccionista' }} 👋
                </h1>
                <p class="mt-2 max-w-xl text-sm text-muted-foreground">
                    Consulta el estado de tus envíos, gestiona tu cesta y
                    actualiza tus datos o seguridad desde aquí.
                </p>
                <div class="mt-5 flex flex-wrap gap-2">
                    <Link
                        href="/products"
                        class="inline-flex items-center gap-2 rounded-xl bg-foreground px-5 py-2.5 text-sm font-semibold text-background"
                    >
                        <Sparkles class="size-4" />
                        Seguir comprando
                    </Link>
                    <Link
                        href="/settings/profile"
                        class="inline-flex items-center gap-2 rounded-xl border border-border px-5 py-2.5 text-sm font-semibold hover:bg-muted"
                    >
                        Editar perfil o eliminar cuenta
                    </Link>
                </div>
            </div>
        </div>

        <div class="mb-8 grid gap-4 sm:grid-cols-3">
            <Link
                v-for="card in cards"
                :key="card.label"
                :href="card.href"
                class="group rounded-2xl border border-border/70 bg-card p-5 transition-all hover:-translate-y-0.5 hover:border-indigo-400/40 hover:shadow-lg"
            >
                <div class="mb-3 flex items-center justify-between">
                    <span
                        class="grid size-10 place-items-center rounded-xl bg-indigo-500/10 text-indigo-500"
                    >
                        <component :is="card.icon" class="size-5" />
                    </span>
                    <ArrowRight
                        class="size-4 text-muted-foreground transition-transform group-hover:translate-x-1"
                    />
                </div>
                <p class="text-2xl font-bold">{{ card.value }}</p>
                <p class="text-xs text-muted-foreground">{{ card.label }}</p>
            </Link>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr_320px]">
            <div class="rounded-2xl border border-border/70 bg-card p-6">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="text-lg font-semibold">Pedidos recientes</h2>
                    <Link
                        href="/orders"
                        class="text-sm font-medium text-indigo-500 hover:text-indigo-400"
                        >Ver todos</Link
                    >
                </div>

                <div
                    v-if="recentOrders.length === 0"
                    class="rounded-xl border border-dashed border-border py-12 text-center"
                >
                    <Package
                        class="mx-auto mb-2 size-8 text-muted-foreground"
                    />
                    <p class="text-sm font-medium">Aún no tienes pedidos</p>
                    <p class="text-xs text-muted-foreground">
                        Tus compras aparecerán aquí en cuanto confirmes una.
                    </p>
                </div>

                <div v-else class="divide-y divide-border/60">
                    <Link
                        v-for="order in recentOrders"
                        :key="order.id"
                        :href="`/orders/${order.number}`"
                        class="flex items-center gap-3 py-3 first:pt-0 last:pb-0"
                    >
                        <span
                            class="grid size-10 place-items-center rounded-xl bg-muted text-muted-foreground"
                        >
                            <Package class="size-5" />
                        </span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-sm font-semibold">{{
                                    order.number
                                }}</span>
                                <OrderStatusBadge :status="order.status" />
                            </div>
                            <p class="text-xs text-muted-foreground">
                                {{
                                    formatDay(
                                        order.placed_at ?? order.created_at,
                                    )
                                }}
                                · {{ order.items_count ?? 0 }}
                                {{
                                    order.items_count === 1 ? 'disco' : 'discos'
                                }}
                            </p>
                        </div>
                        <span class="text-sm font-semibold">{{
                            formatPrice(order.total)
                        }}</span>
                    </Link>
                </div>
            </div>

            <div
                class="rounded-2xl border border-indigo-500/20 bg-gradient-to-br from-indigo-500/10 to-fuchsia-500/10 p-6"
            >
                <span
                    class="mb-4 grid size-11 place-items-center rounded-xl bg-indigo-500 text-white"
                >
                    <BarChart3 class="size-5" />
                </span>
                <h2 class="text-lg font-semibold">Analíticas en directo</h2>
                <p class="mt-2 text-sm text-muted-foreground">
                    Cada visita, búsqueda, cambio en la cesta, checkout y compra
                    queda registrada. Abre el panel Filament para ver el embudo
                    y los errores.
                </p>
                <a
                    href="/admin"
                    class="mt-4 inline-flex items-center gap-2 rounded-xl bg-foreground px-4 py-2.5 text-sm font-semibold text-background"
                >
                    Abrir panel de administración
                    <ArrowRight class="size-4" />
                </a>
                <p class="mt-3 text-xs text-muted-foreground">
                    Entorno local: accesible con cuentas de administrador o en
                    entorno local.
                </p>
            </div>
        </div>
    </div>
</template>
