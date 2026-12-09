# Udviklingsprompt – Kildekartotek 1.0.0

## 0. Sådan skal du arbejde

Du er senior fullstack-udvikler med erfaring i TypeScript, browserbaserede datalag, XLSX-håndtering, OAuth, sikkerhed og redaktionelle værktøjer til journalister.

Du skal bygge **Kildekartotek – Dit journalistiske netværk**: et kildekartotek, der er lige så enkelt som en kontaktbog, men har dybden fra et journalistisk researchværktøj. Alle strukturerede data ligger i én Excel-fil, `kildekartotek.xlsx`.

Kildekartotek skal kunne svare på to spørgsmål hurtigt. Hvad er nummeret på hende? Det skal tage under fem sekunder. Hvem kan jeg ringe til om skolelukninger? Det skal kunne besvares, selv om journalisten ikke kan huske navnet.

Det er et rigtigt arbejdsredskab, ikke en prototype. Alle knapper, filtre og handlinger skal virke mod den rigtige Excel-fil. Du må ikke bruge pseudokode, "kommer snart", hardkodede tal eller opdigtede synkroniserings- eller testresultater. Funktioner, der ikke er bygget endnu, vises ikke i brugerfladen.

### Kilder

Repoet `roberthendel-dk/kildekartotek`:

1. `docs/00-beslutninger.md`: beslutningsloggen, som du opretter i fase 0. Den går forud for alt andet.
2. Denne prompt.
3. `docs/kravspecifikation.md`: den fulde kravspecifikation (v1.0). Den gælder, hvor 1 og 2 ikke siger andet. Afsnitsnumre nedenfor (§) henviser til den.

### Prioritering ved konflikter

1. Kildeoplysninger må aldrig lække: ikke til tredjeparter, ikke til browserens permanente lager og ikke i logs, URL'er eller fejlrapporter.
2. Intet tavst datatab, hverken ved lagring, konflikter, import, sammenfletning, fortrydelse eller manuel redigering af Excel-filen.
3. Systemet viser aldrig "Gemt", før lagringen faktisk er gennemført.
4. Hastighed og enkelhed for journalisten (simpel visning først).
5. Visuelt design.

**Grundregel:** Kan et krav ikke løses forsvarligt i den valgte arkitektur, så byg den sikre del, dokumentér begrænsningen i `LAESMIG.md` og vis den ærligt i brugerfladen.

### Arbejdsrækkefølge med stop

**Stop efter hver fase** med en kort statusrapport: hvad virker, hvad mangler, kendte begrænsninger og hvilke tests der er grønne. Vent på godkendelse, før du går videre.

- **Fase 0 – Analyse og beslutninger:** Gennemgå kravspecifikationen (§51). Skriv `docs/00-beslutninger.md` (konflikter, risici, beslutninger, antagelser), `docs/01-datamodel.md` med den endelige arkstruktur og alle kolonner, `docs/02-arkitektur.md` og `docs/03-testplan.md`. Lav statiske HTML-mockups i `mockups/` af otte nøgleskærme: kildeliste med todelt visning (desktop), simpel kontaktvisning, avanceret visning, hurtigvisning, hurtig oprettelse, søgeresultater med matchforklaring, kildeliste og kontaktkort på mobil, og importguidens feltmatch.
- **Fase 1 – Fundament:** projektskelet, designtokens, app-skal med navigation (desktop og mobil), datalag med lagringsadaptere (lokal fil, upload/download og Dropbox), skema, validering, migrering, lagringsstatus, konfliktkontrol, ændringslog, backup og demodata.
- **Fase 2 – Kilder:** stamoplysninger, flere kontaktoplysninger, tilknytninger, typer og roller, dynamiske felter, journalistisk profil, de tre informationsniveauer, hurtig oprettelse, kopieringsfunktioner, favoritter, arkivering og papirkurv, kildeoversigtens tre layouts og massehandlinger.
- **Fase 3 – Søgning:** søgemotor, global søgning (Cmd/Ctrl+K), filtre, gemte søgninger, emneord, stofområder, samlinger (også dynamiske) og "Find lignende kilder".
- **Fase 4 – Journalistisk arbejde:** kildeanvendelse, kontaktlog, casebank, organisationer, relationer (liste), opfølgninger med ICS-eksport, indbakke, kildeefterlysninger og overblik.
- **Fase 5 – Import, eksport og dubletter:** importguiden i 12 trin, importprofiler, fortrydelse af import, dubletkontrol, sammenfletning og alle eksportformater.
- **Fase 6 – Værktøjer og finish:** statistik (basis), vedligeholdelse, indstillinger, tastaturgenveje og oversigt over dem, PWA, tilgængelighed og ydeevne med 5.000 kilder.
- **Fase 7 – Test og levering:** fuld testkørsel, sikkerhedstest, mobiltest, dokumentation og deploymentvejledning.

