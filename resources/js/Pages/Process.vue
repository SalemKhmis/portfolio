<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AppLayout from '../Components/Layout/AppLayout.vue';
import SectionHeader from '../Components/UI/SectionHeader.vue';
import BaseButton from '../Components/UI/BaseButton.vue';
import ProcessStageCard from '../Components/Sections/ProcessStageCard.vue';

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
                    <div>
                        <BaseButton :href="`/${locale}/portfolio`" variant="secondary">
                            {{ actions.explore_work }}
                        </BaseButton>
                    </div>
                </div>

                <!-- Media Placeholder Notice -->
                <div class="rounded-2xl border border-clay-sand bg-clay-beige/75 px-5 py-3.5 text-start text-xs leading-relaxed text-clay-brown sm:text-sm">
                    {{ page.placeholderNote }}
                </div>

                <div class="space-y-8">
                    <ProcessStageCard
                        v-for="(stage, idx) in page.stages"
                        :key="stage.id"
                        :stage="stage"
                        :reversed="idx % 2 === 1"
                    />
                </div>
            </div>
        </section>
    </AppLayout>
</template>
