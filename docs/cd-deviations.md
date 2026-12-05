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

**Umsetzung:** Am 04.12.2026 zunächst wie im CD-Beispiel umgesetzt (Subline 28 px, 64 px Abstand). **Seit 05.12.2026 kein Typo-Dekor mehr in den Heros:** Der Text unter dem Statement auf Startseite und Angebot ist ein mehrzeiliger Lead, keine Subline. Er steht im Token `lead` (20/30 Light) mit 40 px Abstand. Das Typo-Dekor bleibt für echte Kapitelöffner und Formate mit kurzer Subline, das Verhältnis 1,85 : 1 dafür weiter mit der Kundin zu klären.


## Heros (Teil 2): bewusste Abweichungen und offene Punkte

Die Heros laufen über die gemeinsame Komponente `templates/_components/hero.twig`. Bühne, Paket-Kapitelfläche und Satz-Akzent folgen dem CD; Startseite und Angebot setzen Statement und Lead (siehe „Typo-Dekor“). Bestehende Radien, Kacheln und Serif-Elemente sind geblieben.

| Stelle | CD-Regel | Umsetzung | Status |
|---|---|---|---|
| Paket-Hero: große Ziffer | höchstens ein Serif-Element pro Ansicht | Ziffer in Inter Light im Stil von `kennzahl` (96 px, mobil 64 px), `aria-hidden`. Serif bleibt nur der Claim. | gelöst (Entscheidung 05.12.2026) |
| `packageAccent` | Paketfarbe | Seit Teil 4 nur Petrol-Stufen: Automatisch (nach Position), Petrol hell, Petrol, Petrol tief (Werte `light`, `base`, `deep`). Die frühere Auswahl Petrol/Stein/Koralle entfällt. | CD-konform (05.12.2026) |
| Satz-Akzent in Petrol und Koralle | Petrol ab 40 px in #5F9AA4, Koralle ab 32 px in #D48873 | Akzent-Textfarben über `--hero-accent`: Petrol → `petrol-ink` #37707A, Koralle → `coral-deep` #9C5240. Beide erreichen auf allen hellen Gründen über 4,5 : 1, deshalb ohne Mindestgröße. Flächenfarben bleiben unverändert. | bewusste Abweichung für Barrierefreiheit (Entscheidung 05.12.2026) |
| Satz-Akzent in Pflaume und Stein | Pflaume ab 24 px, Stein nur auf Navy | Pflaume nach CD (h1 ist auch mobil 36 px). Stein fällt im Hero immer auf die Satzfarbe zurück. | nach CD |
| Satz-Akzent in Gold | Gold als Akzentfarbe ab 40 px in #B48A3C | Gold ist als Satz-Akzent nicht vorgesehen. Gold bleibt den Ergebnis-Elementen vorbehalten (CD: „Gold markiert ausschließlich das Ergebnis“). Die Hero-Akzentlogik kennt kein Gold. Hinweis: Die `*…*`-Hervorhebung in Inhaltsblöcken außerhalb der Heros (`_partials/redesign/highlight.twig`) nutzt als Standard weiterhin Gold. Im aktuellen Inhalt kommt das nicht vor. | bewusst (Entscheidung 05.12.2026) |
| Reflow unter 360 px (WCAG 1.4.10) | – | Unter 360 px Silbentrennung und Umbruch langer Wörter im ganzen Text, 16 statt 24 px seitlicher Seitenrand, 16 px seitlicher Innenabstand der Hero-Bühne, kleine Buttons dürfen umbrechen. Schriftgrößen bleiben bei den Tokens. Kein Überlauf auf allen 14 Seiten bei 320 px. | umgesetzt (05.12.2026) |
| Paketflächen (Origo, Compass, Nexus) | Unterscheiden über Abstufung | ~~Drei Bedeutungsfarben (Petrol, Stein, Koralle)~~ entfällt. Jetzt CD-konform als Stufen einer Farbe, siehe „Pakete als Abstufung (Teil 4)“. | CD-konform (05.12.2026) |
| Kapitel-Ring im Paket-Hero | Kapitel-Ring oben rechts an Kapitelstarts | Entfällt. Die Paketnummer steht bereits groß als Ziffer und im Kicker („Paket 2“). | bewusst weggelassen (Entscheidung 05.12.2026) |
| Start-Hero, erster Bildschirm | Bühne 48 px | Statement mit Lead (`lead`, 40 px Abstand) statt Typo-Dekor-Subline, Navy-Karte 360 statt 380 px mit Listentext `small`, Abstand Header → Bühne 32 statt 48 px (alle Heros). Bühnenhöhe 646 px ab 1200 px Breite; Buttons nebeneinander, Unterkante bei 782 px (1440×800 und 1728×837 im ersten Bildschirm). | umgesetzt (Entscheidung 05.12.2026) |
| Satz-Akzent allgemein | Akzent über `*…*` in der Überschrift | In keiner Hero-Überschrift ist bisher ein Akzent markiert. Auf Startseite und Angebot (Serif-Statement) werden `*` ohne Farbe entfernt. | redaktionell |
| Kennzahl-Kacheln Cases-Übersicht | Kennzahl 56 px | Werte über 5 Zeichen („0 → 350“) stehen in h2-Größe (40 px), damit sie in der Viertel-Spalte einzeilig bleiben. Bei 375 px bricht „0 → 350“ weiterhin um, wie vorher. | bewusst |
| Porträt Warum Platypus | Bilder rechtwinklig, 4:5 | 4:5, 440 px statt 380 px, Radius 48 px bleibt (Prototyp-Element). | bewusst (Entscheidung 04.12.2026) |
| Bühnen-Innenabstand | 48 px, Mobile 32 px | Alle Heros einheitlich 48 px, mobil 32 px oben/unten und 24 px seitlich. Vorher 40–64 px je Hero. | nach CD |

