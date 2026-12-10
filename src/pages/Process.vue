<script setup>
import { usePortfolio } from '@/composables/usePortfolio';
import SectionHeader from '@/components/UI/SectionHeader.vue';
import BaseButton from '@/components/UI/BaseButton.vue';
import ProcessStageCard from '@/components/Sections/ProcessStageCard.vue';

const { locale, actions, processPage } = usePortfolio();

function scrollToStage(id) {
    const el = document.getElementById(`stage-${id}`);
    if (el) {
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}
</script>

<template>
    <div>
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-10">
                <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <SectionHeader
                        :eyebrow="processPage.eyebrow"
                        :title="processPage.title"
                        :subtitle="processPage.subtitle"
                    />
                    <div>
                        <BaseButton :href="`/${locale}/portfolio`" variant="secondary">
                            {{ actions.explore_work }}
                        </BaseButton>
                    </div>
                </div>

                <div class="rounded-2xl border border-clay-sand bg-clay-beige/75 px-5 py-3.5 text-start text-xs leading-relaxed text-clay-brown sm:text-sm">
                    {{ processPage.placeholderNote }}
                </div>

                <!-- Interactive Stage Jump Navigation -->
                <div class="flex flex-wrap gap-2">
                    <button
                        v-for="stage in processPage.stages"
                        :key="stage.id"
                        type="button"
                        class="inline-flex items-center gap-2 rounded-full border border-clay-sand bg-white/85 px-4 py-2 text-xs font-semibold text-clay-charcoal transition hover:border-clay-terracotta hover:text-clay-terracotta"
                        @click="scrollToStage(stage.id)"
                    >
                        <span class="text-clay-terracotta">{{ stage.step }}</span>
                        <span>{{ stage.title }}</span>
                    </button>
                </div>

                <div class="space-y-8">
                    <div
                        v-for="(stage, idx) in processPage.stages"
                        :id="`stage-${stage.id}`"
                        :key="stage.id"
                    >
                        <ProcessStageCard
                            :stage="stage"
                            :reversed="idx % 2 === 1"
                        />
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>
