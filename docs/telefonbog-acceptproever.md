# Telefonbog på iPhone · acceptprøver

Udføres på en fysisk iPhone med testkontakter. Skriv iOS-version, dato og resultat for hver prøve.

**iOS-version:** ______  **Dato:** ______  **Server:** `https://tools.roberthendel.dk/kildekort`

## Forberedelse

1. Læg serverfilerne på Simply.com (se `LAES-MIG.txt` i zip-filen).
2. Åbn kartoteket med demodata eller en testfil, ikke den rigtige fil.
3. Opret testkilden **Søren Ærø-Østergård** med to numre (mobil og arbejde) og en mail.
4. Opret testkilden **Testopkald Kildekartotek** med nummeret på en anden telefon, du har adgang til, som kun findes på dette ene kort.
5. Sæt telefonbogen op under *Indstillinger → Telefonbog på iPhone*, og tilføj kontoen på iPhone.

## Prøver

| # | Prøve | Godkendt når | Resultat |
|---|---|---|---|
| 1 | Tilføj kontoen | *Kildekartotek* vises særskilt under Kontakter → Lister, og standardkontoen (Indstillinger → Apps → Kontakter → Standardkonto) er uændret | |
| 2 | Find Søren Ærø-Østergård | Æ, ø og å vises rigtigt. Begge numre står på samme kort, og du kan ringe direkte fra kortet | |
| 3 | Ring fra testtelefonen | iPhone viser navnet *Testopkald Kildekartotek* | |
| 4 | Ændringer: opret en ny kilde, ret et nummer, læg en kilde i papirkurven, og gem | Alle tre ændringer slår igennem efter næste hentning (åbn Kontakter, og træk ned i listen) uden dubletter | |
| 5 | Skriv fra telefonen: forsøg at rette eller slette et kort i Kontakter | Ændringen afvises eller rulles tilbage. Kartotekets data er uændrede | |
| 6 | Råt kort og spærret kilde: hent et kort direkte (fx med `curl -u kildekartotek:<kode> https://tools.roberthendel.dk/kildekort/bog/kilder/<uid>.vcf`), og prøv adressen på en kilde i papirkurven | Kortet indeholder kun navn, numre, mails, organisation og stilling. Kilden i papirkurven giver 404 | |
| 7 | Afbryd: omdøb `kildekort/data/telefonbog.json` på serveren, og opdatér Kontakter | Kortene bliver på telefonen. Serveren svarer 503 og ikke med en tom bog. Omdøb filen tilbage bagefter | |
| 8 | Spær i kartoteket, og fjern derefter kontoen på iPhone | Efter spærring afvises nye opslag (401). Efter fjernelse er kontoens kort væk, og dine private kontakter er intakte | |

## Bemærkninger

iOS bestemmer selv, hvornår kontakter hentes. Åbn Kontakter, og træk ned i listen *Kildekartotek* for at hente med det samme.
