<?php
/**
 * Lo que el panel sabe del addon Pro: si está activo y dónde se ve.
 *
 * El gratuito no busca clases ni archivos del addon: solo lee el filtro
 * `hcsai_pro_estado`, que el addon cambia al cargarse. Tampoco valida
 * licencias: si el addon dice tenerla, el panel solo lo muestra.
 *
 * @package HUP\CamposSeoIA\Admin
 */

namespace HUP\CamposSeoIA\Admin;

defined( 'ABSPATH' ) || exit;

class Pro {

    /** Página del addon. Única fuente: la usa el botón «Ver versión Pro». */
    public const URL = 'https://hazmeunapagina.cl/hup-campos-seo-con-ia-pro';

    /**
     * Estado del addon, ya normalizado.
     *
     * `licencia` es 'activa', 'inactiva' o null (el addon todavía no tiene
     * sistema de licencias, y entonces el header no muestra esa insignia).
     *
     * @return array{activo: bool, licencia: ?string}
     */
    public static function estado(): array {
        $estado = apply_filters( 'hcsai_pro_estado', [ 'activo' => false, 'licencia' => null ] );
        $estado = is_array( $estado ) ? $estado : [];

        $licencia = $estado['licencia'] ?? null;
        if ( ! in_array( $licencia, [ 'activa', 'inactiva' ], true ) ) {
            $licencia = null;
        }

        $activo = ! empty( $estado['activo'] );

        return [
            'activo'   => $activo,
            'licencia' => $activo ? $licencia : null,
        ];
    }

    public static function activo(): bool {
        return self::estado()['activo'];
    }
}
