# 00 – Beslutningslog

Kildekartotek 1.0.0 · fase 0 · december 2026

Dette dokument går forud for alle andre kilder i repoet (se `docs/udviklingsprompt.md`, afsnit 0). Det samler de konflikter og risici, gennemgangen af `docs/kravspecifikation.md` har vist, og de beslutninger, der er truffet. Hver beslutning har et nummer (B-xx), så kode, tests og senere dokumenter kan henvise til den.

Status: **Godkendt 10.12.2026.** Svarene på spørgsmålene står i afsnit 5 og er indarbejdet i beslutningerne.

---

## 1. Konflikter i kravspecifikationen

| # | Konflikt | Afsnit | Løsning |
|---|---|---|---|
| K-01 | Fælles brug med adgangskontrol på serveren kræver en backend, men løsningen skal kunne køre uden database og med Excel som eneste datakilde. | §36, §44, §34 | B-01, B-02 |
| K-02 | Offline-arbejde kræver lokal lagring, men følsomme kildeoplysninger må ikke gemmes ukrypteret i browserens permanente lager. | §35, §39 | B-07 |
| K-03 | Ændringshistorik og kontrolleret gendannelse kræver gamle værdier, men logs må ikke unødigt indeholde fortrolige kontaktoplysninger. | §32, §37 | B-12 |
| K-04 | Den interaktive netværksgraf kræves i §19, men står som efterfølgende udvidelse i §48. | §19, §48 | B-03 |
| K-05 | PDF-eksport ønskes, men et PDF-bibliotek er tungt og giver dårlig dansk typografi. | §27 | B-04 |
| K-06 | Profilbilleder og dokumentation ønskes, men billeder og dokumenter må ikke ligge i Excel-filen, og særskilt beskyttet fillagring findes ikke uden backend. | §9, §45 | B-05 |
| K-07 | Excel-filen skal kunne redigeres manuelt, men ID'er og relationer skal være robuste. | §33 | B-10, B-11 |
| K-08 | Fortrydelse af en import må ikke overskrive senere ændringer, men importen kan have opdateret eksisterende kilder. | §25 | B-15 |
| K-09 | "Alle funktioner, der fremstår aktive, skal virke" kolliderer med en menu, der nævner Administration, Netværk og fire lagringstyper. | §5, §51 | B-01, B-03, B-02 |
| K-10 | Søgning med stavefejl og synonymer skal virke uden betalt AI-tjeneste og på flere tusinde kilder. | §21, §45 | B-16 |
| K-11 | Kartoteket skal kunne indeholde casepersoners livsomstændigheder (ofte helbred, sociale forhold, børn), men dataminimering og kildebeskyttelse er ufravigelige. | §13, §37 | B-19 |
| K-12 | Excel-filen er "autoritativ", men hele projektmappen skal skrives ved hver ændring, hvilket kan blive langsomt og give samtidighedskonflikter. | §34, §45 | B-08, B-09 |
| K-13 | iPhone er en central platform, men Safari på iOS understøtter ikke File System Access API. | §34A, §39 | B-02 |

---

## 2. Beslutninger

### Omfang

**B-01 · Version 1.0 er et personligt kartotek med én bruger.**
En statisk webapp kan ikke håndhæve, at en bruger ikke kan læse en anden brugers personlige poster: Hele Excel-filen ligger i browseren. Datamodellen indeholder `Brugere`, `oprettet_af`, `ændret_af`, `ejer_id`, `synlighed` og `ansvarlig_journalist_id` fra start, så flerbrugerversionen ikke kræver en datamigrering af betydning. Menupunktet *Administration* vises ikke i 1.0. Indstillinger for kategorier, kildetyper, roller og egne felter ligger under *Indstillinger*, da den ene bruger er sin egen administrator.
Den fælles redaktionsversion (central PHP-lagring hos Simply.com) beskrives som design i `docs/02-arkitektur.md`, afsnit 11.

**B-02 · Lagring i 1.0: lokal fil og Dropbox.**
- *Lokal fil* bruger File System Access API (Chrome, Edge, Opera på desktop) og husker filhåndtaget.
- *Upload og download* er fallback i Safari og Firefox. Status viser ærligt, at filen skal erstattes manuelt.
- *Dropbox* er den primære løsning på tværs af Mac, pc og iPhone.
- *Webhotel* og *OneDrive/SharePoint* findes kun som adapter-interface og dokumentation og vises ikke i brugerfladen.

