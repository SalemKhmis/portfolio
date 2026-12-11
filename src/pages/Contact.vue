<script setup>
import { reactive, ref } from 'vue';
import { usePortfolio } from '@/composables/usePortfolio';
import { siteConfig } from '@/data/siteConfig';
import SectionHeader from '@/components/UI/SectionHeader.vue';
import BaseButton from '@/components/UI/BaseButton.vue';
import InternationalBanner from '@/components/UI/InternationalBanner.vue';

const { locale, actions, contactChannels, contactPage } = usePortfolio();

const form = reactive({
    name: '',
    email: '',
    company: '',
    country: '',
    subject: '',
    message: '',
    website: '', // Honeypot
});

const errors = reactive({});
const processing = ref(false);
const successMessage = ref('');
const submitError = ref('');

function formatValidation(template, field, extra = {}) {
    const attr = contactPage.value.validation?.attributes?.[field] || field;
    let out = (template || '').replace(':attribute', attr);
    Object.entries(extra).forEach(([k, v]) => {
        out = out.replace(`:${k}`, String(v));
    });
    return out;
}

function validate() {
    Object.keys(errors).forEach((k) => delete errors[k]);
    const v = contactPage.value.validation || {};

    if (!form.name.trim() || form.name.trim().length < 2) {
        errors.name = !form.name.trim()
            ? formatValidation(v.required, 'name')
            : formatValidation(v.min?.string, 'name', { min: 2 });
    }
    if (!form.email.trim()) {
        errors.email = formatValidation(v.required, 'email');
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) {
        errors.email = formatValidation(v.email, 'email');
    }
    if (!form.country.trim() || form.country.trim().length < 2) {
        errors.country = !form.country.trim()
            ? formatValidation(v.required, 'country')
            : formatValidation(v.min?.string, 'country', { min: 2 });
    }
    if (!form.subject.trim() || form.subject.trim().length < 3) {
        errors.subject = !form.subject.trim()
            ? formatValidation(v.required, 'subject')
            : formatValidation(v.min?.string, 'subject', { min: 3 });
    }
    if (!form.message.trim() || form.message.trim().length < 10) {
        errors.message = !form.message.trim()
            ? formatValidation(v.required, 'message')
            : formatValidation(v.min?.string, 'message', { min: 10 });
    }

    return Object.keys(errors).length === 0;
}

function resetForm() {
    form.name = '';
    form.email = '';
    form.company = '';
    form.country = '';
    form.subject = '';
    form.message = '';
    form.website = '';
}

async function submit() {
    successMessage.value = '';
    submitError.value = '';

    if (!validate()) return;

    // Honeypot check against automated bots
    if (form.website.trim()) {
        successMessage.value = contactPage.value.form.success_message;
        resetForm();
        return;
    }

    processing.value = true;
    const { web3formsKey, formspreeEndpoint } = siteConfig.formDelivery;

    try {
        if (web3formsKey) {
            const response = await fetch('https://api.web3forms.com/submit', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({
                    access_key: web3formsKey,
                    name: form.name.trim(),
                    from_name: `${form.name.trim()} (Portfolio)`,
                    email: form.email.trim(),
                    replyto: form.email.trim(),
                    company: form.company.trim(),
                    country: form.country.trim(),
                    subject: `[Salem Khmis Portfolio] ${form.subject.trim()}`,
                    message: form.message.trim(),
                    locale: locale.value,
                }),
            });
            const result = await response.json();
            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Submission failed');
            }
        } else if (formspreeEndpoint) {
            const response = await fetch(formspreeEndpoint, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                body: JSON.stringify({
                    name: form.name.trim(),
                    email: form.email.trim(),
                    company: form.company.trim(),
                    country: form.country.trim(),
                    subject: form.subject.trim(),
                    message: form.message.trim(),
                    locale: locale.value,
                }),
            });
            if (!response.ok) {
                throw new Error('Submission failed');
            }
        } else {
            // Direct mailto fallback when no third-party form API key is configured
            const bodyLines = [
                `${contactPage.value.form.name}: ${form.name.trim()}`,
                `${contactPage.value.form.email}: ${form.email.trim()}`,
                form.company.trim() ? `${contactPage.value.form.company}: ${form.company.trim()}` : null,
                `${contactPage.value.form.country}: ${form.country.trim()}`,
                '',
                form.message.trim(),
            ]
                .filter((line) => line !== null)
                .join('\n');

            const mailtoUrl = `mailto:${encodeURIComponent(contactChannels.email)}?subject=${encodeURIComponent(`[Portfolio] ${form.subject.trim()}`)}&body=${encodeURIComponent(bodyLines)}`;
            window.location.href = mailtoUrl;
        }

        successMessage.value = contactPage.value.form.success_message;
        resetForm();
    } catch {
        submitError.value = contactChannels.email;
    } finally {
        processing.value = false;
    }
}
</script>

