<?php
/**
 * Thank You page — served at /thank-you (see inc/thank-you.php).
 * Markup and styles are the provided "Monte Napoleone Thank You" design,
 * unchanged; it deliberately does not use the site header, footer or styles.
 *
 * @package monte-napoleone
 */

defined( 'ABSPATH' ) || exit;
?><!doctype html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<style>:root{color-scheme:light;box-sizing:border-box;padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}html{scroll-padding-top:env(safe-area-inset-top,0px)}body{margin:0;padding:0;font:14px -apple-system,BlinkMacSystemFont,sans-serif;background:#fff;color:#000}img{max-width:100%}[hidden]:not([hidden=until-found i]){display:none!important}</style>
<title>Monte Napoleone Thank You</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Almarai:wght@300;400;700;800&display=swap">
<style>
/* Layout: one centered column over a dimmed project render; brand mark top, confirmation, next steps, WhatsApp. Single dark look by design. */
:root{
  --ink:#000000; --surface:rgba(255,255,255,.06); --line:rgba(255,255,255,.16);
  --text:#FFFFFF; --muted:#D2D2D2; --yellow:#FFC226; --wa:#25D366;
  --font:"Almarai", Tahoma, "Segoe UI", Arial, sans-serif;
  color-scheme:dark;
}
html,body{height:100%}
body{background:var(--ink);color:var(--text);font-family:var(--font);margin:0}
.page{position:relative;min-height:100%;display:flex;flex-direction:column;align-items:center;overflow:hidden;
  padding-left:max(16px, env(safe-area-inset-left, 0px));padding-right:max(16px, env(safe-area-inset-right, 0px));padding-block:32px}
.bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;opacity:.4;max-width:none}
.shade{position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.72) 0%,rgba(0,0,0,.55) 45%,rgba(0,0,0,.94) 100%)}
.brand{position:relative;height:34px;width:auto}
main{position:relative;flex:1;width:100%;max-width:780px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:clamp(28px,4vw,40px);text-align:center;padding-block:clamp(32px,6vw,56px)}
.mark{width:96px;height:96px;border-radius:50%;background:var(--yellow);display:grid;place-items:center;box-shadow:0 0 0 12px rgba(255,194,38,.15),0 0 0 26px rgba(255,194,38,.06);animation:pop .6s cubic-bezier(.2,.9,.3,1.3) both}
@keyframes pop{from{transform:scale(.6)}to{transform:scale(1)}}
@media (prefers-reduced-motion: reduce){.mark{animation:none}}
.head{display:flex;flex-direction:column;align-items:center;gap:16px}
.eyebrow{margin:14px 0 0;font-size:15px;font-weight:700;color:var(--yellow)}
h1{margin:0;font-size:clamp(34px,6vw,56px);font-weight:800;line-height:1.3;text-wrap:balance}
.lead{margin:0;max-width:34em;font-size:clamp(16px,1.8vw,19px);line-height:1.9;color:var(--muted)}
.steps{width:100%;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:clamp(8px,1.5vw,12px);list-style:none;margin:0;padding:0}
.step{background:var(--surface);border:1px solid var(--line);border-radius:12px;padding:clamp(14px,2vw,20px) clamp(8px,1.5vw,18px);display:flex;flex-direction:column;align-items:center;gap:10px;min-width:0}
.num{width:36px;height:36px;border-radius:50%;border:2px solid var(--yellow);color:var(--yellow);font-weight:800;font-size:15px;display:grid;place-items:center}
.step.done .num{background:var(--yellow);color:var(--ink)}
.step span:last-child{font-size:clamp(13px,1.6vw,16px);font-weight:800;line-height:1.6}
.chips{display:flex;flex-wrap:wrap;justify-content:center;gap:8px}
.chip{padding:8px 16px;border-radius:999px;background:rgba(0,0,0,.5);border:1px solid var(--line);font-size:14px;font-weight:700}
.cta{display:flex;flex-direction:column;align-items:center;gap:12px}
.cta p{margin:0;font-size:15px;color:var(--muted)}
.wa{display:inline-flex;align-items:center;gap:10px;min-height:56px;padding:0 28px;background:#FFFFFF;color:#000000;border-radius:999px;text-decoration:none;font-size:16px;font-weight:800;box-shadow:0 12px 30px rgba(0,0,0,.35);transition:transform .2s ease}
.wa:hover{transform:translateY(-2px)}
.wa:focus-visible{outline:3px solid var(--yellow);outline-offset:3px}
.wa svg{fill:var(--wa);flex-shrink:0}
.sign{position:relative;display:flex;flex-direction:column;align-items:center;gap:10px}
.sign img{width:110px;height:auto}
.sign span{font-size:12px;font-weight:700;letter-spacing:.3em;color:var(--yellow)}
</style>
<style>.mn-wa-btn *{pointer-events:none}</style>
<?php wp_head(); ?>
</head>
<body <?php body_class( 'mn-thank-you' ); ?>>
<?php wp_body_open(); ?>
<div class="page" dir="rtl" lang="ar">
  <img class="bg" src="<?php echo esc_url( mn_asset( 'thank-you-bg.jpg' ) ); ?>" alt="" aria-hidden="true">
  <div class="shade" aria-hidden="true"></div>
  <img class="brand" src="<?php echo esc_url( mn_asset( 'logo-reportage.png' ) ); ?>" alt="Reportage Egypt">
  <main>
    <div class="head">
      <div class="mark" aria-hidden="true"><svg width="46" height="46" viewBox="0 0 24 24" fill="none" stroke="#000" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
      <p class="eyebrow">تم استلام طلبك بنجاح</p>
      <h1 role="status">شكرًا لتسجيلك!</h1>
      <p class="lead">سيتواصل معك أحد مستشاري مونتي نابوليوني قريبًا لمساعدتك في اختيار الوحدة المناسبة وخطة السداد التي تناسبك.</p>
    </div>
    <ol class="steps" aria-label="الخطوات القادمة">
      <li class="step done"><span class="num">1</span><span>استلمنا بياناتك</span></li>
      <li class="step"><span class="num">2</span><span>يتواصل معك مستشارنا</span></li>
      <li class="step"><span class="num">3</span><span>تختار وحدتك</span></li>
    </ol>
    <div class="chips">
      <span class="chip">مدينة المستقبل</span>
      <span class="chip">أسعار تبدأ من 6 مليون جنيه</span>
      <span class="chip">مقدم يبدأ من 5%</span>
      <span class="chip">تقسيط حتى 12 سنة</span>
    </div>
    <div class="cta">
      <p>مش عايز تستنى؟ كلمنا دلوقتي</p>
      <a class="wa mn-wa-btn mn-wa--thank-you" href="<?php echo esc_url( mn_thank_you_wa_href() ); ?>" target="_blank" rel="noopener"><svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true"><path d="M17.47 14.38c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.16-.17.2-.35.22-.64.08-.3-.15-1.26-.47-2.39-1.48-.88-.79-1.48-1.76-1.65-2.06-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.03-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.21 3.07c.15.2 2.1 3.2 5.08 4.49.71.31 1.26.49 1.69.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.41-.07-.13-.27-.2-.57-.35M12.05 21.78h-.01a9.87 9.87 0 0 1-5.03-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.88 9.89-9.88 2.64 0 5.12 1.03 6.99 2.9a9.83 9.83 0 0 1 2.89 6.99c0 5.45-4.44 9.88-9.88 9.88m8.41-18.3A11.82 11.82 0 0 0 12.05 0C5.5 0 .16 5.34.16 11.89c0 2.1.55 4.14 1.59 5.95L.06 24l6.3-1.65a11.88 11.88 0 0 0 5.68 1.45h.01c6.55 0 11.89-5.34 11.89-11.89a11.82 11.82 0 0 0-3.48-8.41Z"></path></svg>تواصل معنا عبر واتساب</a>
    </div>
  </main>
  <div class="sign">
    <img src="<?php echo esc_url( mn_asset( 'logo-monte-napoleone.png' ) ); ?>" alt="Monte Napoleone">
    <span dir="ltr" lang="en">OWN YOUR STORY</span>
  </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
