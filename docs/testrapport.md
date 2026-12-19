# Testrapport

## Version 1.8.0–1.10.0 (19.12.2026)

**82 af 82 automatiske tests består.** Nye tests:
- **Masseredigering**: samme værdi på mange kilder, hvor funktioner ikke får køn og ikke-tilladte felter afvises. Hurtig udfyldning pr. kilde, hvor et ugyldigt fødselsår stopper hele gemningen.
- **Engangskilder**: oprettes i artiklen med rolle og køn og kan ikke oprettes uden navn eller betegnelse. De står ikke i kartotekets tal, men i statistikken *I artikler* og *Anvendte*. De kan flyttes til kildelisten og tilbage og findes i søgningen. Migrering fra skemaversion 1 til 7.
- **Artikelimport**: ti datoformater inklusive Excels datotal og ugyldige datoer, genkendelse af kolonner, og alle seks handlinger (ny, dublet i filen, findes, fejl, advarsel ved ulæselig dato, mulig dublet). Gentaget import giver ingen nye artikler, en eksisterende artikel får udfyldt sin dato, og der opstår ingen dubletter bagefter.

Brugerfladeforløb (1440 og 390 px):
- Udfyld køn og alder fra *Statistik* med tastaturet (K, M, pil ned, A).
- *Ret felter* på tre markerede kilder.
- Engangskilde oprettet fra artiklen og skjult i kildelisten, med visningen *Engangskilder* og banneret på kontaktkortet.
- Excel-import med datoceller, dublet i filen, mulig dublet og ugyldigt link: 2 af 5 importeres, og datoerne bliver rigtige.

Tilgængelighedsgennemgang: 0 fejl. Ingen konsolfejl.

## Version 1.7.0 – udvalg (19.12.2026)

**79 af 79 automatiske tests består.** Den nye test dækker:
- genkendelse af udvalgsnavne på tværs af skrivemåder, så der ikke opstår dublet-udvalg;
- sortering efter rolle og tidligere medlemmer;
- en ny post for samme person og udvalg opdaterer den eksisterende;
- editoren gemmer, opretter nye udvalg og fjerner poster, og et udvalg uden organisation afvises;
- forslag fra titler (formand/medlem, nyt/eksisterende udvalg, nuværende/tidligere), som ikke vises igen bagefter;
- søgning på "formand teknik", filteret *Udvalg* og sletning af udvalg.

Migreringstesten går fra skemaversion 1 til 6.

Brugerfladeforløb (1440 og 390 px):
- Strandby Kommune viser tre udvalg, og forslaget fra titlen opretter Ældre- og Sundhedsudvalget.
- *+ Medlem* forudfylder perioden 2026–2029.
- Kontaktpersonerne viser udvalgsposten.
- Kontaktkortet viser udvalgene, og editoren tilføjer en post, der gemmes.

Tilgængelighedsgennemgang: 0 fejl. Ingen konsolfejl.

## Version 1.6.0 – artikelbank (19.12.2026)

**78 af 78 automatiske tests består.** Den nye test dækker:
- linknøgle (www, sporingsparametre, anker, /amp, skråstreg, men forskellige id-parametre holdes adskilt);
- artikel oprettet i artikelbanken og derefter linket fra case og kontaktkort med andre skrivemåder, hvor der stadig kun er én artikel;
- genkendelse på titel og medie;
- dublet oprettet ad bagvejen findes og slås sammen, hvor kilder og case flyttes uden dobbelte links og medie udfyldes;
- søgning på kildenavn, mediefilter og sortering;
- statistik for én artikel og med grundlaget *I artikler*;
- sletning, hvor anvendelser bevares og casen ikke viser artiklen.

Brugerfladeforløb (1440 og 390 px):
- Artikelbanken viser nøgletal og dubletbanner, og *Gennemgå → Slå sammen* fjerner dubletten.
- *Ny artikel* med et kendt link (med utm-parameter) sender til den eksisterende.
- *Tilføj kilde* gør artiklen synlig på Sofie Lunds kontaktkort.
- *Se statistik* åbner med grundlaget *I artikler*.

Tilgængelighedsgennemgang: 0 fejl. Ingen konsolfejl.

## Version 1.5.0 – køn og alder (19.12.2026)

