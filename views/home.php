<?php
$pageTitle = "ETHS.LK - Poultry, Livestock, Agriculture & Farm Equipment";
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../dal/ProductDAL.php';
require_once __DIR__ . '/../dal/CategoryDAL.php';
require_once __DIR__ . '/../dal/BannerDAL.php';
require_once __DIR__ . '/../dal/TestimonialDAL.php';
require_once __DIR__ . '/../dal/MegaDealDAL.php';
require_once __DIR__ . '/../dal/SiteSettingsDAL.php';
require_once __DIR__ . '/../helpers/product-card.php';

// Fetch data (before header so we can preload the hero/banner image)
$banners = [];
$categories = [];
$featuredProducts = [];
$testimonials = [];
$megaDealsEnabled = true;

try {
    $settingsDAL = new SiteSettingsDAL();
    $megaDealsEnabled = $settingsDAL->get('mega_deals_enabled', '1') === '1';
} catch (Exception $e) {}

try {
    $bannerDAL = new BannerDAL();
    $banners = $bannerDAL->getActive();
} catch (Exception $e) {}

$pagePreloadImages = [];
if (!empty($banners[0]['image'])) {
    $pagePreloadImages[] = asset_image_url(ltrim($banners[0]['image'], '/'));
}

require_once __DIR__ . '/partials/header.php';

try {
    $categoryDAL = new CategoryDAL();
    $categories = $categoryDAL->getActive();
} catch (Exception $e) {}

$categoryIconBarConfig = [
    ['name' => 'Poultry Farming', 'short' => 'Poultry', 'icon' => 'fa-egg', 'keywords' => ['poultry', 'egg', 'incubator', 'brooder']],
    ['name' => 'Animal Farming', 'short' => 'Livestock', 'icon' => 'fa-paw', 'keywords' => ['animal-farming', 'animal', 'cattle', 'goat', 'sheep', 'pig', 'dairy', 'milking', 'livestock']],
    ['name' => 'Agriculture & Gardening', 'short' => 'Agriculture', 'icon' => 'fa-seedling', 'keywords' => ['agriculture', 'gardening', 'irrigation', 'sprayer', 'chaff', 'greenhouse', 'seeds', 'fertilizer']],
    ['name' => 'Electronics & Electrical', 'short' => 'Electronics', 'icon' => 'fa-microchip', 'keywords' => ['electronics', 'electrical', 'temperature', 'humidity', 'sensor', 'timer', 'relay', 'motor', 'pump']],
    ['name' => 'Animal Fencing & Security', 'short' => 'Fencing', 'icon' => 'fa-bolt', 'keywords' => ['fencing', 'fence', 'galvanized', 'insulator', 'gate-spring', 'security']],
    ['name' => 'Food Processing & Equipment', 'short' => 'Food Tech', 'icon' => 'fa-cogs', 'keywords' => ['food-processing', 'food', 'dehydrator', 'yogurt', 'drying', 'packaging', 'stainless']],
];

if (!function_exists('resolve_category_icon')) {
    function resolve_category_icon(string $name, string $slug, array $rules): string
    {
        $extraRules = [
            ['icon' => 'fa-egg', 'keywords' => ['poultry', 'egg', 'incubator', 'hatcher', 'brooder']],
            ['icon' => 'fa-paw', 'keywords' => ['animal', 'cattle', 'goat', 'sheep', 'pig', 'dairy', 'milking', 'livestock']],
            ['icon' => 'fa-seedling', 'keywords' => ['agriculture', 'gardening', 'irrigation', 'sprayer', 'greenhouse', 'seed', 'fertilizer']],
            ['icon' => 'fa-microchip', 'keywords' => ['electronic', 'electrical', 'controller', 'sensor', 'timer', 'relay', 'motor', 'power']],
            ['icon' => 'fa-bolt', 'keywords' => ['fence', 'fencing', 'wire', 'insulator', 'security']],
            ['icon' => 'fa-cogs', 'keywords' => ['food', 'dehydrator', 'yogurt', 'drying', 'packaging', 'stainless']],
        ];
        $allRules = array_merge($rules, $extraRules);
        $catSlug = strtolower($slug);
        $catName = strtolower($name);
        foreach ($allRules as $rule) {
            foreach ($rule['keywords'] as $kw) {
                $kwNorm = str_replace('-', ' ', $kw);
                if ($catSlug === $kw || strpos($catSlug, $kw) !== false || strpos($catName, $kwNorm) !== false) {
                    return $rule['icon'];
                }
            }
        }
        return 'fa-boxes';
    }
}

try {
    $productDAL = new ProductDAL();
    $featuredProducts = $productDAL->getLatest(8);
} catch (Exception $e) {}

try {
    $testimonialDAL = new TestimonialDAL();
    $testimonials = $testimonialDAL->getApproved(6);
} catch (Exception $e) {}

$megaDeals = [];
try {
    if ($megaDealsEnabled) {
        $megaDealDAL = new MegaDealDAL();
        $megaDeals = $megaDealDAL->getActiveDeals();
    }
} catch (Exception $e) {}
?>