**B-03 · Netværk vises som liste i 1.0.** Menupunktet *Netværk* viser relationer som en filtrerbar liste med fra, relation, til, periode og verificering. Grafen bygges i en senere version, og datamodellen ændres ikke for den.

**B-03a · Forbindelser i kartoteket (1.20).** *Netværk* har en ekstra visning, der viser forbindelser mellem kilder ud fra fakta, der allerede står i kartoteket: samme organisation (nuværende eller tidligere), samme nuværende udvalg, samme case og samme artikel. Visningen har en stjernetegning af én kildes forbindelser. Forbindelserne beregnes hver gang siden vises og gemmes aldrig. De står adskilt fra de dokumenterede relationer og kaldes ikke relationer. Princippet om, at appen ikke selv registrerer relationer, gælder stadig: En forbindelse bliver kun til en relation, når brugeren selv gemmer den (formularen udfyldes med fra, til og grundene, verificering *ikke verificeret*). Engangskilder og kilder i papirkurven indgår ikke.

**B-04 · PDF via udskrift.** Eksportformatet "PDF / printvenlig liste" åbner et udskriftslayout og browserens udskriftsdialog. Dialogen forklarer, at man vælger "Gem som PDF".

**B-05 · Ingen filer i 1.0.** Profilbilleder vises som initialer med en stabil farve afledt af ID'et. *Dokumentation* er henvisninger (titel, URL eller fysisk/digital placering, dato, note).

**B-06 · Statistik i 1.0 er opgørelserne i §30** med periode- og stofområdefilter. Filtrering pr. journalist og redaktion kommer med flerbrugerversionen.

### Lagring og dataintegritet

**B-07 · Kildedata ligger kun i hukommelsen.**
Kildedata skrives aldrig til localStorage, sessionStorage, IndexedDB, Cache Storage eller service worker-cache. Følgende må ligge i browseren:
- Personlige indstillinger uden kildedata (tema, layout, kolonner).
- Filhåndtaget til den lokale fil (IndexedDB, indeholder ikke data).
- Dropbox App key og eventuelt refresh token (se B-14).

Offline betyder derfor: Appen åbner (service worker cacher kun statiske filer), den lokale fil kan bruges som normalt, og ved Dropbox bliver ikke-gemte ændringer i hukommelsen med status *Ændringer afventer*, en liste over dem, *Prøv igen*, *Download nødkopi* og advarsel ved lukning af fanen.

**B-08 · Hele projektmappen skrives ved hver lagring.** Ændringer samles og gemmes ca. 1,5 sekunder efter den sidste ændring. Komprimeringen sker asynkront med browserens `CompressionStream`, så brugerfladen ikke fryser. Viser målingen i fase 6, at det ikke er nok, flyttes serialiseringen til en worker, der oprettes fra en blob i samme fil. Mål: lagring under 2 sekunder med 5.000 kilder og 20.000 registreringer.

**B-09 · Konflikter flettes på række- og feltniveau.** Den sidst indlæste version er fælles basis. Ændringer i forskellige rækker eller forskellige felter i samme række flettes automatisk og vises i en kvittering. Samme felt ændret begge steder, eller en række slettet ét sted og ændret et andet, giver en konfliktdialog med versionerne side om side. Algoritmen står i `02-arkitektur.md`, afsnit 5.

**B-10 · Validering ved hver indlæsning.** Ark, kolonneoverskrifter, ID-format og -entydighed, referencer, værdilister og datoformater kontrolleres. Er filen ændret uden for appen (kontrolsummen i `Metadata` passer ikke), vises en valideringsrapport. Intet rettes stiltiende. Rækker uden ID kan få et ID efter godkendelse. Ukendte kolonner bevares uændret ved skrivning.

**B-11 · ID'er er præfiks + ULID**, fx `kil_01JEXG4S8Q3W2Y5V7B9N0M1K2P`. ULID kan sorteres efter oprettelsestid og genereres uden server. Cases får desuden et læsbart nummer (`CASE-0001`).

