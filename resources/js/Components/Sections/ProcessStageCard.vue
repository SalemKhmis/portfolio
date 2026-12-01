<script setup>
defineProps({
    stage: {
        type: Object,
        required: true,
    },
    reversed: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <article class="card-clay overflow-hidden p-6 sm:p-8 lg:p-10">
        <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
            <!-- Visual Slot (Video if provided, otherwise lazy-loaded image) -->
            <div class="lg:col-span-6" :class="reversed ? 'lg:order-2' : ''">
                <div class="relative aspect-[16/10] overflow-hidden rounded-2xl border border-clay-sand bg-clay-charcoal">
                    <video
                        v-if="stage.video"
                        :poster="stage.image"
                        controls
                        muted
                        playsinline
                        preload="metadata"
                        class="h-full w-full object-cover"
                    >
                        <source :src="stage.video" type="video/webm" />
                    </video>
                    <img
                        v-else
                        :src="stage.image"
                        :alt="stage.alt || stage.title"
                        loading="lazy"
                        decoding="async"
                        class="h-full w-full object-cover"
                    />
                </div>
            </div>

            <!-- Stage Narrative -->
            <div class="space-y-4 text-start lg:col-span-6" :class="reversed ? 'lg:order-1' : ''">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-clay-terracotta/30 bg-clay-terracotta/10 font-serif text-lg font-semibold text-clay-terracotta">
                    {{ stage.step }}
                </span>
                <h3 class="font-serif text-3xl font-semibold text-clay-charcoal sm:text-4xl">
                    {{ stage.title }}
                </h3>
                <p class="text-base font-medium leading-relaxed text-clay-brown sm:text-lg">
                    {{ stage.summary }}
                </p>
                <p class="text-sm leading-relaxed text-clay-muted sm:text-base">
                    {{ stage.details }}
                </p>
            </div>
        </div>
    </article>
</template>