<template>
    <div>
        <section class="section-pad bg-clay-cream">
            <div class="container-editorial space-y-12">
                <SectionHeader
                    :eyebrow="contactPage.eyebrow"
                    :title="contactPage.title"
                    :subtitle="contactPage.subtitle"
                />

                <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
                    <!-- Contact Form -->
                    <div class="card-clay p-7 text-start sm:p-10 lg:col-span-7">
                        <h2 class="font-serif text-3xl font-semibold text-clay-charcoal">
                            {{ contactPage.form.heading }}
                        </h2>

                        <div
                            v-if="successMessage"
                            role="status"
                            class="mt-6 rounded-2xl border border-emerald-300 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-900"
                        >
                            {{ successMessage }}
                        </div>

                        <div
                            v-if="submitError"
                            role="alert"
                            class="mt-6 rounded-2xl border border-red-300 bg-red-50 px-5 py-4 text-sm font-medium text-red-900"
                        >
                            {{ contactChannels.email }}
                        </div>

                        <form class="mt-6 space-y-5" novalidate @submit.prevent="submit">
                            <div class="hidden" aria-hidden="true">
                                <label for="website">Website</label>
                                <input id="website" v-model="form.website" type="text" tabindex="-1" autocomplete="off" />
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="contact-name" class="block text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                        {{ contactPage.form.name }} *
                                    </label>
                                    <input
                                        id="contact-name"
                                        v-model="form.name"
                                        type="text"
                                        required
                                        :placeholder="contactPage.form.name_placeholder"
                                        class="mt-2 w-full rounded-xl border border-clay-sand bg-clay-cream/60 px-4 py-3 text-sm text-clay-charcoal placeholder:text-clay-muted/65 focus:border-clay-terracotta focus:bg-white focus:outline-none"
                                    />
                                    <p v-if="errors.name" class="mt-1.5 text-xs text-red-700">
                                        {{ errors.name }}
                                    </p>
                                </div>

                                <div>
                                    <label for="contact-email" class="block text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                        {{ contactPage.form.email }} *
                                    </label>
                                    <input
                                        id="contact-email"
                                        v-model="form.email"
                                        type="email"
                                        required
                                        :placeholder="contactPage.form.email_placeholder"
                                        class="mt-2 w-full rounded-xl border border-clay-sand bg-clay-cream/60 px-4 py-3 text-sm text-clay-charcoal placeholder:text-clay-muted/65 focus:border-clay-terracotta focus:bg-white focus:outline-none"
                                    />
                                    <p v-if="errors.email" class="mt-1.5 text-xs text-red-700">
                                        {{ errors.email }}
                                    </p>
                                </div>
                            </div>

                            <div class="grid gap-5 sm:grid-cols-2">
                                <div>
                                    <label for="contact-company" class="block text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                        {{ contactPage.form.company }}
                                    </label>
                                    <input
                                        id="contact-company"
                                        v-model="form.company"
                                        type="text"
                                        :placeholder="contactPage.form.company_placeholder"
                                        class="mt-2 w-full rounded-xl border border-clay-sand bg-clay-cream/60 px-4 py-3 text-sm text-clay-charcoal placeholder:text-clay-muted/65 focus:border-clay-terracotta focus:bg-white focus:outline-none"
                                    />
                                </div>

                                <div>
                                    <label for="contact-country" class="block text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                        {{ contactPage.form.country }} *
                                    </label>
                                    <input
                                        id="contact-country"
                                        v-model="form.country"
                                        type="text"
                                        required
                                        :placeholder="contactPage.form.country_placeholder"
                                        class="mt-2 w-full rounded-xl border border-clay-sand bg-clay-cream/60 px-4 py-3 text-sm text-clay-charcoal placeholder:text-clay-muted/65 focus:border-clay-terracotta focus:bg-white focus:outline-none"
                                    />
                                    <p v-if="errors.country" class="mt-1.5 text-xs text-red-700">
                                        {{ errors.country }}
                                    </p>
                                </div>
                            </div>

                            <div>
                                <label for="contact-subject" class="block text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                    {{ contactPage.form.subject }} *
                                </label>
                                <input
                                    id="contact-subject"
                                    v-model="form.subject"
                                    type="text"
                                    required
                                    :placeholder="contactPage.form.subject_placeholder"
                                    class="mt-2 w-full rounded-xl border border-clay-sand bg-clay-cream/60 px-4 py-3 text-sm text-clay-charcoal placeholder:text-clay-muted/65 focus:border-clay-terracotta focus:bg-white focus:outline-none"
                                />
                                <p v-if="errors.subject" class="mt-1.5 text-xs text-red-700">
                                    {{ errors.subject }}
                                </p>
                            </div>

                            <div>
                                <label for="contact-message" class="block text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                    {{ contactPage.form.message }} *
                                </label>
                                <textarea
                                    id="contact-message"
                                    v-model="form.message"
                                    rows="5"
                                    required
                                    :placeholder="contactPage.form.message_placeholder"
                                    class="mt-2 w-full rounded-xl border border-clay-sand bg-clay-cream/60 px-4 py-3 text-sm text-clay-charcoal placeholder:text-clay-muted/65 focus:border-clay-terracotta focus:bg-white focus:outline-none"
                                />
                                <p v-if="errors.message" class="mt-1.5 text-xs text-red-700">
                                    {{ errors.message }}
                                </p>
                            </div>

                            <BaseButton type="submit" variant="primary" :disabled="processing">
                                {{ processing ? contactPage.form.sending : contactPage.form.submit }}
                            </BaseButton>
                        </form>
                    </div>

                    <!-- Direct Channels & CV Download -->
                    <aside class="space-y-6 text-start lg:col-span-5">
                        <div class="card-clay space-y-6 p-7 sm:p-8">
                            <h2 class="font-serif text-3xl font-semibold text-clay-charcoal">
                                {{ contactPage.channels.heading }}
                            </h2>

                            <div class="space-y-4 text-sm">
                                <div class="rounded-2xl border border-clay-sand bg-clay-cream/70 p-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <span class="text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                            {{ contactPage.channels.email_label }}
                                        </span>
                                        <span
                                            v-if="contactChannels.email_is_placeholder"
                                            class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-semibold text-amber-900"
                                        >
                                            {{ contactPage.channels.placeholder_badge }}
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
                                            {{ contactPage.channels.whatsapp_label }}
                                        </span>
                                        <span
                                            v-if="contactChannels.whatsapp_is_placeholder"
                                            class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-semibold text-amber-900"
                                        >
                                            {{ contactPage.channels.placeholder_badge }}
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
                                            {{ contactPage.channels.linkedin_label }}
                                        </span>
                                        <span
                                            v-if="contactChannels.linkedin_is_placeholder"
                                            class="rounded-full bg-amber-100 px-2.5 py-0.5 text-[10px] font-semibold text-amber-900"
                                        >
                                            {{ contactPage.channels.placeholder_badge }}
                                        </span>
                                    </div>
                                    <a
                                        :href="contactChannels.linkedin_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="mt-1.5 inline-block font-medium text-clay-terracotta hover:underline"
                                    >
                                        {{ contactPage.channels.linkedin_cta }}
                                    </a>
                                </div>

                                <div class="rounded-2xl border border-clay-sand bg-clay-cream/70 p-4">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                        {{ contactPage.channels.instagram_label }}
                                    </span>
                                    <a
                                        :href="contactChannels.instagram_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        dir="ltr"
                                        class="mt-1.5 block font-medium text-clay-terracotta hover:underline"
                                    >
                                        {{ contactChannels.instagram_handle }}
                                    </a>
                                </div>

                                <div class="rounded-2xl border border-clay-sand bg-clay-cream/70 p-4">
                                    <span class="text-xs font-semibold uppercase tracking-wider text-clay-brown">
                                        {{ contactPage.channels.location_label }}
                                    </span>
                                    <p class="mt-1.5 font-medium text-clay-charcoal">
                                        {{ contactPage.channels.location_value }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-3xl border border-clay-brown/20 bg-clay-charcoal p-7 text-white shadow-sm sm:p-8">
                            <h3 class="font-serif text-2xl font-semibold">
                                {{ contactPage.channels.cv_heading }}
                            </h3>
                            <p class="mt-2 text-sm leading-relaxed text-clay-sand/90">
                                {{ contactPage.channels.cv_description }}
                            </p>
                            <p v-if="contactChannels.cv_is_placeholder" class="mt-2 text-xs text-clay-sand/70">
                                {{ contactPage.channels.cv_placeholder_note }}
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

        <InternationalBanner :data="contactPage.international" :show-cta="false" />
    </div>
</template>
