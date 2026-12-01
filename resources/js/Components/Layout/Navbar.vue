<script setup>
import { computed, ref, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import LanguageSwitcher from './LanguageSwitcher.vue';

const page = usePage();
const mobileOpen = ref(false);

const navItems = computed(() => page.props.nav || []);
const currentRoute = computed(() => page.props.currentRoute || 'portfolio.home');
const site = computed(() => page.props.site || {});
const contactChannels = computed(() => page.props.contactChannels || {});
const locale = computed(() => page.props.locale || 'en');

watch(
    () => page.url,
    () => {
        mobileOpen.value = false;
    },
);
</script>

<template>
    <header class="sticky top-0 z-40 border-b border-clay-sand/80 bg-clay-cream/92 backdrop-blur-md">
        <div class="container-editorial flex h-16 items-center justify-between gap-4 lg:h-20">
            <!-- Brand Identity -->
            <Link
                :href="`/${locale}`"
                class="group flex items-center gap-3 text-start focus:outline-none"
            >
                <span
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-clay-sand bg-clay-beige text-clay-terracotta transition-colors group-hover:border-clay-terracotta group-hover:bg-clay-terracotta group-hover:text-white"
                    aria-hidden="true"
                >
                    <!-- Minimalist Ceramic Vessel Mark -->
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M9 4h6m-5 0c0 2-1.5 3-2.5 4.8C6 11.4 6 15.2 7.8 18c.8 1.2 2.2 2 4.2 2s3.4-.8 4.2-2C18 15.2 18 11.4 16.5 8.8 15.5 7 14 6 14 4"
                        />
                    </svg>
                </span>
                <span class="min-w-0">
                    <span class="block font-serif text-xl font-semibold leading-tight text-clay-charcoal sm:text-2xl">
                        {{ site.name }}
                    </span>
                    <span class="hidden text-[11px] uppercase tracking-[0.14em] text-clay-muted sm:block">
                        {{ site.tagline }}
                    </span>
                </span>
            </Link>

            <!-- Desktop Navigation -->
            <nav class="hidden items-center gap-5 xl:gap-7 lg:flex" aria-label="Primary navigation">
                <Link
                    v-for="item in navItems"
                    :key="item.key"
                    :href="item.url"
                    class="relative py-1 text-sm font-medium transition-colors"
                    :class="
                        currentRoute === item.route
                            ? 'text-clay-terracotta'
                            : 'text-clay-charcoal/80 hover:text-clay-terracotta'
                    "
                >
                    {{ item.label }}
                    <span
                        v-if="currentRoute === item.route"
                        class="absolute inset-x-0 -bottom-0.5 h-0.5 rounded-full bg-clay-terracotta"
                    />
                </Link>
            </nav>

            <!-- Desktop Actions -->
            <div class="hidden items-center gap-3 lg:flex">
                <LanguageSwitcher variant="compact" />
                <a
                    v-if="contactChannels.cv_path"
                    :href="contactChannels.cv_path"
                    :download="contactChannels.cv_filename"
                    class="inline-flex items-center gap-1.5 rounded-full border border-clay-brown/30 bg-white/80 px-3.5 py-1.5 text-xs font-semibold text-clay-charcoal transition hover:border-clay-terracotta hover:text-clay-terracotta"
                >
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4-4m4 4l4-4M4 19h16" />
                    </svg>
                    <span>CV</span>
                </a>
            </div>

            <!-- Mobile Controls -->
            <div class="flex items-center gap-2 lg:hidden">
                <LanguageSwitcher variant="compact" />
                <button
                    type="button"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-clay-sand bg-white/80 text-clay-charcoal transition hover:border-clay-terracotta"
                    :aria-expanded="mobileOpen ? 'true' : 'false'"
                    aria-controls="mobile-nav-drawer"
                    aria-label="Toggle menu"
                    @click="mobileOpen = !mobileOpen"
                >
                    <svg v-if="!mobileOpen" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                    </svg>
                    <svg v-else class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6l-12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0 -translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-2"
        >
            <div
                v-if="mobileOpen"
                id="mobile-nav-drawer"
                class="border-t border-clay-sand bg-clay-cream px-5 pb-6 pt-4 lg:hidden"
            >
                <nav class="flex flex-col gap-1" aria-label="Mobile navigation">
                    <Link
                        v-for="item in navItems"
                        :key="item.key"
                        :href="item.url"
                        class="rounded-xl px-3.5 py-2.5 text-base font-medium transition-colors"
                        :class="
                            currentRoute === item.route
                                ? 'bg-clay-terracotta/10 text-clay-terracotta'
                                : 'text-clay-charcoal hover:bg-clay-beige'
                        "
                    >
                        {{ item.label }}
                    </Link>
                </nav>

                <div class="mt-5 flex flex-col gap-3 border-t border-clay-sand pt-4">
                    <LanguageSwitcher variant="full" />
                    <a
                        v-if="contactChannels.cv_path"
                        :href="contactChannels.cv_path"
                        :download="contactChannels.cv_filename"
                        class="inline-flex items-center justify-center gap-2 rounded-full bg-clay-terracotta px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-clay-terracotta-dark"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v11m0 0l-4-4m4 4l4-4M4 19h16" />
                        </svg>
                        <span>{{ site.cvLabel }}</span>
                    </a>
                </div>
            </div>
        </Transition>
    </header>
</template>
