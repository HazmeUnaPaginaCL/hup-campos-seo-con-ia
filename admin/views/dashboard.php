<?php
/**
 * Vista de administración.
 *
 * Las vistas se cargan con `require` DENTRO de un método de Admin\Menu, así que
 * las variables de este archivo son locales a ese método, no globales: el sniff
 * de prefijos no puede verlo desde aquí y marcaría cada una como global sin
 * prefijo. Los $_GET son filtros, orden y paginación de un listado de solo
 * lectura —no cambian estado, así que no llevan nonce— y todos van sanitizados
 * al leerlos. meta_query es la forma soportada de filtrar por los campos que
 * escriben los plugins SEO, y el listado va paginado.
 *
 * phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
 * phpcs:disable WordPress.Security.NonceVerification.Recommended
 * phpcs:disable WordPress.DB.SlowDBQuery
 *
 * @package HUP\CamposSeoIA
 */

defined( 'ABSPATH' ) || exit;

$seo_plugin  = \HUP\CamposSeoIA\SEO\PluginDetector::detect_active();
$seo_name    = \HUP\CamposSeoIA\SEO\PluginDetector::display_name( $seo_plugin );
$has_woo     = class_exists( 'WooCommerce' );
$provider    = \HUP\CamposSeoIA\Settings::provider();
$model       = \HUP\CamposSeoIA\Settings::model();
$conn_status = \HUP\CamposSeoIA\Settings::connection_status( $provider );
$providers   = \HUP\CamposSeoIA\Settings::providers_display();
$monthly     = \HUP\CamposSeoIA\Logger::monthly_cost();
$stats       = \HUP\CamposSeoIA\Logger::stats();
$last_logs   = \HUP\CamposSeoIA\Logger::get_recent( 8 );
$usd_to_clp  = \HUP\CamposSeoIA\Settings::usd_to_clp();

// Montos en formato chileno. En pesos sin decimales; lo que no llega a $1 se muestra
// «< $1» en vez de «$0». En dólares, 2 decimales, o 4 si el monto es de centavos.
$clp_text = static function ( float $usd ) use ( $usd_to_clp ): string {
    $clp = $usd * $usd_to_clp;
    if ( $clp > 0 && $clp < 1 ) {
        return '< $1';
    }
    return '$' . number_format( $clp, 0, ',', '.' );
};
$usd_text = static function ( float $usd ): string {
    return 'US$' . number_format( $usd, ( $usd > 0 && $usd < 0.01 ) ? 4 : 2, ',', '.' );
};

// Contar productos/posts con y sin SEO, con el mismo criterio que los listados.
if ( $has_woo ) {
    \HUP\CamposSeoIA\SEO\Status::fill_missing( 'product' );
    $products = \HUP\CamposSeoIA\SEO\Status::counts( 'product' );
}

\HUP\CamposSeoIA\SEO\Status::fill_missing( 'post' );
$posts = \HUP\CamposSeoIA\SEO\Status::counts( 'post' );

require __DIR__ . '/partials/layout-open.php';
?>

<!-- Stats -->
<div class="hup-grid hcsai-stats">
    <?php if ( $has_woo ) : ?>
    <a href="<?php echo esc_url( \HUP\CamposSeoIA\Admin\Menu::url( [ 'tab' => 'productos', 'seo_status' => 'done' ] ) ); ?>" class="hup-stat" title="Ver productos con SEO">
        <div class="hup-stat__label">Productos con SEO</div>
        <div class="hup-stat__value"><?php echo esc_html( $products['with_seo'] ); ?> / <?php echo esc_html( $products['total'] ); ?></div>
    </a>
    <a href="<?php echo esc_url( \HUP\CamposSeoIA\Admin\Menu::url( [ 'tab' => 'productos', 'seo_status' => 'pending' ] ) ); ?>" class="hup-stat" title="Ver productos sin SEO">
        <div class="hup-stat__label">Productos sin SEO</div>
        <div class="hup-stat__value"><?php echo esc_html( $products['without_seo'] ); ?></div>
        <?php if ( $products['unscanned'] > 0 ) : ?><p class="hup-hint">Incluye <?php echo esc_html( $products['unscanned'] ); ?> sin escanear</p><?php endif; ?>
    </a>
    <?php endif; ?>
    <a href="<?php echo esc_url( \HUP\CamposSeoIA\Admin\Menu::url( [ 'tab' => 'blog', 'seo_status' => 'pending' ] ) ); ?>" class="hup-stat" title="Ver posts sin SEO">
        <div class="hup-stat__label">Posts sin SEO</div>
        <div class="hup-stat__value"><?php echo esc_html( $posts['without_seo'] ); ?></div>
        <?php if ( $posts['unscanned'] > 0 ) : ?><p class="hup-hint">Incluye <?php echo esc_html( $posts['unscanned'] ); ?> sin escanear</p><?php endif; ?>
    </a>
    <div class="hup-stat">
        <div class="hup-stat__label">Gasto del mes</div>
        <div class="hup-stat__value"><?php echo esc_html( $clp_text( $monthly ) ); ?></div>
        <div class="hup-stat__sub"><?php echo esc_html( $usd_text( $monthly ) ); ?></div>
    </div>
    <div class="hup-stat">
        <div class="hup-stat__label">Generaciones totales</div>
        <div class="hup-stat__value"><?php echo esc_html( number_format( $stats['total_generations'], 0, ',', '.' ) ); ?></div>
    </div>
