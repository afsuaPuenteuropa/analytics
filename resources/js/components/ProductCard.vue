<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight, PackageCheck, Star } from '@lucide/vue';
import type { Product } from '@/types';
import { formatPrice } from '@/lib/format';

const props = defineProps<{
    product: Product;
}>();

const discount = (product: Product): number | null => {
    if (!product.compare_price) {
        return null;
    }

    const current = Number(product.price);
    const compare = Number(product.compare_price);

    if (compare <= current) {
        return null;
    }

    return Math.round((1 - current / compare) * 100);
};
</script>

<template>
    <Link
        :href="`/products/${product.slug}`"
        class="group flex flex-col overflow-hidden rounded-lg border border-border bg-card transition-all duration-200 hover:-translate-y-0.5 hover:border-[#c89a48] hover:shadow-lg"
    >
        <div
            class="relative aspect-square overflow-hidden bg-muted p-3"
            :style="{
                background: `linear-gradient(135deg, ${product.accent_color}1f, ${product.accent_color}59)`,
            }"
        >
            <div class="relative h-full overflow-hidden rounded-sm shadow-md">
                <img
                    v-if="product.cover_image_url"
                    :src="product.cover_image_url"
                    :alt="`Portada de ${product.name} de ${product.artist}`"
                    class="absolute inset-0 h-full w-full object-cover"
                    loading="lazy"
                    referrerpolicy="no-referrer"
                />
                <template v-else>
                    <div
                        class="absolute top-1/2 -right-[17%] aspect-square w-[78%] -translate-y-1/2 rounded-full border-[10px] border-[#171715] shadow-2xl transition-transform duration-500 group-hover:translate-x-2"
                        style="
                            background: repeating-radial-gradient(
                                circle,
                                #282825 0 2px,
                                #111 3px 4px
                            );
                        "
                    />
                    <div
                        class="absolute inset-[42%] rounded-full bg-[#dba64c]"
                    />
                    <div
                        class="absolute inset-0 bg-gradient-to-br from-black/5 via-transparent to-black/65"
                    />
                </template>
                <div class="absolute top-3 left-3 flex flex-col gap-1.5">
                    <span
                        v-if="product.is_featured"
                        class="inline-flex w-fit items-center gap-1 rounded bg-[#f0c16d] px-2 py-1 text-[9px] font-bold tracking-wide text-[#211d16] uppercase"
                    >
                        <Star class="size-3 fill-current" />
                        Destacado
                    </span>
                    <span
                        v-if="discount(product)"
                        class="inline-flex w-fit items-center rounded bg-white/90 px-2 py-1 text-[10px] font-bold text-[#9a372d]"
                    >
                        -{{ discount(product) }}%
                    </span>
                </div>

                <div
                    class="absolute bottom-4 left-4 z-10 max-w-[70%] text-white drop-shadow-lg"
                >
                    <p
                        class="mb-1 text-[10px] font-bold tracking-[0.18em] uppercase"
                    >
                        {{ product.artist }}
                    </p>
                    <p
                        class="line-clamp-2 text-lg leading-tight font-black sm:text-xl"
                    >
                        {{ product.name }}
                    </p>
                </div>
                <span
                    class="absolute right-3 bottom-3 z-10 rounded bg-black/65 px-2 py-1 text-[10px] font-bold text-white"
                >
                    {{ product.format }}
                </span>
            </div>

            <span
                v-if="product.stock <= 0"
                class="absolute inset-0 grid place-items-center bg-black/55 text-sm font-bold tracking-wide text-white uppercase backdrop-blur-[1px]"
            >
                Agotado
            </span>
        </div>

        <div class="flex flex-1 flex-col gap-1.5 p-3.5">
            <div
                class="flex items-center justify-between gap-2 text-[10px] font-semibold tracking-wide text-muted-foreground uppercase"
            >
                <span class="truncate">{{
                    product.category?.name ?? 'Vinilo'
                }}</span>
                <span class="shrink-0">{{ product.condition }}</span>
            </div>
            <h3 class="line-clamp-1 text-sm font-bold tracking-tight">
                {{ product.name }}
            </h3>
            <p class="line-clamp-1 text-sm text-muted-foreground">
                {{ product.artist }}
            </p>

            <div class="mt-auto flex items-end justify-between gap-2 pt-3">
                <div class="flex items-baseline gap-2">
                    <span
                        class="text-lg font-extrabold text-[#9a372d] dark:text-[#f09a83]"
                        >{{ formatPrice(product.price) }}</span
                    >
                    <span
                        v-if="product.compare_price"
                        class="text-xs text-muted-foreground line-through"
                    >
                        {{ formatPrice(product.compare_price) }}
                    </span>
                </div>
                <span
                    class="inline-flex items-center gap-1 text-xs font-medium"
                    :class="
                        product.stock > 0
                            ? 'text-emerald-700 dark:text-emerald-400'
                            : 'text-muted-foreground'
                    "
                >
                    <PackageCheck class="size-3.5" />
                    {{ product.stock > 0 ? 'Disponible' : 'Agotado' }}
                </span>
            </div>
        </div>

        <div
            class="flex items-center justify-between border-t border-border px-3.5 py-2.5 text-xs font-semibold text-muted-foreground transition-colors group-hover:bg-[#dba64c]/10 group-hover:text-[#98702e]"
        >
            <span>Ver disco</span>
            <ArrowRight class="size-3.5" />
        </div>
    </Link>
</template>
