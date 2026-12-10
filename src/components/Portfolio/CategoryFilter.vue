<script setup>
defineProps({
    categories: {
        type: Array,
        required: true,
    },
    modelValue: {
        type: String,
        required: true,
    },
});

const emit = defineEmits(['update:modelValue']);
</script>

<template>
    <div class="flex flex-wrap items-center gap-2.5" role="tablist" aria-label="Portfolio categories">
        <button
            v-for="cat in categories"
            :key="cat.id"
            type="button"
            role="tab"
            :aria-selected="modelValue === cat.id ? 'true' : 'false'"
            class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-xs font-semibold transition duration-200 sm:text-sm"
            :class="
                modelValue === cat.id
                    ? 'border-clay-terracotta bg-clay-terracotta text-white shadow-sm'
                    : 'border-clay-sand bg-white/80 text-clay-charcoal hover:border-clay-terracotta hover:text-clay-terracotta'
            "
            @click="emit('update:modelValue', cat.id)"
        >
            <span>{{ cat.label }}</span>
            <span
                v-if="typeof cat.count === 'number'"
                class="rounded-full px-1.5 py-0.5 text-[10px]"
                :class="modelValue === cat.id ? 'bg-white/20 text-white' : 'bg-clay-beige text-clay-brown'"
            >
                {{ cat.count }}
            </span>
        </button>
    </div>
</template>
