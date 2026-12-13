<script setup lang="ts">
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import {
    ArrowLeft,
    Check,
    Minus,
    Package,
    Plus,
    RotateCcw,
    ShieldCheck,
    ShoppingCart,
    Truck,
} from '@lucide/vue';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import ProductCard from '@/components/ProductCard.vue';
import type { Product } from '@/types';
import { formatPrice } from '@/lib/format';

const props = defineProps<{
    product: Product;
    related: Product[];
    cartQuantity: number;
}>();

const page = usePage();
const user = computed(() => page.props.auth?.user ?? null);

const form = useForm<{ quantity: number; cart?: string }>({
    quantity: 1,
});

const inStock = computed(() => props.product.stock > 0);

const discount = computed(() => {
    if (!props.product.compare_price) {
        return null;
    }

    const current = Number(props.product.price);
    const compare = Number(props.product.compare_price);

    return compare > current ? Math.round((1 - current / compare) * 100) : null;
});

const increase = (): void => {
    if (form.quantity < props.product.stock) {
        form.quantity++;
    }
};

const decrease = (): void => {
    if (form.quantity > 1) {
        form.quantity--;
    }
};

const addToCart = (): void => {
    form.post(`/cart/${props.product.slug}`, {
        preserveScroll: true,
    });
};
</script>

