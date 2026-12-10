<script setup>
import { computed, ref } from 'vue';
import { usePortfolio } from '@/composables/usePortfolio';
import SectionHeader from '@/components/UI/SectionHeader.vue';
import CategoryFilter from '@/components/Portfolio/CategoryFilter.vue';
import GalleryGrid from '@/components/Portfolio/GalleryGrid.vue';
import LightboxModal from '@/components/Portfolio/LightboxModal.vue';

const { workPage } = usePortfolio();
const selectedCategory = ref('all');
const lightboxIndex = ref(null);

const filteredItems = computed(() => {
    const items = workPage.value.items || [];
    if (selectedCategory.value === 'all') {
        return items;
    }
    return items.filter((item) => item.category === selectedCategory.value);
});

function selectCategory(cat) {
    selectedCategory.value = cat;
    lightboxIndex.value = null;
}
</script>

<template>
    <div>
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-10">
                <SectionHeader
                    :eyebrow="workPage.eyebrow"
                    :title="workPage.title"
                    :subtitle="workPage.subtitle"
                />

                <div class="rounded-2xl border border-clay-sand bg-clay-beige/75 px-5 py-3.5 text-start text-xs leading-relaxed text-clay-brown sm:text-sm">
                    {{ workPage.placeholderNote }}
                </div>

                <CategoryFilter
                    :categories="workPage.categories"
                    :model-value="selectedCategory"
                    @update:model-value="selectCategory"
                />

                <GalleryGrid
                    :items="filteredItems"
                    @select="(idx) => (lightboxIndex = idx)"
                />
            </div>
        </section>

        <LightboxModal
            v-model:active-index="lightboxIndex"
            :items="filteredItems"
            @close="lightboxIndex = null"
        />
    </div>
</template>