**77 af 77 automatiske tests består.** Nye tests:
- Køn og fødselsår: fortolkning ("K", "Female", "Mand", "Ikke angivet", datoformater), validering, gem, import fra dansk Outlook-CSV og vCard 4.0 (GENDER/BDAY), filtre inklusive *Ikke angivet*, og fordeling i statistikken i aldersorden.
- 1.4.3: samme person med flere poster står én gang på organisationssiden, og nuværende personer står ikke under tidligere.

Migreringstesten går nu fra skemaversion 1 til 5. Brugerfladeforløb på 1440 og 390 px: *Diverse* i editoren afviser "19x" og gemmer "Kvinde, 1971". Statistikken viser *Køn* og *Alder*. Tilgængelighedsgennemgang: 0 fejl. Ingen konsolfejl.

## Version 1.4.0 – links til publicerede artikler (13.12.2026)

**75 af 75 automatiske tests består.** Ny test dækker:
- link fra case uden https:// og med medie gættet ud fra domænet;
- sortering med nyeste artikel først;
- genbrug ved samme link (med eller uden afsluttende skråstreg);
- link fra kilde som publiceret anvendelse, der også vises på casen;
- søgning på artiklens titel;
- fjernelse af link, hvor artiklen bevares;
- afvisning af ugyldigt link.

Migreringstesten opgraderer nu en 1.0-fil gennem tre migreringer (skemaversion 1 → 4) uden bemærkninger.

Brugerfladeforløb (Chromium, 1440 × 900 og 390 × 844):
- *Link til artikel* på CASE-0001 gætter mediet og viser artiklen øverst med note.
- Et ugyldigt link giver en forståelig fejl.
- Fra Sofie Lunds kort vælges den registrerede artikel, som derefter vises i det simple kort og under *Anvendelse*.

Tilgængelighedsgennemgang: 0 fejl. Ingen konsolfejl.

## Version 1.3.0 – parti og funktionsperiode (13.12.2026)

**74 af 74 automatiske tests består.** Ny test: partifortolkning ("v", "Venstre", lokale lister), periodefortolkning ("2022–2025", "2022-2025", "fra 2022", "til 2025", fulde datoer), udløbet periode, partibogstav fra titlen "Byrådsmedlem (Ø)", partifilter og partifordeling i statistikken.

Brugerfladeforløb (Chromium, 1440 × 900 og 390 × 844): Strandby Kommunes politikere vises med parti og periode. I *Grupper …* får Fatima "ø" og "2022-2025", som gemmes som Enhedslisten (Ø) og 2022–2025 og markeres *Periode udløbet*. Parti- og periodefelterne dukker op, når en person sættes i gruppen Politikere, og forsvinder igen. Editoren viser *Funktionsperiode* og advarslen. Partifeltet er skjult for administrative medarbejdere. Tilgængelighedsgennemgang: 0 fejl. Ingen konsolfejl.

## Version 1.2.0 – grupper i organisationer (13.12.2026)

**73 af 73 automatiske tests består.** Nye tests:

| Test | Resultat |
|---|---|
| Person knyttes til en oprettet organisation (også via andet navn) og kobles fra, når teksten ændres (1.1.1) | Bestået |
| Gruppeforslag: borgmester, byrådsmedlem og udvalgsformand → Politikere; kontorchef, udvalgssekretær og rådgiver i en kommune → Administration; intet forslag i virksomheder eller for fx lærere. Bevidst tom gruppe bevares. Opdeling, egne grupper og filteret *Gruppe i organisation* | Bestået |
| En 1.0-fil opgraderes nu gennem begge migreringer (skemaversion 1 → 3) uden bemærkninger | Bestået |

Brugerfladeforløb (Chromium, 1440 × 900 og 390 × 844): Strandby Kommune viser kontaktpersonerne under *Politikere*, *Administration* og *Uden gruppe*. *Grupper …* retter grupperne for alle på én gang (fx en egen gruppe "Direktion"). *Vis i kildelisten* filtrerer til de tre politikere. I editoren foreslås gruppen, når titlen skrives. Tilgængelighedsgennemgang: 0 fejl. Ingen konsolfejl.

## Version 1.1.0 – funktioner og myndigheder (13.12.2026)

**71 af 71 automatiske tests består.** Nye tests:

| Test | Resultat |
|---|---|
| Funktion oprettes uden personnavn, får navnet "funktion, organisation", vises under organisationen og ikke som kontaktperson, findes i søgning og filter, og kan skiftes til person | Bestået |
| "Ring ikke"-tidsrum genkendes i forskellige skrivemåder, også hen over midnat | Bestået |
| Import genkender myndigheder og funktioner og kan skifte mellem person og funktion i forhåndsvisningen | Bestået |
| Eksport som virksomhedskort (vCard 3.0/4.0, Outlook), vCard-rundtur, og en 1.0-fil opgraderes til skemaversion 2 uden bemærkninger i datakontrollen | Bestået |

Brugerfladeforløb (Chromium, 1440 × 900 og 390 × 844): Ny funktion (Arbejdstilsynet, hovedpostkasse, sikker post) → kontaktkort med bygningsikon og organisationslink. Vagtchefen med uret sat til 14.45: rød advarsel "Ring ikke lige nu (14.30–15.30)", og Ring spørger først. Organisationssiden viser *Funktioner og hovedkontakter*. Alle tidligere forløb kørt igen. Tilgængelighedsgennemgang: 0 fejl. Ingen konsolfejl.

Brugerens egen Outlook-fil (207 kontakter, ikke i repoet): præcis de fire forventede rækker foreslås som funktioner (aktindsigtspostkasse, Arbejdstilsynet, presseafdeling og vagtchef), ingen personer fejlagtigt.


## Version 1.0.0 – samlet resultat (13.12.2026)

**67 af 67 automatiske tests består** (`test.html` i Chromium via Playwright). Alle brugerfladeforløb fra fase 2–6 er kørt igen i 1440 × 900 og 390 × 844 uden konsolfejl. Den automatiske tilgængelighedsgennemgang finder 0 fejl.

Målt med 5.000 genererede kilder og 20.000 registreringer: søgeindeks 120 ms, søgning i gennemsnit 14,7 ms (langsomste 27,1 ms). Import af 2.000 kontakter: 0,4 s.

Testene kører mod et testlager i hukommelsen og et falsk Dropbox-API, ikke mod en rigtig Dropbox-konto, fil på disk eller fysisk enhed. Det fremgår af kolonnen *Hvordan* nedenfor.

### Accepttest (kravspecifikationens §49)

| Nr. | Scenarie | Resultat | Hvordan |
|---|---|---|---|
| 1 | Opret en kilde med flere mellemnavne | Bestået | Automatisk test + forløb i brugerfladen |
| 2 | Flere private og arbejdsrelaterede telefonnumre | Bestået | Automatisk test |
| 3 | Flere e-mailadresser | Bestået | Automatisk test |
| 4 | Luk og genåbn, kontrollér datalagring | Bestået mod testlager | Automatisk test: gem, tøm hukommelsen, åbn filen igen. **Med rigtig fil og Dropbox: ikke afprøvet** |
| 5 | Find kilde via telefonnummer uden mellemrum | Bestået | Automatisk test |
| 6 | Find ekspert via emneord | Bestået | Automatisk test + forløb |
| 7 | Find erfaringskilde via tidligere case | Bestået | Automatisk test |
| 8 | Registrér journalistisk anvendelse | Bestået | Automatisk test + forløb |
| 9 | Knyt flere personer til samme case | Bestået | Automatisk test + forløb |
| 10 | Knyt samme person til flere organisationer | Bestået | Automatisk test |
| 11 | Importér en Outlook CSV-fil | Bestået | Automatiske tests (engelsk, dansk, 61 kolonner med linjeskift) + forløb + brugerens egen Outlook-fil (207 kontakter) |
| 12 | Importér vCard med flere kontakter | Bestået | Automatisk test (vCard 2.1 og 3.0) |
| 13 | Bevar mellemnavne ved import og eksport | Bestået | Automatisk test: vCard ud og ind igen, Outlook CSV |
| 14 | Sammenflet en dublet uden tab af historik | Bestået | Automatisk test (intet peger på den fjernede kilde) + forløb |
| 15 | Eksportér en kilde som kontaktfil | Bestået | Automatisk test + download i forløb. **Import i Apple Kontakter, iPhone, Outlook og Google: ikke afprøvet** |
| 16 | Eksportér en hel samling som kontaktfil | Bestået | Automatisk test |
| 17 | Private oplysninger eksporteres ikke som standard | Bestået | Automatisk test (vCard, CSV, JSON) |
| 18 | Kontakter åbner altid i simpel visning | Bestået | Automatisk test |
| 19 | Skift mellem simpel og avanceret visning | Bestået | Automatisk test + forløb |
| 20 | Kontaktkortet på mobil | Bestået i Chromium 390 × 844 | Forløb og skærmbilleder. **På rigtig iPhone: ikke afprøvet** |
| 21 | Håndtér mislykket lagring | Bestået | Automatisk test: "gemt" vises først efter vellykket skrivning, og ændringer bevares ved fejl |
| 22 | Samtidige ændringer uden tavst datatab | Bestået mod testlager og falsk Dropbox-API | Automatiske tests: fletning og konflikt. **Med to rigtige enheder: ikke afprøvet** |
| 23 | Gendan en sikkerhedskopi | Bestået | Automatisk test |
| 24 | Kontrollér adgangsrettigheder | Ikke relevant i 1.0 | Én bruger (B-01). Adgang er adgang til filen eller Dropbox-kontoen. Dropbox-appen har kun adgang til sin egen mappe |
| 25 | Uautoriserede kan ikke hente Excel-filen | Bestået for webadressen | Automatisk test: ingen Excel-fil og ingen kildedata på adressen, robots og referrer sat. Selve filen beskyttes af filsystem eller Dropbox |
| 26 | Importerede felter kan ikke udløse kode eller formler | Bestået | Automatisk test: HTML vises som tekst, `javascript:` afvises, formler gemmes som tekst og neutraliseres i CSV |
| 27 | Arkivering og sletning | Bestået | Automatisk test |

