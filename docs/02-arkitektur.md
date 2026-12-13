# 02 – Teknisk arkitektur

Kildekartotek 1.0.0 · fase 0

---

## 1. Overblik

Kildekartotek 1.0 er én HTML-fil (`index.html`) med al HTML, CSS og JavaScript, der kører helt i browseren (B-21). Den har ingen egen server, ingen database og ingen eksterne biblioteker. Data ligger i `kildekartotek.xlsx` hos brugeren: på disken eller i Dropbox.

```
┌──────────────────────── Browser ───────────────────────────┐
│  UI (DOM)     ──►  Datalager (hukommelse)  ◄──  Søgemotor   │
│                       │      ▲                               │
│              ændringskø│      │indlæsning                    │
│                       ▼      │                               │
│            XLSX (egen kode): læs · valider · skriv           │
│                       │      ▲                               │
│              StorageAdapter-interface                        │
│     ┌───────────────┬──────────────┬─────────────────┐      │
│     │ LokalFil      │ UploadDownload│ Dropbox         │      │
└─────┼───────────────┼──────────────┼─────────────────┼──────┘
      ▼               ▼              ▼
   Disk (FSA)     Download-mappe   Dropbox /Apps/Kildekartotek/
```

GitHub Pages leverer kun `index.html`. Ingen kildedata passerer GitHub.

---

## 2. Afsnit i index.html

Kravspecifikationens §44 kræver adskilte funktioner. I én fil sker adskillelsen med tydeligt markerede afsnit, der hver eksporterer sine funktioner på det globale objekt `KK` (så `test.html` kan teste dem):

| Afsnit | Ansvar |
|---|---|
| `KK.util` | ULID, tidspunkter, SHA-256, debounce, `h()` til sikker DOM-opbygning. |
| `KK.skema` | Alle ark, kolonner, præfikser, værdilister, fremmednøgler og standarddata. |
| `KK.xlsx` | ZIP-læser og -skriver, læsning og skrivning af projektmappen (B-27). |
| `KK.model` | Afledte felter (visningsnavn, sorteringsnavn, normaliserede numre), navneregler. |
| `KK.store` | Datalager i hukommelsen: rækker pr. ark, indeks på `id`, opret/ret/slet/gendan, ændringslog, ændringskø. |
| `KK.validering` | Kontrol ved indlæsning og valideringsrapport. |
| `KK.migrering` | Skemaversioner. |
| `KK.lager` | Lagringsadaptere: `lokal-fil`, `upload-download`, `dropbox`. |
| `KK.sync` | Gem-flow, lagringsstatus, konfliktfletning, nødkopi. |
| `KK.backup` | Backup før risikable handlinger, frekvens, opbevaring, gendannelse. |
| `KK.demo` | Demodata: indlæs og slet (B-26). |
| `KK.ui` | Navigation, sider, dialoger, tema, lagringsstatus. |
| `KK.kilder` / `KK.kildeUI` | Kilder: formularer, gem, dubletkontrol, kopiformater / kildeliste, kontaktkort, paneler. |
| `KK.soeg` / `KK.soegUI` | Søgemotor, filtre, gemte søgninger, samlinger, emneord / søgepalet og filterpanel. |
| `KK.arbejde` / `KK.arbejdeUI` | Kontaktlog, anvendelse, cases, organisationer, relationer, opfølgninger, indbakke, overblik. |
| `KK.indlaes` | Import: tegnsæt, CSV, vCard, Excel, feltmatch, kvalitet, dubletter, forhåndsvisning, fortrydelse. |
| `KK.eksport` | vCard, CSV, Excel, JSON og printvenlig liste. |
| `KK.flet` | Dubletpar og sammenfletning. |
| `KK.udvekslingUI` | Importguide, eksportpanel og dubletside. |
| `KK.statistik` / `KK.kvalitet` / `KK.fase6UI` | Statistik, datakvalitet, tastaturgenveje, app-installation. |

