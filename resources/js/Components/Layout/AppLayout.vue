<script setup>
import { watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Navbar from './Navbar.vue';
import Footer from './Footer.vue';
import SeoHead from '../SEO/SeoHead.vue';

defineProps({
    seo: {
        type: Object,
        default: null,
    },
});

const page = usePage();

watch(
    () => [page.props.locale, page.props.dir],
    ([locale, dir]) => {
        if (typeof document === 'undefined') return;
        if (locale) document.documentElement.setAttribute('lang', locale);
        if (dir) document.documentElement.setAttribute('dir', dir);
    },
    { immediate: true },
);
</script>

<template>
    <div class="flex min-h-screen flex-col bg-clay-cream text-clay-charcoal">
        <SeoHead v-if="seo" :seo="seo" />

        <Navbar />

        <main class="flex-1">
            <slot />
        </main>

        <Footer />
    </div>
</template>
