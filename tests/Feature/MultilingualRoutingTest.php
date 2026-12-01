<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class MultilingualRoutingTest extends TestCase
{
    public function test_all_localized_pages_render_with_expected_locale_direction_and_seo(): void
    {
        $pages = [
            ['slug' => '', 'component' => 'Home'],
            ['slug' => '/about', 'component' => 'About'],
            ['slug' => '/experience', 'component' => 'Experience'],
            ['slug' => '/portfolio', 'component' => 'Portfolio'],
            ['slug' => '/process', 'component' => 'Process'],
            ['slug' => '/teaching', 'component' => 'Teaching'],
            ['slug' => '/production', 'component' => 'Production'],
            ['slug' => '/contact', 'component' => 'Contact'],
        ];

        $locales = [
            'en' => 'ltr',
            'fr' => 'ltr',
            'ar' => 'rtl',
        ];

        foreach ($locales as $locale => $expectedDir) {
            foreach ($pages as $page) {
                $path = "/{$locale}{$page['slug']}";
                $response = $this->get($path);

                $response->assertStatus(200);
                $response->assertSee("lang=\"{$locale}\"", false);
                $response->assertSee("dir=\"{$expectedDir}\"", false);

                $response->assertInertia(fn (Assert $inertia) => $inertia
                    ->component($page['component'])
                    ->where('locale', $locale)
                    ->where('dir', $expectedDir)
                    ->has('nav', 8)
                    ->has('locales', 3)
                    ->has('seo.title')
                    ->has('seo.description')
                    ->has('seo.alternates.en')
                    ->has('seo.alternates.fr')
                    ->has('seo.alternates.ar')
                );
            }
        }
    }

    public function test_language_switcher_preserves_current_page_path(): void
    {
        $response = $this->get('/fr/portfolio');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $inertia) => $inertia
            ->component('Portfolio')
            ->where('locales.0.code', 'en')
            ->where('locales.0.url', url('/en/portfolio'))
            ->where('locales.1.code', 'fr')
            ->where('locales.1.active', true)
            ->where('locales.2.code', 'ar')
            ->where('locales.2.url', url('/ar/portfolio'))
        );
    }

    public function test_unsupported_locale_returns_404(): void
    {
        $this->get('/de/about')->assertStatus(404);
    }

    public function test_all_three_locales_share_identical_translation_keys(): void
    {
        $flatten = function (array $array, string $prefix = '') use (&$flatten): array {
            $keys = [];
            foreach ($array as $key => $value) {
                $fullKey = $prefix === '' ? (string) $key : "{$prefix}.{$key}";
                if (is_array($value)) {
                    $keys = array_merge($keys, $flatten($value, $fullKey));
                } else {
                    $keys[] = $fullKey;
                }
            }

            return $keys;
        };

        $enKeys = $flatten(require base_path('lang/en/portfolio.php'));
        $frKeys = $flatten(require base_path('lang/fr/portfolio.php'));
        $arKeys = $flatten(require base_path('lang/ar/portfolio.php'));

        $this->assertSame([], array_values(array_diff($enKeys, $frKeys)));
        $this->assertSame([], array_values(array_diff($frKeys, $enKeys)));
        $this->assertSame([], array_values(array_diff($enKeys, $arKeys)));
        $this->assertSame([], array_values(array_diff($arKeys, $enKeys)));
    }
}
