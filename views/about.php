<?php
$pageTitle = "About Us - ETHS.LK";
require_once __DIR__ . '/partials/header.php';
$aboutBannerUrl = asset_image_url('assets/images/about-hero.jpg');
?>

<style>
/* ===== ETHS.LK About Page ===== */
.lumak-about-hero {
    position: relative;
    padding: clamp(56px, 10vw, 88px) 0 clamp(110px, 15vw, 140px);
    background: radial-gradient(rgba(56,189,248,0.12) 1px, transparent 1px), radial-gradient(circle at 18% 25%, rgba(17, 150, 85, 0.3) 0%, transparent 48%), radial-gradient(circle at 82% 75%, rgba(13, 133, 184, 0.34) 0%, transparent 46%), linear-gradient(135deg, #040608 0%, #070B0E 55%, #0E141B 100%);
    background-size: 24px 24px, 100% 100%, 100% 100%, 100% 100%;
    overflow: hidden;
    text-align: center;
    color: #fff;
    min-height: clamp(300px, 38vw, 480px);
    display: flex;
    align-items: center;
}
.lumak-about-hero.has-banner {
    background: #070B0E;
}
.lumak-about-hero-bg {
    position: absolute;
    inset: 0;
    z-index: 0;
}
.lumak-about-hero-bg img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center center;
    display: block;
}
.lumak-about-hero-overlay {
    position: absolute;
    inset: 0;
    z-index: 1;
    background:
        linear-gradient(180deg, rgba(7, 11, 14, 0.55) 0%, rgba(7, 11, 14, 0.72) 52%, rgba(4, 6, 8, 0.88) 100%),
        linear-gradient(90deg, rgba(7, 11, 14, 0.35) 0%, transparent 35%, transparent 65%, rgba(7, 11, 14, 0.35) 100%);
    pointer-events: none;
}
.lumak-about-hero .container {
    position: relative;
    z-index: 2;
    width: 100%;
}
.lumak-about-hero::before,
.lumak-about-hero::after {
    content: '';
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}
.lumak-about-hero::before {
    width: min(480px, 90vw);
    height: min(480px, 90vw);
    top: -180px;
    right: -120px;
    background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
}
.lumak-about-hero::after {
    width: min(360px, 70vw);
    height: min(360px, 70vw);
    bottom: -140px;
    left: -80px;
    background: radial-gradient(circle, rgba(13, 133, 184, 0.22) 0%, transparent 70%);
}
.lumak-about-hero.has-banner::before,
.lumak-about-hero.has-banner::after {
    z-index: 2;
    opacity: 0.45;
}
.lumak-about-hero-inner {
    position: relative;
    z-index: 3;
    max-width: 720px;
    margin: 0 auto;
}
.lumak-about-hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(255,255,255,0.14);
    border: 1px solid rgba(255,255,255,0.22);
    backdrop-filter: blur(8px);
    padding: 8px 18px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    margin-bottom: 20px;
}
.lumak-about-hero h1 {
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 800;
    line-height: 1.15;
    margin-bottom: 16px;
    letter-spacing: -0.02em;
}
.lumak-about-hero h1 span {
    background: #E6F4FA;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.lumak-about-hero-lead {
    font-size: clamp(14px, 2.2vw, 16px);
    color: rgba(255,255,255,0.88);
    line-height: 1.75;
    max-width: 560px;
    margin: 0 auto;
}
.lumak-about-hero-hearts {
    position: absolute;
    inset: 0;
    pointer-events: none;
    overflow: hidden;
    z-index: 2;
}
.lumak-about-hero-hearts i {
    position: absolute;
    color: rgba(255,255,255,0.12);
}
.lumak-about-hero-hearts .h1 { top: 18%; left: 8%; font-size: 20px; transform: rotate(-12deg); }
.lumak-about-hero-hearts .h2 { top: 28%; right: 10%; font-size: 28px; opacity: 0.7; }
.lumak-about-hero-hearts .h3 { bottom: 32%; left: 12%; font-size: 16px; transform: rotate(8deg); }

