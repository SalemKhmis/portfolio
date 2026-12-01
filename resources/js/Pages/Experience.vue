<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppLayout from '../Components/Layout/AppLayout.vue';
import SectionHeader from '../Components/UI/SectionHeader.vue';
import BaseButton from '../Components/UI/BaseButton.vue';
import InternationalBanner from '../Components/UI/InternationalBanner.vue';
import ExperienceTimeline from '../Components/Sections/ExperienceTimeline.vue';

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
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-12">
                <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <SectionHeader
                        :eyebrow="page.eyebrow"
                        :title="page.title"
                        :subtitle="page.subtitle"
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

                <ExperienceTimeline :items="page.items" />
            </div>
        </section>

        <InternationalBanner :data="page.international" />
    </AppLayout>
</template>
