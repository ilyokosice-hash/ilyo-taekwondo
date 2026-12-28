# Návod: web ŠKP ILYO Taekwondo Košice vo WordPresse

Téma **ilyo-taekwondo.zip** obsahuje celý dizajn webu. Všetok obsah (novinky, oznamy, turnaje, tréneri, tréningové skupiny, texty na úvode, kontakty) sa upravuje cez administráciu WordPressu, bez zásahu do kódu.

## 1. Hosting a inštalácia

1. Objednajte si webhosting s WordPressom (napr. Websupport, WebHouse, Active24 a pod.). Stačí najlacnejší balík s PHP 8 a MySQL. Väčšina hostingov ponúka inštaláciu WordPressu jedným klikom.
2. Prihláste sa do administrácie: `vasa-domena.sk/wp-admin`.
3. **Vzhľad → Témy → Pridať novú → Nahrať tému**, vyberte `ilyo-taekwondo.zip` a kliknite na **Inštalovať**, potom **Aktivovať**.
4. **Nastavenia → Trvalé odkazy** → zvoľte **Názov príspevku** → **Uložiť**. (Kvôli pekným adresám ako `/turnaje/`.)

Pri prvej aktivácii téma sama vytvorí 7 tréningových skupín, 8 trénerov a turnaj Jastreb OPEN 2026, aby web nebol prázdny. Všetko sa dá upraviť alebo zmazať.

## 2. Čo kde nájdete v administrácii

| Položka v menu vľavo | Čo tam je | Kde sa zobrazí |
|---|---|---|
| **Príspevky** | Novinky (články, správy z turnajov) | Úvod: sekcia Novinky (3 najnovšie) |
| **Oznamy** | Krátke oznamy (zmena tréningu, prázdniny…) | Úvod: sekcia Oznamy, stránka `/oznamy/` |
| **Turnaje** | Termíny turnajov a výsledky s medailami | Úvod: sekcia Turnaje, stránka `/turnaje/` |
| **Tréneri** | Trénerský tím | Úvod: sekcia Tréneri |
| **Tréningové skupiny** | Rozvrh tréningov | Úvod: sekcia Tréningy |
| **Podporovatelia** | Kto klub podporil, logo a suma | Päta: Podporovatelia klubu (rozbalia sa po kliknutí) |
| **Recenzie** | Recenzie rodičov a členov z Google | Úvod: sekcia Čo o nás hovoria rodičia a členovia, pred Častými otázkami |
| **Časté otázky** | Otázky a odpovede pre rodičov | Úvod: sekcia Časté otázky pred Kontaktom, odkaz v päte |
| **Médiá** + **Prispôsobiť → Galéria** | Fotky | Úvod: Galéria (5 vybraných fotiek; kým nevyberiete, posledné nahraté fotky bez plagátov k akciám, log a fotiek trénerov) |
| **Prispôsobiť → Kde trénujeme** | Fotky telocvične (max. 6) | Úvod: sekcia Kontakt, pod mapou |
| **Prispôsobiť → Sociálne siete** | Odkazy na Facebook, Instagram, TikTok, YouTube | Ikonky v hornom páse a v päte |
| **Vzhľad → Prispôsobiť → ILYO – obsah stránky** | Texty úvodu, čísla, kontakty, mapa, päta | Celý web |

## 3. Pridanie novinky

1. **Príspevky → Pridať nový**.
2. Napíšte nadpis a text. Fotky vložíte tlačidlom **+** → Obrázok.
3. Vpravo **Obrázok príspevku** – fotka, ktorá sa ukáže na karte novinky.
4. Voliteľne vpravo **Úryvok** – krátky text na kartu (inak sa zoberie začiatok článku).
5. **Publikovať**.

## 4. Pridanie oznamu

1. **Oznamy → Pridať nový**, nadpis a krátky text.
2. V poli **Zobrazovať do (vrátane)** zadajte dátum. Po tomto dni oznam z úvodu sám zmizne. Ak pole necháte prázdne, oznam sa zobrazuje stále.
3. **Odkaz** (voliteľné) – napr. na prihlášku alebo dokument.
4. Na úvode sa zobrazujú najviac 3 platné oznamy.

## 5. Turnaje a výsledky

