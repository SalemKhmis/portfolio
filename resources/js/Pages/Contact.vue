<script setup>
import { computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import AppLayout from '../Components/Layout/AppLayout.vue';
import SectionHeader from '../Components/UI/SectionHeader.vue';
import BaseButton from '../Components/UI/BaseButton.vue';
import InternationalBanner from '../Components/UI/InternationalBanner.vue';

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
const flashSuccess = computed(() => inertiaPage.props.flash?.success);

const form = useForm({
    name: '',
    email: '',
    company: '',
    country: '',
    subject: '',
    message: '',
    website: '', // Honeypot field (must remain empty)
});

function submit() {
    form.post(`/${locale.value}/contact`, {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
    });
}
</script>

<template>
    <AppLayout :seo="seo">
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-12">
                <SectionHeader
                    :eyebrow="page.eyebrow"
                    :title="page.title"
                    :subtitle="page.subtitle"
                />

                <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                    <!-- Contact Form -->
                    <div class="card-clay p-7 text-start sm:p-10 lg:col-span-7">
                        <h2 class="font-serif text-3xl font-semibold text-clay-charcoal">
                            {{ page.form.heading }}
                        </h2>

                        <div
                            v-if="flashSuccess"
                            role="status"
                            class="mt-6 rounded-2xl border border-emerald-300 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-900"
                        >
                            {{ flashSuccess }}
                        </div>

                        <form class="mt-6 space-y-5" @submit.prevent="submit">
                            <!-- Honeypot anti-spam -->
                            <div class="hidden" aria-hidden="true">
                                <label for="website">Website</label>
                                <input id="website" v-model="form.website" type="text" tabindex="-1" autocomplete="off" />
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="contact-name" class="block text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                        {{ page.form.name }} *
                                    </label>
                                    <input
                                        id="contact-name"
                                        v-model="form.name"
                                        type="text"
                                        required
                                        :placeholder="page.form.name_placeholder"
                                        class="mt-2 w-full rounded-xl border border-clay-sand bg-clay-cream/60 px-4 py-3 text-sm text-clay-charcoal placeholder:text-clay-muted/65 focus:border-clay-terracotta focus:bg-white focus:outline-none"
                                    />
                                    <p v-if="form.errors.name" class="mt-1.5 text-xs text-red-700">
                                        {{ form.errors.name }}
                                    </p>
                                </div>

                                <div>
                                    <label for="contact-email" class="block text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                        {{ page.form.email }} *
                                    </label>
                                    <input
                                        id="contact-email"
                                        v-model="form.email"
                                        type="email"
                                        required
                                        :placeholder="page.form.email_placeholder"
                                        class="mt-2 w-full rounded-xl border border-clay-sand bg-clay-cream/60 px-4 py-3 text-sm text-clay-charcoal placeholder:text-clay-muted/65 focus:border-clay-terracotta focus:bg-white focus:outline-none"
                                    />
                                    <p v-if="form.errors.email" class="mt-1.5 text-xs text-red-700">
                                        {{ form.errors.email }}
                                    </p>
                                </div>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="contact-company" class="block text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                        {{ page.form.company }}
                                    </label>
                                    <input
                                        id="contact-company"
                                        v-model="form.company"
                                        type="text"
                                        :placeholder="page.form.company_placeholder"
                                        class="mt-2 w-full rounded-xl border border-clay-sand bg-clay-cream/60 px-4 py-3 text-sm text-clay-charcoal placeholder:text-clay-muted/65 focus:border-clay-terracotta focus:bg-white focus:outline-none"
                                    />
                                    <p v-if="form.errors.company" class="mt-1.5 text-xs text-red-700">
                                        {{ form.errors.company }}
                                    </p>
                                </div>

                                <div>
                                    <label for="contact-country" class="block text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                        {{ page.form.country }} *
                                    </label>
                                    <input
                                        id="contact-country"
                                        v-model="form.country"
                                        type="text"
                                        required
                                        :placeholder="page.form.country_placeholder"
                                        class="mt-2 w-full rounded-xl border border-clay-sand bg-clay-cream/60 px-4 py-3 text-sm text-clay-charcoal placeholder:text-clay-muted/65 focus:border-clay-terracotta focus:bg-white focus:outline-none"
                                    />
                                    <p v-if="form.errors.country" class="mt-1.5 text-xs text-red-700">
                                        {{ form.errors.country }}
                                    </p>
                                </div>
                            </div>

                            <div>
                                <label for="contact-subject" class="block text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                    {{ page.form.subject }} *
                                </label>
                                <input
                                    id="contact-subject"
                                    v-model="form.subject"
                                    type="text"
                                    required
                                    :placeholder="page.form.subject_placeholder"
                                    class="mt-2 w-full rounded-xl border border-clay-sand bg-clay-cream/60 px-4 py-3 text-sm text-clay-charcoal placeholder:text-clay-muted/65 focus:border-clay-terracotta focus:bg-white focus:outline-none"
                                />
                                <p v-if="form.errors.subject" class="mt-1.5 text-xs text-red-700">
                                    {{ form.errors.subject }}
                                </p>
                            </div>

                            <div>
                                <label for="contact-message" class="block text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                    {{ page.form.message }} *
                                </label>
                                <textarea
                                    id="contact-message"
                                    v-model="form.message"
                                    rows="5"
                                    required
                                    :placeholder="page.form.message_placeholder"
                                    class="mt-2 w-full rounded-xl border border-clay-sand bg-clay-cream/60 px-4 py-3 text-sm text-clay-charcoal placeholder:text-clay-muted/65 focus:border-clay-terracotta focus:bg-white focus:outline-none"
                                />
                                <p v-if="form.errors.message" class="mt-1.5 text-xs text-red-700">
                                    {{ form.errors.message }}
                                </p>
                            </div>

                            <BaseButton type="submit" variant="primary" :disabled="form.processing">
                                {{ form.processing ? page.form.sending : page.form.submit }}
                            </BaseButton>
                        </form>
                    </div>

                    <!-- Direct Channels & CV Download -->
                    <aside class="space-y-6 text-start lg:col-span-5">
                        <div class="card-clay space-y-6 p-7 sm:p-8">
                            <h2 class="font-serif text-3xl font-semibold text-clay-charcoal">
                                {{ page.channels.heading }}
                            </h2>

                            <div class="space-y-4 text-sm">
                                <div class="rounded-2xl border border-clay-sand bg-clay-cream/70 p-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                            {{ page.channels.email_label }}
                                        </span>
                                        <span
                                            v-if="contactChannels.email_is_placeholder"
                                            class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-semibold text-amber-900"
                                        >
                                            {{ page.channels.placeholder_badge }}
                                        </span>
                                    </div>
                                    <a
                                        :href="`mailto:${contactChannels.email}`"
                                        class="mt-1.5 block break-all font-medium text-clay-terracotta hover:underline"
                                    >
                                        {{ contactChannels.email }}
                                    </a>
                                </div>

                                <div class="rounded-2xl border border-clay-sand bg-clay-cream/70 p-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                            {{ page.channels.whatsapp_label }}
                                        </span>
                                        <span
                                            v-if="contactChannels.whatsapp_is_placeholder"
                                            class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-semibold text-amber-900"
                                        >
                                            {{ page.channels.placeholder_badge }}
                                        </span>
                                    </div>
                                    <a
                                        :href="contactChannels.whatsapp_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        dir="ltr"
                                        class="mt-1.5 inline-block font-medium text-clay-terracotta hover:underline"
                                    >
                                        {{ contactChannels.whatsapp_display }}
                                    </a>
                                </div>

                                <div class="rounded-2xl border border-clay-sand bg-clay-cream/70 p-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                            {{ page.channels.linkedin_label }}
                                        </span>
                                        <span
                                            v-if="contactChannels.linkedin_is_placeholder"
                                            class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-semibold text-amber-900"
                                        >
                                            {{ page.channels.placeholder_badge }}
                                        </span>
                                    </div>
                                    <a
                                        :href="contactChannels.linkedin_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="mt-1.5 inline-block font-medium text-clay-terracotta hover:underline"
                                    >
                                        {{ page.channels.linkedin_cta }}
                                    </a>
                                </div>

                                <div class="rounded-2xl border border-clay-sand bg-clay-cream/70 p-4">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                        {{ page.channels.location_label }}
                                    </span>
                                    <p class="mt-1.5 font-medium text-clay-charcoal">
                                        {{ page.channels.location_value }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Prominent CV Card -->
                        <div class="rounded-3xl border border-clay-brown/20 bg-clay-charcoal p-7 text-white shadow-sm sm:p-8">
                            <h3 class="font-serif text-2xl font-semibold">
                                {{ page.channels.cv_heading }}
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-clay-sand/90">
                                {{ page.channels.cv_description }}
                            </p>
                            <p v-if="contactChannels.cv_is_placeholder" class="mt-2 text-xs text-clay-sand/70">
                                {{ page.channels.cv_placeholder_note }}
                            </p>
                            <div class="mt-5">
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
                    </aside>
                </div>
            </div>
        </section>

        <InternationalBanner :data="page.international" :show-cta="false" />
    </AppLayout>
</template>