**B-12 · Ændringsloggen er en del af data, ikke en log.** `Ændringslog` gemmer gamle og nye værdier, så tidligere oplysninger kan gendannes. Arket ligger i samme fil og har samme beskyttelse som resten af data. Slettes en kilde permanent, slettes værdierne i dens ændringslog også, og kun hændelsen ("kilde slettet permanent") står tilbage. Ændringsloggen har en indstillelig slettefrist (standard 24 måneder). Diagnostik og eksportlog indeholder aldrig kontaktdata eller notetekst.

**B-13 · Datoer og tidspunkter gemmes som ISO 8601-tekst** (`2026-12-09`, `2026-12-09T14:32:05Z`), ikke som Excels serielle datoer, for at undgå tidszone- og formatfejl ved manuel redigering. Ufuldstændige datoer er tilladt, hvor det giver mening (`2019`, `2019-08`), fx i tilknytninger.

**B-14 · Dropbox.** OAuth 2 med PKCE, adgangstypen *App folder*, og en Dropbox-app, der kun bruges til Kildekartotek. App key indtastes i appen og skjules derefter. "Husk login på denne enhed" er **slået til** som standard og gemmer refresh token i localStorage på enheden. Slår brugeren den fra, ligger tokenet kun i sessionStorage, og brugeren logger ind ved hver ny browsersession. Konsekvensen (et stjålet refresh token giver adgang til filen) står i sikkerhedsbeskrivelsen.

### Funktioner

**B-15 · Fortrydelse af import.** Alle rækker, en import opretter eller ændrer, får `import_id`, og alle feltændringer står i `Ændringslog` med `batch_id = import_id`. Fortrydelse:
- sletter oprettede rækker, hvis `version` ikke er steget siden importen, og spørger ellers pr. række,
- ruller feltændringer tilbage, hvis feltet stadig har den importerede værdi, og springer dem ellers over med en besked,
- tager en backup først og markerer importen som *fortrudt* eller *delvist fortrudt*.

**B-16 · Egen søgemotor i hukommelsen.** Fuse.js bruges ikke. En egen indeksbaseret motor giver matchforklaringer pr. felt, telefonnormalisering, danske stavevarianter og synonymer og er hurtigere på store datamængder. Design i `02-arkitektur.md`, afsnit 6.

**B-17 · Dynamiske kildefelter er brugerfelter.** Felterne for politikere, eksperter, casepersoner, pressekontakter, erhvervs- og foreningskilder (§13) oprettes som standarddefinitioner i `Brugerfelter` med `standard = ja`. Brugerens egne felter bruger samme mekanisme. Standardfelter kan skjules, men ikke slettes, fordi kopieringsformater og eksport bruger dem (fx `parti_forkortelse`).

**B-18 · Navnelogik.** `fornavn`, `mellemnavne` (ét felt, ét eller flere navne adskilt af mellemrum) og `efternavn` (må indeholde mellemrum og bindestreger). Det automatiske visningsnavn er `fornavn mellemnavne efternavn`. Er kun en del af navnet kendt, bruges det, der findes. Er intet navn kendt, kræves en midlertidig betegnelse (`visningsnavn_bruger`). Ved opdeling af et samlet navn foreslås sidste ord som efternavn. Kendte danske mønstre for sammensatte efternavne (bindestreg, *von/van/de* foran efternavnet) håndteres, og forslaget kan altid rettes.

**B-19 · Advarsler om følsomme oplysninger.** Felter, der typisk indeholder følsomme oplysninger (personlige erfaringer, livsomstændigheder, baggrund på cases og erfaringskilder), viser en diskret, men tydelig advarsel første gang, de udfyldes på en kilde. Kilder og cases kan markeres som *følsomme*. De vises så med et neutralt mærke og udelades altid fra eksport, medmindre brugeren aktivt vælger dem. Ved oprettelse vises en kort, faststående besked om, at fortrolige og anonyme kilders identitet ikke må registreres i Kildekartotek.

**B-20 · Kopieringsformater** er skabeloner med pladsholdere (`{fulde_navn}`, `{titel}`, `{organisation}`, `{parti_forkortelse}` …). Tomme pladsholdere fjernes sammen med tilhørende parenteser, kommaer og mellemrum.

### Teknik