**Kontrast der Akzent-Textfarben** (WCAG, gemessen 05.12.2026):

| Akzent | auf Bühne #ECECEC | auf Grund #F7F7F7 | auf Weiß |
|---|---|---|---|
| Petrol → `petrol-ink` #37707A | 4,73 : 1 | 5,21 : 1 | 5,58 : 1 |
| Koralle → `coral-deep` #9C5240 | 4,81 : 1 | 5,31 : 1 | 5,68 : 1 |
| Pflaume #8B667C | 4,14 : 1 | 4,57 : 1 | 4,90 : 1 |

Der Akzent steht nur in h1 und h2, also in großer Schrift. Dort verlangt WCAG AA 3 : 1. Petrol, Koralle und Pflaume erfüllen das überall. Gold wäre als Akzent nur auf Weiß über 3 : 1 gekommen (2,68 auf der Bühne) und ist als Akzent entfallen.


## Bereichsanker (Teil 3): Bereich = Farbe

Jeder Bereich hat im ersten Bildschirm einen eigenen visuellen Anker. Die Farben folgen den CD-Bedeutungsfarben (Kap. 03): Petrol = gemessen, Pflaume = bewertet. Alle Flächen kommen über `--hero-surface` aus den `@theme`-Tokens (Entscheidung 05.12.2026).

