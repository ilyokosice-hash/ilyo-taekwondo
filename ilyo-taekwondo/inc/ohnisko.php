<?php
/**
 * Ohnisko výrezu fotky (od 1.35.0).
 *
 * Náhľady v galérii sú orezané (object-fit: cover). Aby bolo vo výreze vidno
 * ľudí, a nie strop či basketbalový kôš:
 *  - náhľady sa berú z neorezanej veľkosti obrázka a orezáva ich až prehliadač,
 *  - predvolený výrez je mierne nad stredom (50 % 40 %), kde na fotkách
 *    z tréningov a súťaží bývajú hlavy,
 *  - pri každej fotke sa dá v Médiách kliknúť na miesto, ktoré má byť vo výreze
 *    vždy vidno (pole „Čo má byť vo výreze“).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

const ILYO_OHNISKO_PREDVOLENE = array( 50, 40 );

/**
 * Ohnisko fotky v percentách.
 *
 * @return int[] [ x, y ]
 */
function ilyo_ohnisko( $id ) {
	$v = $id ? (string) get_post_meta( (int) $id, '_ilyo_ohnisko', true ) : '';
	if ( preg_match( '/^(\d{1,3}) (\d{1,3})$/', $v, $m ) ) {
		return array( min( 100, (int) $m[1] ), min( 100, (int) $m[2] ) );
	}
	return ILYO_OHNISKO_PREDVOLENE;
}

/** Hodnota pre CSS object-position, napr. „50% 40%“. */
function ilyo_ohnisko_css( $id ) {
	$o = ilyo_ohnisko( $id );
	return $o[0] . '% ' . $o[1] . '%';
}

/**
 * Obrázok do orezaného náhľadu: neorezaná veľkosť + ohnisko.
 *
 * @param int    $id    ID obrázka.
 * @param string $sizes Atribút sizes (ako široký je náhľad na stránke).
 * @param array  $attr  Ďalšie atribúty (alt, loading…).
 */
function ilyo_vyrez_img( $id, $sizes, $attr = array() ) {
	$attr['sizes'] = $sizes;
	$attr['style'] = 'object-position:' . ilyo_ohnisko_css( $id );
	return wp_get_attachment_image( $id, 'medium_large', false, $attr );
}

/* ---- Administrácia: pole pri fotke v Médiách ---- */

add_filter( 'attachment_fields_to_edit', function ( $fields, $post ) {
	if ( ! wp_attachment_is_image( $post ) ) { return $fields; }
	$src = wp_get_attachment_image_url( $post->ID, 'medium' );
	if ( ! $src ) { return $fields; }
	$v   = (string) get_post_meta( $post->ID, '_ilyo_ohnisko', true );
	$o   = ilyo_ohnisko( $post->ID );
	$nm  = 'attachments[' . (int) $post->ID . '][ilyo_ohnisko]';
	$html  = '<div class="ilyo-ohn" data-default="' . esc_attr( implode( ' ', ILYO_OHNISKO_PREDVOLENE ) ) . '">';
	$html .= '<span class="ilyo-ohn-im"><img src="' . esc_url( $src ) . '" alt="" draggable="false"><i style="left:' . (int) $o[0] . '%;top:' . (int) $o[1] . '%"></i></span>';
	$html .= '<input type="hidden" name="' . esc_attr( $nm ) . '" value="' . esc_attr( $v ) . '">';
	$html .= '<span class="ilyo-ohn-st">' . ( $v ? 'Nastavené ručne.' : 'Predvolené (mierne nad stredom).' ) . '</span>';
	$html .= ' <button type="button" class="button-link ilyo-ohn-reset"' . ( $v ? '' : ' hidden' ) . '>Vrátiť predvolené</button>';
	$html .= '</div>';
	$fields['ilyo_ohnisko'] = array(
		'label' => 'Čo má byť vo výreze',
		'input' => 'html',
		'html'  => $html,
		'helps' => 'Kliknite na fotke na ľudí, ktorých má byť vidno v náhľadoch galérie. Zmena sa uloží hneď.',
	);
	return $fields;
}, 10, 2 );

add_filter( 'attachment_fields_to_save', function ( $post, $data ) {
	if ( ! isset( $data['ilyo_ohnisko'] ) ) { return $post; }
	$v = trim( (string) $data['ilyo_ohnisko'] );
	if ( preg_match( '/^(\d{1,3}) (\d{1,3})$/', $v, $m ) && (int) $m[1] <= 100 && (int) $m[2] <= 100 ) {
		update_post_meta( (int) $post['ID'], '_ilyo_ohnisko', (int) $m[1] . ' ' . (int) $m[2] );
	} elseif ( '' === $v ) {
		delete_post_meta( (int) $post['ID'], '_ilyo_ohnisko' );
	}
	return $post;
}, 10, 2 );

/** Štýl a skript poľa (Médiá, úpravy príspevkov aj Prispôsobiť). */
function ilyo_ohnisko_admin_assets() {
	?>
	<style>
	.ilyo-ohn-im{position:relative;display:inline-block;max-width:100%;cursor:crosshair;line-height:0;border-radius:4px;overflow:hidden;box-shadow:0 0 0 1px #c3c4c7}
	.ilyo-ohn-im img{display:block;max-width:100%;max-height:260px;height:auto;width:auto;user-select:none}
	.ilyo-ohn-im i{position:absolute;width:22px;height:22px;margin:-11px 0 0 -11px;border-radius:50%;border:3px solid #fff;background:rgba(224,18,27,.85);box-shadow:0 0 0 1px rgba(0,0,0,.45),0 2px 6px rgba(0,0,0,.4);pointer-events:none}
	.ilyo-ohn-st{display:inline-block;margin-top:6px;color:#50575e}
	</style>
	<script>
	(function () {
		function nastav(box, v) {
			var inp = box.querySelector('input'), dot = box.querySelector('i'), st = box.querySelector('.ilyo-ohn-st'), rs = box.querySelector('.ilyo-ohn-reset');
			var p = (v || box.getAttribute('data-default')).split(' ');
			dot.style.left = p[0] + '%'; dot.style.top = p[1] + '%';
			inp.value = v;
			st.textContent = v ? 'Nastavené ručne.' : 'Predvolené (mierne nad stredom).';
			if (rs) { rs.hidden = !v; }
			// Okno Médií ukladá pole pri udalosti „change“ (cez jQuery).
			if (window.jQuery) { window.jQuery(inp).trigger('change'); } else { inp.dispatchEvent(new Event('change', { bubbles: true })); }
		}
		document.addEventListener('click', function (e) {
			var im = e.target.closest && e.target.closest('.ilyo-ohn-im');
			if (im) {
				var r = im.getBoundingClientRect();
				var x = Math.round(Math.min(100, Math.max(0, (e.clientX - r.left) / r.width * 100)));
				var y = Math.round(Math.min(100, Math.max(0, (e.clientY - r.top) / r.height * 100)));
				nastav(im.closest('.ilyo-ohn'), x + ' ' + y);
				return;
			}
			var rs = e.target.closest && e.target.closest('.ilyo-ohn-reset');
			if (rs) { e.preventDefault(); nastav(rs.closest('.ilyo-ohn'), ''); }
		});
	})();
	</script>
	<?php
}
add_action( 'admin_footer', 'ilyo_ohnisko_admin_assets' );
add_action( 'customize_controls_print_footer_scripts', 'ilyo_ohnisko_admin_assets' );