</div>

<!-- Sistema -->
<div class="hup-notice"><span class="dashicons dashicons-info" aria-hidden="true"></span><p>Si los scores no reflejan el contenido actual, escanea los productos para leer sus campos SEO sin usar IA. <?php if ( $has_woo ) : ?><a href="<?php echo esc_url( \HUP\CamposSeoIA\Admin\Menu::url( [ 'tab' => 'productos' ] ) . '#hcsai-scan' ); ?>">Ir a Productos</a><?php endif; ?></p></div>

<div class="hup-card">
    <div class="hup-card__head"><h3 class="hup-card__title">Estado del sistema</h3></div>
    <div class="hup-card__body"><div class="hup-status-row">
        <div>
            <span>Proveedor IA</span>
            <strong><?php echo esc_html( $providers[ $provider ] ?? $provider ); ?></strong>
        </div>
        <div>
            <span>Conexión API</span>
                <?php if ( 'ok' === $conn_status ) : ?>
                    <strong class="hup-badge hup-badge--success hup-badge--dot">Verificada</strong>
                <?php elseif ( 'error' === $conn_status ) : ?>
                    <strong class="hup-badge hup-badge--danger hup-badge--dot">Error</strong>
                <?php else : ?>
                    <strong class="hup-badge hup-badge--warning hup-badge--dot">Sin verificar</strong>
                <?php endif; ?>
        </div>
        <div>
            <span>Modelo activo</span>
            <strong><?php echo esc_html( $model ); ?></strong>
        </div>
        <div>
            <span>Plugin SEO</span>
            <strong><?php echo esc_html( $seo_name ); ?></strong>
        </div>
        <div>
            <span>WooCommerce</span>
            <strong><?php echo $has_woo ? 'Activo' : 'No detectado'; ?></strong>
        </div>
    </div></div>
</div>

<!-- Log reciente -->
<div class="hup-card">
    <div class="hup-card__head"><h3 class="hup-card__title">Últimas generaciones</h3></div>
    <div class="hup-card__body">
    <?php if ( empty( $last_logs ) ) : ?>
        <div class="hup-empty"><div class="hup-empty__icon"><span class="dashicons dashicons-list-view" aria-hidden="true"></span></div><div class="hup-empty__title">Aún no hay generaciones</div><p>Genera el SEO de un producto o post para ver aquí su historial.</p></div>
    <?php else : ?>
    <div class="hcsai-table-scroll"><table class="hup-table">
        <thead>
            <tr>
                <th>Post</th>
                <th>Tipo</th>
                <th>Acción</th>
                <th>Tokens</th>
                <th>USD</th>
                <th>CLP</th>
                <th>Estado</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ( $last_logs as $log ) : ?>
            <tr>
                <td><?php echo esc_html( $log->post_title ?? '#' . $log->post_id ); ?></td>
                <td><?php echo esc_html( $log->post_type ); ?></td>
                <td><?php echo esc_html( $log->action ); ?></td>
                <td><?php echo esc_html( number_format( $log->tokens_used ) ); ?></td>
                <td><?php echo esc_html( $usd_text( (float) $log->cost_usd ) ); ?></td>
                <td><?php echo esc_html( $clp_text( (float) $log->cost_usd ) ); ?></td>
                <td>
                    <?php if ( 'ok' === $log->status ) : ?>
                        <span class="hup-badge hup-badge--success hup-badge--dot">Completado</span>
                    <?php else : ?>
                        <span class="hup-badge hup-badge--danger hup-badge--dot" title="<?php echo esc_attr( $log->error_msg ?? '' ); ?>">Error</span>
                        <?php if ( ! empty( $log->error_msg ) ) : ?>
                        <div class="hcsai-log-error"><?php echo esc_html( mb_substr( $log->error_msg, 0, 100 ) ); ?></div>
                        <?php endif; ?>
                    <?php endif; ?>
                </td>
                <td><?php
                    $dt = new \DateTime( $log->created_at, new \DateTimeZone( 'UTC' ) );
                    $dt->setTimezone( new \DateTimeZone( wp_timezone_string() ) );
                    echo esc_html( $dt->format( 'd/m/Y H:i' ) );
                ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/partials/layout-close.php'; ?>
