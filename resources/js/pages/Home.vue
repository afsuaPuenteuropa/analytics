<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    ArrowRight,
    PackageCheck,
    Search,
    ShieldCheck,
    Truck,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import ProductCard from '@/components/ProductCard.vue';
import { formatPrice } from '@/lib/format';
import type { Category, Product } from '@/types';

const props = defineProps<{
    categories: Category[];
    featured: Product[];
    latest: Product[];
}>();

const searchTerm = ref('');
const heroProduct = computed(
    () => props.featured[0] ?? props.latest[0] ?? null,
);

const search = (): void => {
    const query = searchTerm.value.trim();
    router.get('/products', query ? { q: query } : {});
};
</script>

<template>
    <Head title="Encuentra tu próximo vinilo" />

    <section class="border-b border-border bg-[#ede8dc] dark:bg-[#282721]">
        <div
            class="mx-auto grid w-full max-w-7xl items-center gap-8 px-4 py-10 md:grid-cols-[1.1fr_0.9fr] md:py-14"
        >
            <div class="space-y-5">
                <p
                    class="text-xs font-bold tracking-[0.2em] text-[#92703b] uppercase dark:text-[#e3ba70]"
                >
                    Vinilos seleccionados · nuevos y de segunda mano
                </p>
                <h1
                    class="max-w-2xl text-4xl leading-tight font-bold tracking-tight sm:text-5xl"
                >
                    Encuentra ese disco que llevas tiempo buscando.
                </h1>
                <p
                    class="max-w-xl text-base leading-relaxed text-muted-foreground sm:text-lg"
                >
                    Explora clásicos, ediciones especiales y nuevos
                    descubrimientos. Busca por álbum, artista o sello y
                    encuentra tu próxima escucha.
                </p>

                <form
                    class="flex max-w-xl overflow-hidden rounded-md border border-border bg-card shadow-sm"
                    role="search"
                    @submit.prevent="search"
                >
                    <label class="sr-only" for="home-search">
                        Buscar en el catálogo
                    </label>
                    <input
                        id="home-search"
                        v-model="searchTerm"
                        type="search"
                        placeholder="Prueba «SFDK» o «Vivir Para Contarlo»"
                        class="min-w-0 flex-1 bg-transparent px-4 py-3 text-sm outline-none placeholder:text-muted-foreground"
                    />
                    <button
                        type="submit"
                        class="flex shrink-0 items-center gap-2 bg-[#dba64c] px-5 text-sm font-bold text-[#211d16] transition hover:bg-[#edbd68]"
                    >
                        <Search class="size-4" />
                        Buscar
                    </button>
                </form>

                <div class="flex flex-wrap gap-2 pt-1 text-xs">
                    <span class="py-1 font-semibold text-muted-foreground">
                        Géneros populares:
                    </span>
                    <Link
                        v-for="category in categories.slice(0, 4)"
                        :key="category.id"
                        :href="`/products?category=${category.slug}`"
                        class="rounded-full border border-border bg-card px-3 py-1 font-medium transition hover:border-[#c89a48] hover:text-[#98702e]"
                    >
                        {{ category.name }}
                    </Link>
                </div>
            </div>

            <Link
                v-if="heroProduct"
                :href="`/products/${heroProduct.slug}`"
                class="group relative mx-auto block w-full max-w-md overflow-hidden rounded-xl border border-black/10 bg-card p-4 shadow-xl transition hover:-translate-y-1"
            >
                <div
                    class="relative aspect-[1.15/1] overflow-hidden rounded-lg"
                    :style="{
                        background: `linear-gradient(145deg, ${heroProduct.accent_color}, #191916)`,
                    }"
                >
                    <img
                        v-if="heroProduct.cover_image_url"
                        :src="heroProduct.cover_image_url"
                        :alt="`Portada de ${heroProduct.name} de ${heroProduct.artist}`"
                        class="absolute inset-0 h-full w-full object-cover"
                        referrerpolicy="no-referrer"
                    />
                    <template v-else>
                        <div
                            class="absolute top-1/2 -right-7 aspect-square w-[68%] -translate-y-1/2 rounded-full border-[14px] border-[#171715] bg-[repeating-radial-gradient(circle,#242422_0_2px,#111_3px_4px)] shadow-2xl transition-transform duration-700 group-hover:translate-x-5"
                        />
                        <div
                            class="absolute inset-[42%] rounded-full bg-[#dba64c] shadow-inner"
                        />
                    </template>
                    <div
                        class="absolute inset-0 bg-gradient-to-r from-black/80 via-black/40 to-transparent"
                    />
                    <div
                        class="relative flex h-full max-w-[68%] flex-col justify-between p-6 text-white"
                    >
                        <span
                            class="w-fit rounded bg-black/25 px-2 py-1 text-[10px] font-bold tracking-[0.16em] uppercase backdrop-blur"
                        >
                            Selección de la tienda
                        </span>
                        <div>
                            <p class="text-xs font-medium text-white/75">
                                {{ heroProduct.artist }}
                            </p>
                            <h2
                                class="mt-1 text-2xl leading-tight font-black sm:text-3xl"
                            >
                                {{ heroProduct.name }}
                            </h2>
                            <p class="mt-3 text-sm font-semibold">
                                {{ formatPrice(heroProduct.price) }}
                                <span class="font-normal text-white/70"
                                    >· {{ heroProduct.format }}</span
                                >
                            </p>
                        </div>
                    </div>
                </div>
                <div class="flex items-center justify-between px-1 pt-3">
                    <p class="text-sm font-semibold">
                        Descubre la selección destacada
                    </p>
                    <ArrowRight
                        class="size-4 transition-transform group-hover:translate-x-1"
                    />
                </div>
            </Link>
        </div>
    </section>

    <section class="border-b border-border bg-card">
        <div
            class="mx-auto grid w-full max-w-7xl gap-5 px-4 py-4 sm:grid-cols-3"
        >
            <div class="flex items-center gap-3">
                <Truck class="size-5 shrink-0 text-[#a9792e]" />
                <div>
                    <p class="text-sm font-semibold">
                        Envío gratuito desde 50 €
                    </p>
                    <p class="text-xs text-muted-foreground">
                        En todos los pedidos que cumplan el mínimo.
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <PackageCheck class="size-5 shrink-0 text-[#a9792e]" />
                <div>
                    <p class="text-sm font-semibold">Stock a la vista</p>
                    <p class="text-xs text-muted-foreground">
                        Consulta unidades y estado de cada disco.
                    </p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <ShieldCheck class="size-5 shrink-0 text-[#a9792e]" />
                <div>
                    <p class="text-sm font-semibold">
                        Tu colección, bajo control
                    </p>
                    <p class="text-xs text-muted-foreground">
                        Pedidos y seguimiento desde tu cuenta.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 py-9">
        <div class="mb-5 flex items-end justify-between gap-4">
            <div>
                <p
                    class="text-xs font-bold tracking-[0.16em] text-[#98702e] uppercase"
                >
                    Explorar
                </p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight">
                    Compra por género
                </h2>
            </div>
            <Link
                href="/products"
                class="inline-flex items-center gap-1 text-sm font-semibold hover:text-[#98702e]"
            >
                Ver catálogo <ArrowRight class="size-4" />
            </Link>
        </div>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <Link
                v-for="category in categories"
                :key="category.id"
                :href="`/products?category=${category.slug}`"
                class="group flex items-center justify-between rounded-lg border border-border bg-card p-4 transition hover:border-[#c89a48] hover:shadow-sm"
            >
                <div>
                    <p class="font-semibold">{{ category.name }}</p>
                    <p class="mt-1 text-xs text-muted-foreground">
                        {{ category.products_count }} discos
                    </p>
                </div>
                <span
                    class="text-2xl transition-transform group-hover:scale-110"
                >
                    {{ category.icon ?? '💿' }}
                </span>
            </Link>
        </div>
    </section>

    <section v-if="featured.length" class="mx-auto w-full max-w-7xl px-4 pb-10">
        <div class="mb-5 flex items-end justify-between">
            <div>
                <p
                    class="text-xs font-bold tracking-[0.16em] text-[#98702e] uppercase"
                >
                    Selección Surco
                </p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight">
                    Discos destacados
                </h2>
            </div>
            <Link
                href="/products"
                class="text-sm font-semibold hover:text-[#98702e]"
            >
                Ver todos
            </Link>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <ProductCard
                v-for="product in featured"
                :key="product.id"
                :product="product"
            />
        </div>
    </section>

    <section class="mx-auto w-full max-w-7xl px-4 pb-14">
        <div class="mb-5 flex items-end justify-between">
            <div>
                <p
                    class="text-xs font-bold tracking-[0.16em] text-[#98702e] uppercase"
                >
                    Recién llegados
                </p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight">
                    Añadidos recientemente
                </h2>
            </div>
            <Link
                href="/products"
                class="inline-flex items-center gap-1 text-sm font-semibold hover:text-[#98702e]"
            >
                Explorar catálogo <ArrowRight class="size-4" />
            </Link>
        </div>
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <ProductCard
                v-for="product in latest"
                :key="product.id"
                :product="product"
            />
        </div>
    </section>
</template>
