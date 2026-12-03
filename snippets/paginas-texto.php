add_action('wp_head', function () {
    if (!is_page(array(226, 227, 228, 229, 271, 291))) {
        return;
    }
    echo '<style id="pa-paginas-texto">
.entry-header .entry-title{text-align:center;color:#0E2947;font-size:40px;font-weight:700;margin:10px 0 6px}
.entry-header .entry-title::after{content:"";display:block;width:64px;height:4px;border-radius:2px;background:#FFB93D;margin:12px auto 0}
.entry-content{max-width:900px;margin:0 auto;padding:8px 0 40px}
.entry-content p,.entry-content li{font-size:19px;line-height:1.75;color:#14263D;font-weight:500;margin:0 0 1.1em}
.entry-content h2{font-size:30px;line-height:1.25;color:#0E2947;font-weight:700;margin:1.5em 0 .6em}
.entry-content a:not(.wp-block-button__link):not(.proasin-wa){color:#0062EE;font-weight:600}
.entry-content > p:has(> strong:only-child){background:#EEF2F8;border-left:5px solid #FFB93D;border-radius:0 10px 10px 0;padding:18px 22px;color:#0E2947;font-size:20px;margin:1.6em 0}
.entry-content .wp-block-buttons{margin:1.4em 0 2em}
@media (max-width:600px){
.entry-header .entry-title{font-size:32px}
.entry-content p,.entry-content li{font-size:17px;line-height:1.7}
.entry-content h2{font-size:25px}
.entry-content > p:has(> strong:only-child){font-size:18px;padding:14px 16px}
}
.page-id-227 .entry-content,.page-id-271 .entry-content,.page-id-291 .entry-content{max-width:1060px}
.pa-contact .pa-c-lead{font-size:21px;line-height:1.65;text-align:center;max-width:780px;margin:0 auto 2em;color:#14263D}
.pa-contact .pa-c-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:22px;margin:0 0 .5em}
.pa-contact .pa-c-card{background:#fff;border:1px solid #E1E8F2;border-radius:18px;padding:28px 26px;box-shadow:0 4px 16px rgba(14,41,71,.07);display:flex;flex-direction:column;align-items:flex-start;gap:10px}
.pa-contact .pa-c-card--wa{background:linear-gradient(135deg,#0E2947,#12365F);border:0}
.pa-contact .pa-c-card.pa-c-card--wa h2,.pa-contact .pa-c-card.pa-c-card--wa p{color:#fff}
.pa-contact .pa-c-ico{display:inline-flex;align-items:center;justify-content:center;width:58px;height:58px;border-radius:50%;background:#EEF2F8;color:#0062EE;font-size:0;line-height:0}
.pa-contact .pa-c-ico svg{width:30px;height:30px}
.pa-contact .pa-c-card--soft .pa-c-ico{background:#fff}
.pa-contact .pa-c-card.pa-c-card--wa .pa-c-ico{background:rgba(255,255,255,.12);color:#FFB93D}
.pa-contact .pa-c-card h2{font-size:24px;margin:0;color:#0E2947}
.pa-contact .pa-c-card p{font-size:17px;line-height:1.55;margin:0 0 6px;font-weight:500}
.pa-contact .pa-c-btn{display:inline-block;background:#0062EE;color:#fff!important;font-weight:700;font-size:17px;line-height:1.2;border:2px solid #0062EE;border-radius:999px;padding:11px 24px;text-decoration:none!important;transition:transform .15s,filter .15s}
.pa-contact .pa-c-btn:hover,.pa-contact .pa-c-btn:focus-visible{transform:translateY(-2px);filter:brightness(1.08)}
.pa-contact .pa-c-btn--wa{background:#25D366;border-color:#25D366}
.pa-contact .pa-c-btn--ghost{background:#fff;color:#0062EE!important}
.pa-contact .pa-c-h{text-align:center;margin:1.8em 0 .8em}
.pa-contact .pa-c-steps{counter-reset:s;list-style:none;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;padding:0;margin:0}
.pa-contact .pa-c-steps li{counter-increment:s;background:#EEF2F8;border-radius:14px;padding:20px 18px 20px 66px;position:relative;font-size:18px;line-height:1.45;margin:0;color:#14263D}
.pa-contact .pa-c-steps li::before{content:counter(s);position:absolute;left:16px;top:50%;transform:translateY(-50%);width:38px;height:38px;border-radius:50%;background:#FFB93D;color:#0E2947;font-weight:800;display:flex;align-items:center;justify-content:center}
.pa-contact .pa-c-cta{margin-top:2em;text-align:center;background:#0E2947;border-radius:18px;padding:30px 20px}
.pa-contact .pa-c-cta p{color:#fff;font-size:20px;margin:0 0 14px}
@media (max-width:767px){
.pa-contact .pa-c-lead{font-size:18px}
.pa-contact .pa-c-grid,.pa-contact .pa-c-steps{grid-template-columns:1fr}
.pa-contact .pa-c-card{padding:22px 20px}
.pa-contact .pa-c-btn{font-size:16px}
}
.pa-contact #como-comprar{scroll-margin-top:24px}
.pa-contact .pa-c-steps--4{grid-template-columns:repeat(2,minmax(0,1fr))}
.pa-contact .pa-c-steps li a{color:#0062EE;font-weight:700}
.pa-contact .pa-c-grid--info{margin-top:22px;grid-template-columns:1fr}
.pa-contact .pa-c-card--soft{background:#EEF2F8;border-color:#EEF2F8;box-shadow:none}
.pa-contact .pa-c-card h3{font-size:22px;margin:0;color:#0E2947}
.pa-contact .pa-c-faq{max-width:820px;margin:0 auto}
.pa-contact .pa-c-faq details{background:#fff;border:1px solid #E1E8F2;border-radius:12px;padding:4px 18px;margin:0 0 10px}
.pa-contact .pa-c-faq summary{cursor:pointer;font-size:18px;font-weight:700;color:#0E2947;padding:14px 0;list-style:none;position:relative;padding-right:28px}
.pa-contact .pa-c-faq summary::-webkit-details-marker{display:none}
.pa-contact .pa-c-faq summary::after{content:"+";position:absolute;right:0;top:50%;transform:translateY(-50%);font-size:26px;color:#0062EE}
.pa-contact .pa-c-faq details[open] summary::after{content:"\2212"}
.pa-contact .pa-c-faq details p{font-size:17px;margin:0 0 14px}
@media (max-width:767px){.pa-contact .pa-c-steps--4{grid-template-columns:1fr}}
.pa-contact #politica-despacho{scroll-margin-top:24px}
.pa-contact .pa-c-policy{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
.pa-contact .pa-c-policy section{background:#fff;border:1px solid #E1E8F2;border-left:5px solid #FFB93D;border-radius:14px;padding:20px 22px}
.pa-contact .pa-c-policy h3{font-size:20px;margin:0 0 8px;color:#0E2947}
.pa-contact .pa-c-policy p{font-size:17px;line-height:1.6;margin:0}
@media (max-width:767px){.pa-contact .pa-c-policy{grid-template-columns:1fr}}
.pa-contact #cotizar{scroll-margin-top:24px}
.pa-contact .pa-emp-chips{list-style:none;display:flex;flex-wrap:wrap;gap:10px;justify-content:center;padding:0;margin:0 0 6px}
.pa-contact .pa-emp-chips li{background:#EEF2F8;border-radius:999px;padding:10px 18px;font-weight:700;font-size:17px;line-height:1.2;color:#0E2947;margin:0}
</style>';
});
