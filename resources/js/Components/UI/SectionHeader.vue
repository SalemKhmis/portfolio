<script setup>
defineProps({
    eyebrow: {
        type: String,
        default: '',
    },
    title: {
        type: String,
        required: true,
    },
    subtitle: {
        type: String,
        default: '',
    },
    align: {
        type: String,
        default: 'start', // 'start' | 'center'
    },
    light: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <div :class="align === 'center' ? 'mx-auto max-w-3xl text-center' : 'max-w-3xl text-start'">
        <p
            v-if="eyebrow"
            class="text-xs font-semibold uppercase tracking-[0.22em]"
            :class="light ? 'text-clay-sand' : 'text-clay-terracotta'"
        >
            {{ eyebrow }}
        </p>
        <h2
            class="mt-3 font-serif text-3xl font-semibold leading-tight sm:text-4xl lg:text-5xl"
            :class="light ? 'text-white' : 'text-clay-charcoal'"
        >
            {{ title }}
        </h2>
        <p
            v-if="subtitle"
            class="mt-4 text-base leading-relaxed sm:text-lg"
            :class="light ? 'text-clay-sand/85' : 'text-clay-muted'"
        >
            {{ subtitle }}
        </p>
    </div>
</template>
