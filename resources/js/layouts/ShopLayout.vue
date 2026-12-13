<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import {
    ChevronDown,
    LayoutDashboard,
    LogOut,
    Package,
    Search,
    Settings,
    ShoppingBag,
    ShoppingCart,
    User as UserIcon,
} from '@lucide/vue';
import { computed, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { Toaster } from '@/components/ui/sonner';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { getInitials } from '@/composables/useInitials';
import type { Auth } from '@/types';

const page = usePage();
const auth = computed(() => page.props.auth as Auth | null);
const user = computed(() => auth.value?.user ?? null);
const cartCount = computed(() => Number(page.props.cartCount ?? 0));

const searchTerm = ref(
    new URLSearchParams(page.url.split('?')[1] ?? '').get('q') ?? '',
);

const genres = [
    { label: 'Rock', slug: 'rock' },
    { label: 'Jazz', slug: 'jazz' },
    { label: 'Pop', slug: 'pop' },
    { label: 'Hip hop', slug: 'hip-hop' },
    { label: 'Electrónica', slug: 'electronica' },
];

const search = (): void => {
    const query = searchTerm.value.trim();
    router.get('/products', query ? { q: query } : {});
};
</script>

<template>
    <div
        class="storefront flex min-h-screen flex-col bg-background text-foreground"
    >
        <div
            class="bg-[#101b18] px-4 py-1.5 text-center text-xs font-medium text-white/80"
        >
            Selección independiente · Envío gratis desde 50 €
        </div>
        <header class="sticky top-0 z-40 shadow-sm">
            <div class="bg-[#1c2925] text-white">
                <div
                    class="mx-auto flex w-full max-w-7xl flex-wrap items-center gap-3 px-4 py-3"
                >
                    <Link
                        href="/"
                        class="group flex shrink-0 items-center gap-2.5"
                    >
                        <span
                            class="grid size-10 place-items-center rounded-lg bg-[#d99b37] text-lg font-black text-[#19231f] transition group-hover:rotate-[-6deg]"
                        >
                            S
                        </span>
                        <span
                            class="text-lg leading-tight font-bold tracking-tight"
                        >
                            SURCO<span
                                class="block text-xs font-medium tracking-[0.2em] text-white/65"
                                >DISCOS</span
                            >
                        </span>
                    </Link>

                    <form
                        class="order-3 flex w-full overflow-hidden rounded-md bg-white text-[#24211d] md:order-none md:mx-5 md:flex-1"
                        role="search"
                        @submit.prevent="search"
                    >
                        <label class="sr-only" for="marketplace-search">
                            Buscar discos, artistas y sellos
                        </label>
                        <input
                            id="marketplace-search"
                            v-model="searchTerm"
                            type="search"
                            placeholder="Busca por álbum, artista o sello"
                            class="min-w-0 flex-1 border-0 bg-transparent px-4 py-2.5 text-sm outline-none placeholder:text-[#817d76] focus:ring-0"
                        />
                        <button
                            type="submit"
                            class="grid w-12 shrink-0 place-items-center bg-[#e6ad4a] text-[#211d16] transition hover:bg-[#f0c16d]"
                            aria-label="Buscar"
                        >
                            <Search class="size-5" />
                        </button>
                    </form>

                    <div
                        class="ml-auto flex shrink-0 items-center gap-1 md:ml-0"
                    >
                        <Link
                            href="/cart"
                            class="relative flex h-10 items-center gap-2 rounded-md px-2 text-sm font-semibold text-white transition-colors hover:bg-white/10"
                            aria-label="Cesta"
                        >
                            <ShoppingCart class="size-5" />
                            <span class="hidden lg:inline">Cesta</span>
                            <span
                                v-if="cartCount > 0"
                                class="absolute -top-0.5 left-5 grid min-w-5 place-items-center rounded-full bg-[#e6ad4a] px-1 text-[10px] leading-4 font-bold text-[#211d16]"
                            >
                                {{ cartCount }}
                            </span>
                        </Link>

                        <template v-if="user">
                            <DropdownMenu>
                                <DropdownMenuTrigger
                                    class="flex items-center gap-2 rounded-lg border border-border px-2 py-1.5 text-sm transition-colors hover:bg-muted"
                                >
                                    <span
                                        class="grid size-6 place-items-center rounded-md bg-indigo-500 text-xs font-bold text-white"
                                    >
                                        {{ getInitials(user.name) }}
                                    </span>
                                    <span
                                        class="hidden max-w-28 truncate sm:inline"
                                    >
                                        {{ user.name }}
                                    </span>
                                    <ChevronDown class="size-3.5 opacity-60" />
                                </DropdownMenuTrigger>
                                <DropdownMenuContent align="end" class="w-56">
                                    <DropdownMenuLabel>
                                        <p class="text-sm font-medium">
                                            {{ user.name }}
                                        </p>
                                        <p
                                            class="text-xs font-normal text-muted-foreground"
                                        >
                                            {{ user.email }}
                                        </p>
                                    </DropdownMenuLabel>
                                    <DropdownMenuSeparator />
                                    <DropdownMenuItem as-child>
                                        <Link
                                            href="/dashboard"
                                            class="flex w-full cursor-pointer items-center"
                                        >
                                            <LayoutDashboard
                                                class="mr-2 size-4"
                                            />
                                            Mi cuenta
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuItem as-child>
                                        <Link
                                            href="/orders"
                                            class="flex w-full cursor-pointer items-center"
                                        >
                                            <Package class="mr-2 size-4" />
                                            Mis pedidos
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuItem as-child>
                                        <Link
                                            href="/settings/profile"
                                            class="flex w-full cursor-pointer items-center"
                                        >
                                            <Settings class="mr-2 size-4" />
                                            Configuración
                                        </Link>
                                    </DropdownMenuItem>
                                    <DropdownMenuSeparator />
                                    <DropdownMenuItem as-child>
                                        <Link
                                            href="/logout"
                                            method="post"
                                            as="button"
                                            class="flex w-full cursor-pointer items-center"
                                        >
                                            <LogOut class="mr-2 size-4" />
                                            Cerrar sesión
                                        </Link>
                                    </DropdownMenuItem>
                                </DropdownMenuContent>
                            </DropdownMenu>
                        </template>
                        <template v-else>
                            <Link
                                href="/login"
                                class="hidden rounded-md px-2 py-2 text-sm font-medium text-white/85 transition-colors hover:bg-white/10 sm:block"
                            >
                                Entrar
                            </Link>
                            <Link
                                href="/register"
                                class="flex items-center gap-1.5 rounded-md bg-[#e6ad4a] px-3 py-2 text-sm font-bold text-[#211d16] transition-colors hover:bg-[#f0c16d]"
                            >
                                <UserIcon class="size-4" />
                                Crear cuenta
                            </Link>
                        </template>
                    </div>
                </div>
            </div>

            <div class="border-b border-border/70 bg-card">
                <nav
                    class="mx-auto flex w-full max-w-7xl items-center gap-1 overflow-x-auto px-4 py-2 text-sm font-medium"
                    aria-label="Explorar catálogo"
                >
                    <Link
                        href="/"
                        class="shrink-0 rounded px-3 py-1.5 text-foreground hover:bg-muted"
                    >
                        Inicio
                    </Link>
                    <Link
                        href="/products"
                        class="shrink-0 rounded px-3 py-1.5 text-foreground hover:bg-muted"
                    >
                        Todos los discos
                    </Link>
                    <Link
                        v-for="genre in genres"
                        :key="genre.slug"
                        :href="`/products?category=${genre.slug}`"
                        class="shrink-0 rounded px-3 py-1.5 text-muted-foreground hover:bg-muted hover:text-foreground"
                    >
                        {{ genre.label }}
                    </Link>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <slot />
        </main>

        <footer class="border-t border-border/60 bg-muted/30">
            <div
                class="mx-auto grid w-full max-w-7xl gap-8 px-4 py-10 sm:grid-cols-2 lg:grid-cols-4"
            >
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <span
                            class="grid size-8 place-items-center rounded-lg bg-[#d99b37] text-sm font-bold text-[#19231f]"
                        >
                            S
                        </span>
                        <span class="font-semibold">Surco Discos</span>
                    </div>
                    <p class="text-sm text-muted-foreground">
                        Una tienda de vinilos con un recorrido de compra medido
                        de principio a fin.
                    </p>
                </div>
                <div>
                    <h3 class="mb-3 text-sm font-semibold">Tienda</h3>
                    <ul class="space-y-2 text-sm text-muted-foreground">
                        <li>
                            <Link href="/products" class="hover:text-foreground"
                                >Catálogo</Link
                            >
                        </li>
                        <li>
                            <Link href="/cart" class="hover:text-foreground"
                                >Cesta</Link
                            >
                        </li>
                        <li>
                            <Link href="/orders" class="hover:text-foreground"
                                >Pedidos</Link
                            >
                        </li>
                    </ul>
                </div>
                <div>
                    <h3 class="mb-3 text-sm font-semibold">Cuenta</h3>
                    <ul class="space-y-2 text-sm text-muted-foreground">
                        <li>
                            <Link
                                href="/dashboard"
                                class="hover:text-foreground"
                                >Resumen</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/settings/profile"
                                class="hover:text-foreground"
                                >Perfil</Link
                            >
                        </li>
                        <li>
                            <Link
                                href="/settings/security"
                                class="hover:text-foreground"
                                >Seguridad</Link
                            >
                        </li>
                    </ul>
                </div>
                <div>
                    <h3 class="mb-3 text-sm font-semibold">Administración</h3>
                    <p class="text-sm text-muted-foreground">
                        Las visitas, búsquedas, cestas, compras y pedidos se
                        registran en el panel de analíticas.
                    </p>
                    <Link
                        href="/admin"
                        class="mt-3 inline-flex items-center gap-1.5 text-sm font-medium text-indigo-500 hover:text-indigo-400"
                    >
                        <ShoppingBag class="size-4" />
                        Abrir panel
                    </Link>
                </div>
            </div>
            <div class="border-t border-border/60">
                <div
                    class="mx-auto flex w-full max-w-7xl flex-col gap-2 px-4 py-5 text-xs text-muted-foreground sm:flex-row sm:items-center sm:justify-between"
                >
                    <p>© {{ new Date().getFullYear() }} Surco Discos.</p>
                    <p>Catálogo de vinilos · Envío desde 50 €</p>
                </div>
            </div>
        </footer>

        <Toaster />
    </div>
</template>
