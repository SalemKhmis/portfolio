<script setup>
import { usePortfolio } from '@/composables/usePortfolio';
import SectionHeader from '@/components/UI/SectionHeader.vue';
import BaseButton from '@/components/UI/BaseButton.vue';

const { locale, actions, contactChannels, teachingPage } = usePortfolio();
</script>

<template>
    <div>
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial grid gap-12 lg:grid-cols-12 lg:items-center">
                <div class="space-y-6 text-start lg:col-span-6">
                    <SectionHeader
                        :eyebrow="teachingPage.eyebrow"
                        :title="teachingPage.title"
                        :subtitle="teachingPage.subtitle"
                    />

                    <div class="space-y-2 rounded-2xl border border-clay-sand bg-clay-beige/65 p-5">
                        <h3 class="font-serif text-2xl font-semibold text-clay-charcoal">
                            {{ teachingPage.approach_title }}
                        </h3>
                        <p class="text-sm leading-relaxed text-clay-muted sm:text-base">
                            {{ teachingPage.approach_body }}
                        </p>
                    </div>

                    <div>
                        <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-clay-terracotta">
                            {{ teachingPage.audience_title }}
                        </h3>
                        <ul class="mt-3 grid gap-2 sm:grid-cols-2">
                            <li
                                v-for="(aud, idx) in teachingPage.audiences"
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
                            :src="teachingPage.media.primary"
                            :alt="teachingPage.primary_alt"
                            loading="lazy"
                            decoding="async"
                            class="aspect-[3/4] w-full object-cover"
                        />
                    </div>
                    <div class="overflow-hidden rounded-3xl border border-clay-sand bg-clay-beige sm:mt-8">
                        <img
                            :src="teachingPage.media.secondary"
                            :alt="teachingPage.secondary_alt"
                            loading="lazy"
                            decoding="async"
                            class="aspect-[3/4] w-full object-cover"
                        />
                    </div>
                </div>
            </div>
        </section>

        <section v-reveal class="section-pad border-y border-clay-sand/70 bg-clay-beige/50">
            <div class="container-editorial space-y-10">
                <h2 class="font-serif text-3xl font-semibold text-clay-charcoal sm:text-4xl">
                    {{ teachingPage.modules_title }}
                </h2>

                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <article
                        v-for="(mod, idx) in teachingPage.modules"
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

                <div class="rounded-2xl border border-clay-sand bg-white/85 px-6 py-4 text-start text-xs leading-relaxed text-clay-brown sm:text-sm">
                    {{ teachingPage.integrity_note }}
                </div>
            </div>
        </section>

        <section v-reveal class="bg-clay-brown py-16 text-white sm:py-20">
            <div class="container-editorial flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-center">
                <div class="max-w-2xl space-y-3 text-start">
                    <h2 class="font-serif text-3xl font-semibold sm:text-4xl">
                        {{ teachingPage.cta_title }}
                    </h2>
                    <p class="text-base text-clay-sand/90">
                        {{ teachingPage.cta_body }}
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
    </div>
</template>