---

## 1. Afgrænsning af version 1.0

Kravspecifikationen indeholder krav, der trækker i hver sin retning. Disse beslutninger gælder, medmindre du i fase 0 påviser en bedre løsning:

- **Version 1.0 er et personligt kartotek med én bruger.** En statisk webapp uden egen server kan ikke håndhæve adgangskontrol mellem flere brugere (§36). Datamodellen forberedes til flere brugere (`Brugere`-ark, `oprettet_af`, `ændret_af`, `synlighed`, `ansvarlig_journalist`), men menupunkterne *Administration* og brugerstyring vises ikke i 1.0. Fælles redaktionsbrug med serverbaseret adgangskontrol er en senere udvidelse (central PHP-lagring hos Simply.com, §34C). Beskriv den i `docs/02-arkitektur.md` som et færdigt design, men byg den ikke.
- **Lagring i 1.0:** (A) lokal Excel-fil via File System Access API med upload/download som fallback og (B) Dropbox. C (webhotel) og D (OneDrive/SharePoint) forberedes kun som adapter-interface og dokumentation og vises ikke i brugerfladen.
- **Netværk:** Relationer vises som liste i 1.0. Den interaktive netværksgraf er en senere udvidelse (§48), og menupunktet *Netværk* viser relationslisten indtil da.
- **Statistik:** Basisopgørelserne fra §30 med enkle diagrammer og tabeller. Avanceret statistik kommer senere.
- **PDF-eksport** laves som et printvenligt layout, som brugeren gemmer som PDF via browserens udskriftsdialog. Det skal stå tydeligt i brugerfladen.
- **Profilbilleder og dokumentfiler** gemmes ikke i Excel-filen (§45). I 1.0 vises initialer, og *Dokumentation* er henvisninger (titel, URL eller placering, dato og note), ikke uploadede filer.
- **Fortrolige og anonyme kilder** registreres ikke (§37). Appen viser en tydelig advarsel herom ved oprettelse og i brugervejledningen.

---

## 2. Teknisk ramme

- **TypeScript + Vite** bygger til statiske filer. **Preact** (MIT, ca. 4 kB) bruges til brugerfladen. Ingen tunge frameworks og intet byggetrin på serveren.
- **Biblioteker bundtes lokalt** og hentes aldrig fra CDN'er: SheetJS Community Edition (Apache 2.0, installeres fra `cdn.sheetjs.com`-tarballen, da npm-versionen er forældet), Papa Parse (MIT), Lucide-ikoner (ISC, kun de anvendte ikoner), Chart.js (MIT) og eventuelt Fuse.js (Apache 2.0). Skriv vCard-parser og -generator selv. Det giver fuld kontrol over mellemnavne, typer og Apple-etiketter. Dokumentér licenserne i `LAESMIG.md`.
- **Hosting:** Cloudflare Pages med en `_headers`-fil (GitHub Pages kan ikke sætte HTTP-headere). Brug `kilder.ditdomæne.dk` som eksempeldomæne og gør det konfigurerbart.
- **Ingen betalte tjenester, ingen AI-API'er, ingen analytics, ingen eksterne fonte.** Brug systemets sans-serif-fontstak (`-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif`).
- **Hold modulerne adskilt** (§44): `ui/`, `model/`, `storage/` (et adapter-interface og en adapter pr. lagringstype), `xlsx/` (læs, skriv, skema og migrering), `search/`, `importexport/`, `validation/`, `backup/`, `stats/`.
- **Struktur:** `src/`, `public/`, `tests/unit/`, `tests/e2e/`, `docs/`, `mockups/`, `demo/`.

