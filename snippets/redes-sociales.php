add_action('astra_footer_before', function () {
    $redes = array(
        array(
            'nombre' => 'Facebook',
            'url'    => 'https://www.facebook.com/profile.php?id=100092008603842',
            'svg'    => '<svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor" aria-hidden="true" focusable="false"><path d="M13.5 21v-7.5h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.5-1.5h1.6V4.4c-.3 0-1.2-.1-2.3-.1-2.3 0-3.9 1.4-3.9 4v2.2H8v3h2.4V21h3.1z"/></svg>',
        ),
        array(
            'nombre' => 'Instagram',
            'url'    => 'https://www.instagram.com/proasinredes/',
            'svg'    => '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1" fill="currentColor" stroke="none"/></svg>',
        ),
    );
    echo '<div class="pa-social"><span class="pa-social-label">Síguenos</span><ul class="pa-social-list">';
    foreach ($redes as $r) {
        echo '<li><a href="' . esc_url($r['url']) . '" target="_blank" rel="noopener noreferrer" aria-label="PROASIN en ' . esc_attr($r['nombre']) . '" title="' . esc_attr($r['nombre']) . '">' . $r['svg'] . '</a></li>';
    }
    echo '</ul></div>';
    static $css = false;
    if (!$css) {
        $css = true;
        echo '<style id="pa-social-css">
.pa-social{background:#0E2947;color:#fff;text-align:center;padding:26px 16px 4px}
.pa-social-label{display:block;font-weight:600;font-size:15px;letter-spacing:.02em;margin-bottom:10px}
.pa-social-list{list-style:none;margin:0;padding:0;display:flex;justify-content:center;gap:14px}
.pa-social-list li{margin:0;padding:0}
.pa-social-list a{display:flex;align-items:center;justify-content:center;width:44px;height:44px;border-radius:50%;border:2px solid #FFB93D;color:#FFB93D;transition:background .2s,color .2s}
.pa-social-list a:hover,.pa-social-list a:focus-visible{background:#FFB93D;color:#0E2947}
</style>';
    }
});
