<?php
/**
 * Povinné zverejňovanie: dokumenty klubu (stanovy, výročné správy, zápisnice, zmluvy, dotácie…).
 * Pridávajú sa v administrácii › Povinné zverejňovanie › Pridať dokument.
 * Zobrazujú sa na stránke /povinne-zverejnovanie/ (vytvorí sa sama) a odkaz je v päte webu.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Predvolené kategórie (názov => [poradie, bez nadpisu]). Dajú sa premenovať, zmazať aj pridať nové. */
function ilyo_dok_default_kat() {
	return array(
		'Dokumenty klubu'                 => array( 10, 1 ),
		'MCRaŠ'                           => array( 20, 0 ),
		'Zverejnenie faktúr a objednávok' => array( 30, 0 ),
	);
}

/** Vytvorí kategóriu, ak chýba, a nastaví jej poradie a nadpis. */
function ilyo_dok_ensure_kat( $name, $ord, $bez ) {
	$t = term_exists( $name, 'dokument_kat' );
	if ( ! $t ) { $t = wp_insert_term( $name, 'dokument_kat' ); }
	if ( is_wp_error( $t ) || ! $t ) { return; }
	$id = (int) ( is_array( $t ) ? $t['term_id'] : $t );
	update_term_meta( $id, 'ilyo_poradie', $ord );
	update_term_meta( $id, 'ilyo_bez_nadpisu', $bez ? 1 : 0 );
}

add_action( 'init', function () {
	register_post_type( 'dokument', array(
		'labels'              => array_merge( ilyo_labels( 'Povinné zverejňovanie', 'Dokument', 'dokument' ), array( 'all_items' => 'Všetky dokumenty' ) ),
		'public'              => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_nav_menus'   => false,
		'show_in_rest'        => false,
		'menu_position'       => 6,
		'menu_icon'           => 'dashicons-media-document',
		'supports'            => array( 'title', 'page-attributes' ),
		'description'         => 'Dokumenty, ktoré klub zverejňuje (stanovy, výročné správy, zápisnice, zmluvy, dotácie).',
	) );
	register_taxonomy( 'dokument_kat', 'dokument', array(
		'labels'            => array(
			'name'          => 'Kategórie dokumentov',
			'singular_name' => 'Kategória',
			'menu_name'     => 'Kategórie',
			'add_new_item'  => 'Pridať kategóriu',
			'edit_item'     => 'Upraviť kategóriu',
			'search_items'  => 'Hľadať kategórie',
			'all_items'     => 'Všetky kategórie',
			'not_found'     => 'Žiadne kategórie',
		),
		'public'            => false,
		'show_ui'           => true,
		'show_admin_column' => true,
		'hierarchical'      => true,
		'rewrite'           => false,
	) );

	// Kategórie podľa pôvodného webu (od 1.20.2): Dokumenty klubu (bez nadpisu), MCRaŠ, Zverejnenie faktúr a objednávok.
	// Staré predvolené kategórie sa zmažú, iba ak v nich nie je žiadny dokument.
	if ( ! get_option( 'ilyo_dok_kat_v3' ) ) {
		foreach ( ilyo_dok_default_kat() as $name => $k ) { ilyo_dok_ensure_kat( $name, $k[0], $k[1] ); }
		foreach ( array( 'Stanovy a základné dokumenty', 'Výročné správy a účtovné závierky', 'Zápisnice z valného zhromaždenia', 'Verejné prostriedky – dotácie a granty', 'Zmluvy, objednávky a faktúry', 'Ostatné dokumenty' ) as $old ) {
			$t = get_term_by( 'name', $old, 'dokument_kat' );
			if ( $t && 0 === (int) $t->count ) { wp_delete_term( $t->term_id, 'dokument_kat' ); }
		}
		update_option( 'ilyo_dok_kat_done', 1 );
		update_option( 'ilyo_dok_kat_v3', 1 );
	}

	// Stránka Povinné zverejňovanie.
	if ( ! get_option( 'ilyo_dok_page_done' ) ) {
		$p  = get_page_by_path( 'povinne-zverejnovanie' );
		$id = $p ? $p->ID : wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => 'Povinné zverejňovanie',
			'post_name'    => 'povinne-zverejnovanie',
			'post_content' => '',
		) );
		if ( $id && ! is_wp_error( $id ) ) { update_option( 'ilyo_dok_page', (int) $id ); update_option( 'ilyo_dok_page_done', 1 ); }
	}
} );

