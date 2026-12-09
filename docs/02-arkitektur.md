# 02 – Teknisk arkitektur

Kildekartotek 1.0.0 · fase 0

---

## 1. Overblik

Kildekartotek 1.0 er en statisk webapp (HTML, CSS, JavaScript), der kører helt i browseren. Den har ingen egen server og ingen database. Data ligger i `kildekartotek.xlsx` hos brugeren: på disken eller i Dropbox.

```
┌──────────────────────── Browser ───────────────────────────┐
│  UI (Preact)  ──►  Datalager (hukommelse)  ◄──  Søgemotor   │
│                       │      ▲                               │
│              ændringskø│      │indlæsning                    │
│                       ▼      │                               │
│            XLSX-worker (SheetJS): læs · valider · skriv      │
│                       │      ▲                               │
│              StorageAdapter-interface                        │
│     ┌───────────────┬──────────────┬─────────────────┐      │
│     │ LokalFil      │ UploadDownload│ Dropbox         │      │
└─────┼───────────────┼──────────────┼─────────────────┼──────┘
      ▼               ▼              ▼
   Disk (FSA)     Download-mappe   Dropbox /Apps/Kildekartotek/
```

Cloudflare Pages leverer kun de statiske filer. Ingen kildedata passerer Cloudflare.

---

## 2. Moduler

Kravspecifikationens §44 kræver adskilte moduler. Mappen `src/`:

| Mappe | Ansvar | Afhænger af |
|---|---|---|
| `model/` | Typer for alle ark, ID-generering, afledte felter, forretningsregler (primær kontakt, visningsnavn, navneopdeling). Ingen I/O. | – |
| `store/` | Datalager i hukommelsen: indeks pr. ark og fremmednøgle, ændringskø, fortryd/gentag i sessionen, abonnementer for UI. | `model/` |
| `xlsx/` | Læsning og skrivning af projektmappen, skema, validering, migreringer, kontrolsummer. Kører i en Web Worker. | `model/`, SheetJS |
| `storage/` | `StorageAdapter`-interface og adaptere: `lokal-fil`, `upload-download`, `dropbox`, samt stubs for `webhotel` og `graph`. Lagringsstatus. | – |
| `sync/` | Gem-flow, debounce, konfliktkontrol og fletning, nødkopi. | `store/`, `xlsx/`, `storage/` |
| `search/` | Normalisering, indeks, søgning, matchforklaringer, filtre, "Find lignende". | `model/`, `store/` |
| `importexport/` | Parsere (vCard, CSV-varianter, XLSX, indsat tekst), feltmatch, importguide-logik, dubletkontrol, sammenfletning, eksportgeneratorer (vCard, CSV, XLSX, JSON, ICS, print). | `model/`, `store/`, Papa Parse, SheetJS |
| `backup/` | Backup før risikable handlinger, frekvens, opbevaring, gendannelse. | `storage/`, `xlsx/` |
| `stats/` | Beregning af opgørelser. | `store/` |
| `security/` | Sanering af URL'er, formelinjektion, advarsler om følsomme felter, diagnostik uden persondata. | – |
| `ui/` | Komponenter, sider, navigation, tastaturgenveje, tema. | alle ovenstående via `store/` og tjenester |

Regel: Kun `storage/` taler med netværk eller filsystem. Kun `xlsx/` kender til Excel-formatet. UI'et læser og skriver altid gennem `store/`.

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
- Tokens: access token i hukommelsen. Refresh token i sessionStorage som standard. I localStorage kun, hvis brugeren slår "Husk login på denne enhed" til (B-14). App key i localStorage, skjult i brugerfladen efter indtastning.
- Kontrol for eksterne ændringer: `get_metadata` ved fokus på fanen og hvert 60. sekund, mens appen er åben.

### Webhotel og Microsoft Graph (stubs)

Interfacet er det samme. Adapterne implementeres ikke i 1.0 og registreres ikke i brugerfladen. Se afsnit 11.

---

## 4. Indlæsning og lagring

**Indlæsning**

1. Adapteren læser filen. Bytes sendes til XLSX-workeren.
2. Workeren parser projektmappen, kontrollerer skemaversion, kører eventuelle migreringer (efter backup), validerer og beregner kontrolsummer.
3. Rækkerne sendes til hovedtråden som almindelige objekter. `store/` bygger indeks, og `search/` bygger søgeindeks.
4. Den indlæste version gemmes som **basis** (rækker pr. ark og `id` med `version`) til konfliktfletning.

**Ændring**

1. UI kalder `store.aendr(ark, id, felter)`. Lageret opdaterer rækken, tæller `version` op, sætter `aendret` og `aendret_af` og tilføjer en post i ændringskøen og i `Ændringslog`.
2. Status skifter til *Ændringer afventer*.

