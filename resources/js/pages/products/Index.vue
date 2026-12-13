<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import {
    Filter,
    PackageSearch,
    Search,
    SlidersHorizontal,
    X,
} from '@lucide/vue';
import { reactive, ref } from 'vue';
import ProductCard from '@/components/ProductCard.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { Category, Paginated, Product } from '@/types';

const props = defineProps<{
    products: Paginated<Product>;
    categories: Category[];
    formats: string[];
    filters: Record<string, string | number | boolean | null>;
}>();

const showFilters = ref(false);

const form = reactive({
    q: (props.filters.q as string) ?? '',
    category: (props.filters.category as string) ?? '',
    min_price: props.filters.min_price ? String(props.filters.min_price) : '',
    max_price: props.filters.max_price ? String(props.filters.max_price) : '',
    sort: (props.filters.sort as string) ?? 'newest',
    in_stock: Boolean(props.filters.in_stock),
    format: (props.filters.format as string) ?? '',
});

const sortOptions = [
    { value: 'newest', label: 'Más recientes' },
    { value: 'price_asc', label: 'Precio: menor a mayor' },
    { value: 'price_desc', label: 'Precio: mayor a menor' },
    { value: 'name', label: 'Título: A–Z' },
];

const apply = (): void => {
    router.get(
        '/products',
        {
            ...(form.q ? { q: form.q } : {}),
            ...(form.category ? { category: form.category } : {}),
            ...(form.min_price ? { min_price: form.min_price } : {}),
            ...(form.max_price ? { max_price: form.max_price } : {}),
            ...(form.sort !== 'newest' ? { sort: form.sort } : {}),
            ...(form.in_stock ? { in_stock: 1 } : {}),
            ...(form.format ? { format: form.format } : {}),
        },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

const reset = (): void => {
    form.q = '';
    form.category = '';
    form.min_price = '';
    form.max_price = '';
    form.sort = 'newest';
    form.in_stock = false;
    form.format = '';
    router.get('/products', {}, { preserveScroll: true });
};

const pickCategory = (slug: string): void => {
    form.category = form.category === slug ? '' : slug;
    apply();
};

const activeFilterCount = (): number =>
    [
        form.q,
        form.category,
        form.min_price,
        form.max_price,
        form.in_stock ? '1' : '',
        form.format,
    ].filter(Boolean).length;
</script>

<template>
    <Head title="Catálogo de vinilos" />

    <div class="mx-auto w-full max-w-7xl px-4 py-10">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <p
                    class="text-xs font-semibold tracking-wider text-indigo-500 uppercase"
                >
                    Tienda de vinilos
                </p>
                <h1 class="text-3xl font-bold tracking-tight">
                    Todos los discos
                </h1>
                <p class="text-sm text-muted-foreground">
                    {{ products.total }} discos disponibles
                </p>
            </div>

            <div class="flex w-full items-center gap-2 sm:w-auto">
                <form class="relative flex-1 sm:w-80" @submit.prevent="apply">
                    <Search
                        class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                    />
                    <Input
                        v-model="form.q"
                        type="search"
                        placeholder="Busca por álbum, artista o sello…"
                        class="pl-9"
                    />
                </form>
                <Button
                    variant="outline"
                    class="shrink-0 gap-2 lg:hidden"
                    @click="showFilters = !showFilters"
                >
                    <Filter class="size-4" />
                    Filtros
                    <span
                        v-if="activeFilterCount()"
                        class="grid size-5 place-items-center rounded-full bg-indigo-500 text-[10px] font-bold text-white"
                        >{{ activeFilterCount() }}</span
                    >
                </Button>
            </div>
        </div>

        <div class="mb-6 flex flex-wrap items-center gap-2">
            <button
                type="button"
                class="rounded-full border px-3 py-1.5 text-sm font-medium transition-colors"
                :class="
                    !form.category
                        ? 'border-indigo-500 bg-indigo-500 text-white'
                        : 'border-border text-muted-foreground hover:text-foreground'
                "
                @click="
                    form.category = '';
                    apply();
                "
            >
                Todos los géneros
            </button>
            <button
                v-for="category in categories"
                :key="category.id"
                type="button"
                class="rounded-full border px-3 py-1.5 text-sm font-medium transition-colors"
                :class="
                    form.category === category.slug
                        ? 'border-indigo-500 bg-indigo-500 text-white'
                        : 'border-border text-muted-foreground hover:text-foreground'
                "
                @click="pickCategory(category.slug)"
            >
                {{ category.icon }} {{ category.name }}
            </button>
        </div>

        <div class="grid gap-8 lg:grid-cols-[260px_1fr]">
            <aside
                class="h-fit rounded-2xl border border-border/70 bg-card p-5 lg:sticky lg:top-24"
                :class="showFilters ? 'block' : 'hidden lg:block'"
            >
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="flex items-center gap-2 text-sm font-semibold">
                        <SlidersHorizontal class="size-4" />
                        Filtros
                    </h2>
                    <button
                        type="button"
                        class="text-xs text-muted-foreground hover:text-foreground"
                        @click="reset"
                    >
                        Borrar todo
                    </button>
                </div>

                <div class="space-y-5">
                    <div>
                        <label
                            class="mb-1.5 block text-xs font-medium text-muted-foreground"
                        >
                            Género
                        </label>
                        <select
                            v-model="form.category"
                            class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 dark:bg-input/30"
                        >
                            <option value="">Todos los géneros</option>
                            <option
                                v-for="category in categories"
                                :key="category.id"
                                :value="category.slug"
                            >
                                {{ category.name }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label
                            class="mb-1.5 block text-xs font-medium text-muted-foreground"
                        >
                            Formato
                        </label>
                        <select
                            v-model="form.format"
                            class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 dark:bg-input/30"
                        >
                            <option value="">Todos los formatos</option>
                            <option
                                v-for="format in formats"
                                :key="format"
                                :value="format"
                            >
                                {{ format }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label
                            class="mb-1.5 block text-xs font-medium text-muted-foreground"
                        >
                            Precio
                        </label>
                        <div class="flex items-center gap-2">
                            <Input
                                v-model="form.min_price"
                                type="number"
                                min="0"
                                placeholder="Min"
                            />
                            <span class="text-muted-foreground">–</span>
                            <Input
                                v-model="form.max_price"
                                type="number"
                                min="0"
                                placeholder="Max"
                            />
                        </div>
                    </div>

                    <div>
                        <label
                            class="mb-1.5 block text-xs font-medium text-muted-foreground"
                        >
                            Ordenar por
                        </label>
                        <select
                            v-model="form.sort"
                            class="h-9 w-full rounded-md border border-input bg-transparent px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 dark:bg-input/30"
                        >
                            <option
                                v-for="option in sortOptions"
                                :key="option.value"
                                :value="option.value"
                            >
                                {{ option.label }}
                            </option>
                        </select>
                    </div>

                    <label
                        class="flex cursor-pointer items-center gap-2 text-sm font-medium"
                    >
                        <input
                            v-model="form.in_stock"
                            type="checkbox"
                            class="size-4 rounded border-input accent-indigo-500"
                        />
                        Solo disponibles
                    </label>

                    <Button class="w-full" @click="apply"
                        >Aplicar filtros</Button
                    >
                </div>
            </aside>

            <div>
                <div
                    v-if="Object.keys(filters).length"
                    class="mb-4 flex flex-wrap items-center gap-2 text-xs"
                >
                    <span class="text-muted-foreground">Filtros:</span>
                    <span
                        v-for="(value, key) in filters"
                        :key="key"
                        class="inline-flex items-center gap-1 rounded-full bg-muted px-2.5 py-1 font-medium"
                    >
                        {{ key }}: {{ value }}
                    </span>
                    <button
                        type="button"
                        class="inline-flex items-center gap-0.5 text-muted-foreground hover:text-foreground"
                        @click="reset"
                    >
                        <X class="size-3" /> borrar
                    </button>
                </div>

                <div
                    v-if="products.data.length"
                    class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3"
                >
                    <ProductCard
                        v-for="product in products.data"
                        :key="product.id"
                        :product="product"
                    />
                </div>

                <div
                    v-else
                    class="flex flex-col items-center justify-center gap-3 rounded-2xl border border-dashed border-border py-20 text-center"
                >
                    <PackageSearch class="size-10 text-muted-foreground" />
                    <div>
                        <p class="font-semibold">No encontramos discos</p>
                        <p class="text-sm text-muted-foreground">
                            Prueba otra búsqueda o borra los filtros.
                        </p>
                    </div>
                    <Button variant="outline" @click="reset"
                        >Borrar filtros</Button
                    >
                </div>

                <div
                    v-if="products.last_page > 1"
                    class="mt-8 flex flex-wrap items-center justify-center gap-1.5"
                >
                    <template v-for="link in products.links" :key="link.label">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            preserve-scroll
                            class="grid h-9 min-w-9 place-items-center rounded-lg border px-3 text-sm font-medium transition-colors"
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
        </div>
    </div>
</template>
