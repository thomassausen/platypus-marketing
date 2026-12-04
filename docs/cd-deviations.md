# Abweichungen vom Corporate Design v1.1

Die Website setzt 1:1 den HTML-Prototyp um, den die Kundin auf Basis von CD v1.0 erstellt und abgenommen hat. Mit `feature/typography-hero-variants` werden nur die Feedback-Punkte (Schriftgrößen, Heros) CD-v1.1-konform gelöst.

Die folgenden Abweichungen vom CD v1.1 sind **bewusst nicht umgesetzt**. Sie dienen als Grundlage für eine spätere Abstimmung mit der Kundin.

- Quelle: `Platypus_Corporate_Design-v1.1.html` (Version 1.1, November 2026). Kapitelnummern wie im CD.
- Stellen: Zeilenangaben beziehen sich auf den Stand bei Branch-Start (`f8e4210`).
- Aufwand: grob geschätzt, ohne Abstimmung und Abnahme.

## 1. Serif außerhalb von Statement und Zitat

**CD-Regel (Kap. 04):**
- Die Auszeichnungsschrift setzt ausschließlich Statements, Zitate und Kapitelöffner, höchstens ein Element pro Ansicht.
- Headlines, Kennzahlen und Lead stehen in Inter Light 300.

| Stelle | Element | Heute |
|---|---|---|
| `templates/cases/_entry.twig:55` | h1 Case-Titel | Serif |
| `templates/cases/_entry.twig:97` | Einleitung (`intro`) | Serif |
| `templates/cases/_entry.twig:164` | h2 Abschnitt (Band-Variante) | Serif |
| `templates/cases/_entry.twig:237` | Schlusszeile (`endHeading`) | Serif |
| `templates/blog/_entry.twig:73` | h1 Artikel-Titel | Serif |
| `templates/_partials/entry/profileHero.twig:34` | Lead unter dem Namen | Serif |
| `templates/packages/_entry.twig:39` | Claim im Paket-Hero (`heroClaim`) | Serif |
| `templates/_partials/entry/caseList.twig:35` | h3 hervorgehobener Case | Serif |
| `templates/_partials/entry/contrastTiles.twig:28` | Kacheltext | Serif |
| `templates/_partials/entry/statementCards.twig:37` | Kartentext | Serif |
| `templates/_partials/entry/articleTakeaway.twig:11` | Kernaussage im Artikel (Fließtextgröße) | Serif |
| `src/css/app.css` (`.article-lead … ::first-letter`) | Initial im Artikel-Lead | Serif, im CD nicht vorgesehen |
| `templates/404.twig:20` | große „404“ | Serif, dekorativ |

**Zusätzlich gilt: höchstens ein Serif-Element pro Ansicht.**
- `cases/_entry.twig` enthält bis zu sechs Serif-Elemente: Titel, Einleitung, Abschnitts-h2, Anführungszeichen mit Zitat, Schlusszeile.
- Auf der Startseite und bei Artikeln treffen Statement-Blöcke, Zitate und Serif-Titel teils in einer Bildschirmhöhe zusammen.

**CD-konform sind:**
- Statements: `hero.twig:20`, `introHero.twig:17`, `statementText.twig:13`, `principlePerson.twig:24`, `404.twig:24`.
- Zitate: `quote.twig:18`, `textQuote.twig:20`, `cases/_entry.twig:218–220`, `blog/_entry.twig:114–116`.

**Aufwand:** ca. 2–3 h für die Umstellung auf Inter (Klassen tauschen, Abstände prüfen) plus Durchsicht aller Seiten pro Ansicht.

## 2. Radien und Flächen

**CD-Regel (Kap. 05):**
- Flächen (Bühne, Karte, Bild, Header) sind rechtwinklig.
- Informationstragende Elemente (Button, Tag, Säule, Kennzahl-Punkt, Navigation) erhalten r = 0,087 × kürzere Seite, mindestens 2 px.
- Nie eine gerundete Fläche in einer gerundeten Fläche.

