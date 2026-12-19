# Sikkerhedsbeskrivelse

Kildekartotek er bygget til journalistisk kildebeskyttelse. Beskrivelsen gælder version 1.0, som er et personligt kartotek med én bruger.

## Det vigtigste

1. **Registrér aldrig identiteten på kilder, der er lovet fortrolighed eller anonymitet.** Appen minder om det ved oprettelse og ved følsomme felter. Aftaler om anonymitet registreres på den enkelte kontakt eller historie, ikke på kilden.
2. **Data ligger kun i din Excel-fil.** Filen ligger på din computer eller i din egen Dropbox. Den ligger aldrig på GitHub eller på appens webadresse.
3. **Beskyt filen som du beskytter din telefonbog og dine noter.** Den er ikke krypteret. Brug krypteret disk (FileVault/BitLocker), skærmlås og totrinsbekræftelse på Dropbox.

## Hvor data er

| Sted | Hvad | Beskyttelse |
|---|---|---|
| Excel-filen (`kildekartotek.xlsx`) | Alle kilder, noter, historik og ændringslog | Filsystemets eller Dropbox' adgangskontrol |
| Backups | Kopier af hele filen | Samme sted som filen: valgt backup-mappe eller `Dropbox/Apps/<din app>/backup/` |
| Browserens hukommelse | Kartoteket, mens appen er åben | Forsvinder, når fanen lukkes |
| Browserens lokale lager | Kun indstillinger, valg af lagring, filhåndtag, Dropbox-nøgle og -login, visningsvalg, id'er på senest viste kilder | Ingen navne, numre eller noter (B-07) |
| Telefonbogsserveren (valgfri, B-31) | Navn, numre, mails, organisation og stilling for kilder med nummer eller mail | Krypteret (AES-256-GCM) med nøgle fra telefonens adgangskode. Skrivebeskyttet. Spærres i Indstillinger |
| iPhone (valgfri, B-31) | Lokale kopier af telefonbogens kort i Kontakter | Telefonens kode. Andre apps med adgang til Kontakter kan læse dem. Fjern kontoen for at slette dem |
| Service worker-cache | Kun selve programmet (`index.html`, manifest, ikoner) | Aldrig data og aldrig svar fra Dropbox |

## Webadressen

- Siden er en statisk fil på GitHub Pages. Den indeholder ingen data og kan ikke hente nogens Excel-fil.
- `noindex`, `nofollow`, `noarchive` og `robots.txt` beder søgemaskiner om ikke at indeksere siden. **Det er ikke adgangsbeskyttelse**, men der er heller intet at beskytte på adressen.
- `Referrer-Policy: no-referrer` (som meta-tag), så links fra appen ikke afslører adressen.
- Content Security Policy tillader kun forbindelser til appens egen adresse og Dropbox' API. Der er ingen tredjepartsscripts, ingen statistik, ingen fejlrapportering og ingen AI-tjenester.

## Dropbox

- Appen bruger en Dropbox-app, som kun du har oprettet, med adgangstypen *App folder*. Den kan kun se sin egen mappe, ikke resten af din Dropbox.
- Login sker med OAuth 2 og PKCE. Der bruges ingen app secret.
- "Husk login på denne enhed" er slået til som standard. Slå det fra på delte computere, og brug *Log ud af Dropbox* under Indstillinger.

## Beskyttelse mod skadeligt indhold

- Alt indhold vises som tekst. Appen indsætter aldrig data som HTML, så navne eller noter med kode kan ikke køre (testet, §49 nr. 26).
- Links fra data åbnes kun, hvis de begynder med `http://` eller `https://`. Telefon og e-mail bruger `tel:`, `sms:` og `mailto:`.
- Excel-filen skrives altid med tekstceller, aldrig formler.
- CSV-eksport neutraliserer værdier, der begynder med `=`, `@`, tabulator eller linjeskift, og `+`/`-`, når det ikke er et telefonnummer, så de ikke kan blive til formler i regneark.
- Import læser alle værdier som tekst og advarer om tekst, der ligner formler.

## Dataminimering og eksport

- Følsomme felter (personlige erfaringer, livsomstændigheder, baggrund) viser en advarsel om kun at registrere det nødvendige.
- Private numre og e-mails markeres som private og **eksporteres ikke som standard**. Det gør journalistiske noter heller ikke. Vælges de til, vises en tydelig advarsel.
- Alle eksporter registreres i arket *Eksportlog* med format, omfang, antal og indhold.

## Sletning og historik

- Slettede kilder ligger i papirkurven i den valgte slettefrist (standard 30 dage) og slettes derefter permanent. Der tages backup først.
- Permanent sletning fjerner også de gamle værdier i ændringsloggen for de berørte rækker.
- Ændringsloggen ryddes automatisk efter den valgte frist (standard 24 måneder).
- Backups ældre end opbevaringstiden (standard 30 dage) slettes, men de seneste fem beholdes altid.

## Hvis en enhed mistes

1. Log ud af Dropbox fra en anden enhed (Dropbox → Indstillinger → Sikkerhed → Forbundne apps/enheder), eller fjern appens adgang.
2. Skift adgangskode til Dropbox.
3. Ligger filen lokalt, er det diskkrypteringen, der beskytter den.
