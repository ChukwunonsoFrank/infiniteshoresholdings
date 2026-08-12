<?php

namespace App\Http\Controllers;

class MarketingPagesController extends Controller
{
    private const LEGACY_PAGES = [
        'learn-and-plan' => ['Learn & Plan', 'Financial guidance for real life', 'Explore practical ideas to help you save, plan, manage credit, and make informed decisions.', 'learn-and-plan-images/personal-finance-101/WomanComputing_1200x900.jpg'],
        'saving-for-the-unexpected' => ['Financial Wellness', '5 tips for saving for the unexpected', 'Start small, automate contributions, set a clear target, reduce avoidable expenses, and revisit your plan regularly.', 'learn-and-plan-images/personal-finance-101/1116302.jpg'],
        'insure' => ['Insurance', 'Protect what matters', 'Explore protection strategies as part of a confident, well-rounded financial plan.', 'images/assets/citadel-customer-support.jpg'],
        'certificates' => ['Certificates', 'Put your savings to work', 'Choose predictable terms and returns that complement your short- and long-term savings goals.', 'save-images/Citadel_AlkemyX_06578_save_family_1600x650.jpg'],
    ];

    public function show(string $page = 'home')
    {
        $canonical = [
            'home', 'about-us', 'bank', 'borrow', 'business-banking', 'careers',
            'credit-cards', 'customer-support', 'faqs', 'giving-back', 'saving-for-vacation',
            'invest', 'news', 'payments', 'privacy-policy', 'save', 'manage-checking',
            'tax-checklist', 'business-rates-inflation',
        ];

        if (in_array($page, $canonical, true)) {
            return view('marketing.'.$page);
        }

        abort_unless(isset(self::LEGACY_PAGES[$page]), 404);

        return view('marketing.page', ['page' => $page, 'content' => self::LEGACY_PAGES[$page]]);
    }
}
