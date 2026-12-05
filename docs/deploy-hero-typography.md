# Deploy-Checkliste: Typografie (Teil 1) und Heros (Teil 2) auf die Demo

Ziel: demo.platypus-marketing.de. Branch `feature/typography-hero-variants`.

Die Demo ist der Content-Master. **Keine lokale DB und keine lokalen Assets auf die Demo übertragen.** Das neue Feld kommt ausschließlich über Project Config und Migration (`craft up`).

## Was der Deploy ändert

- **Templates, CSS, Build (`web/dist`):** CD-v1.1-Schriftgrößen, gemeinsame Hero-Komponente, Hero-Varianten, Reflow unter 360 px. Teil 3: Bereichsflächen (Cases, Warum Platypus), Prozesslandkarte im Angebot, News-Aufmacher. Teil 3 braucht keine Datenbank- oder Project-Config-Änderung.
- **Project Config:**
  - Neues Feld `packageAccent` („Paket-Farbe“, Dropdown: Automatisch, Petrol hell, Petrol, Petrol tief). UID `6f5c2588-63bb-415e-936a-91d5e7c08694`.
  - Das Feld wird an den Tab „Übersicht“ des Entry Types `package` angehängt (Layout-Element `7a84c682-6615-4f94-baff-0dc67e1f5e90`). Andere Entry Types bleiben unberührt.
  - Option `petrol` des Felds `heroColor` heißt „Petrol“ statt „Petrol dunkel“. Der gespeicherte Wert `petrol` bleibt.
- **Migration** `m261204_233057_add_package_accent_field`: Sie legt dasselbe an, falls die Project Config es nicht schon getan hat. Weil `craft up` die Project Config zuerst einspielt, überspringt sie sich auf der Demo.
- **Inhalte: keine Änderung.** Lokal getestet am 05.12.2026 auf dem importierten Demo-Stand vom 04.12.:
  - `dateUpdated` aller 1786 Elemente und Element-Sites ist vorher und nachher gleich.
  - Die Queue bleibt leer, es werden also keine Einträge neu gespeichert.
  - Von 75 Field Layouts ändert sich nur das von `package`, und zwar nur um das eine neue Element.
- **Sichtbare Folge im CP:** Pakete haben ein neues Feld „Paket-Farbe“, Standard „Automatisch“. Case-Seiten mit Hero-Farbe Petrol zeigen jetzt helles CD-Petrol mit dunkler Schrift.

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
- [ ] Keine neuen Composer- oder npm-Abhängigkeiten. `composer install` ist nur nötig, wenn der Deploy-Ablauf es ohnehin ausführt.
- [ ] Vor `craft up` prüfen, was eingespielt wird:
  ```bash
  php craft project-config/diff
  ```
  Erwartet: nur das neue Feld `packageAccent`, das neue Element im Layout von `package` und das Label der `heroColor`-Option. Steht dort mehr, abbrechen.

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
| Startseite `/` | Statement in Serif, darunter der Lead (20 px Light) mit Abstand; Navy-Karte rechts; Buttons bei 1440×800 ohne Scrollen sichtbar; Topbar einzeilig |
| Angebot `/angebot` | „Was Sie mit Platypus bekommen“: Spaltenköpfe in drei Petrol-Stufen, Paketbalken in denselben Stufen darunter; mobil Spalten untereinander. Statement „Zahlen, Daten & Erfahrung.“ mit Lead darunter; rechts die Prozesslandkarte (fünf Formen auf einer Linie, nur die Raute in Gold); Text und „Zu den Paketen“ unter der Bühne. Bei 375 px: Stationen als senkrechte Liste |
| Origo, Compass, Nexus `/angebot/…` | Fläche in Petrol-Hell, Petrol und Petrol-Tief; große Ziffer 01/02/03 in Inter Light; Chips „Mit Platypus“ je Baustein in dessen Petrol-Stufe |
| Cases `/cases` | Bühne in hellem Stein, kein farbiger Satz-Akzent; vier Kennzahl-Kacheln über die volle Breite unter der Überschrift |
| Case mit Hero-Farbe Petrol („Wenn die Kanzlei besser ist als ihr Ruf“) | Helles Petrol mit dunkler Schrift |
| Ein Case mit Navy oder Pflaume | Weiße Schrift wie bisher |
| Warum Platypus `/warum-platypus` | Bühne in Pflaume-Spur; Porträt größer, 4:5, gerundet; Text daneben (ab ca. 1120 px) |
| News `/blog` und ein Artikel | Neuester Beitrag als großer Aufmacher unter den Filtern, nicht noch einmal in der Liste; mit Filter der neueste Beitrag des Themas; Schriftgrößen größer, nichts läuft über |
| Eine unbekannte URL | 404-Seite erscheint |

- [ ] Im CP ein Paket öffnen: Feld „Paket-Farbe“ steht am Ende von „Übersicht“ und zeigt „Automatisch (nach Position)“. Nicht speichern, wenn nichts geändert werden soll.
- [ ] Im CP einen Case öffnen: Hero-Farbe zeigt die Option „Petrol“.
- [ ] Browser-Konsole ohne Fehler, CSS und Schriften laden (keine 404 auf `/dist/assets/…`).

## 5. Rückweg, falls etwas schiefgeht

1. Vorherigen Code-Stand wieder ausrollen.
2. DB aus dem Backup von Schritt 1 wiederherstellen:
   ```bash
   php craft db/restore storage/backups/<datei>.sql
   ```
3. `php craft clear-caches/all`.

Inhalte, die zwischen Backup und Rückweg auf der Demo gepflegt wurden, gehen dabei verloren. Den Rückweg deshalb nur direkt nach dem Deploy nutzen.
