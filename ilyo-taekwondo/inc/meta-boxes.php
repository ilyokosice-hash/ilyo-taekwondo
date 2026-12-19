<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** Definície polí pre jednotlivé typy obsahu. */
function ilyo_fields() {
	return array(
		'oznam' => array(
			'title'  => 'Nastavenie oznamu',
			'fields' => array(
				'platnost' => array( 'label' => 'Zobrazovať do (vrátane)', 'type' => 'date', 'help' => 'Po tomto dátume oznam z úvodnej stránky sám zmizne. Nechajte prázdne, ak sa má zobrazovať stále.' ),
				'odkaz'    => array( 'label' => 'Odkaz (nepovinné)', 'type' => 'url', 'help' => 'Napr. na novinku alebo dokument s podrobnosťami.' ),
			),
		),
		'turnaj' => array(
			'title'  => 'Údaje o akcii',
			'fields' => array(
				'datum'     => array( 'label' => 'Dátum akcie', 'type' => 'date' ),
				'datum_do'  => array( 'label' => 'Posledný deň (ak trvá viac dní)', 'type' => 'date' ),
				'cas'       => array( 'label' => 'Čas', 'type' => 'text', 'placeholder' => 'napr. 9:30 – 19:00' ),
				'miesto'    => array( 'label' => 'Miesto', 'type' => 'text', 'placeholder' => 'napr. Zabok, Chorvátsko' ),
				'uzavierka' => array( 'label' => 'Uzávierka prihlášok', 'type' => 'date' ),
				'odkaz'     => array( 'label' => 'Odkaz na propozície / viac informácií', 'type' => 'url' ),
				'zlato'     => array( 'label' => 'Výsledky – zlaté medaily', 'type' => 'number', 'help' => 'Iba pri turnaji, vyplňte po ňom. Pri iných akciách nechajte prázdne.' ),
				'striebro'  => array( 'label' => 'Výsledky – strieborné medaily', 'type' => 'number' ),
				'bronz'     => array( 'label' => 'Výsledky – bronzové medaily', 'type' => 'number' ),
			),
		),
		'trener' => array(
			'title'  => 'Údaje o trénerovi',
			'fields' => array(
				'dan'          => array( 'label' => 'Technický stupeň', 'type' => 'text', 'placeholder' => 'napr. 7. dan WT' ),
				'kvalifikacia' => array( 'label' => 'Trénerská kvalifikácia', 'type' => 'text', 'placeholder' => 'napr. 3. kv. stupeň Taekwondo WT' ),
				'hlavny'       => array( 'label' => 'Hlavný tréner (zobrazí sa zvýraznene ako prvý)', 'type' => 'checkbox' ),
			),
			'note'   => 'Fotku pridajte cez „Obrázok príspevku“ vpravo. Bez fotky sa zobrazia iniciály. Poradie nastavíte v poli „Poradie“ (menšie číslo = skôr).',
		),
		'podporovatel' => array(
			'title'  => 'Údaje o podporovateľovi',
			'fields' => array(
				'rok'    => array( 'label' => 'Rok podpory', 'type' => 'number', 'help' => 'Na webe sa zobrazia podporovatelia z najnovšieho roka. Keď pridáte podporovateľov za nový rok, starší sa sami skryjú (ostanú tu v zozname).' ),
				'suma'   => array( 'label' => 'Suma', 'type' => 'text', 'placeholder' => 'napr. 42 948 €', 'help' => 'Nechajte prázdne, ak sumu nechcete zverejniť.' ),
				'rozpis' => array( 'label' => 'Rozpis (nepovinné)', 'type' => 'textarea', 'placeholder' => "5 962 € – Fond mládeže\n2 000 € – Fond aktivít", 'help' => 'Ak podpora prišla z viacerých fondov, každý na nový riadok: suma – názov. Suma vyššie sa potom zobrazí ako „Spolu“.' ),
				'odkaz'  => array( 'label' => 'Web podporovateľa (nepovinné)', 'type' => 'url', 'placeholder' => 'https://' ),
			),
			'note'   => 'Logo nahrajte cez „Obrázok príspevku“ vpravo (najlepšie PNG na bielom alebo priehľadnom pozadí). Bez loga sa zobrazí názov. Poradie nastavíte v poli „Poradie“ vpravo (menšie číslo = skôr).',
		),
		'recenzia' => array(
			'title'  => 'Údaje o recenzii',
			'fields' => array(
				'hviezdy' => array( 'label' => 'Hviezdičky', 'type' => 'select', 'options' => array( '5' => '★★★★★ (5)', '4' => '★★★★ (4)', '3' => '★★★ (3)', '2' => '★★ (2)', '1' => '★ (1)' ) ),
				'kto'     => array( 'label' => 'Kto to je (nepovinné)', 'type' => 'text', 'placeholder' => 'napr. mama Šimona, člen klubu', 'help' => 'Zobrazí sa pod menom. Na Google to nie je, preto to vyplňte len ak to viete.' ),
				'kedy'    => array( 'label' => 'Kedy (nepovinné)', 'type' => 'text', 'placeholder' => 'napr. november 2026' ),
			),
			'note'   => 'Meno autora napíšte do nadpisu, text recenzie do poľa vyššie. Recenzie preberajte len skutočné, z Google profilu klubu. Hodnotenie a počet recenzií nastavíte vo Vzhľad › Prispôsobiť › ILYO – obsah stránky › Recenzie.',
		),
		'skupina' => array(
			'title'  => 'Údaje o skupine',
			'fields' => array(
				'vek'    => array( 'label' => 'Vek (veľké číslo na dlaždici)', 'type' => 'text', 'placeholder' => 'napr. 4–6, 18+, Para' ),
				'casy'   => array( 'label' => 'Dni a časy', 'type' => 'textarea', 'placeholder' => "Utorok 16:35 – 17:25\nŠtvrtok 16:35 – 17:25", 'help' => 'Tieto časy sa ukážu na karte skupiny aj v týždennom rozvrhu. Každý deň na nový riadok: najprv deň, potom čas. Napr. „Utorok 16:35 – 17:25“ alebo „Piatok 17:40 – 19:00“.' ),
				'popis'  => array( 'label' => 'Krátky popis', 'type' => 'text', 'placeholder' => 'napr. Hravý rozvoj pohybu a koordinácie.' ),
				'opasok' => array( 'label' => 'Farebný prúžok (farba opasku)', 'type' => 'select', 'options' => ilyo_belt_colors() ),
				'styl'   => array( 'label' => 'Zvýraznenie dlaždice', 'type' => 'select', 'options' => array( '' => 'Biela (bežná)', 'r' => 'Červená', 'b' => 'Modrá' ) ),
			),
			'note'   => 'Každá skupina má vlastnú stránku, ktorá sa otvorí kliknutím na jej kartu v Tréningoch. Dlhší text, fotky či videá pre túto stránku napíšte do editora vyššie, hlavnú fotku nastavte cez „Obrázok príspevku“ vpravo (bez nej sa použije klubová fotka). Poradie dlaždíc nastavíte v poli „Poradie“ vpravo (menšie číslo = skôr).',
		),
	);
}