function ilyo_dok_page_id() {
	$id = (int) get_option( 'ilyo_dok_page' );
	if ( $id && 'page' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) { return $id; }
	return 0;
}

function ilyo_dok_url() {
	$id = ilyo_dok_page_id();
	return $id ? get_permalink( $id ) : '';
}

add_filter( 'template_include', function ( $tpl ) {
	$id = ilyo_dok_page_id();
	if ( $id && is_page( $id ) ) {
		$t = get_template_directory() . '/page-povinne-zverejnovanie.php';
		if ( file_exists( $t ) ) { return $t; }
	}
	return $tpl;
} );

/* ---------- Poradie kategórií ---------- */

add_action( 'dokument_kat_add_form_fields', function () {
	echo '<div class="form-field"><label for="ilyo_poradie">Poradie na stránke</label><input type="number" name="ilyo_poradie" id="ilyo_poradie" value="60" style="width:90px"><p>Menšie číslo = vyššie na stránke.</p></div>';
	echo '<div class="form-field"><label><input type="checkbox" name="ilyo_bez_nadpisu" value="1"> Nezobrazovať nadpis kategórie</label><p>Dokumenty sa ukážu ako zoznam bez nadpisu (napr. hlavné dokumenty hore na stránke).</p></div>';
} );
add_action( 'dokument_kat_edit_form_fields', function ( $term ) {
	$v = get_term_meta( $term->term_id, 'ilyo_poradie', true );
	echo '<tr class="form-field"><th scope="row"><label for="ilyo_poradie">Poradie na stránke</label></th><td><input type="number" name="ilyo_poradie" id="ilyo_poradie" value="' . esc_attr( $v ) . '" style="width:90px"><p class="description">Menšie číslo = vyššie na stránke.</p></td></tr>';
	echo '<tr class="form-field"><th scope="row">Nadpis</th><td><label><input type="checkbox" name="ilyo_bez_nadpisu" value="1" ' . checked( (int) get_term_meta( $term->term_id, 'ilyo_bez_nadpisu', true ), 1, false ) . '> Nezobrazovať nadpis kategórie</label></td></tr>';
} );
$ilyo_dok_save_term = function ( $term_id ) {
	if ( isset( $_POST['ilyo_poradie'] ) && current_user_can( 'manage_categories' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		update_term_meta( $term_id, 'ilyo_poradie', (int) $_POST['ilyo_poradie'] ); // phpcs:ignore
		update_term_meta( $term_id, 'ilyo_bez_nadpisu', empty( $_POST['ilyo_bez_nadpisu'] ) ? 0 : 1 ); // phpcs:ignore
	}
};
add_action( 'created_dokument_kat', $ilyo_dok_save_term );
add_action( 'edited_dokument_kat', $ilyo_dok_save_term );

/** Kategórie zoradené podľa poradia, potom podľa názvu. */
function ilyo_dok_kategorie( $hide_empty = true ) {
	$terms = get_terms( array( 'taxonomy' => 'dokument_kat', 'hide_empty' => $hide_empty ) );
	if ( is_wp_error( $terms ) ) { return array(); }
	usort( $terms, function ( $a, $b ) {
		$oa = get_term_meta( $a->term_id, 'ilyo_poradie', true );
		$ob = get_term_meta( $b->term_id, 'ilyo_poradie', true );
		$oa = '' === $oa ? 60 : (int) $oa;
		$ob = '' === $ob ? 60 : (int) $ob;
		return $oa === $ob ? strcoll( $a->name, $b->name ) : $oa - $ob;
	} );
	return $terms;
}

/* ---------- Pole so súborom v editore dokumentu ---------- */

add_action( 'add_meta_boxes_dokument', function () {
	add_meta_box( 'ilyo_dokument', 'Súbor a dátum', 'ilyo_dok_box', 'dokument', 'normal', 'high' );
} );

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	$s = get_current_screen();
	if ( $s && 'dokument' === $s->post_type && in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) { wp_enqueue_media(); }
} );

