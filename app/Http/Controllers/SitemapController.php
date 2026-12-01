<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $locales = array_keys(config('portfolio.locales', ['en' => [], 'fr' => [], 'ar' => []]));
        $defaultLocale = config('portfolio.default_locale', 'en');

        $routes = [
            ['name' => 'portfolio.home', 'priority' => '1.0', 'changefreq' => 'monthly'],
            ['name' => 'portfolio.about', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['name' => 'portfolio.experience', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['name' => 'portfolio.work', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['name' => 'portfolio.process', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['name' => 'portfolio.teaching', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['name' => 'portfolio.production', 'priority' => '0.9', 'changefreq' => 'monthly'],
            ['name' => 'portfolio.contact', 'priority' => '0.8', 'changefreq' => 'monthly'],
        ];

        $xml = ['<?xml version="1.0" encoding="UTF-8"?>'];
        $xml[] = '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">';

        foreach ($routes as $routeDef) {
            foreach ($locales as $locale) {
                $locUrl = htmlspecialchars(route($routeDef['name'], ['locale' => $locale]), ENT_XML1);
                $xml[] = '  <url>';
                $xml[] = "    <loc>{$locUrl}</loc>";
                $xml[] = "    <changefreq>{$routeDef['changefreq']}</changefreq>";
                $xml[] = "    <priority>{$routeDef['priority']}</priority>";

                foreach ($locales as $altLocale) {
                    $altUrl = htmlspecialchars(route($routeDef['name'], ['locale' => $altLocale]), ENT_XML1);
                    $xml[] = "    <xhtml:link rel=\"alternate\" hreflang=\"{$altLocale}\" href=\"{$altUrl}\" />";
                }

                $xDefaultUrl = htmlspecialchars(route($routeDef['name'], ['locale' => $defaultLocale]), ENT_XML1);
                $xml[] = "    <xhtml:link rel=\"alternate\" hreflang=\"x-default\" href=\"{$xDefaultUrl}\" />";
                $xml[] = '  </url>';
            }
        }

        $xml[] = '</urlset>';

        return response(implode("\n", $xml), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }
}
