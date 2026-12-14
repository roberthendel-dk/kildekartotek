# Vejledninger

1. [Installation og hosting](#1-installation-og-hosting)
2. [Vælg lagring](#2-vælg-lagring)
3. [Dropbox](#3-dropbox)
4. [Central fillagring](#4-central-fillagring)
5. [Import](#5-import)
6. [Eksport](#6-eksport)
7. [Backup og gendannelse](#7-backup-og-gendannelse)
8. [Installér som app](#8-installér-som-app)

---

## 1. Installation og hosting

Kildekartotek er statiske filer uden byggetrin, server eller database. Der skal ikke installeres noget.

### GitHub Pages (som nu)

1. Repoet `roberthendel-dk/kildekartotek` → **Settings → Pages**.
2. **Source:** *Deploy from a branch*. **Branch:** `main`, mappe `/ (root)`. Gem.
3. Efter et minut ligger appen på `https://roberthendel-dk.github.io/kildekartotek/`.
4. Nye versioner: læg filerne på `main`. Den installerede app henter den nye version næste gang, den åbnes med net.

Filen `.nojekyll` skal ligge i roden, så GitHub ikke omdanner filerne.

### Eget webhotel eller eget domæne (fx `kilder.roberthendel.dk`)

1. Upload disse filer til en mappe på webhotellet: `index.html`, `manifest.webmanifest`, `sw.js`, `robots.txt` og mappen `ikoner/`. (`test.html`, `docs/`, `mockups/`, `tests/` og `eksempel/` er ikke nødvendige.)
2. Siden **skal** køre over HTTPS. Ellers virker Dropbox-login, filadgang og installation som app ikke.
3. Sæt gerne disse HTTP-headere på webhotellet (fx i `.htaccess`). Appen har de vigtigste som meta-tags, men headere er stærkere:
   ```
   Header set X-Robots-Tag "noindex, nofollow, noarchive"
   Header set Referrer-Policy "no-referrer"
   Header set X-Content-Type-Options "nosniff"
   Header set Permissions-Policy "camera=(), microphone=(), geolocation=()"
   ```
4. Ved Dropbox: tilføj den nye adresse som ekstra **Redirect URI** i Dropbox-appen (se afsnit 3). Den præcise adresse vises på startskærmen.
5. Læg aldrig `kildekartotek.xlsx` på webhotellet. Data hører ikke til på webadressen.

### Kør lokalt

Åbn en terminal i mappen og kør fx `python3 -m http.server 8000`. Gå til `http://localhost:8000/`. Dropbox kræver, at `http://localhost:8000/` også er tilføjet som Redirect URI.

---

## 2. Vælg lagring

| Lagring | Bedst til | Gemmer automatisk | Backups |
|---|---|---|---|
| **Dropbox** | Mac + iPhone, flere enheder | Ja | Automatisk i `backup/` i appens Dropbox-mappe |
| **Fil på denne computer** | Én computer med Chrome eller Edge | Ja | I en backup-mappe, du vælger. Uden mappe downloades backups før risikable handlinger |
| **Upload og download** | Safari og Firefox, uden Dropbox | Nej – du downloader og erstatter filen | Som downloads |

Du kan skifte under **Indstillinger → Datafil og lagring → Skift fil**. Flyt filen fra den ene lagring til den anden ved at downloade den (fx nødkopi) og vælge eller uploade den det nye sted.

---

## 3. Dropbox

Du opretter selv en lille Dropbox-app, som kun bruges til Kildekartotek. Den kan kun se sin egen mappe.

1. Gå til [dropbox.com/developers/apps](https://www.dropbox.com/developers/apps) og vælg **Create app**.
2. Vælg **Scoped access** og **App folder**. Giv appen et navn, fx »Kildekartotek RH«. Brug ikke samme Dropbox-app som dine andre værktøjer.
3. Under **Permissions**: slå `files.metadata.read`, `files.content.read` og `files.content.write` til, og tryk **Submit**.
4. Under **Settings → OAuth 2 → Redirect URIs**: tilføj præcis den adresse, appen viser på startskærmen (for GitHub Pages: `https://roberthendel-dk.github.io/kildekartotek/`).
5. Kopiér **App key** fra Settings. App secret skal ikke bruges.
6. Åbn Kildekartotek, indsæt App key under **Dropbox**, og tryk **Gem og forbind**. Log ind hos Dropbox og godkend.
7. Første gang spørger appen, om den skal oprette et nyt kartotek (evt. med demodata). Har du allerede en `kildekartotek.xlsx`, så læg den i mappen `Dropbox/Apps/<appens navn>/` først. Filen skal hedde præcis `kildekartotek.xlsx`.

**Flere enheder:** Gentag trin 6 på den anden enhed med samme App key. Ændringer flettes automatisk. Er samme felt ændret begge steder, vælger du selv.

**Fejl "redirect_uri mismatch":** Adressen i trin 4 passer ikke præcist (husk skråstreg til sidst og https).

**Log ud:** Indstillinger → Datafil og lagring → **Log ud af Dropbox**.

---

## 4. Central fillagring

Fælles lagring på et webhotel (kravspecifikationens §34 C) findes ikke i version 1.0, fordi det kræver en server med login og adgangskontrol (B-01, B-02). En Excel-fil, der ligger frit på et webhotel, kan hentes af alle, der kender adressen, og må derfor ikke bruges.

**Indtil da:**
- Brug Dropbox. Det er den sikre måde at have samme kartotek på flere enheder.
- Del ikke Dropbox-appens mappe med andre. Kartoteket er personligt.

**Realistisk løsning for en redaktion** (beskrevet i `02-arkitektur.md` afsnit 11):
- Et lille PHP-API hos webhotellet (fx Simply.com). Excel-filen ligger *uden for* webroden.
- Login med egne konti eller redaktionens single sign-on. Serveren udleverer kun de rækker, brugeren må se.
- Ændringer sendes som lister og flettes på serveren med samme regler som i dag. Personlige noter ligger i en fil pr. bruger.
- Appens brugerflade, søgning, import og eksport genbruges. Kun lagringen skiftes ud.

---

## 5. Import

**Import** i menuen. Intet gemmes, før du har set forhåndsvisningen og trykket **Importér nu**, og der tages backup først.

### Sådan får du en fil ud af dit kontaktprogram

| Program | Gør sådan |
|---|---|
| **Outlook (Windows)** | Filer → Åbn og eksportér → Importér/eksportér → Eksportér til en fil → Kommaseparerede værdier → vælg Kontakter. |
| **Outlook på nettet** | Personer → Administrer kontakter → Eksportér kontakter → CSV. |
| **Google Kontakter** | Eksportér → *Google CSV* eller *vCard*. |
| **Apple Kontakter (Mac)** | Markér kontakterne → Arkiv → Eksportér → *Eksportér vCard*. |
| **iPhone** | Brug iCloud.com → Kontakter → markér → *Eksportér vCard*, eller eksportér fra Mac. |
| **Excel** | Gem som `.xlsx` eller CSV. Første række skal være kolonneoverskrifter. |
| **Signatur eller tekst** | Kopiér og indsæt i feltet *Eller indsæt tekst*. Flere kontakter adskilles af en tom linje. |

### Trinene

1. **Vælg fil** eller indsæt tekst.
2–3. **Indhold:** Appen viser format, tegnsæt og separator og de første rækker. Ser æ, ø og å forkerte ud, vælg et andet tegnsæt.
4–5. **Felter:** Kolonnerne kobles automatisk. Ret dem, du vil, og gem evt. som **importprofil**, så samme slags fil kobles af sig selv næste gang.
6. **Kvalitet:** Rækker uden navn, organisation, e-mail eller telefon kan ikke importeres. Ugyldige e-mails og numre bliver til en note på kilden, så intet går tabt.
7. **Dubletter:** Vælg for hver mulig dublet *Opret ny*, *Tilføj nye oplysninger til eksisterende* eller *Spring over*. "Tilføj" lægger kun nye numre, e-mails, titler og navne til og overskriver aldrig noter, historik, cases eller ekspertise.
8. **Konsekvenser:** Oversigt over hvad der sker.
9. **Tildeling:** Giv alle de importerede kontakter samme kildetype, rolle, stofområde, emneord, kommune, organisation, samling eller synlighed.
10. **Forhåndsvisning:** Se hver kontakt, som den bliver lagt ind, og fravælg dem, du ikke vil have med. **Vælg alle / Fravælg alle** øverst i listen gælder rækkerne i den viste fane, fx alle under *Springes over*.
11–12. **Import og resultat:** Backup, import og resultat.

**Myndigheder og funktioner:** Rækker uden personnavn, men med organisation – og rækker, hvor "navnet" er en myndighed eller funktion (fx "Aktindsigtspostkasse" / "Greve Kommune" eller firmaet "Københavns Vestegns Politi: Vagtchefen") – foreslås som funktioner. I forhåndsvisningen kan du skifte mellem *Importér som person* og *Importér som funktion* for hver kontakt.

**Bemærk:** Outlooks "Home Phone" og privat e-mail markeres som private og eksporteres ikke som standard. Er det arbejdsnumre, så ret koblingen i trin 4–5.

### Fortryd en import

**Import → Tidligere importer → Fortryd.** Kilder, importen oprettede, fjernes sammen med det, importen tilføjede til eksisterende kilder. Kilder, du har rettet eller registreret noget på bagefter, bevares, og importen markeres som delvist fortrudt.

---

## 6. Eksport

**Eksport** i menuen, **Eksportér …** på et kontaktkort, **Eksportér** blandt massehandlingerne i kildelisten, i en samling eller på en organisation.

| Format | Til |
|---|---|
| vCard 3.0 | Apple Kontakter, iPhone, Outlook og Google. Bedste valg til kontaktprogrammer. |
| vCard 4.0 | Nyere programmer, der foretrækker 4.0. |
| Outlook CSV | Import i Outlook. |
| Google Kontakter CSV | Import i Google Kontakter. |
| Generisk CSV | Regneark (semikolon, så dansk Excel åbner den rigtigt). |
| Excel (.xlsx) | Et overskueligt regneark med én række pr. kilde. |
| Printvenlig liste / PDF | Udskrift. Vælg "Gem som PDF" i udskriftsdialogen. |
| JSON | Teknisk datamigrering til andre systemer. |

**Indhold:** Navn, titel/organisation, numre, e-mails, hjemmeside og adresser er valgt som standard. **Private kontaktoplysninger**, **kildetyper/roller/emneord** og **journalistiske noter** skal vælges til. Ved private oplysninger og noter vises en advarsel.

**iPhone:** Åbn den downloadede `.vcf`-fil og tryk *Tilføj alle kontakter*. På Mac: dobbeltklik på filen.

---

## 7. Backup og gendannelse

### Automatisk
- Der tages backup **før** import, fortrydelse af import, sammenfletning, massehandlinger på mange kilder, permanent sletning, gendannelse og tømning af papirkurven.
- Desuden automatisk med den frekvens, du vælger (standard hver 24. time), når lagringen understøtter det: Dropbox og lokal fil med backup-mappe.
- Backups ældre end opbevaringstiden (standard 30 dage) slettes, men de fem nyeste beholdes altid.
- Backupfiler hedder fx `kildekartotek-20261213-140512-foer-import.xlsx` (dato, klokkeslæt og årsag).

### Hvor ligger de?
| Lagring | Placering |
|---|---|
| Dropbox | `Dropbox/Apps/<appens navn>/backup/` |
| Lokal fil | Den backup-mappe, du vælger under *Indstillinger → Backup*. Uden mappe downloades de til din download-mappe. |
| Upload og download | Download-mappen. |

### Gendan
1. **Indstillinger → Backup.** Vælg en backup på listen og tryk **Gendan**, eller tryk **Gendan fra fil …** og vælg en `.xlsx`-fil.
2. Appen tager først en backup af den nuværende version, så gendannelsen kan fortrydes.
3. Datakontrollen køres på den gendannede fil.

### Nødkopi
Kan en ændring ikke gemmes (fx uden net), bliver den i appen, og status viser det. Tryk på status → **Download nødkopi** for at få en `.xlsx` med alt, også det der ikke er gemt.

---

## 8. Installér som app

- **Chrome/Edge på computer:** Indstillinger → App og tastatur → **Installér**, eller installér-ikonet i adresselinjen.
- **iPhone/iPad:** Åbn adressen i Safari → Del → **Føj til hjemmeskærm**.
- **Android:** Chrome-menuen → **Installér app**.
- **Mac Safari:** Arkiv → **Føj til Dock**.

Den installerede app gemmer kun selve programmet, så det starter hurtigt og også uden net. Dine kildedata gemmes aldrig i app-cachen.
