<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

defineProps({
    variant: {
        type: String,
        default: 'compact', // 'compact' | 'full' | 'dark'
    },
});

const page = usePage();
const locales = computed(() => page.props.locales || []);
</script>

<template>
    <div
        class="inline-flex items-center rounded-full border p-0.5 text-xs font-medium"
        :class="
            variant === 'dark'
                ? 'border-clay-sand/25 bg-white/5 text-clay-cream'
                : 'border-clay-sand bg-clay-beige/80 text-clay-charcoal'
        "
        role="group"
        aria-label="Language switcher"
    >
        <Link
            v-for="loc in locales"
            :key="loc.code"
            :href="loc.url"
            :title="loc.native"
            :aria-current="loc.active ? 'true' : undefined"
            class="rounded-full px-2.5 py-1 transition-colors duration-200"
            :class="[
                loc.active
                    ? 'bg-clay-terracotta text-white shadow-sm'
                    : variant === 'dark'
                      ? 'text-clay-sand hover:text-white'
                      : 'text-clay-muted hover:text-clay-charcoal',
            ]"
        >
            <span v-if="variant === 'full'">{{ loc.native }}</span>
            <span v-else class="uppercase tracking-wider">{{ loc.code }}</span>
        </Link>
    </div>
</template>