function ilyo_dok_box( $post ) {
	wp_nonce_field( 'ilyo_dok_save', 'ilyo_dok_nonce' );
	$fid   = (int) get_post_meta( $post->ID, 'ilyo_subor', true );
	$url   = get_post_meta( $post->ID, 'ilyo_odkaz', true );
	$datum = get_post_meta( $post->ID, 'ilyo_datum', true );
	if ( ! $datum ) { $datum = 'auto-draft' === $post->post_status ? current_time( 'Y-m-d' ) : get_the_date( 'Y-m-d', $post ); }
	$fname = $fid ? basename( (string) get_attached_file( $fid ) ) : '';
	?>
	<style>.ilyo-f{display:grid;grid-template-columns:220px 1fr;gap:8px 16px;align-items:center;margin:12px 0}.ilyo-f small{grid-column:2;color:#666}.ilyo-f input[type=url],.ilyo-f input[type=text]{width:100%}#ilyo-subor-meno{font-weight:600;margin-left:8px}@media(max-width:700px){.ilyo-f{grid-template-columns:1fr}.ilyo-f small{grid-column:1}}</style>
	<p style="background:#f0f6fc;padding:8px 12px;border-left:4px solid #2271b1">Do poľa <b>Názov</b> hore napíšte, čo dokument je (napr. „Výročná správa 2025“). Vpravo zaškrtnite <b>kategóriu</b>. Potom nahrajte súbor (PDF, Word, Excel…) a kliknite na <b>Publikovať</b>.</p>
	<div class="ilyo-f"><label><strong>Súbor</strong></label><div>
		<input type="hidden" name="ilyo_subor" id="ilyo-subor" value="<?php echo esc_attr( $fid ?: '' ); ?>">
		<button type="button" class="button button-primary" id="ilyo-subor-btn"><?php echo $fid ? 'Zmeniť súbor' : 'Nahrať / vybrať súbor'; ?></button>
		<span id="ilyo-subor-meno"><?php echo esc_html( $fname ); ?></span>
		<a href="#" id="ilyo-subor-zrus" style="margin-left:10px;color:#b32d2e;<?php echo $fid ? '' : 'display:none'; ?>">odstrániť</a>
	</div></div>
	<div class="ilyo-f"><label for="ilyo_odkaz"><strong>Alebo odkaz na dokument</strong></label><div><input type="url" name="ilyo_odkaz" id="ilyo_odkaz" value="<?php echo esc_attr( $url ); ?>" placeholder="https://…"></div><small>Iba ak je dokument zverejnený inde (napr. v registri). Ak nahráte súbor, použije sa súbor.</small></div>
	<div class="ilyo-f"><label for="ilyo_datum"><strong>Dátum zverejnenia</strong></label><div><input type="date" name="ilyo_datum" id="ilyo_datum" value="<?php echo esc_attr( $datum ); ?>"></div><small>V rámci kategórie sa dokumenty radia podľa poľa <b>Poradie</b> vpravo (menšie číslo = vyššie), pri rovnakom poradí najnovšie hore.</small></div>
	<div class="ilyo-f"><label for="ilyo_popis"><strong>Krátka poznámka (nepovinné)</strong></label><div><input type="text" name="ilyo_popis" id="ilyo_popis" value="<?php echo esc_attr( get_post_meta( $post->ID, 'ilyo_popis', true ) ); ?>" placeholder="napr. schválená valným zhromaždením 12. 3. 2026"></div></div>
	<script>
	jQuery(function($){
		var frame;
		$('#ilyo-subor-btn').on('click',function(e){
			e.preventDefault();
			if(frame){frame.open();return;}
			frame=wp.media({title:'Vyberte dokument',button:{text:'Použiť tento súbor'},multiple:false});
			frame.on('select',function(){
				var a=frame.state().get('selection').first().toJSON();
				$('#ilyo-subor').val(a.id);$('#ilyo-subor-meno').text(a.filename);
				$('#ilyo-subor-btn').text('Zmeniť súbor');$('#ilyo-subor-zrus').show();
				var t=$('#title');if(!t.val()){t.val(a.title);$('#title-prompt-text').addClass('screen-reader-text');}
			});
			frame.open();
		});
		$('#ilyo-subor-zrus').on('click',function(e){e.preventDefault();$('#ilyo-subor').val('');$('#ilyo-subor-meno').text('');$(this).hide();$('#ilyo-subor-btn').text('Nahrať / vybrať súbor');});
	});
	</script>
	<?php
}

add_action( 'save_post_dokument', function ( $post_id ) {
	if ( ! isset( $_POST['ilyo_dok_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ilyo_dok_nonce'] ) ), 'ilyo_dok_save' ) ) { return; }
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
	$fid   = isset( $_POST['ilyo_subor'] ) ? absint( $_POST['ilyo_subor'] ) : 0;
	$url   = isset( $_POST['ilyo_odkaz'] ) ? esc_url_raw( wp_unslash( $_POST['ilyo_odkaz'] ) ) : '';
	$datum = isset( $_POST['ilyo_datum'] ) ? sanitize_text_field( wp_unslash( $_POST['ilyo_datum'] ) ) : '';
	$popis = isset( $_POST['ilyo_popis'] ) ? sanitize_text_field( wp_unslash( $_POST['ilyo_popis'] ) ) : '';
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $datum ) ) { $datum = current_time( 'Y-m-d' ); }
	foreach ( array( 'ilyo_subor' => $fid ?: '', 'ilyo_odkaz' => $url, 'ilyo_datum' => $datum, 'ilyo_popis' => $popis ) as $k => $v ) {
		if ( '' === $v ) { delete_post_meta( $post_id, $k ); } else { update_post_meta( $post_id, $k, $v ); }
	}
} );