---

## 3. Datamodel og Excel-filen

Brug arkstrukturen i §33 som udgangspunkt, og normalisér, hvor det gør løsningen mere robust. Krav:

- **Permanente ID'er** med læsbart præfiks og ULID: `kil_01J…`, `org_…`, `case_…`, `kon_…` osv. Brug aldrig rækkenumre, navne eller telefonnumre som nøgler.
- **Fælles kolonner på alle dataark:** `id`, `oprettet`, `oprettet_af`, `ændret`, `ændret_af`, `version` (heltal, tælles op ved hver ændring), `slettet` (tidspunkt for blød sletning, ellers tom) og `import_id`.
- **Kontaktoplysninger** samles i ét ark med `kanal` (telefon, e-mail, web, social, adresse, andet) og alle felter fra §10. Telefonnumre gemmes som tekstceller (`t: 's'`, talformat `@`) og får desuden en kolonne `normaliseret` (kun cifre, landekode foran) til søgning og dubletkontrol.
- **Dynamiske kildefelter** (§13): Felterne for politikere, eksperter, casepersoner m.fl. oprettes som standarddefinitioner i `Brugerfelter` med tilknytning til kildetyper, og værdierne gemmes i `Brugerfeltværdier`. Så bruger standardfelter og administratorens egne felter samme mekanisme. `parti_forkortelse` bruges af kopieringsformaterne.
- **Aftaler** om anonymitet, citater og baggrund (§16) knyttes til den konkrete registrering i `Kontakthistorik` eller `Kildeanvendelse`, aldrig til kilden generelt.
- **Fakta skal kunne skelnes fra vurderinger** (§14): Tekstfelter i den journalistiske profil har et `grundlag` (verificeret, kildens egne oplysninger eller journalistens observation). Der er ingen troværdighedsscore.
- **Tilføj ark efter behov,** for eksempel `Synonymer` (synonymer og forkortelser til søgningen, kan redigeres) og `Eksportlog` (hvad der blev eksporteret, i hvilket format og hvor mange poster, men ingen kontaktdata).
- **`Metadata`:** skemaversion, appversion, tidspunkt for sidste skrivning og en kontrolsum pr. ark.
- **Manuel redigering i Excel** (§33): Ved indlæsning valideres ark, kolonneoverskrifter, ID-entydighed, referencer og datatyper. Afvigelser vises i en valideringsrapport på dansk. Rækker uden ID (tilføjet manuelt) kan få ID efter godkendelse. Intet rettes stiltiende.
- **Migrering:** versionsnummererede, ikke-destruktive migreringer med backup før kørsel.

---

## 4. Lagring, konflikter og backup

**Excel-filen er den autoritative datakilde** (§34). Data holdes i hukommelsen, mens appen kører. Kildeoplysninger skrives **aldrig** til localStorage, IndexedDB, Cache Storage eller service worker-cache. I browserens lager må kun ligge: indstillinger uden kildedata, filhåndtaget til den lokale fil og Dropbox-tokens (se nedenfor).

- **Lokal fil:** Vælg en eksisterende fil eller opret en ny. Genbrug filhåndtaget ved næste besøg, hvis browseren tillader det. Konfliktkontrol sker via `lastModified` og kontrolsum, før der skrives. Upload/download er fallback i Safari og Firefox.
- **Dropbox:** OAuth 2 med PKCE (ingen app-hemmelighed) og adgangstypen *App folder*, så appen kun kan se sin egen mappe. Brugeren indtaster App key i appen. Den skjules derefter og vises kun ved ændring. Brug en Dropbox-app, der udelukkende bruges til Kildekartotek. Indstillingen "Husk login på denne enhed" (refresh token i localStorage) er slået til som standard, med en forklaring. Slås den fra, ligger tokenet kun i sessionStorage. Skriv med `mode: update` og filens `rev`.
- **Lagringsflow:** Hver ændring registreres i en kø i hukommelsen og i `Ændringslog`. Der gemmes automatisk efter ca. 1,5 sekunder uden ændringer. Statusindikatoren (§35) viser altid den reelle tilstand og tidspunktet for den seneste vellykkede lagring.
- **Konflikter:** Er filen ændret udefra, hentes den nye version, og der flettes på rækkeniveau ud fra `id` og `version` med den sidst indlæste fil som fælles basis. Ændringer i forskellige rækker flettes automatisk og vises i en kvittering. Ændringer i samme række vises side om side, og brugeren vælger. Der overskrives aldrig tavst.
- **Offline og fejl:** Ikke-gemte ændringer bliver i hukommelsen med status "Ændringer afventer". Brugeren kan se listen over dem, prøve igen eller downloade en nødkopi af filen. Lukkes fanen med ikke-gemte ændringer, advarer `beforeunload`. Der er ingen permanent offline-lagring af kildedata.
- **Backup** (§38): Der tages automatisk en kopi før masseimport, sammenfletning, masseændringer, skemamigrering og gendannelse, og desuden efter en indstillelig frekvens. I Dropbox gemmes kopierne i `/backup/` i app-mappen. Ved lokal fil gemmes de i en mappe, brugeren vælger, eller som download. Brugeren kan se, downloade og gendanne kopier og indstille opbevaringsperioden. Gendannelse tager selv en backup først.

