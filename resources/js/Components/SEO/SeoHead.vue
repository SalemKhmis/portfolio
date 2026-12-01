<script setup>
import { computed } from 'vue';
import { Head, usePage } from '@inertiajs/vue3';

const props = defineProps({
    seo: {
        type: Object,
        required: true,
    },
});

const page = usePage();
const ogLocale = computed(() => page.props.ogLocale || 'en_US');
</script>

<template>
    <Head :title="seo.title">
        <meta head-key="description" name="description" :content="seo.description" />
        <meta head-key="keywords" name="keywords" :content="seo.keywords" />
        <link head-key="canonical" rel="canonical" :href="seo.canonical" />

        <link
            v-for="(href, code) in seo.alternates"
            :key="code"
            :head-key="`alternate-${code}`"
            rel="alternate"
            :hreflang="code"
            :href="href"
        />
        <link head-key="alternate-x-default" rel="alternate" hreflang="x-default" :href="seo.xDefault" />

        <meta head-key="og:type" property="og:type" :content="seo.ogType || 'website'" />
        <meta head-key="og:site_name" property="og:site_name" :content="seo.siteName" />
        <meta head-key="og:title" property="og:title" :content="seo.title" />
        <meta head-key="og:description" property="og:description" :content="seo.description" />
        <meta head-key="og:url" property="og:url" :content="seo.canonical" />
        <meta head-key="og:image" property="og:image" :content="seo.ogImage" />
        <meta head-key="og:locale" property="og:locale" :content="ogLocale" />

        <meta head-key="twitter:card" name="twitter:card" content="summary_large_image" />
        <meta head-key="twitter:title" name="twitter:title" :content="seo.title" />
        <meta head-key="twitter:description" name="twitter:description" :content="seo.description" />
        <meta head-key="twitter:image" name="twitter:image" :content="seo.ogImage" />
    </Head>
</template>