<style>
/* ===== HOME PAGE - ETHS.LK OBSIDIAN BLACK, BLUE & GREEN THEME ===== */
:root { --blue-dark: #070B0E; --blue-primary: #0D85B8; --blue-mid: #0E141B; --blue-light: #D1ECF7; --blue-accent: #119655; --light-bg: #F4F8FA; --white: #ffffff; --text-dark: #0E141B; --text-gray: #64748b; --gold: #119655; }

/* Banner Section */
.home-banner { position: relative; overflow: visible; background: #070B0E; width: 100%; padding-bottom: clamp(90px, 11vw, 120px); }
.banner-viewport { width: 100%; overflow: hidden; position: relative; }
.banner-slider { display: flex; align-items: flex-start; width: 100%; transition: transform 0.5s ease; will-change: transform; }
.banner-slide { flex: 0 0 100%; flex-shrink: 0; position: relative; width: 100%; display: block; line-height: 0; }
.banner-slide img { width: 100%; height: auto; max-height: none; min-height: 0; display: block; }
.banner-slide::after { content: ''; position: absolute; inset: 0; background: linear-gradient(90deg, rgba(4,6,8,0.78) 0%, rgba(4,6,8,0.42) 46%, rgba(4,6,8,0.08) 78%); pointer-events: none; }
.banner-caption { position: absolute; z-index: 2; left: clamp(20px, 6vw, 72px); top: 46%; transform: translateY(-58%); max-width: min(540px, 78%); color: #fff; line-height: 1.45; text-align: left; }
.banner-caption-badge { display: inline-flex; align-items: center; gap: 8px; margin-bottom: 12px; padding: 6px 12px; border-radius: 999px; background: rgba(17,150,85,0.22); border: 1px solid rgba(52,211,153,0.4); color: #34D399; font-size: 11px; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; }
.banner-caption h2 { margin: 0 0 10px; font-size: clamp(1.45rem, 3vw, 2.4rem); font-weight: 800; line-height: 1.15; color: #fff; letter-spacing: -0.02em; }
.banner-caption p { margin: 0 0 18px; font-size: clamp(13px, 1.3vw, 15px); color: rgba(255,255,255,0.88); max-width: 46ch; }
.banner-caption-short { display: none; }
.banner-caption-btns { display: flex; flex-wrap: wrap; gap: 10px; }
.banner-caption-btns a { display: inline-flex; align-items: center; gap: 8px; padding: 12px 20px; border-radius: 12px; font-size: 14px; font-weight: 700; text-decoration: none; }
.banner-caption-btns .banner-btn-shop { background: linear-gradient(135deg, #0D85B8 0%, #119655 100%); color: #fff; box-shadow: 0 10px 24px rgba(13,133,184,0.32); }
.banner-caption-btns .banner-btn-shop:hover { filter: brightness(1.08); color: #fff; }
.banner-caption-btns .banner-btn-contact { background: rgba(255,255,255,0.1); color: #fff; border: 1.5px solid rgba(255,255,255,0.45); }
.banner-caption-btns .banner-btn-contact:hover { background: rgba(255,255,255,0.2); color: #fff; }
.banner-badge-short { display: none; }
@media (max-width: 768px) {
    .home-banner { padding-bottom: 72px; }
    .banner-viewport { height: 380px; }
    .banner-slider { height: 100%; align-items: stretch; }
    .banner-slide { height: 100%; }
    .banner-slide img { width: 100%; height: 100%; object-fit: cover; object-position: center; }
    .banner-slide::after { background: linear-gradient(180deg, rgba(4,6,8,0.2) 0%, rgba(4,6,8,0.45) 38%, rgba(4,6,8,0.88) 100%); }
    .banner-caption { left: 14px; right: 14px; top: auto; bottom: 52px; transform: none; max-width: none; }
    .banner-caption-badge { font-size: 10px; margin-bottom: 8px; padding: 5px 10px; }
    .banner-badge-full { display: none; }
    .banner-badge-short { display: inline; }
    .banner-caption p { display: none; }
    .banner-caption p.banner-caption-short { display: block; margin: 0 0 12px; font-size: 12.5px; line-height: 1.45; color: rgba(255,255,255,0.9); max-width: 36ch; }
    .banner-caption h2 { font-size: 1.25rem; margin-bottom: 6px; }
    .banner-caption-btns { gap: 8px; }
    .banner-caption-btns a { padding: 9px 14px; font-size: 13px; justify-content: center; }
}
@media (max-width: 420px) {
    .banner-viewport { height: 360px; }
    .banner-caption h2 { font-size: 1.1rem; }
    .banner-caption-btns { flex-direction: column; }
    .banner-caption-btns a { width: 100%; }
}

.banner-dots { position: absolute; bottom: clamp(118px, 13vw, 142px); left: 50%; transform: translateX(-50%); display: flex; gap: 8px; z-index: 5; }
.banner-dot { width: 10px; height: 10px; border-radius: 50%; background: rgba(0,82,212,0.2); cursor: pointer; transition: all 0.3s; }
.banner-dot.active { background: var(--blue-primary); width: 28px; border-radius: 5px; }
.banner-arrows { position: absolute; top: 50%; width: 100%; display: flex; justify-content: space-between; padding: 0 16px; transform: translateY(-50%); z-index: 5; pointer-events: none; }
.banner-arrow { width: 40px; height: 40px; background: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 14px; color: var(--blue-primary); pointer-events: all; transition: all 0.2s; box-shadow: 0 3px 12px rgba(0,0,0,0.1); }
.banner-arrow:hover { background: var(--blue-primary); color: #fff; }

/* Category Icon Bar - overlaps banner bottom, responsive all screens */
.category-icon-bar-section {
    position: relative;
    z-index: 25;
    margin-top: clamp(-115px, -13vw, -150px);
    margin-bottom: clamp(24px, 3vw, 40px);
    pointer-events: none;
    padding: 0 clamp(12px, 2vw, 0);
}
.category-icon-bar-section .container {
    pointer-events: auto;
    max-width: 1280px;
    padding-left: clamp(12px, 2vw, 20px);
    padding-right: clamp(12px, 2vw, 20px);
}
.category-icon-bar {
    background: rgba(255, 255, 255, 0.98);
    backdrop-filter: blur(12px);
    border-radius: clamp(18px, 2vw, 24px);
    box-shadow: 0 18px 48px rgba(7, 11, 14, 0.14), 0 0 0 1px rgba(13, 133, 184, 0.14);
    display: flex;
    flex-direction: row;
    flex-wrap: nowrap;
    align-items: stretch;
    justify-content: space-between;
    padding: clamp(16px, 2.2vw, 24px) clamp(4px, 1vw, 12px);
    min-height: clamp(96px, 12vw, 112px);
    border: 1px solid #D1E2EC;
    gap: 0;
}
.category-icon-item {
    flex: 1 1 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    color: #0E141B;
    padding: clamp(6px, 1vw, 10px) clamp(4px, 0.8vw, 8px);
    border-right: 1px solid #E5EEF4;
    transition: all 0.25s;
    min-width: 0;
}
.category-icon-item:last-child {
    border-right: none;
}
.category-icon-item:hover {
    transform: translateY(-3px);
}
.category-icon-item:hover .category-icon-circle {
    background: linear-gradient(135deg, #0D85B8 0%, #119655 100%);
    box-shadow: 0 8px 20px rgba(13, 133, 184, 0.28);
}
.category-icon-item:hover .category-icon-circle i {
    color: #ffffff;
}
.category-icon-item:hover .category-icon-label {
    color: #0D85B8;
}
.category-icon-circle {
    width: clamp(40px, 4vw, 48px);
    height: clamp(40px, 4vw, 48px);
    border-radius: 14px;
    background: linear-gradient(135deg, #E6F4FA 0%, #DCF5E9 100%);
    border: 1px solid #D1E2EC;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: clamp(8px, 1.2vw, 10px);
    flex-shrink: 0;
    transition: all 0.25s ease;
}
.category-icon-circle i {
    font-size: clamp(18px, 2vw, 22px);
    color: #0D85B8;
    line-height: 1;
    transition: color 0.25s;
}
.category-icon-item:nth-child(even) .category-icon-circle i {
    color: #119655;
}
.category-icon-item:nth-child(even):hover .category-icon-circle i {
    color: #ffffff;
}
.category-icon-label {
    font-size: clamp(9px, 0.95vw, 11px);
    font-weight: 700;
    text-align: center;
    line-height: 1.35;
    color: #1a1a2e;
    transition: color 0.25s;
    padding: 0 clamp(2px, 0.5vw, 6px);
    width: 100%;
    word-wrap: break-word;
    overflow-wrap: break-word;
    hyphens: auto;
}
.category-icon-label .label-short { display: none; }
.category-icon-label .label-full { display: block; }

/* Large desktop */
@media (min-width: 1200px) {
    .category-icon-label { font-size: 11px; }
    .category-icon-circle i { font-size: 30px; }
}

/* Medium desktop */
@media (max-width: 1199px) and (min-width: 992px) {
    .category-icon-label { font-size: 10px; }
    .category-icon-circle i { font-size: 26px; }
    .category-icon-bar { padding: 22px 4px; min-height: 104px; }
}

/* Tablet — single row, equal columns */
@media (max-width: 991px) and (min-width: 576px) {
    .category-icon-bar-section { margin-top: -72px; }
    .category-icon-bar {
        display: flex;
        flex-direction: row;
        flex-wrap: nowrap;
        padding: 18px 2px;
        min-height: 98px;
    }
    .category-icon-item {
        flex: 1 1 0;
        min-width: 0;
        padding: 8px 3px;
        border-right: 1px solid #e8e8e8;
        border-bottom: none;
    }
    .category-icon-item:last-child { border-right: none; }
    .category-icon-circle i { font-size: 24px; }
    .category-icon-label { font-size: 9px; line-height: 1.25; }
    .category-icon-label .label-full { display: none; }
    .category-icon-label .label-short { display: block; }
}

/* Mobile — single row, short labels */
@media (max-width: 575px) {
    .category-icon-bar-section {
        margin-top: -64px;
        margin-bottom: 28px;
        padding: 0 8px;
    }
    .category-icon-bar-section .container {
        padding-left: 0;
        padding-right: 0;
    }
    .category-icon-bar {
        display: flex;
        flex-direction: row;
        flex-wrap: nowrap;
        padding: 14px 0;
        min-height: 86px;
        border-radius: 14px;
    }
    .category-icon-item {
        flex: 1 1 0;
        min-width: 0;
        padding: 6px 2px;
        border-right: 1px solid #e8e8e8;
        border-bottom: none;
    }
    .category-icon-item:last-child { border-right: none; }
    .category-icon-circle { margin-bottom: 6px; }
    .category-icon-circle i { font-size: 20px; }
    .category-icon-label { font-size: 8px; line-height: 1.25; padding: 0 1px; }
    .category-icon-label .label-full { display: none; }
    .category-icon-label .label-short { display: block; }
}

/* Very small phones — still one row */
@media (max-width: 360px) {
    .category-icon-bar { padding: 12px 0; min-height: 78px; }
    .category-icon-item { padding: 4px 1px; }
    .category-icon-circle i { font-size: 18px; }
    .category-icon-label { font-size: 7px; }
}

/* Scroll reveal */
[data-animate] {
    opacity: 0;
    transform: translateY(36px);
    transition: opacity 0.7s ease, transform 0.7s cubic-bezier(0.22, 0.7, 0.25, 1);
    transition-delay: calc(var(--d, 0) * 70ms);
}
[data-animate="left"] { transform: translateX(-40px); }
[data-animate="right"] { transform: translateX(40px); }
[data-animate="zoom"] { transform: translateY(24px) scale(0.96); }
[data-animate].is-shown { opacity: 1; transform: none; }
@media (prefers-reduced-motion: reduce) {
    [data-animate] { opacity: 1; transform: none; transition: none; }
}

/* Brands Strip */
.brands-strip { padding: 50px 0 30px; background: #F4F8FA; }
.brands-card { background: #fff; border: 1px solid #eee; border-radius: 14px; padding: 24px 30px; box-shadow: 0 2px 12px rgba(0,0,0,0.03); }
.brands-strip-title { font-size: 14px; font-weight: 700; color: var(--text-dark); margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; }
.brands-strip-title a { font-size: 12px; color: var(--blue-primary); text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 4px; }
.brands-grid { display: flex; align-items: center; justify-content: center; }
.brands-all-img { width: 100%; max-width: 100%; height: auto; object-fit: contain; }

/* Categories Strip */
.home-categories { padding: 40px 0; background: #F4F8FA; }
.home-section-title { font-size: 1.2rem; font-weight: 700; color: var(--text-dark); margin-bottom: 24px; display: flex; align-items: center; justify-content: space-between; }
.home-section-title .section-title-label { display: flex; align-items: center; gap: 12px; }
.home-section-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
    box-shadow: 0 4px 14px rgba(13, 133, 184, 0.12);
}
.home-section-icon.collections {
    background: linear-gradient(135deg, #E6F4FA 0%, #D1E2EC 100%);
    color: #0D85B8;
}
.home-section-icon.popular {
    background: linear-gradient(135deg, #FEF3C7 0%, #FDE68A 100%);
    color: #D97706;
    box-shadow: 0 4px 14px rgba(217, 119, 6, 0.15);
}
.home-section-title a { font-size: 13px; color: var(--blue-primary); text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 5px; }
.home-section-title a:hover { color: var(--blue-mid); }
.categories-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
.category-card { display: block; text-decoration: none; border-radius: 16px; overflow: hidden; position: relative; height: 260px; transition: all 0.3s; }
.category-card:hover { transform: translateY(-4px); box-shadow: 0 8px 28px rgba(0,0,0,0.12); }
.category-card-image { width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; transition: transform 0.4s; }
.category-card:hover .category-card-image { transform: scale(1.05); }
.category-card-icon {
    width: 100%;
    height: 100%;
    position: absolute;
    top: 0;
    left: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    background:
        radial-gradient(circle at 20% 20%, rgba(13, 133, 184, 0.28) 0%, transparent 55%),
        radial-gradient(circle at 82% 28%, rgba(17, 150, 85, 0.26) 0%, transparent 52%),
        linear-gradient(145deg, #070B0E 0%, #0E141B 62%, #13222E 100%);
}
.category-card-icon i {
    font-size: clamp(46px, 7vw, 60px);
    color: #38BDF8;
    opacity: 0.95;
    filter: drop-shadow(0 8px 22px rgba(13, 133, 184, 0.35));
    transition: transform 0.3s ease, color 0.3s ease;
}
.category-card:nth-child(even) .category-card-icon i {
    color: #34D399;
    filter: drop-shadow(0 8px 22px rgba(17, 150, 85, 0.35));
}
.category-card:hover .category-card-icon i {
    transform: scale(1.08);
}
.category-card-bottom { position: absolute; bottom: 0; left: 0; right: 0; padding: 22px; background: linear-gradient(transparent, rgba(7, 11, 14, 0.92)); z-index: 2; }
.category-card-info { }
.category-card-name { font-size: 16px; font-weight: 700; color: #fff; display: block; margin-bottom: 4px; }
.category-card-desc { display: none; }
.category-card-link { font-size: 12px; color: rgba(255,255,255,0.85); font-weight: 500; display: inline-flex; align-items: center; gap: 5px; }
.category-card-arrow { display: none; }
@media (max-width: 992px) { .categories-grid { grid-template-columns: repeat(2, 1fr); } .category-card { height: 220px; } }
@media (max-width: 480px) { .categories-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; } .category-card { height: 200px; border-radius: 12px; } .category-card-image { height: 100%; object-fit: cover; object-position: center; } .category-card-name { font-size: 14px; } .category-card-bottom { padding: 14px; } }

/* Best Sellers */
.home-products { padding: 45px 0; background: #fff; }

/* Mega Deals */
.home-mega-deals { padding: 45px 0; background: linear-gradient(135deg, #F4F8FA 0%, #fff 50%, #E6F4FA 100%); }
.mega-deals-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
.mega-deals-header .mega-title { display: flex; align-items: center; gap: 10px; }
.mega-deals-header .mega-title h2 { font-size: 1.2rem; font-weight: 700; color: #1a1a2e; }
.mega-deals-header .mega-title .fire-icon { font-size: 22px; color: #ef4444; animation: pulse 1.5s infinite; }
@keyframes pulse { 0%,100% { transform: scale(1); } 50% { transform: scale(1.15); } }
.mega-deals-header .mega-badge { background: #ef4444; color: #fff; font-size: 10px; font-weight: 700; padding: 4px 10px; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.5px; }
.mega-deals-header a { font-size: 13px; color: var(--blue-primary); text-decoration: none; font-weight: 600; display: flex; align-items: center; gap: 5px; }
.mega-deals-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
.mega-deal-card { background: #fff; border: 1px solid #eee; border-radius: 12px; overflow: hidden; transition: all 0.3s; position: relative; display: flex; flex-direction: column; }
.mega-deal-card:hover { transform: translateY(-4px); box-shadow: 0 8px 28px rgba(0,0,0,0.08); border-color: #ef4444; }
.mega-deal-img-wrap { position: relative; background: #f8f9fb; padding: 16px; }
.mega-deal-img-wrap img { width: 100%; height: 160px; object-fit: contain; }
.mega-deal-img-wrap .deal-discount { position: absolute; top: 10px; left: 10px; background: #ef4444; color: #fff; font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 4px; }
.mega-deal-body { padding: 14px; flex: 1; display: flex; flex-direction: column; }
.mega-deal-category { font-size: 10px; color: var(--blue-primary); font-weight: 600; text-transform: uppercase; margin-bottom: 4px; }
.mega-deal-title { font-size: 13px; font-weight: 600; color: #1a1a2e; margin-bottom: 8px; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-decoration: none; }
.mega-deal-title:hover { color: var(--blue-primary); }
.mega-deal-pricing { margin-top: auto; display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
.mega-deal-pricing .deal-price { font-size: 16px; font-weight: 800; color: #ef4444; }
.mega-deal-pricing .original-price { font-size: 12px; color: #bbb; text-decoration: line-through; }
.mega-deal-btn { display: flex; align-items: center; justify-content: center; gap: 6px; padding: 10px; background: #ef4444; color: #fff; border: none; border-radius: 8px; font-size: 11px; font-weight: 600; cursor: pointer; transition: all 0.2s; width: 100%; font-family: 'Poppins', sans-serif; }
.mega-deal-btn:hover { background: #dc2626; }
@media (max-width: 992px) { .mega-deals-grid { grid-template-columns: repeat(3, 1fr); } }
@media (max-width: 768px) { .mega-deals-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; } .mega-deal-img-wrap img { height: 120px; } }
.products-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }

/* ===== Skincare split promo ===== */
.skincare-split {
    padding: clamp(40px, 6vw, 64px) 0;
    background: #fff;
}
.skincare-split-wrap {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    min-height: clamp(420px, 42vw, 520px);
    border-radius: clamp(16px, 2.5vw, 24px);
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 46, 120, 0.1);
}
.skincare-split-content {
    padding: clamp(32px, 5vw, 52px) clamp(28px, 4vw, 48px);
    background: #0D85B8;
    color: #fff;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    overflow: hidden;
}
.skincare-split-content::before {
    content: '';
    position: absolute;
    width: 280px;
    height: 280px;
    top: -80px;
    right: -60px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.06);
    pointer-events: none;
}
.skincare-split-content::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 180px;
    bottom: -40px;
    left: -40px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.04);
    pointer-events: none;
}
.skincare-split-tag {
    position: relative;
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.75);
    margin-bottom: 16px;
}
.skincare-split-tag::before {
    content: '';
    display: inline-block;
    width: 28px;
    height: 2px;
    background: rgba(255, 255, 255, 0.5);
    vertical-align: middle;
    margin-right: 12px;
}
.skincare-split-content h2 {
    position: relative;
    font-size: clamp(1.75rem, 4vw, 2.5rem);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.03em;
    margin-bottom: 16px;
}
.skincare-split-lead {
    position: relative;
    font-size: clamp(14px, 1.8vw, 15px);
    color: rgba(255, 255, 255, 0.82);
    line-height: 1.75;
    margin-bottom: 28px;
    max-width: 420px;
}
.skincare-split-list {
    position: relative;
    list-style: none;
    margin: 0 0 32px;
    padding: 0;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px 20px;
}
.skincare-split-list li {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.95);
}
.skincare-split-list li i {
    width: 28px;
    height: 28px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.15);
    font-size: 11px;
}
.skincare-split-btns {
    position: relative;
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}
.skincare-split-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 14px 26px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    border-radius: 8px;
    transition: transform 0.2s, background 0.2s, color 0.2s;
}
.skincare-split-btn--fill {
    background: #fff;
    color: #0E141B;
}
.skincare-split-btn--fill:hover {
    transform: translateY(-2px);
    color: #0E141B;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
}
.skincare-split-btn--line {
    background: transparent;
    color: #fff;
    border: 1.5px solid rgba(255, 255, 255, 0.45);
}
.skincare-split-btn--line:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: #fff;
    color: #fff;
}
.skincare-split-media {
    position: relative;
    background: #f0f4fa;
    min-height: 280px;
}
.skincare-split-media img {
    width: 100%;
    height: 100%;
    min-height: inherit;
    object-fit: cover;
    object-position: center top;
    display: block;
}
.split-banner-grid {
    width: 100%;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}
.split-banner-card {
    position: relative;
    display: flex;
    align-items: flex-end;
    min-height: 148px;
    border-radius: 14px;
    overflow: hidden;
    text-decoration: none;
    color: #fff;
    border: 1px solid rgba(255,255,255,0.14);
}
.skincare-split-media .split-banner-card img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    min-height: 0;
    object-fit: cover;
    object-position: center;
    transition: transform 0.4s ease;
}
.split-banner-card:hover img { transform: scale(1.06); }
.split-banner-card .split-banner-copy {
    position: relative;
    z-index: 1;
    width: 100%;
    padding: 36px 12px 12px;
    background: linear-gradient(180deg, transparent 0%, rgba(4, 6, 8, 0.9) 78%);
}
.split-banner-card strong { display: block; font-size: 13px; margin-bottom: 2px; color: #fff; }
.split-banner-card em { display: block; font-style: normal; font-size: 11px; line-height: 1.35; color: rgba(255,255,255,0.86); }
.skincare-split-trust {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 1px;
    margin-top: 1px;
    background: #e8eef8;
    border-radius: 0 0 clamp(16px, 2.5vw, 24px) clamp(16px, 2.5vw, 24px);
    overflow: hidden;
    box-shadow: 0 12px 40px rgba(0, 46, 120, 0.06);
}
.skincare-split-trust a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 18px 20px;
    background: #fff;
    text-decoration: none;
    color: inherit;
    transition: background 0.2s;
}
.skincare-split-trust a:hover {
    background: #f8fafd;
}
.skincare-split-trust i {
    font-size: 18px;
    color: #0D85B8;
    flex-shrink: 0;
}
.skincare-split-trust strong {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.3;
}
.skincare-split-trust span {
    font-size: 10px;
    color: #94a3b8;
    line-height: 1.35;
}
@media (max-width: 992px) {
    .skincare-split-wrap {
        grid-template-columns: 1fr;
        min-height: 0;
    }
    .skincare-split-media {
        display: none;
    }
    .skincare-split-trust {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 576px) {
    .skincare-split-list {
        grid-template-columns: 1fr;
    }
    .skincare-split-btns {
        flex-direction: column;
    }
    .skincare-split-btn {
        width: 100%;
    }
    .skincare-split-trust {
        grid-template-columns: 1fr;
    }
}

/* Trust Strip */
.trust-strip { background: var(--light-bg); border-top: 1px solid #eee; border-bottom: 1px solid #eee; padding: 24px 0; }
.trust-strip-grid { display: flex; justify-content: center; gap: 50px; flex-wrap: nowrap; }
.trust-strip-item { display: flex; align-items: center; gap: 10px; }
.trust-strip-item i { font-size: 24px; color: var(--blue-primary); }
.trust-strip-item div strong { display: block; font-size: 12px; color: var(--text-dark); font-weight: 700; }
.trust-strip-item div span { font-size: 10px; color: #777; }

/* About Preview — editorial overlap layout */
.home-about {
    padding: clamp(32px, 5vw, 48px) 0;
    background: #f4f7fc;
    position: relative;
    overflow: hidden;
}
.home-about::before {
    content: '';
    position: absolute;
    width: 520px;
    height: 520px;
    top: -180px;
    right: -120px;
    background: radial-gradient(circle, rgba(13, 133, 184, 0.07) 0%, transparent 68%);
    pointer-events: none;
}
.home-about-shell {
    position: relative;
    display: grid;
    grid-template-columns: 1fr;
    gap: 0;
}
.home-about-panel {
    position: relative;
    z-index: 3;
    padding: 0 4px;
    display: flex;
    min-height: 0;
}
.home-about-panel-inner {
    background: #fff;
    border-radius: 18px;
    padding: clamp(20px, 3vw, 26px);
    box-shadow: 0 16px 40px rgba(0, 41, 104, 0.08);
    border: 1px solid rgba(13, 133, 184, 0.08);
    width: 100%;
    display: flex;
    flex-direction: column;
}
.home-about-copy {
    flex-shrink: 0;
}
.home-about-tag {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #0D85B8;
    margin-bottom: 10px;
}
.home-about-tag::before {
    content: '';
    width: 28px;
    height: 2px;
    background: #0D85B8;
    border-radius: 2px;
}
.home-about-panel h2 {
    font-size: clamp(1.35rem, 3vw, 1.75rem);
    font-weight: 800;
    color: #0f172a;
    line-height: 1.2;
    letter-spacing: -0.02em;
    margin: 0 0 10px;
}
.home-about-panel h2 em {
    font-style: normal;
    color: #0D85B8;
}
.home-about-lead {
    font-size: 14px;
    color: #334155;
    line-height: 1.65;
    margin: 0 0 8px;
    font-weight: 500;
}
.home-about-text {
    font-size: 13px;
    color: #64748b;
    line-height: 1.65;
    margin: 0 0 16px;
}
.home-about-facts {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 8px;
    margin-bottom: 12px;
    flex: 1;
    align-content: center;
}
.home-about-fact {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 12px;
    border-radius: 12px;
    background: linear-gradient(135deg, #F8FAFF 0%, #DCF5E9 100%);
    border: 1px solid #E6F4FA;
    min-width: 0;
}
.home-about-fact i {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background: #0D85B8;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
    box-shadow: 0 4px 12px rgba(13, 133, 184, 0.18);
}
.home-about-fact div {
    min-width: 0;
}
.home-about-fact strong {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 2px;
    line-height: 1.3;
}
.home-about-fact span {
    display: block;
    font-size: 11px;
    color: #64748b;
    line-height: 1.4;
}
.home-about-cta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    margin-top: auto;
    flex-shrink: 0;
}
.home-about-cta a {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 18px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
}
.home-about-cta .btn-main {
    background: #0D85B8;
    color: #fff;
    box-shadow: 0 10px 24px rgba(13, 133, 184, 0.28);
}
.home-about-cta .btn-main:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 30px rgba(13, 133, 184, 0.34);
    color: #fff;
}
.home-about-cta .btn-ghost {
    background: transparent;
    color: #0D85B8;
    border: 1.5px solid #D1E2EC;
}
.home-about-cta .btn-ghost:hover {
    background: #DCF5E9;
}
.home-about-photo {
    position: relative;
    height: 220px;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.12);
}
.home-about-photo img {
    width: 100%;
    height: 100%;
    min-height: 0;
    object-fit: cover;
    object-position: center top;
    display: block;
}
.home-about-photo-overlay {
    position: absolute;
    inset: 0;
    background: rgba(7, 11, 14, 0.72);
    pointer-events: none;
}
.home-about-photo-meta {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 2;
    padding: 14px 16px;
    color: #fff;
}
.home-about-photo-meta p {
    margin: 0;
    font-size: 12px;
    line-height: 1.5;
    color: rgba(255, 255, 255, 0.92);
    max-width: 420px;
    display: flex;
    align-items: flex-start;
    gap: 8px;
}
.home-about-photo-meta p i {
    margin-top: 2px;
    flex-shrink: 0;
    font-size: 13px;
}
.home-about-strip {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0;
    margin-top: 18px;
    background: #fff;
    border-radius: 16px;
    border: 1px solid #E6F4FA;
    overflow: hidden;
    box-shadow: 0 12px 32px rgba(7, 11, 14, 0.06);
}
.home-about-strip-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 14px;
    border-right: 1px solid #EEF2F8;
    min-width: 0;
}
.home-about-strip-item:last-child { border-right: none; }
.home-about-strip-item i {
    color: #0D85B8;
    font-size: 18px;
    flex-shrink: 0;
}
.home-about-strip-item strong {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 2px;
}
.home-about-strip-item span {
    display: block;
    font-size: 11px;
    color: #64748b;
    line-height: 1.35;
}
@media (min-width: 992px) {
    .home-about-shell {
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        gap: 24px;
        align-items: stretch;
    }
    .home-about-panel,
    .home-about-photo {
        height: 380px;
        min-height: 380px;
        max-height: 380px;
    }
    .home-about-panel {
        margin-bottom: 0;
        padding: 0;
    }
    .home-about-panel-inner {
        padding: 22px 24px;
        height: 100%;
        min-height: 0;
    }
    .home-about-photo img {
        height: 100%;
    }
}
@media (max-width: 991px) {
    .home-about-shell {
        gap: 20px;
    }
    .home-about-panel {
        margin-bottom: 0;
        order: 2;
    }
    .home-about-photo {
        order: 1;
    }
    .home-about-strip {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .home-about-strip-item:nth-child(2) { border-right: none; }
    .home-about-strip-item:nth-child(-n+2) { border-bottom: 1px solid #EEF2F8; }
}
@media (max-width: 576px) {
    .home-about-facts {
        grid-template-columns: 1fr;
    }
    .home-about-cta {
        flex-direction: column;
    }
    .home-about-cta a {
        width: 100%;
        justify-content: center;
    }
    .home-about-strip {
        grid-template-columns: 1fr;
    }
    .home-about-strip-item {
        border-right: none;
        border-bottom: 1px solid #EEF2F8;
    }
    .home-about-strip-item:last-child {
        border-bottom: none;
    }
}

/* Testimonials */
.home-testimonials { padding: 50px 0; background: var(--light-bg); }
.testimonials-slider-wrap { position: relative; max-width: 700px; margin: 0 auto; }
.testimonials-slider { position: relative; width: 100%; min-height: 280px; }
.testimonial-card {
    background: #fff; border: 1px solid #eee; border-radius: 16px; padding: 36px; text-align: center;
    box-shadow: 0 4px 16px rgba(0,0,0,0.04); position: absolute; top: 0; left: 0; width: 100%;
    min-height: 260px; display: flex; flex-direction: column; justify-content: center;
    opacity: 0; visibility: hidden; pointer-events: none;
    transition: opacity 0.35s ease, visibility 0.35s ease;
    box-sizing: border-box;
}
.testimonial-card.active {
    opacity: 1; visibility: visible; pointer-events: auto;
}
.testimonial-card::before { content: '\201C'; position: absolute; top: 14px; left: 28px; font-size: 4rem; color: var(--blue-light); font-family: Georgia, serif; line-height: 1; }
.testimonial-stars { color: #f5a623; font-size: 16px; margin-bottom: 16px; letter-spacing: 2px; }
.testimonial-text {
    font-size: 14px; color: #444; line-height: 1.8; margin-bottom: 20px; font-style: italic;
    position: relative; z-index: 1;
    display: -webkit-box; -webkit-line-clamp: 5; -webkit-box-orient: vertical;
    overflow: hidden; min-height: calc(1.8em * 3);
}
.testimonial-divider { width: 40px; height: 2px; background: var(--blue-primary); margin: 0 auto 16px; border-radius: 2px; }
.testimonial-author { display: flex; align-items: center; gap: 12px; justify-content: center; }
.testimonial-avatar { width: 42px; height: 42px; border-radius: 50%; background: var(--blue-primary); color: #fff; display: flex; align-items: center; justify-content: center; font-size: 15px; font-weight: 700; flex-shrink: 0; }
.testimonial-author-info h4 { font-size: 13px; font-weight: 700; color: var(--text-dark); text-align: left; }
.testimonial-author-info span { font-size: 11px; color: #888; }
.testimonials-nav { display: flex; justify-content: center; gap: 12px; margin-top: 20px; }
.testimonial-arrow { width: 38px; height: 38px; border-radius: 50%; border: 1.5px solid #ddd; background: #fff; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 13px; color: var(--blue-primary); transition: all 0.2s; }
.testimonial-arrow:hover { background: var(--blue-primary); color: #fff; border-color: var(--blue-primary); }

/* Responsive */
@media (max-width: 992px) {
    .products-grid { grid-template-columns: repeat(3, 1fr); }
    .home-about-grid { grid-template-columns: 1fr; }
    .brands-grid { gap: 20px; }
    .trust-strip-grid { gap: 24px; }
}

@media (max-width: 768px) {
    .products-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .categories-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
    .category-card-image { height: 100%; object-fit: cover; object-position: center; }
    .trust-strip-grid { gap: 16px; overflow-x: auto; flex-wrap: nowrap; padding: 0 10px; scrollbar-width: none; }
    .trust-strip-grid::-webkit-scrollbar { display: none; }
    .trust-strip-item { flex-shrink: 0; }
    .trust-strip-item.hide-mobile { display: none; }
    .banner-dots { display: none; }
    .banner-arrows { display: none; }
    .brands-grid { gap: 16px; }
    .brand-item { font-size: 14px; }
    .home-about-polaroid { max-width: 240px; }
    .brands-all-img { max-height: none; width: 100%; height: auto; }
    .brands-card { padding: 16px 14px; }
}

/* Dark mode overrides */
html[data-theme="dark"] .category-icon-item { color: var(--text-primary); }
html[data-theme="dark"] .category-icon-label { color: var(--text-primary); }
html[data-theme="dark"] .category-icon-circle i { color: var(--eths-blue-glow); }
html[data-theme="dark"] .category-icon-item:nth-child(even) .category-icon-circle i { color: var(--eths-green-glow); }
html[data-theme="dark"] .category-icon-item:hover .category-icon-label { color: var(--eths-blue-glow); }

html[data-theme="dark"] .brands-strip,
html[data-theme="dark"] .home-categories,
html[data-theme="dark"] .home-mega-deals,
html[data-theme="dark"] .home-about,
html[data-theme="dark"] .skincare-split {
    background: var(--bg-page);
}

html[data-theme="dark"] .home-section-icon.collections {
    background: rgba(56, 189, 248, 0.14);
    color: var(--eths-blue-glow);
}

html[data-theme="dark"] .home-section-icon.popular {
    background: rgba(251, 191, 36, 0.16);
    color: #FBBF24;
}

html[data-theme="dark"] .mega-deals-header .mega-title h2,
html[data-theme="dark"] .mega-deal-title,
html[data-theme="dark"] .skincare-split-trust strong,
html[data-theme="dark"] .home-about-panel h2,
html[data-theme="dark"] .home-about-fact strong,
html[data-theme="dark"] .home-about-strip-item strong {
    color: var(--text-primary);
}

html[data-theme="dark"] .mega-deal-img-wrap,
html[data-theme="dark"] .skincare-split-media,
html[data-theme="dark"] .skincare-split-trust {
    background: var(--bg-elevated);
}

html[data-theme="dark"] .skincare-split-trust a,
html[data-theme="dark"] .home-about-panel-inner,
html[data-theme="dark"] .home-about-strip {
    background: var(--card-bg);
    border-color: var(--border-color);
    color: var(--text-body);
}

html[data-theme="dark"] .skincare-split-trust a:hover {
    background: var(--bg-elevated);
}

html[data-theme="dark"] .skincare-split-trust i,
html[data-theme="dark"] .home-about-tag,
html[data-theme="dark"] .home-about-panel h2 em,
html[data-theme="dark"] .home-about-strip-item i,
html[data-theme="dark"] .home-about-cta .btn-ghost {
    color: var(--eths-blue-glow);
}

html[data-theme="dark"] .home-about-lead,
html[data-theme="dark"] .testimonial-text {
    color: var(--text-body);
}

html[data-theme="dark"] .home-about-text,
html[data-theme="dark"] .home-about-fact span,
html[data-theme="dark"] .home-about-strip-item span {
    color: var(--text-muted);
}

html[data-theme="dark"] .home-about-fact {
    background: var(--bg-elevated);
    border: 1px solid var(--border-color);
}

html[data-theme="dark"] .home-about-cta .btn-ghost:hover {
    background: rgba(56, 189, 248, 0.14);
}
</style>

<!-- Banner Slider -->
<section class="home-banner">
    <?php if (!empty($banners)): ?>
    <div class="banner-viewport">
    <div class="banner-slider" id="bannerSlider">
        <?php foreach ($banners as $idx => $banner):
            $bannerTitle = trim((string)($banner['title'] ?? ''));
            if ($bannerTitle === '') {
                $bannerTitle = 'Farm Equipment for Every Season';
            }
            $bannerHref = trim((string)($banner['link'] ?? ''));
            if ($bannerHref === '') {
                $bannerHref = BASE_URL . 'shop.php';
            } elseif (!preg_match('#^https?://#i', $bannerHref)) {
                $bannerHref = BASE_URL . ltrim($bannerHref, '/');
            }
        ?>
        <div class="banner-slide">
            <img src="<?php echo htmlspecialchars(media_image_url($banner['image'])); ?>"
                 alt="<?php echo htmlspecialchars($bannerTitle); ?>"
                 <?php if ($idx === 0): ?>fetchpriority="high" loading="eager" decoding="sync"<?php else: ?>loading="lazy" decoding="async"<?php endif; ?>>
            <div class="banner-caption">
                <span class="banner-caption-badge"><i class="fas fa-tractor"></i> <span class="banner-badge-full"><?php echo htmlspecialchars(STORE_TAGLINE); ?></span><span class="banner-badge-short">ETHS.LK</span></span>
                <h2><?php echo htmlspecialchars($bannerTitle); ?></h2>
                <p>Poultry, livestock, agriculture, fencing, electrical, and food processing equipment — delivered island wide by <?php echo htmlspecialchars(STORE_OWNER); ?>.</p>
                <p class="banner-caption-short">Poultry, livestock and farm equipment, delivered island wide across Sri Lanka.</p>
                <div class="banner-caption-btns">
                    <a class="banner-btn-shop" href="<?php echo htmlspecialchars($bannerHref); ?>">Shop Now <i class="fas fa-arrow-right"></i></a>
                    <a class="banner-btn-contact" href="<?php echo BASE_URL; ?>contact.php"><i class="fas fa-headset"></i> Contact Us</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
    </div>
    <div class="banner-dots" id="bannerDots">
        <?php foreach ($banners as $idx => $b): ?>
        <span class="banner-dot <?php echo $idx === 0 ? 'active' : ''; ?>" onclick="goToSlide(<?php echo $idx; ?>)"></span>
        <?php endforeach; ?>
    </div>
    <div class="banner-arrows">
        <span class="banner-arrow" onclick="prevSlide()"><i class="fas fa-chevron-left"></i></span>
        <span class="banner-arrow" onclick="nextSlide()"><i class="fas fa-chevron-right"></i></span>
    </div>
    <?php else: ?>
    <div class="lumak-hero-fallback">
        <div class="container lumak-hero-grid">
            <div class="lumak-hero-text">
                <span class="lumak-hero-badge"><i class="fas fa-tractor"></i> <?php echo STORE_TAGLINE; ?></span>
                <h1>Welcome to <span class="lumak-gradient">ETHS.LK</span></h1>
                <p>Sri Lanka's trusted supplier of Poultry Farming, Animal Farming, Agriculture &amp; Gardening, Electrical Accessories, Animal Fencing, and Food Processing Equipment by <?php echo STORE_OWNER; ?>.</p>
                <div class="lumak-hero-btns">
                    <a href="<?php echo BASE_URL; ?>shop.php" class="lumak-btn-primary">Shop Equipment <i class="fas fa-arrow-right"></i></a>
                    <a href="<?php echo BASE_URL; ?>contact.php" class="lumak-btn-outline"><i class="fas fa-headset"></i> Contact Us</a>
                </div>
            </div>
            <div class="lumak-hero-showcase">
                <div class="lumak-hero-showcase-head">
                    <img src="<?php echo asset_image_url('assets/images/logobottom.png'); ?>" alt="<?php echo STORE_OWNER; ?>">
                    <span class="lumak-hero-showcase-tag">6 Core Divisions</span>
                </div>
                <div class="lumak-hero-showcase-grid">
                    <a href="<?php echo BASE_URL; ?>shop.php?category=poultry-farming" class="lumak-hero-cat-pill"><i class="fas fa-egg"></i><span>Poultry Farming</span></a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=animal-farming" class="lumak-hero-cat-pill"><i class="fas fa-paw"></i><span>Animal Farming</span></a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=agriculture-gardening" class="lumak-hero-cat-pill"><i class="fas fa-seedling"></i><span>Agriculture &amp; Garden</span></a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=electronics-electrical-accessories" class="lumak-hero-cat-pill"><i class="fas fa-microchip"></i><span>Electrical &amp; Control</span></a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=animal-fencing-security" class="lumak-hero-cat-pill"><i class="fas fa-bolt"></i><span>Fencing &amp; Security</span></a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=food-processing-equipment" class="lumak-hero-cat-pill"><i class="fas fa-cogs"></i><span>Food Processing</span></a>
                </div>
            </div>
        </div>
    </div>
    <style>
    .lumak-hero-fallback { padding: 52px 0 130px; min-height: 410px; background: radial-gradient(rgba(56,189,248,0.12) 1px, transparent 1px), linear-gradient(135deg, #040608 0%, #070B0E 48%, #0E141B 100%); background-size: 24px 24px, 100% 100%; position: relative; overflow: hidden; color: #fff; }
    .lumak-hero-fallback::before { content: ''; position: absolute; inset: 0; background: radial-gradient(circle at 16% 24%, rgba(17, 150, 85, 0.34) 0%, transparent 48%), radial-gradient(circle at 86% 74%, rgba(13, 133, 184, 0.38) 0%, transparent 46%); pointer-events: none; }
    .lumak-hero-grid { display: grid; grid-template-columns: 1.08fr 0.92fr; gap: 36px; align-items: center; position: relative; z-index: 1; }
    .lumak-hero-badge { display: inline-flex; align-items: center; gap: 8px; background: rgba(17, 150, 85, 0.18); border: 1px solid rgba(52, 211, 153, 0.38); color: #34D399; font-size: 11px; font-weight: 700; letter-spacing: 0.04em; padding: 7px 15px; border-radius: 999px; margin-bottom: 18px; backdrop-filter: blur(8px); }
    .lumak-hero-text h1 { font-size: clamp(1.9rem, 3.6vw, 2.55rem); font-weight: 800; color: #ffffff; line-height: 1.16; margin-bottom: 14px; letter-spacing: -0.02em; }
    .lumak-gradient { background: linear-gradient(90deg, #38BDF8 0%, #34D399 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
    .lumak-hero-text p { font-size: 14.5px; color: rgba(255,255,255,0.82); margin-bottom: 26px; line-height: 1.72; }
    .lumak-hero-btns { display: flex; gap: 12px; flex-wrap: wrap; }
    .lumak-btn-primary { display: inline-flex; align-items: center; gap: 8px; padding: 13px 28px; background: linear-gradient(135deg, #0D85B8 0%, #119655 100%); color: #ffffff; border-radius: 12px; font-size: 14px; font-weight: 600; text-decoration: none; transition: all 0.3s; box-shadow: 0 10px 26px rgba(13, 133, 184, 0.32); }
    .lumak-btn-primary:hover { transform: translateY(-2px); filter: brightness(1.08); box-shadow: 0 14px 30px rgba(17, 150, 85, 0.42); color: #fff; }
    .lumak-btn-outline { display: inline-flex; align-items: center; gap: 8px; padding: 13px 28px; background: rgba(255,255,255,0.06); color: #ffffff; border: 1.5px solid rgba(56,189,248,0.42); border-radius: 12px; font-size: 14px; font-weight: 600; text-decoration: none; transition: all 0.3s; backdrop-filter: blur(8px); }
    .lumak-btn-outline:hover { background: rgba(56,189,248,0.16); border-color: #38BDF8; color: #fff; }
    .lumak-hero-showcase { background: rgba(14, 20, 27, 0.88); backdrop-filter: blur(16px); border-radius: 22px; padding: 22px; box-shadow: 0 24px 60px rgba(0, 0, 0, 0.48), inset 0 1px 0 rgba(255,255,255,0.08); border: 1px solid rgba(56, 189, 248, 0.24); }
    .lumak-hero-showcase-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 14px; margin-bottom: 14px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
    .lumak-hero-showcase-head img { height: 48px; width: auto; object-fit: contain; }
    .lumak-hero-showcase-tag { font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.08em; padding: 5px 10px; border-radius: 999px; background: rgba(52, 211, 153, 0.14); color: #34D399; border: 1px solid rgba(52, 211, 153, 0.28); white-space: nowrap; }
    .lumak-hero-showcase-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .lumak-hero-cat-pill { display: flex; align-items: center; gap: 10px; padding: 11px 12px; border-radius: 12px; background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.08); color: #ffffff; font-size: 12px; font-weight: 600; text-decoration: none; transition: all 0.22s ease; }
    .lumak-hero-cat-pill i { width: 30px; height: 30px; border-radius: 9px; background: rgba(13, 133, 184, 0.22); color: #38BDF8; display: flex; align-items: center; justify-content: center; font-size: 13px; flex-shrink: 0; border: 1px solid rgba(56, 189, 248, 0.28); }
    .lumak-hero-cat-pill:nth-child(even) i { background: rgba(17, 150, 85, 0.22); color: #34D399; border-color: rgba(52, 211, 153, 0.28); }
    .lumak-hero-cat-pill:hover { background: rgba(13, 133, 184, 0.18); border-color: rgba(56, 189, 248, 0.5); transform: translateY(-2px); color: #fff; }
    @media (max-width: 768px) { .lumak-hero-grid { grid-template-columns: 1fr; text-align: center; } .lumak-hero-btns { justify-content: center; } .lumak-hero-showcase-head { justify-content: center; flex-wrap: wrap; } .lumak-hero-showcase-grid { grid-template-columns: 1fr; } }
    </style>
    <?php endif; ?>
</section>

<?php
$iconBarItems = [];
foreach ($categoryIconBarConfig as $cfg) {
    $slug = '';
    if (!empty($cfg['link'])) {
        $iconBarItems[] = [
            'name' => $cfg['name'],
            'short' => $cfg['short'] ?? $cfg['name'],
            'icon' => $cfg['icon'],
            'link' => $cfg['link'],
            'slug' => '',
        ];
        continue;
    }
    if (!empty($categories)) {
        foreach ($categories as $cat) {
            $catSlug = strtolower($cat['slug'] ?? '');
            $catName = strtolower($cat['name'] ?? '');
            foreach ($cfg['keywords'] as $kw) {
                if ($catSlug === $kw || strpos($catSlug, $kw) !== false || strpos($catName, str_replace('-', ' ', $kw)) !== false) {
                    $slug = $cat['slug'];
                    break 2;
                }
            }
        }
    }
    $iconBarItems[] = [
        'name' => $cfg['name'],
        'short' => $cfg['short'] ?? $cfg['name'],
        'icon' => $cfg['icon'],
        'slug' => $slug,
        'link' => '',
    ];
}
?>

<!-- Category Icon Bar (half over banner, half over content) -->
<div class="category-icon-bar-section">
    <div class="container">
        <div class="category-icon-bar" data-animate="zoom">
            <?php foreach ($iconBarItems as $item):
                $href = !empty($item['link'])
                    ? BASE_URL . $item['link']
                    : (!empty($item['slug'])
                        ? BASE_URL . 'shop.php?category=' . htmlspecialchars($item['slug'])
                        : BASE_URL . 'shop.php');
            ?>
            <a href="<?php echo $href; ?>" class="category-icon-item">
                <div class="category-icon-circle"><i class="fas <?php echo $item['icon']; ?>"></i></div>
                <span class="category-icon-label">
                    <span class="label-full"><?php echo htmlspecialchars($item['name']); ?></span>
                    <span class="label-short"><?php echo htmlspecialchars($item['short'] ?? $item['name']); ?></span>
                </span>
            </a>
            <?php endforeach; ?>
            </div>
            </div>
        </div>

<!-- Weekly Deals -->
<?php if ($megaDealsEnabled && !empty($megaDeals)): ?>
<section class="home-mega-deals">
    <div class="container">
        <div class="mega-deals-header" data-animate="up">
            <div class="mega-title">
                <i class="fas fa-fire fire-icon"></i>
                <h2>Weekly Deals</h2>
                <span class="mega-badge">HOT</span>
            </div>
            <a href="<?php echo BASE_URL; ?>shop.php?deals=hot-deals">View All <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="mega-deals-grid">
            <?php foreach ($megaDeals as $dealIndex => $deal): ?>
            <div class="mega-deal-card" data-animate="up" style="--d: <?php echo (int)$dealIndex; ?>">
                <div class="mega-deal-img-wrap">
                    <a href="<?php echo BASE_URL; ?>product.php?slug=<?php echo htmlspecialchars($deal['slug']); ?>">
                        <?php if ($deal['image']): ?>
                        <img src="<?php echo htmlspecialchars(media_image_url($deal['image'])); ?>" alt="<?php echo htmlspecialchars($deal['name']); ?>" loading="lazy">
                        <?php else: ?>
                        <img src="<?php echo asset_image_url('assets/images/logo.png'); ?>" alt="" style="opacity:0.3;">
                        <?php endif; ?>
                    </a>
                    <span class="deal-discount"><?php echo round((($deal['original_price'] - $deal['deal_price']) / $deal['original_price']) * 100); ?>% OFF</span>
                </div>
                <div class="mega-deal-body">
                    <span class="mega-deal-category"><?php echo htmlspecialchars($deal['category_name'] ?? ''); ?></span>
                    <a href="<?php echo BASE_URL; ?>product.php?slug=<?php echo htmlspecialchars($deal['slug']); ?>" class="mega-deal-title">
                        <?php echo htmlspecialchars($deal['name']); ?>
                    </a>
                    <div class="mega-deal-pricing">
                        <span class="deal-price"><?php echo format_price($deal['deal_price']); ?></span>
                        <span class="original-price"><?php echo format_price($deal['original_price']); ?></span>
                    </div>
                    <form action="<?php echo BASE_URL; ?>controllers/CartController.php" method="POST">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $deal['product_id']; ?>">
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="redirect_url" value="<?php echo BASE_URL; ?>">
                        <button type="submit" class="mega-deal-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Popular Categories -->
<section class="home-categories">
    <div class="container">
        <div class="home-section-title" data-animate="up">
            <span class="section-title-label">
                <span class="home-section-icon collections" aria-hidden="true"><i class="fas fa-layer-group"></i></span>
                Shop By Collection
            </span>
            <a href="<?php echo BASE_URL; ?>shop.php">View All Categories <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="categories-grid">
            <?php if (!empty($categories)): ?>
                <?php foreach (array_slice($categories, 0, 6) as $catIndex => $cat):
                    $catIcon = resolve_category_icon($cat['name'] ?? '', $cat['slug'] ?? '', $categoryIconBarConfig);
                ?>
                <a href="<?php echo BASE_URL; ?>shop.php?category=<?php echo htmlspecialchars($cat['slug']); ?>" class="category-card" data-animate="up" style="--d: <?php echo (int)$catIndex; ?>">
                    <?php if (!empty($cat['image'])): ?>
                    <img src="<?php echo htmlspecialchars(media_image_url($cat['image'])); ?>" alt="<?php echo htmlspecialchars($cat['name']); ?>" class="category-card-image" loading="lazy">
                    <?php else: ?>
                    <div class="category-card-icon"><i class="fas <?php echo htmlspecialchars($catIcon); ?>"></i></div>
                    <?php endif; ?>
                    <div class="category-card-bottom">
                        <div class="category-card-info">
                            <span class="category-card-name"><?php echo htmlspecialchars($cat['name']); ?></span>
                            <span class="category-card-link">Shop Now <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </div>
                </a>
                <?php endforeach; ?>
            <?php else: ?>
                <a href="<?php echo BASE_URL; ?>shop.php?category=poultry-farming" class="category-card">
                    <div class="category-card-icon"><i class="fas fa-egg"></i></div>
                    <div class="category-card-bottom"><div class="category-card-info"><span class="category-card-name">Poultry Farming</span><span class="category-card-link">Shop Now <i class="fas fa-arrow-right"></i></span></div></div>
                </a>
                <a href="<?php echo BASE_URL; ?>shop.php?category=animal-farming" class="category-card">
                    <div class="category-card-icon"><i class="fas fa-paw"></i></div>
                    <div class="category-card-bottom"><div class="category-card-info"><span class="category-card-name">Animal Farming</span><span class="category-card-link">Shop Now <i class="fas fa-arrow-right"></i></span></div></div>
                </a>
                <a href="<?php echo BASE_URL; ?>shop.php?category=agriculture-gardening" class="category-card">
                    <div class="category-card-icon"><i class="fas fa-seedling"></i></div>
                    <div class="category-card-bottom"><div class="category-card-info"><span class="category-card-name">Agriculture &amp; Gardening</span><span class="category-card-link">Shop Now <i class="fas fa-arrow-right"></i></span></div></div>
                </a>
                <a href="<?php echo BASE_URL; ?>shop.php?category=electronics-electrical-accessories" class="category-card">
                    <div class="category-card-icon"><i class="fas fa-microchip"></i></div>
                    <div class="category-card-bottom"><div class="category-card-info"><span class="category-card-name">Electronics &amp; Electrical Accessories</span><span class="category-card-link">Shop Now <i class="fas fa-arrow-right"></i></span></div></div>
                </a>
                <a href="<?php echo BASE_URL; ?>shop.php?category=animal-fencing-security" class="category-card">
                    <div class="category-card-icon"><i class="fas fa-bolt"></i></div>
                    <div class="category-card-bottom"><div class="category-card-info"><span class="category-card-name">Animal Fencing &amp; Security</span><span class="category-card-link">Shop Now <i class="fas fa-arrow-right"></i></span></div></div>
                </a>
                <a href="<?php echo BASE_URL; ?>shop.php?category=food-processing-equipment" class="category-card">
                    <div class="category-card-icon"><i class="fas fa-cogs"></i></div>
                    <div class="category-card-bottom"><div class="category-card-info"><span class="category-card-name">Food Processing &amp; Equipment</span><span class="category-card-link">Shop Now <i class="fas fa-arrow-right"></i></span></div></div>
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Best Sellers -->
<section class="home-products">
    <div class="container">
        <div class="home-section-title" data-animate="up">
            <span class="section-title-label">
                <span class="home-section-icon popular" aria-hidden="true"><i class="fas fa-fire"></i></span>
                Popular Picks
            </span>
            <a href="<?php echo BASE_URL; ?>shop.php?view=all-products">View All Products <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="products-grid">
            <?php
            $cardContext = ezymart_build_product_card_context($featuredProducts);
            foreach ($featuredProducts as $prodIndex => $prod):
                $cardBadge = !empty($prod['featured']) ? 'bestseller' : null;
                $cardAnimate = (int)$prodIndex;
                include __DIR__ . '/partials/product-card.php';
            endforeach;
            unset($cardAnimate);
            ?>
        </div>
        <?php if (!empty($featuredProducts)): ?>
        <?php require_once __DIR__ . '/partials/product-quick-view.php'; ?>
        <?php endif; ?>
    </div>
</section>

<!-- Farm, Livestock & Equipment Showcase -->
<section class="skincare-split" aria-label="Farm, poultry and agricultural equipment">
    <div class="container">
        <div class="skincare-split-wrap" style="border:1px solid #D1E2EC; box-shadow:0 24px 60px rgba(7, 11, 14, 0.12);">
            <div class="skincare-split-content" data-animate="left" style="background:radial-gradient(circle at 88% 18%, rgba(17, 150, 85, 0.28) 0%, transparent 48%), radial-gradient(circle at 12% 88%, rgba(13, 133, 184, 0.28) 0%, transparent 46%), linear-gradient(145deg, #040608 0%, #070B0E 55%, #0E141B 100%);">
                <span class="skincare-split-tag" style="color:#34D399;">Eastern Trading House (Pvt) Ltd</span>
                <h2>Complete Farm, Poultry<br>&amp; Equipment Solutions</h2>
                <p class="skincare-split-lead">From egg incubators, brooders, and dairy equipment to irrigation systems, electric fencing, controllers, and food processing machines — delivered island wide across Sri Lanka.</p>
                <ul class="skincare-split-list">
                    <li><i class="fas fa-check" style="background:rgba(52,211,153,0.18);color:#34D399;"></i> Poultry &amp; Hatchery Gear</li>
                    <li><i class="fas fa-check" style="background:rgba(56,189,248,0.18);color:#38BDF8;"></i> Livestock &amp; Dairy Systems</li>
                    <li><i class="fas fa-check" style="background:rgba(52,211,153,0.18);color:#34D399;"></i> Irrigation &amp; Farm Machinery</li>
                    <li><i class="fas fa-check" style="background:rgba(56,189,248,0.18);color:#38BDF8;"></i> Controllers &amp; Electric Fencing</li>
                </ul>
                <div class="skincare-split-btns">
                    <a href="<?php echo BASE_URL; ?>shop.php" class="skincare-split-btn skincare-split-btn--fill" style="background:linear-gradient(135deg,#0D85B8 0%,#119655 100%);color:#fff;border:none;">
                        <i class="fas fa-shopping-bag"></i> Browse Catalog
                    </a>
                    <a href="<?php echo BASE_URL; ?>about.php" class="skincare-split-btn skincare-split-btn--line">
                        Learn More
                    </a>
                    <a href="<?php echo BASE_URL; ?>warranty.php" class="skincare-split-btn skincare-split-btn--line">
                        <i class="fas fa-shield-alt"></i> Check Warranty
                    </a>
                </div>
            </div>
            <div class="skincare-split-media" data-animate="right" style="background:radial-gradient(rgba(56,189,248,0.1) 1px, transparent 1px), linear-gradient(145deg, #070B0E 0%, #0E141B 100%); background-size: 20px 20px, 100% 100%; display:flex; align-items:center; justify-content:center; padding:28px;">
                <div class="split-banner-grid">
                    <a href="<?php echo BASE_URL; ?>shop.php?category=poultry-farming" class="split-banner-card">
                        <img src="<?php echo asset_image_url('uploads/categories/poultry-farming.jpg'); ?>" alt="" loading="lazy" decoding="async">
                        <span class="split-banner-copy"><strong>Poultry Farming</strong><em>Incubators, feeders, drinkers &amp; cages</em></span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=animal-farming" class="split-banner-card">
                        <img src="<?php echo asset_image_url('uploads/categories/animal-farming.jpg'); ?>" alt="" loading="lazy" decoding="async">
                        <span class="split-banner-copy"><strong>Animal Farming</strong><em>Cattle, goat, pig &amp; milking gear</em></span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=agriculture-gardening" class="split-banner-card">
                        <img src="<?php echo asset_image_url('uploads/categories/agriculture-gardening.jpg'); ?>" alt="" loading="lazy" decoding="async">
                        <span class="split-banner-copy"><strong>Agriculture &amp; Garden</strong><em>Chaff cutters, pumps &amp; irrigation</em></span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=electronics-electrical-accessories" class="split-banner-card">
                        <img src="<?php echo asset_image_url('uploads/categories/electronics-electrical-accessories.jpg'); ?>" alt="" loading="lazy" decoding="async">
                        <span class="split-banner-copy"><strong>Electronics &amp; Control</strong><em>Controllers, sensors, timers &amp; motors</em></span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=animal-fencing-security" class="split-banner-card">
                        <img src="<?php echo asset_image_url('uploads/categories/animal-fencing-security.jpg'); ?>" alt="" loading="lazy" decoding="async">
                        <span class="split-banner-copy"><strong>Animal Fencing</strong><em>Galvanized wire, energizers &amp; insulators</em></span>
                    </a>
                    <a href="<?php echo BASE_URL; ?>shop.php?category=food-processing-equipment" class="split-banner-card">
                        <img src="<?php echo asset_image_url('uploads/categories/food-processing-equipment.jpg'); ?>" alt="" loading="lazy" decoding="async">
                        <span class="split-banner-copy"><strong>Food Processing</strong><em>Dehydrators, dryers &amp; stainless gear</em></span>
                    </a>
                </div>
            </div>
        </div>
        <div class="skincare-split-trust" data-animate="up" style="--d: 1">
            <a href="<?php echo BASE_URL; ?>shop.php?category=poultry-farming">
                <i class="fas fa-egg"></i>
                <div>
                    <strong>Poultry &amp; Hatchery</strong>
                    <span>Incubators, brooders &amp; feeders</span>
                </div>
            </a>
            <a href="<?php echo BASE_URL; ?>shop.php?category=agriculture-gardening">
                <i class="fas fa-seedling"></i>
                <div>
                    <strong>Agri &amp; Livestock</strong>
                    <span>Irrigation, pumps &amp; dairy tools</span>
                </div>
            </a>
            <a href="<?php echo BASE_URL; ?>shipping-policy.php">
                <i class="fas fa-truck"></i>
                <div>
                    <strong>Island Wide</strong>
                    <span>Delivery Across Sri Lanka</span>
                </div>
            </a>
            <a href="<?php echo BASE_URL; ?>warranty.php">
                <i class="fas fa-shield-alt"></i>
                <div>
                    <strong>Quality Assured</strong>
                    <span>Tested farm &amp; electrical gear</span>
                </div>
            </a>
        </div>
    </div>
</section>

<!-- About Preview -->
<section class="home-about">
    <div class="container">
        <div class="home-about-shell">
            <div class="home-about-panel" data-animate="left">
                <div class="home-about-panel-inner">
                    <div class="home-about-copy">
                        <p class="home-about-tag"><?php echo STORE_OWNER; ?></p>
                        <h2>About <em>ETHS.LK</em></h2>
                        <p class="home-about-lead">Your trusted partner for poultry farming, livestock, agricultural machinery, electrical controllers, fencing, and food processing equipment across Sri Lanka.</p>
                    </div>
                    <div class="home-about-facts">
                        <div class="home-about-fact">
                            <i class="fas fa-tractor"></i>
                            <div>
                                <strong>6 Core Divisions</strong>
                                <span>Farm, electrical &amp; food tech</span>
                            </div>
                        </div>
                        <div class="home-about-fact">
                            <i class="fas fa-truck"></i>
                            <div>
                                <strong>Island Wide</strong>
                                <span>Delivery across Sri Lanka</span>
                            </div>
                        </div>
                        <div class="home-about-fact">
                            <i class="fas fa-phone-alt"></i>
                            <div>
                                <strong><?php echo STORE_PHONE_1; ?></strong>
                                <span><?php echo STORE_PHONE_2; ?></span>
                            </div>
                        </div>
                        <div class="home-about-fact">
                            <i class="fab fa-whatsapp"></i>
                            <div>
                                <strong>WhatsApp Support</strong>
                                <span><?php echo STORE_PHONE_2; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="home-about-cta">
                        <a href="<?php echo BASE_URL; ?>shop.php" class="btn-main"><i class="fas fa-shopping-bag"></i> Explore Products</a>
                        <a href="<?php echo BASE_URL; ?>about.php" class="btn-ghost"><i class="fas fa-arrow-right"></i> Our Story</a>
                    </div>
                </div>
            </div>
            <div class="home-about-photo" data-animate="right" style="background:linear-gradient(135deg, #070B0E 0%, #0E141B 58%, #119655 100%); display:flex; align-items:center; justify-content:center; padding:32px; text-align:center;">
                <div style="position:relative; z-index:2; max-width:340px;">
                    <?php echo render_asset_image('assets/images/logobottom.png', [
                        'alt' => 'Eastern Trading House (Pvt) Ltd — ETHS.LK',
                        'loading' => 'lazy',
                        'decoding' => 'async',
                        'style' => 'width:auto; height:72px; object-fit:contain; margin:0 auto 14px; display:block;',
                    ]); ?>
                    <p style="font-size:13px; color:rgba(255,255,255,0.88); line-height:1.6; margin:0;">Supplying reliable farm, poultry, livestock, electrical &amp; food processing equipment nationwide from Mutur-01.</p>
                </div>
                <div class="home-about-photo-meta">
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo STORE_LOCATION; ?></p>
                </div>
            </div>
        </div>
        <div class="home-about-strip" data-animate="up">
            <div class="home-about-strip-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <strong>Store Location</strong>
                    <span>Neithal Nagar, Mutur-01</span>
                </div>
            </div>
            <div class="home-about-strip-item">
                <i class="fas fa-seedling"></i>
                <div>
                    <strong>Farm &amp; Equipment</strong>
                    <span>Poultry, livestock &amp; agriculture</span>
                </div>
            </div>
            <div class="home-about-strip-item">
                <i class="fas fa-shipping-fast"></i>
                <div>
                    <strong>Fast Delivery</strong>
                    <span>Island wide shipping</span>
                </div>
            </div>
            <div class="home-about-strip-item">
                <i class="fas fa-headset"></i>
                <div>
                    <strong>Customer Support</strong>
                    <span><?php echo STORE_EMAIL; ?></span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials -->
<?php if (!empty($testimonials)): ?>
<section class="home-testimonials" data-animate="up">
    <div class="container">
        <div class="home-section-title" data-animate="up">
            <span>What Customers Say</span>
        </div>
        <div class="testimonials-slider-wrap">
            <div class="testimonials-slider" id="testimonialsSlider">
                <?php foreach ($testimonials as $t): ?>
                <div class="testimonial-card">
                    <div class="testimonial-stars">
                        <?php for ($i = 0; $i < $t['rating']; $i++): ?><i class="fas fa-star"></i><?php endfor; ?>
                        <?php for ($i = $t['rating']; $i < 5; $i++): ?><i class="far fa-star"></i><?php endfor; ?>
                    </div>
                    <p class="testimonial-text">"<?php echo htmlspecialchars($t['message']); ?>"</p>
                    <div class="testimonial-divider"></div>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar"><?php echo strtoupper(substr($t['name'], 0, 1)); ?></div>
                        <div class="testimonial-author-info">
                            <h4><?php echo htmlspecialchars($t['name']); ?></h4>
                            <span>Verified Buyer</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="testimonials-nav">
                <button class="testimonial-arrow" onclick="prevTestimonial()"><i class="fas fa-chevron-left"></i></button>
                <button class="testimonial-arrow" onclick="nextTestimonial()"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </div>
</section>

<script>
var currentTestimonial = 0;
var totalTestimonials = <?php echo count($testimonials); ?>;

function lockTestimonialsHeight() {
    var slider = document.getElementById('testimonialsSlider');
    if (!slider) return;
    var cards = slider.querySelectorAll('.testimonial-card');
    var maxH = 0;

    cards.forEach(function(card) {
        card.style.position = 'relative';
        card.style.opacity = '1';
        card.style.visibility = 'visible';
        card.style.pointerEvents = 'auto';
        maxH = Math.max(maxH, card.offsetHeight);
    });

    slider.style.height = maxH + 'px';

    cards.forEach(function(card) {
        card.style.position = '';
        card.style.opacity = '';
        card.style.visibility = '';
        card.style.pointerEvents = '';
    });
}

function showTestimonial(index) {
    var cards = document.querySelectorAll('#testimonialsSlider .testimonial-card');
    cards.forEach(function(card, i) {
        card.classList.toggle('active', i === index);
    });
}

function nextTestimonial() {
    currentTestimonial = (currentTestimonial + 1) % totalTestimonials;
    showTestimonial(currentTestimonial);
}

function prevTestimonial() {
    currentTestimonial = (currentTestimonial - 1 + totalTestimonials) % totalTestimonials;
    showTestimonial(currentTestimonial);
}

lockTestimonialsHeight();
showTestimonial(0);
window.addEventListener('resize', function() {
    lockTestimonialsHeight();
    showTestimonial(currentTestimonial);
});
setInterval(nextTestimonial, 4000);
</script>
<?php endif; ?>

<!-- Banner Slider JS -->
<script>
(function() {
var currentSlide = 0;
    var sliderInterval = null;

    function getBannerSlideCount() {
    var slider = document.getElementById('bannerSlider');
        if (!slider) return 0;
        return slider.querySelectorAll('.banner-slide').length;
}

function updateDots() {
        var dots = document.querySelectorAll('#bannerDots .banner-dot');
        dots.forEach(function(d, i) {
            d.classList.toggle('active', i === currentSlide);
        });
    }

    window.goToSlide = function(index) {
        var slider = document.getElementById('bannerSlider');
        var totalSlides = getBannerSlideCount();
        if (!slider || totalSlides < 1) return;
        currentSlide = ((index % totalSlides) + totalSlides) % totalSlides;
        slider.style.transform = 'translate3d(-' + (currentSlide * 100) + '%, 0, 0)';
        updateDots();
    };

    window.nextSlide = function() {
        var totalSlides = getBannerSlideCount();
        if (totalSlides < 2) return;
        window.goToSlide(currentSlide + 1);
    };

    window.prevSlide = function() {
        var totalSlides = getBannerSlideCount();
        if (totalSlides < 2) return;
        window.goToSlide(currentSlide - 1);
    };

    function stopBannerSlider() {
        if (sliderInterval) {
            clearInterval(sliderInterval);
            sliderInterval = null;
        }
    }

    function initBannerSlider() {
        stopBannerSlider();
        var slider = document.getElementById('bannerSlider');
        if (!slider) return;

        var totalSlides = getBannerSlideCount();
        currentSlide = 0;
        slider.style.transform = 'translate3d(0, 0, 0)';
        updateDots();

        if (totalSlides > 1) {
            sliderInterval = setInterval(window.nextSlide, 5000);
        }
    }

    document.addEventListener('turbo:load', initBannerSlider);
    document.addEventListener('turbo:before-visit', stopBannerSlider);

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initBannerSlider);
    } else {
        initBannerSlider();
    }
})();
</script>

<script>
(function () {
    function show(el) { el.classList.add('is-shown'); }
    function initHomeReveal() {
        var nodes = document.querySelectorAll('[data-animate]:not(.is-shown)');
        if (!nodes.length) return;
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) {
            nodes.forEach(show);
            return;
        }
        var observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                show(entry.target);
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.14, rootMargin: '0px 0px -8% 0px' });
        nodes.forEach(function (node) { observer.observe(node); });
    }
    document.addEventListener('turbo:load', initHomeReveal);
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHomeReveal);
    } else {
        initHomeReveal();
    }
})();
</script>
<?php require_once __DIR__ . '/partials/footer.php'; ?>

<?php
// Promo Popup Overlay
require_once __DIR__ . '/../dal/SiteSettingsDAL.php';
$promoSettingsDAL = new SiteSettingsDAL();
$promoPopupImage = $promoSettingsDAL->get('promo_popup_image');
$promoPopupActive = $promoSettingsDAL->get('promo_popup_active');
if ($promoPopupActive === '1' && $promoPopupImage):
?>
<div class="promo-popup-overlay" id="promoPopup">
    <div class="promo-popup-content">
        <button class="promo-popup-close" onclick="closePromoPopup()"><i class="fas fa-times"></i></button>
        <img src="<?php echo htmlspecialchars(media_image_url($promoPopupImage)); ?>" alt="Special Offer">
    </div>
</div>
<style>
.promo-popup-overlay {
    position: fixed; top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0,0,0,0.7);
    z-index: 99999;
    display: flex; align-items: center; justify-content: center;
    backdrop-filter: blur(4px);
    animation: fadeIn 0.3s ease;
    padding: 20px;
}
.promo-popup-content {
    position: relative;
    max-width: 700px;
    max-height: 85vh;
    width: 90%;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 25px 80px rgba(0,0,0,0.4);
    animation: scaleIn 0.35s ease;
}
.promo-popup-content img {
    width: 100%;
    height: auto;
    max-height: 85vh;
    object-fit: contain;
    display: block;
    background: #fff;
}
.promo-popup-close {
    position: absolute;
    top: 12px; right: 12px;
    width: 36px; height: 36px;
    background: #fff;
    color: #333;
    border: none;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.2s;
    z-index: 1;
    box-shadow: 0 2px 10px rgba(0,0,0,0.2);
}
.promo-popup-close:hover { background: #ef4444; color: #fff; transform: scale(1.1); }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes scaleIn { from { transform: scale(0.85); opacity: 0; } to { transform: scale(1); opacity: 1; } }
@media (max-width: 768px) { .promo-popup-content { max-width: 95%; width: 95%; } }
html[data-theme="dark"] .promo-popup-content img { background: var(--card-bg); }
html[data-theme="dark"] .promo-popup-close { background: var(--bg-surface); color: var(--text-primary); border: 1px solid var(--border-color); }
</style>
<script>
function closePromoPopup() {
    document.getElementById('promoPopup').style.display = 'none';
    sessionStorage.setItem('promoPopupClosed', '1');
}
// Don't show again if already closed in this session
if (sessionStorage.getItem('promoPopupClosed') === '1') {
    document.getElementById('promoPopup').style.display = 'none';
}
</script>
<?php endif; ?>