**B-21 · Én HTML-fil uden byggetrin (ændret 10.12.2026).** Appen er én `index.html` med al HTML, CSS og JavaScript, i samme stil som brugerens øvrige værktøjer (fx 112-overblik). Ingen Node, ingen bundler, intet framework. Koden er delt i tydelige afsnit i filen (skema, XLSX, datalager, lagring, gem-flow, backup, validering, demodata, brugerflade), så adskillelsen fra §44 bevares inde i filen. Ved siden af ligger kun `test.html` (tests i browseren) og `robots.txt`. Senere faser kan tilføje `manifest.webmanifest`, ikoner og en service worker til PWA.

**B-22 · Ingen eksterne biblioteker.** Appen læser og skriver selv XLSX (B-27). Ikoner er indbyggede SVG'er i Lucide-stil. CSV, vCard og diagrammer skrives også selv i senere faser. Der hentes intet fra CDN'er, så ingen tredjepart ser, at appen bruges.

**B-23 · Hosting på GitHub Pages** fra repoet `roberthendel-dk/kildekartotek`. GitHub Pages kan ikke sætte HTTP-headere, så beskyttelsen sker i HTML'en og ved siden af:
- `<meta name="robots" content="noindex, nofollow, noarchive">` og `googlebot` tilsvarende på alle sider.
- `robots.txt` med `Disallow: /`.
- `<meta http-equiv="Content-Security-Policy">`, der kun tillader appens egen kode og forbindelser til Dropbox' API (inline-scripts er nødvendige i én fil).
- `<meta name="referrer" content="no-referrer">`.
Noindex og robots.txt er ikke adgangsbeskyttelse (§37). Data ligger aldrig på GitHub. Arbejdsbud på eget domæne: `kilder.roberthendel.dk` (A-04), som kan pege på GitHub Pages.

**B-24 · Systemets fontstak.** Ingen eksterne eller selvhostede fonte. På Apple-enheder giver det San Francisco, som passer til Apple-inspirationen i §4.

**B-25 · Kolonnenavne i Excel er snake_case uden æ, ø og å** (`aendret`, `primaer`), så de er robuste i CSV-eksport, formler og kode. Arknavne følger kravspecifikationen og må indeholde æ, ø og å.

**B-31 · Telefonbog på iPhone via egen CardDAV-server (1.21).** Brugeren har godkendt, at kildernes navne, telefonnumre, e-mails, organisation og stilling forlader browseren til brugerens eget webhotel (Simply.com, `tools.roberthendel.dk/kildekort`) og derfra til iPhone. Det er en bevidst undtagelse fra princippet om, at data kun ligger i Excel-filen (B-07). Afgrænsning:
- Webappen laver telefonbogen og krypterer den i browseren med AES-256-GCM. Nøglen afledes med PBKDF2-SHA256 (150.000 iterationer) af telefonens adgangskode (ca. 124 bit, vises kun ved opsætning). Serveren gemmer kun den krypterede telefonbog, et salt og kontrolværdier. Den dekrypterer kortvarigt i hukommelsen, når telefonen logger ind.
- Med kommer alle kilder med mindst ét nummer eller én mail, også følsomme, arkiverede og engangskilder samt private numre og mails (brugerens valg). Kilder i papirkurven holdes ude. Noter, historik, kategorier og andre felter kommer aldrig med.
- Telefonbogen opdateres automatisk efter hver vellykket lagring og kort efter, at filen er åbnet, men kun hvis indholdet er ændret.
- Serveren er skrivebeskyttet: alle skrivemetoder afvises med 403. Kan telefonbogen ikke læses, svarer den 503 og aldrig en tom adressebog. Forkerte login-forsøg spærres efter 10 forsøg i 15 minutter.
- Serveradressen, krypteringsnøglen og upload-nøglen gemmes i arket Indstillinger i Excel-filen, så alle brugerens enheder kan opdatere telefonbogen. Den, der har Excel-filen, kan derfor også skrive til telefonbogen. Det svarer til, at filen i forvejen indeholder alle data i klar tekst.
- Webappens CSP tillader `https://tools.roberthendel.dk` i `connect-src`. Serverens CORS tillader kun `https://roberthendel-dk.github.io`.

