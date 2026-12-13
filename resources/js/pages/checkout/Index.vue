<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Lock, MapPin, Package, ShieldCheck } from '@lucide/vue';
import { computed } from 'vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { CartItem } from '@/types';
import { formatPrice } from '@/lib/format';

const props = defineProps<{
    items: CartItem[];
    subtotal: number;
    shippingCost: number;
    user: { name: string; email: string };
}>();

const total = computed(() => props.subtotal + props.shippingCost);

const form = useForm<{
    shipping_name: string;
    shipping_email: string;
    shipping_address: string;
    shipping_city: string;
    shipping_postal_code: string;
    shipping_country: string;
    notes: string;
    cart?: string;
}>({
    shipping_name: props.user.name,
    shipping_email: props.user.email,
    shipping_address: '',
    shipping_city: '',
    shipping_postal_code: '',
    shipping_country: 'España',
    notes: '',
});

const submit = (): void => {
    form.post('/checkout');
};
</script>

<template>
    <Head title="Finalizar pedido" />

    <div class="mx-auto w-full max-w-7xl px-4 py-10">
        <Link
            href="/cart"
            class="mb-6 inline-flex items-center gap-1.5 text-sm text-muted-foreground transition-colors hover:text-foreground"
        >
            <ArrowLeft class="size-4" />
            Volver a la cesta
        </Link>

        <div class="mb-8">
            <p
                class="text-xs font-semibold tracking-wider text-indigo-500 uppercase"
            >
                Finalizar pedido
            </p>
            <h1 class="text-3xl font-bold tracking-tight">Datos de envío</h1>
            <p class="text-sm text-muted-foreground">
                Este pedido quedará pendiente; no se realiza ningún cobro.
            </p>
        </div>

        <form
            class="grid gap-8 lg:grid-cols-[1fr_380px]"
            @submit.prevent="submit"
        >
            <div class="space-y-6">
                <section
                    class="rounded-2xl border border-border/70 bg-card p-6"
                >
                    <h2
                        class="mb-4 flex items-center gap-2 text-lg font-semibold"
                    >
                        <MapPin class="size-5 text-indigo-500" />
                        Dirección de envío
                    </h2>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="grid gap-1.5">
                            <Label for="shipping_name">Nombre completo</Label>
                            <Input
                                id="shipping_name"
                                v-model="form.shipping_name"
                                placeholder="Nombre y apellidos"
                                autocomplete="name"
                            />
                            <InputError :message="form.errors.shipping_name" />
                        </div>

                        <div class="grid gap-1.5">
                            <Label for="shipping_email"
                                >Correo electrónico</Label
                            >
                            <Input
                                id="shipping_email"
                                v-model="form.shipping_email"
                                type="email"
                                placeholder="tu@correo.es"
                                autocomplete="email"
                            />
                            <InputError :message="form.errors.shipping_email" />
                        </div>

                        <div class="grid gap-1.5 sm:col-span-2">
                            <Label for="shipping_address">Dirección</Label>
                            <Input
                                id="shipping_address"
                                v-model="form.shipping_address"
                                placeholder="Calle y número"
                                autocomplete="street-address"
                            />
                            <InputError
                                :message="form.errors.shipping_address"
                            />
                        </div>

                        <div class="grid gap-1.5">
                            <Label for="shipping_city">Localidad</Label>
                            <Input
                                id="shipping_city"
                                v-model="form.shipping_city"
                                placeholder="Madrid"
                                autocomplete="address-level2"
                            />
                            <InputError :message="form.errors.shipping_city" />
                        </div>

                        <div class="grid gap-1.5">
                            <Label for="shipping_postal_code"
                                >Código postal</Label
                            >
                            <Input
                                id="shipping_postal_code"
                                v-model="form.shipping_postal_code"
                                placeholder="28001"
                                autocomplete="postal-code"
                            />
                            <InputError
                                :message="form.errors.shipping_postal_code"
                            />
                        </div>

                        <div class="grid gap-1.5 sm:col-span-2">
                            <Label for="shipping_country">País</Label>
                            <Input
                                id="shipping_country"
                                v-model="form.shipping_country"
                                autocomplete="country-name"
                            />
                            <InputError
                                :message="form.errors.shipping_country"
                            />
                        </div>

                        <div class="grid gap-1.5 sm:col-span-2">
                            <Label for="notes"
                                >Notas de entrega (opcional)</Label
                            >
                            <textarea
                                id="notes"
                                v-model="form.notes"
                                rows="3"
                                placeholder="Indicaciones para la entrega…"
                                class="w-full rounded-md border border-input bg-transparent px-3 py-2 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 dark:bg-input/30"
                            />
                            <InputError :message="form.errors.notes" />
                        </div>
                    </div>
                </section>

                <div
                    class="flex items-start gap-3 rounded-2xl border border-emerald-500/20 bg-emerald-500/5 p-4 text-sm text-emerald-700 dark:text-emerald-300"
                >
                    <ShieldCheck class="mt-0.5 size-5 shrink-0" />
                    <div>
                        <p class="font-semibold">Pedido sin cobro online</p>
                        <p class="text-xs opacity-80">
                            El pedido se registra como pendiente. El estado de
                            preparación y envío se actualiza desde
                            administración.
                        </p>
                    </div>
                </div>
            </div>

            <aside
                class="h-fit rounded-2xl border border-border/70 bg-card p-6 lg:sticky lg:top-24"
            >
                <h2 class="mb-4 flex items-center gap-2 text-lg font-semibold">
                    <Package class="size-5 text-indigo-500" />
                    Tu pedido
                </h2>

                <ul class="space-y-3">
                    <li
                        v-for="item in items"
                        :key="item.id"
                        class="flex items-center gap-3"
                    >
                        <span
                            class="grid size-10 shrink-0 place-items-center rounded-lg text-xl"
                            :style="{
                                background: `linear-gradient(135deg, ${item.product.accent_color}1f, ${item.product.accent_color}59)`,
                            }"
                        >
                            {{ item.product.icon }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium">
                                {{ item.product.name }}
                            </p>
                            <p class="text-xs text-muted-foreground">
                                Cantidad: {{ item.quantity }}
                            </p>
                        </div>
                        <span class="text-sm font-semibold">
                            {{
                                formatPrice(
                                    Number(item.unit_price) * item.quantity,
                                )
                            }}
                        </span>
                    </li>
                </ul>

                <dl
                    class="mt-5 space-y-2 border-t border-border/60 pt-4 text-sm"
                >
                    <div class="flex justify-between">
                        <dt class="text-muted-foreground">Subtotal</dt>
                        <dd>{{ formatPrice(subtotal) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-muted-foreground">Envío</dt>
                        <dd>
                            {{
                                shippingCost === 0
                                    ? 'Gratis'
                                    : formatPrice(shippingCost)
                            }}
                        </dd>
                    </div>
                    <div
                        class="flex justify-between border-t border-border/60 pt-3 text-base font-semibold"
                    >
                        <dt>Total</dt>
                        <dd class="text-xl font-bold">
                            {{ formatPrice(total) }}
                        </dd>
                    </div>
                </dl>

                <InputError :message="form.errors.cart" class="mt-3" />

                <Button
                    type="submit"
                    class="mt-5 h-11 w-full gap-2"
                    :disabled="form.processing"
                >
                    <Lock class="size-4" />
                    {{
                        form.processing ? 'Creando pedido…' : 'Confirmar pedido'
                    }}
                </Button>

                <p
                    class="mt-3 flex items-center justify-center gap-1 text-xs text-muted-foreground"
                >
                    <Lock class="size-3" />
                    No se realiza ningún cobro
                </p>
            </aside>
        </form>
    </div>
</template>
