<script setup>
import Navbar from '@/components/Layout/Navbar.vue';
import Footer from '@/components/Layout/Footer.vue';
</script>

<template>
    <div class="flex min-h-screen flex-col bg-clay-cream text-clay-charcoal">
        <Navbar />

        <main class="flex-1">
            <RouterView v-slot="{ Component }">
                <Transition name="page-fade" mode="out-in">
                    <component :is="Component" />
                </Transition>
            </RouterView>
        </main>

        <Footer />
    </div>
</template>
