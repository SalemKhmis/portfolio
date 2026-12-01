<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppLayout from '../Components/Layout/AppLayout.vue';
import SectionHeader from '../Components/UI/SectionHeader.vue';
import BaseButton from '../Components/UI/BaseButton.vue';

defineProps({
    seo: {
        type: Object,
        required: true,
    },
    page: {
        type: Object,
        required: true,
    },
});

const inertiaPage = usePage();
const locale = computed(() => inertiaPage.props.locale || 'en');
const actions = computed(() => inertiaPage.props.actions || {});
const contactChannels = computed(() => inertiaPage.props.contactChannels || {});
</script>

<template>
    <AppLayout :seo="seo">
        <!-- Header & Production Statistics -->
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-12">
                <SectionHeader
                    :eyebrow="page.eyebrow"
                    :title="page.title"
                    :subtitle="page.subtitle"
                />

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <article
                        v-for="(metric, idx) in page.metrics"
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

                <!-- Workshop Photography -->
                <div class="grid gap-6 md:grid-cols-2">
                    <div class="overflow-hidden rounded-3xl border border-clay-sand bg-clay-beige">
                        <img
                            :src="page.media.primary"
                            :alt="page.primary_alt"
                            loading="lazy"
                            decoding="async"
                            class="aspect-[16/10] w-full object-cover"
                        />
                    </div>
                    <div class="overflow-hidden rounded-3xl border border-clay-sand bg-clay-beige">
                        <img
                            :src="page.media.secondary"
                            :alt="page.secondary_alt"
                            loading="lazy"
                            decoding="async"
                            class="aspect-[16/10] w-full object-cover"
                        />
                    </div>
                </div>
            </div>
        </section>

        <!-- Operational Capabilities -->
        <section class="section-pad border-y border-clay-sand/70 bg-clay-beige/55">
            <div class="container-editorial space-y-10">
                <h2 class="font-serif text-3xl font-semibold text-clay-charcoal sm:text-4xl">
                    {{ page.capabilities_title }}
                </h2>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="(cap, idx) in page.capabilities"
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

        <!-- Closing CTA for Factories & Workshops -->
        <section class="bg-clay-charcoal py-16 text-white sm:py-20">
            <div class="container-editorial flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                <div class="max-w-2xl space-y-3 text-start">
                    <h2 class="font-serif text-3xl font-semibold sm:text-4xl">
                        {{ page.target_title }}
                    </h2>
                    <p class="text-base text-clay-sand/90">
                        {{ page.target_body }}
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
    </AppLayout>
</template>
