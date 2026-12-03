<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\GeneralSetting;
use App\Models\LandingSection;
use App\Models\Partner;
use App\Models\Service;
use App\Models\Feature;
use App\Models\RoadmapItem;
use App\Models\PricingPlan;
use App\Models\BlogPost;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\FooterSection;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Super Admin User
        User::updateOrCreate(
            ['email' => 'willisonyango640@gmail.com'],
            [
                'name' => 'Willis Onyango',
                'password' => Hash::make('password123'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        // 2. General Settings
        $settings = [
            'site_name' => 'Goldbit',
            'site_title' => 'Goldbit - Professional Crypto, Forex, Stocks & Day Trading Platform',
            'site_tagline' => 'Invest your money with higher return',
            'site_description' => 'Experience the power of Goldbit, the ultimate trading platform designed to transform your business with high precision analytics and 24/7 customer support.',
            'site_logo' => 'assets/images/logo/logo.png',
            'site_favicon' => 'assets/images/favicon.png',
            'preloader_logo' => 'assets/images/logo/preloader.png',
            'contact_email' => 'support@goldbit.com',
            'contact_phone' => '+1 (555) 019-2834',
            'contact_address' => 'Suite 400, Financial District, New York, NY 10005',
            'facebook_url' => 'https://facebook.com',
            'twitter_url' => 'https://twitter.com',
            'linkedin_url' => 'https://linkedin.com',
            'instagram_url' => 'https://instagram.com',
            'telegram_url' => 'https://t.me',
            'discord_url' => 'https://discord.com',
            'copyright_text' => '© ' . date('Y') . ' Goldbit. All Rights Reserved.',
        ];

        foreach ($settings as $key => $val) {
            GeneralSetting::setValue($key, $val);
        }

        // 3. Landing Sections
        LandingSection::updateOrCreate(
            ['page' => 'home', 'section' => 'banner'],
            [
                'title' => 'Invest your money with <span class="text-brand">higher return</span>',
                'subtitle' => 'Anyone can invest money into different currencies to increase their earnings with the help of Goldbit online.',
                'button_text' => 'Get Started',
                'button_link' => '/register',
                'image' => 'assets/images/banner/home1/1.png',
                'order' => 1,
                'is_active' => true,
                'metadata' => [
                    'coin_icon' => 'assets/images/banner/home1/3.png',
                    'bg_shape' => 'assets/images/banner/home1/4.png',
                ],
            ]
        );

        LandingSection::updateOrCreate(
            ['page' => 'home', 'section' => 'about'],
            [
                'title' => 'Meet our company unless miss the opportunity',
                'subtitle' => 'Meet our company',
                'content' => "Hey there! So glad you're here to explore and share in our passion for cryptocurrency. Goldbit provides powerful financial trading technology designed to transform your trading business.",
                'button_text' => 'Explore More',
                'button_link' => '#features',
                'image' => 'assets/images/about/home1/1.png',
                'order' => 2,
                'is_active' => true,
                'metadata' => [
                    'features' => [
                        [
                            'title' => 'Trading Terms',
                            'desc' => 'A 90% accuracy rate across 200+ forex pairs and cryptocurrencies.',
                        ],
                        [
                            'title' => 'Customer Support',
                            'desc' => 'Dedicated support team available 24/7 to solve your problems.',
                        ],
                    ],
                ],
            ]
        );

        // 4. Partners
        $partners = [
            ['name' => 'Binance', 'logo' => 'assets/images/partner/light/1.png', 'url' => '#', 'order' => 1],
            ['name' => 'Coinbase', 'logo' => 'assets/images/partner/light/2.png', 'url' => '#', 'order' => 2],
            ['name' => 'Kraken', 'logo' => 'assets/images/partner/light/3.png', 'url' => '#', 'order' => 3],
            ['name' => 'Bybit', 'logo' => 'assets/images/partner/light/4.png', 'url' => '#', 'order' => 4],
            ['name' => 'OKX', 'logo' => 'assets/images/partner/light/5.png', 'url' => '#', 'order' => 5],
        ];
        foreach ($partners as $p) {
            Partner::updateOrCreate(['name' => $p['name']], $p);
        }

        // 5. Features (Tabs)
        $features = [
            [
                'tab_id' => 'feat-pills-one',
                'tab_title' => 'Lending',
                'title' => 'Smart lending platform for smart investors',
                'description' => 'Experience hassle-free lending with flexible collateral options, competitive rates, and automated margin health monitoring.',
                'points' => [
                    'Competitive daily interest rates',
                    'Instant liquidation protection',
                    'Flexible multi-currency collateral',
                    '24/7 automated risk monitoring',
                ],
                'image' => 'assets/images/feature/home1/1.png',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'tab_id' => 'feat-pills-two',
                'tab_title' => 'Investing',
                'title' => 'Automated portfolio investment & yield generation',
                'description' => 'Diversify your crypto portfolio with high-yield automated strategies and real-time rebalancing tools.',
                'points' => [
                    'Automated portfolio rebalancing',
                    'Zero deposit and withdrawal fees',
                    'Transparent yield reporting',
                    'Institutional-grade cold storage',
                ],
                'image' => 'assets/images/feature/home1/2.png',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'tab_id' => 'feat-pills-three',
                'tab_title' => 'Trading',
                'title' => 'Ultra-low latency institutional trading engine',
                'description' => 'Execute trades within microseconds using deep liquidity pools, advanced charting tools, and algorithmic order routing.',
                'points' => [
                    'Sub-millisecond trade execution',
                    'Over 200+ crypto and forex pairs',
                    'Advanced TradingView integration',
                    'Comprehensive API connectivity',
                ],
                'image' => 'assets/images/feature/home1/1.png',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'tab_id' => 'feat-pills-four',
                'tab_title' => 'Staking',
                'title' => 'Earn passive rewards with high-yield staking',
                'description' => 'Lock your favorite proof-of-stake assets and earn daily compound rewards directly into your wallet.',
                'points' => [
                    'Up to 18.5% annual percentage yield',
                    'No lock-up flexible staking plans',
                    'Instant reward payouts',
                    'Comprehensive validator slash protection',
                ],
                'image' => 'assets/images/feature/home1/2.png',
                'order' => 4,
                'is_active' => true,
            ],
        ];
        foreach ($features as $f) {
            Feature::updateOrCreate(['tab_id' => $f['tab_id']], $f);
        }

        // 6. Services
        $services = [
            [
                'title' => 'Smart Trading',
                'slug' => 'smart-trading',
                'description' => 'Trade cryptocurrencies and forex with AI-powered market indicators, real-time sentiment analysis, and deep order book visibility.',
                'icon' => 'assets/images/service/1.png',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Payment Options',
                'slug' => 'payment-options',
                'description' => 'Deposit and withdraw instantly using credit cards, bank wire transfers, crypto addresses, and mobile money options.',
                'icon' => 'assets/images/service/2.png',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Strong Security',
                'slug' => 'strong-security',
                'description' => 'Rest easy knowing your digital assets are shielded by multi-sig cold storage, end-to-end encryption, and 2FA authentication.',
                'icon' => 'assets/images/service/3.png',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Specialized Support',
                'slug' => 'specialized-support',
                'description' => 'Our round-the-clock trading specialists and technical support engineers are always ready to assist you via live chat.',
                'icon' => 'assets/images/service/4.png',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Margin Trading',
                'slug' => 'margin-trading',
                'description' => 'Amplify your buying power with up to 100x leverage on major crypto pairs and forex instruments with negative balance protection.',
                'icon' => 'assets/images/service/5.png',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Multi-Asset Support',
                'slug' => 'multi-asset-support',
                'description' => 'Seamlessly trade Bitcoin, Ethereum, Altcoins, Forex, Precious Metals, and Energy contracts from a single unified wallet.',
                'icon' => 'assets/images/service/6.png',
                'order' => 6,
                'is_active' => true,
            ],
        ];
        foreach ($services as $s) {
            Service::updateOrCreate(['slug' => $s['slug']], $s);
        }

        // 7. Roadmap Items
        $roadmap = [
            [
                'step_number' => '01',
                'year_period' => '2026 Q1',
                'title' => 'Project Research',
                'description' => 'Comprehensive market research, tokenomics modeling, regulatory audits, and infrastructure stress-testing.',
                'order' => 1,
                'is_completed' => true,
                'is_active' => true,
            ],
            [
                'step_number' => '02',
                'year_period' => '2026 Q2',
                'title' => 'Core Engine Architecture',
                'description' => 'Architecting ultra-low latency matching engine, cross-chain bridge protocols, and Filament administration suite.',
                'order' => 2,
                'is_completed' => true,
                'is_active' => true,
            ],
            [
                'step_number' => '03',
                'year_period' => '2026 Q3',
                'title' => 'Prototype & Testnet',
                'description' => 'Public testnet launch, algorithmic trading simulations, community bug bounty, and liquidity partnership integration.',
                'order' => 3,
                'is_completed' => true,
                'is_active' => true,
            ],
            [
                'step_number' => '04',
                'year_period' => '2026 Q4',
                'title' => 'Mainnet Public Launch',
                'description' => 'Global public rollout of spot and derivative trading, mobile apps on iOS & Android, and 24/7 multi-language support.',
                'order' => 4,
                'is_completed' => false,
                'is_active' => true,
            ],
            [
                'step_number' => '05',
                'year_period' => '2027 Q1',
                'title' => 'Global Expansion & DAO',
                'description' => 'Decentralized governance rollout, cross-border payment rails, institutional OTC desk, and AI algorithmic bot marketplace.',
                'order' => 5,
                'is_completed' => false,
                'is_active' => true,
            ],
        ];
        foreach ($roadmap as $r) {
            RoadmapItem::updateOrCreate(['step_number' => $r['step_number']], $r);
        }

        // 8. Pricing Plans
        $plans = [
            [
                'name' => 'Basic',
                'badge' => 'Starter',
                'price' => 99.00,
                'billing_period' => 'monthly',
                'description' => 'Perfect for beginner traders looking to get started with crypto and forex markets.',
                'features' => [
                    'Standard matching engine speed',
                    'Up to 5x leverage trading',
                    'Real-time market data & charts',
                    'Standard email support',
                    'Daily withdrawal limit: $5,000',
                ],
                'button_text' => 'Get Started',
                'button_link' => '/register',
                'is_featured' => false,
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Standard',
                'badge' => 'Popular',
                'price' => 199.00,
                'billing_period' => 'monthly',
                'description' => 'Designed for active traders who demand faster execution, higher leverage, and priority tools.',
                'features' => [
                    'Sub-millisecond order execution',
                    'Up to 50x leverage trading',
                    'Full TradingView indicator suite',
                    'Priority 24/7 live chat support',
                    'Automated trailing stop-losses',
                    'Daily withdrawal limit: $50,000',
                ],
                'button_text' => 'Choose Standard',
                'button_link' => '/register',
                'is_featured' => true,
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Premium',
                'badge' => 'Pro Traders',
                'price' => 399.00,
                'billing_period' => 'monthly',
                'description' => 'For professional firms and algorithmic traders demanding institutional-grade capabilities.',
                'features' => [
                    'Dedicated low-latency WebSocket & FIX API',
                    'Up to 100x leverage trading',
                    'Custom algorithmic trading bots',
                    'VIP dedicated account manager',
                    'Zero taker fee discount tier',
                    'Unlimited daily withdrawals',
                ],
                'button_text' => 'Go Premium',
                'button_link' => '/register',
                'is_featured' => false,
                'order' => 3,
                'is_active' => true,
            ],
        ];
        foreach ($plans as $pl) {
            PricingPlan::updateOrCreate(['name' => $pl['name']], $pl);
        }

        // 9. Blog Posts
        $posts = [
            [
                'title' => 'Top 10 Crypto Trading Strategies for Volatile Markets',
                'slug' => 'top-10-crypto-trading-strategies',
                'category' => 'Trading Tips',
                'author' => 'Alex Morgan',
                'image' => 'assets/images/blog/1.png',
                'published_at' => now()->subDays(10),
                'excerpt' => 'Learn how professional traders manage risk and capitalize on high volatility across Bitcoin and Ethereum.',
                'content' => '<p>Mastering trading in high-volatility cryptocurrency environments requires clear discipline, robust risk parameters, and sound execution speed.</p>',
                'is_published' => true,
            ],
            [
                'title' => 'Understanding Leverage & Margin in Modern Forex Markets',
                'slug' => 'understanding-leverage-margin-forex',
                'category' => 'Market Analysis',
                'author' => 'Sarah Jenkins',
                'image' => 'assets/images/blog/2.png',
                'published_at' => now()->subDays(6),
                'excerpt' => 'A deep dive into leverage calculation, margin calls, and risk management strategies for disciplined traders.',
                'content' => '<p>Leverage allows traders to gain greater exposure to the market with a smaller upfront deposit, but it also amplifies downside risk.</p>',
                'is_published' => true,
            ],
            [
                'title' => 'How Institutional Custody Shields Your Digital Assets',
                'slug' => 'how-institutional-custody-shields-assets',
                'category' => 'Security',
                'author' => 'David Chen',
                'image' => 'assets/images/blog/3.png',
                'published_at' => now()->subDays(2),
                'excerpt' => 'Discover the architecture of multi-party computation (MPC) and multi-signature cold storage vaults.',
                'content' => '<p>Security remains the single most critical foundation of any trading platform. Here is how modern multi-sig custody protects client capital.</p>',
                'is_published' => true,
            ],
        ];
        foreach ($posts as $post) {
            BlogPost::updateOrCreate(['slug' => $post['slug']], $post);
        }

        // 10. Testimonials
        $testimonials = [
            [
                'client_name' => 'Michael Vance',
                'designation' => 'Algorithmic Trader',
                'company' => 'Vance Capital',
                'avatar' => 'assets/images/testimonial/1.png',
                'rating' => 5,
                'comment' => 'Goldbit has transformed our trading operations. The latency is rock-solid, and order execution during news releases has been flawless.',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'client_name' => 'Elena Rostova',
                'designation' => 'Cryptocurrency Fund Manager',
                'company' => 'Aura Ventures',
                'avatar' => 'assets/images/testimonial/2.png',
                'rating' => 5,
                'comment' => 'The interface is intuitive yet powerful. The multi-asset dashboard lets our team monitor spot and derivative markets in one place.',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'client_name' => 'David Kim',
                'designation' => 'Retail Trader',
                'company' => 'Seoul, South Korea',
                'avatar' => 'assets/images/testimonial/1.png',
                'rating' => 5,
                'comment' => 'As someone who transitioned from forex to crypto, Goldbit made the journey effortless. The 24/7 customer support is genuinely world-class.',
                'order' => 3,
                'is_active' => true,
            ],
        ];
        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['client_name' => $t['client_name']], $t);
        }

        // 11. FAQs
        $faqs = [
            [
                'question' => 'How do I create and verify my Goldbit account?',
                'answer' => 'Signing up takes less than 2 minutes. Click on "Sign Up", enter your basic details, and complete our swift verification to start trading immediately.',
                'category' => 'Account',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'question' => 'What deposit and withdrawal methods are supported?',
                'answer' => 'We support credit/debit cards, bank wire transfers, crypto deposits (BTC, ETH, USDT, USDC), and various regional e-wallets with instant processing.',
                'category' => 'Payments',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'question' => 'Is my cryptocurrency and capital secure on Goldbit?',
                'answer' => 'Yes. 98% of all client funds are held in geographically distributed, multi-signature cold storage vaults insured against unauthorized physical and network breaches.',
                'category' => 'Security',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'question' => 'What leverage options are available for crypto and forex?',
                'answer' => 'Leverage tiers range from 1:1 up to 1:100 depending on your experience level, account tier, and specific asset class traded.',
                'category' => 'Trading',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'question' => 'Are there any hidden fees or charges on trades?',
                'answer' => 'No. We maintain complete transparency with razor-thin spreads and standard maker/taker fee schedules disclosed upfront.',
                'category' => 'Fees',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'question' => 'How does automated margin liquidation protection work?',
                'answer' => 'Our intelligent risk engine continuously checks your maintenance margin and sends real-time margin alerts before auto-deleveraging occurs.',
                'category' => 'Trading',
                'order' => 6,
                'is_active' => true,
            ],
        ];
        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq);
        }

        // 12. Footer Sections
        $footerSections = [
            [
                'title' => 'Quick Links',
                'links' => [
                    ['label' => 'Home', 'url' => '/'],
                    ['label' => 'Services', 'url' => '#services'],
                    ['label' => 'About Us', 'url' => '#about'],
                    ['label' => 'Pricing', 'url' => '#pricing'],
                    ['label' => 'Roadmap', 'url' => '#roadmap'],
                ],
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Explore',
                'links' => [
                    ['label' => 'Crypto Trading', 'url' => '#'],
                    ['label' => 'Forex Markets', 'url' => '#'],
                    ['label' => 'Margin Accounts', 'url' => '#'],
                    ['label' => 'API Documentation', 'url' => '#'],
                    ['label' => 'Market News', 'url' => '#blog'],
                ],
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Legal & Policies',
                'links' => [
                    ['label' => 'Terms of Service', 'url' => '#'],
                    ['label' => 'Privacy Policy', 'url' => '#'],
                    ['label' => 'Risk Disclosure', 'url' => '#'],
                    ['label' => 'Cookie Policy', 'url' => '#'],
                    ['label' => 'AML / KYC Policy', 'url' => '#'],
                ],
                'order' => 3,
                'is_active' => true,
            ],
        ];
        foreach ($footerSections as $fs) {
            FooterSection::updateOrCreate(['title' => $fs['title']], $fs);
        }
    }
}
