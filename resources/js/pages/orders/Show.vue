<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Check,
    CircleSlash,
    MapPin,
    Package,
    Truck,
} from '@lucide/vue';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import OrderStatusBadge from '@/components/OrderStatusBadge.vue';
import { Button } from '@/components/ui/button';
import { formatDate, formatPrice } from '@/lib/format';
import type { Order } from '@/types';

const props = defineProps<{
    order: Order;
    errors?: Record<string, string>;
}>();

const steps = [
    {
        key: 'pending',
        title: 'Recibido',
        detail: 'Pedido registrado en tienda',
    },
    { key: 'paid', title: 'Confirmado', detail: 'Pago confirmado' },
    { key: 'shipped', title: 'Enviado', detail: 'En camino' },
    { key: 'delivered', title: 'Entregado', detail: 'Entregado en destino' },
] as const;

const currentStep = computed(() =>
    steps.findIndex((s) => s.key === props.order.status),
);

const isCancelled = computed(() => props.order.status === 'cancelled');

const canCancel = computed(() =>
    ['pending', 'paid'].includes(props.order.status),
);

const cancel = (): void => {
    if (
        !window.confirm(
            '¿Cancelar este pedido? Las unidades volverán al inventario.',
        )
    ) {
        return;
    }

    router.post(`/orders/${props.order.number}/cancel`);
};
</script>