| Stelle | Element | Heute | CD |
|---|---|---|---|
| `templates/_partials/entry/hero.twig:45` | Navy-Kasten im Start-Hero (Karte) | `rounded-[24px]` | rechtwinklig |
| `templates/_partials/entry/statHero.twig:10–13` | Kennzahl-Kacheln | je eine Ecke 24 px, Rest 4 px | Signet-Ratio, ca. 10 px je Kachel, alle Ecken gleich |
| `templates/cases/_entry.twig:61` | Kernergebnis-Karte auf farbiger Fläche | `rounded-[24px]` | rechtwinklig |
| `templates/_partials/entry/profileHero.twig:20` | Porträt | `rounded-[48px]` | rechtwinklig, 4:5 |
| `templates/_partials/entry/methodTeaser.twig:13` | Bild bzw. Video | `rounded-[24px]` | rechtwinklig |
| `templates/cases/_entry.twig:75`, `:82` | Vorher-/Nachher-Karten | `rounded-[4px]` | rechtwinklig |
| `templates/_partials/entry/articleCompare.twig:9`, `:18` | Vorher-/Nachher-Karten im Artikel | `rounded-[4px]` | rechtwinklig |
| `templates/packages/_entry.twig:143` | gestrichelte Karte „Danach“ | `rounded-[4px]` | rechtwinklig |
| `templates/header.twig:84` | Dropdown-Fläche Mega-Menü | `rounded-[4px]` | rechtwinklig (Grenzfall: Navigationsfläche) |
| `templates/_partials/entry/packageOverview.twig:81`, `:86` | Stufen-Chips, 64 px hoch | `rounded-[4px]` | 6 px |
| `templates/_partials/entry/packageOverview.twig:106` | Balken, 6 px hoch | `rounded-[1px]` | mindestens 2 px |

Buttons (48 px → 4 px), Tags (28 px → 2 px), Navigation und Pagination (44 px → 4 px) sowie alle Kreise entsprechen bereits dem CD.

**Widerspruch im CD selbst:** Die Tabelle in Kap. 05 rechnet für Buttons 4 px, das CSS des CD-Dokuments setzt 12 px. Maßgeblich ist hier die Tabelle.

**Aufwand:** ca. 1–2 h. Optisch spürbar sind vor allem der Navy-Kasten im Start-Hero, das Porträt und die Kennzahl-Kacheln.

## 3. Gold-Häufigkeit

**CD-Regel (Kap. 03):**
- Gold markiert ausschließlich das Ergebnis, höchstens einmal pro Ansicht.
- Signal-Anteil 1–5 %, genau eine Stelle.

Gold wird gesetzt in:

| Stelle | Verwendung |
|---|---|
| `templates/_partials/redesign/highlight.twig` | Standardfarbe der `*…*`-Hervorhebung |
| `templates/_partials/theme-macros.twig` | Farbsets: Hervorhebung, Häkchen, Aufzählungspunkte, Akzentrahmen; Set „orange“ mit Gold-Fläche |
| `templates/_partials/entry/processSteps.twig:29` | Badge eines Prozessschritts |
| `templates/_partials/entry/packageOverview.twig:37` | Legendenpunkt „Übergabe“ |
| `templates/_partials/entry/principlePerson.twig:21` | Kicker in Gold (20 px, Bold, Versal) |
| `templates/cases/_entry.twig:83` | Legendenpunkt „Nachher“ |
| `templates/packages/_entry.twig:89` | Tag „Ihr Ergebnis“ (CD-konform: Ergebnis) |
| `templates/_partials/redesign/button.twig` | Gold-Button (genutzt nur in `404.twig`) |
| `src/css/app.css` (`:focus-visible`) | Fokusring, siehe Punkt 5 |

**Häufigkeit pro Ansicht** (gemessen am 04.12.2026 auf dem Demo-Stand, 375 und 1280 px breit, je 900 px Bildschirmhöhe; gezählt werden Gold-Flächen, -Schrift und -Rahmen):

| Seite | Gold gesamt | Mehr als einmal in einer Ansicht |
|---|---|---|
| 404 | 2 | ja: große „404“ in Gold und der Gold-Button „Zur Startseite“ |
| Angebot | 2 | nein, die beiden Stellen liegen weit auseinander |
| Origo, Compass, Nexus | je 1 | nein |
| die vier Case-Seiten | je 1 | nein |
| Startseite, Cases, Warum Platypus, News, Artikel | 0 | nein |