---

## 5. Brugerflade

Følg §3–§8 og §40–§42. Det vigtigste:

- **Tre informationsniveauer** (§8). Hurtigvisning åbner fra lister og søgning uden at forlade oversigten. **Alle kildeprofiler åbner i simpel visning**, også efter at brugeren har brugt avanceret visning på en anden kilde. Omskifteren **Simpel | Avanceret** ligger på den enkelte kilde. Avanceret visning bruger faner på desktop og sammenfoldelige sektioner på mobil. Begge visninger bruger de samme data.
- **Tomme felter vises aldrig** på kontaktkort. "Vis alle kontaktoplysninger" vises kun, når der er flere end én.
- **Hurtig oprettelse** (§41) i et sidepanel. Kun et navn eller en midlertidig betegnelse er obligatorisk. Funktionen "Indsæt signatur eller kontakttekst" foreslår felter, som brugeren godkender. Dubletkontrollen kører, mens der tastes, og viser mulige match uden at blokere. Der er en knap til "Gem og opret næste".
- **Navne** (§9): flere mellemnavne, sammensatte efternavne, bindestreger og delvist kendte navne. Visningsnavnet genereres automatisk, men kan overstyres. Et samlet navnefelt foreslås delt op og kan rettes.
- **Kopieringsformater** (§28) genereres fra data og kan tilpasses under Indstillinger med skabeloner som `{titel} {fulde_navn} ({parti_forkortelse})`. Tomme led og parenteser fjernes automatisk.
- **Handlinger** bruger `tel:`, `sms:` og `mailto:`. Kopiering giver en kort bekræftelse.
- **Navigation:** Menupunkterne i §5 med den marineblå venstremenu, som kan minimeres, på desktop. På mobil er der en bundmenu (Kilder, Cases, Ny, Favoritter, Mere). Søgning kan nås fra alle sider. *Udviklet af RH · version 1.0* står nederst i menuen.
- **Tastatur:** Cmd/Ctrl+K åbner søgningen, Esc lukker, ↑↓ navigerer, og Enter åbner. Andre genveje må ikke kollidere med browserens genveje. Oversigten over genveje åbnes med `?`.

### Visuelt design

- Mørk marineblå venstremenu (cirka `#0f1e36`), lys neutral baggrund (`#f5f6f8`), hvide flader, blå accent (`#2563eb`), grøn ved succes, orange ved advarsler og rød ved fejl. Status markeres altid også med tekst eller ikon. Mørk tilstand følger systemet og kan vælges manuelt. Alle farver ligger som CSS-tokens.
- Diskrete skygger, afrundede hjørner (8–12 px), god luft og et tydeligt hierarki. Få badges, få store dashboardbokse og ingen gradienter.
- **Det må ikke ligne et regneark eller et CRM-system.** Tag udgangspunkt i Apples Kontakter: navn, titel og nummer øverst, og resten efter behov.
- Tilgængelighed efter §43: semantisk HTML, synligt fokus, labels, kontrast efter WCAG AA, tekstforstørrelse og `prefers-reduced-motion`.

---

## 6. Søgning

