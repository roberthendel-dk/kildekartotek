# Kendte begrænsninger i version 1.0

Listen beskriver, hvad 1.0 bevidst ikke gør, og hvad der ikke har kunnet afprøves i udviklingsmiljøet. Numrene i parentes henviser til beslutningerne i `00-beslutninger.md`.

## Valgt fra i 1.0

| Begrænsning | Konsekvens | Realistisk løsning |
|---|---|---|
| **Én bruger (B-01).** Der er ingen login eller rettighedsstyring i appen. Adgang styres af, hvem der kan åbne Excel-filen eller Dropbox-kontoen. | Kartoteket kan ikke deles sikkert i en redaktion. Filtrering pr. journalist vises først, når der er flere brugere i arket *Brugere*. Filtrering pr. redaktion findes ikke. | Flerbrugerversion med server og login, beskrevet i `02-arkitektur.md` afsnit 11. |
| **Ingen central fillagring på webhotel og ingen OneDrive/SharePoint (B-02).** | Lagring er lokal fil, upload/download eller Dropbox. | Webhotel-adapter med PHP-API (se afsnit 11 i arkitekturen). OneDrive via Microsoft Graph med samme adaptergrænseflade. |
| **Netværk vises som liste, ikke som graf (B-03).** | Relationer kan filtreres og redigeres, men ikke ses som et kort. | Graf ovenpå de samme data i en senere version. |
| **PDF laves via browserens udskrift (B-04).** | "Gem som PDF" i udskriftsdialogen. Layoutet afhænger lidt af browseren. | – |
| **Ingen profilbilleder eller vedhæftede filer (B-05).** | Dokumentation er henvisninger (link eller placering). Kilder vises med initialer. | Kræver beskyttet fillagring på server. |
| **Excel-filen er ikke krypteret.** | Den, der får fat i filen (computer, Dropbox, backup), kan læse den. | Krypteret disk og Dropbox med totrinsbekræftelse. Fortrolige og anonyme kilder registreres aldrig. Se `sikkerhed.md`. |
| **Ingen påmindelser fra appen.** | Opfølgninger vises i appen og kan hentes som kalenderfil (ICS), men appen sender ikke notifikationer. | Brug kalenderfilen. |

## Tekniske forhold

- **Hele projektmappen skrives ved hver lagring.** Det tager under et sekund ved nogle tusinde kilder. Ved over ca. 10.000 kilder og mange registreringer bliver lagring mærkbart langsommere.
- **"Fil på denne computer" virker kun i Chrome og Edge på computer.** Safari, Firefox og iPhone bruger Dropbox eller upload/download. Ved upload/download gemmes der ikke automatisk. Man downloader en ny fil og erstatter den gamle.
- **Redigering i Excel:** Værdier, ekstra kolonner og ekstra ark bevares. Formatering (farver, kolonnebredder, filtre) og formler bevares ikke, når appen gemmer. Formler gemmes som deres tekst. Datoer, som Excel har lavet om til tal, rettes ved indlæsning og vises i datakontrollen.
- **Import:** Højst 25 MB pr. fil. Gamle `.xls`-filer og `.numbers` understøttes ikke. Gem dem som `.xlsx` eller CSV først.
- **vCard:** Kontaktprogrammer viser ikke alle oplysninger ens. Emneord (CATEGORIES) og noter vises fx ikke alle steder.
- **Offline:** Den installerede app kan starte uden net, men Dropbox kræver forbindelse. Ændringer, der ikke kan gemmes, venter i appen. Luk ikke fanen, før status er "Alle ændringer gemt", eller download en nødkopi.
- **Ændringsloggen** ryddes for poster ældre end slettefristen (standard 24 måneder). Ældre værdier kan derefter ikke gendannes fra historikken, men kan stadig findes i backups.

## Ikke afprøvet i udviklingsmiljøet

Disse dele er bygget og testet mod falske tjenester og i Chromium, men skal afprøves af brugeren:

- **Dropbox med en rigtig konto:** login, lagring, konflikt mellem to enheder og backups i Dropbox-mappen.
- **Safari på Mac og iPhone:** kontaktkort, Ring/SMS/E-mail, kopiering, upload/download og Dropbox.
- **Microsoft Excel og Apple Numbers:** åbn eksempelfilen, ret en celle, gem og åbn i appen igen.
- **Kontaktprogrammer:** import af appens vCard- og CSV-filer i Apple Kontakter, iPhone, Outlook og Google Kontakter.
- **Installation som app** på iPhone, Android og i Chrome/Edge. Service workeren registrerede sig i Playwright-Chromium, men ikke i Claude-appens indbyggede browser, som afviste at hente scriptet. Det skal kontrolleres i en almindelig browser.
- **Telefonbog på iPhone (CardDAV):** serveren er testet lokalt med PHP 8.3 og kald, der efterligner iPhone, men ikke på Simply.com og ikke på en fysisk iPhone. Acceptprøverne står i `docs/telefonbog-acceptproever.md`.
- **Skærmlæsere** (VoiceOver og NVDA). Den automatiske gennemgang fandt ingen fejl, men det erstatter ikke en test med skærmlæser.
