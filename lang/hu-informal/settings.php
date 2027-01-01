<?php

/**
 * @license    GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * 
 * @author Marina Vladi <deldadam@gmail.com>
 * @author Imre Nagy <crash2@freemail.hu>
 * @author Szíjártó Levente Pál <szijartoleventepal@gmail.com>
 */
$lang['pagesize']                = 'Az mPDF által támogatott formátumkódok. Általában <code>A4</code> vagy <code>letter</code>.';
$lang['orientation']           = 'Lap tájolása';
$lang['orientation_o_portrait'] = 'Álló';
$lang['orientation_o_landscape'] = 'Fekvő';
$lang['font-size']               = 'A törzsszöveg betűmérete pontokban megadva.';
$lang['doublesided']             = 'Egy kétoldalú dokumentum egy páratlan oldallal kezdődik, majd páros-páratlan oldalpárokból áll. Egy egyoldalú dokumentumban csak páratlan oldalak vannak.';
$lang['toc']                     = 'Tartalomjegyzék automatikus létrehozása. (Megjegyzés: ha a dokumentum páratlan oldallal kezdődik, akkor egy üres lappal járhat, mivel a tartalomjegyzék csak páros oldalon lehet. A tartalomjegyzék maga nem jelenít meg oldalszámokat.)';
$lang['toclevels']               = 'A tartalomjegyzékben szereplő legmagasabb szintű címsor és az az alatt megjelenítendő alcímek maximális mélysége. Alapértelmezésből a wiki <a href="#config___toptoclevel">toptoclevel</a> és <a href="#config___maxtoclevel">maxtoclevel</a> beállításai. Formátum: <code><i>&lt;top&gt;</i>-<i>&lt;max&gt;</i></code>';
$lang['headernumber']            = 'Címek számozása';
$lang['maxbookmarks']          = 'PDF-könyvjelzők maximális mélysége. <small>(0 = semmilyen, 5 = mind)</small>';
$lang['watermark']               = 'A vízjel szövege, amely minden oldalon megjelenik, pl.: „TITKOS” (nem kötelező)';
$lang['template']              = 'A PDF formázási sablonja';
$lang['output']                = 'Az elkészült PDF megjelenítése a felhasználónak';
$lang['output_o_browser']      = 'Megnyitás a böngészőben';
$lang['output_o_file']         = 'Letöltés';
$lang['usecache']              = 'A PDF gyorsítótárazása. (Megjegyzés: a beágyazott képek hozzáférési jogosultságai nem kerülnek ellenőrzésre, ezért nem javasolt, ha ez biztonsági problémát okozna.)';
$lang['fetchsize']               = 'Külső forrásokból származó letöltések (pl.: képek vagy betűkészletek) maximális mérete (bájtban megadva). <code>0</code> esetén ezek a fájlok hiányozni fognak a PDF-ből.';
$lang['usestyles']             = 'Azon bővítmények, amelyek <code>style.css</code> vagy <code>screen.css</code> fájljaival módosítandó a PDF (vesszővel elválasztva). Alapértelmezés szerint csak a <code>print.css</code> és a <code>pdf.css</code> fájlok kerülnek felhasználásra.';
$lang['qrcodescale']             = 'A beágyazott QR-kód mérete. Üres vagy <code>0</code> érték esetén kikapcsolva.';
$lang['showexportbutton']      = 'Az „Exportálás PDF fájlba” gomb megjelenítése (csak ha a sablon támogatja és az engedélyezett sablonok listáján szerepel)';