1. **Turnaje → Pridať nový**, nadpis = názov turnaja.
2. Vyplňte **Dátum turnaja** (a **Posledný deň**, ak je viacdňový), **Čas**, **Miesto**, **Uzávierka prihlášok** a **Odkaz na propozície / web turnaja**.
3. Najbližší budúci turnaj sa na úvode zobrazí veľký, s odpočítavaním.
4. Po turnaji doplňte do toho istého turnaja počet medailí (**Výsledky – zlaté / strieborné / bronzové medaily**) a do textu výsledky. Turnaj sa automaticky presunie medzi **Výsledky**.
5. **Obrázok príspevku** (vpravo) sa použije ako fotka turnaja.

## 6. Tréneri

1. **Tréneri → Pridať nového**, nadpis = meno (napr. „Ing. Pavel Ižarik“).
2. Polia: **Technický stupeň** (napr. „7. Dan“), **Trénerská kvalifikácia** (napr. „3. kv. stupeň Taekwondo WT“), zaškrtávacie pole **Hlavný tréner**.
3. Fotka = **Obrázok príspevku** vpravo. Na webe sa ukazuje ako veľká štvorcová fotka nad menom. Bez fotky sa ukážu iniciály na tmavomodrom pozadí. Najlepšie vyzerá štvorcová fotka s rovnakým tmavomodrým pozadím ako majú ostatní tréneri. Fotky trénerov sa nezobrazujú v Galérii na úvodnej stránke.
   Od verzie 1.25 téma sama nastaví fotky trénerom Ižarik, Elisabeth a Lucia, od 1.26 aj Frgolcovi, Sajkovi a Kopčíkovi, Pernischovej, od 1.27.12 aj Špakovi a od 1.31.3 aj Liškovi a od 1.31.6 aj Danielovi Ižarikovi (pri otvorení administrácie po aktualizácii). Keď nová verzia témy prinesie upravenú fotku, vymení ju, ale fotku, ktorú ste trénerovi nahrali sami, nikdy neprepíše.
4. Poradie určuje vpravo pole **Poradie** vpravo (menšie číslo = skôr). Hlavný tréner je vždy prvý.

## 7. Tréningové skupiny (rozvrh)

1. **Tréningové skupiny → Pridať novú**, nadpis = názov skupiny.
2. Polia: **Vek** (veľké číslo na dlaždici, napr. „4–6“, „18+“; slovo „rokov“ sa doplní samo), **Dni a časy** (zobrazia sa na karte skupiny aj v týždennom rozvrhu, netreba ich meniť na dvoch miestach; každý deň na nový riadok, najprv deň a potom čas, napr. „Utorok 16:35 – 17:25“, „Pondelok – individuálny tréning 17:30 – 18:30“), **Krátky popis**, **Farebný prúžok** a **Zvýraznenie dlaždice**. Farba dlaždice sa pri známych skupinách (Prípravka, Žiaci, Kadeti, Juniori a seniori, Juniori / seniori – zápas, Fitness, Para) určí sama podľa týždenného rozvrhu.
3. Poradie: pole **Poradie** vpravo.

## 7a. Týždenný rozvrh tréningov

V sekcii Tréningy je tlačidlo **Týždenný rozvrh tréningov**. Otvorí prehľad celého týždňa (bez mien trénerov), na mobile ako zoznam po dňoch, a dá sa aj vytlačiť.

Časy sa berú z **Tréningových skupín** (pole Dni a časy), takže stačí upraviť ich tam. Pre skupiny bez vyplnených časov sa použije zápis v **Vzhľad → Prispôsobiť → ILYO – obsah stránky → Týždenný rozvrh**:

- **Podnadpis**: napr. „Týždeň 48 · 23. 11. – 29. 11. 2026“.
- **Tréningy v týždni**: jeden tréning na riadok v tvare `deň | od-do | skupina | poznámka`. Príklad:
  `Po | 15:30-16:30 | Kadeti`
  `Po | 17:30-18:30 | Jun / Sen – zápas | individuálny tréning`
- Dni píšte skratkami Po, Ut, St, Št, Pi, So, Ne. Poznámka je nepovinná.
- Farba sa určí automaticky podľa názvu skupiny (Para, Kadeti, Prípravka 1, Prípravka 2, Žiaci, Juniori/Seniori, zápas, Fitness). Rovnaké farby majú aj dlaždice skupín na úvode.
- Mená trénerov do rozvrhu nepíšte, na webe sa nezobrazujú.

