<?php
$authPanelBadge = $authPanelBadge ?? 'Eastern Trading House (Pvt) Ltd';
$authPanelTitle = $authPanelTitle ?? 'Poultry, Livestock &amp; Farm Equipment';
$authPanelSubtitle = $authPanelSubtitle ?? 'Trusted agricultural machinery, hatchery equipment, electrical controllers, fencing, and food processing solutions across Sri Lanka.';
$authPanelImage = $authPanelImage ?? '';
$authPanelImageUrl = $authPanelImage !== '' ? asset_image_url($authPanelImage) : '';
?>
<div class="eths-auth-brand-panel" style="width:100%;height:100%;min-height:480px;background:radial-gradient(rgba(56,189,248,0.12) 1px,transparent 1px),radial-gradient(circle at 18% 20%,rgba(17,150,85,0.3) 0%,transparent 48%),radial-gradient(circle at 86% 80%,rgba(13,133,184,0.34) 0%,transparent 48%),linear-gradient(155deg,#040608 0%,#070B0E 54%,#0E141B 100%);background-size:22px 22px,100% 100%,100% 100%,100% 100%;color:#fff;padding:40px 32px;display:flex;flex-direction:column;justify-content:space-between;position:relative;overflow:hidden;">
    <?php if ($authPanelImageUrl !== ''): ?>
    <img src="<?php echo htmlspecialchars($authPanelImageUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="" class="brand-panel-img" style="position:absolute;inset:0;width:100%;height:100%;object-fit:cover;z-index:0;">
    <div aria-hidden="true" style="position:absolute;inset:0;z-index:1;background:linear-gradient(165deg,rgba(4,6,8,0.82) 0%,rgba(7,11,14,0.62) 46%,rgba(14,20,27,0.78) 100%);"></div>
    <?php endif; ?>
    <div style="position:relative;z-index:2;">
        <img src="<?php echo asset_image_url('assets/images/logobottom.png'); ?>" alt="ETHS.LK — Eastern Trading House (Pvt) Ltd" style="height:56px;width:auto;object-fit:contain;margin-bottom:24px;display:block;">
        <span style="display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:999px;background:rgba(17,150,85,0.18);border:1px solid rgba(52,211,153,0.35);font-size:11px;font-weight:700;letter-spacing:0.06em;text-transform:uppercase;color:#34D399;margin-bottom:16px;">
            <i class="fas fa-tractor"></i> <?php echo $authPanelBadge; ?>
        </span>
        <h2 style="font-size:1.65rem;font-weight:800;line-height:1.25;margin:0 0 12px;color:#fff;"><?php echo $authPanelTitle; ?></h2>
        <p style="font-size:13.5px;line-height:1.7;color:rgba(255,255,255,0.84);margin:0 0 24px;"><?php echo $authPanelSubtitle; ?></p>
    </div>

    <div style="position:relative;z-index:2;display:grid;grid-template-columns:1fr 1fr;gap:10px;">
        <div style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.16);border-radius:12px;padding:12px;">
            <i class="fas fa-egg" style="color:#7DD3FC;font-size:16px;margin-bottom:6px;display:block;"></i>
            <strong style="display:block;font-size:12px;color:#fff;">Poultry Farming</strong>
            <span style="font-size:11px;color:rgba(255,255,255,0.75);">Incubators &amp; Feeders</span>
        </div>
        <div style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.16);border-radius:12px;padding:12px;">
            <i class="fas fa-paw" style="color:#6EE7B7;font-size:16px;margin-bottom:6px;display:block;"></i>
            <strong style="display:block;font-size:12px;color:#fff;">Animal Farming</strong>
            <span style="font-size:11px;color:rgba(255,255,255,0.75);">Dairy &amp; Livestock Gear</span>
        </div>
        <div style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.16);border-radius:12px;padding:12px;">
            <i class="fas fa-seedling" style="color:#6EE7B7;font-size:16px;margin-bottom:6px;display:block;"></i>
            <strong style="display:block;font-size:12px;color:#fff;">Agriculture</strong>
            <span style="font-size:11px;color:rgba(255,255,255,0.75);">Pumps &amp; Irrigation</span>
        </div>
        <div style="background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.16);border-radius:12px;padding:12px;">
            <i class="fas fa-bolt" style="color:#7DD3FC;font-size:16px;margin-bottom:6px;display:block;"></i>
            <strong style="display:block;font-size:12px;color:#fff;">Control &amp; Fencing</strong>
            <span style="font-size:11px;color:rgba(255,255,255,0.75);">Controllers &amp; Security</span>
        </div>
    </div>

    <div style="position:relative;z-index:2;margin-top:22px;padding-top:16px;border-top:1px solid rgba(255,255,255,0.16);font-size:11.5px;color:rgba(255,255,255,0.82);display:flex;flex-wrap:wrap;gap:12px;justify-content:space-between;">
        <span><i class="fas fa-map-marker-alt" style="color:#6EE7B7;"></i> Mutur-01, Sri Lanka</span>
        <span><i class="fas fa-phone-alt" style="color:#7DD3FC;"></i> <?php echo STORE_PHONE_1; ?></span>
    </div>
</div>
