# Testrapport

## Fase 3 – Søgning (13.12.2026)

### Automatiske tests (`test.html`)

Kørt i Chromium (headless): **37 af 37 bestået** (28 fra tidligere faser og 9 nye).

| # | Test | Resultat |
|---|---|---|
| 29 | Søgning: delvise ord, stavefejl og æ/ae, ø/oe, å/aa | Bestået |
| 30 | "skolelukninger" finder ekspert, forælder og politiker med begrundelse (§21) | Bestået |
| 31 | Synonymer, flere søgeord og telefonnummer uden mellemrum (§49 nr. 5–7) | Bestået |
| 32 | Arkiverede og slettede kilder udelades som standard | Bestået |
| 33 | Filtre kan kombineres | Bestået |
| 34 | Gemte søgninger og dynamiske samlinger | Bestået |
| 35 | Emneord kan sammenflettes uden at miste tilknytninger | Bestået |
| 36 | Find lignende kilder begrundes og kan udelade nyligt anvendte (§23) | Bestået |
| 37 | Ydeevne med 5.000 kilder og 20.000 registreringer | Bestået |

**Ydeevne (Chromium, udviklingsmaskine):** Indeks bygget på ca. 120 ms. Søgning i gennemsnit ca. 13 ms, langsomste ca. 26 ms. Kravet er under 100 ms.

### Forløb i brugerfladen (Chromium, automatiseret)

⌘K/Ctrl+K → søgning → piletast og Enter åbner kilden. Søgning i kildelisten med matchforklaring. Filterpanel → Politiker → 4 kilder. Gem søgning → ny dynamisk samling med 4 kilder. Find lignende kilder viser 12 forslag med begrundelser. Emneord og synonymer under Indstillinger. Ingen konsolfejl. Desktop og iPhone-størrelse.

## Fase 2 – Kilder (13.12.2026)

### Automatiske tests (`test.html`)

Kørt i Chromium (headless): **28 af 28 bestået** (de 18 fra fase 1 og 10 nye).

| # | Test | Resultat |
|---|---|---|
| 19 | Navneopdeling: mellemnavne, partikler, komma og ét navn | Bestået |
| 20 | E-mailsignatur fortolkes til navn, titel, organisation, numre og e-mail | Bestået |
| 21 | Kopiformater udfyldes, og formater med manglende oplysninger skjules | Bestået |
| 22 | Opret kilde med flere mellemnavne, numre, e-mails, titler, typer, roller og felter (§49 nr. 1–3, 10, 13) | Bestået |
| 23 | Redigering: fjernede numre går i papirkurven, ny primær, version tælles op | Bestået |
| 24 | Validering: navn eller betegnelse kræves, ugyldig e-mail afvises | Bestået |
| 25 | Dubletkontrol: telefon uden mellemrum, e-mail, navn uden mellemnavn, tidligere navn | Bestået |
| 26 | Kontakter åbner altid i simpel visning (§49 nr. 18–19) | Bestået |
| 27 | Arkivering, papirkurv og permanent sletning med tilhørende rækker (§49 nr. 27) | Bestået |
| 28 | Massehandlinger: kildetype, emneord og favoritter tilføjes kun én gang | Bestået |

### Forløb i brugerfladen (Chromium, automatiseret)

Med en test-adapter, der gemmer i hukommelsen: tryk N → hurtig oprettelse med kildetype → Gem → profilen åbnes, organisationen kobles til den eksisterende, og filen gemmes. Redigér → tilføj telefonnummer → Gem ændringer → gemt uden ventende ændringer. Esc i en ændret formular spørger, før den lukker. Kopiér-menuen viser de formater, der har data. Slettet kilde ses i papirkurven. Ingen konsolfejl. Skærmbilleder på desktop (1440 × 900) og iPhone-størrelse (390 × 844).

### Ikke gennemført

Som i fase 1: rigtig Dropbox, Safari/iPhone, Excel og Numbers kræver manuel test.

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