add_filter( 'enter_title_here', function ( $t, $post ) {
	return 'dokument' === $post->post_type ? 'Názov dokumentu, napr. Výročná správa 2025' : $t;
}, 10, 2 );

/* Stĺpce v zozname dokumentov */
add_filter( 'manage_dokument_posts_columns', function ( $c ) {
	return array_slice( $c, 0, 2 ) + array( 'ilyo_subor' => 'Súbor', 'ilyo_datum' => 'Zverejnené' ) + array_diff_key( $c, array( 'date' => 1 ) );
} );
add_action( 'manage_dokument_posts_custom_column', function ( $col, $id ) {
	if ( 'ilyo_datum' === $col ) { echo esc_html( ilyo_date( get_post_meta( $id, 'ilyo_datum', true ) ) ); }
	if ( 'ilyo_subor' === $col ) {
		$d = ilyo_dok_info( $id );
		echo $d['url'] ? '<a href="' . esc_url( $d['url'] ) . '" target="_blank" rel="noopener">' . esc_html( $d['typ'] ? $d['typ'] : 'odkaz' ) . '</a>' : '<span style="color:#b32d2e">chýba súbor</span>';
	}
}, 10, 2 );

/* V administrácii aj na webe radiť podľa dátumu zverejnenia */
add_action( 'pre_get_posts', function ( $q ) {
	if ( is_admin() && $q->is_main_query() && 'dokument' === $q->get( 'post_type' ) && ! $q->get( 'orderby' ) ) {
		$q->set( 'meta_key', 'ilyo_datum' );
		$q->set( 'orderby', array( 'menu_order' => 'ASC', 'meta_value' => 'DESC', 'date' => 'DESC' ) );
	}
} );

/* ---------- Výpis na webe ---------- */

/** URL, typ a veľkosť súboru dokumentu. */
function ilyo_dok_info( $id ) {
	$fid = (int) get_post_meta( $id, 'ilyo_subor', true );
	$out = array( 'url' => '', 'typ' => '', 'size' => '' );
	if ( $fid && wp_get_attachment_url( $fid ) ) {
		$out['url'] = wp_get_attachment_url( $fid );
		$path       = get_attached_file( $fid );
		$out['typ'] = strtoupper( pathinfo( (string) $path, PATHINFO_EXTENSION ) );
		if ( $path && file_exists( $path ) ) { $out['size'] = size_format( filesize( $path ), 1 ); }
	} else {
		$out['url'] = (string) get_post_meta( $id, 'ilyo_odkaz', true );
		$ext        = strtoupper( pathinfo( (string) wp_parse_url( $out['url'], PHP_URL_PATH ), PATHINFO_EXTENSION ) );
		$out['typ'] = in_array( $ext, array( 'PDF', 'DOC', 'DOCX', 'XLS', 'XLSX', 'ODT', 'ODS', 'JPG', 'PNG', 'ZIP' ), true ) ? $ext : '';
	}
	return $out;
}