.lumak-about-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 0;
    max-width: 880px;
    margin: clamp(-70px, -8vw, -50px) auto 0;
    position: relative;
    z-index: 2;
    background: #fff;
    border-radius: 18px;
    border: 1px solid #D1E2EC;
    box-shadow: 0 16px 48px rgba(13, 133, 184, 0.12);
    overflow: hidden;
}
.lumak-about-stat {
    text-align: center;
    padding: clamp(18px, 3vw, 26px) 12px;
    border-right: 1px solid #DCF5E9;
}
.lumak-about-stat:last-child { border-right: none; }
.lumak-about-stat strong {
    display: block;
    font-size: clamp(1.25rem, 3vw, 1.6rem);
    font-weight: 800;
    color: #0D85B8;
    line-height: 1.2;
    margin-bottom: 4px;
}
.lumak-about-stat span {
    font-size: 11px;
    font-weight: 600;
    color: #666;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.lumak-about-body {
    padding: clamp(48px, 7vw, 72px) 0 clamp(56px, 8vw, 80px);
    background: #F4F8FA;
}

.lumak-about-story {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: clamp(28px, 5vw, 48px);
    align-items: center;
    margin-bottom: clamp(40px, 6vw, 64px);
}
.lumak-about-story-visual {
    position: relative;
}
.lumak-about-story-frame {
    border-radius: 24px;
    overflow: hidden;
    border: 1px solid #D1E2EC;
    box-shadow: 0 20px 50px rgba(13, 133, 184, 0.12);
    line-height: 0;
    background: #fff;
}
.lumak-about-story-frame img {
    width: 100%;
    height: auto;
    display: block;
    object-fit: cover;
    aspect-ratio: 4 / 3;
}
.lumak-about-story-float {
    position: absolute;
    bottom: -16px;
    right: -12px;
    background: #0D85B8;
    color: #fff;
    padding: 14px 18px;
    border-radius: 14px;
    font-size: 12px;
    font-weight: 700;
    box-shadow: 0 8px 24px rgba(13, 133, 184, 0.35);
    display: flex;
    align-items: center;
    gap: 8px;
}
.lumak-about-story-float i { font-size: 16px; }
.lumak-about-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0D85B8;
    margin-bottom: 12px;
}
.lumak-about-story-text h2 {
    font-size: clamp(1.5rem, 3.5vw, 2rem);
    font-weight: 800;
    color: #1a1a2e;
    line-height: 1.2;
    margin-bottom: 16px;
}
.lumak-about-story-text p {
    font-size: 14px;
    color: #555;
    line-height: 1.85;
    margin-bottom: 14px;
    text-align: justify;
    text-justify: inter-word;
}
.lumak-about-story-text p:last-child { margin-bottom: 0; }

