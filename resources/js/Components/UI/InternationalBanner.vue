<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import BaseButton from './BaseButton.vue';

defineProps({
    data: {
        type: Object,
        required: true,
    },
    showCta: {
        type: Boolean,
        default: true,
    },
});

const page = usePage();
const locale = computed(() => page.props.locale || 'en');
const contactChannels = computed(() => page.props.contactChannels || {});
const site = computed(() => page.props.site || {});
</script>

<template>
    <section class="section-pad bg-clay-beige/70">
        <div class="container-editorial">
            <div class="overflow-hidden rounded-3xl border border-clay-sand bg-white/85 p-7 shadow-sm sm:p-10 lg:p-14">
                <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                    <div class="space-y-5 lg:col-span-7">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-clay-terracotta">
                            {{ data.eyebrow }}
                        </p>
                        <h2 class="font-serif text-3xl font-semibold leading-tight text-clay-charcoal sm:text-4xl">
                            {{ data.title }}
                        </h2>
                        <p class="text-base leading-relaxed text-clay-muted sm:text-lg">
                            {{ data.body }}
                        </p>

                        <!-- Honest Mobility / Visa Transparency Note -->
                        <div class="rounded-2xl border border-clay-sand bg-clay-cream/90 p-4 text-sm leading-relaxed text-clay-brown">
                            {{ data.visa_note }}
                        </div>

                        <div v-if="showCta" class="flex flex-wrap items-center gap-3 pt-2">
                            <BaseButton :href="`/${locale}/contact`" variant="primary">
                                {{ page.props.nav?.find((n) => n.key === 'contact')?.label || 'Contact' }}
                            </BaseButton>
                            <BaseButton
                                v-if="contactChannels.cv_path"
                                :href="contactChannels.cv_path"
                                :download="contactChannels.cv_filename"
                                variant="secondary"
                            >
                                {{ site.cvLabel }}
                            </BaseButton>
                        </div>
                    </div>

                    <div class="space-y-7 lg:col-span-5">
                        <!-- Target Countries -->
                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-clay-brown">
                                {{ data.targets_label }}
                            </h3>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <span
                                    v-for="country in data.countries || []"
                                    :key="country"
                                    class="rounded-full border border-clay-sand bg-clay-cream px-3.5 py-1.5 text-xs font-medium text-clay-charcoal"
                                >
                                    {{ country }}
                                </span>
                            </div>
                        </div>

                        <!-- Target Organizations -->
                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-clay-brown">
                                {{ data.opportunities_label }}
                            </h3>
                            <ul class="mt-3 space-y-2 text-sm text-clay-muted">
                                <li
                                    v-for="(org, idx) in data.opportunities || []"
                                    :key="idx"
                                    class="flex items-start gap-2.5"
                                >
                                    <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-clay-terracotta" />
                                    <span>{{ org }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
