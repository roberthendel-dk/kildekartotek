# Testrapport

## Fase 1 – Fundament (10.12.2026)

### Automatiske tests (`test.html`)

Kørt i Chromium (headless) under udviklingen: **18 af 18 bestået.**

| # | Test | Resultat |
|---|---|---|
| 1 | ULID har korrekt format og stigende rækkefølge | Bestået |
| 2 | Visningsnavn med flere mellemnavne, delvist navn og midlertidig betegnelse | Bestået |
| 3 | Telefonnumre normaliseres uanset mellemrum, bindestreger og landekode | Bestået |
| 4 | Excel-rundtur: alle 40 ark og rækker bevares uændret | Bestået |
| 5 | Specialtegn, foranstillede nuller, linjeskift og formler bevares som tekst | Bestået |
| 6 | Fil gemt i et andet program (openpyxl) kan læses og valideres | Bestået |
| 7 | Dublerede ID'er blokerer lagring | Bestået |
| 8 | Opret, ret, slet og gendan med version og ændringslog | Bestået |
| 9 | Fletning: ændringer i forskellige rækker og felter flettes automatisk | Bestået |
| 10 | Fletning: samme felt ændret begge steder giver konflikt | Bestået |
| 11 | Gem-flow: gemmer kun efter vellykket skrivning og bevarer ændringer ved fejl | Bestået |
| 12 | Gem-flow: ændring under lagring går ikke tabt | Bestået |
| 13 | Gem-flow: ændring fra anden enhed flettes og gemmes uden tab | Bestået |
| 14 | Gem-flow: konflikt afgøres af brugerens valg | Bestået |
| 15 | Backup og gendannelse | Bestået |
| 16 | Demodata kan slettes uden at røre egne data | Bestået |
| 17 | Dropbox-adapter: status, læsning, skrivning og konflikt mod et falsk API | Bestået |
| 18 | Excel-datoer omregnes korrekt | Bestået |

### Excel-kompatibilitet (under udviklingen)

- En fil skrevet af appen kan åbnes af openpyxl: 40 ark, tekstformat `@` på alle celler, frosset overskriftsrække. **Bestået.**
- En fil gemt af openpyxl med tal, Excel-dato, ny kolonne og række uden ID kan læses af appen (test 6). **Bestået.**

### Brugerflade

Skærmbilleder i Chromium, desktop 1440 × 900 og iPhone-størrelse 390 × 844: startskærm, overblik, kildeliste, simpel visning, vedligeholdelse og indstillinger. Ingen konsolfejl.

### Ikke gennemført (kræver konti, enheder eller programmer, der ikke findes i udviklingsmiljøet)

| Test | Fremgangsmåde |
|---|---|
| Rigtig Dropbox | Opret Dropbox-app, forbind, opret kartotek, luk og genåbn, ret på to enheder samtidig. |
| Safari og iPhone | Åbn den publicerede adresse i Safari på Mac og iPhone. Forbind til Dropbox. Kontrollér kildeliste, kontaktkort, Ring/SMS/E-mail og kopiering. |
| Microsoft Excel og Numbers | Åbn `kildekartotek.xlsx` i Excel og Numbers. Ret en celle, gem, og åbn filen i appen igen. Kontrollér valideringsrapporten. |
| Lokal fil i Chrome/Edge | Opret ny fil, luk fanen, genåbn med *Fortsæt med kildekartotek.xlsx*, vælg backup-mappe. |
| GitHub Pages | Kontrollér, at sidekilden indeholder robots- og CSP-meta, og at `/robots.txt` svarer med `Disallow: /`. |
