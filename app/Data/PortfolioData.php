<?php

namespace App\Data;

/**
 * Static portfolio data provider backed by localized language files and
 * centralized media references (zero database dependency).
 */
class PortfolioData
{
    public static function seo(string $pageKey, string $routeName, string $locale): array
    {
        $locales = array_keys(config('portfolio.locales', []));
        $alternates = [];
        foreach ($locales as $code) {
            $alternates[$code] = route($routeName, ['locale' => $code]);
        }

        $seoPage = __("portfolio.seo.pages.{$pageKey}");
        $heroMedia = MediaManifest::hero();

        return [
            'title' => $seoPage['title'] ?? __('portfolio.seo.default_title'),
            'description' => $seoPage['description'] ?? __('portfolio.seo.default_description'),
            'keywords' => __('portfolio.seo.keywords'),
            'canonical' => $alternates[$locale] ?? url()->current(),
            'alternates' => $alternates,
            'xDefault' => $alternates[config('portfolio.default_locale', 'en')] ?? url('/en'),
            'ogImage' => url($heroMedia['poster']),
            'ogType' => 'website',
            'siteName' => __('portfolio.site.name'),
            'schema' => self::personSchema($locale),
        ];
    }

    public static function personSchema(string $locale): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => __('portfolio.profile.full_name'),
            'jobTitle' => __('portfolio.profile.headline'),
            'nationality' => __('portfolio.profile.nationality'),
            'address' => [
                '@type' => 'PostalAddress',
                'addressCountry' => 'TN',
                'addressLocality' => __('portfolio.profile.location'),
            ],
            'knowsLanguage' => ['Arabic', 'French', 'English'],
            'knowsAbout' => array_values(__('portfolio.skills.items')),
            'url' => route('portfolio.home', ['locale' => $locale]),
        ];
    }

    public static function home(): array
    {
        $heroMedia = MediaManifest::hero();
        $portfolio = self::portfolioItems();

        return [
            'hero' => [
                ...__('portfolio.home.hero'),
                'media' => $heroMedia,
            ],
            'intro' => __('portfolio.home.intro'),
            'featured' => __('portfolio.home.featured'),
            'skillsMeta' => [
                'eyebrow' => __('portfolio.skills.eyebrow'),
                'title' => __('portfolio.skills.title'),
                'subtitle' => __('portfolio.skills.subtitle'),
            ],
            'skillsPreview' => array_slice(__('portfolio.skills.items'), 0, 8),
            'featuredWorks' => array_slice($portfolio, 0, 6),
            'experienceMeta' => __('portfolio.experience.page'),
            'experienceSummary' => self::experiences(),
            'international' => [
                ...__('portfolio.international'),
                'countries' => __('portfolio.international.countries'),
            ],
            'cta' => __('portfolio.home.cta'),
        ];
    }

    public static function about(): array
    {
        return [
            ...__('portfolio.about'),
            'profile' => __('portfolio.profile'),
            'skills' => __('portfolio.skills'),
            'media' => MediaManifest::about(),
        ];
    }

    public static function experiences(): array
    {
        $expMedia = MediaManifest::experience();

        return [
            [
                'id' => 'maher-khmis-pottery',
                ...__('portfolio.experience.items.maher_khmis'),
                'image' => $expMedia['maher_khmis'],
                'is_placeholder' => $expMedia['is_placeholder'],
            ],
            [
                'id' => 'art-de-porterie',
                ...__('portfolio.experience.items.art_de_porterie'),
                'image' => $expMedia['art_de_porterie'],
                'is_placeholder' => $expMedia['is_placeholder'],
            ],
        ];
    }

    public static function experiencePage(): array
    {
        return [
            ...__('portfolio.experience.page'),
            'items' => self::experiences(),
            'international' => __('portfolio.international'),
        ];
    }

    public static function portfolioCategories(): array
    {
        $labels = __('portfolio.portfolio.categories');
        $categories = [
            ['id' => 'all', 'label' => $labels['all']],
        ];

        foreach (['wheel_throwing', 'handmade_ceramics', 'vases_decorative', 'flower_pots', 'ceramic_mugs', 'custom_designs', 'workshop_production'] as $key) {
            $categories[] = [
                'id' => $key,
                'label' => $labels[$key],
            ];
        }

        return $categories;
    }

    public static function portfolioItems(): array
    {
        $translations = __('portfolio.portfolio.items');
        $categoryLabels = __('portfolio.portfolio.categories');

        return array_map(function (array $item) use ($translations, $categoryLabels) {
            $copy = $translations[$item['id']] ?? ['title' => $item['id'], 'description' => ''];

            return [
                'id' => $item['id'],
                'category' => $item['category'],
                'categoryLabel' => $categoryLabels[$item['category']] ?? $item['category'],
                'image' => $item['image'],
                'is_placeholder' => $item['is_placeholder'],
                'title' => $copy['title'],
                'description' => $copy['description'],
                'alt' => $copy['alt'] ?? $copy['title'],
            ];
        }, MediaManifest::portfolioItems());
    }

    public static function portfolioPage(): array
    {
        return [
            ...__('portfolio.portfolio.page'),
            'categories' => self::portfolioCategories(),
            'items' => self::portfolioItems(),
            'placeholderNote' => __('portfolio.portfolio.placeholder_note'),
        ];
    }

    public static function processPage(): array
    {
        $media = MediaManifest::processStages();
        $stageCopy = __('portfolio.process.stages');
        $stages = [];

        $order = 1;
        foreach ($media as $key => $assets) {
            $copy = $stageCopy[$key] ?? [];
            $stages[] = [
                'id' => $key,
                'step' => sprintf('%02d', $order++),
                'title' => $copy['title'] ?? $key,
                'summary' => $copy['summary'] ?? '',
                'details' => $copy['details'] ?? '',
                'alt' => $copy['alt'] ?? ($copy['title'] ?? $key),
                'image' => $assets['image'],
                'video' => $assets['video'],
                'is_placeholder' => $assets['is_placeholder'],
            ];
        }

        return [
            ...__('portfolio.process.page'),
            'stages' => $stages,
            'placeholderNote' => __('portfolio.process.placeholder_note'),
        ];
    }

    public static function teachingPage(): array
    {
        return [
            ...__('portfolio.teaching'),
            'media' => MediaManifest::teaching(),
        ];
    }

    public static function productionPage(): array
    {
        return [
            ...__('portfolio.production'),
            'media' => MediaManifest::production(),
        ];
    }

    public static function contactPage(): array
    {
        return [
            ...__('portfolio.contact'),
            'international' => __('portfolio.international'),
        ];
    }
}
