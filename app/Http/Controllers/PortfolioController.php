<?php

namespace App\Http\Controllers;

use App\Data\PortfolioData;
use Inertia\Inertia;
use Inertia\Response;

class PortfolioController extends Controller
{
    public function home(string $locale): Response
    {
        return Inertia::render('Home', [
            'seo' => PortfolioData::seo('home', 'portfolio.home', $locale),
            'page' => PortfolioData::home(),
        ]);
    }

    public function about(string $locale): Response
    {
        return Inertia::render('About', [
            'seo' => PortfolioData::seo('about', 'portfolio.about', $locale),
            'page' => PortfolioData::about(),
        ]);
    }

    public function experience(string $locale): Response
    {
        return Inertia::render('Experience', [
            'seo' => PortfolioData::seo('experience', 'portfolio.experience', $locale),
            'page' => PortfolioData::experiencePage(),
        ]);
    }

    public function work(string $locale): Response
    {
        return Inertia::render('Portfolio', [
            'seo' => PortfolioData::seo('work', 'portfolio.work', $locale),
            'page' => PortfolioData::portfolioPage(),
        ]);
    }

    public function process(string $locale): Response
    {
        return Inertia::render('Process', [
            'seo' => PortfolioData::seo('process', 'portfolio.process', $locale),
            'page' => PortfolioData::processPage(),
        ]);
    }

    public function teaching(string $locale): Response
    {
        return Inertia::render('Teaching', [
            'seo' => PortfolioData::seo('teaching', 'portfolio.teaching', $locale),
            'page' => PortfolioData::teachingPage(),
        ]);
    }

    public function production(string $locale): Response
    {
        return Inertia::render('Production', [
            'seo' => PortfolioData::seo('production', 'portfolio.production', $locale),
            'page' => PortfolioData::productionPage(),
        ]);
    }

    public function contact(string $locale): Response
    {
        return Inertia::render('Contact', [
            'seo' => PortfolioData::seo('contact', 'portfolio.contact', $locale),
            'page' => PortfolioData::contactPage(),
        ]);
    }
}