Søgningen er appens vigtigste funktion (§21). Byg en egen indeksbaseret søgemotor i hukommelsen, så hvert resultat kan forklare, hvorfor det matcher:

- Normalisering: små bogstaver, diakritiske tegn, æ/ae, ø/oe og å/aa begge veje, samt telefonnumre uden mellemrum, bindestreger og landekode (`+45`/`0045`).
- Præfikssøgning, stavefejl (Damerau-Levenshtein med en tolerance, der afhænger af ordlængden), synonymer og forkortelser fra arket `Synonymer` og flere søgeord med OG-logik.
- Søgningen dækker alle felter i §21, inklusive tidligere navne og titler, kontakthistorik, anvendelser, cases og artikler.
- **Rangering:** præcist navn → telefonnummer eller e-mail → titel og organisation → ekspertise, emneord og erfaringer → noter og historik.
- **Matchforklaring** på hvert resultat, for eksempel "Ekspertise: *kommunal skoleøkonomi*", "Case: Forældre på lukningstruet skole" eller "Anvendt 12.03.2026: Skolelukninger i Næstved".
- Arkiverede og slettede kilder er udeladt, medmindre et filter siger andet.
- **Krav til hastighed:** under 100 ms pr. søgning med 5.000 kilder og 20.000 registreringer, og debouncing ved indtastning.
- "Find lignende kilder" (§23) vægter fælles emneord, stofområder, roller, geografi, organisationer og ekspertise og begrunder hvert forslag. Varianten "Ikke anvendt for nylig" sorterer kilder, der er brugt for nylig, fra.

---

## 7. Import, eksport og dubletter

