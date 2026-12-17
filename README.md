# ILYO Taekwondo Košice – WordPress téma

Téma webu Športového klubu polície ILYO Taekwondo Košice. Kód témy je v priečinku `ilyo-taekwondo/`, návod na správu obsahu v [`ilyo-taekwondo/NAVOD.md`](ilyo-taekwondo/NAVOD.md).

## Ako sa téma aktualizuje na webe

Téma sa sama pozerá na najnovšie [vydanie (release)](../../releases) v tomto repozitári. Keď je tam novšia verzia, WordPress ju ponúkne v **Nástenka › Aktualizácie** a vo **Vzhľad › Témy** s tlačidlom **Aktualizovať**. Kód je v `ilyo-taekwondo/inc/aktualizacie.php`.

Aby to fungovalo, repozitár musí byť **verejný** (téma neobsahuje žiadne heslá ani tajné údaje, len texty, ktoré sú aj tak na webe).

## Ako vydať novú verziu

1. Urobte zmeny v priečinku `ilyo-taekwondo/`.
2. Zvýšte číslo verzie na **dvoch** miestach (musia byť rovnaké):
   - `ilyo-taekwondo/style.css` → riadok `Version: 1.10.1`
   - `ilyo-taekwondo/functions.php` → `define( 'ILYO_VER', '1.10.1' );`
3. Commit a push do `main`.
4. Vytvorte značku s popisom zmien a pushnite ju:
   ```
   git tag -a v1.10.1 -m "Čo je nové: ..."
   git push origin v1.10.1
   ```
5. GitHub Action **Vydanie novej verzie témy** skontroluje, že verzia sedí so značkou, zabalí `ilyo-taekwondo.zip` a `verzia.json` a vytvorí vydanie.

Web si novú verziu všimne do 12 hodín. Hneď ju uvidíte po kliknutí na **Nástenka › Aktualizácie › Skontrolovať znova**.

Číslovanie: opravy `1.10.1`, `1.10.2`…, nové funkcie `1.11.0`. Číslo musí byť vždy vyššie ako predchádzajúce.
