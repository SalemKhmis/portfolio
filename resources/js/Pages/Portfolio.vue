<script setup>
import { computed, ref } from 'vue';
import AppLayout from '../Components/Layout/AppLayout.vue';
import SectionHeader from '../Components/UI/SectionHeader.vue';
import CategoryFilter from '../Components/Portfolio/CategoryFilter.vue';
import GalleryGrid from '../Components/Portfolio/GalleryGrid.vue';
import LightboxModal from '../Components/Portfolio/LightboxModal.vue';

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

const selectedCategory = ref('all');
const lightboxIndex = ref(null);

const filteredItems = computed(() => {
    if (selectedCategory.value === 'all') {
        return props.page.items || [];
    }
    return (props.page.items || []).filter((item) => item.category === selectedCategory.value);
});

function selectCategory(cat) {
    selectedCategory.value = cat;
    lightboxIndex.value = null;
}
</script>

<template>
    <AppLayout :seo="seo">
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-10">
                <SectionHeader
                    :eyebrow="page.eyebrow"
                    :title="page.title"
                    :subtitle="page.subtitle"
                />

                <!-- Honest Stock Placeholder Notice -->
                <div class="rounded-2xl border border-clay-sand bg-clay-beige/75 px-5 py-3.5 text-start text-xs leading-relaxed text-clay-brown sm:text-sm">
                    {{ page.placeholderNote }}
                </div>

                <!-- Category Tabs -->
                <CategoryFilter
                    :categories="page.categories"
                    :model-value="selectedCategory"
                    @update:model-value="selectCategory"
                />

                <!-- Responsive Gallery -->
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
    </AppLayout>
</template>