Kildefilerne ligger som dele (`00-head.html`, `10-util-skema.js` …), der sættes sammen til `index.html` med `cat`. Det er det eneste "byggetrin", og resultatet er en almindelig HTML-fil.

Regel: Kun `KK.lager` taler med netværk eller filsystem. Kun `KK.xlsx` kender til Excel-formatet. Brugerfladen læser og skriver altid gennem `KK.store`.

---

## 3. Lagringsadaptere

```ts
interface FilVersion {
  rev: string;            // Dropbox: rev. Lokal fil: `${lastModified}-${size}`.
  aendret: string;        // ISO-tidspunkt
  stoerrelse: number;
}

interface StorageAdapter {
  readonly id: 'lokal-fil' | 'upload-download' | 'dropbox' | 'webhotel' | 'graph';
  readonly kanSkriveDirekte: boolean;      // false for upload-download
  tilknyt(): Promise<void>;                // vælg fil / log ind
  status(): Promise<FilVersion | null>;    // hurtig kontrol uden at hente indhold
  laes(): Promise<{ data: ArrayBuffer; version: FilVersion }>;
  skriv(data: ArrayBuffer, forventet: FilVersion):
    Promise<{ ok: true; version: FilVersion } | { ok: false; aarsag: 'konflikt' | 'adgang' | 'offline' | 'plads' | 'ukendt'; besked: string }>;
  backups: {
    gem(navn: string, data: ArrayBuffer): Promise<void>;
    liste(): Promise<{ navn: string; tidspunkt: string; stoerrelse: number }[]>;
    hent(navn: string): Promise<ArrayBuffer>;
    slet(navn: string): Promise<void>;
  };
  frakobl(): Promise<void>;
}
```

### Lokal fil

- `showOpenFilePicker` / `showSaveFilePicker`. Filhåndtaget gemmes i IndexedDB (indeholder ingen data) og genbruges med `requestPermission` ved næste besøg.
- `skriv` kontrollerer først `getFile().lastModified` og størrelse mod `forventet`. Afviger de, returneres `konflikt`.
- Backups: Brugeren vælger en backup-mappe (`showDirectoryPicker`). Uden mappe tilbydes backups som download.

### Upload og download

- Fallback i Safari og Firefox. `skriv` udløser en download af den fulde fil med tidsstempel i navnet.
- Status er aldrig "Alle ændringer gemt", men "Downloadet kl. 14.32 – erstat den gamle fil".

### Dropbox

- OAuth 2 Authorization Code med PKCE, `token_access_type=offline`, adgangstypen *App folder* (`/Apps/Kildekartotek/`).
- Endpoints: `api.dropboxapi.com/oauth2/token`, `/2/files/get_metadata`, `content.dropboxapi.com/2/files/download`, `/2/files/upload` med `mode: {".tag": "update", "update": rev}`. Svarer Dropbox med konflikt (409 `path/conflict`), returnerer adapteren `konflikt`.
- Backups i `/Apps/Kildekartotek/backup/kildekartotek-YYYYMMDD-HHmmss-<årsag>.xlsx`.
- Tokens: access token i hukommelsen. Refresh token i localStorage, når "Husk login på denne enhed" er slået til (standard), ellers kun i sessionStorage (B-14). App key i localStorage, skjult i brugerfladen efter indtastning.
- Kontrol for eksterne ændringer: `get_metadata` ved fokus på fanen og hvert 60. sekund, mens appen er åben.

### Webhotel og Microsoft Graph (stubs)

Interfacet er det samme. Adapterne implementeres ikke i 1.0 og registreres ikke i brugerfladen. Se afsnit 11.

---

## 4. Indlæsning og lagring

**Indlæsning**

1. Adapteren læser filen.
2. XLSX-afsnittet parser projektmappen, kontrollerer skemaversion, kører eventuelle migreringer (efter backup), validerer og beregner kontrolsummer.
3. Rækkerne bliver til almindelige objekter. `store/` bygger indeks, og `search/` bygger søgeindeks.
4. Den indlæste version gemmes som **basis** (rækker pr. ark og `id` med `version`) til konfliktfletning.

