<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="archer-nav" id="archer-nav">
    <div class="nav-inner">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav-logo">
            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <polygon points="16,2 30,28 2,28" fill="#1A5FE8"/>
                <rect x="8" y="20" width="16" height="8" fill="#0C0F1A"/>
            </svg>
            <span>ARCHER AI</span>
        </a>

        <?php wp_nav_menu( [
            'theme_location'  => 'primary',
            'container'       => 'nav',
            'container_class' => 'nav-menu-container',
            'menu_class'      => 'nav-links',
            'fallback_cb'     => false,
        ] ); ?>

        <a href="#contacto" class="nav-cta">Diagnóstico gratuito</a>

        <button class="nav-hamburger" aria-label="Menú" aria-expanded="false" id="nav-hamburger">
            <span></span>
            <span></span>
            <span></span>
        </button>
    </div>

    <div class="mobile-menu" id="mobile-menu" role="navigation" aria-label="Menú móvil">
        <?php wp_nav_menu( [
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'mobile-nav-links',
            'fallback_cb'    => false,
        ] ); ?>
        <a href="#contacto" class="mobile-cta" id="mobile-cta">Diagnóstico gratuito</a>
    </div>
</header>