## 7b. Poplatky (cenník)

Téma sama vytvorí stránku **Poplatky** (adresa `/poplatky/`) a pridá ju do hlavného menu aj do päty.

Všetky sumy a texty upravíte v **Vzhľad → Prispôsobiť → ILYO – obsah stránky → Poplatky (cenník)**:

- **Nadpis stránky a názov v menu**: napr. „Poplatky“, „Cenník“ alebo „Členské príspevky“.
- **Platnosť cenníka**: napr. „Platné od 1. januára 2027“.
- **Platba – názov účtu a IBAN**: zobrazia sa v rámčeku „Ako zaplatiť“ s tlačidlom Kopírovať.
- **Mesačný poplatok, minimálny poplatok, individuálny tréning**: suma, text a čo napísať do poznámky k platbe.
- **Rodinná zľava**: jeden riadok = `popis | suma`, napr. `2 členovia rodiny | 100 €`.
- **Ročné poplatky**: jeden riadok = `suma | skratka | popis | kto platí`.
- **Skúšky**: jeden riadok = `suma | stupeň | opasky`.
- Ak sumu necháte prázdnu, daná časť sa na stránke nezobrazí.
- Ak si hlavné menu skladáte sami, odkaz sa pridá automaticky. Vypnete to políčkom **Pridať odkaz do hlavného menu automaticky**.
- Ďalší text (napr. o príspevku od zamestnávateľa) môžete napísať priamo do stránky **Stránky → Poplatky**, zobrazí sa pod cenníkom.

## 8. Texty úvodu, kontakty, mapa

**Vzhľad → Prispôsobiť → ILYO – obsah stránky**. Vpravo hneď vidíte náhľad zmien, uložíte tlačidlom **Publikovať**.

- **Úvod (hero)**: nadpis, text, hlavná fotka, štítky, čísla (roky, členovia…), tlačidlá.
- **Striedanie fotiek v úvode (od verzie 1.39)**: po hlavnej fotke sa každých 6 sekúnd strieda ďalších 11 fotiek detí a starších cvičencov. Ťuknutím na „Deti“ alebo „Mládež a dospelí“ sa ukazujú len fotky danej skupiny, ďalším ťuknutím znova všetky. Vypnete to políčkom **Striedať fotky v úvode**. Kým je zapnuté, nálepky na fotke sa nezobrazujú.
- **Hlavička**: veľký text vedľa loga (predvolene „ŠKP *Košice*“) a malý text pod ním.
- Téma obsahuje klubové fotky (tréning detí, zápasový tréning, Para taekwondo, kop). Zobrazujú sa na úvode, v Para sekcii a v galérii, kým nenahráte vlastné. Vlastnú hlavnú fotku a fotku Para zmeníte tu v Prispôsobiť, galéria sa naplní z Médií.
- **Tréningy / Ako začať / Para taekwondo**: texty sekcií.
- **Kontakt**: telefón, e-mail, telocvičňa, sídlo, adresa pre mapu Google.
- **Päta**: názov klubu, fakturačné údaje, partneri.
- Slovo v hviezdičkách, napr. `*Košice*`, sa zobrazí červenou farbou.

## 9. Menu

**Vzhľad → Menu**. Téma má tri miesta: **Hlavné menu** (hore), **Päta – Pre členov** a **Päta – Klub**. Kým menu nevytvoríte, zobrazuje sa predvolené menu (v päte: Kalendár akcií, Výsledky, Oznamy, Poplatky, Prihláška; O klube, Tréningy, Tréneri, Para taekwondo, Kontakt). Stĺpec Povinné zverejňovanie v päte sa plní sám podľa kategórií dokumentov.

**Štítok „Nové“ (od verzie 1.36).** Keď zverejníte novinku, pri položke **Novinky** v hlavnom menu sa sám ukáže červený štítok „Nové“. Na mobile je navyše červená bodka pri tlačidle menu. Od verzie 1.37 ho návštevník vidí, len kým má neprečítanú novinku: zmizne, keď otvorí najnovšiu novinku alebo si pozrie jej kartu v sekcii Novinky. Pamätá si to jeho prehliadač, takže na inom zariadení sa štítok ukáže znova. Najneskôr zmizne všetkým 14 dní po zverejnení najnovšej novinky. Počet dní zmeníte vo Vzhľad › Prispôsobiť › ILYO – obsah stránky › Odkazy „Všetky …“, hodnota 0 štítok vypne. Ak si menu skladáte sami, položka sa musí volať presne *Novinky*.

