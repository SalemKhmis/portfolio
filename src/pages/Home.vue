<script setup>
import { ref } from 'vue';
import { usePortfolio } from '@/composables/usePortfolio';
import SectionHeader from '@/components/UI/SectionHeader.vue';
import BaseButton from '@/components/UI/BaseButton.vue';
import InternationalBanner from '@/components/UI/InternationalBanner.vue';
import GalleryGrid from '@/components/Portfolio/GalleryGrid.vue';
import LightboxModal from '@/components/Portfolio/LightboxModal.vue';
import ExperienceTimeline from '@/components/Sections/ExperienceTimeline.vue';

const { locale, actions, contactChannels, homePage } = usePortfolio();
const lightboxIndex = ref(null);
</script>

<template>
    <div>
        <!-- Hero Section -->
        <section class="relative flex min-h-[82vh] items-center overflow-hidden bg-clay-charcoal text-white">
            <img
                :src="homePage.hero.media.poster"
                :alt="homePage.hero.media_alt"
                class="absolute inset-0 h-full w-full object-cover opacity-35"
            />

            <div
                class="absolute inset-0 bg-gradient-to-r from-clay-charcoal via-clay-charcoal/85 to-clay-charcoal/55 rtl:bg-gradient-to-l"
                aria-hidden="true"
            />

            <div class="container-editorial relative z-10 py-16 sm:py-24">
                <div class="grid items-center gap-10 lg:grid-cols-12">
                    <div class="space-y-6 text-start lg:col-span-7">
                        <p class="text-xs font-semibold uppercase tracking-[0.25em] text-clay-sand">
                            {{ homePage.hero.eyebrow }}
                        </p>
                        <h1 class="font-serif text-5xl font-semibold leading-[1.08] tracking-tight text-white sm:text-6xl lg:text-7xl">
                            {{ homePage.hero.name }}
                        </h1>
                        <p class="font-serif text-2xl font-medium text-clay-sand sm:text-3xl">
                            {{ homePage.hero.title }}
                        </p>
                        <p class="max-w-2xl text-base leading-relaxed text-clay-cream/90 sm:text-lg">
                            {{ homePage.hero.subtitle }}
                        </p>

                        <div class="flex flex-wrap items-center gap-3.5 pt-3">
                            <BaseButton :href="`/${locale}/portfolio`" variant="primary">
                                {{ homePage.hero.primary_cta }}
                            </BaseButton>
                            <BaseButton :href="`/${locale}/contact`" variant="outline-light">
                                {{ homePage.hero.secondary_cta }}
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

                    <!-- Portrait Video Showcase of Salem at the Wheel -->
                    <div class="flex justify-center lg:col-span-5 lg:justify-end">
                        <div class="relative aspect-[9/16] w-full max-w-[300px] overflow-hidden rounded-3xl border border-white/15 bg-black/40 shadow-2xl sm:max-w-[330px]">
                            <video
                                autoplay
                                muted
                                loop
                                playsinline
                                preload="metadata"
                                :poster="homePage.hero.media.videoPoster"
                                :aria-label="homePage.hero.media_alt"
                                class="h-full w-full object-cover"
                            >
                                <source :src="homePage.hero.media.video" type="video/mp4" />
                            </video>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Experience Stats & Skills Snapshot -->
        <section v-reveal class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-14">
                <div class="grid gap-10 lg:grid-cols-12 lg:items-end">
                    <div class="lg:col-span-7">
                        <SectionHeader
                            :eyebrow="homePage.intro.eyebrow"
                            :title="homePage.intro.title"
                            :subtitle="homePage.intro.body"
                        />
                    </div>
                    <div class="flex lg:col-span-5 lg:justify-end">
                        <BaseButton :href="`/${locale}/experience`" variant="secondary">
                            {{ actions.view_experience }}
                        </BaseButton>
                    </div>
                </div>

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="(stat, idx) in homePage.intro.stats"
                        :key="idx"
                        class="card-clay p-7 text-start hover:-translate-y-0.5 hover:border-clay-terracotta/40"
                    >
                        <p class="font-serif text-4xl font-semibold text-clay-terracotta sm:text-5xl">
                            {{ stat.value }}
                        </p>
                        <p class="mt-2 text-sm font-medium text-clay-charcoal">
                            {{ stat.label }}
                        </p>
                    </div>
                </div>

                <div class="rounded-3xl border border-clay-sand bg-clay-beige/60 p-7 sm:p-10">
                    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-clay-terracotta">
                                {{ homePage.skillsMeta.eyebrow }}
                            </p>
                            <h3 class="mt-2 font-serif text-2xl font-semibold text-clay-charcoal sm:text-3xl">
                                {{ homePage.skillsMeta.title }}
                            </h3>
                        </div>
                        <BaseButton :href="`/${locale}/process`" variant="secondary">
                            {{ actions.view_process }}
                        </BaseButton>
                    </div>

                    <div class="mt-6 flex flex-wrap gap-2.5">
                        <span
                            v-for="(skill, idx) in homePage.skillsPreview"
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
        <section v-reveal class="section-pad border-y border-clay-sand/70 bg-clay-beige/45">
            <div class="container-editorial space-y-12">
                <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <SectionHeader
                        :eyebrow="homePage.featured.eyebrow"
                        :title="homePage.featured.title"
                        :subtitle="homePage.featured.subtitle"
                    />
                    <div>
                        <BaseButton :href="`/${locale}/portfolio`" variant="primary">
                            {{ homePage.featured.view_all }}
                        </BaseButton>
                    </div>
                </div>

                <GalleryGrid
                    :items="homePage.featuredWorks"
                    @select="(idx) => (lightboxIndex = idx)"
                />
            </div>
        </section>

        <!-- Compact Experience Summary -->
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-12">
                <SectionHeader
                    :eyebrow="homePage.experienceMeta.eyebrow"
                    :title="homePage.experienceMeta.title"
                    :subtitle="homePage.experienceMeta.subtitle"
                />
                <ExperienceTimeline :items="homePage.experienceSummary" compact />
            </div>
        </section>

        <!-- International Opportunities -->
        <InternationalBanner :data="homePage.international" />

        <!-- Closing CTA -->
        <section v-reveal class="bg-clay-brown py-16 text-white sm:py-20">
            <div class="container-editorial flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                <div class="max-w-2xl space-y-3 text-start">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-clay-sand">
                        {{ homePage.cta.eyebrow }}
                    </p>
                    <h2 class="font-serif text-3xl font-semibold leading-tight sm:text-4xl">
                        {{ homePage.cta.title }}
                    </h2>
                    <p class="text-base text-clay-sand/90">
                        {{ homePage.cta.body }}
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
            :items="homePage.featuredWorks"
            @close="lightboxIndex = null"
        />
    </div>
</template>
