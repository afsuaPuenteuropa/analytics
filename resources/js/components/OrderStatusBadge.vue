<script setup lang="ts">
import { computed } from 'vue';

const props = defineProps<{
    status: string;
}>();

const config = computed(() => {
    switch (props.status) {
        case 'pending':
            return {
                label: 'Pendiente',
                classes:
                    'bg-amber-500/10 text-amber-600 ring-amber-500/20 dark:text-amber-400',
            };
        case 'paid':
            return {
                label: 'Pagado',
                classes:
                    'bg-sky-500/10 text-sky-600 ring-sky-500/20 dark:text-sky-400',
            };
        case 'shipped':
            return {
                label: 'Enviado',
                classes:
                    'bg-violet-500/10 text-violet-600 ring-violet-500/20 dark:text-violet-400',
            };
        case 'delivered':
            return {
                label: 'Entregado',
                classes:
                    'bg-emerald-500/10 text-emerald-600 ring-emerald-500/20 dark:text-emerald-400',
            };
        case 'cancelled':
            return {
                label: 'Cancelado',
                classes:
                    'bg-rose-500/10 text-rose-600 ring-rose-500/20 dark:text-rose-400',
            };
        default:
            return {
                label: props.status,
                classes: 'bg-muted text-muted-foreground ring-border',
            };
    }
});
</script>

<template>
    <span
        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset"
        :class="config.classes"
    >
        {{ config.label }}
    </span>
</template>
