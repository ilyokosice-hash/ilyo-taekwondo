<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function ilyo_defaults() {
	return array(
		'top_text'      => 'Športový klub polície · *Košice*',
		'brand_small'   => 'Športový klub polície',
		'brand_big'     => 'ŠKP *Košice*',
		'hero_badge_a'  => 'ŠKP',
		'hero_badge'    => 'Taekwondo od roku 1993',
		'hero_t1'       => 'Športový klub polície',
		'hero_t2'       => 'ILYO Taekwondo Košice',
		'hero_text'     => 'Trénujeme deti od 4 rokov, mládež, dospelých aj seniorov a od roku 2018 aj športovcov s hendikepom. Na čele s hlavným trénerom Ing. Pavlom Ižarikom, 7. Dan, nás vedie 9 kvalifikovaných trénerov a 4 asistenti.',
		'hero_img'      => get_template_directory_uri() . '/assets/img/foto/deti-trening.webp',
		'hero_striedat' => 1,
		'hero_chip_t'   => 'Popradská 1, Košice',
		'hero_chip_s'   => 'vlastná telocvičňa s tatami',
		'hero_badge2_t' => '1. tréning',
		'hero_badge2_s' => 'zadarmo',
		'stat1_n' => '~300', 'stat1_t' => 'cvičencov',
		'stat2_n' => '7',    'stat2_t' => 'kategórií',
		'stat3_n' => '10',   'stat3_t' => 'trénerov',
		'stat4_n' => '4',    'stat4_t' => 'asistentov',
		'btn1_t' => 'Prísť na tréning', 'btn1_u' => '#zacat',
		'btn2_t' => 'Rozvrh tréningov', 'btn2_u' => '#treningy',
		'tr_title' => 'Pre koho hľadáte tréning?',
		'tr_text'  => 'Vyberte vek a ozvite sa nám. Cvičenci sú rozdelení podľa veku aj technickej vyspelosti.',
		'tr_addr'  => 'Všetky tréningy: Popradská 1, Košice (oproti čerpacej stanici Orlen)',
		'step_intro' => 'Netreba skúsenosti ani registráciu vopred. Prvý tréning je zadarmo.',
		'step1_t' => 'Ozvite sa',    'step1_p' => 'Zavolajte alebo napíšte trénerovi, poradí vám skupinu a čas.',
		'step2_t' => 'Pripravte sa', 'step2_p' => 'Tepláky, tričko, šľapky do šatne a pitie. Cvičí sa naboso na tatami.',
		'step3_t' => 'Príďte skôr',  'step3_p' => 'Aspoň 10 minút pred tréningom. Ak sa páči, vyplníte krátku prihlášku.',
		'para_kick'  => 'Para taekwondo · od 2018',
		'para_quote' => 'Taekwondo je pre všetkých.',
		'para_src'   => 'Myšlienka Majstra Gerarda del Guacchia, prvého trénera Pavla Ižarika',
		'para_text'  => 'Trénujeme aj športovcov s mentálnym či telesným hendikepom. Po prvom tréningu s nimi bolo jasné, že klub získava výnimočných ľudí.',
		'rozvrh_title' => 'Týždeň 48 · 23. 11. – 29. 11. 2026',
		'rozvrh_note'  => 'Všetky tréningy: Popradská 1, Košice. Rozvrh sa môže počas sviatkov a turnajov meniť.',
		'rozvrh'       => "Po | 13:30-14:20 | Para TKD\nPo | 15:30-16:30 | Kadeti\nPo | 16:35-17:25 | Prípravka 2\nPo | 17:30-18:30 | Juniori/Seniori TKD\nPo | 17:30-18:30 | Jun / Sen – zápas | individuálny tréning\nUt | 16:35-17:25 | Prípravka 1\nUt | 17:30-18:30 | Žiaci\nUt | 18:35-19:35 | Juniori/Seniori TKD\nUt | 18:35-19:35 | Jun / Sen – zápas\nSt | 15:30-16:30 | Kadeti\nSt | 16:35-17:25 | Prípravka 2\nSt | 17:30-18:30 | Juniori/Seniori TKD\nSt | 17:30-18:45 | Jun / Sen – zápas\nSt | 18:45-19:45 | Seniori & Fitness\nŠt | 15:20-16:10 | Para TKD\nŠt | 16:35-17:25 | Prípravka 1\nŠt | 17:30-18:30 | Žiaci\nŠt | 18:35-19:35 | Juniori/Seniori TKD\nŠt | 18:35-19:35 | Jun / Sen – zápas\nPi | 15:30-16:30 | Kadeti\nPi | 16:35-17:35 | Žiaci\nPi | 17:40-19:00 | Jun / Sen – zápas",
		'para_img'   => get_template_directory_uri() . '/assets/img/foto/para.webp',
		'gal_url'    => '',
		'kt_kick'    => 'Telocvičňa',
		'kt_title'   => 'Kde trénujeme',
		'kt_text'    => 'Vlastná telocvičňa s tatami na Popradskej 1 v Košiciach. Pozrite sa, kde budete vy alebo vaše dieťa trénovať.',
		'rec_kick'       => 'Napísali o nás',
		'rec_title'      => 'Čo o nás hovoria rodičia a členovia',
		'rec_hodnotenie' => '',
		'rec_pocet'      => '',
		'rec_url'        => '',
		'faq_kick'   => 'Časté otázky',
		'faq_title'  => 'Na čo sa nás pýtate',
		'faq_text'   => 'Odpovede na otázky, ktoré dostávame najčastejšie. Ak tu nenájdete, čo hľadáte, zavolajte nám alebo sa opýtajte cez formulár.',
		'phone'      => '+421 902 901 640',
		'email'      => 'ilyo.kosice@gmail.com',
		'gym'        => 'Popradská 1, Košice (oproti Orlenu)',
		'coach_name' => 'Ing. Pavel Ižarik',
		'seat'       => 'Stará Spišská cesta 2166/38, 040 01 Košice-Sever',
		'map_q'      => 'Popradská 1, Košice',
		'map_ll'     => '48.7225213,21.2285553',
		'foot_name'  => 'Športový klub polície|*ILYO Taekwondo Košice*',
		'foot_about' => 'Bojové umenie pre deti, mládež a dospelých od roku 1993.',
		'billing'    => "Športový klub polície – ILYO Taekwondo Košice\nIČO 42250765 · DIČ 2023590646\n\nTAEKWONDO CENTRUM, s.r.o.\nIČO 36836052 · IČ DPH SK2022448505",
		'sponsors'   => 'SPP, Mesto Košice, Volkswagen, Košický kraj, MV SR, MCRaS',
		'sponsors_t' => 'Podporovatelia 2025',
		'url_novinky' => '',
		'nove_dni' => '14',
		'url_kalendar' => '',
	) + ilyo_poplatky_defaults() + ilyo_prih_defaults() + ilyo_odber_defaults() + ilyo_otazka_defaults();
}

