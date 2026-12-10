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
    <article v-reveal class="card-clay overflow-hidden p-6 sm:p-8 lg:p-10">
        <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-6" :class="reversed ? 'lg:order-2' : ''">
                <div
                    v-if="stage.video"
                    class="flex justify-center overflow-hidden rounded-2xl border border-clay-sand bg-clay-charcoal p-3"
                >
                    <video
                        :poster="stage.image"
                        controls
                        muted
                        playsinline
                        preload="metadata"
                        class="aspect-[9/16] max-h-[460px] w-auto rounded-xl object-cover shadow-lg"
                    >
                        <source :src="stage.video" type="video/mp4" />
                    </video>
                </div>
                <div
                    v-else
                    class="relative aspect-[4/3] overflow-hidden rounded-2xl border border-clay-sand bg-clay-beige"
                >
                    <img
                        :src="stage.image"
                        :alt="stage.alt || stage.title"
                        loading="lazy"
                        decoding="async"
                        class="h-full w-full object-cover"
                    />
                </div>
            </div>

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
