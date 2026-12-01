<script setup>
defineProps({
    items: {
        type: Array,
        required: true,
    },
});

const emit = defineEmits(['select']);
</script>

<template>
    <div class="grid gap-7 sm:grid-cols-2 lg:grid-cols-3">
        <article
            v-for="(item, index) in items"
            :key="item.id"
            class="group card-clay flex flex-col overflow-hidden hover:-translate-y-1 hover:border-clay-terracotta/50 hover:shadow-lg"
        >
            <button
                type="button"
                class="relative aspect-[4/3] w-full overflow-hidden bg-clay-beige text-start focus:outline-none focus-visible:ring-2 focus-visible:ring-clay-terracotta"
                :aria-label="item.title"
                @click="emit('select', index)"
            >
                <img
                    :src="item.image"
                    :alt="item.alt || item.title"
                    loading="lazy"
                    decoding="async"
                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                />
                <span
                    class="absolute inset-0 bg-gradient-to-t from-clay-charcoal/45 via-transparent to-transparent opacity-0 transition duration-300 group-hover:opacity-100"
                    aria-hidden="true"
                />
                <span
                    class="absolute bottom-3 end-3 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-clay-charcoal opacity-0 shadow transition duration-300 group-hover:opacity-100"
                    aria-hidden="true"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" />
                    </svg>
                </span>
            </button>

            <div class="flex flex-1 flex-col p-6 text-start">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-clay-terracotta">
                    {{ item.categoryLabel }}
                </p>
                <h3 class="mt-2 font-serif text-2xl font-semibold leading-snug text-clay-charcoal">
                    {{ item.title }}
                </h3>
                <p class="mt-2 text-sm leading-relaxed text-clay-muted">
                    {{ item.description }}
                </p>
            </div>
        </article>
    </div>
</template>
