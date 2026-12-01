<script setup>
defineProps({
    items: {
        type: Array,
        required: true,
    },
    compact: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <div class="space-y-10">
        <article
            v-for="(item, idx) in items"
            :key="item.id"
            class="card-clay overflow-hidden p-6 sm:p-8 lg:p-10"
        >
            <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
                <!-- Photo -->
                <div
                    class="lg:col-span-5"
                    :class="idx % 2 === 1 ? 'lg:order-2' : ''"
                >
                    <div class="relative aspect-[4/3] overflow-hidden rounded-2xl border border-clay-sand bg-clay-beige">
                        <img
                            :src="item.image"
                            :alt="item.alt || item.company"
                            loading="lazy"
                            decoding="async"
                            class="h-full w-full object-cover"
                        />
                        <span class="absolute start-4 top-4 rounded-full bg-clay-charcoal/85 px-4 py-1.5 text-xs font-semibold tracking-wider text-white backdrop-blur-sm">
                            {{ item.period }}
                        </span>
                    </div>
                </div>

                <!-- Details -->
                <div
                    class="space-y-4 text-start lg:col-span-7"
                    :class="idx % 2 === 1 ? 'lg:order-1' : ''"
                >
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-clay-terracotta">
                        {{ item.subtitle }}
                    </p>
                    <h3 class="font-serif text-3xl font-semibold text-clay-charcoal sm:text-4xl">
                        {{ item.company }}
                    </h3>
                    <p class="text-base font-semibold text-clay-brown">
                        {{ item.role }}
                    </p>
                    <p class="text-sm leading-relaxed text-clay-muted sm:text-base">
                        {{ item.summary }}
                    </p>

                    <ul
                        v-if="!compact && item.responsibilities?.length"
                        class="grid gap-2.5 pt-2 sm:grid-cols-2"
                    >
                        <li
                            v-for="(resp, rIdx) in item.responsibilities"
                            :key="rIdx"
                            class="flex items-start gap-2.5 text-sm leading-relaxed text-clay-charcoal/90"
                        >
                            <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-clay-terracotta" />
                            <span>{{ resp }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </article>
    </div>
</template>