**Ændring**

1. UI kalder `store.aendr(ark, id, felter)`. Lageret opdaterer rækken, tæller `version` op, sætter `aendret` og `aendret_af` og tilføjer en post i ændringskøen og i `Ændringslog`.
2. Status skifter til *Ændringer afventer*.

**Lagring** (debounce 1,5 s, eller straks ved "Gem nu", sidevisning væk fra appen og før risikable handlinger)

1. Status: *Gemmer*.
2. Adapteren kaldes med `status()`. Er filen ændret udefra → fletning (afsnit 5).
3. XLSX-afsnittet serialiserer hele projektmappen (alle celler som tekst, ukendte kolonner bevares) og opdaterer `Metadata`.
4. `skriv` med forventet version. Først når adapteren svarer `ok`, tømmes ændringskøen, basis opdateres, og status bliver *Alle ændringer gemt · 14.32*.
5. Ved fejl: status *Lagring mislykkedes* eller *Offline* med årsag på dansk. Ændringskøen bevares. Brugeren kan se listen over ikke-gemte ændringer, prøve igen eller downloade en nødkopi.

Lagringsstatus (§35) er en tilstandsmaskine med tilstandene *Ingen fil · Excel tilknyttet · Alle ændringer gemt · Ændringer afventer · Gemmer · Synkroniserer · Offline · Adgang mangler · Konflikt registreret · Lagring mislykkedes*. Overgangene er dækket af enhedstests.

---

## 5. Konfliktfletning (B-09)

Givet basis `B`, lokale ændringer `L` (fra ændringskøen) og fjernversionen `R`:

```
for hver række-id i (L ∪ ændrede i R):
  b = B[id], l = L[id], r = R[id]
  hvis l findes og r.version == b.version:      brug l              (kun lokal ændring)
  hvis l ikke findes:                            brug r              (kun fjern ændring)
  hvis l findes og r er ændret:
    hvis r er slettet eller l er slettet:        KONFLIKT
    for hvert felt f:
      lokalt ændret = l[f] != b[f]; fjern ændret = r[f] != b[f]
      hvis kun lokalt:  resultat[f] = l[f]
      hvis kun fjern:   resultat[f] = r[f]
      hvis begge og l[f] != r[f]:  KONFLIKT på felt f
    version = max(l.version, r.version) + 1
nye rækker fra begge sider tages med (ULID giver ingen kollisioner)
```

- Uden konflikter: Fletningen gemmes straks, og brugeren ser en kvittering ("3 ændringer fra en anden enhed blev hentet ind").
- Med konflikter: Dialogen viser lokal og fjern værdi side om side pr. felt. Brugeren vælger. Der gemmes først, når alle konflikter er afgjort.
- Afledte kolonner indgår ikke i konfliktkontrollen. De beregnes efter fletning.
- Fletning tager altid en backup af fjernversionen først.

---

## 6. Søgemotor (B-16)

**Normalisering**: små bogstaver → Unicode NFKD → æ→ae, ø→oe, å→aa, ä→ae, ö→oe, ü→ue → fjern øvrige diakritiske tegn → del ved ikke-bogstaver og -cifre. Telefonnumre: fjern alt undtagen cifre, fjern `00`/`+` og landekode (`45`), gem både med og uden landekode.

**Dokumenter**: Én pr. kilde, case, organisation og artikel. Kildens dokument samler felter fra relaterede ark: navne og aliaser, kontaktoplysninger, nuværende og tidligere titler og organisationer, geografi, typer og roller, emneord og stofområder, journalistisk profil, brugerfelter, noter, kontakthistorik (emne og referat), anvendelser (emne, titel, vinkel, bidrag) og cases.

**Indeks**: Inverteret indeks `token → [(dokument, felt, position)]`, et sorteret tokenarray til præfikssøgning (binær søgning), og et indeks over tokens pr. længde og første bogstav til stavefejlskandidater.