<template>
    <Head :title="product.name" />

    <div class="mx-auto w-full max-w-7xl px-4 py-8">
        <Link
            href="/products"
            class="mb-6 inline-flex items-center gap-1.5 text-sm text-muted-foreground transition-colors hover:text-foreground"
        >
            <ArrowLeft class="size-4" />
            Volver al catálogo
        </Link>

        <div class="grid gap-10 lg:grid-cols-2">
            <div class="space-y-4">
                <div
                    class="relative aspect-square overflow-hidden rounded-lg border border-border bg-muted p-5"
                    :style="{
                        background: `linear-gradient(135deg, ${product.accent_color}24, ${product.accent_color}66)`,
                    }"
                >
                    <img
                        v-if="product.cover_image_url"
                        :src="product.cover_image_url"
                        :alt="`Portada de ${product.name} de ${product.artist}`"
                        class="absolute inset-0 h-full w-full object-contain"
                        referrerpolicy="no-referrer"
                    />
                    <template v-else>
                        <div
                            class="relative h-full overflow-hidden rounded-sm shadow-xl"
                            :style="{
                                background: `linear-gradient(145deg, ${product.accent_color}, #191916)`,
                            }"
                        />
                        <div
                            class="absolute top-1/2 right-[-8%] aspect-square w-[76%] -translate-y-1/2 rounded-full border-[18px] border-[#171715] bg-[repeating-radial-gradient(circle,#242422_0_2px,#111_3px_4px)] shadow-2xl"
                        >
                            <div
                                class="absolute inset-[42%] rounded-full bg-[#dba64c]"
                            />
                        </div>
                        <div
                            class="absolute inset-5 z-10 flex max-w-[72%] flex-col justify-between p-5 text-white"
                        >
                            <span
                                class="w-fit rounded bg-black/25 px-2 py-1 text-[10px] font-bold tracking-[0.16em] uppercase backdrop-blur"
                            >
                                {{ product.format }} ·
                                {{ product.release_year }}
                            </span>
                            <div class="drop-shadow-lg">
                                <p
                                    class="text-sm font-bold tracking-[0.15em] uppercase"
                                >
                                    {{ product.artist }}
                                </p>
                                <p
                                    class="mt-2 text-3xl leading-tight font-black sm:text-4xl"
                                >
                                    {{ product.name }}
                                </p>
                            </div>
                        </div>
                    </template>

                    <span
                        v-if="discount"
                        class="absolute top-8 left-8 z-20 rounded bg-white px-3 py-1 text-xs font-bold text-[#9a372d]"
                    >
                        -{{ discount }}%
                    </span>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div
                        class="rounded-xl border border-border/70 bg-card p-3 text-center"
                    >
                        <Truck class="mx-auto mb-1 size-4 text-indigo-500" />
                        <p class="text-[11px] text-muted-foreground">
                            Envío gratis desde 50 €
                        </p>
                    </div>
                    <div
                        class="rounded-xl border border-border/70 bg-card p-3 text-center"
                    >
                        <RotateCcw
                            class="mx-auto mb-1 size-4 text-indigo-500"
                        />
                        <p class="text-[11px] text-muted-foreground">
                            Consulta las condiciones de devolución
                        </p>
                    </div>
                    <div
                        class="rounded-xl border border-border/70 bg-card p-3 text-center"
                    >
                        <ShieldCheck
                            class="mx-auto mb-1 size-4 text-indigo-500"
                        />
                        <p class="text-[11px] text-muted-foreground">
                            Vinilo seleccionado
                        </p>
                    </div>
                </div>
            </div>

            <div class="flex flex-col">
                <div class="mb-2 flex flex-wrap items-center gap-2">
                    <Link
                        v-if="product.category"
                        :href="`/products?category=${product.category.slug}`"
                        class="rounded-full bg-indigo-500/10 px-2.5 py-0.5 text-xs font-semibold text-indigo-600 dark:text-indigo-300"
                    >
                        {{ product.category.icon }} {{ product.category.name }}
                    </Link>
                    <span class="text-xs text-muted-foreground"
                        >Ref. {{ product.sku }}</span
                    >
                </div>

                <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
                    {{ product.name }}
                </h1>
                <p class="mt-1 text-lg font-medium text-muted-foreground">
                    {{ product.artist }}
                </p>

                <div
                    class="mt-4 grid grid-cols-2 gap-3 rounded-xl border border-border/70 bg-card p-4 text-sm sm:grid-cols-4"
                >
                    <div>
                        <p class="text-xs text-muted-foreground">Formato</p>
                        <p class="font-semibold">{{ product.format }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-muted-foreground">Año</p>
                        <p class="font-semibold">
                            {{ product.release_year ?? '—' }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-muted-foreground">Estado</p>
                        <p class="font-semibold">{{ product.condition }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-muted-foreground">Sello</p>
                        <p class="font-semibold">
                            {{ product.record_label ?? '—' }}
                        </p>
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap items-baseline gap-3">
                    <span class="text-3xl font-bold">
                        {{ formatPrice(product.price) }}
                    </span>
                    <span
                        v-if="product.compare_price"
                        class="text-lg text-muted-foreground line-through"
                    >
                        {{ formatPrice(product.compare_price) }}
                    </span>
                    <span
                        v-if="discount"
                        class="rounded-full bg-emerald-500/10 px-2 py-0.5 text-xs font-semibold text-emerald-600 dark:text-emerald-400"
                    >
                        Ahorras
                        {{
                            formatPrice(
                                Number(product.compare_price) -
                                    Number(product.price),
                            )
                        }}
                    </span>
                </div>

                <p
                    class="mt-5 text-[15px] leading-relaxed text-muted-foreground"
                >
                    {{ product.description }}
                </p>

                <div
                    class="mt-6 flex items-center gap-2 text-sm font-medium"
                    :class="
                        inStock
                            ? 'text-emerald-600 dark:text-emerald-400'
                            : 'text-rose-500'
                    "
                >
                    <Package class="size-4" />
                    <span v-if="inStock">
                        Disponible — {{ product.stock }} unidades
                    </span>
                    <span v-else>Agotado</span>
                </div>

                <div
                    v-if="cartQuantity > 0"
                    class="mt-3 rounded-lg border border-emerald-500/20 bg-emerald-500/5 px-3 py-2 text-sm text-emerald-700 dark:text-emerald-300"
                >
                    <Check class="mr-1 inline size-4" />
                    Ya tienes {{ cartQuantity }} unidad(es) en tu cesta.
                    <Link
                        href="/cart"
                        class="ml-1 underline underline-offset-2"
                    >
                        Ver cesta
                    </Link>
                </div>

                <div
                    class="mt-7 rounded-2xl border border-border/70 bg-card p-5"
                >
                    <div class="flex flex-wrap items-center gap-3">
                        <div
                            class="flex items-center rounded-lg border border-border"
                        >
                            <button
                                type="button"
                                class="grid size-10 place-items-center text-muted-foreground transition-colors hover:text-foreground disabled:opacity-40"
                                :disabled="form.quantity <= 1"
                                @click="decrease"
                            >
                                <Minus class="size-4" />
                            </button>
                            <input
                                v-model.number="form.quantity"
                                type="number"
                                min="1"
                                :max="product.stock"
                                class="h-10 w-14 border-x border-border bg-transparent text-center text-sm font-semibold outline-none"
                            />
                            <button
                                type="button"
                                class="grid size-10 place-items-center text-muted-foreground transition-colors hover:text-foreground disabled:opacity-40"
                                :disabled="form.quantity >= product.stock"
                                @click="increase"
                            >
                                <Plus class="size-4" />
                            </button>
                        </div>

                        <template v-if="user">
                            <button
                                type="button"
                                :disabled="!inStock || form.processing"
                                class="inline-flex h-11 flex-1 items-center justify-center gap-2 rounded-lg bg-foreground px-6 text-sm font-semibold text-background transition-opacity hover:opacity-90 disabled:opacity-40"
                                @click="addToCart"
                            >
                                <ShoppingCart class="size-4" />
                                {{
                                    form.processing
                                        ? 'Añadiendo…'
                                        : 'Añadir a la cesta'
                                }}
                            </button>
                        </template>
                        <template v-else>
                            <Link
                                :href="`/login?redirect=/products/${product.slug}`"
                                class="inline-flex h-11 flex-1 items-center justify-center gap-2 rounded-lg bg-foreground px-6 text-sm font-semibold text-background transition-opacity hover:opacity-90"
                            >
                                <ShoppingCart class="size-4" />
                                Inicia sesión para comprar
                            </Link>
                        </template>
                    </div>

                    <InputError :message="form.errors.quantity" class="mt-2" />
                    <InputError :message="form.errors.cart" class="mt-2" />

                    <p class="mt-3 text-xs text-muted-foreground">
                        Envío gratuito en pedidos superiores a 50 €.
                    </p>
                </div>
            </div>
        </div>

        <section v-if="related.length" class="mt-16">
            <div class="mb-6 flex items-end justify-between">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight">
                        También te puede interesar
                    </h2>
                    <p class="text-sm text-muted-foreground">
                        Más discos de
                        {{ product.category?.name ?? 'la tienda' }}.
                    </p>
                </div>
                <Link
                    href="/products"
                    class="text-sm font-medium text-indigo-500 hover:text-indigo-400"
                >
                    Ver catálogo
                </Link>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <ProductCard
                    v-for="item in related"
                    :key="item.id"
                    :product="item"
                />
            </div>
        </section>
    </div>
</template>
