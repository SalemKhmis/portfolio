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
        <!-- Hero Intro -->
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial grid gap-12 lg:grid-cols-12 lg:items-center">
                <div class="space-y-6 text-start lg:col-span-6">
                    <SectionHeader
                        :eyebrow="page.eyebrow"
                        :title="page.title"
                        :subtitle="page.subtitle"
                    />

                    <div class="rounded-2xl border border-clay-sand bg-clay-beige/65 p-5 space-y-2">
                        <h3 class="font-serif text-2xl font-semibold text-clay-charcoal">
                            {{ page.approach_title }}
                        </h3>
                        <p class="text-sm leading-relaxed text-clay-muted sm:text-base">
                            {{ page.approach_body }}
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-clay-terracotta">
                            {{ page.audience_title }}
                        </h3>
                        <ul class="mt-3 grid gap-2 sm:grid-cols-2">
                            <li
                                v-for="(aud, idx) in page.audiences"
                                :key="idx"
                                class="flex items-start gap-2.5 text-sm text-clay-charcoal"
                            >
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-clay-terracotta" />
                                <span>{{ aud }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:col-span-6">
                    <div class="overflow-hidden rounded-3xl border border-clay-sand bg-clay-beige">
                        <img
                            :src="page.media.primary"
                            :alt="page.primary_alt"
                            loading="lazy"
                            decoding="async"
                            class="aspect-[3/4] w-full object-cover"
                        />
                    </div>
                    <div class="overflow-hidden rounded-3xl border border-clay-sand bg-clay-beige sm:mt-8">
                        <img
                            :src="page.media.secondary"
                            :alt="page.secondary_alt"
                            loading="lazy"
                            decoding="async"
                            class="aspect-[3/4] w-full object-cover"
                        />
                    </div>
                </div>
            </div>
        </section>

        <!-- Teaching Modules -->
        <section class="section-pad border-y border-clay-sand/70 bg-clay-beige/50">
            <div class="container-editorial space-y-10">
                <h2 class="font-serif text-3xl font-semibold text-clay-charcoal sm:text-4xl">
                    {{ page.modules_title }}
                </h2>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="(mod, idx) in page.modules"
                        :key="idx"
                        class="card-clay p-7 text-start"
                    >
                        <span class="font-serif text-2xl font-semibold text-clay-terracotta">
                            0{{ idx + 1 }}
                        </span>
                        <h3 class="mt-2 font-serif text-2xl font-semibold text-clay-charcoal">
                            {{ mod.title }}
                        </h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-clay-muted">
                            {{ mod.description }}
                        </p>
                    </article>
                </div>

                <!-- Factual Integrity Note (No Invented Certifications) -->
                <div class="rounded-2xl border border-clay-sand bg-white/85 px-6 py-4 text-start text-xs leading-relaxed text-clay-brown sm:text-sm">
                    {{ page.integrity_note }}
                </div>
            </div>
        </section>

        <!-- Teaching CTA -->
        <section class="bg-clay-brown py-16 text-white sm:py-20">
            <div class="container-editorial flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                <div class="max-w-2xl space-y-3 text-start">
                    <h2 class="font-serif text-3xl font-semibold sm:text-4xl">
                        {{ page.cta_title }}
                    </h2>
                    <p class="text-base text-clay-sand/90">
                        {{ page.cta_body }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <BaseButton :href="`/${locale}/contact`" variant="primary">
                        {{ actions.inquire_teaching }}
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