| Bereich | Anker | Umsetzung |
|---|---|---|
| Start | Graue Bühne, Navy-Karte | unverändert |
| Angebot | Prozesslandkarte neben dem Statement, 480 px breit und zur Höhe des Statements zentriert (unter 1101 px unter dem Lead) | `_components/hero/processMap.twig`, gezeichnet im Maßstab 1 : 1: Titel in `small` (16 px), Nummern in `label` (14 px), Linie 6 px, Formen etwa 1,7-mal so groß wie im ersten Entwurf. Die Beschriftungen stehen abwechselnd über und unter der Linie, „Ergebnis und Übergabe“ zweizeilig. Formen: Kreis = Auftakt, Quadrat = Input der Kundin, Sechseck = Analyse, Raute in Gold = Entscheidung, Dokument = Report (Doppelring = Workshop vorhanden, ohne Station). Linie je Phase in petrol, petrol-deep, petrol-ink. Gold nur an der Entscheidung. Stationen aus dem Block „Projektablauf“ derselben Seite, Form nach Position. Text und „Zu den Paketen“ stehen unter der Bühne, bündig zur Textkante. |
| Pakete | Paketfläche in der Petrol-Stufe des Pakets, große Ziffer | Teil 4 |
| Cases | Bühne in Stein-Hell #EFE9E0, kein Satz-Akzent | `hero--section-cases`; Petrol ist seit Teil 4 dem Angebot vorbehalten |
| Case-Detail | Case-Farbe (`heroColor`) | unverändert |
| News | Offener Kopf ohne Bühne, neuester Beitrag als Aufmacher | Aufmacher nur auf Seite 1 und pro Filter; die Liste lässt ihn aus, die Zählung läuft ab „Beitrag 2“ weiter; eine leere Liste entfällt. SVG-Grafiken stehen vollständig auf der Themenfläche, Fotos füllen das Feld. |
| Warum Platypus | Bühne in Pflaume-Spur #EAE3E7 (`plum-mist`) | `hero--section-profile` |

**Kopplung an den Blocktyp:** Die Flächenfarbe hängt am Hero-Block, nicht an der Seite: `statHero` setzt immer Petrol, `profileHero` immer Pflaume. Wird einer dieser Blöcke später auf einer anderen Seite eingesetzt, bekommt er dort dieselbe Fläche (abgestimmt 05.12.2026).

**Kontraste:** Auf beiden Flächen bestehen alle Texte ohne Ausnahme.

| Fläche | ink | ink-muted (Eyebrow, Rolle) | Akzent |
|---|---|---|---|
| Stein-Hell #EFE9E0 (Cases) | 13,26 : 1 | 5,09 : 1 | kein Akzent |
| Pflaume-Spur #EAE3E7 | 12,67 : 1 | 4,86 : 1 | Pflaume 3,88 : 1 (nur h1, große Schrift, Ziel 3 : 1) |

**Abgrenzung (Cases):** Stein-Hell hebt sich mit 1,13 : 1 vom Seitengrund ab. Die Stein-Spur #F9F6F2 liegt mit 1,006 : 1 praktisch auf dem Seitengrund und wurde deshalb nicht genommen (Screenshot-Vergleich 05.12.2026). Die Kacheln grenzen sich ab: Petrol 1,53 : 1, Koralle hell 1,27 : 1, Weiß 1,21 : 1. **Offen:** Die Petrol-Kachel der Cases ist noch Petrol, obwohl Petrol dem Angebot vorbehalten sein soll.

**Prozesslandkarte, Barrierefreiheit:** Ab 720 px ist das SVG `role="img"` mit der Überschrift des Projektablaufs als Titel; die Stationen stehen zusätzlich als `<ol>` für Screenreader. Unter 720 px ist dieselbe Liste sichtbar, mit denselben Formen an einer senkrechten Linie. Die Phasenfarben der Linie tragen keine Information, die nicht auch im Text steht. Für sie gilt deshalb kein Mindestkontrast (petrol auf der Bühne 1,56 : 1).

**Doppelung auf der Angebotsseite:** Die fünf Schritte stehen im Hero als Linie mit Formen und weiter unten im Block „Projektablauf“ als nummerierte Textkacheln mit Beschreibung. Die Darstellungen unterscheiden sich bereits, ein Umbau des Blocks ist nicht nötig.


## Pakete als Abstufung einer Farbe (Teil 4)