/* Director / leadership */
.ez-director-section {
    margin-bottom: clamp(40px, 6vw, 64px);
}
.ez-director-card {
    display: grid;
    grid-template-columns: minmax(260px, 38%) minmax(0, 1fr);
    background: #fff;
    border-radius: 18px;
    border: 1px solid #E6F4FA;
    box-shadow: 0 16px 48px rgba(7, 11, 14, 0.08);
    overflow: hidden;
    min-height: 400px;
}
.ez-director-visual {
    position: relative;
    min-height: 280px;
    overflow: hidden;
}
.ez-director-visual-panel {
    position: relative;
    width: 100%;
    height: 100%;
    min-height: 280px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 14px;
    padding: 32px 24px;
    background:
        radial-gradient(circle at 18% 22%, rgba(255, 255, 255, 0.14) 0%, transparent 42%),
        radial-gradient(circle at 82% 78%, rgba(212, 175, 55, 0.16) 0%, transparent 38%),
        #0E141B;
    color: #fff;
    text-align: center;
}
.ez-director-visual-glow {
    position: absolute;
    inset: auto;
    width: min(220px, 55%);
    height: min(220px, 55%);
    border-radius: 50%;
    background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, transparent 72%);
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    pointer-events: none;
}
.ez-director-visual-icons {
    position: absolute;
    inset: 0;
    pointer-events: none;
}
.ez-director-visual-icons i {
    position: absolute;
    color: rgba(255, 255, 255, 0.18);
}
.ez-director-visual-icons .icon-1 {
    top: 14%;
    left: 12%;
    font-size: 28px;
    transform: rotate(-12deg);
}
.ez-director-visual-icons .icon-2 {
    top: 18%;
    right: 14%;
    font-size: 22px;
}
.ez-director-visual-icons .icon-3 {
    bottom: 16%;
    left: 16%;
    font-size: 20px;
    transform: rotate(8deg);
}
.ez-director-visual-center {
    position: relative;
    z-index: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
}
.ez-director-visual-logo {
    width: auto;
    height: 56px;
}
.ez-director-visual-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 14px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.18);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}
.ez-director-visual-badge i {
    color: var(--eths-green, #119655);
}
.ez-director-visual-name {
    font-size: clamp(1rem, 2vw, 1.15rem);
    font-weight: 700;
    line-height: 1.35;
    max-width: 16ch;
}
.ez-director-visual-role {
    font-size: 12px;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.78);
    letter-spacing: 0.04em;
    text-transform: uppercase;
}
.ez-director-message {
    padding: clamp(28px, 4vw, 38px) clamp(28px, 4vw, 40px);
    display: flex;
    flex-direction: column;
    justify-content: center;
}
.ez-director-head {
    margin-bottom: 20px;
    padding-bottom: 18px;
    border-bottom: 1px solid #EEF2F8;
}
.ez-director-label {
    display: block;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #0D85B8;
    margin-bottom: 10px;
}
.ez-director-head h2 {
    font-size: clamp(1.2rem, 2.5vw, 1.55rem);
    font-weight: 800;
    color: #0f172a;
    line-height: 1.25;
    margin: 0 0 8px;
    letter-spacing: -0.02em;
}
.ez-director-meta {
    font-size: 13px;
    color: #64748b;
    line-height: 1.5;
    margin: 0;
}
.ez-director-meta strong {
    color: #0D85B8;
    font-weight: 600;
}
.ez-director-message blockquote {
    margin: 0 0 22px;
    padding: 0;
    border: none;
}
.ez-director-message blockquote p {
    font-size: 14px;
    color: #475569;
    line-height: 1.8;
    margin: 0 0 10px;
}
.ez-director-message blockquote p:last-child {
    margin-bottom: 0;
}
.ez-director-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    padding-top: 16px;
    border-top: 1px solid #EEF2F8;
    margin-top: auto;
}
.ez-director-footer-text {
    font-size: 12px;
    color: #64748b;
    line-height: 1.5;
}
.ez-director-footer-text strong {
    display: block;
    font-size: 13px;
    color: #0f172a;
    margin-bottom: 2px;
}
.ez-director-footer img {
    height: 36px;
    width: auto;
    opacity: 0.85;
}

.lumak-about-pillars {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: clamp(40px, 6vw, 56px);
}
.lumak-about-pillar {
    background: #fff;
    border: 1px solid #D1E2EC;
    border-radius: 18px;
    padding: 28px 24px;
    text-align: center;
    transition: transform 0.25s, box-shadow 0.25s, border-color 0.25s;
}
.lumak-about-pillar:hover {
    transform: translateY(-4px);
    border-color: #8EC3DF;
    box-shadow: 0 14px 36px rgba(13, 133, 184, 0.1);
}
.lumak-about-pillar-icon {
    width: 52px;
    height: 52px;
    margin: 0 auto 16px;
    border-radius: 14px;
    background: #0D85B8;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    box-shadow: 0 8px 20px rgba(13, 133, 184, 0.28);
}
.lumak-about-pillar h3 {
    font-size: 16px;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 10px;
}
.lumak-about-pillar p {
    font-size: 13px;
    color: #666;
    line-height: 1.7;
    margin: 0;
}

