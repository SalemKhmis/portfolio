import { computed } from 'vue';
import { useRoute } from 'vue-router';
import en from '@/data/locales/en';
import fr from '@/data/locales/fr';
import ar from '@/data/locales/ar';
import { mediaManifest } from '@/data/mediaManifest';
import { siteConfig, supportedLocales } from '@/data/siteConfig';

const translations = { en, fr, ar };

const routeSlugMap = {
    'portfolio.home': '',
    'portfolio.about': '/about',
    'portfolio.experience': '/experience',
    'portfolio.work': '/portfolio',
    'portfolio.process': '/process',
    'portfolio.teaching': '/teaching',
    'portfolio.production': '/production',
    'portfolio.contact': '/contact',
};

function upsertMeta(attrName, attrValue, content) {
    if (typeof document === 'undefined' || !content) return;
    let el = document.head.querySelector(`meta[${attrName}="${attrValue}"]`);
    if (!el) {
        el = document.createElement('meta');
        el.setAttribute(attrName, attrValue);
        document.head.appendChild(el);
    }
    el.setAttribute('content', content);
}

function upsertLink(rel, href, extra = {}) {
    if (typeof document === 'undefined' || !href) return;
    const selector = extra.hreflang
        ? `link[rel="${rel}"][hreflang="${extra.hreflang}"]`
        : `link[rel="${rel}"]`;
    let el = document.head.querySelector(selector);
    if (!el) {
        el = document.createElement('link');
        el.setAttribute('rel', rel);
        Object.entries(extra).forEach(([k, v]) => el.setAttribute(k, v));
        document.head.appendChild(el);
    }
    el.setAttribute('href', href);
}

function upsertJsonLd(schema) {
    if (typeof document === 'undefined') return;
    let el = document.head.querySelector('script[data-schema="person"]');
    if (!el) {
        el = document.createElement('script');
        el.setAttribute('type', 'application/ld+json');
        el.setAttribute('data-schema', 'person');
        document.head.appendChild(el);
    }
    el.textContent = JSON.stringify(schema);
}

export function applySeoForRoute(localeCode, pageKey = 'home', routeName = 'portfolio.home') {
    const loc = supportedLocales.includes(localeCode) ? localeCode : siteConfig.defaultLocale;
    const dict = translations[loc];
    const localeMeta = siteConfig.locales[loc];
    const seoPage = dict.seo.pages[pageKey] || {};
    const title = seoPage.title || dict.seo.default_title;
    const description = seoPage.description || dict.seo.default_description;
    const slug = routeSlugMap[routeName] ?? '';
    const canonical = `${siteConfig.siteUrl}/${loc}${slug}`;
    const ogImage = `${siteConfig.siteUrl}${mediaManifest.hero.poster}`;

    if (typeof document !== 'undefined') {
        document.documentElement.setAttribute('lang', loc);
        document.documentElement.setAttribute('dir', localeMeta.dir);
        document.title = title;
    }

    upsertMeta('name', 'description', description);
    upsertMeta('name', 'keywords', dict.seo.keywords);
    upsertLink('canonical', canonical);

    supportedLocales.forEach((code) => {
        upsertLink('alternate', `${siteConfig.siteUrl}/${code}${slug}`, { hreflang: code });
    });
    upsertLink('alternate', `${siteConfig.siteUrl}/${siteConfig.defaultLocale}${slug}`, { hreflang: 'x-default' });

    upsertMeta('property', 'og:type', 'website');
    upsertMeta('property', 'og:site_name', dict.site.name);
    upsertMeta('property', 'og:title', title);
    upsertMeta('property', 'og:description', description);
    upsertMeta('property', 'og:url', canonical);
    upsertMeta('property', 'og:image', ogImage);
    upsertMeta('property', 'og:locale', localeMeta.ogLocale);

    upsertMeta('name', 'twitter:card', 'summary_large_image');
    upsertMeta('name', 'twitter:title', title);
    upsertMeta('name', 'twitter:description', description);
    upsertMeta('name', 'twitter:image', ogImage);

    upsertJsonLd({
        '@context': 'https://schema.org',
        '@type': 'Person',
        name: dict.profile.full_name,
        jobTitle: dict.profile.headline,
        nationality: dict.profile.nationality,
        address: {
            '@type': 'PostalAddress',
            addressCountry: 'TN',
            addressLocality: dict.profile.location,
        },
        knowsLanguage: ['Arabic', 'French', 'English'],
        knowsAbout: dict.skills.items,
        url: `${siteConfig.siteUrl}/${loc}`,
    });
}

