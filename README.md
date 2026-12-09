# Kildekartotek

Dit journalistiske netværk – et kildekartotek til journalister med alle data i én Excel-fil.

Udviklet af RH · version 1.0 (under udvikling, fase 1 af 7)

## Kom i gang

1. **Slå GitHub Pages til:** Settings → Pages → *Deploy from a branch* → vælg grenen og mappen `/ (root)`. Appen ligger så på `https://roberthendel-dk.github.io/kildekartotek/`.
2. **Åbn appen** og vælg, hvor kartoteket skal ligge:
   - **Dropbox** (anbefales til Mac + iPhone). Opret en Dropbox-app med adgangstypen *App folder*. Appen viser trin for trin, hvordan du gør, og hvilken omdirigeringsadresse du skal indsætte.
   - **Fil på denne computer** (Chrome og Edge).
   - **Upload og download** (Safari og Firefox).
3. Sæt flueben i **Fyld med demodata** for at prøve appen med fiktive kilder. Demodata fjernes igen under *Indstillinger → Demodata*.

## Filer

| Fil | Indhold |
|---|---|
| `index.html` | Hele appen. Intet byggetrin og ingen eksterne biblioteker. |
| `test.html` | Tests, der kører i browseren mod koden i `index.html`. |
| `robots.txt` | Beder søgemaskiner om ikke at indeksere siden. |
| `docs/` | Kravspecifikation, udviklingsprompt, beslutninger, datamodel, arkitektur, testplan og testrapport. |
| `mockups/` | Skitser fra fase 0. |
| `tests/fixtures/` | Testfiler. |

Siden er markeret med `noindex`, men det er ikke en adgangsbeskyttelse. Data ligger aldrig på GitHub, kun i din Excel-fil.