**B-27 · Egen XLSX-motor.** Appen læser og skriver `.xlsx` med egen kode: ZIP via browserens indbyggede `DecompressionStream`/`CompressionStream` (deflate-raw) og XML via `DOMParser`. Læseren forstår delte strenge, indlejrede strenge, formatteret tekst, tal, logiske værdier og formler med gemt værdi, så filer gemt af Excel, Numbers og LibreOffice kan åbnes. Skriveren bruger kun tekstceller (`inlineStr`) med talformatet Tekst (`@`) på alle kolonner, frosset overskriftsrække og autofilter. Den skriver aldrig formler. Kræver Safari 16.4+, Chrome/Edge 103+ eller Firefox 113+.


### Demodata

**B-26 · Demodata kan fjernes med ét klik.** Alle demorækker i alle ark har `import_id = demo`. Under *Indstillinger → Demodata* findes:
- *Indlæs demodata* (kun i en tom eller ny fil).
- *Slet alle demodata*: viser antal rækker pr. ark, tager en backup, fjerner permanent alle rækker med `import_id = demo` i alle ark og deres poster i `Ændringslog`, og fjerner relationer og favoritter, der peger på demorækker, også hvis brugeren selv har oprettet dem. Brugerens egne kilder, cases og organisationer røres ikke. Har brugeren ændret en demokilde, slettes den alligevel, men står på listen i bekræftelsen.
- Mens filen indeholder demodata, vises et diskret mærke *Demodata* i topbjælken.

---

## 3. Risici

| # | Risiko | Konsekvens | Afhjælpning |
|---|---|---|---|
| R-01 | Excel-filen bliver stor (mange registreringer, lang ændringslog). | Langsom indlæsning og lagring. | Worker, slettefrist på ændringslog, måling i fase 6 med 5.000 kilder. |
| R-02 | Brugeren redigerer filen i Excel, mens appen har den åben. | Konflikt. | Revisions- og kontrolsumtjek før hver skrivning, fletning (B-09). |
| R-03 | Excel ændrer telefonnumre til tal eller datoer ved manuel redigering. | Tabte foranstillede nuller. | Celler skrives som tekst med format `@`. Validering markerer tal i tekstkolonner. |
| R-04 | Dropbox-token stjæles fra en kompromitteret enhed. | Adgang til hele kartoteket. | App folder-adgang, mulighed for kun sessionStorage, vejledning om at tilbagekalde adgang i Dropbox. |
| R-05 | vCard tolkes forskelligt af Apple, Google og Outlook. | Mellemnavne eller typer går tabt. | vCard 3.0 som standard, `X-ABLabel` til Apple, manuel kompatibilitetstest med testfiler. |
| R-06 | Ukrypteret Excel-fil på Dropbox og disk. | Data kan læses af den, der får adgang til filen. | Dokumenteret i sikkerhedsbeskrivelsen. Fortrolige kilder registreres ikke (B-19). |
| R-07 | Safari rydder data for webapps, der ikke er brugt i syv dage. | Dropbox-login og indstillinger forsvinder. | Ingen data går tabt (Excel er autoritativ). Login gentages. |
| R-08 | Brugeren tror, en download er gemt i den rigtige fil. | Arbejde går tabt mellem enheder. | Status *Downloadet – erstat den gamle fil*, aldrig *Alle ændringer gemt*, ved upload/download. |

---

## 4. Antagelser

- A-01: Kildekartotek bruges i første omgang af én journalist på Mac, pc og iPhone.
- A-02: Kartoteket når op til ca. 5.000 kilder og 20.000 kontakt- og anvendelsesregistreringer.
- A-03: Brugeren har en Dropbox-konto og kan oprette en Dropbox-app (gratis).
- A-04: Domænet er ikke valgt endnu. `kilder.roberthendel.dk` er arbejdsbud og bruges i dokumentationen. Domænet er en indstilling, ikke hardkodet.
- A-05: Demodata bruger det fiktive område *Strandby Kommune* i *Region Sydkysten* og fiktive partier, foreninger og virksomheder.

---

## 5. Svar på spørgsmål (10.12.2026)

1. **Én bruger i 1.0:** Bekræftet. B-01 gælder.
2. **Dropbox-login:** "Husk login på denne enhed" er slået til som standard (B-14).
3. **Domæne:** Ikke valgt. `kilder.roberthendel.dk` bruges som arbejdsbud (A-04).
4. **Fiktiv geografi:** *Strandby Kommune* godkendt. Demodata skal kunne fjernes nemt (B-26).
5. **Mockups:** Retningen er godkendt.