## 10. Galéria

Galéria na úvode ukazuje posledných 5 fotiek nahratých do **Médiá**. Odkaz „Celá galéria“ (napr. na Facebook alebo Google Fotky) sa nastavuje v Prispôsobiť.

**Albumy (od verzie 1.31.0).** Stránka **Galéria** (/galeria/) ukazuje navrchu kartičky albumov a pod nimi všetky fotky. Album = obyčajný článok v kategórii **Albumy** (téma ju vytvorí sama):

1. **Články → Pridať nový**, nadpis napr. „Majstrovstvá SR 2026“.
2. Vložte blok **Galéria** a nahrajte doň fotky (alebo ich len nahrajte k článku).
3. Vpravo zakliknite kategóriu **Albumy** a nastavte **Obrázok príspevku** (titulka albumu).
4. **Publikovať.**

Kartička albumu ukazuje titulku, názov, dátum a počet fotiek. V albume sú fotky v mriežke a po kliknutí sa zväčšia. Albumy sú zoradené od najnovšieho podľa dátumu článku.

## 10a. Kde trénujeme (fotky telocvične, od verzie 1.11)

Na úvode, hneď pod sekciou **Ako začať**, je galéria **Kde trénujeme** s najviac 6 fotkami telocvične, šatní a vybavenia. Po kliknutí sa fotka zväčší a dá sa listovať šípkami (na mobile potiahnutím prstom). Na sekciu vedú odkazy **Fotky telocvične →** pod tréningami a **Pozrieť fotky telocvične →** v Kontakte.

1. **Vzhľad → Prispôsobiť → ILYO – obsah stránky → Kde trénujeme (fotky telocvične)**.
2. Pri **Fotka 1** kliknite na **Vybrať obrázok**, nahrajte fotku (alebo vyberte z Médií) a potvrďte.
3. Do **Fotka 1 – popis** napíšte krátky popis, napr. „Tatami“ alebo „Šatne“. Môže ostať prázdny.
4. Rovnako Fotka 2 až 6. Prvá fotka je najväčšia, dajte tam celkový pohľad na telocvičňu.
5. Vpravo hneď vidíte náhľad. Kliknite na **Publikovať**.

Tipy: fotky na šírku, aspoň 1200 px, fotené za denného svetla bez ľudí alebo s deťmi, ktorých rodičia súhlasia. Najlepšie vyzerá 3 alebo 6 fotiek. Fotku vymeníte tlačidlom **Zmeniť obrázok**, odstránite tlačidlom **Odstrániť**. Kým nie je nahratá žiadna fotka, sekcia sa na webe nezobrazuje.

## 11. Prechod z Wixu (doména ilyo-tkd.com)

1. Najprv postavte a naplňte nový web na hostingu (na dočasnej adrese od hostingu).
2. Keď je hotový, u registrátora domény zmeňte **DNS záznamy** (A záznam alebo nameservery) na hodnoty od nového hostingu. Ak je doména kúpená cez Wix, dá sa z Wixu presunúť (transfer) k inému registrátorovi.
3. Prepnutie trvá zvyčajne pár hodín, najviac 48 hodín. Wix predplatné zrušte až potom, keď nový web beží na doméne.
4. Na hostingu zapnite bezplatný **SSL certifikát** (https).

## 12. Odporúčané doplnky (pluginy)

- **UpdraftPlus** – automatické zálohy.
- **Wordfence** alebo obdobný – bezpečnosť.
- Pravidelne aktualizujte WordPress a pluginy (**Nástenka → Aktualizácie**).

Téma nepotrebuje žiadny plugin na fungovanie.

## 13. Aktualizácia témy (od verzie 1.10)

Novú verziu témy už nemusíte sťahovať ani nahrávať ručne. Keď je pripravená, WordPress ju sám ponúkne:

1. **Nástenka → Aktualizácie** (alebo **Vzhľad → Témy**). Pri téme **ILYO Taekwondo Košice** sa zobrazí, že je dostupná nová verzia.
2. Zaškrtnite tému a kliknite na **Aktualizovať témy**. Hotovo, obsah webu ani nastavenia sa nezmenia.