.lumak-about-section-head {
    text-align: center;
    max-width: 620px;
    margin: 0 auto clamp(28px, 4vw, 40px);
}
.lumak-about-section-head h2 {
    font-size: clamp(1.4rem, 3vw, 1.75rem);
    font-weight: 800;
    color: #1a1a2e;
    margin-bottom: 10px;
}
.lumak-about-section-head p {
    font-size: 14px;
    color: #666;
    line-height: 1.7;
    margin: 0;
}

.lumak-about-values {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: clamp(40px, 6vw, 56px);
}
.lumak-about-value {
    display: flex;
    gap: 16px;
    align-items: flex-start;
    background: #fff;
    border: 1px solid #D1E2EC;
    border-radius: 16px;
    padding: 22px 20px;
    transition: border-color 0.2s;
}
.lumak-about-value:hover { border-color: #8EC3DF; }
.lumak-about-value > i {
    width: 44px;
    height: 44px;
    flex-shrink: 0;
    border-radius: 12px;
    background: #DCF5E9;
    color: #0D85B8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
}
.lumak-about-value h4 {
    font-size: 14px;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 6px;
}
.lumak-about-value p {
    font-size: 13px;
    color: #666;
    line-height: 1.65;
    margin: 0;
}

.lumak-about-collections {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: clamp(40px, 6vw, 56px);
}
.lumak-about-collection {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px 18px;
    background: #fff;
    border: 1px solid #D1E2EC;
    border-radius: 14px;
    text-decoration: none;
    color: inherit;
    transition: all 0.25s;
}
.lumak-about-collection:hover {
    border-color: #0D85B8;
    background: #faf8ff;
    transform: translateX(4px);
    color: inherit;
}
.lumak-about-collection i {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #E6F4FA;
    color: #0D85B8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
}
.lumak-about-collection span {
    font-size: 13px;
    font-weight: 600;
    color: #333;
    line-height: 1.35;
}

.lumak-about-contact-strip {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: clamp(32px, 5vw, 48px);
}
.lumak-about-contact-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 20px;
    background: #fff;
    border: 1px solid #D1E2EC;
    border-radius: 14px;
}
.lumak-about-contact-item > i {
    font-size: 22px;
    color: #0D85B8;
    flex-shrink: 0;
}
.lumak-about-contact-item strong {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 2px;
}
.lumak-about-contact-item span,
.lumak-about-contact-item a {
    font-size: 12px;
    color: #666;
    text-decoration: none;
    line-height: 1.5;
}
.lumak-about-contact-item a:hover { color: #0D85B8; }

.lumak-about-cta {
    background: #0D85B8;
    border-radius: 22px;
    padding: clamp(36px, 5vw, 52px) clamp(24px, 4vw, 40px);
    text-align: center;
    color: #fff;
    position: relative;
    overflow: hidden;
}
.lumak-about-cta::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at 80% 20%, rgba(255,255,255,0.1) 0%, transparent 50%);
    pointer-events: none;
}
.lumak-about-cta h3 {
    font-size: clamp(1.25rem, 3vw, 1.6rem);
    font-weight: 800;
    margin-bottom: 10px;
    position: relative;
}
.lumak-about-cta > p {
    font-size: 14px;
    color: rgba(255,255,255,0.85);
    margin-bottom: 24px;
    max-width: 480px;
    margin-left: auto;
    margin-right: auto;
    position: relative;
}
.lumak-about-cta-btns {
    display: flex;
    gap: 12px;
    justify-content: center;
    flex-wrap: wrap;
    position: relative;
}
.lumak-about-cta-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 13px 26px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    transition: transform 0.2s, box-shadow 0.2s;
}
.lumak-about-cta-btn.primary {
    background: #fff;
    color: #0D85B8;
    box-shadow: 0 6px 20px rgba(0,0,0,0.12);
}
.lumak-about-cta-btn.primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(0,0,0,0.15);
    color: #0E141B;
}
.lumak-about-cta-btn.secondary {
    background: rgba(255,255,255,0.12);
    color: #fff;
    border: 1px solid rgba(255,255,255,0.28);
}
.lumak-about-cta-btn.secondary:hover {
    background: rgba(255,255,255,0.2);
    color: #fff;
}

