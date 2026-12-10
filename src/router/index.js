import { createRouter, createWebHistory } from 'vue-router';
import { applySeoForRoute } from '@/composables/usePortfolio';
import { siteConfig, supportedLocales } from '@/data/siteConfig';

import Home from '@/pages/Home.vue';
import About from '@/pages/About.vue';
import Experience from '@/pages/Experience.vue';
import Portfolio from '@/pages/Portfolio.vue';
import Process from '@/pages/Process.vue';
import Teaching from '@/pages/Teaching.vue';
import Production from '@/pages/Production.vue';
import Contact from '@/pages/Contact.vue';

function getPreferredLocale() {
    if (typeof window !== 'undefined') {
        const saved = window.localStorage.getItem('salem_portfolio_locale');
        if (saved && supportedLocales.includes(saved)) {
            return saved;
        }
    }
    return siteConfig.defaultLocale;
}

const routes = [
    {
        path: '/',
        redirect: () => `/${getPreferredLocale()}`,
    },
    {
        path: '/:locale(en|fr|ar)',
        name: 'portfolio.home',
        component: Home,
        meta: { pageKey: 'home' },
    },
    {
        path: '/:locale(en|fr|ar)/about',
        name: 'portfolio.about',
        component: About,
        meta: { pageKey: 'about' },
    },
    {
        path: '/:locale(en|fr|ar)/experience',
        name: 'portfolio.experience',
        component: Experience,
        meta: { pageKey: 'experience' },
    },
    {
        path: '/:locale(en|fr|ar)/portfolio',
        name: 'portfolio.work',
        component: Portfolio,
        meta: { pageKey: 'work' },
    },
    {
        path: '/:locale(en|fr|ar)/process',
        name: 'portfolio.process',
        component: Process,
        meta: { pageKey: 'process' },
    },
    {
        path: '/:locale(en|fr|ar)/teaching',
        name: 'portfolio.teaching',
        component: Teaching,
        meta: { pageKey: 'teaching' },
    },
    {
        path: '/:locale(en|fr|ar)/production',
        name: 'portfolio.production',
        component: Production,
        meta: { pageKey: 'production' },
    },
    {
        path: '/:locale(en|fr|ar)/contact',
        name: 'portfolio.contact',
        component: Contact,
        meta: { pageKey: 'contact' },
    },
    {
        path: '/:pathMatch(.*)*',
        redirect: () => `/${getPreferredLocale()}`,
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior(to, from, savedPosition) {
        if (savedPosition) {
            return savedPosition;
        }
        return { top: 0, behavior: 'smooth' };
    },
});

router.afterEach((to) => {
    const loc = typeof to.params.locale === 'string' && supportedLocales.includes(to.params.locale)
        ? to.params.locale
        : siteConfig.defaultLocale;

    if (typeof window !== 'undefined') {
        window.localStorage.setItem('salem_portfolio_locale', loc);
    }

    const pageKey = to.meta?.pageKey || 'home';
    const routeName = String(to.name || 'portfolio.home');
    applySeoForRoute(loc, pageKey, routeName);
});

export default router;