**Søgning**:
1. Forespørgslen normaliseres og udvides med synonymer og forkortelser fra `Synonymer`.
2. Hvert søgeord matches eksakt, som præfiks (ord ≥ 2 tegn) og med stavefejl (Damerau-Levenshtein ≤ 1 for ord på 4–7 tegn, ≤ 2 for ord på 8+ tegn).
3. Flere søgeord kombineres med OG. Et dokument skal matche alle søgeord, i ét eller flere felter.
4. Score = Σ feltvægt × matchtype-vægt. Feltvægte: visningsnavn 100, aliaser 80, telefon/e-mail 90, titel og organisation 50, emneord 45, ekspertise og erfaringer 40, cases og anvendelser 30, noter og historik 15. Matchtype: eksakt 1,0, præfiks 0,7, synonym 0,6, stavefejl 0,5.
5. Matchforklaring: de to bedste felter pr. resultat med feltnavn og et uddrag, hvor det matchende ord er fremhævet.

**Filtre** kører på indeks pr. kolonne i `store/` og kombineres med søgningen som mængdeoperationer.

**"Find lignende kilder"**: vægtet overlap (Jaccard) på emneord, stofområder, roller, typer, kommune/region, organisationer og tokens fra ekspertise og erfaringer. Begrundelsen viser de konkrete fællesmængder ("3 fælles emneord: skolelukninger, kommunaløkonomi, folkeskole").

**Mål**: under 100 ms pr. forespørgsel med 5.000 kilder og 20.000 registreringer. Indekset opdateres inkrementelt ved ændringer.

---

## 7. Import og eksport

Pipeline for import: `fil → formatgenkendelse → parser → råposter → feltmatch → normalisering → validering → dubletkontrol → forhåndsvisning → massetildeling → backup → skrivning i én batch (import_id) → resultat`.

| Format | Genkendelse | Bemærkninger |
|---|---|---|
| vCard 2.1/3.0/4.0 | `BEGIN:VCARD` | Linjeombrydning, QUOTED-PRINTABLE, `CHARSET=`, grupper (`item1.TEL` + `item1.X-ABLabel`), flere kort pr. fil. `N` deles i efternavn; fornavn; mellemnavne; præfiks; suffiks. |
| Outlook CSV | Kolonner `First Name`/`Fornavn`, `Middle Name`/`Mellemnavn` | Dansk og engelsk Outlook. Ofte `;` og Windows-1252. |
| Google CSV | `Given Name` / `First Name` + `Phone 1 - Type` | Flere numre som nummererede kolonnesæt. |
| Generisk CSV | øvrige | Separator gættes (`;`, `,`, tab). Tegnsæt: BOM → UTF-8/UTF-16. Ellers UTF-8, med Windows-1252 som reserve ved ugyldige bytes. |
| XLSX | ZIP-signatur | Første ark eller valgt ark. |
| Indsat tabel | tabulatorer i tekst | Som CSV med tab. |
| Signatur / kontakttekst | øvrig tekst | Mønstre for e-mail, telefon, URL, titel- og organisationslinjer. Altid forslag til godkendelse. |

