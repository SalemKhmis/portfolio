<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Share global multilingual navigation, locale switcher URLs, contact
     * placeholders, and flash feedback with every Inertia response.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $locale = app()->getLocale();
        $localeConfig = config('portfolio.locales', []);
        $currentLocaleMeta = $localeConfig[$locale] ?? $localeConfig['en'];
        $currentRouteName = $request->route()?->getName() ?? 'portfolio.home';

        $locales = [];
        foreach ($localeConfig as $code => $meta) {
            $url = $this->localizedRouteUrl($request, $currentRouteName, $code);
            $locales[] = [
                'code' => $code,
                'name' => $meta['name'],
                'native' => $meta['native'],
                'dir' => $meta['dir'],
                'active' => $code === $locale,
                'url' => $url,
            ];
        }

        return [
            ...parent::share($request),
            'locale' => $locale,
            'dir' => $currentLocaleMeta['dir'] ?? 'ltr',
            'ogLocale' => $currentLocaleMeta['og_locale'] ?? 'en_US',
            'locales' => $locales,
            'currentRoute' => $currentRouteName,
            'site' => [
                'name' => __('portfolio.site.name'),
                'tagline' => __('portfolio.site.tagline'),
                'cvLabel' => __('portfolio.actions.download_cv'),
            ],
            'actions' => __('portfolio.actions'),
            'nav' => [
                ['key' => 'home', 'route' => 'portfolio.home', 'label' => __('portfolio.nav.home'), 'url' => route('portfolio.home', ['locale' => $locale])],
                ['key' => 'about', 'route' => 'portfolio.about', 'label' => __('portfolio.nav.about'), 'url' => route('portfolio.about', ['locale' => $locale])],
                ['key' => 'experience', 'route' => 'portfolio.experience', 'label' => __('portfolio.nav.experience'), 'url' => route('portfolio.experience', ['locale' => $locale])],
                ['key' => 'work', 'route' => 'portfolio.work', 'label' => __('portfolio.nav.work'), 'url' => route('portfolio.work', ['locale' => $locale])],
                ['key' => 'process', 'route' => 'portfolio.process', 'label' => __('portfolio.nav.process'), 'url' => route('portfolio.process', ['locale' => $locale])],
                ['key' => 'teaching', 'route' => 'portfolio.teaching', 'label' => __('portfolio.nav.teaching'), 'url' => route('portfolio.teaching', ['locale' => $locale])],
                ['key' => 'production', 'route' => 'portfolio.production', 'label' => __('portfolio.nav.production'), 'url' => route('portfolio.production', ['locale' => $locale])],
                ['key' => 'contact', 'route' => 'portfolio.contact', 'label' => __('portfolio.nav.contact'), 'url' => route('portfolio.contact', ['locale' => $locale])],
            ],
            'contactChannels' => config('portfolio.contact'),
            'footer' => __('portfolio.footer'),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ];
    }

    private function localizedRouteUrl(Request $request, string $routeName, string $targetLocale): string
    {
        $portfolioRoutes = [
            'portfolio.home',
            'portfolio.about',
            'portfolio.experience',
            'portfolio.work',
            'portfolio.process',
            'portfolio.teaching',
            'portfolio.production',
            'portfolio.contact',
        ];

        if (! in_array($routeName, $portfolioRoutes, true)) {
            return route('portfolio.home', ['locale' => $targetLocale]);
        }

        $query = $request->getQueryString();
        $url = route($routeName, ['locale' => $targetLocale]);

        return $query ? $url.'?'.$query : $url;
    }
}
