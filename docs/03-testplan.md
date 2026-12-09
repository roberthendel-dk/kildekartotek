# 03 – Teststrategi og testplan

Kildekartotek 1.0.0 · fase 0

---

## 1. Principper

- Tests skrives sammen med koden i hver fase. En fase er først færdig, når dens tests er grønne.
- Testresultater dokumenteres pr. test som **bestået**, **ikke bestået** eller **ikke gennemført** med årsag (§49). Der påstås aldrig, at noget er testet, hvis det ikke er.
- Automatiske tests bruger kun fiktive data og en mock-adapter, der kan simulere skrivefejl, konflikter, eksterne ændringer, manglende adgang og offline.
- Tests, der kræver en rigtig Dropbox-konto, hosting eller fysiske enheder, er **manuelle** og har en præcis fremgangsmåde i `docs/testrapport.md`.

## 2. Testniveauer

| Niveau | Værktøj | Dækker |
|---|---|---|
| Logik | `test.html` i browseren | `KK.xlsx`, `KK.model`, `KK.store`, `KK.validering`, `KK.sync`, `KK.backup`, `KK.demo` og senere søgning, import og eksport |
| Integration | `test.html` med mock-adapter og falsk Dropbox-API | gem-flow, konfliktfletning, backup, gendannelse, demodata |
| Excel-kompatibilitet | Python/openpyxl under udviklingen | at filer fra appen kan åbnes af andre programmer, og at appen kan læse filer gemt af andre programmer |
| Brugerflade | Chromium (headless) under udviklingen, desktop 1440×900 og iPhone 390×844 | skærmbilleder og konsolfejl |
| Manuel | Tjekliste | Dropbox, iPhone, Android, Excel, Numbers, kontaktprogrammer, GitHub Pages |

`test.html` kan åbnes af alle på den publicerede adresse og viser hver test som bestået eller ikke bestået.

## 3. Vigtige enhedstests

- **Navne:** opdeling af "Anne-Marie Holm Kragelund", "Jens Peter Østergaard Nielsen", "Karim Haddad", "Ib", "Maria von Linstow". Visningsnavn ved delvist kendte navne. Æ, ø, å bevares.
- **Telefon:** normalisering af `+45 00 00 01 23`, `0045 00000123`, `00-00-01-23` og `00 00 01 23` til samme nøgle. Foranstillede nuller bevares gennem XLSX-rundtur.
- **XLSX-rundtur:** skriv → læs giver identiske data for alle 40 ark. Ukendte kolonner bevares. Tekstceller forbliver tekst.
- **Validering:** dublerede ID'er, brudte henvisninger, tal i telefonkolonne, ukendt status, rækker uden ID, manglende ark.
- **Migrering:** v1 → v2 (testmigrering) tilføjer kolonne uden datatab.
- **Konfliktfletning:** alle grene i algoritmen i `02-arkitektur.md`, afsnit 5.
- **Søgning:** præfiks, stavefejl (`skolelukinger`), æ/ae/aa-varianter (`Østergaard`/`Oestergaard`/`Ostergaard`), synonymer, forkortelser, flere søgeord, telefon uden mellemrum, arkiverede udeladt, matchforklaringer.
- **vCard:** parsing af Apple-, Google- og Outlook-eksempler (2.1, 3.0, 4.0, QUOTED-PRINTABLE, ombrudte linjer, flere kort). Generering med mellemnavne, flere numre og typer, `X-ABLabel`, linjeombrydning ved 75 oktetter. Rundtur uden tab.
- **CSV:** Outlook dansk og engelsk, Google, `;` og `,`, UTF-8 med og uden BOM, Windows-1252.
- **Formelinjektion:** værdier `=HYPERLINK(...)`, `+1+1`, `-2`, `@SUM`, tab og CR i import og eksport.
- **Dubletkontrol:** match på normaliseret telefon, e-mail, navn uden mellemnavn, alternativ stavemåde. Ingen automatisk sammenfletning ved navnelighed alene.
- **Sammenfletning:** alle relationsark flyttes til den bevarede profil. Flere numre og e-mails bevares.
- **Fortrydelse af import:** uændrede rækker fjernes, ændrede rækker giver spørgsmål, felter med senere ændringer springes over.
- **Kopieringsformater:** tomme pladsholdere og parenteser fjernes.
- **Lagringsstatus:** alle overgange i tilstandsmaskinen. "Alle ændringer gemt" vises aldrig før `skriv` har svaret `ok`.

## 4. Acceptkriterier (§49) → tests