<template>
    <Head :title="`Pedido ${order.number}`" />

    <div class="mx-auto w-full max-w-5xl px-4 py-10">
        <Link
            href="/orders"
            class="mb-6 inline-flex items-center gap-1.5 text-sm text-muted-foreground transition-colors hover:text-foreground"
        >
            <ArrowLeft class="size-4" />
            Todos los pedidos
        </Link>

        <div
            class="mb-6 flex flex-wrap items-start justify-between gap-4 rounded-2xl border border-border/70 bg-card p-6"
        >
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-2xl font-bold tracking-tight">
                        {{ order.number }}
                    </h1>
                    <OrderStatusBadge :status="order.status" />
                </div>
                <p class="mt-1 text-sm text-muted-foreground">
                    Realizado el
                    {{ formatDate(order.placed_at ?? order.created_at) }}
                </p>
            </div>
            <div class="text-right">
                <p class="text-xs text-muted-foreground">Total del pedido</p>
                <p class="text-2xl font-bold">{{ formatPrice(order.total) }}</p>
            </div>
        </div>

        <div
            v-if="isCancelled"
            class="mb-6 flex items-center gap-2 rounded-xl border border-rose-500/20 bg-rose-500/5 px-4 py-3 text-sm text-rose-600 dark:text-rose-400"
        >
            <CircleSlash class="size-4" />
            Este pedido fue cancelado y los discos se devolvieron al stock.
        </div>

        <div
            v-else
            class="mb-6 rounded-2xl border border-border/70 bg-card p-6"
        >
            <h2
                class="mb-5 text-sm font-semibold tracking-wide text-muted-foreground uppercase"
            >
                Seguimiento del envío
            </h2>
            <ol class="grid gap-4 sm:grid-cols-4">
                <li
                    v-for="(step, index) in steps"
                    :key="step.key"
                    class="relative flex items-start gap-3"
                >
                    <span
                        class="grid size-8 shrink-0 place-items-center rounded-full text-xs font-bold"
                        :class="
                            index <= currentStep
                                ? 'bg-emerald-500 text-white'
                                : 'bg-muted text-muted-foreground'
                        "
                    >
                        <Check v-if="index <= currentStep" class="size-4" />
                        <template v-else>{{ index + 1 }}</template>
                    </span>
                    <div>
                        <p class="text-sm font-semibold">
                            {{ step.title }}
                        </p>
                        <p class="text-xs text-muted-foreground">
                            {{
                                step.key === 'shipped' && order.carrier
                                    ? `Enviado con ${order.carrier}`
                                    : step.detail
                            }}
                        </p>
                    </div>
                </li>
            </ol>

            <div
                v-if="order.tracking_number"
                class="mt-5 flex flex-wrap items-center gap-2 rounded-xl bg-muted/60 px-4 py-3 text-sm"
            >
                <Truck class="size-4 text-indigo-500" />
                <span class="text-muted-foreground">Seguimiento:</span>
                <span class="font-mono font-semibold">{{
                    order.tracking_number
                }}</span>
                <span v-if="order.carrier" class="text-muted-foreground"
                    >con {{ order.carrier }}</span
                >
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1fr_340px]">
            <div class="rounded-2xl border border-border/70 bg-card p-6">
                <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold">
                    <Package class="size-5 text-indigo-500" />
                    Discos incluidos
                </h2>

                <div class="divide-y divide-border/60">
                    <div
                        v-for="item in order.items"
                        :key="item.id"
                        class="flex items-center gap-4 py-3 first:pt-0 last:pb-0"
                    >
                        <div
                            class="relative grid size-12 shrink-0 place-items-center overflow-hidden rounded-xl text-2xl"
                            :style="{
                                background: item.product
                                    ? `linear-gradient(135deg, ${item.product.accent_color}1f, ${item.product.accent_color}59)`
                                    : 'var(--muted)',
                            }"
                        >
                            <img
                                v-if="item.product?.cover_image_url"
                                :src="item.product.cover_image_url"
                                :alt="item.product_name"
                                class="h-full w-full object-cover"
                                referrerpolicy="no-referrer"
                            />
                            <span v-else>{{ item.product?.icon ?? '💿' }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">
                                {{ item.product_name }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                {{ item.product_sku }} · Cant.
                                {{ item.quantity }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold">
                                {{ formatPrice(item.subtotal) }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                {{ formatPrice(item.unit_price) }} / ud.
                            </p>
                        </div>
                    </div>
                </div>

                <dl
                    class="mt-5 space-y-2 border-t border-border/60 pt-4 text-sm"
                >
                    <div class="flex justify-between">
                        <dt class="text-muted-foreground">Subtotal</dt>
                        <dd>{{ formatPrice(order.subtotal) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-muted-foreground">Envío</dt>
                        <dd>
                            {{
                                Number(order.shipping_cost) === 0
                                    ? 'Gratis'
                                    : formatPrice(order.shipping_cost)
                            }}
                        </dd>
                    </div>
                    <div
                        class="flex justify-between border-t border-border/60 pt-2 text-base font-semibold"
                    >
                        <dt>Total</dt>
                        <dd>{{ formatPrice(order.total) }}</dd>
                    </div>
                </dl>
            </div>

            <div class="space-y-4">
                <div class="rounded-2xl border border-border/70 bg-card p-6">
                    <h2
                        class="mb-3 flex items-center gap-2 text-sm font-semibold"
                    >
                        <MapPin class="size-4 text-indigo-500" />
                        Dirección de envío
                    </h2>
                    <address
                        class="text-sm leading-relaxed text-muted-foreground not-italic"
                    >
                        <span class="font-medium text-foreground">{{
                            order.shipping_name
                        }}</span
                        ><br />
                        {{ order.shipping_address }}<br />
                        {{ order.shipping_city }},
                        {{ order.shipping_postal_code }}<br />
                        {{ order.shipping_country }}<br />
                        {{ order.shipping_email }}
                    </address>
                </div>

                <div
                    v-if="canCancel"
                    class="rounded-2xl border border-border/70 bg-card p-6"
                >
                    <h2 class="mb-2 text-sm font-semibold">
                        ¿Necesitas cancelar?
                    </h2>
                    <p class="mb-3 text-xs text-muted-foreground">
                        Puedes cancelar pedidos antes de su envío. El inventario
                        se restaurará automáticamente.
                    </p>
                    <Button
                        variant="outline"
                        class="w-full text-rose-500 hover:text-rose-600"
                        @click="cancel"
                    >
                        Cancelar pedido
                    </Button>
                    <InputError :message="errors?.order" class="mt-2" />
                </div>
            </div>
        </div>
    </div>
</template>
