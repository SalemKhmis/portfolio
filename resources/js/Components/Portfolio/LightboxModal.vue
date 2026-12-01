<script setup>
import { computed, onBeforeUnmount, onMounted, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    items: {
        type: Array,
        required: true,
    },
    activeIndex: {
        type: Number,
        default: null,
    },
});

const emit = defineEmits(['close', 'update:activeIndex']);

const page = usePage();
const actions = computed(() => page.props.actions || {});
const isRtl = computed(() => page.props.dir === 'rtl');

const currentItem = computed(() => {
    if (props.activeIndex === null || props.activeIndex < 0 || props.activeIndex >= props.items.length) {
        return null;
    }
    return props.items[props.activeIndex];
});

function prev() {
    if (!props.items.length || props.activeIndex === null) return;
    const nextIndex = (props.activeIndex - 1 + props.items.length) % props.items.length;
    emit('update:activeIndex', nextIndex);
}

function next() {
    if (!props.items.length || props.activeIndex === null) return;
    const nextIndex = (props.activeIndex + 1) % props.items.length;
    emit('update:activeIndex', nextIndex);
}

function onKeydown(e) {
    if (!currentItem.value) return;
    if (e.key === 'Escape') {
        emit('close');
    } else if (e.key === 'ArrowRight') {
        isRtl.value ? prev() : next();
    } else if (e.key === 'ArrowLeft') {
        isRtl.value ? next() : prev();
    }
}

watch(
    currentItem,
    (val) => {
        if (typeof document === 'undefined') return;
        document.body.style.overflow = val ? 'hidden' : '';
    },
    { immediate: true },
);

onMounted(() => window.addEventListener('keydown', onKeydown));
onBeforeUnmount(() => {
    window.removeEventListener('keydown', onKeydown);
    if (typeof document !== 'undefined') {
        document.body.style.overflow = '';
    }
});
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="currentItem"
                class="fixed inset-0 z-50 flex items-center justify-center bg-clay-charcoal/90 p-4 backdrop-blur-sm sm:p-8"
                role="dialog"
                aria-modal="true"
                :aria-label="currentItem.title"
                @click.self="emit('close')"
            >
                <div class="relative flex max-h-[92vh] w-full max-w-5xl flex-col overflow-hidden rounded-3xl bg-clay-cream shadow-2xl">
                    <!-- Top Bar -->
                    <div class="flex items-center justify-between border-b border-clay-sand px-5 py-3.5 sm:px-7">
                        <div class="flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.18em] text-clay-terracotta">
                            <span>{{ currentItem.categoryLabel }}</span>
                            <span class="text-clay-sand">·</span>
                            <span class="text-clay-muted">{{ activeIndex + 1 }} / {{ items.length }}</span>
                        </div>

                        <button
                            type="button"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-clay-sand bg-white text-clay-charcoal transition hover:border-clay-terracotta hover:text-clay-terracotta"
                            :aria-label="actions.close || 'Close'"
                            @click="emit('close')"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6l-12 12" />
                            </svg>
                        </button>
                    </div>

                    <!-- Image Stage -->
                    <div class="relative flex flex-1 items-center justify-center overflow-hidden bg-clay-charcoal/95 p-3 sm:p-6">
                        <img
                            :src="currentItem.image"
                            :alt="currentItem.alt || currentItem.title"
                            class="max-h-[60vh] w-auto rounded-xl object-contain"
                        />

                        <!-- Prev / Next Controls -->
                        <button
                            v-if="items.length > 1"
                            type="button"
                            class="absolute start-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-clay-charcoal shadow-lg transition hover:bg-clay-terracotta hover:text-white sm:start-5"
                            :aria-label="actions.previous || 'Previous'"
                            @click="prev"
                        >
                            <svg class="h-5 w-5 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 18l-6-6 6-6" />
                            </svg>
                        </button>

                        <button
                            v-if="items.length > 1"
                            type="button"
                            class="absolute end-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-clay-charcoal shadow-lg transition hover:bg-clay-terracotta hover:text-white sm:end-5"
                            :aria-label="actions.next || 'Next'"
                            @click="next"
                        >
                            <svg class="h-5 w-5 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 18l6-6-6-6" />
                            </svg>
                        </button>
                    </div>

                    <!-- Caption -->
                    <div class="border-t border-clay-sand bg-clay-cream px-5 py-4 text-start sm:px-7 sm:py-5">
                        <h3 class="font-serif text-2xl font-semibold text-clay-charcoal">
                            {{ currentItem.title }}
                        </h3>
                        <p class="mt-1 text-sm leading-relaxed text-clay-muted sm:text-base">
                            {{ currentItem.description }}
                        </p>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
