<?php
defined( 'ABSPATH' ) || exit;

final class Pera_ML_Language_Registry {
	/** @return array<string,array<string,mixed>> */
	public function all() {
		$languages = array(
			'en' => array( 'code' => 'en', 'name' => 'English', 'native_name' => 'English', 'compact_name' => 'EN', 'prefix' => '', 'direction' => 'ltr', 'enabled' => true, 'source' => true ),

			'tr' => array(
				'code' => 'tr', 'name' => 'Turkish', 'native_name' => 'Türkçe', 'compact_name' => 'TR', 'prefix' => 'tr',
				'direction' => 'ltr', 'enabled' => true, 'source' => false, 'hreflang' => 'tr-TR',
				'instructions' => 'Translate into natural, professional Turkish suitable for a Turkish property developer, buyer or investor. Preserve proper nouns, project names, company names and glossary-protected terms exactly as instructed. Use natural Turkish real-estate and commercial terminology rather than literal English calques.',
			),
		);
		$enabled = get_option( 'pera_ml_enabled_languages', array( 'en', 'tr' ) );
		$enabled = is_array( $enabled ) ? array_map( 'sanitize_key', $enabled ) : array( 'en' );
		$enabled[] = 'en';
		foreach ( $languages as $code => &$language ) {
			$language['enabled'] = in_array( $code, $enabled, true );
		}
		unset( $language );
		return apply_filters( 'pera_ml_languages', $languages );
	}

	public function get( $code ) {
		$languages = $this->all();
		return isset( $languages[ $code ] ) ? $languages[ $code ] : null;
	}

	/** @return array<string,array<string,mixed>> */
	public function enabled() {
		return array_filter( $this->all(), static function ( $language ) { return ! empty( $language['enabled'] ); } );
	}

	/** Languages advertised through public discovery surfaces such as selectors and hreflang. */
	public function publicly_available() {
		return array_filter( $this->enabled(), array( $this, 'is_publicly_available' ) );
	}

	public function is_publicly_available( $language ) {
		return 'en' === $language['code'] || ( 'tr' === $language['code'] && PERA_ML_PUBLIC_TURKISH_ENABLED );
	}

	public function from_prefix( $prefix ) {
		foreach ( $this->enabled() as $language ) {
			if ( ! empty( $language['prefix'] ) && $language['prefix'] === $prefix ) {
				return $language;
			}
		}
		return null;
	}
}
