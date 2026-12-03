<?php

namespace App\Http\Controllers;

use App\Models\GeneralSetting;
use App\Models\LandingSection;
use App\Models\Partner;
use App\Models\Feature;
use App\Models\Service;
use App\Models\RoadmapItem;
use App\Models\PricingPlan;
use App\Models\BlogPost;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\FooterSection;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $settings = GeneralSetting::pluck('value', 'key');
        $banner = LandingSection::getSection('banner');
        $about = LandingSection::getSection('about');
        $partners = Partner::where('is_active', true)->orderBy('order')->get();
        $features = Feature::where('is_active', true)->orderBy('order')->get();
        $services = Service::where('is_active', true)->orderBy('order')->get();
        $roadmap = RoadmapItem::where('is_active', true)->orderBy('order')->get();
        $pricingPlans = PricingPlan::where('is_active', true)->orderBy('order')->get();
        $blogPosts = BlogPost::where('is_published', true)->orderByDesc('published_at')->take(3)->get();
        $testimonials = Testimonial::where('is_active', true)->orderBy('order')->get();
        $faqs = Faq::where('is_active', true)->orderBy('order')->get();
        $footerSections = FooterSection::where('is_active', true)->orderBy('order')->get();

        return view('welcome', compact(
            'settings',
            'banner',
            'about',
            'partners',
            'features',
            'services',
            'roadmap',
            'pricingPlans',
            'blogPosts',
            'testimonials',
            'faqs',
            'footerSections'
        ));
    }
}