/** Dokumenty rozdelené podľa kategórií: [ [term, [posty]], … ]. */
function ilyo_dok_skupiny() {
	$docs = get_posts( array(
		'post_type'      => 'dokument',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'meta_key'       => 'ilyo_datum', // phpcs:ignore
		'orderby'        => array( 'menu_order' => 'ASC', 'meta_value' => 'DESC', 'date' => 'DESC' ),
	) );
	$out  = array();
	$used = array();
	foreach ( ilyo_dok_kategorie( false ) as $t ) {
		$in = array_values( array_filter( $docs, function ( $d ) use ( $t ) { return has_term( $t->term_id, 'dokument_kat', $d ); } ) );
		// Sekcia s nadpisom sa ukáže aj prázdna, sekcia bez nadpisu len s dokumentmi.
		if ( $in || ! (int) get_term_meta( $t->term_id, 'ilyo_bez_nadpisu', true ) ) {
			$out[] = array( $t, $in );
			foreach ( $in as $d ) { $used[ $d->ID ] = 1; }
		}
	}
	$rest = array_values( array_filter( $docs, function ( $d ) use ( $used ) { return empty( $used[ $d->ID ] ); } ) );
	if ( $rest ) { array_unshift( $out, array( (object) array( 'name' => '', 'slug' => 'dokumenty', 'term_id' => 0 ), $rest ) ); }
	return $out;
}

function ilyo_dok_render() {
	$sk = ilyo_dok_skupiny();
	if ( ! $sk ) {
		$h = '<div class="dok-empty tile"><p>Dokumenty pripravujeme.</p>';
		if ( current_user_can( 'edit_posts' ) ) { $h .= '<p><a class="btn" href="' . esc_url( admin_url( 'post-new.php?post_type=dokument' ) ) . '">Pridať prvý dokument</a></p>'; }
		return $h . '</div>';
	}
	$ico  = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M6 2h8l6 6v12a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2Zm7 1.5V9h5.5L13 3.5Z"/></svg>';
	$link = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" d="M10 14a4.5 4.5 0 0 0 6.4 0l3.2-3.2a4.5 4.5 0 0 0-6.4-6.4L12 5.6M14 10a4.5 4.5 0 0 0-6.4 0l-3.2 3.2a4.5 4.5 0 0 0 6.4 6.4l1.2-1.2"/></svg>';
	ob_start();
	foreach ( $sk as $g ) {
		$t   = $g[0];
		$bez = '' === $t->name || ( $t->term_id && (int) get_term_meta( $t->term_id, 'ilyo_bez_nadpisu', true ) );
		echo '<div class="dok-sec" id="' . esc_attr( 'k-' . $t->slug ) . '">';
		if ( ! $bez ) { echo '<h2>' . esc_html( $t->name ) . '</h2>'; }
		if ( ! $g[1] ) { echo '<p class="dok-none">Dokumenty doplníme.</p></div>'; continue; }
		echo '<ul class="dok-list">';
		foreach ( $g[1] as $d ) {
			$i     = ilyo_dok_info( $d->ID );
			$datum = get_post_meta( $d->ID, 'ilyo_datum', true );
			$popis = get_post_meta( $d->ID, 'ilyo_popis', true );
			$meta  = array_filter( array( $datum ? 'Zverejnené ' . ilyo_date( $datum ) : '', $popis ) );
			echo '<li class="tile">';
			echo '<span class="dok-ico">' . ( $i['typ'] ? $ico . '<b>' . esc_html( $i['typ'] ) . '</b>' : $link ) . '</span>'; // phpcs:ignore
			echo '<span class="dok-tx"><strong>' . esc_html( get_the_title( $d ) ) . '</strong>' . ( $meta ? '<small>' . esc_html( implode( ' · ', $meta ) ) . '</small>' : '' ) . '</span>';
			if ( $i['url'] ) {
				echo '<a class="dok-dl" href="' . esc_url( $i['url'] ) . '" target="_blank" rel="noopener">' . ( $i['typ'] ? 'Stiahnuť' : 'Otvoriť' ) . ( $i['size'] ? ' <span>' . esc_html( $i['size'] ) . '</span>' : '' ) . '</a>';
			}
			echo '</li>';
		}
		echo '</ul></div>';
	}
	return ob_get_clean();
}
