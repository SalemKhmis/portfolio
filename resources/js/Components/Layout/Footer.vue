<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import LanguageSwitcher from './LanguageSwitcher.vue';

const page = usePage();
const site = computed(() => page.props.site || {});
const navItems = computed(() => page.props.nav || []);
const footer = computed(() => page.props.footer || {});
const contactChannels = computed(() => page.props.contactChannels || {});
const year = new Date().getFullYear();
</script>

<template>
    <footer class="border-t border-clay-brown/30 bg-clay-charcoal text-clay-cream">
        <div class="container-editorial py-14 sm:py-16">
            <div class="grid gap-10 md:grid-cols-12">
                <!-- Brand & Bio -->
                <div class="space-y-4 md:col-span-5">
                    <div>
                        <p class="font-serif text-3xl font-semibold text-white">
                            {{ site.name }}
                        </p>
                        <p class="mt-1 text-xs uppercase tracking-[0.18em] text-clay-sand/80">
                            {{ site.tagline }}
                        </p>
                    </div>
                    <p class="max-w-md text-sm leading-relaxed text-clay-sand/85">
                        {{ footer.bio }}
                    </p>
                    <p class="text-xs font-medium text-clay-terracotta">
                        {{ footer.location_note }}
                    </p>
                    <div class="pt-2">
                        <LanguageSwitcher variant="dark" />
                    </div>
                </div>

                <!-- Navigation -->
                <div class="md:col-span-3">
                    <h2 class="text-xs font-semibold uppercase tracking-[0.18em] text-clay-sand/70">
                        {{ footer.navigation_title }}
                    </h2>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li v-for="item in navItems" :key="item.key">
                            <Link
                                :href="item.url"
                                class="text-clay-sand/90 transition hover:text-white"
                            >
                                {{ item.label }}
                            </Link>
                        </li>
                    </ul>
                </div>

                <!-- Opportunities & CV -->
                <div class="space-y-5 md:col-span-4">
                    <div>
                        <h2 class="text-xs font-semibold uppercase tracking-[0.18em] text-clay-sand/70">
                            {{ footer.opportunities_title }}
                        </h2>
                        <ul class="mt-4 space-y-2 text-sm text-clay-sand/90">
                            <li
                                v-for="(opp, index) in footer.opportunities_list || []"
                                :key="index"
                                class="flex items-start gap-2"
                            >
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-clay-terracotta" />
                                <span>{{ opp }}</span>
                            </li>
                        </ul>
                    </div>

                    <a
                        v-if="contactChannels.cv_path"
                        :href="contactChannels.cv_path"
                        :download="contactChannels.cv_filename"
                        class="inline-flex items-center gap-2 rounded-full border border-clay-sand/30 bg-white/5 px-5 py-2.5 text-sm font-semibold text-white transition hover:border-clay-terracotta hover:bg-clay-terracotta"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4-4m4 4l4-4M4 19h16" />
                        </svg>
                        <span>{{ site.cvLabel }}</span>
                    </a>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-start justify-between gap-4 border-t border-white/10 pt-6 text-xs text-clay-sand/65 sm:flex-row sm:items-center">
                <p>© {{ year }} {{ footer.copyright }}</p>
                <p v-if="contactChannels.email">{{ contactChannels.email }}</p>
            </div>
        </div>
    </footer>
</template>