WordPress kontroluje nové verzie približne dvakrát denne. Ak viete, že nová verzia práve vyšla, kliknite v **Nástenka → Aktualizácie** na **Skontrolovať znova**.

Nové verzie sa vydávajú na GitHube v repozitári `ilyokosice-hash/ilyo-taekwondo` (záložka Releases). Tam je aj zoznam zmien a zip každej verzie, ak by ste niekedy potrebovali vrátiť staršiu.

## Kalendár a rebríček z klubovej evidencie (od verzie 1.8)

Stránka **Celý kalendár** (`/turnaje/`) ukáže ročný kalendár akcií a stránka **Výsledky** (`/vysledky/`) bodový rebríček ILYO Ranking. Na úvodnej stránke pribudne pás **Najlepší športovci** (top 3 v zápase a v poomsae). Tému netreba kvôli tomu znova nahrávať, obnovujú sa len dáta:

1. V klubovej evidencii otvor **Turnaje** alebo **Rebríček** a klikni na **Kopírovať pre web**. Skopíruje sa kalendár aj rebríček naraz.
2. Vo WordPresse otvor v ľavom menu **Z evidencie**, vlož text do políčka a klikni na **Uložiť**.

Na web ide len dátum, názov, miesto a typ akcie, školské prázdniny a z rebríčka mená, body, medaily a turnaje. Deti a juniori sú uvedení len menom a iniciálou priezviska, dospelí celým menom. Dátumy narodenia, kontakty ani para klasifikácia sa neprenášajú.

Odkaz **Výsledky** sa do hlavného menu pridá sám hneď za Kalendár, keď je rebríček vložený. Kým kalendár nie je vložený, stránka Kalendár ukazuje akcie pridané vo WordPresse cez **Kalendár** ako doteraz.

## Para taekwondo (od verzie 1.9)

Blok Para taekwondo už nie je na úvodnej stránke. Má vlastnú stránku **Para taekwondo** (`/para-taekwondo/`), ktorá sa vytvorí sama. Otvorí sa kliknutím na kartu Para v Tréningoch alebo na tréning Para v týždennom rozvrhu. Citát, text a fotku upravíš vo **Vzhľad › Prispôsobiť › Para taekwondo**, ďalší text, fotky či videá priamo v **Stránky › Para taekwondo**. Do hlavného menu sa nepridáva, ak ju tam chceš, pridaj ju vo **Vzhľad › Menu**.

## Stránky tréningových kategórií (od verzie 1.12)

Každá tréningová skupina má vlastnú stránku (napr. `/trening/kadeti/`). Otvorí sa kliknutím na kartu kategórie v sekcii Tréningy na úvode alebo na tréning v týždennom rozvrhu. Na stránke je vek, krátky popis, dni a časy, adresa, tlačidlo na prihlásenie (telefón trénera), fotka a odkazy na ďalšie kategórie.

- Údaje (vek, časy, popis) sa berú z **Tréningové skupiny › názov skupiny**, takže sa netreba o nič starať.
- Dlhší text, fotky či videá pre stránku napíš do editora v tej istej skupine.
- Vlastnú fotku nastav cez **Obrázok príspevku** vpravo. Bez nej sa použije klubová fotka.
- Karta Para naďalej otvára samostatnú stránku **Para taekwondo**.

## Prihláška nových členov (od verzie 1.13)

- Po aktualizácii sa sama vytvorí stránka **Prihláška** (`/prihlaska/`) s formulárom: meno a priezvisko, dátum narodenia, kategória, e-mail, telefón, poznámka a súhlas so spracovaním osobných údajov.
- Ak má člen menej ako 18 rokov (podľa dátumu narodenia), formulár si vypýta **e-mail zákonného zástupcu** (povinný) a e-mail člena je nepovinný.
- Odkaz na prihlášku je na stránke každej kategórie (tlačidlo **Prihlásiť sa** – kategória sa vo formulári vyberie sama), na stránke Para taekwondo a v sekcii **Ako začať** na úvode.
- Každá prihláška príde e-mailom na adresu klubu a uloží sa v administrácii v menu **Prihlášky**. Tam je aj tlačidlo **Stiahnuť všetky (Excel / CSV)**. Prihlásený (aj zákonný zástupca) dostane potvrdenie e-mailom.
- **Do klubovej evidencie** (od verzie 1.13.1): v menu Prihlášky klikni **Kopírovať pre evidenciu**. V evidencii otvor **Športovci → Prihlášky z webu**, vlož text a daj **Načítať**. Evidencia ukáže nových ľudí s navrhnutou kategóriou (kto už v nej je, je odškrtnutý). Skontroluj a klikni **Pridať do evidencie**.
- Texty a adresu, kam chodia prihlášky, zmeníte vo **Vzhľad → Prispôsobiť → ILYO – obsah stránky → Prihláška nových členov**.
- Ak e-maily z webu nechodia (alebo padajú do spamu), nainštalujte plugin **WP Mail SMTP** a nastavte ho na e-mailovú schránku klubu. Prihlášky sú vždy uložené aj v menu Prihlášky.
- Odporúčame mať vyplnenú stránku **Ochrana osobných údajov** (Nastavenia → Súkromie). Odkaz na ňu sa pri súhlase zobrazí automaticky.