@media (min-width: 993px) {
    .ez-director-visual,
    .ez-director-visual-panel {
        min-height: 100%;
        height: 100%;
    }
}
@media (max-width: 992px) {
    .lumak-about-story { grid-template-columns: 1fr; }
    .lumak-about-story-float { right: 12px; bottom: -12px; }
    .ez-director-card { grid-template-columns: 1fr; min-height: 0; }
    .ez-director-visual { max-height: 360px; overflow: hidden; }
    .ez-director-visual-panel { min-height: 360px; }
    .lumak-about-pillars { grid-template-columns: 1fr; }
    .lumak-about-collections { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}

@media (max-width: 768px) {
    .lumak-about-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .lumak-about-stat:nth-child(2) { border-right: none; }
    .lumak-about-stat:nth-child(-n+2) { border-bottom: 1px solid #DCF5E9; }
    .lumak-about-values { grid-template-columns: 1fr; }
    .lumak-about-contact-strip { grid-template-columns: 1fr; }
    .lumak-about-collections { grid-template-columns: 1fr; }
}

@media (max-width: 480px) {
    .lumak-about-cta-btns { flex-direction: column; align-items: stretch; }
    .lumak-about-cta-btn { justify-content: center; }
}

/* Dark mode overrides */
html[data-theme="dark"] .lumak-about-stats,
html[data-theme="dark"] .lumak-about-story-frame,
html[data-theme="dark"] .ez-director-card,
html[data-theme="dark"] .lumak-about-pillar,
html[data-theme="dark"] .lumak-about-value,
html[data-theme="dark"] .lumak-about-collection,
html[data-theme="dark"] .lumak-about-contact-item {
    background: var(--card-bg);
    border-color: var(--border-color);
    color: var(--text-body);
}
html[data-theme="dark"] .lumak-about-body {
    background: var(--bg-page);
}
html[data-theme="dark"] .lumak-about-stat {
    border-color: var(--border-subtle);
}
html[data-theme="dark"] .lumak-about-stat strong,
html[data-theme="dark"] .lumak-about-eyebrow,
html[data-theme="dark"] .ez-director-label,
html[data-theme="dark"] .ez-director-meta strong,
html[data-theme="dark"] .lumak-about-contact-item > i,
html[data-theme="dark"] .lumak-about-contact-item a:hover {
    color: var(--eths-blue-glow);
}
html[data-theme="dark"] .lumak-about-story-text h2,
html[data-theme="dark"] .ez-director-head h2,
html[data-theme="dark"] .ez-director-footer-text strong,
html[data-theme="dark"] .lumak-about-pillar h3,
html[data-theme="dark"] .lumak-about-section-head h2,
html[data-theme="dark"] .lumak-about-value h4,
html[data-theme="dark"] .lumak-about-contact-item strong {
    color: var(--text-primary);
}
html[data-theme="dark"] .lumak-about-story-text p,
html[data-theme="dark"] .ez-director-message blockquote p,
html[data-theme="dark"] .lumak-about-pillar p,
html[data-theme="dark"] .lumak-about-section-head p,
html[data-theme="dark"] .lumak-about-value p,
html[data-theme="dark"] .lumak-about-collection span,
html[data-theme="dark"] .lumak-about-contact-item span,
html[data-theme="dark"] .lumak-about-contact-item a {
    color: var(--text-body);
}
html[data-theme="dark"] .lumak-about-stat span,
html[data-theme="dark"] .ez-director-meta,
html[data-theme="dark"] .ez-director-footer-text {
    color: var(--text-muted);
}
html[data-theme="dark"] .lumak-about-value > i,
html[data-theme="dark"] .lumak-about-collection i {
    background: rgba(56, 189, 248, 0.14);
    color: var(--eths-blue-glow);
}
html[data-theme="dark"] .lumak-about-collection:hover {
    background: var(--bg-elevated);
    color: var(--eths-blue-glow);
}
html[data-theme="dark"] .lumak-about-cta-btn.primary {
    background: var(--bg-surface);
    color: var(--eths-blue-glow);
    border: 1px solid var(--border-color);
}
html[data-theme="dark"] .lumak-about-cta-btn.primary:hover {
    color: var(--text-primary);
}
</style>

<!-- Hero -->
<header class="lumak-about-hero<?php echo $aboutBannerUrl ? ' has-banner' : ''; ?>">
    <?php if ($aboutBannerUrl): ?>
    <div class="lumak-about-hero-bg" aria-hidden="true">
        <img src="<?php echo htmlspecialchars($aboutBannerUrl); ?>"
             alt=""
             width="1920"
             height="520"
             loading="eager"
             fetchpriority="high"
             decoding="async">
    </div>
    <div class="lumak-about-hero-overlay" aria-hidden="true"></div>
    <?php endif; ?>
    <div class="lumak-about-hero-hearts" aria-hidden="true">
        <i class="fas fa-egg h1"></i>
        <i class="fas fa-seedling h2"></i>
        <i class="fas fa-tractor h3"></i>
    </div>
    <div class="container">
        <div class="lumak-about-hero-inner">
            <span class="lumak-about-hero-badge"><i class="fas fa-tractor"></i> <?php echo STORE_TAGLINE; ?></span>
            <h1>About <span><?php echo SITE_NAME; ?></span></h1>
            <p class="lumak-about-hero-lead">Sri Lanka's trusted supplier of poultry farming, animal farming, agricultural machinery, electrical controllers, fencing, and food processing equipment by <?php echo STORE_OWNER; ?> in Mutur-01.</p>
        </div>
    </div>
</header>

<!-- Stats -->
<div class="container">
    <div class="lumak-about-stats">
        <div class="lumak-about-stat"><strong>6</strong><span>Core Divisions</span></div>
        <div class="lumak-about-stat"><strong>45+</strong><span>Equipment Lines</span></div>
        <div class="lumak-about-stat"><strong>24/7</strong><span>Online Ordering</span></div>
        <div class="lumak-about-stat"><strong>SL</strong><span>Island Wide Delivery</span></div>
    </div>
</div>

<section class="lumak-about-body">
    <div class="container">

        <!-- Our Story -->
        <div class="lumak-about-story">
            <div class="lumak-about-story-visual">
                <div class="lumak-about-story-frame">
                    <img src="<?php echo asset_image_url('assets/images/about-story.jpg'); ?>" alt="Cattle in a pasture at sunrise" width="960" height="720" loading="lazy" decoding="async">
                </div>
                <div class="lumak-about-story-float">
                    <i class="fas fa-truck"></i> Island Wide Delivery
                </div>
            </div>
            <div class="lumak-about-story-text">
                <span class="lumak-about-eyebrow"><i class="fas fa-tractor"></i> Who We Are</span>
                <h2>Your Trusted Farming, Livestock &amp; Equipment Partner</h2>
                <p><?php echo SITE_NAME; ?> is the official online store of <?php echo STORE_OWNER; ?>, supplying farmers, hatcheries, livestock producers, agri-businesses, and food processors across Sri Lanka with dependable equipment and accessories.</p>
                <p>Located at <?php echo STORE_LOCATION; ?>, we offer egg incubators, poultry feeders and drinkers, dairy and milking equipment, chaff cutters, water pumps, irrigation systems, temperature &amp; humidity controllers, electric fence systems, and stainless steel food processing equipment with island wide delivery and dedicated WhatsApp &amp; phone support.</p>
            </div>
        </div>

        <!-- Leadership -->
        <div class="ez-director-section">
            <div class="ez-director-card">
                <div class="ez-director-visual">
                    <div class="ez-director-visual-panel" aria-hidden="true">
                        <div class="ez-director-visual-glow"></div>
                        <div class="ez-director-visual-icons">
                            <i class="fas fa-egg icon-1"></i>
                            <i class="fas fa-seedling icon-2"></i>
                            <i class="fas fa-store icon-3"></i>
                        </div>
                        <div class="ez-director-visual-center">
                            <?php echo render_asset_image('assets/images/logobottom.png', [
                                'alt' => SITE_NAME,
                                'class' => 'ez-director-visual-logo',
                                'loading' => 'lazy',
                            ]); ?>
                            <span class="ez-director-visual-badge"><i class="fas fa-building"></i> Company Commitment</span>
                            <p class="ez-director-visual-name"><?php echo htmlspecialchars(STORE_OWNER); ?></p>
                            <span class="ez-director-visual-role">Neithal Nagar, Mutur-01 · <?php echo htmlspecialchars(STORE_DOMAIN); ?></span>
                        </div>
                    </div>
                </div>
                <div class="ez-director-message">
                    <div class="ez-director-head">
                        <span class="ez-director-label">Our Commitment</span>
                        <h2><?php echo htmlspecialchars(STORE_OWNER); ?></h2>
                        <p class="ez-director-meta"><strong><?php echo htmlspecialchars(SITE_NAME); ?></strong> · <?php echo htmlspecialchars(STORE_LOCATION); ?></p>
                    </div>
                    <blockquote>
                        <p><?php echo SITE_NAME; ?> was built to give Sri Lankan poultry farmers, livestock keepers, growers, and food entrepreneurs reliable access to modern farm machinery, hatchery tools, electrical control components, and fencing systems.</p>
                        <p>Every order is carefully checked, packed securely, and dispatched nationwide with clear support via phone, email, and WhatsApp so your farm operations never slow down.</p>
                        <p>Thank you for trusting <?php echo STORE_OWNER; ?>. We look forward to supporting your growth!</p>
                    </blockquote>
                    <div class="ez-director-footer">
                        <div class="ez-director-footer-text">
                            <strong><?php echo htmlspecialchars(STORE_OWNER); ?></strong>
                            <?php echo htmlspecialchars(STORE_LOCATION); ?>
                        </div>
                        <?php echo render_asset_image('assets/images/logo.png', [
                            'alt' => SITE_NAME,
                            'class' => 'ez-director-footer-logo',
                            'loading' => 'lazy',
                        ]); ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mission pillars -->
        <div class="lumak-about-pillars">
            <div class="lumak-about-pillar">
                <div class="lumak-about-pillar-icon"><i class="fas fa-bullseye"></i></div>
                <h3>Our Mission</h3>
                <p>To supply durable poultry, livestock, agricultural, electrical, fencing, and food processing equipment at fair prices with island wide delivery across Sri Lanka.</p>
            </div>
            <div class="lumak-about-pillar">
                <div class="lumak-about-pillar-icon"><i class="fas fa-eye"></i></div>
                <h3>Our Vision</h3>
                <p>To be Sri Lanka's most dependable online supplier for modern farming technology, hatcheries, agribusinesses, and food equipment.</p>
            </div>
            <div class="lumak-about-pillar">
                <div class="lumak-about-pillar-icon"><i class="fas fa-hand-holding-heart"></i></div>
                <h3>Our Promise</h3>
                <p>Every piece of equipment is verified before dispatch, packed securely, and supported by responsive customer care at <?php echo SITE_NAME; ?>.</p>
            </div>
        </div>

        <!-- Values -->
        <div class="lumak-about-section-head">
            <h2>What We Stand For</h2>
            <p>The values behind every product, every package, and every customer conversation at <?php echo SITE_NAME; ?>.</p>
        </div>
        <div class="lumak-about-values">
            <div class="lumak-about-value">
                <i class="fas fa-certificate"></i>
                <div>
                    <h4>Tested Equipment</h4>
                    <p>Reliable farm machinery, controllers, sensors, and accessories selected for Sri Lankan operating conditions.</p>
                </div>
            </div>
            <div class="lumak-about-value">
                <i class="fas fa-seedling"></i>
                <div>
                    <h4>Complete Farm Range</h4>
                    <p>Everything from egg incubators and milking tools to irrigation, electric fencing, and food dehydrators under one roof.</p>
                </div>
            </div>
            <div class="lumak-about-value">
                <i class="fas fa-truck"></i>
                <div>
                    <h4>Island Wide Delivery</h4>
                    <p>Secure checkout, careful packaging, and reliable shipping to your farm or doorstep anywhere in Sri Lanka.</p>
                </div>
            </div>
            <div class="lumak-about-value">
                <i class="fas fa-headset"></i>
                <div>
                    <h4>Dedicated Support</h4>
                    <p>Direct guidance on product selection, setup, and spares via phone, email, and WhatsApp at <?php echo SITE_NAME; ?>.</p>
                </div>
            </div>
        </div>

        <!-- Collections -->
        <div class="lumak-about-section-head">
            <h2>Our Main Categories</h2>
            <p>Explore all 6 core equipment divisions available at <?php echo SITE_NAME; ?>.</p>
        </div>
        <div class="lumak-about-collections">
            <a href="<?php echo BASE_URL; ?>shop.php?category=poultry-farming" class="lumak-about-collection"><i class="fas fa-egg"></i><span>Poultry Farming</span></a>
            <a href="<?php echo BASE_URL; ?>shop.php?category=animal-farming" class="lumak-about-collection"><i class="fas fa-paw"></i><span>Animal Farming</span></a>
            <a href="<?php echo BASE_URL; ?>shop.php?category=agriculture-gardening" class="lumak-about-collection"><i class="fas fa-seedling"></i><span>Agriculture &amp; Gardening</span></a>
            <a href="<?php echo BASE_URL; ?>shop.php?category=electronics-electrical-accessories" class="lumak-about-collection"><i class="fas fa-microchip"></i><span>Electronics &amp; Electrical</span></a>
            <a href="<?php echo BASE_URL; ?>shop.php?category=animal-fencing-security" class="lumak-about-collection"><i class="fas fa-bolt"></i><span>Animal Fencing &amp; Security</span></a>
            <a href="<?php echo BASE_URL; ?>shop.php?category=food-processing-equipment" class="lumak-about-collection"><i class="fas fa-cogs"></i><span>Food Processing &amp; Equipment</span></a>
        </div>

        <!-- Contact -->
        <div class="lumak-about-contact-strip">
            <div class="lumak-about-contact-item">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <strong>Location</strong>
                    <span><?php echo STORE_LOCATION; ?></span>
                </div>
            </div>
            <div class="lumak-about-contact-item">
                <i class="fas fa-phone-alt"></i>
                <div>
                    <strong>Call Us</strong>
                    <a href="tel:<?php echo preg_replace('/\s+/', '', STORE_PHONE_1); ?>"><?php echo STORE_PHONE_1; ?></a>
                    <span> / </span>
                    <a href="tel:<?php echo preg_replace('/\s+/', '', STORE_PHONE_2); ?>"><?php echo STORE_PHONE_2; ?></a>
                </div>
            </div>
            <div class="lumak-about-contact-item">
                <i class="fas fa-envelope"></i>
                <div>
                    <strong>Email</strong>
                    <a href="mailto:<?php echo STORE_EMAIL; ?>"><?php echo STORE_EMAIL; ?></a>
                </div>
            </div>
        </div>

        <!-- CTA -->
        <div class="lumak-about-cta" style="background:linear-gradient(135deg,#070B0E 0%,#0E141B 55%,#119655 100%);">
            <h3>Ready to Equip Your Farm or Business?</h3>
            <p>Browse our equipment catalog or reach out to Eastern Trading House (Pvt) Ltd. Our team is ready to help you choose the right solution.</p>
            <div class="lumak-about-cta-btns">
                <a href="<?php echo BASE_URL; ?>shop.php" class="lumak-about-cta-btn primary"><i class="fas fa-shopping-bag"></i> Shop Equipment</a>
                <a href="<?php echo BASE_URL; ?>contact.php" class="lumak-about-cta-btn secondary"><i class="fas fa-envelope"></i> Contact Us</a>
                <a href="https://wa.me/<?php echo STORE_WHATSAPP; ?>" target="_blank" rel="noopener" class="lumak-about-cta-btn secondary"><i class="fab fa-whatsapp"></i> WhatsApp</a>
            </div>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
