<?php
/**
 * Schema de la respuesta JSON que se le pide a la IA.
 *
 * Se construye en un solo formato —el subconjunto de OpenAPI que usa el
 * responseSchema de Gemini, con tipos en mayúsculas— y cada proveedor lo
 * adapta al suyo. Antes solo existía para Gemini, dentro de GeminiProvider,
 * y OpenAI pedía un JSON libre.
 *
 * @package HUP\CamposSeoIA\AI
 */

namespace HUP\CamposSeoIA\AI;

defined( 'ABSPATH' ) || exit;

class ResponseSchema {

    /**
     * Descripción de cada campo.
     *
     * @return array<string, array>
     */
    private static function field_schemas(): array {
        $texto = static function ( string $desc ): array {
            return [ 'type' => 'STRING', 'description' => $desc ];
        };

        return [
            'seo_title'           => $texto( 'Titulo SEO optimizado, maximo 60 caracteres' ),
            'meta_description'    => $texto( 'Meta descripcion, 120-160 caracteres' ),
            'focus_keyword'       => $texto( 'Palabra clave principal' ),
            'og_title'            => $texto( 'Titulo Open Graph' ),
            'og_description'      => $texto( 'Descripcion Open Graph' ),
            'alt_text'            => $texto( 'Texto alternativo para imagen, maximo 120 caracteres' ),
            'product_description' => $texto( 'Descripcion completa del producto, minimo 150 palabras' ),
            'short_description'   => $texto( 'Descripcion corta del producto, 1-2 oraciones' ),
            'post_title'          => $texto( 'Titulo del post' ),
            'post_content'        => $texto( 'Contenido completo del post' ),
            'tags'                => [
                'type'        => 'ARRAY',
                'items'       => [ 'type' => 'STRING' ],
                'description' => 'Etiquetas SEO relevantes',
            ],
        ];
    }

    /**
     * Construye el schema para una lista de campos.
     *
     * Recibe la lista en vez de deducirla de un "tipo": qué campos se piden lo
     * decide Settings::generated_fields(), que es filtrable.
     *
     * @param array<string> $fields Campos a pedir.
     * @return array Schema; vacío si ningún campo es conocido.
     */
    public static function for_fields( array $fields ): array {
        $catalogo   = self::field_schemas();
        $properties = [];

        foreach ( $fields as $field ) {
            if ( isset( $catalogo[ $field ] ) ) {
                $properties[ $field ] = $catalogo[ $field ];
            }
        }

        if ( empty( $properties ) ) {
            return [];
        }

        // Todo campo que se pide es obligatorio. Antes solo lo eran el título, la
        // meta descripción y la palabra clave, y Gemini se saltaba el resto: las
        // descripciones y la de redes llegaban vacías y se pagaba igual la
        // llamada. Lo que no se quiere ya no se pide (Settings::fields_for(), la
        // selección de campos y missing_fields()), así que nada de lo pedido
        // sobra. Se exigen solo claves de properties: exigir una que no está
        // hace que Gemini rechace el schema.
        $required = array_keys( $properties );

        return [
            'type'       => 'OBJECT',
            'properties' => $properties,
            'required'   => $required,
        ];
    }
}