**CD-Regel:** Kategorien derselben Bedeutung werden über die Stufen einer Farbe unterschieden, nie über zusätzliche Buntfarben. Die Kundin hat sich ausdrücklich darauf bezogen. Die Drei-Farben-Lösung aus Teil 2 (Petrol, Stein, Koralle) entfällt. Die Pakete sind jetzt CD-konform (Entscheidung 05.12.2026).

**Prinzip „Baustein = Stufe“:** Ergebnis 1 Klarheit = Petrol-Hell #D6E5E8, Ergebnis 2 Leitplanken = Petrol #A3C5CB, Ergebnis 3 Roadmap = Petrol-Tief #5F9AA4. Jedes Paket hat die Stufe seines neuesten Bausteins: Origo hell, Compass Petrol, Nexus tief.

**Zentrale Zuordnung:** In `src/css/app.css` stehen die Tokens `--color-step-1`, `--color-step-2` und `--color-step-3` sowie `--color-step-edge` (Kontur, Petrol-Tief). Alle Paketgrafiken nutzen nur diese Tokens: Hero (`hero--package-light|base|deep`), Chips, Paketübersicht, Paketkarten und die Paket-Teaser auf der Startseite.

| Stelle | Umsetzung |
|---|---|
| Paket-Heros | Fläche in der Stufe des Pakets, alle Texte in ink |
| Chips „Mit Platypus“ | Baustein n in Stufe n mit Kontur in Petrol-Tief. Sie liegen auf der weißen Karte, nicht auf der Fläche; Chip und Fläche stoßen also nie aneinander. |
| „Was Sie mit Platypus bekommen“, Spalten | Kopf (Ergebnis n, Titel, Unterzeile) vollflächig in Stufe n, Text in ink. Listen darunter in Petrol-Spur #EEF5F6 (ink 14,49 : 1). „Danach“ bleibt gestrichelt ohne Fläche. |
| „Was Sie mit Platypus bekommen“, Paketbalken | Ein durchgehender Balken je Paket in **einer** Farbe: der Stufe des Pakets (Origo step-1, Compass step-2, Nexus step-3), Beschriftung in ink. Länge, Gold-Übergabepunkt und der gestrichelte Teil „übernimmt Ihr Team“ wie vor Teil 4. Legende (drei Stufen-Kästchen) bleibt. (Segmente je Baustein verworfen, 05.12.2026.) |
| Mobil (unter 1101 px) | Statt seitlich zu scrollen stehen die Spalten als Karten untereinander, Kopf-Fläche bleibt. Darunter je Paket ein Balken aus vier gleich breiten Feldern: ein einfarbiger Balken in der Stufe des Pakets über die enthaltenen Bausteine, der Rest gestrichelt; der Umfang als Text darunter. |
| Paketkarten | Fortschrittsstriche in den Stufen 1–3, offene Striche nur als Kontur |

**Kontraste auf den Stufen:**

| Stufe | ink | ink-muted | Navy-Button (Fläche) |
|---|---|---|---|
| Petrol-Hell #D6E5E8 | 12,36 : 1 | 4,74 : 1 | 7,91 : 1 |
| Petrol #A3C5CB | 8,69 : 1 | 3,33 : 1 (zu wenig) | 5,56 : 1 |
| Petrol-Tief #5F9AA4 | 5,06 : 1 | 1,94 : 1 (zu wenig) | 3,24 : 1 |

ink-muted erreicht auf Petrol und Petrol-Tief kein AA. Auf allen Stufen-Flächen steht deshalb ink (Paket-Hero, Spaltenköpfe). Der Navy-Button erfüllt auf Petrol-Tief die 3 : 1 für Bedienelemente.

**Regel für alle Stufen-Flächen** (Spaltenköpfe, Paketbalken, Chips, Paket-Heros): jeder Text in ink, kein ink-muted, kein Weiß, keine Opacity. Gemessen am 05.12.2026 per `getComputedStyle` (Vordergrund gegen den tatsächlichen Hintergrund), 113 Texte auf Startseite, Angebot und den drei Paketseiten bei 1440 und 375 px: alle ink, Opacity 1, kleinster Wert 5,06 : 1 (Petrol-Tief), also über 4,5 : 1. Dass „Roadmap“ im Spaltenkopf hell wirkt, liegt am Schnitt Inter Light (300) auf dem Mittelton, nicht an der Farbe.

