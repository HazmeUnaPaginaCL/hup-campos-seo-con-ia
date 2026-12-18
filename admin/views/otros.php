<?php
/**
 * Vista «Más de HUP»: arriba la tarjeta Free vs Pro (hup-ui/free-vs-pro.php)
 * y debajo los demás plugins HUP (hup-ui/otros-plugins.php).
 *
 * Se carga con `require` dentro de Admin\Menu::render(), así que sus variables
 * son locales a ese método.
 *
 * phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 *
 * @package HUP\CamposSeoIA
 */

defined( 'ABSPATH' ) || exit;

require __DIR__ . '/partials/layout-open.php';

// Lo que tienen los dos primero; lo que suma el Pro después.
$hcsai_fvp = include HCSAI_PATH . 'hup-ui/free-vs-pro.php';
if ( is_callable( $hcsai_fvp ) ) {
    $hcsai_fvp( [
        'filas' => [
            [ 'Generar SEO de un producto o post a la vez', true, true ],
            [ 'Score SEO y escaneo del catálogo', true, true ],
            [ 'Crear y mejorar posts con IA', true, true ],
            [ 'Generar SEO de muchos contenidos de una vez', false, true ],
            [ 'Elegir qué campos generar', false, true ],
            [ 'SEO de páginas', false, true ],
            [ 'Ver el progreso del lote', false, true ],
        ],
        'pro'   => $hcsai_pro['activo'], // Lo calcula layout-open.php.
        'url'   => \HUP\CamposSeoIA\Admin\Pro::URL,
    ] );
}
?>
<div class="hup-group-label">Otros plugins HUP</div>
<?php
$hcsai_otros = include HCSAI_PATH . 'hup-ui/otros-plugins.php';
if ( is_callable( $hcsai_otros ) ) {
    $hcsai_otros( 'hup-campos-seo-con-ia' );
}

require __DIR__ . '/partials/layout-close.php';