Eksport: vCard 3.0 (standard) og 4.0, Outlook CSV, Google CSV, generisk CSV, XLSX, JSON (fuld, med alle ID'er og relationer), ICS (opfølgninger) og printlayout. Alle CSV-celler beskyttes mod formelinjektion. Alle eksporter registreres i `Eksportlog`.

---

## 8. Sikkerhed i en statisk app

GitHub Pages kan ikke sætte HTTP-headere (B-23). I `<head>` på alle sider:

```html
<meta name="robots" content="noindex, nofollow, noarchive">
<meta name="googlebot" content="noindex, nofollow, noarchive">
<meta name="referrer" content="no-referrer">
<meta http-equiv="Content-Security-Policy" content="default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data: blob:; connect-src 'self' https://api.dropboxapi.com https://content.dropboxapi.com; worker-src 'self' blob:; base-uri 'none'; form-action 'self'; object-src 'none'">
```

`robots.txt` i roden: `User-agent: *` og `Disallow: /`.

`'unsafe-inline'` er nødvendig, fordi al kode ligger i én fil. Risikoen holdes nede ved, at data aldrig indsættes som HTML, og at CSP'en forhindrer, at noget sendes andre steder hen end til Dropbox.

- Brugerfladen bygges med en lille `h()`-hjælper, der sætter tekst med `textContent`. Data indsættes aldrig med `innerHTML`. Fremhævning i søgeresultater bygges som elementer, ikke HTML-strenge.
- Links fra data bliver kun til links, hvis de begynder med `http://` eller `https://`. Telefon og e-mail bruger `tel:`, `sms:` og `mailto:`.
- Import: maksimal filstørrelse (25 MB), værdier behandles som tekst.
- Formelinjektion: Ved CSV-eksport præfikses værdier, der starter med `=`, `@`, tab eller CR, med `'` – og `+`/`-`, når værdien ikke er et telefonnummer. XLSX skrives altid med tekstceller.
- Service workeren (`sw.js`) cacher kun `index.html`, manifest og ikoner. Den håndterer kun GET-forespørgsler til appens egen adresse og rører aldrig Dropbox. Siden hentes "netværk først", så nye versioner slår igennem. CSP'en har `manifest-src 'self'`.
- Ingen tredjepartsscripts, ingen analytics, ingen fejlrapportering til eksterne tjenester.

---

## 9. Ydeevne

- Kildelisten renderer i portioner, så lange lister ikke fryser siden.
- Søgning med debounce på 120 ms. Indekset ligger i hukommelsen.
- Afledte felter (seneste kontakt, seneste anvendelse, primær titel) caches i lageret og opdateres ved ændring.
- Målt med 5.000 genererede kilder og 20.000 registreringer: søgeindeks ca. 110 ms, søgning i gennemsnit ca. 15–20 ms. Import af 2.000 kontakter ca. 0,3 s (se `testrapport.md`).

---

## 10. Filer i repoet

```
kildekartotek/
├── index.html            hele appen
├── sw.js                 service worker (kun appens egne filer)
├── manifest.webmanifest  app-manifest
├── ikoner/               app-ikoner
├── robots.txt            Disallow: /
├── test.html             tests i browseren
├── tests/fixtures/       testfiler (fiktive data)
├── eksempel/             eksempel-Excel-filer (fiktive data og tom skabelon)
├── docs/                 vejledninger, beslutninger, datamodel, arkitektur, testrapport
└── mockups/              statiske skærmskitser (fase 0)
```

---

## 11. Senere: fælles redaktionsversion (design, bygges ikke i 1.0)

Formålet er, at flere journalister kan dele kartoteket med reel adgangskontrol (§36).

- **Server:** PHP 8.2+ hos Simply.com. Excel-filen ligger uden for webroden (`~/kildekartotek-data/`). Login via WordPress/SSO eller egne konti med adgangskode-hash (Argon2id), sessionscookie (HttpOnly, Secure, SameSite=Strict) og CSRF-token.
- **API:** `GET /api/data` returnerer kun de rækker, brugeren må se (fælles poster + egne personlige poster), filtreret på serveren. `POST /api/aendringer` modtager en ændringsliste med versionsnumre. Serveren fletter med samme algoritme som afsnit 5 under `flock()` og skriver filen atomisk (skriv til midlertidig fil, `rename`).
- **Private noter:** Én separat projektmappe pr. bruger (`privat-<bruger_id>.xlsx`) til personlige noter og personlige kilder, så de aldrig ligger i den fælles fil.
- **Klienten** bruger en `webhotel`-adapter, der implementerer et udvidet interface (ændringslister frem for hele filer). UI, model, søgning og import/eksport genbruges uændret.
- **Eksportlog og rettigheder** håndhæves på serveren. Læsebrugere kan kun eksportere kontaktfelter med `eksport_tilladt = ja`.