/** Polia sekcie Kde trénujeme: nadpisy a 6 fotiek s popisom. */
function ilyo_kt_fields() {
	$f = array(
		'kt_kick'  => array( 'Malý nadpis', 'text' ),
		'kt_title' => array( 'Nadpis', 'text' ),
		'kt_text'  => array( 'Text pod nadpisom', 'textarea', 'Sekcia sa na webe ukáže, keď nahráte aspoň jednu fotku. Najlepšie vyzerá 3 alebo 6 fotiek, prvá je najväčšia.' ),
	);
	for ( $i = 1; $i <= 6; $i++ ) {
		$f[ "kt{$i}_img" ] = array( "Fotka {$i}", 'image', 1 === $i ? 'Fotky na šírku, aspoň 1200 px. Napr. celá telocvičňa, tatami, šatne, vybavenie, vchod.' : '' );
		$f[ "kt{$i}_t" ]   = array( "Fotka {$i} – popis", 'text', 1 === $i ? 'Krátky popis, napr. „Tatami 200 m²“. Môže ostať prázdny.' : '' );
	}
	return $f;
}

add_action( 'customize_register', function ( $wp ) {
	$d = ilyo_defaults();
	$wp->add_panel( 'ilyo', array( 'title' => 'ILYO – obsah stránky', 'priority' => 20 ) );

	$sections = array(
		'ilyo_head' => array( 'Horný pás a hlavička', array(
			'brand_small' => array( 'Hlavička – malý text vedľa loga', 'text' ),
			'brand_big'   => array( 'Hlavička – veľký text vedľa loga', 'text' ),
		) ),
		'ilyo_hero' => array( 'Úvod (o klube)', array(
			'hero_badge_a'  => array( 'Štítok – skratka', 'text' ),
			'hero_badge'    => array( 'Štítok – text', 'text' ),
			'hero_t1'       => array( 'Nadpis – biely riadok', 'text' ),
			'hero_t2'       => array( 'Nadpis – červený riadok', 'text' ),
			'hero_text'     => array( 'Krátky text o klube', 'textarea' ),
			'hero_img'      => array( 'Hlavná fotka', 'image', 'Odporúčaná veľkosť aspoň 1400 × 1150 px. Pri striedaní fotiek je vždy prvá.' ),
			'hero_striedat' => array( 'Striedať fotky v úvode', 'checkbox', 'Po hlavnej fotke sa striedajú fotky detí a starších cvičencov, ktoré sú súčasťou témy. Keď políčko vypnete, ostane len hlavná fotka so štítkami nižšie.' ),
			'hero_badge2_t' => array( 'Červená nálepka na fotke – nadpis', 'text' ),
			'hero_badge2_s' => array( 'Červená nálepka na fotke – text', 'text' ),
			'hero_chip_t'   => array( 'Štítok na fotke dole – nadpis', 'text' ),
			'hero_chip_s'   => array( 'Štítok na fotke dole – text', 'text' ),
			'stat1_n' => array( 'Číslo 1', 'text' ), 'stat1_t' => array( 'Popis čísla 1', 'text' ),
			'stat2_n' => array( 'Číslo 2', 'text' ), 'stat2_t' => array( 'Popis čísla 2', 'text' ),
			'stat3_n' => array( 'Číslo 3', 'text' ), 'stat3_t' => array( 'Popis čísla 3', 'text' ),
			'stat4_n' => array( 'Číslo 4 (len stránka O klube)', 'text' ), 'stat4_t' => array( 'Popis čísla 4 (len stránka O klube)', 'text' ),
			'btn1_t' => array( 'Tlačidlo 1 – text', 'text' ), 'btn1_u' => array( 'Tlačidlo 1 – odkaz', 'text' ),
			'btn2_t' => array( 'Tlačidlo 2 – text', 'text' ), 'btn2_u' => array( 'Tlačidlo 2 – odkaz', 'text' ),
		) ),
		'ilyo_links' => array( 'Odkazy „Všetky …“', array(
			'url_novinky'  => array( 'Stránka so všetkými novinkami', 'text', 'Nechajte prázdne – použije sa stránka príspevkov (Nastavenia › Čítanie).' ),
			'nove_dni'     => array( 'Štítok „Nové“ v menu – koľko dní', 'text', 'Koľko dní po zverejnení novinky má byť pri položke Novinky v menu štítok „Nové“ (na mobile aj bodka pri tlačidle menu). Kto si novinku prečíta, tomu zmizne skôr. 0 = vypnuté.' ),
			'url_kalendar' => array( 'Kalendár', 'text', 'Nechajte prázdne – použije sa zoznam všetkých akcií.' ),
		) ),
		'ilyo_tr' => array( 'Tréningy', array(
			'tr_title' => array( 'Nadpis', 'text' ),
			'tr_text'  => array( 'Text pod nadpisom', 'textarea' ),
			'tr_addr'  => array( 'Adresa pod dlaždicami', 'text', 'Samotné skupiny a časy upravíte v menu Tréningové skupiny.' ),
		) ),
		'ilyo_rozvrh' => array( 'Týždenný rozvrh', array(
			'rozvrh_title' => array( 'Podnadpis (napr. týždeň a dátumy)', 'text' ),
			'rozvrh'       => array( 'Tréningy v týždni', 'textarea', 'Jeden tréning na riadok: deň | od-do | skupina | poznámka (nepovinné). Dni: Po, Ut, St, Št, Pi, So, Ne. Príklad: Po | 15:30-16:30 | Kadeti. Farba sa určí podľa názvu skupiny. Mená trénerov sem nepíšte. Skupiny, ktoré majú vyplnené Dni a časy v Tréningových skupinách, sa berú odtiaľ a ich riadky tu sa nepoužijú.' ),
			'rozvrh_note'  => array( 'Poznámka pod rozvrhom', 'text' ),
		) ),
		'ilyo_steps' => array( 'Ako začať', array(
			'step_intro' => array( 'Úvodný text', 'text' ),
			'step1_t' => array( 'Krok 1 – nadpis', 'text' ), 'step1_p' => array( 'Krok 1 – text', 'textarea' ),
			'step2_t' => array( 'Krok 2 – nadpis', 'text' ), 'step2_p' => array( 'Krok 2 – text', 'textarea' ),
			'step3_t' => array( 'Krok 3 – nadpis', 'text' ), 'step3_p' => array( 'Krok 3 – text', 'textarea' ),
		) ),
		'ilyo_kt' => array( 'Kde trénujeme (fotky telocvične)', ilyo_kt_fields() ),
		'ilyo_para' => array( 'Para taekwondo', array(
			'para_kick'  => array( 'Malý nadpis', 'text' ),
			'para_quote' => array( 'Citát', 'text' ),
			'para_src'   => array( 'Autor citátu', 'text' ),
			'para_text'  => array( 'Text', 'textarea' ),
			'para_img'   => array( 'Fotka', 'image' ),
		) ),
		'ilyo_pop' => array( 'Poplatky (cenník)', ilyo_poplatky_fields() ),
		'ilyo_prih' => array( 'Prihláška nových členov', ilyo_prih_fields() ),
		'ilyo_gal' => array( 'Galéria', ilyo_gal_fields() ),
		'ilyo_rec' => array( 'Recenzie', array(
			'rec_kick'       => array( 'Malý nadpis', 'text' ),
			'rec_title'      => array( 'Nadpis', 'text' ),
			'rec_hodnotenie' => array( 'Hodnotenie na Google', 'text', 'Priemer hviezdičiek z Google profilu klubu, napr. 4,9. Nechajte prázdne, ak ho nechcete ukázať.' ),
			'rec_pocet'      => array( 'Počet recenzií na Google', 'text', 'Napr. 27. Číslo aj hodnotenie občas prepíšte podľa Google.' ),
			'rec_url'        => array( 'Odkaz na recenzie na Google', 'text', 'Nechajte prázdne – použije sa profil klubu v Mapách Google. Samotné recenzie upravíte v menu Recenzie v administrácii. Sekcia sa na webe ukáže, keď pridáte aspoň jednu recenziu.' ),
		) ),
		'ilyo_faq' => array( 'Časté otázky', array(
			'faq_kick'  => array( 'Malý nadpis', 'text' ),
			'faq_title' => array( 'Nadpis', 'text' ),
			'faq_text'  => array( 'Text pod nadpisom', 'textarea', 'Samotné otázky a odpovede upravíte v menu Časté otázky v administrácii.' ),
		) ),
		'ilyo_otazka' => array( 'Opýtajte sa (otázka z webu)', ilyo_otazka_fields() ),
		'ilyo_odber'  => array( 'Novinky e-mailom (odber)', ilyo_odber_fields() ),
		'ilyo_contact' => array( 'Kontakt', array(
			'phone'      => array( 'Telefón', 'text' ),
			'email'      => array( 'E-mail', 'text' ),
			'coach_name' => array( 'Meno pri telefóne', 'text' ),
			'gym'        => array( 'Telocvičňa', 'text' ),
			'seat'       => array( 'Sídlo klubu', 'text' ),
			'map_q'      => array( 'Adresa pre mapu', 'text', 'Použije sa pre odkaz Navigovať do Máp Google.' ),
			'map_ll'     => array( 'Poloha na mape (šírka, dĺžka)', 'text', 'Napr. 48.7225213,21.2285553. Mapa OpenStreetMap sa podľa nej zobrazí hneď. Keď pole vymažete, ukáže sa namiesto nej Google Mapa až po kliknutí.' ),
		) ),
		'ilyo_foot' => array( 'Päta', array(
			'foot_name'  => array( 'Názov klubu v päte', 'text', 'Zvislá čiara | zalomí riadok.' ),
			'foot_about' => array( 'Krátky text pod logom', 'text' ),
			'billing'    => array( 'Fakturačné údaje', 'textarea' ),
			'sponsors_t' => array( 'Nadpis podporovateľov', 'text', 'Nadpis aj zoznam nižšie platia, len kým v administrácii v časti Podporovatelia nie je nikto zadaný. Potom sa v päte zobrazia mená odtiaľ.' ),
			'sponsors'   => array( 'Podporovatelia (oddelení čiarkou)', 'textarea' ),
		) ),
	);
	$prio = 1;
	foreach ( $sections as $sid => $sec ) {
		$wp->add_section( $sid, array( 'title' => $sec[0], 'panel' => 'ilyo', 'priority' => $prio++ ) );
		foreach ( $sec[1] as $key => $c ) {
			$type = $c[1];
			$wp->add_setting( $key, array(
				'default'           => isset( $d[ $key ] ) ? $d[ $key ] : '',
				'sanitize_callback' => 'checkbox' === $type ? 'absint' : ( 'textarea' === $type ? 'sanitize_textarea_field' : ( 'image' === $type ? 'esc_url_raw' : 'sanitize_text_field' ) ),
				'transport'         => 'refresh',
			) );
			$args = array( 'label' => $c[0], 'section' => $sid, 'description' => isset( $c[2] ) ? $c[2] : '' );
			if ( 'image' === $type ) {
				$wp->add_control( new WP_Customize_Image_Control( $wp, $key, $args ) );
			} else {
				$wp->add_control( $key, $args + array( 'type' => $type ) );
			}
		}
	}
} );
