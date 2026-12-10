<script setup>
import { usePortfolio } from '@/composables/usePortfolio';
import SectionHeader from '@/components/UI/SectionHeader.vue';
import BaseButton from '@/components/UI/BaseButton.vue';
import InternationalBanner from '@/components/UI/InternationalBanner.vue';
import ExperienceTimeline from '@/components/Sections/ExperienceTimeline.vue';

const { locale, actions, contactChannels, experiencePage } = usePortfolio();
</script>

<template>
    <div>
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-12">
                <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <SectionHeader
                        :eyebrow="experiencePage.eyebrow"
                        :title="experiencePage.title"
                        :subtitle="experiencePage.subtitle"
                    />
                    <div class="flex flex-wrap gap-3">
                        <BaseButton :href="`/${locale}/production`" variant="secondary">
                            {{ actions.inquire_production }}
                        </BaseButton>
                        <BaseButton
                            v-if="contactChannels.cv_path"
                            :href="contactChannels.cv_path"
                            :download="contactChannels.cv_filename"
                            variant="primary"
                        >
                            {{ actions.download_cv }}
                        </BaseButton>
                    </div>
                </div>

                <ExperienceTimeline :items="experiencePage.items" />
            </div>
        </section>

        <InternationalBanner :data="experiencePage.international" />
    </div>
</template>
