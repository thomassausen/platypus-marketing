# Deploy-Checkliste: Typografie, Heros, Editor und Logowand (Teil 1 bis 6) auf die Demo

Ziel: demo.platypus-marketing.de. Branch `feature/typography-hero-variants`, Stand `fd658f0` und später.

Die Demo ist der Content-Master. **Keine lokale DB und keine lokalen Assets auf die Demo übertragen.** Neue Felder und Blocktypen kommen ausschließlich über Project Config und Migration (`craft up`).

## Was der Deploy ändert

| Teil | Inhalt | Datenbank / Project Config |
|---|---|---|
| 1 Typografie | CD-v1.1-Schriftgrößen über Tokens in allen Templates | keine |
| 2 Heros | Gemeinsame Hero-Komponente, Varianten je Seite, Reflow unter 360 px, Start-Hero mit Lead | Feld `packageAccent`, Label der `heroColor`-Option `petrol` |
| 3 Bereichsanker | Bühne Warum Platypus in Pflaume-Spur, Prozesslandkarte im Angebot-Hero, News-Aufmacher | **keine**, keine Migration |
| 4 Pakete als Abstufung | Pakete in Petrol-Stufen (Hero, Chips, Paketübersicht, Paketkarten, Teaser), Cases-Bühne in Stein-Hell ohne Satz-Akzent | nur die Optionen von `packageAccent` (in derselben Migration wie Teil 2) |
| 5 CKEditor | Rich Text im Frontend (Absätze, H2/H3, Listen, Zitat, echtes Kursiv), Stil-Menü mit Einleitung, Hinweis klein, Betonung Petrol/Koralle; keine freie Schriftgröße mehr | nur Einstellungen der Felder `text` und `blogContent` (Project Config), **keine Migration**, keine Inhaltsänderung |
| 6 Logowand | Neuer Content-Builder-Block „Logowand“ (Gruppe Medien): Logos im Raster, Graustufen oder Originalfarben, optional verlinkt | Felder `logoImage`, `logos`, `logoOriginalColors`, Blocktypen `logoWall` und `logoItem`, Blockliste des Content Builders; Migration `m261205_120000_add_logo_wall_block` |

- **Templates, CSS, Build (`web/dist`):** alles aus der Tabelle. Keine neuen Abhängigkeiten.
- **Project Config:**
  - Neues Feld `packageAccent` („Paket-Farbe“, Dropdown). UID `6f5c2588-63bb-415e-936a-91d5e7c08694`. Optionen:

    | Label | Wert | Wirkung |
    |---|---|---|
    | Automatisch (nach Position) | leer (Standard) | Paket 1 Petrol-Hell, Paket 2 Petrol, ab Paket 3 Petrol-Dunkel |
    | Stufe 1 (hell) | `step1` | Fläche Petrol-Hell #D6E5E8 |
    | Stufe 2 (mittel) | `step2` | Fläche Petrol #A3C5CB |
    | Stufe 3 (dunkel) | `step3` | Fläche Petrol-Dunkel #2B5F68 mit weißer Schrift |

    Die Werte sind farbneutral; welche Farbe eine Stufe hat, steht nur in `src/css/app.css`. Frühere Entwurfs-Optionen gab es nie auf der Demo.
  - Das Feld wird an den Tab „Übersicht“ des Entry Types `package` angehängt (Layout-Element `7a84c682-6615-4f94-baff-0dc67e1f5e90`). Andere Entry Types bleiben unberührt.
  - Option `petrol` des Felds `heroColor` heißt „Petrol“ statt „Petrol dunkel“. Der gespeicherte Wert `petrol` bleibt.
- **Migration** `m261204_233057_add_package_accent_field` (die einzige des Branches): Sie legt dasselbe an, falls die Project Config es nicht schon getan hat. Weil `craft up` die Project Config zuerst einspielt, überspringt sie sich auf der Demo.
- **Inhalte: keine Änderung.** Lokal getestet am 05.12.2026 auf dem importierten Demo-Stand vom 04.12., zuletzt nach der Umbenennung auf die Stufen-Werte `step1`–`step3`:
  - `dateUpdated` aller 1786 Elemente und Element-Sites ist vorher und nachher gleich.
  - Die Queue bleibt leer, es werden also keine Einträge neu gespeichert.
  - Von 75 Field Layouts ändert sich nur das von `package`, und zwar nur um das eine neue Element.
- **Sichtbare Folge im CP:** Pakete haben ein neues Feld „Paket-Farbe“, Standard „Automatisch“. Case-Seiten mit Hero-Farbe Petrol zeigen jetzt helles CD-Petrol mit dunkler Schrift.

### Redaktionshinweis