## Prihláška na akciu (od verzie 1.14)

- Stránka **Prihláška na akciu** (`/prihlaska-na-akciu/`) sa vytvorí sama. Formulár: akcia, meno a priezvisko športovca, e-mail, telefón a súhlas so spracovaním osobných údajov.
- Formulár sa otvára vždy pre jednu konkrétnu akciu (z kalendára alebo zo stránky akcie). Prihlásiť sa dá len na nadchádzajúce akcie; akcie z menu Kalendár sa po uzávierke prihlášok zatvoria.
- V kalendári je pri každej nadchádzajúcej akcii odkaz **Prihlásiť sa →** a na stránke akcie tlačidlo **Prihlásiť sa na akciu**. Akcia sa vo formulári vyberie sama.
- Prihlášky nájdete v administrácii v **Prihlášky → Na akcie**. Tam ich môžete filtrovať podľa akcie a stiahnuť do Excelu. Každá prihláška príde aj e-mailom (na rovnakú adresu ako prihlášky nových členov) a športovec dostane potvrdenie.

## Povinné zverejňovanie (od verzie 1.16)

Stránka **/povinne-zverejnovanie/** sa vytvorí sama a odkaz na ňu je v päte webu (stĺpec aj spodný riadok).

**Pridanie dokumentu:** v ľavom menu administrácie **Povinné zverejňovanie → Pridať dokument**.
1. Do **Názvu** napíšte, čo dokument je, napr. „Výročná správa 2025“.
2. Kliknite **Nahrať / vybrať súbor** a nahrajte PDF (alebo Word, Excel). Ak je dokument zverejnený inde, stačí vložiť odkaz.
3. Skontrolujte **Dátum zverejnenia** (podľa neho sa dokumenty radia, najnovšie hore) a prípadne doplňte krátku poznámku.
4. Vpravo zaškrtnite **kategóriu** a kliknite **Publikovať**.

**Kategórie** (Povinné zverejňovanie → Kategórie) sú tri ako na pôvodnom webe: **Dokumenty klubu** (zobrazí sa hore bez nadpisu: transparentné účty, stanovy, ochrana osobných údajov, spolufinancovanie UNITOP…), **MCRaŠ** a **Zverejnenie faktúr a objednávok**. Môžete ich premenovať, zmazať aj pridať nové. Pole **Poradie** pri kategórii určuje poradie sekcií, zaškrtávatko **Nezobrazovať nadpis kategórie** skryje jej nadpis. Poradie dokumentov v rámci sekcie nastavíte poľom **Poradie** vpravo pri dokumente (menšie číslo = vyššie; pri rovnakom čísle sú najnovšie hore). Kategórie s nadpisom sa na stránke ukážu vždy (aj prázdne, s textom „Dokumenty doplníme.“), kategória bez nadpisu iba keď v nej je dokument. Pri súbore je tlačidlo Stiahnuť, pri odkaze Otvoriť.

Úvodný text stránky zmeníte v **Stránky → Povinné zverejňovanie** (čo napíšete do editora, zobrazí sa pod nadpisom namiesto predvoleného textu).

## Podporovatelia klubu (od verzie 1.21)

Od verzie 1.38 sú podporovatelia len v päte webu: je tam nadpis **Podporovatelia klubu 2026** s tlačidlom **Zobraziť**, po kliknutí sa rozbalia karty s logami a sumami. Na úvodnej stránke už samostatná sekcia nie je. Po nahratí verzie 1.21 sa pri prvom otvorení administrácie samé vytvoria štyria podporovatelia za rok 2026 (MV SR, Mesto Košice, SPP, Nadácia Tipsport) aj s logami.

**Úprava:** v ľavom menu **Podporovatelia** kliknite na podporovateľa a zmeňte sumu, rozpis alebo logo (vpravo **Obrázok príspevku**).

**Nový podporovateľ:** **Podporovatelia → Pridať podporovateľa**. Vyplňte názov, **Rok podpory**, **Sumu**, vpravo nahrajte logo a kliknite **Publikovať**. Ak podpora prišla z viacerých fondov (ako pri Meste Košice), do **Rozpisu** napíšte každý fond na nový riadok v tvare `5 962 € – Fond mládeže`. Suma sa potom zobrazí ako „Spolu“.

**Nový rok:** stačí pridať podporovateľov s novým rokom (napr. 2027). Web zobrazí vždy len najnovší rok a nadpis sa zmení sám. Starší podporovatelia ostanú v administrácii, na webe sa skryjú.

**Poradie** kariet nastavíte v poli **Poradie** vpravo (menšie číslo = skôr). Logá podporovateľov sa nezobrazujú v Galérii.

## Recenzie z Google (od verzie 1.24)

Na úvodnej stránke, pred Častými otázkami, je sekcia **Čo o nás hovoria rodičia a členovia** s vybranými recenziami z Google, hodnotením (napr. ★ 4,9) a odkazom **Všetky recenzie na Google**. Kým nepridáte aspoň jednu recenziu, v sekcii je len krátky text a tlačidlo **Prečítať recenzie na Google**.

**Pridanie recenzie:** otvorte profil klubu v Mapách Google, skopírujte text recenzie a meno autora. V administrácii kliknite na **Recenzie → Pridať recenziu**. Do nadpisu napíšte meno autora (napr. „Jana K.“), do textu recenziu, nižšie vyberte počet hviezdičiek a kliknite **Publikovať**. Nepovinne vyplňte **Kto to je** (napr. „mama Šimona“) a **Kedy**. Dlhú recenziu môžete skrátiť, ale nemeňte jej zmysel a nevymýšľajte recenzie, Google to môže považovať za klamlivé.

**Od verzie 1.33.0** sú v menu **Recenzie** pripravené skutočné recenzie z Google profilu klubu (skrátené): tri zverejnené (Peter L., Zuzana T., Peter Š.) a dve v koncepte (Dominika F., Dávid R.), ktoré môžete zverejniť alebo nimi niektorú vymeniť. Hodnotenie je nastavené na 5,0 z 25 recenzií.

**Poradie:** pole **Poradie** vpravo (menšie číslo = skôr). Najlepšie vyzerajú 3 alebo 6 recenzií.

**Hodnotenie a počet recenzií:** **Vzhľad → Prispôsobiť → ILYO – obsah stránky → Recenzie**. Vyplňte priemer z Google (napr. `4,9`) a počet recenzií (napr. `27`) a občas ich prepíšte podľa Google. Ak hodnotenie necháte prázdne, štítok s hodnotením sa nezobrazí. Tam sa dá zmeniť aj nadpis a odkaz na Google.

## Časté otázky (od verzie 1.22)

Na úvodnej stránke tesne pred Kontaktom je sekcia **Časté otázky** s rozbaľovacími otázkami. V päte v stĺpci Klub je odkaz **Časté otázky**. Po nahratí verzie 1.23.1 sa pri najbližšom otvorení webu samé nastaví 8 otázok (vek 4-ročných detí, ako prísť na skúšobný tréning, čo si priniesť, poplatky, bezpečnosť, začiatočníci, cvičenie po tridsiatke, rozdiel oproti iným bojovým umeniam). Všetky ostatné otázky, ktoré tam dovtedy boli, sa presunú do koša (Časté otázky → Kôš, dajú sa obnoviť). Neskôr pridané otázky sa už nemenia.

**Úprava:** v ľavom menu **Časté otázky** kliknite na otázku. Nadpis je otázka, text pod ním je odpoveď. Do odpovede môžete vložiť aj odkaz.

**Nová otázka:** **Časté otázky → Pridať otázku**, napíšte otázku a odpoveď a kliknite **Publikovať**.

**Poradie:** vpravo v poli **Poradie** (menšie číslo = vyššie). Úvodné otázky majú 10, 20, 30…, takže novú otázku medzi ne vložíte napr. číslom 25. Prvá otázka je na webe vždy rozbalená.

**Skrytie:** otázku prepnite na **Koncept** alebo ju dajte do koša. Keď nie je publikovaná žiadna otázka, sekcia aj odkaz v päte zmiznú.

Nadpis a text sekcie zmeníte vo **Vzhľad → Prispôsobiť → ILYO – obsah stránky → Časté otázky**.

## Novinky e-mailom a Opýtajte sa (od verzie 1.27)

**Novinky e-mailom (odber).** Formulár je v päte každej stránky a pod Novinkami na úvode. Kto sa prihlási, dostane e-mail s tlačidlom *Potvrdiť odber* (dvojité potvrdenie podľa GDPR). Nepotvrdené adresy sa po 7 dňoch samy zmažú.

- Zoznam je v menu **Odberatelia** (stav Potvrdený / Čaká na potvrdenie, export do Excelu).
- Pri novinke, akcii v Kalendári aj oznamu je vpravo okienko **Poslať odberateľom**. Pri novinkách a akciách je zaškrtnuté samo, pri oznamoch ho zaškrtnite, ak chcete. E-mail sa pošle raz, asi minútu po zverejnení, po 20 e-mailoch za minútu (cez WP Mail SMTP). Obsahuje nadpis, úvod textu, obrázok a odkaz na web.
- V každom e-maile je odkaz na odhlásenie. Odhlásením sa adresa zo zoznamu zmaže.
- Texty: Vzhľad › Prispôsobiť › ILYO – obsah stránky › Novinky e-mailom (odber). Tam sa dá formulár aj vypnúť.

**Opýtajte sa.** Pod Častými otázkami je krátky formulár (meno, e-mail, otázka). Na mobile je v rohu tlačidlo *Opýtať sa*, ktoré naň vedie.

- Otázka príde e-mailom na adresu z Kontaktu (alebo inú, nastavíte v Prispôsobiť › Opýtajte sa). V pošte stačí kliknúť *Odpovedať*, odpoveď ide priamo pýtajúcemu.
- Všetky otázky sú v menu **Časté otázky › Otázky z webu**. Dajú sa označiť ako zodpovedané a jedným klikom pridať medzi Časté otázky (vytvorí sa koncept, doplníte odpoveď a zverejníte).

**Ochrana proti spamu** (bez captchy): skryté pole pre robotov, minimálny čas vyplnenia, kontrola cez JavaScript a najviac 5 odoslaní za hodinu z jedného pripojenia. Podozrivé otázky prídu s označením *[skontrolovať]*, podozrivým prihláseniam na odber sa potvrdzovací e-mail neposiela.

## Zmeny vo verzii 1.28

- Poradie úvodu: úvod → tréningy → ako začať → tréneri → kalendár → rebríček → novinky → galéria → časté otázky → (recenzie) → kontakt (podporovatelia sú v päte, rozbalia sa po kliknutí) s fotkami telocvične.
- Odber noviniek e-mailom je len v päte (predtým aj pod novinkami).
- Odkaz „Všetky novinky“ vedie na novú stránku **/novinky/**, ktorú si téma vytvorí sama.
- Kategória „Nezaradené“ sa pri novinkách nezobrazuje.
- Odkaz Oznamy v päte sa ukáže, len keď je zverejnený aspoň jeden oznam.
- Písma sú uložené priamo v téme a mapa Google sa načíta až po kliknutí na **Zobraziť mapu** (návštevník sa bez súhlasu nespája s Googlom).
- Sekcia recenzií sa ukáže, až keď pridáte recenziu alebo vyplníte hodnotenie na Google. Dovtedy je odkaz na recenzie v Častých otázkach.

## Stránka O klube (1.29)

Téma si vytvorí stránku **O klube** (`/o-klube/`) s históriou, úspechmi, hlavným trénerom a textom o taekwonde. Odkaz O klube v menu a v päte vedie na ňu. Text upravíte v **Stránky → O klube**. Riadky zoznamov píšte v tvare **rok – text** a rok dajte hrubým písmom, na webe sa zobrazia ako časová os. Nový úspech pridáte ako nový riadok na začiatok zoznamu Úspechy klubu.
