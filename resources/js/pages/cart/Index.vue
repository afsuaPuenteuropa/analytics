<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowRight,
    Minus,
    Plus,
    ShoppingBag,
    Trash2,
    Truck,
} from '@lucide/vue';
import { computed } from 'vue';
import ProductCard from '@/components/ProductCard.vue';
import type { CartItem, Product } from '@/types';
import { formatPrice } from '@/lib/format';

const props = defineProps<{
    items: CartItem[];
    subtotal: number;
    count: number;
    suggestions: Product[];
}>();

const shipping = computed(() => (props.subtotal >= 50 ? 0 : 4.99));
const total = computed(() => props.subtotal + shipping.value);
const remainingForFreeShipping = computed(() =>
    Math.max(0, 50 - props.subtotal),
);

const updateQuantity = (item: CartItem, quantity: number): void => {
    if (quantity < 1 || quantity > item.product.stock) {
        return;
    }

    router.patch(
        `/cart/items/${item.id}`,
        { quantity },
        { preserveScroll: true },
    );
};

const remove = (item: CartItem): void => {
    router.delete(`/cart/items/${item.id}`, { preserveScroll: true });
};
</script>

<template>
    <Head title="Tu cesta" />

    <div class="mx-auto w-full max-w-7xl px-4 py-10">
        <div class="mb-8">
            <p
                class="text-xs font-semibold tracking-wider text-indigo-500 uppercase"
            >
                Cesta
            </p>
            <h1 class="text-3xl font-bold tracking-tight">
                Tu cesta
                <span class="text-base font-normal text-muted-foreground">
                    ({{ count }} {{ count === 1 ? 'disco' : 'discos' }})
                </span>
            </h1>
        </div>

        <div
            v-if="items.length === 0"
            class="flex flex-col items-center gap-4 rounded-3xl border border-dashed border-border py-24 text-center"
        >
            <ShoppingBag class="size-12 text-muted-foreground" />
            <div>
                <p class="text-lg font-semibold">Tu cesta está vacía</p>
                <p class="text-sm text-muted-foreground">
                    Encuentra tu próximo disco favorito en el catálogo.
                </p>
            </div>
            <Link
                href="/products"
                class="inline-flex items-center gap-2 rounded-xl bg-foreground px-5 py-2.5 text-sm font-semibold text-background"
            >
                Explorar discos <ArrowRight class="size-4" />
            </Link>
        </div>

        <div v-else class="grid gap-8 lg:grid-cols-[1fr_360px]">
            <div class="space-y-3">
                <div
                    v-if="remainingForFreeShipping > 0"
                    class="flex items-center gap-2 rounded-xl border border-amber-500/20 bg-amber-500/5 px-4 py-3 text-sm text-amber-700 dark:text-amber-300"
                >
                    <Truck class="size-4 shrink-0" />
                    Añade {{ formatPrice(remainingForFreeShipping) }} para
                    conseguir el envío gratuito.
                </div>

                <div
                    v-for="item in items"
                    :key="item.id"
                    class="flex flex-col gap-4 rounded-2xl border border-border/70 bg-card p-4 sm:flex-row sm:items-center"
                >
                    <Link
                        :href="`/products/${item.product.slug}`"
                        class="relative grid size-20 shrink-0 place-items-center overflow-hidden rounded-xl text-3xl"
                        :style="{
                            background: `linear-gradient(135deg, ${item.product.accent_color}1f, ${item.product.accent_color}59)`,
                        }"
                    >
                        <img
                            v-if="item.product.cover_image_url"
                            :src="item.product.cover_image_url"
                            :alt="item.product.name"
                            class="h-full w-full object-cover"
                            referrerpolicy="no-referrer"
                        />
                        <span v-else>{{ item.product.icon }}</span>
                    </Link>

                    <div class="min-w-0 flex-1">
                        <Link
                            :href="`/products/${item.product.slug}`"
                            class="font-semibold hover:text-indigo-500"
                        >
                            {{ item.product.name }}
                        </Link>
                        <p class="text-xs text-muted-foreground">
                            {{ item.product.artist }} ·
                            {{ item.product.format }}
                        </p>
                        <p class="mt-1 text-sm font-medium">
                            {{ formatPrice(item.unit_price) }}
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <div
                            class="flex items-center rounded-lg border border-border"
                        >
                            <button
                                type="button"
                                class="grid size-8 place-items-center text-muted-foreground hover:text-foreground disabled:opacity-40"
                                :disabled="item.quantity <= 1"
                                @click="updateQuantity(item, item.quantity - 1)"
                            >
                                <Minus class="size-3.5" />
                            </button>
                            <span class="w-8 text-center text-sm font-semibold">
                                {{ item.quantity }}
                            </span>
                            <button
                                type="button"
                                class="grid size-8 place-items-center text-muted-foreground hover:text-foreground disabled:opacity-40"
                                :disabled="item.quantity >= item.product.stock"
                                @click="updateQuantity(item, item.quantity + 1)"
                            >
                                <Plus class="size-3.5" />
                            </button>
                        </div>

                        <p class="w-24 text-right font-semibold">
                            {{
                                formatPrice(
                                    Number(item.unit_price) * item.quantity,
                                )
                            }}
                        </p>

                        <button
                            type="button"
                            class="grid size-8 place-items-center rounded-lg text-muted-foreground transition-colors hover:bg-rose-500/10 hover:text-rose-500"
                            aria-label="Eliminar disco"
                            @click="remove(item)"
                        >
                            <Trash2 class="size-4" />
                        </button>
                    </div>
                </div>
            </div>

            <aside
                class="h-fit rounded-2xl border border-border/70 bg-card p-6 lg:sticky lg:top-24"
            >
                <h2 class="mb-4 text-lg font-semibold">Resumen del pedido</h2>

                <dl class="space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-muted-foreground">Subtotal</dt>
                        <dd class="font-medium">{{ formatPrice(subtotal) }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-muted-foreground">Envío</dt>
                        <dd class="font-medium">
                            {{
                                shipping === 0
                                    ? 'Gratis'
                                    : formatPrice(shipping)
                            }}
                        </dd>
                    </div>
                    <div
                        class="flex items-center justify-between border-t border-border/60 pt-3 text-base"
                    >
                        <dt class="font-semibold">Total</dt>
                        <dd class="text-xl font-bold">
                            {{ formatPrice(total) }}
                        </dd>
                    </div>
                </dl>

                <Link
                    href="/checkout"
                    class="mt-6 flex w-full items-center justify-center gap-2 rounded-xl bg-foreground px-5 py-3 text-sm font-semibold text-background transition-opacity hover:opacity-90"
                >
                    Continuar al pago
                    <ArrowRight class="size-4" />
                </Link>

                <Link
                    href="/products"
                    class="mt-3 block text-center text-sm text-muted-foreground hover:text-foreground"
                >
                    Seguir comprando
                </Link>

                <p class="mt-5 text-center text-xs text-muted-foreground">
                    El pedido quedará pendiente hasta confirmar su preparación.
                </p>
            </aside>
        </div>

        <section v-if="suggestions.length" class="mt-16">
            <div class="mb-6">
                <h2 class="text-2xl font-bold tracking-tight">
                    Completa tu colección
                </h2>
                <p class="text-sm text-muted-foreground">
                    Discos populares para añadir a tu pedido.
                </p>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <ProductCard
                    v-for="product in suggestions"
                    :key="product.id"
                    :product="product"
                />
            </div>
        </section>
    </div>
</template>
