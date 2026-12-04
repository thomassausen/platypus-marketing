# Vorschlag: fließende Schriftgrößen zwischen Smartphone und Desktop

*Entwurf zur Abstimmung mit der Kundin. Nicht umgesetzt.*

## Ausgangslage

Die Website verwendet jetzt die Schriftgrößen aus dem Corporate Design v1.1 (Kapitel 04). Das CD kennt zwei Stufen:

- **Desktop:** zum Beispiel Überschrift h1 56 px, Statement 80 px
- **Smartphone, bis 720 px Breite:** zum Beispiel h1 36 px, Statement 48 px

Zwischen den Stufen springt die Größe. Ein Tablet mit 768 px Breite zeigt deshalb schon die volle Desktop-Größe, ein Gerät mit 720 px die kleine.

Fließtext, Lead, Labels und Bildunterschriften haben im CD nur eine Größe (Fließtext 18 px). Sie springen nicht.

## Vorschlag

Die großen Grade wachsen gleichmäßig mit der Bildschirmbreite: von der Smartphone-Stufe bei 375 px bis zur Desktop-Stufe bei 1280 px.

- An beiden Enden gelten genau die Werte aus dem CD.
- Nur dazwischen entstehen Zwischengrößen.
- Fließtext bleibt bei 18 px.

| Stil | 375 px (CD mobil) | 768 px | 1024 px | ab 1280 px (CD Desktop) |
|---|---|---|---|---|
| statement-xl | 48 | 62 | 71 | 80 |
| statement | 36 | 45 | 50 | 56 |
| h1 | 36 | 45 | 50 | 56 |
| h2 | 28 | 33 | 37 | 40 |
| h3 | 22 | 25 | 26 | 28 |
| kennzahl | 44 | 49 | 53 | 56 |

Angaben in px. Die Zeilenabstände wachsen im selben Verhältnis mit.

**Wirkung:**
- Auf Tablets wirken Überschriften weniger wuchtig.
- Lange Wörter in schmalen Spalten müssen seltener getrennt werden.
- Auf Smartphone und Desktop ändert sich nichts.

**Aufwand:** ca. 1 h. Die Werte stehen zentral an einer Stelle im Stylesheet, Templates und Inhalte bleiben unberührt.

## Nicht empfohlen: Fließtext auf dem Smartphone verkleinern

Denkbar wäre auch, den Fließtext auf dem Smartphone auf 16 px zu verkleinern und erst ab 1280 px auf 18 px zu bringen. Davon raten wir ab:

- Das CD sieht 18 px auf allen Geräten vor.
- Es würde genau den Kritikpunkt „Schrift zu klein“ auf dem Smartphone wieder aufmachen.

## Technischer Anhang

Werte für `src/css/app.css`: Sie ersetzen die Stufe `@media (width <= 45rem)` durch `clamp()` auf denselben Variablen.

```css
--type-statement-xl: clamp(3rem, 2.171rem + 3.536vw, 5rem);
--type-statement-xl-line-height: clamp(3rem, 2.171rem + 3.536vw, 5rem);
--type-statement: clamp(2.25rem, 1.732rem + 2.210vw, 3.5rem);
--type-statement-line-height: clamp(2.5rem, 1.982rem + 2.210vw, 3.75rem);
--type-h1: clamp(2.25rem, 1.732rem + 2.210vw, 3.5rem);
--type-h1-line-height: clamp(2.75rem, 2.232rem + 2.210vw, 4rem);
--type-h2: clamp(1.75rem, 1.439rem + 1.326vw, 2.5rem);
--type-h2-line-height: clamp(2.25rem, 1.939rem + 1.326vw, 3rem);
--type-h3: clamp(1.375rem, 1.220rem + 0.663vw, 1.75rem);
--type-h3-line-height: clamp(1.875rem, 1.720rem + 0.663vw, 2.25rem);
--type-kennzahl: clamp(2.75rem, 2.439rem + 1.326vw, 3.5rem);
--type-kennzahl-line-height: clamp(2.75rem, 2.439rem + 1.326vw, 3.5rem);
```
