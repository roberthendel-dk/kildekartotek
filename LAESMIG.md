# Kildekartotek – LÆSMIG

**Dit journalistiske netværk.** Et kildekartotek til journalister, der er lige så enkelt som en kontaktbog, men har dybden fra et researchværktøj. Alle data ligger i én Excel-fil, som du selv ejer.

Udviklet af RH · version 1.1.0 · 13. december 2026

**Appen:** https://roberthendel-dk.github.io/kildekartotek/

---

## Kom i gang på fem minutter

1. Åbn appen i Chrome, Edge eller Safari.
2. Vælg, hvor kartoteket skal ligge:
   - **Dropbox** – anbefales til Mac og iPhone. Kræver, at du én gang opretter en lille Dropbox-app ([vejledning](docs/vejledninger.md#3-dropbox)).
   - **Fil på denne computer** – Chrome og Edge. Appen gemmer direkte i filen.
   - **Upload og download** – Safari og Firefox uden Dropbox.
3. Sæt flueben i **Fyld med demodata** for at prøve med fiktive kilder. Fjern dem igen under *Indstillinger → Demodata*.
4. Importér dine kontakter fra Outlook, Google eller Apple Kontakter under **Import**.

Tryk **?** i appen for tastaturgenveje.

## Vigtigt om kildebeskyttelse

- **Registrér aldrig identiteten på kilder, der er lovet fortrolighed eller anonymitet.**
- Data ligger kun i din Excel-fil på din computer eller i din Dropbox – aldrig på webadressen eller hos GitHub.
- Excel-filen er ikke krypteret. Beskyt computeren og Dropbox-kontoen. Læs [sikkerhedsbeskrivelsen](docs/sikkerhed.md).

## Dokumentation

| Dokument | Indhold |
|---|---|
| [Brugervejledning](docs/brugervejledning.md) | Sådan bruger du kartoteket |
| [Vejledninger](docs/vejledninger.md) | Installation og hosting, lagring, Dropbox, central fillagring, import, eksport, backup og gendannelse, installation som app |
| [Sikkerhed](docs/sikkerhed.md) | Hvor data er, og hvordan de beskyttes |
| [Tastaturgenveje](docs/tastaturgenveje.md) | Alle genveje |
| [Kendte begrænsninger](docs/kendte-begraensninger.md) | Hvad 1.0 ikke gør, og hvad der ikke er afprøvet |
| [Testrapport](docs/testrapport.md) | Testresultater og accepttest (§49) |
| [Versionshistorik](docs/versionshistorik.md) | Ændringer fase for fase |
| [Datamodel](docs/01-datamodel.md) | Excel-filens 40 ark og alle kolonner |
| [Arkitektur](docs/02-arkitektur.md) | Teknisk opbygning |
| [Beslutninger](docs/00-beslutninger.md) | Konflikter i kravene, og hvordan de er løst |
| [Kravspecifikation](docs/kravspecifikation.md) | Det oprindelige krav |

## Filer

| Fil | Indhold |
|---|---|
| `index.html` | Hele appen i én fil. Ingen eksterne biblioteker, ingen server, ingen database. |
| `sw.js`, `manifest.webmanifest`, `ikoner/` | Installation som app. Service workeren cacher kun selve programmet. |
| `robots.txt` | Beder søgemaskiner om ikke at indeksere siden. |
| `eksempel/kildekartotek-eksempel.xlsx` | Eksempel på databasen med fiktive demodata (40 personer og 4 funktioner i Strandby Kommune). |
| `eksempel/kildekartotek-tom.xlsx` | Tom database med alle ark, kolonner og standardlister. |
| `test.html` | 71 automatiske tests, der kører i browseren. Åbn den via en lokal server. |
| `tests/fixtures/` | Testfiler med fiktive data. |
| `docs/` | Dokumentation (se ovenfor). |
| `mockups/` | Skitser fra fase 0. |

## Kør testene

```sh
python3 -m http.server 8000
```

Åbn `http://localhost:8000/test.html`. Resultatet vises øverst, og alle tests skal være grønne.

## Version

1.1.0 – se [versionshistorikken](docs/versionshistorik.md).