export function usePortfolio() {
    const route = useRoute();

    const locale = computed(() => {
        const param = route.params.locale;
        return typeof param === 'string' && supportedLocales.includes(param) ? param : siteConfig.defaultLocale;
    });

    const dir = computed(() => siteConfig.locales[locale.value]?.dir || 'ltr');
    const isRtl = computed(() => dir.value === 'rtl');
    const dict = computed(() => translations[locale.value] || translations.en);
    const currentRouteName = computed(() => String(route.name || 'portfolio.home'));

    const locales = computed(() => {
        const slug = routeSlugMap[currentRouteName.value] ?? '';
        const query = route.fullPath.includes('?') ? '?' + route.fullPath.split('?')[1] : '';
        return Object.values(siteConfig.locales).map((meta) => ({
            ...meta,
            active: meta.code === locale.value,
            url: `/${meta.code}${slug}${query}`,
        }));
    });

    const nav = computed(() => [
        { key: 'home', route: 'portfolio.home', label: dict.value.nav.home, url: `/${locale.value}` },
        { key: 'about', route: 'portfolio.about', label: dict.value.nav.about, url: `/${locale.value}/about` },
        { key: 'experience', route: 'portfolio.experience', label: dict.value.nav.experience, url: `/${locale.value}/experience` },
        { key: 'work', route: 'portfolio.work', label: dict.value.nav.work, url: `/${locale.value}/portfolio` },
        { key: 'process', route: 'portfolio.process', label: dict.value.nav.process, url: `/${locale.value}/process` },
        { key: 'teaching', route: 'portfolio.teaching', label: dict.value.nav.teaching, url: `/${locale.value}/teaching` },
        { key: 'production', route: 'portfolio.production', label: dict.value.nav.production, url: `/${locale.value}/production` },
        { key: 'contact', route: 'portfolio.contact', label: dict.value.nav.contact, url: `/${locale.value}/contact` },
    ]);

    const site = computed(() => ({
        name: dict.value.site.name,
        tagline: dict.value.site.tagline,
        cvLabel: dict.value.actions.download_cv,
    }));

    const actions = computed(() => dict.value.actions);
    const footer = computed(() => dict.value.footer);
    const contactChannels = siteConfig.contact;

    const experiences = computed(() => [
        {
            id: 'maher-khmis-pottery',
            ...dict.value.experience.items.maher_khmis,
            image: mediaManifest.experience.maher_khmis,
            is_placeholder: mediaManifest.experience.is_placeholder,
        },
        {
            id: 'art-de-porterie',
            ...dict.value.experience.items.art_de_porterie,
            image: mediaManifest.experience.art_de_porterie,
            is_placeholder: mediaManifest.experience.is_placeholder,
        },
    ]);

    const portfolioItems = computed(() => {
        const itemCopy = dict.value.portfolio.items;
        const catLabels = dict.value.portfolio.categories;

        return mediaManifest.portfolioItems.map((item) => {
            const copy = itemCopy[item.id] || { title: item.id, description: '' };
            return {
                ...item,
                categoryLabel: catLabels[item.category] || item.category,
                title: copy.title,
                description: copy.description,
                alt: copy.alt || copy.title,
            };
        });
    });

    const portfolioCategories = computed(() => {
        const labels = dict.value.portfolio.categories;
        const keys = [
            'all',
            'wheel_throwing',
            'handmade_ceramics',
            'vases_decorative',
            'flower_pots',
            'ceramic_mugs',
            'custom_designs',
            'workshop_production',
        ];
        return keys.map((id) => ({
            id,
            label: labels[id],
            count:
                id === 'all'
                    ? portfolioItems.value.length
                    : portfolioItems.value.filter((i) => i.category === id).length,
        }));
    });

    const homePage = computed(() => ({
        hero: {
            ...dict.value.home.hero,
            media: mediaManifest.hero,
        },
        intro: dict.value.home.intro,
        featured: dict.value.home.featured,
        skillsMeta: {
            eyebrow: dict.value.skills.eyebrow,
            title: dict.value.skills.title,
            subtitle: dict.value.skills.subtitle,
        },
        skillsPreview: dict.value.skills.items.slice(0, 8),
        featuredWorks: portfolioItems.value.slice(0, 6),
        experienceMeta: dict.value.experience.page,
        experienceSummary: experiences.value,
        international: dict.value.international,
        cta: dict.value.home.cta,
    }));

    const aboutPage = computed(() => ({
        ...dict.value.about,
        profile: dict.value.profile,
        skills: dict.value.skills,
        media: mediaManifest.about,
    }));

    const experiencePage = computed(() => ({
        ...dict.value.experience.page,
        items: experiences.value,
        international: dict.value.international,
    }));

    const workPage = computed(() => ({
        ...dict.value.portfolio.page,
        categories: portfolioCategories.value,
        items: portfolioItems.value,
        placeholderNote: dict.value.portfolio.placeholder_note,
    }));

    const processPage = computed(() => {
        const stagesCopy = dict.value.process.stages;
        const stages = Object.entries(mediaManifest.processStages).map(([key, assets], idx) => {
            const copy = stagesCopy[key] || {};
            return {
                id: key,
                step: String(idx + 1).padStart(2, '0'),
                title: copy.title || key,
                summary: copy.summary || '',
                details: copy.details || '',
                alt: copy.alt || copy.title || key,
                image: assets.image,
                video: assets.video,
                is_placeholder: assets.is_placeholder,
            };
        });

        return {
            ...dict.value.process.page,
            stages,
            placeholderNote: dict.value.process.placeholder_note,
        };
    });

    const teachingPage = computed(() => ({
        ...dict.value.teaching,
        media: mediaManifest.teaching,
    }));

    const productionPage = computed(() => ({
        ...dict.value.production,
        media: mediaManifest.production,
    }));

    const contactPage = computed(() => ({
        ...dict.value.contact,
        validation: dict.value.validation,
        international: dict.value.international,
    }));

    return {
        locale,
        dir,
        isRtl,
        dict,
        currentRouteName,
        locales,
        nav,
        site,
        actions,
        footer,
        contactChannels,
        homePage,
        aboutPage,
        experiencePage,
        workPage,
        processPage,
        teachingPage,
        productionPage,
        contactPage,
    };
}