- **Hero-Farbe „Petrol“ bei Cases** bleibt wählbar. Sie entspricht optisch der Fläche von Compass (Petrol #A3C5CB). Wer einen Case in Petrol anlegt, sollte wissen, dass er dann wie das Angebot wirkt.
- **„Paket-Farbe“** nur setzen, wenn die Stufe bewusst von der Position abweichen soll. Normalerweise auf „Automatisch“ lassen.
- **Kennzahl-Kachel in Petrol auf `/cases`** ist beabsichtigt (Kennzahl = gemessen).

## 1. Vorher auf der Demo

- [ ] **DB-Backup** anlegen und lokal sichern:
  ```bash
  php craft db/backup
  ```
  Die Datei liegt in `storage/backups/`. Lade sie herunter und bewahre sie außerhalb des Servers auf. Sie bleibt dort, nicht in `_import/`.
- [ ] **Prüfen, ob auf der Demo Struktur geändert wurde** (Felder, Layouts, Sections im CP). Noch auf dem alten Code ausführen:
  ```bash
  php craft project-config/diff
  ```
  Erwartet: „No pending project config YAML changes.“ Zeigt der Befehl Änderungen, hat jemand auf der Demo Struktur geändert. Dann **abbrechen** und klären, denn `craft up` würde diese Änderungen mit dem Repo-Stand überschreiben, beim Paket-Layout auch das.
- [ ] Notieren, welche Pakete und Cases gerade online sind (für die Stichproben).

## 2. Code ausrollen

- [ ] Branch beziehungsweise Merge-Commit wie gewohnt auf die Demo bringen. Enthalten sein müssen:
  - `templates/`, `src/`, `web/dist/` (der Build ist eingecheckt, ein Build auf dem Server ist nicht nötig)
  - `config/project/` (geändert: `project.yaml`, `entryTypes/package--3e4b9c75-….yaml`)
  - `migrations/m261204_233057_add_package_accent_field.php`
  - Teil 6: `migrations/m261205_120000_add_logo_wall_block.php`, `templates/_partials/entry/logoWall.twig`, `config/project/entryTypes/logoWall--aab96c5f-….yaml` und `logoItem--5e370288-….yaml`
  - Teil 5: `config/app.php` (Purifier-Regel für Listen), `config/ckeditor/editor-styles.css`, `config/htmlpurifier/RichText.json`, `web/ckeditor/` (Schriften für den Editor im CP)
- [ ] Keine neuen Composer- oder npm-Abhängigkeiten. `composer install` ist nur nötig, wenn der Deploy-Ablauf es ohnehin ausführt.
- [ ] Vor `craft up` prüfen, was eingespielt wird:
  ```bash
  php craft project-config/diff
  ```
  Erwartet: nur das neue Feld `packageAccent` (mit den Optionen aus der Tabelle oben), das neue Element im Layout von `package`, das Label der `heroColor`-Option und die Einstellungen der Felder `text` und `blogContent` (Toolbar, Überschriften H2/H3, `options`, `cssFile: editor-styles.css`, `purifierConfig: RichText.json`; die Liste der Eintragstypen von `blogContent` steht im neuen Format mit `expanded: false`, inhaltlich unverändert) sowie für Teil 6 die Felder `logoImage`, `logos`, `logoOriginalColors`, die Blocktypen `logoWall` und `logoItem` und der Zusatz `logoWall` (Gruppe „Medien“) am Ende der Blockliste von `contentBuilder`. Andere Blocktypen des Content Builders dürfen dort nicht als geändert erscheinen. Teil 1, 3 und 4 tauchen hier sonst nicht auf. Steht dort mehr, abbrechen.

## 3. Einspielen

- [ ] ```bash
  php craft up --interactive=0
  ```
  Erwartete Ausgabe, sinngemäß:
  ```
  Applying changes from your project config files ... done
  *** applying m261204_233057_add_package_accent_field
      > field packageAccent exists, skipped
      > package layout already has packageAccent, skipped
      > heroColor option petrol already renamed, skipped
  *** applying m261205_120000_add_logo_wall_block
      > field logoImage exists, skipped
      > field logoOriginalColors exists, skipped
      > entry type logoItem exists, skipped
      > field logos exists, skipped
      > entry type logoWall exists, skipped
      > content builder already has logoWall, skipped
  ```
  Steht dort stattdessen „field packageAccent created“, hat die Project Config das Feld nicht angelegt. Dann `php craft project-config/diff` erneut ausführen und das Ergebnis prüfen.
- [ ] ```bash
  php craft clear-caches/all
  ```
  Blitz ist nicht installiert, ein Blitz-Refresh entfällt.
- [ ] ```bash
  php craft project-config/diff
  ```
  Erwartet: „No pending project config YAML changes.“
- [ ] Queue im CP (Dienstprogramme → Queue-Manager) leer, keine „Resaving elements“-Jobs.

## 4. Stichproben

Jeweils am Desktop (ab 1280 px) und am Smartphone (375 px), sonst im Browser bei 320 px Breite:

| Seite | Worauf achten |
|---|---|
| Startseite `/` | Statement in Serif, darunter der Lead (20 px Light) mit Abstand; Navy-Karte rechts; Buttons bei 1440×800 ohne Scrollen sichtbar; Topbar einzeilig; Paket-Teaser mit Oberkante in den drei Petrol-Stufen |
| Angebot `/angebot` | Hero: Statement „Zahlen, Daten & Erfahrung.“ mit Lead darunter; rechts die Prozesslandkarte, 480 px breit, mittig zur Höhe des Statements (fünf Formen auf einer Linie, nur die Raute in Gold); Text und „Zu den Paketen“ unter der Bühne. Bei 375 px: Stationen als senkrechte Liste. Weiter unten: CORE.Intelligence-Grafik beige, Band „So läuft Ihr Projekt ab.“ in Petrol (beides unverändert). „Was Sie mit Platypus bekommen“: Spaltenköpfe in Petrol-Hell, Petrol und Petrol-Dunkel (Ergebnis 3 weiß), je Paket ein einfarbiger Balken mit Beschriftung in derselben Stufe; mobil Spalten untereinander und je Paket ein Balken aus vier Feldern |
| Origo, Compass, Nexus `/angebot/…` | Fläche in Petrol-Hell, Petrol und Petrol-Dunkel (Nexus mit weißer Schrift und weißem Button); große Ziffer 01/02/03 in Inter Light; Chips „Mit Platypus“ je Baustein in dessen Petrol-Stufe |
| Cases `/cases` | Bühne in hellem Stein, kein farbiger Satz-Akzent; vier Kennzahl-Kacheln (Navy, Petrol, Koralle hell, Weiß) über die volle Breite unter der Überschrift |
| Case mit Hero-Farbe Petrol („Wenn die Kanzlei besser ist als ihr Ruf“) | Petrol #A3C5CB mit dunkler Schrift (wie die Compass-Fläche, siehe Redaktionshinweis) |
| Ein Case mit Navy oder Pflaume | Weiße Schrift wie bisher |
| Warum Platypus `/warum-platypus` | Bühne in Pflaume-Spur; Porträt größer, 4:5, gerundet; Text daneben (ab ca. 1120 px) |
| News `/blog` und ein Artikel | Neuester Beitrag als großer Aufmacher unter den Filtern, nicht noch einmal in der Liste; mit Filter der neueste Beitrag des Themas; Schriftgrößen größer, nichts läuft über |
| FAQ auf Start oder Paketseite | Antworten mit Absatzabstand wie bisher (16 px) |
| Startseite, Block „Grundsatz + Person“ | „Wir haben es selbst ausprobiert.“ erscheint als Unterüberschrift (22 px Light); danach im CP auf H3 umstellen (siehe `docs/editor-styles.md`) |
| Eine unbekannte URL | 404-Seite erscheint |

- [ ] Im CP ein Paket öffnen: Feld „Paket-Farbe“ steht am Ende von „Übersicht“, zeigt „Automatisch (nach Position)“ und bietet Stufe 1 (hell), Stufe 2 (mittel) und Stufe 3 (dunkel) an. Nicht speichern, wenn nichts geändert werden soll.
- [ ] Im CP einen Case öffnen: Hero-Farbe zeigt die Option „Petrol“.
- [ ] Im CP einen Textblock öffnen: Werkzeugleiste mit „Absatz“, „Stile“, Fett, Kursiv, Link, Listen und (im Menü ⋮) Zitat; „Stile“ bietet Einleitung, Hinweis klein, Betonung Petrol, Betonung Koralle; der Text erscheint in Inter, Stile farbig bzw. größer. Keine Schriftgröße mehr. Nicht speichern.
- [ ] Im CP eine Seite öffnen, „+ Medien“ im Content Builder: „Logowand“ wird angeboten. Nicht anlegen und nicht speichern, solange die Kundin keine Logos geliefert hat. Der Ordner „Logos“ unter „Bilder“ entsteht erst beim ersten Upload.
- [ ] Einen Blog-Artikel mit eingebetteten Blöcken öffnen: Blöcke sind sichtbar. Nicht speichern, wenn nichts geändert werden soll.
- [ ] Browser-Konsole ohne Fehler, CSS und Schriften laden (keine 404 auf `/dist/assets/…`).

## 5. Rückweg, falls etwas schiefgeht

1. Vorherigen Code-Stand wieder ausrollen.
2. DB aus dem Backup von Schritt 1 wiederherstellen:
   ```bash
   php craft db/restore storage/backups/<datei>.sql
   ```
3. `php craft clear-caches/all`.

Inhalte, die zwischen Backup und Rückweg auf der Demo gepflegt wurden, gehen dabei verloren. Den Rückweg deshalb nur direkt nach dem Deploy nutzen.