| # | Scenarie | Test | Type |
|---|---|---|---|
| 1 | Kilde med flere mellemnavne | `e2e/kilde-opret.spec` | Auto |
| 2 | Flere private og arbejdsrelaterede numre | `e2e/kontaktoplysninger.spec` | Auto |
| 3 | Flere e-mailadresser | `e2e/kontaktoplysninger.spec` | Auto |
| 4 | Luk og genåbn, data bevaret | `e2e/lagring.spec` (MockAdapter) + manuel med lokal fil og Dropbox | Auto + manuel |
| 5 | Find kilde via nummer uden mellemrum | `unit/search.test`, `e2e/soegning.spec` | Auto |
| 6 | Find ekspert via emneord | `e2e/soegning.spec` | Auto |
| 7 | Find erfaringskilde via tidligere case | `e2e/soegning.spec` | Auto |
| 8 | Registrér journalistisk anvendelse | `e2e/anvendelse.spec` | Auto |
| 9 | Flere personer på samme case | `e2e/casebank.spec` | Auto |
| 10 | Samme person i flere organisationer | `e2e/tilknytninger.spec` | Auto |
| 11 | Importér Outlook CSV | `unit/import-outlook.test`, `e2e/import.spec` | Auto |
| 12 | Importér vCard med flere kontakter | `unit/vcard.test`, `e2e/import.spec` | Auto |
| 13 | Mellemnavne bevares ved import og eksport | `unit/vcard.test` (rundtur) | Auto |
| 14 | Sammenflet dublet uden tab af historik | `unit/merge.test`, `e2e/dubletter.spec` | Auto |
| 15 | Eksportér kilde som kontaktfil | `e2e/eksport.spec` + manuel i kontaktprogrammer | Auto + manuel |
| 16 | Eksportér samling som kontaktfil | `e2e/eksport.spec` | Auto |
| 17 | Private oplysninger eksporteres ikke som standard | `unit/eksport.test` | Auto |
| 18 | Kontakter åbner altid i simpel visning | `e2e/visninger.spec` | Auto |
| 19 | Skift simpel/avanceret | `e2e/visninger.spec` | Auto |
| 20 | Kontaktkort på mobil | `e2e/mobil.spec` (WebKit, iPhone-viewport) + manuel på iPhone | Auto + manuel |
| 21 | Mislykket lagring | `e2e/lagring.spec` (MockAdapter-fejl) | Auto |
| 22 | Samtidige ændringer uden tavst tab | `unit/sync.test`, `e2e/konflikt.spec` + manuel med to enheder på Dropbox | Auto + manuel |
| 23 | Gendan sikkerhedskopi | `e2e/backup.spec` | Auto |
| 24 | Adgangsrettigheder | Ikke relevant i 1.0 (én bruger, B-01). Afprøves i flerbrugerversionen. | Ikke gennemført, begrundet |
| 25 | Uautoriserede kan ikke hente Excel-filen | Manuel: Filen ligger aldrig på GitHub. Kontrol af at app-mappen i Dropbox ikke er delt, og at `curl` mod domænet ikke finder `.xlsx`. | Manuel |
| 26 | Importerede felter kan ikke udløse kode eller formler | `unit/formelinjektion.test`, `e2e/import-xss.spec` | Auto |
| 27 | Arkivering og sletning | `e2e/arkiv-papirkurv.spec` | Auto |

## 5. Manuelle tests

- **Dropbox:** opret Dropbox-app, log ind, opret ny fil, luk og genåbn, log ind på anden enhed, samtidig ændring på to enheder, tilbagekald adgang i Dropbox, offline og genetablering.
- **Kontaktprogrammer:** importér genererede vCard-filer i Apple Kontakter (macOS), iPhone (via AirDrop/Filer), Outlook (Windows og web) og Google Kontakter. Kontrollér mellemnavne, flere numre, typer og egne etiketter.
- **Enheder:** iPhone (Safari og installeret PWA), Android (Chrome), iPad, Mac (Safari, Chrome), Windows (Edge).
- **Hosting:** Sidekilden på GitHub Pages indeholder robots- og CSP-meta, `robots.txt` svarer med `Disallow: /`, og netværksfanen viser ingen forespørgsler ud over Dropbox.

## 6. Ydeevnekriterier

| Måling | Mål med 5.000 kilder / 20.000 registreringer |
|---|---|
| Indlæsning af fil | < 3 s |
| Søgning | < 100 ms |
| Åbning af kilde | < 100 ms |
| Lagring | < 2 s, uden at UI fryser |
| Rulning i kildeliste | 60 fps på en almindelig bærbar |
