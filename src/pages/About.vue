<script setup>
import { usePortfolio } from '@/composables/usePortfolio';
import SectionHeader from '@/components/UI/SectionHeader.vue';
import BaseButton from '@/components/UI/BaseButton.vue';

const { locale, actions, contactChannels, aboutPage } = usePortfolio();
</script>

<template>
    <div>
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial grid gap-12 lg:grid-cols-12 lg:items-center">
                <div class="space-y-6 text-start lg:col-span-7">
                    <SectionHeader
                        :eyebrow="aboutPage.eyebrow"
                        :title="aboutPage.title"
                        :subtitle="aboutPage.lead"
                    />

                    <dl class="grid gap-4 rounded-2xl border border-clay-sand bg-clay-beige/60 p-5 sm:grid-cols-3">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-clay-terracotta">
                                {{ aboutPage.profile.nationality_label }}
                            </dt>
                            <dd class="mt-1 font-serif text-xl font-semibold text-clay-charcoal">
                                {{ aboutPage.profile.nationality }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-clay-terracotta">
                                {{ aboutPage.profile.location_label }}
                            </dt>
                            <dd class="mt-1 font-serif text-xl font-semibold text-clay-charcoal">
                                {{ aboutPage.profile.location }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-clay-terracotta">
                                {{ aboutPage.profile.experience_title_label }}
                            </dt>
                            <dd class="mt-1 font-serif text-xl font-semibold text-clay-charcoal">
                                {{ aboutPage.profile.experience_years }}
                            </dd>
                        </div>
                    </dl>

                    <div class="flex flex-wrap gap-3 pt-2">
                        <BaseButton :href="`/${locale}/experience`" variant="primary">
                            {{ actions.view_experience }}
                        </BaseButton>
                        <BaseButton
                            v-if="contactChannels.cv_path"
                            :href="contactChannels.cv_path"
                            :download="contactChannels.cv_filename"
                            variant="secondary"
                        >
                            {{ actions.download_cv }}
                        </BaseButton>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="overflow-hidden rounded-3xl border border-clay-sand bg-clay-beige shadow-sm">
                        <img
                            :src="aboutPage.media.portrait"
                            :alt="aboutPage.portrait_alt"
                            loading="lazy"
                            decoding="async"
                            class="aspect-[4/5] w-full object-cover"
                        />
                    </div>
                </div>
            </div>
        </section>

        <section v-reveal class="section-pad border-y border-clay-sand/70 bg-clay-beige/45">
            <div class="container-editorial grid gap-12 lg:grid-cols-12 lg:items-center">
                <div class="order-2 lg:order-1 lg:col-span-5">
                    <div class="overflow-hidden rounded-3xl border border-clay-sand bg-white shadow-sm">
                        <img
                            :src="aboutPage.media.studio"
                            :alt="aboutPage.studio_alt"
                            loading="lazy"
                            decoding="async"
                            class="aspect-[4/3] w-full object-cover"
                        />
                    </div>
                </div>

                <div class="order-1 space-y-5 text-start lg:order-2 lg:col-span-7">
                    <h2 class="font-serif text-3xl font-semibold text-clay-charcoal sm:text-4xl">
                        {{ aboutPage.story_title }}
                    </h2>
                    <p
                        v-for="(paragraph, idx) in aboutPage.story_paragraphs"
                        :key="idx"
                        class="text-base leading-relaxed text-clay-muted sm:text-lg"
                    >
                        {{ paragraph }}
                    </p>
                </div>
            </div>
        </section>

        <section v-reveal class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-12">
                <h2 class="font-serif text-3xl font-semibold text-clay-charcoal sm:text-4xl">
                    {{ aboutPage.philosophy_title }}
                </h2>

                <div class="grid gap-6 md:grid-cols-2">
                    <article
                        v-for="(item, idx) in aboutPage.philosophy_items"
                        :key="idx"
                        class="card-clay p-7 text-start"
                    >
                        <span class="font-serif text-2xl font-semibold text-clay-terracotta">
                            0{{ idx + 1 }}
                        </span>
                        <h3 class="mt-2 font-serif text-2xl font-semibold text-clay-charcoal">
                            {{ item.title }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-clay-muted sm:text-base">
                            {{ item.text }}
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <section v-reveal class="section-pad border-t border-clay-sand/70 bg-clay-beige/60">
            <div class="container-editorial space-y-10">
                <SectionHeader
                    :eyebrow="aboutPage.skills.eyebrow"
                    :title="aboutPage.skills.title"
                    :subtitle="aboutPage.skills.subtitle"
                />

                <div class="grid gap-3.5 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="(skill, idx) in aboutPage.skills.items"
                        :key="idx"
                        class="flex items-center gap-3 rounded-2xl border border-clay-sand bg-white/85 px-5 py-4 text-start text-sm font-medium text-clay-charcoal"
                    >
                        <span class="h-2 w-2 shrink-0 rounded-full bg-clay-terracotta" />
                        <span>{{ skill }}</span>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
