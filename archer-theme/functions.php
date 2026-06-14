<?php

function archer_enqueue_assets() {
    wp_enqueue_style(
        'archer-google-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap',
        [],
        null
    );
    wp_enqueue_style(
        'archer-main',
        get_template_directory_uri() . '/assets/css/main.css',
        ['archer-google-fonts'],
        '1.0'
    );
    wp_enqueue_script(
        'archer-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        '1.0',
        true
    );
    add_filter('script_loader_tag', function( $tag, $handle ) {
        if ( $handle === 'archer-main' ) {
            return str_replace( ' src', ' defer src', $tag );
        }
        return $tag;
    }, 10, 2);
}
add_action( 'wp_enqueue_scripts', 'archer_enqueue_assets' );

function archer_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', [
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ] );
    add_theme_support( 'custom-logo' );
    register_nav_menus( [
        'primary' => 'Menú Principal',
    ] );
}
add_action( 'after_setup_theme', 'archer_setup' );

function archer_widgets_init() {
    register_sidebar( [
        'name'          => 'Footer Widgets',
        'id'            => 'footer-widgets',
        'description'   => 'Widgets del pie de página',
        'before_widget' => '<div class="footer-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="widget-title">',
        'after_title'   => '</h4>',
    ] );
}
add_action( 'widgets_init', 'archer_widgets_init' );

// Contact form handler
add_action( 'admin_post_nopriv_archer_contact', 'archer_handle_contact' );
add_action( 'admin_post_archer_contact', 'archer_handle_contact' );
function archer_handle_contact() {
    if ( ! isset( $_POST['archer_nonce'] ) || ! wp_verify_nonce( $_POST['archer_nonce'], 'archer_contact' ) ) {
        die( 'Error de seguridad.' );
    }
    $nombre   = sanitize_text_field( $_POST['nombre'] ?? '' );
    $email    = sanitize_email( $_POST['email'] ?? '' );
    $whatsapp = sanitize_text_field( $_POST['whatsapp'] ?? '' );
    $mensaje  = sanitize_textarea_field( $_POST['mensaje'] ?? '' );

    $to      = 'hola@archer.marketing';
    $subject = 'Nuevo diagnóstico — Archer AI';
    $body    = "Nombre: $nombre\nEmail: $email\nWhatsApp: $whatsapp\nMensaje:\n$mensaje";
    $headers = [
        'Content-Type: text/plain; charset=UTF-8',
        "Reply-To: $nombre <$email>",
    ];

    wp_mail( $to, $subject, $body, $headers );
    wp_redirect( home_url( '/?enviado=1' ) );
    exit;
}
