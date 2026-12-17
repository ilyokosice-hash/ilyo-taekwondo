<?php
/**
 * Aktualizácie témy z GitHubu.
 *
 * Téma sa pozrie na najnovšie vydanie (release) v repozitári na GitHube.
 * Ak je tam novšia verzia, WordPress ju ponúkne v Nástenka › Aktualizácie
 * a vo Vzhľad › Témy, takže stačí kliknúť na „Aktualizovať“.
 *
 * Každé vydanie musí mať prílohy:
 *   - ilyo-taekwondo.zip  (téma, priečinok ilyo-taekwondo/ vo vnútri)
 *   - verzia.json         ({"version":"1.10.0"})
 * Obe vytvára automaticky GitHub Action pri značke (tagu) v1.x.y.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'ILYO_GITHUB_REPO', 'ilyokosice-hash/ilyo-taekwondo' );

/**
 * Najnovšia vydaná verzia na GitHube (uložená v cache na 6 hodín).
 *
 * @return array|false  [ 'version' => '1.10.0', 'package' => url, 'url' => url ] alebo false.
 */
function ilyo_github_najnovsia() {
	$cache = get_site_transient( 'ilyo_github_release' );
	if ( is_array( $cache ) ) {
		return empty( $cache['version'] ) ? false : $cache;
	}

	$zaklad = 'https://github.com/' . ILYO_GITHUB_REPO . '/releases';
	$odpoved = wp_remote_get( $zaklad . '/latest/download/verzia.json', array(
		'timeout'     => 10,
		'redirection' => 5,
		'headers'     => array( 'Accept' => 'application/json' ),
		'user-agent'  => 'ILYO-Taekwondo-Theme/' . ILYO_VER,
	) );

	$data = false;
	if ( ! is_wp_error( $odpoved ) && 200 === (int) wp_remote_retrieve_response_code( $odpoved ) ) {
		$json = json_decode( wp_remote_retrieve_body( $odpoved ), true );
		if ( is_array( $json ) && ! empty( $json['version'] ) && preg_match( '/^\d+(\.\d+)*$/', $json['version'] ) ) {
			$data = array(
				'version' => $json['version'],
				'package' => $zaklad . '/download/v' . $json['version'] . '/ilyo-taekwondo.zip',
				'url'     => $zaklad . '/tag/v' . $json['version'],
			);
		}
	}

	// Pri chybe skúsime znova o hodinu, inak o 6 hodín.
	set_site_transient( 'ilyo_github_release', $data ? $data : array(), $data ? 6 * HOUR_IN_SECONDS : HOUR_IN_SECONDS );
	return $data;
}

/* Ponúknuť novú verziu vo WordPresse. */
add_filter( 'pre_set_site_transient_update_themes', function ( $transient ) {
	if ( ! is_object( $transient ) ) {
		return $transient;
	}
	$slug  = get_template();
	$tema  = wp_get_theme( $slug );
	$nova  = ilyo_github_najnovsia();
	if ( ! $nova || ! $tema->exists() ) {
		return $transient;
	}
	$polozka = array(
		'theme'        => $slug,
		'new_version'  => $nova['version'],
		'url'          => $nova['url'],
		'package'      => $nova['package'],
		'requires'     => $tema->get( 'RequiresWP' ),
		'requires_php' => $tema->get( 'RequiresPHP' ),
	);
	if ( version_compare( $nova['version'], $tema->get( 'Version' ), '>' ) ) {
		if ( ! isset( $transient->response ) || ! is_array( $transient->response ) ) { $transient->response = array(); }
		$transient->response[ $slug ] = $polozka;
	} else {
		if ( isset( $transient->response[ $slug ] ) ) { unset( $transient->response[ $slug ] ); }
		if ( ! isset( $transient->no_update ) || ! is_array( $transient->no_update ) ) { $transient->no_update = array(); }
		$transient->no_update[ $slug ] = $polozka;
	}
	return $transient;
} );

/* „Skontrolovať znova“ v Nástenka › Aktualizácie zmaže aj našu cache. */
add_action( 'load-update-core.php', function () {
	if ( isset( $_GET['force-check'] ) ) {
		delete_site_transient( 'ilyo_github_release' );
	}
} );

/* Po aktualizácii zmazať cache, aby sa nová verzia hneď ukázala ako aktuálna. */
add_action( 'upgrader_process_complete', function () {
	delete_site_transient( 'ilyo_github_release' );
} );

/* Ak by sa priečinok v zipe volal inak, premenovať ho na priečinok nainštalovanej témy. */
add_filter( 'upgrader_source_selection', function ( $source, $remote_source, $upgrader, $hook_extra = array() ) {
	global $wp_filesystem;
	if ( empty( $hook_extra['theme'] ) || get_template() !== $hook_extra['theme'] || ! $wp_filesystem ) {
		return $source;
	}
	$spravny = trailingslashit( $remote_source ) . $hook_extra['theme'] . '/';
	if ( untrailingslashit( $source ) === untrailingslashit( $spravny ) ) {
		return $source;
	}
	if ( $wp_filesystem->move( untrailingslashit( $source ), untrailingslashit( $spravny ), true ) ) {
		return $spravny;
	}
	return $source;
}, 10, 4 );
