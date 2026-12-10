<script setup>
import { usePortfolio } from '@/composables/usePortfolio';
import SectionHeader from '@/components/UI/SectionHeader.vue';
import BaseButton from '@/components/UI/BaseButton.vue';

const { locale, actions, contactChannels, productionPage } = usePortfolio();
</script>

<template>
    <div>
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-12">
                <SectionHeader
                    :eyebrow="productionPage.eyebrow"
                    :title="productionPage.title"
                    :subtitle="productionPage.subtitle"
                />

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <article
                        v-for="(metric, idx) in productionPage.metrics"
                        :key="idx"
                        class="card-clay p-7 text-start"
                    >
                        <p class="font-serif text-4xl font-semibold text-clay-terracotta sm:text-5xl">
                            {{ metric.value }}
                        </p>
                        <h3 class="mt-2 text-base font-semibold text-clay-charcoal">
                            {{ metric.label }}
                        </h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-clay-muted">
                            {{ metric.detail }}
                        </p>
                    </article>
                </div>

                <div v-reveal class="grid gap-6 md:grid-cols-2">
                    <div class="overflow-hidden rounded-3xl border border-clay-sand bg-clay-beige">
                        <img
                            :src="productionPage.media.primary"
                            :alt="productionPage.primary_alt"
                            loading="lazy"
                            decoding="async"
                            class="aspect-[16/10] w-full object-cover"
                        />
                    </div>
                    <div class="overflow-hidden rounded-3xl border border-clay-sand bg-clay-beige">
                        <img
                            :src="productionPage.media.secondary"
                            :alt="productionPage.secondary_alt"
                            loading="lazy"
                            decoding="async"
                            class="aspect-[16/10] w-full object-cover"
                        />
                    </div>
                </div>
            </div>
        </section>

        <section v-reveal class="section-pad border-y border-clay-sand/70 bg-clay-beige/55">
            <div class="container-editorial space-y-10">
                <h2 class="font-serif text-3xl font-semibold text-clay-charcoal sm:text-4xl">
                    {{ productionPage.capabilities_title }}
                </h2>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="(cap, idx) in productionPage.capabilities"
                        :key="idx"
                        class="card-clay p-7 text-start"
                    >
                        <span class="font-serif text-2xl font-semibold text-clay-terracotta">
                            0{{ idx + 1 }}
                        </span>
                        <h3 class="mt-2 font-serif text-2xl font-semibold text-clay-charcoal">
                            {{ cap.title }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-clay-muted">
                            {{ cap.description }}
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section v-reveal class="bg-clay-charcoal py-16 text-white sm:py-20">
            <div class="container-editorial flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                <div class="max-w-2xl space-y-3 text-start">
                    <h2 class="font-serif text-3xl font-semibold sm:text-4xl">
                        {{ productionPage.target_title }}
                    </h2>
                    <p class="text-base text-clay-sand/90">
                        {{ productionPage.target_body }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <BaseButton :href="`/${locale}/contact`" variant="primary">
                        {{ actions.inquire_production }}
                    </BaseButton>
                    <BaseButton
                        v-if="contactChannels.cv_path"
                        :href="contactChannels.cv_path"
                        :download="contactChannels.cv_filename"
                        variant="outline-light"
                    >
                        {{ actions.download_cv }}
                    </BaseButton>
                </div>
            </div>
        </section>
    </div>
</template>