Gold-Stellen, die erst durch Inhalte entstehen (Themenfarbe „Gold“, `*…*`-Hervorhebung mit Standardfarbe), kamen im aktuellen Inhalt nicht vor.

**Aufwand:** ca. 15 min für die 404-Seite (eine der beiden Stellen in Navy oder Weiß). Weitere Korrekturen braucht es nur, wenn Inhalte Gold-Themen oder Gold-Hervorhebungen nutzen.

## 4. Farbanzahl in den statHero-Kacheln

**CD-Regel (Kap. 03):**
- Höchstens drei Farben pro Objekt: Navy, **eine** Bedeutungsfarbe in ihren Abstufungen, Gold für das Ergebnis.
- Bedeutungsfarben treffen nur aufeinander, wenn verschiedene Arten von Wissen verglichen werden.
- Kategorien derselben Bedeutung werden über Abstufungen getrennt, nicht über weitere Buntfarben.

**Stelle:** `templates/_partials/entry/statHero.twig:9–14` (Cases-Übersicht)

**Heute:** vier Kacheln in Navy, Petrol, Koralle hell und Weiß. Das sind zwei Bedeutungsfarben (Petrol = gemessen, Koralle = befragt) ohne inhaltlichen Vergleich zweier Wissensarten. Dazu kommen die unterschiedlichen Eckradien aus Punkt 2.

**CD-konform wäre:** Navy plus die Abstufungen einer Bedeutungsfarbe, zum Beispiel Petrol tief, Basis, hell. Alternativ die Darstellung „Kennzahl an der Messlinie“ aus Kap. 06.

**Aufwand:** ca. 1 h (Farbtabelle im Template tauschen, Kontrast prüfen).

## 5. Fokusring

**CD-Regel:** Laut Farbvariablen ist der Fokus auf hellem Grund Navy (`--fokus: #293d7c`), im Navy-Theme Gold (`--fokus: #d3a85c`).

**Stelle:** `src/css/app.css`, `:focus-visible` im `@layer base`

**Heute:** überall ein goldener Ring (3 px) mit dunklem Innenring (2 px, ink). Das ist eine Barrierefreiheits-Entscheidung vom 27.11.2026: Einer der beiden Ringe erreicht auf jedem Untergrund mindestens 3 : 1.

Gold erscheint dadurch bei Tastaturbedienung zusätzlich zur einen Gold-Stelle der Ansicht. Der Ring ist ein vorübergehender Zustand und keine gestaltete Fläche.

**CD-konform wäre:** Navy-Ring auf hellen Flächen, Gold-Ring auf Navy-Flächen. Dafür müssen die dunklen Bereiche (Footer, Navy-Karten, farbige Case-Köpfe) einzeln markiert werden.

**Aufwand:** ca. 1–2 h inklusive Tastaturtest auf allen Flächenarten.

## Weitere Abweichungen (Farbtokens)

| Token | Wert | CD |
|---|---|---|
| `--color-coral-deep` | #9C5240 | CD Koralle tief ist #B0614C. Abgedunkelt für WCAG AA (27.11.2026). |
| `--color-petrol-ink` | #37707A | keine CD-Farbe, Textfassung von Petrol für AA. Wird auch als Case-Farbe „Petrol“ verwendet. |
| `--color-plum-trace`, `--color-sand`, `--color-beige`, `--color-ink-soft`, `--color-slate`, `--color-gold-hover` | – | keine Entsprechung im CD |
| zweiter `@theme`-Block mit `--color-brand-*` | – | Altbestand, keine Entsprechung im CD |

## Typografie: Stellen ohne passenden Token (Stand nach Teil 1)

Die Schriftgrößen folgen seit `feature/typography-hero-variants` den Tokens aus CD v1.1, Kap. 04 (`text-statement-xl` … `text-label-s`, Mobile-Stufe ≤ 720 px). Die Schriftfamilie bleibt je Stelle wie im Prototyp. Folgende Stellen lassen sich keinem Token zuordnen und behalten ihre bisherigen Werte:

| Stelle | Heute | Grund | Entscheidung |
|---|---|---|---|
| `templates/cases/_entry.twig` (`entry.intro`) | Serif 22–26 px | kein Token, Prototyp-Element: Serif kleiner als `zitat` (32 px) | bleibt (04.12.2026) |
| `templates/_partials/entry/profileHero.twig` (`entry.lead`) | Serif 23–28 px | kein Token, Prototyp-Element | bleibt (04.12.2026) |
| `templates/_partials/entry/contrastTiles.twig` (Kacheltext) | Serif 21–26 px | kein Token, Prototyp-Element | bleibt (04.12.2026) |
| `templates/_partials/entry/statementCards.twig` (Kartentext) | Serif 26 px | kein Token, Prototyp-Element | bleibt (04.12.2026) |
| `templates/_partials/entry/articleTakeaway.twig` | Serif 26 px | kein Token, Prototyp-Element | bleibt (04.12.2026) |
| `templates/_partials/entry/principlePerson.twig` (Kicker) | 20 px Bold, Versal, Gold | kein Token, Prototyp-Element: Label-Stil, aber größer als `label` (14 px) | bleibt (04.12.2026) |
| `templates/header.twig` Topbar-Claim | 12 px | kein Token, Prototyp-Element. Mit 16 px passt die Topbar nicht in eine Zeile. | Claim erst ab 1440 px sichtbar, Text unverändert. Telefon und E-Mail stehen in `small` (16 px); die E-Mail-Adresse ist ab 640 px ausgeschrieben, darunter nur das Icon. Die Topbar ist von 320 bis 1920 px einzeilig (04.12.2026). |
| `templates/cases/_entry.twig` Abschnittsziffer | 72 px Light | kein Token, dekorativ (`aria-hidden`) | bleibt |
| `templates/404.twig` große „404“, Anführungszeichen „ in Case und Artikel | 80–260 px Serif | kein Token, dekorativ (`aria-hidden`) | bleibt |

**Weitere Abweichungen, bewusst entschieden:**

- **Kennzahlen mit Text:** Kennzahlen mit mehr als 5 Zeichen (z. B. „1 Funktion“, „0 → 350“) stehen in Case-Teasern in `h2` (40 px) statt `kennzahl` (56 px), sonst laufen sie aus den Karten. In der Case-Ergebnisliste galt diese Regel schon vorher (≤ 4 Zeichen → `kennzahl`, sonst `h3`).
- **Sperrung der Paketnamen:** In Paketübersicht, Paket-Teaser und Paket-Hero bleibt die Sperrung der Paketnamen (`tracking-[.04em]` bzw. `.06em`), abweichend vom Token-Tracking.
- **Rich Text (CKEditor):** Die Editor-Größen „Winzig“ und „Klein“ ergeben jetzt beide 16 px (`caption` bzw. `small`). „Groß“ wird `lead`, „Riesig“ wird `h3`.
- **Artikel:** Zwischenüberschriften h3 im Artikeltext stehen in `lead`-Größe (20 px Light), weil zwischen `lead` und `h3` (28 px) kein Token liegt.
- **Silbentrennung:** In schmalen Kacheln (Case-Schritte, nummerierte Kacheln, Profil-Kennzahlen, Spaltentitel der Methodengrafik) und im Statement von „Das Platypus-Prinzip“ ist `hyphens: auto` aktiv. Sonst laufen lange Komposita bei den neuen Größen aus dem Kasten.

## Offene Punkte zum CD

### Typo-Dekor: Größenverhältnis

**CD-Regel (Kap. 04):** Statement in der Auszeichnungsschrift, darunter mit 64 px Abstand die Subline in Inter Light, beide auf derselben Satzkante. Größenverhältnis ≈ 1,85 : 1.

**Widerspruch:** Das Beispiel im CD setzt `statement-xl` (80 px) über eine Subline von 28 px, also 2,86 : 1. Für 1,85 : 1 bräuchte es 80 zu 43 px oder 52 zu 28 px.

**Umsetzung (Entscheidung 04.12.2026):** wie im CD-Beispiel, `statement-xl` über einer Subline von 28 px Inter Light mit 64 px Abstand (Hero-Varianten Startseite und Angebot). Das Verhältnis 1,85 : 1 ist mit der Kundin zu klären.

