<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    href: {
        type: String,
        default: null,
    },
    external: {
        type: Boolean,
        default: false,
    },
    download: {
        type: [Boolean, String],
        default: false,
    },
    variant: {
        type: String,
        default: 'primary', // 'primary' | 'secondary' | 'outline-light'
    },
    type: {
        type: String,
        default: 'button',
    },
    disabled: {
        type: Boolean,
        default: false,
    },
});

const variantClasses = {
    primary: 'bg-clay-terracotta text-white shadow-sm hover:bg-clay-terracotta-dark focus-visible:ring-clay-terracotta',
    secondary: 'border border-clay-brown/30 bg-white/85 text-clay-charcoal hover:border-clay-terracotta hover:text-clay-terracotta focus-visible:ring-clay-brown',
    'outline-light': 'border border-white/40 bg-white/10 text-white backdrop-blur-sm hover:bg-white/20 focus-visible:ring-white',
};

const baseClasses =
    'inline-flex items-center justify-center gap-2 rounded-full px-6 py-3 text-sm font-semibold transition duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60';
</script>

<template>
    <a
        v-if="href && (external || download)"
        :href="href"
        :download="download || undefined"
        :target="external ? '_blank' : undefined"
        :rel="external ? 'noopener noreferrer' : undefined"
        :class="[baseClasses, variantClasses[variant]]"
    >
        <slot />
    </a>
    <Link
        v-else-if="href"
        :href="href"
        :class="[baseClasses, variantClasses[variant]]"
    >
        <slot />
    </Link>
    <button
        v-else
        :type="type"
        :disabled="disabled"
        :class="[baseClasses, variantClasses[variant]]"
    >
        <slot />
    </button>
</template>