add_action( 'add_meta_boxes', function () {
	foreach ( ilyo_fields() as $type => $box ) {
		add_meta_box( 'ilyo_' . $type, $box['title'], 'ilyo_render_box', $type, 'normal', 'high', array( 'type' => $type ) );
	}
} );

function ilyo_render_box( $post, $args ) {
	$box = ilyo_fields()[ $args['args']['type'] ];
	wp_nonce_field( 'ilyo_save', 'ilyo_nonce' );
	echo '<style>.ilyo-f{display:grid;grid-template-columns:260px 1fr;gap:8px 16px;align-items:center;margin:10px 0}.ilyo-f input[type=text],.ilyo-f input[type=url]{width:100%}.ilyo-f small{grid-column:2;color:#666}@media(max-width:700px){.ilyo-f{grid-template-columns:1fr}.ilyo-f small{grid-column:1}}</style>';
	if ( ! empty( $box['note'] ) ) { echo '<p style="background:#f0f6fc;padding:8px 12px;border-left:4px solid #2271b1">' . esc_html( $box['note'] ) . '</p>'; }
	foreach ( $box['fields'] as $key => $f ) {
		$id  = 'ilyo_' . $key;
		$val = get_post_meta( $post->ID, $id, true );
		echo '<div class="ilyo-f"><label for="' . esc_attr( $id ) . '"><strong>' . esc_html( $f['label'] ) . '</strong></label><div>';
		switch ( $f['type'] ) {
			case 'checkbox':
				echo '<input type="checkbox" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="1" ' . checked( $val, '1', false ) . '>';
				break;
			case 'select':
				echo '<select id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '">';
				foreach ( $f['options'] as $ov => $ol ) { echo '<option value="' . esc_attr( $ov ) . '" ' . selected( $val, $ov, false ) . '>' . esc_html( $ol ) . '</option>'; }
				echo '</select>';
				break;
			case 'number':
				echo '<input type="number" min="0" step="1" style="width:90px" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="' . esc_attr( $val ) . '">';
				break;
			case 'textarea':
				echo '<textarea rows="5" style="width:100%" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" placeholder="' . esc_attr( isset( $f['placeholder'] ) ? $f['placeholder'] : '' ) . '">' . esc_textarea( $val ) . '</textarea>';
				break;
			default:
				$ph = isset( $f['placeholder'] ) ? $f['placeholder'] : '';
				echo '<input type="' . esc_attr( $f['type'] ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $id ) . '" value="' . esc_attr( $val ) . '" placeholder="' . esc_attr( $ph ) . '">';
		}
		echo '</div>';
		if ( ! empty( $f['help'] ) ) { echo '<small>' . esc_html( $f['help'] ) . '</small>'; }
		echo '</div>';
	}
}

add_action( 'save_post', function ( $post_id, $post ) {
	if ( ! isset( $_POST['ilyo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ilyo_nonce'] ) ), 'ilyo_save' ) ) { return; }
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
	if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }
	$all = ilyo_fields();
	if ( empty( $all[ $post->post_type ] ) ) { return; }
	foreach ( $all[ $post->post_type ]['fields'] as $key => $f ) {
		$id  = 'ilyo_' . $key;
		$raw = isset( $_POST[ $id ] ) ? wp_unslash( $_POST[ $id ] ) : '';
		switch ( $f['type'] ) {
			case 'checkbox': $v = $raw ? '1' : ''; break;
			case 'url':      $v = esc_url_raw( $raw ); break;
			case 'number':   $v = '' === $raw ? '' : (string) absint( $raw ); break;
			case 'date':     $v = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $raw ) ? $raw : ''; break;
			case 'select':   $v = array_key_exists( $raw, $f['options'] ) ? $raw : ''; break;
			case 'textarea': $v = sanitize_textarea_field( $raw ); break;
			default:         $v = sanitize_text_field( $raw );
		}
		if ( '' === $v ) { delete_post_meta( $post_id, $id ); } else { update_post_meta( $post_id, $id, $v ); }
	}
}, 10, 2 );