### Kræver eksterne konti, hosting eller fysiske enheder

Se `kendte-begraensninger.md`, afsnittet *Ikke afprøvet i udviklingsmiljøet*: rigtig Dropbox, Safari og iPhone, Excel og Numbers, kontaktprogrammer, installation som app og skærmlæsere.

---

## Fase 6 – Statistik, vedligeholdelse, tastatur, PWA og tilgængelighed (13.12.2026)

### Automatiske tests (`test.html`)

62 af 62 tests består. Fase 6 tilføjer:

| # | Test | Resultat |
|---|---|---|
| 60 | Statistik: kontaktede, interviewede og publicerede kilder holdes adskilt, og filtre på periode, stofområde og grundlag virker (§30) | Bestået |
| 61 | Datakvalitet: lister fejl og mangler, intet ændres uden handling, og handlingerne virker (§31) | Bestået |
| 62 | PWA: manifest, ikoner og service worker, der kun cacher selve appen (§39) | Bestået |

### Forløb i brugerfladen (Chromium, 1440 × 900 og 390 × 844)

Statistik med nøgletal, tragt (kontaktede → interviewede → publicerede), nye kilder pr. måned med tabelvisning, kildebredde for hele kartoteket og for anvendte kilder, hyppigst/sjældent anvendte og ikke kontaktet længe. Vedligeholdelse: 11 kvalitetstjek; "Verificeret" på ét nummer → 85 → 84. Tastatur: ? åbner oversigten (21 genveje), G S går til Statistik og flytter fokus til overskriften, første Tab rammer "Gå til indhold". Service worker registreret; cachen indeholder kun index.html, manifest og ikoner. Ingen konsolfejl.

### Tilgængelighed (automatiseret gennemgang af 17 visninger)

- Knapper, links og faner uden tilgængeligt navn: 0.
- Formularfelter uden label: 0 (15 rettet i denne fase: kopieringsformater, hurtig oprettelse, importtekst).
- Dublerede id'er: 0.
- Tekstkontrast under 4,5:1 for tekstfarverne på baggrundsfladerne: 0 i lys og mørk tilstand (`--text-3` i lys tilstand gjort mørkere: 4,25 → over 4,5).
- Statusmarkeringer har altid tekst eller ikon ud over farve; `prefers-reduced-motion` og `forced-colors` respekteres.

### Ikke gennemført

Installation som app på iPhone (Safari → Føj til hjemmeskærm) og Android/Chrome skal afprøves på de rigtige enheder. Gennemgang med VoiceOver/NVDA.

## Fase 5 – Import, eksport og dubletter (13.12.2026)

### Automatiske tests (`test.html`)

59 af 59 tests består. Fase 5 tilføjer:

| # | Test | Resultat |
|---|---|---|
| 47 | Import: CSV med anførselstegn, linjeskift, semikolon og Windows-tegnsæt | Bestået |
| 48 | Import: vCard 2.1 med quoted-printable, 3.0 med foldede linjer og flere kontakter | Bestået |
| 49 | Import: automatisk feltmatch for Outlook (engelsk og dansk) og Google med etiketkolonner | Bestået |
| 50 | Import: nye, dubletter, ugyldige rækker og massetildeling (§25 trin 6–12) | Bestået |
| 50b | Import: forhåndsvisning viser hver kontakt, som den importeres, og ændrer intet i kartoteket | Bestået |
| 50c | Import: rigtig Outlook-eksport med 61 kolonner, linjeskift og tomme linjer i felter samt kontakter uden navn | Bestået |
| 51 | Import: sikker fortrydelse bevarer senere ændringer og fjerner resten | Bestået |
| 52 | Import: importprofil gemmes og genkendes | Bestået |
| 53 | Eksport: vCard 3.0 gyldigt, foldet, uden private oplysninger som standard, kan læses igen; vCard 4.0 | Bestået |
| 54 | Eksport: CSV beskytter mod formler, Outlook/Google-format, Excel og JSON uden noter som standard | Bestået |
| 55 | Dubletter: begrundede par, og "ikke samme person" huskes (§26) | Bestået |
| 56 | Sammenfletning: felter vælges, alt tilknyttet flyttes, intet dubleres eller peger på den fjernede (§26) | Bestået |
| 57 | Ydeevne: import af 2.000 kontakter (0,3 s) | Bestået |

### Forløb i brugerfladen (Chromium, 1440 × 900 og 390 × 844)

Dansk Outlook-CSV i Windows-tegnsæt med æ, ø og å → genkendt som "Outlook CSV (dansk)", alle 10 kolonner matchet automatisk, én advarsel (ugyldig e-mail), to mulige dubletter (samme navn; samme nummer som en anden række i filen), konsekvenser vist, kildetype og ny samling tildelt, forhåndsvisning af hver kontakt med detaljer, én kontakt fravalgt (intet gemt før import), backup taget, 2 kilder oprettet. Eksport af favoritter som vCard (3 kort), printvenlig liste med 43 kilder. Dubletside med begrundelser → sammenfletning side om side → 43 → 42 kilder. Importen fortrudt fra historikken. Ingen konsolfejl.

### Ikke gennemført

Import af vCard/CSV i Apple Kontakter, iPhone, Outlook og Google Kontakter skal afprøves manuelt med filer eksporteret fra appen.

## Fase 4 – Journalistisk arbejde (13.12.2026)

### Automatiske tests (`test.html`)

46 af 46 tests består. Fase 4 tilføjer:

| # | Test | Resultat |
|---|---|---|
| 38 | Kontaktlog: kontakt med opfølgningsdato opretter én opfølgning, og aftaler gælder kun kontakten (§16) | Bestået |
| 39 | Anvendelse: artikel genbruges ud fra link, og emneord foreslås kun til godkendelse (§15) | Bestået |
| 40 | Casebank: fortløbende casenumre, kilder med roller og emneord (§17) | Bestået |
| 41 | Organisationer: kontaktoplysninger, andre navne, CVR, over-/underorganisation og kontaktpersoner (§18) | Bestået |
| 42 | Relationer: kun dokumenterede, og verificerede kræver kildehenvisning (§19) | Bestået |
| 43 | Opfølgninger: udsæt, afslut og kalenderfil (ICS) efter RFC 5545 – escaping, CRLF og foldning (§29) | Bestået |
| 44 | Indbakke og kildeefterlysninger: konvertering og forslag med type- og geografifilter (§24) | Bestået |
| 45 | Overblik: kontaktoplysninger der bør tjekkes og mulige dubletpar (§6) | Bestået |
| 46 | Fase 4-registreringer overlever en Excel-rundtur, og demodata med indbakke slettes helt | Bestået |

### Forløb i brugerfladen (Chromium, automatiseret, 1440 × 900 og 390 × 844)

Registrér kontakt fra kontaktkortet med opfølgningsdato → kontakt og opfølgning gemt. Registrér anvendelse → dialog foreslår Budgetforhandlinger og Folkeskole, ét vælges. Ny case med kilde valgt via objektvælgeren → CASE-0009 oprettet. Organisation, netværk, opfølgninger (grupperet, ICS hentet, én afsluttet). Indbakke: hurtig note → Opret kilde med forudfyldt navn, titel og nummer → posten markeres som konverteret. Kildeefterlysning viser 6 forslag. Historik viser senest viste kilder og aktivitet. Overblikket kan tilpasses; valget gemmes kun i `localStorage` (`kk-overblik`, `kk-sidst-viste` med id'er). Ingen konsolfejl.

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
