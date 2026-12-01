<script setup>
import { computed, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppLayout from '../Components/Layout/AppLayout.vue';
import SectionHeader from '../Components/UI/SectionHeader.vue';
import BaseButton from '../Components/UI/BaseButton.vue';
import InternationalBanner from '../Components/UI/InternationalBanner.vue';
import GalleryGrid from '../Components/Portfolio/GalleryGrid.vue';
import LightboxModal from '../Components/Portfolio/LightboxModal.vue';
import ExperienceTimeline from '../Components/Sections/ExperienceTimeline.vue';

const props = defineProps({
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
const lightboxIndex = ref(null);
</script>

<template>
    <AppLayout :seo="seo">
        <!-- Hero Section -->
        <section class="relative flex min-h-[82vh] items-center overflow-hidden bg-clay-charcoal text-white">
            <video
                autoplay
                muted
                loop
                playsinline
                preload="metadata"
                :poster="page.hero.media.poster"
                :aria-label="page.hero.media_alt"
                class="absolute inset-0 h-full w-full object-cover opacity-55"
            >
                <source :src="page.hero.media.video" type="video/webm" />
            </video>

            <!-- Warm Editorial Gradient Overlay -->
            <div
                class="absolute inset-0 bg-gradient-to-t from-clay-charcoal via-clay-charcoal/65 to-clay-charcoal/45"
                aria-hidden="true"
            />

            <div class="container-editorial relative z-10 py-20 sm:py-28">
                <div class="max-w-3xl space-y-6 text-start">
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-clay-sand">
                        {{ page.hero.eyebrow }}
                    </p>
                    <h1 class="font-serif text-5xl font-semibold leading-[1.08] tracking-tight text-white sm:text-6xl lg:text-7xl">
                        {{ page.hero.name }}
                    </h1>
                    <p class="font-serif text-2xl font-medium text-clay-sand sm:text-3xl">
                        {{ page.hero.title }}
                    </p>
                    <p class="max-w-2xl text-base leading-relaxed text-clay-cream/90 sm:text-lg">
                        {{ page.hero.subtitle }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-3">
                        <BaseButton :href="`/${locale}/portfolio`" variant="primary">
                            {{ page.hero.primary_cta }}
                        </BaseButton>
                        <BaseButton :href="`/${locale}/contact`" variant="outline-light">
                            {{ page.hero.secondary_cta }}
                        </BaseButton>
                        <a
                            v-if="contactChannels.cv_path"
                            :href="contactChannels.cv_path"
                            :download="contactChannels.cv_filename"
                            class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-clay-sand underline decoration-clay-sand/40 underline-offset-4 transition hover:text-white"
                        >
                            <span>{{ actions.download_cv }}</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Experience Stats & Skills Snapshot -->
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-14">
                <div class="grid gap-10 lg:grid-cols-12 lg:items-end">
                    <div class="lg:col-span-7">
                        <SectionHeader
                            :eyebrow="page.intro.eyebrow"
                            :title="page.intro.title"
                            :subtitle="page.intro.body"
                        />
                    </div>
                    <div class="flex lg:col-span-5 lg:justify-end">
                        <BaseButton :href="`/${locale}/experience`" variant="secondary">
                            {{ actions.view_experience }}
                        </BaseButton>
                    </div>
                </div>

                <!-- Key Metrics -->
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="(stat, idx) in page.intro.stats"
                        :key="idx"
                        class="card-clay p-7 text-start"
                    >
                        <p class="font-serif text-4xl font-semibold text-clay-terracotta sm:text-5xl">
                            {{ stat.value }}
                        </p>
                        <p class="mt-2 text-sm font-medium text-clay-charcoal">
                            {{ stat.label }}
                        </p>
                    </div>
                </div>

                <!-- Skills Preview -->
                <div class="rounded-3xl border border-clay-sand bg-clay-beige/60 p-7 sm:p-10">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-clay-terracotta">
                                {{ page.skillsMeta.eyebrow }}
                            </p>
                            <h3 class="mt-2 font-serif text-2xl font-semibold text-clay-charcoal sm:text-3xl">
                                {{ page.skillsMeta.title }}
                            </h3>
                        </div>
                        <BaseButton :href="`/${locale}/process`" variant="secondary">
                            {{ actions.view_process }}
                        </BaseButton>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-2.5">
                        <span
                            v-for="(skill, idx) in page.skillsPreview"
                            :key="idx"
                            class="rounded-full border border-clay-sand bg-white/90 px-4 py-2 text-xs font-medium text-clay-charcoal sm:text-sm"
                        >
                            {{ skill }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Selected Ceramic Works -->
        <section class="section-pad border-y border-clay-sand/70 bg-clay-beige/45">
            <div class="container-editorial space-y-12">
                <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <SectionHeader
                        :eyebrow="page.featured.eyebrow"
                        :title="page.featured.title"
                        :subtitle="page.featured.subtitle"
                    />
                    <div>
                        <BaseButton :href="`/${locale}/portfolio`" variant="primary">
                            {{ page.featured.view_all }}
                        </BaseButton>
                    </div>
                </div>

                <GalleryGrid
                    :items="page.featuredWorks"
                    @select="(idx) => (lightboxIndex = idx)"
                />
            </div>
        </section>

        <!-- Compact Experience Summary -->
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-12">
                <SectionHeader
                    :eyebrow="page.experienceMeta.eyebrow"
                    :title="page.experienceMeta.title"
                    :subtitle="page.experienceMeta.subtitle"
                />
                <ExperienceTimeline :items="page.experienceSummary" compact />
            </div>
        </section>

        <!-- International Opportunities -->
        <InternationalBanner :data="page.international" />

        <!-- Closing CTA -->
        <section class="bg-clay-brown py-16 text-white sm:py-20">
            <div class="container-editorial flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                <div class="max-w-2xl space-y-3 text-start">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-clay-sand">
                        {{ page.cta.eyebrow }}
                    </p>
                    <h2 class="font-serif text-3xl font-semibold leading-tight sm:text-4xl">
                        {{ page.cta.title }}
                    </h2>
                    <p class="text-base text-clay-sand/90">
                        {{ page.cta.body }}
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <BaseButton :href="`/${locale}/contact`" variant="primary">
                        {{ actions.contact_me }}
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

        <LightboxModal
            v-model:active-index="lightboxIndex"
            :items="page.featuredWorks"
            @close="lightboxIndex = null"
        />
    </AppLayout>
</template>