**Lagring** (debounce 1,5 s, eller straks ved "Gem nu", sidevisning væk fra appen og før risikable handlinger)

1. Status: *Gemmer*.
2. Adapteren kaldes med `status()`. Er filen ændret udefra → fletning (afsnit 5).
3. Workeren serialiserer hele projektmappen (alle celler som tekst, ukendte kolonner bevares) og opdaterer `Metadata`.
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

`public/_headers` på Cloudflare Pages:

```
/*
  Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data: blob:; font-src 'self'; connect-src 'self' https://api.dropboxapi.com https://content.dropboxapi.com; worker-src 'self' blob:; manifest-src 'self'; frame-ancestors 'none'; base-uri 'none'; form-action 'self'; object-src 'none'
  X-Robots-Tag: noindex, nofollow, noarchive
  Referrer-Policy: no-referrer
  X-Content-Type-Options: nosniff
  Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()
  Cross-Origin-Opener-Policy: same-origin
  Strict-Transport-Security: max-age=31536000
/index.html
  Cache-Control: no-store
/assets/*
  Cache-Control: public, max-age=31536000, immutable
```

- Preact escaper al tekst. `dangerouslySetInnerHTML` er forbudt (lint-regel). Fremhævning i søgeresultater bygges som elementer, ikke HTML-strenge.
- Links fra data går gennem `sikkerUrl()`, der kun tillader `http:`, `https:`, `mailto:` og `tel:`.
- Import: maksimal filstørrelse (25 MB), parsing i worker, værdier behandles som tekst.
- Formelinjektion: Ved CSV-eksport præfikses værdier, der starter med `=`, `+`, `-`, `@`, tab eller CR, med `'`. XLSX skrives altid med tekstceller.
- Service worker cacher kun byggede filer fra `/assets/` og app-skallen. Den cacher aldrig svar fra Dropbox.
- Ingen tredjepartsscripts, ingen analytics, ingen fejlrapportering til eksterne tjenester.

---

## 9. Ydeevne

- Virtualiseret kildeliste (kun synlige rækker renderes).
- Søgning med debounce på 120 ms. Indeks i hovedtråden (hurtigt nok), serialisering i worker.
- Afledte felter (seneste kontakt, seneste anvendelse, primær titel) caches i lageret og opdateres ved ændring.
- Målinger i fase 6 med en genereret fil på 5.000 kilder: indlæsning < 3 s, søgning < 100 ms, lagring < 2 s, åbning af kilde < 100 ms.

---

## 10. Projektstruktur

```
kildekartotek/
├── docs/                  beslutninger, datamodel, arkitektur, testplan, vejledninger
├── mockups/               statiske skærmskitser (fase 0)
├── demo/                  demofil og generator
├── public/                _headers, manifest.webmanifest, ikoner, favicon
├── src/
│   ├── model/ store/ xlsx/ storage/ sync/ search/
│   ├── importexport/ backup/ stats/ security/
│   └── ui/                komponenter, sider, tema, genveje
├── tests/
│   ├── unit/              Vitest
│   ├── e2e/               Playwright
│   └── fixtures/          testfiler (vCard, CSV, XLSX)
├── index.html  vite.config.ts  tsconfig.json  package.json
└── LAESMIG.md
```

---

## 11. Senere: fælles redaktionsversion (design, bygges ikke i 1.0)

Formålet er, at flere journalister kan dele kartoteket med reel adgangskontrol (§36).

- **Server:** PHP 8.2+ hos Simply.com. Excel-filen ligger uden for webroden (`~/kildekartotek-data/`). Login via WordPress/SSO eller egne konti med adgangskode-hash (Argon2id), sessionscookie (HttpOnly, Secure, SameSite=Strict) og CSRF-token.
- **API:** `GET /api/data` returnerer kun de rækker, brugeren må se (fælles poster + egne personlige poster), filtreret på serveren. `POST /api/aendringer` modtager en ændringsliste med versionsnumre. Serveren fletter med samme algoritme som afsnit 5 under `flock()` og skriver filen atomisk (skriv til midlertidig fil, `rename`).
- **Private noter:** Én separat projektmappe pr. bruger (`privat-<bruger_id>.xlsx`) til personlige noter og personlige kilder, så de aldrig ligger i den fælles fil.
- **Klienten** bruger en `webhotel`-adapter, der implementerer et udvidet interface (ændringslister frem for hele filer). UI, model, søgning og import/eksport genbruges uændret.
- **Eksportlog og rettigheder** håndhæves på serveren. Læsebrugere kan kun eksportere kontaktfelter med `eksport_tilladt = ja`.