- **Import** (§25) følger guiden i 12 trin. Formater: vCard 2.1, 3.0 og 4.0 (ombrudte linjer, QUOTED-PRINTABLE, CHARSET og mange kontakter pr. fil), Outlook CSV på dansk og engelsk, Google CSV (`Phone 1 - Type` osv.), generisk CSV (automatisk genkendelse af separator og tegnsæt: UTF-8 med og uden BOM, UTF-16 og Windows-1252), XLSX, indsatte tabeller og indsat kontakttekst eller signatur.
- Importen bevarer mellemnavne, flere numre og e-mails, titler og organisationer. Den overskriver aldrig noter, historik, cases eller ekspertise. Alle importerede rækker får et `import_id`. **Fortrydelse** fjerner rækker fra importen, som ikke er ændret siden, og spørger om rækker, der er ændret. Feltopdateringer rulles kun tilbage, hvis feltet ikke er ændret siden.
- **Dubletkontrol** (§26) sammenligner normaliserede telefonnumre, e-mails, navne med og uden mellemnavne, alternative stavemåder, organisation og titel. Den viser en begrundelse og sammenfletter aldrig automatisk. Ved sammenfletning sammenlignes felterne side om side, alle forskellige numre og e-mails bevares, og alle relationer flyttes til den bevarede profil. Den anden profil går i papirkurven med en henvisning til den bevarede.
- **Eksport** (§27): vCard 3.0 som standard og 4.0 som valgmulighed. Teknisk: CRLF, linjeombrydning ved 75 oktetter, korrekt escaping, mellemnavne i `N`-feltets felt for yderligere navne, `TYPE=WORK,CELL` osv. og egne etiketter som `itemN.X-ABLabel` til Apple. Derudover Outlook CSV, Google CSV, generisk CSV, XLSX, JSON (fuld, med ID'er) og printvenlig liste/PDF. Brugeren vælger felter. **Private kontaktoplysninger, numre, der ikke må eksporteres, og journalistiske noter er udeladt som standard.** Hver eksport registreres i `Eksportlog`.
- **Formelinjektion** (§37): Værdier, der starter med `=`, `+`, `-`, `@`, tabulator eller CR, skrives altid som tekstceller i XLSX og præfikses med `'` i CSV-eksport. Importerede værdier behandles aldrig som formler eller HTML.

---

## 8. Sikkerhed og kildebeskyttelse

- **`_headers`:** `Content-Security-Policy` uden inline-scripts og med `connect-src` begrænset til Dropboxs API- og indholdsdomæner, `X-Robots-Tag: noindex, nofollow, noarchive`, `Referrer-Policy: no-referrer`, `X-Content-Type-Options: nosniff`, `Permissions-Policy` og `Cache-Control: no-store` på HTML. Indsæt desuden `<meta name="robots" content="noindex, nofollow, noarchive">`. Noindex er ikke adgangsbeskyttelse, og det skal stå i sikkerhedsbeskrivelsen.
- Al output escapes. Links tillades kun med `http`, `https`, `mailto` og `tel`. Importfiler valideres for størrelse, type og struktur.
- **Logs** (ændringslog, eksportlog og diagnostik) indeholder ID'er og feltnavne, men ingen telefonnumre, e-mails eller notetekst. Diagnostikfunktionen (§46) viser skemaversion, antal rækker pr. ark, valideringsfejl og lagringsstatus, men ingen kildeoplysninger.
- **Advarsler:** Der vises en tydelig advarsel ved særligt følsomme oplysninger (helbred, sager om børn, sociale forhold og lignende i case- og erfaringsfelter) og ved forsøg på at registrere fortrolige eller anonyme kilder.
- Sletning: papirkurv, gendannelse, permanent sletning med bekræftelse og konfigurerbare slettefrister for papirkurv og backups.
- Ingen tredjepartstracking. Ingen data forlader browseren, undtagen til den valgte lagringsplacering.
- Sikkerhedsbeskrivelsen skal ærligt forklare, hvad løsningen ikke beskytter imod: Excel-filen er ukrypteret på Dropbox og på disken, og en kompromitteret enhed giver adgang til data.

---

## 9. Demodata

Lever `demo/kildekartotek-demo.xlsx` og en generator, der kan genskabe filen. Brug tydeligt fiktive personer og et fiktivt geografisk område: Mindst 40 kilder af alle typer i §47, 10 organisationer med over- og underorganisation, 8 cases, kontakthistorik, anvendelser, opfølgninger, samlinger og favoritter. Kontaktoplysninger: `@example.com`/`@example.org` og ikke-opkaldsbare numre (fx `+45 00 00 01 23`). Brug ingen virkelige personer. Alle demorækker får `import_id = demo`, så de kan slettes uden at røre brugerens egne data.

---

## 10. Test

- **Vitest** til logik: navneopdeling, normalisering, søgning og matchforklaringer, rundtur gennem vCard-parser og -generator (også med mellemnavne og flere numre), CSV-formater, formelinjektion, flettelogik ved konflikter, fortrydelse af import, sammenfletning af dubletter, migrering og validering af manuelt redigerede filer.
- **Playwright** i Chromium og WebKit (desktop og iPhone-viewport) til acceptkriterierne i §49 med en mock-adapter, der kan simulere skrivefejl, eksterne ændringer og offline.
- Generér vCard-testfiler, og beskriv manuel kontrol i Apple Kontakter, iPhone, Outlook og Google Kontakter.
- Tests mod rigtig Dropbox, på rigtige telefoner og mod hosting markeres som **manuelle**, med en præcis fremgangsmåde.
- Dokumentér hver test som bestået, ikke bestået eller ikke gennemført, med årsag. **Påstå aldrig, at noget er testet, hvis det ikke er.**

---

## 11. Leverancer

1. Komplet kildekode i repoet og et build, der kan lægges direkte på Cloudflare Pages.
2. `demo/kildekartotek-demo.xlsx` og en tom skabelon `kildekartotek.xlsx`.
3. `docs/`: beslutninger, datamodel med dokumenteret arkstruktur, arkitektur (inklusive design af den senere fælles serverløsning), sikkerhedsbeskrivelse og testrapport.
4. `LAESMIG.md` på dansk: installation, hosting på Cloudflare Pages, opsætning af Dropbox-app trin for trin, vejledninger til import, eksport, backup og gendannelse, brugervejledning (fx "Sådan finder du en ekspert", "Sådan registrerer du en kildeanvendelse" og "Sådan får du kilder over på iPhone"), tastaturgenveje, antagelser, kendte begrænsninger og versionshistorik.
5. Testsuiten og demodatageneratoren.

Version: **1.0.0**. Al tekst i brugerfladen og alle fejlbeskeder er på dansk og fortæller, hvad brugeren kan gøre.

Start med fase 0.