**Feld `packageAccent`:** Optionen Automatisch (nach Position), Petrol hell, Petrol, Petrol tief. Das Feld war noch nicht ausgerollt. Migration und Project Config sind deshalb neu erzeugt, mit derselben Feld- und Layout-UID. Demo-Ablauf erneut lokal getestet: Elemente, Element-Sites, Einträge und Queue unverändert, nur das Paket-Layout bekommt das Feld.


### Redaktionshinweise

- **Hero-Farbe „Petrol“ auf Case-Detailseiten** bleibt wählbar (Entscheidung 05.12.2026). Sie entspricht optisch der Fläche des Pakets Compass (Petrol #A3C5CB).
- **Petrol-Kachel in den Cases-Kennzahlen** bleibt (Kennzahl = gemessen, Entscheidung 05.12.2026).
- **Band „So läuft Ihr Projekt ab.“ auf `/angebot`** (Block processSteps) ist seit Beginn des Branches Petrol #A3C5CB, die CORE.Intelligence-Grafik darüber beige #F0EDE6. Beide sind durch Teil 3 und 4 unverändert (geprüft 05.12.2026 an Ganzseiten-Screenshots: Branch-Beginn, vor Teil 3, heute).


### Step 3 in Navy (Nachtrag 05.12.2026)

Dunkler Text auf Petrol-Tief war mit 5,06 : 1 zwar AA, aber kaum lesbar. **Step 3 ist jetzt Navy #293D7C (Marke)** mit weißem Text. Bewusste Abweichung von „Abstufung einer Farbe“ zugunsten der Lesbarkeit: Stufe 1 und 2 bleiben Petrol-Hell und Petrol, die dritte Stufe ist die Markenfarbe.

**Zentral:** `.step-1`, `.step-2`, `.step-3` in `src/css/app.css` setzen Fläche, Textfarbe (`--color-on-step-n`: ink, ink, Weiß) und Kontur in einem. Templates setzen daneben keine Text- oder Konturfarbe. Auf Navy-Flächen wird der Fokusring weiß statt gold (10,23 : 1).

| Stelle auf Step 3 | Umsetzung |
|---|---|
| Nexus-Hero | Fläche Navy; Ziffer, Kicker, Titel, Claim, Fließtext weiß; Button invers (neue Variante `inverse`: weiß mit Navy-Text) |
| Chip „Roadmap · Mit Platypus“ | Navy mit weißem Text, auf der weißen Karte |
| Spaltenkopf Ergebnis 3 | Navy, Label/Titel/Unterzeile weiß |
| Nexus-Balken | Navy, Beschriftung weiß. Gold-Übergabepunkt bleibt weiß mit ink-Kontur; ausgewählt Gold auf Navy 4,64 : 1, auf der weißen Hälfte trägt die ink-Kontur |
| Paketkarte Nexus, Startseiten-Teaser | Strich 3 bzw. Oberkante in Navy |

**Messung** (getComputedStyle, Vordergrund gegen tatsächlichen Hintergrund, Startseite, Angebot und drei Paketseiten, 1440 und 375 px): 75 Texte auf Stufen-Flächen. Step 3: alle Weiß auf Navy, 10,23 : 1. Step 1: ink, mindestens 12,36 : 1. Step 2: ink, mindestens 8,69 : 1. Kein ink-muted, keine Opacity.

**Offen:** Die Option von `packageAccent` heißt noch „Petrol tief“, ergibt aber Navy. Eine Umbenennung des Labels (z. B. „Navy“) bräuchte eine Änderung an Migration und Project Config; noch nicht umgesetzt.
