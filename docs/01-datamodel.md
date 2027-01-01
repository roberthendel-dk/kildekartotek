# 01 – Datamodel og Excel-arkstruktur

Kildekartotek 1.49.0 · skemaversion 23

Alle strukturerede data ligger i én projektmappe, `kildekartotek.xlsx`. Dette dokument er den bindende beskrivelse af ark og kolonner. Ændringer kræver en ny skemaversion og en migrering (se afsnit 7).

---

## 1. Grundregler

- **Én række = én post.** Første række i hvert ark er kolonneoverskrifter. Ingen flettede celler, ingen formler, ingen tomme rækker inde i data.
- **Primærnøgle** er kolonnen `id`: præfiks + ULID, fx `kil_01JEXG4S8Q3W2Y5V7B9N0M1K2P` (B-11). Relationer henviser altid til `id`, aldrig til rækkenumre, navne eller telefonnumre.
- **Mange-til-mange-relationer** ligger i egne relationsark. Kommaseparerede lister bruges ikke, med to dokumenterede undtagelser: `Kilder.sprog` og `Synonymer.synonymer` (semikolonsepareret, se arkene).
- **Tekstceller.** Alle værdier skrives som tekst (`t: 's'`, talformat `@`), også telefonnumre, postnumre, CVR-numre og tal i fritekst. Det forhindrer, at Excel fjerner foranstillede nuller eller tolker værdier som formler eller datoer.
- **Datoer** er ISO 8601-tekst (B-13): `YYYY-MM-DD`, `YYYY-MM`, `YYYY` eller `YYYY-MM-DDTHH:mm:ssZ` (UTC).
- **Ja/nej-felter** skrives `ja` / `nej`. Tre-værdi-felter skrives `ja` / `nej` / `ukendt`.
- **Værdilister** (status, type, tilknytning …) skrives med de nøgler, dokumentet angiver. Brugerdefinerbare lister ligger i `Kategorier`.
- **Kolonnenavne** er snake_case uden æ, ø og å (B-25). Arknavne følger kravspecifikationen.
- **Ukendte kolonner** (fx brugerens egne hjælpekolonner) bevares ved skrivning og ignoreres af appen.
- **Afledte kolonner** er markeret *(afledt)*. De beregnes af appen ved hver skrivning, så filen er læsbar i Excel, og overskrives uden advarsel.

### Fælles kolonner (F)

Alle dataark har disse kolonner først. Undtagelser er nævnt ved arket.

| Kolonne | Indhold |
|---|---|
| `id` | Permanent ID (præfiks + ULID). |
| `oprettet` | Tidspunkt (UTC). |
| `oprettet_af` | `bru_…` |
| `aendret` | Tidspunkt for seneste ændring. |
| `aendret_af` | `bru_…` |
| `version` | Heltal, starter ved 1 og tælles op ved hver ændring. Bruges til konfliktkontrol. |
| `slettet` | Tidspunkt for blød sletning (papirkurv). Tom = ikke slettet. |
| `import_id` | `imp_…` for den import, der oprettede rækken. `demo` for demodata. Tom for manuelt oprettede. |

### Fælles værdilister

- `synlighed`: `personlig` · `faelles` (i 1.0 betyder begge "synlig for mig", B-01)
- `objekt_type`: `kilde` · `organisation` · `case` · `artikel` · `anvendelse` · `kontakt` · `samling` · `indbakke`
- `grundlag`: `verificeret` · `kildens_oplysninger` · `journalistens_observation`

---

## 2. Ark – overblik

| # | Ark | Præfiks | Indhold |
|---|---|---|---|
| 1 | Kilder | `kil_` | Personers stamoplysninger |
| 2 | Navnealiaser | `ali_` | Alternative og tidligere navne (kilder og organisationer) |
| 3 | Kontaktoplysninger | `kon_` | Telefon, e-mail, web, sociale medier, adresser (kilder og organisationer) |
| 4 | Organisationer | `org_` | Organisationers stamoplysninger |
| 5 | Organisationstilknytninger | `til_` | Titler, funktioner og perioder |
| 6 | Kildetyper | `typ_` | Definitioner af kildetyper |
| 7 | KildeTypeRelationer | `ktr_` | Kildernes typer |
| 8 | Kilderoller | `rol_` | Definitioner af kilderoller |
| 9 | KildeRolleRelationer | `krr_` | Kildernes roller |
| 10 | JournalistiskeProfiler | `jpf_` | Ekspertise, erfaringer, anvendelighed (én række pr. felt) |
| 11 | Emneord | `emn_` | Emneordsregister |
| 12 | Emnetilknytninger | `emt_` | Emneord på kilder, cases, organisationer, anvendelser |
| 13 | Stofområder | `sto_` | Journalistiske stofområder |
| 14 | Stoftilknytninger | `stt_` | Stofområder på kilder, cases, organisationer |
| 15 | Kontakthistorik | `kh_` | Registrerede henvendelser |
| 16 | Kildeanvendelse | `anv_` | Journalistiske anvendelsesregistreringer |
| 17 | Artikler | `art_` | Artikler og publiceringer |
| 18 | Cases | `cas_` | Casebank |
| 19 | Casekilder | `cak_` | Cases og kilder |
| 19a | Caseartikler | `caa_` | Publicerede artikler knyttet til cases *(skemaversion 4)* |
| 19b | Udvalg | `udv_` | Udvalg i en kommune, region eller anden organisation *(skemaversion 6)* |
| 19c | Udvalgsposter | `udp_` | Politikeres poster i udvalg: rolle og periode *(skemaversion 6)* |
| 20 | Relationer | `rel_` | Dokumenterede relationer |
| 21 | Samlinger | `sam_` | Brugeroprettede samlinger |
| 22 | Samlingsmedlemmer | `smm_` | Indhold i samlinger |
| 23 | Favoritter | `fav_` | Personlige favoritter |
| 24 | Noter | `not_` | Tidsstemplede noter på alle objekter |
| 25 | Dokumentation | `dok_` | Dokument- og kildehenvisninger |
| 26 | Indbakke | `ind_` | Tip og potentielle kilder |
| 27 | Kildeefterlysninger | `eft_` | Efterspurgte kilder |
| 28 | Opfølgninger | `opf_` | Opfølgningsopgaver |
| 29 | Brugerfelter | `bf_` | Definitioner af dynamiske og egne felter |
| 30 | Brugerfeltværdier | `bfv_` | Værdier i dynamiske og egne felter |
| 31 | Kategorier | `kat_` | Redigerbare værdilister |
| 32 | Synonymer | `syn_` | Synonymer og forkortelser til søgning |
| 33 | Brugere | `bru_` | Brugeridentifikation og roller |
| 34 | GemteSøgninger | `gs_` | Gemte søgekriterier |
| 35 | Importprofiler | `ipr_` | Gemte feltmatch |
| 36 | Importhistorik | `imp_` | Importregistreringer |
| 37 | Ændringslog | `log_` | Ændringshistorik (data, B-12) |
| 38 | Eksportlog | `eks_` | Eksporter (uden kontaktdata) |
| 39 | Indstillinger | – | Systemkonfiguration |
| 40 | Metadata | – | Filversion, skemaversion, kontrolsummer |

Ændringer i forhold til kravspecifikationens forslag (§33 tillader yderligere normalisering):

- *Kildeemner* og *Caseemner* er samlet i **Emnetilknytninger** med `objekt_type`, og stofområder har fået det tilsvarende **Stoftilknytninger**.
- **Navnealiaser** og **Kontaktoplysninger** bruges også af organisationer (`objekt_type`).
- Nye ark: **Kategorier** (redigerbare værdilister), **Synonymer** (søgning) og **Eksportlog** (sikkerhed, §37).

---

## 3. Personer og organisationer

### 1 · Kilder

| Kolonne | Indhold |
|---|---|
| F | Fælles kolonner |
| `fornavn` | |
| `mellemnavne` | Et eller flere mellemnavne, adskilt af mellemrum. |
| `efternavn` | Må indeholde mellemrum og bindestreger (`Holm-Kragelund`, `von Linstow`). |
| `kaldenavn` | |
| `visningsnavn_bruger` | Brugerdefineret visningsnavn eller midlertidig betegnelse ("Pressechef, Strandby Havn"). |
| `visningsnavn` | *(afledt)* `visningsnavn_bruger` eller `fornavn mellemnavne efternavn`. For funktioner: `funktion, organisation` ("Vagtchef, Sydkystens Politi"). |
| `sorteringsnavn` | *(afledt)* `efternavn, fornavn mellemnavne`, normaliseret. |
| `by` · `kommune` · `region` · `land` | Geografisk tilknytning. `land` som ISO 3166-1 alpha-2 (standard `DK`). |
| `geografi_note` | Fri tekst ("dækker hele Sydkysten"). |
| `sprog` | ISO 639-1-koder, semikolonsepareret (`da; en; ar`). |
| `kontaktbetingelser` | Kort tekst, der vises i simpel visning ("Kun efter kl. 16", "Ring først til pressechef"). |
| `oensker_genkontakt` | `ja` / `nej` / `ukendt` |
| `foelsom` | `ja` / `nej` (B-19). |
| `status` | `aktiv` / `arkiveret` |
| `synlighed` | Se fælles værdilister. |
| `ejer_id` | `bru_…` |
| `ansvarlig_journalist_id` | `bru_…` |
| `seneste_kontakt` | *(afledt)* Dato fra Kontakthistorik. |
| `seneste_anvendelse` | *(afledt)* Dato fra Kildeanvendelse. |
| `kildeart` | `person` eller tom (person) / `funktion` – en myndighed eller organisation uden en bestemt person, fx vagtchef eller hovedpostkasse. *Skemaversion 2.* `unavngiven` – en person, der kun beskrives ved sin rolle, fx Tiltalt (altid engangskilde; et evt. navn i fornavn/efternavn skjules i visningen, fordi visningsnavn_bruger har rollen). *Version 1.84.* |
| `koen` | `kvinde` / `mand` / `andet` / tom (ikke angivet). Til statistik over kildernes sammensætning. *Skemaversion 5.* |
| `foedselsaar` | Fødselsår med fire cifre (1900–i år). Aldersgrupper beregnes, så oplysningen ikke forældes. *Skemaversion 5.* |
| `foedselsdato` | Fuld fødselsdato (ÅÅÅÅ-MM-DD), hvis den kendes. `foedselsaar` udledes af datoen. Bruges til præcis alder og runde fødselsdage. Ikke for funktioner. *Skemaversion 8.* |
| `engangskilde` | `ja` = engangskilde, fx et øjenvidne. Vises ikke i kildelisten, kartotekets tal, netværk eller kvalitetslister, men tæller med i statistikken over anvendte kilder og artikler og kan findes i søgningen. *Skemaversion 7.* |
| `funktion` | Funktionens navn ("Vagtchef", "Pressetelefon", "Aktindsigt"). Tom = organisationens hovedkontakt. Organisationen ligger i Organisationstilknytninger. Forslag i Kategorier (`funktion`). *Skemaversion 2.* |
| `ring_ikke` | Tidsrum, hvor man ikke må ringe ("06.30–07.30, 14.30–15.30 (vagtskifte)"). Appen advarer ved Ring i tidsrummet. *Skemaversion 2.* |
| `bemanding` | Bemanding og åbningstider ("Døgnbemandet", "Hverdage 8–16"). *Skemaversion 2.* |

Kildetyper, roller, titler, organisationer, kontaktoplysninger, emneord og journalistisk profil ligger i relationsarkene.

### 2 · Navnealiaser

| Kolonne | Indhold |
|---|---|
| F | |
| `objekt_type` | `kilde` / `organisation` |
| `objekt_id` | |
| `type` | `tidligere_navn` · `alternativ_stavemaade` · `kaldenavn` · `forkortelse` · `andet` |
| `navn` | |
| `gyldig_til` | Dato, hvor et tidligere navn ophørte (valgfri). |
| `note` | |

### 3 · Kontaktoplysninger

| Kolonne | Indhold |
|---|---|
| F | |
| `objekt_type` | `kilde` / `organisation` |
| `objekt_id` | |
| `kanal` | `telefon` · `email` · `web` · `social` · `adresse` · `andet` |
| `undertype` | telefon: `mobil` · `fastnet` · `omstilling` · `direkte` · `andet`. social: `linkedin` · `facebook` · `instagram` · `x` · `bluesky` · `threads` · `mastodon` · `tiktok` · `signal` · `whatsapp` · egne nøgler fra Kategorier (`kontaktkategori`). |
| `tilknytning` | `arbejde` · `privat` · `andet` |
| `betegnelse` | Brugerdefineret ("Pressetelefon", "Sekretær"). |
| `vaerdi` | Nummer, adresse, URL eller brugernavn som indtastet. |
| `landekode` | Telefon: `+45` osv. |
| `normaliseret` | *(afledt)* Telefon: kun cifre med landekode (`4500000123`). E-mail: små bogstaver. URL: uden protokol og afsluttende `/`. |
| `adresse_gade` · `adresse_postnr` · `adresse_by` · `adresse_land` | Kun for `adresse`. |
| `primaer` | `ja` / `nej`. Højst én primær pr. kanal pr. objekt. |
| `sms` | `ja` / `nej` / `ukendt` (telefon). |
| `status` | `aktiv` · `foraeldet` · `ugyldig` · `ukendt` |
| `verificeret_dato` | |
| `kildehenvisning` | Hvor oplysningen stammer fra. |
| `bemaerkning` | |
| `synlighed` | |
| `eksport_tilladt` | `ja` / `nej`. Standard `ja` for arbejde, `nej` for privat. |
| `sikker_post` | `ja` / `nej`. E-mailadressen er til sikker (krypteret) post. *Skemaversion 2.* |
| `sortering` | Heltal. |

### 4 · Organisationer

| Kolonne | Indhold |
|---|---|
| F | |
| `navn` | |
| `organisationstype` | Nøgle fra Kategorier (`organisationstype`): kommune, virksomhed, myndighed, universitet, institution, forening, parti, fagforening … |
| `forkortelse` | |
| `cvr` | Tekst, 8 cifre. |
| `overordnet_id` | `org_…` (kommune → institution). |
| `geografisk_omraade` · `kommune` · `region` · `land` | |
| `aabningstider` · `presseberedskab` | Fri tekst. |
| `presserum_url` · `dagsorden_url` | |
| `noter` | Journalistiske noter. |
| `status` | `aktiv` / `arkiveret` |
| `synlighed` | |

Hjemmeside, hovednummer, pressetelefon, e-mails og adresse ligger i Kontaktoplysninger. Afdelinger er underorganisationer.

### 5 · Organisationstilknytninger

| Kolonne | Indhold |
|---|---|
| F | |
| `kilde_id` | |
| `organisation_id` | `org_…` eller tom. |
| `organisation_tekst` | Navn, hvis organisationen ikke er oprettet (hurtig oprettelse, import). |
| `titel` · `afdeling` · `funktion` | |
| `gruppe` | Gruppe i organisationen, fx "Politikere", "Administration", "Ledelse" eller en egen gruppe. Fri tekst. Tom = uden gruppe. Foreslås ud fra titel og kildetype. *Skemaversion 3.* |
| `startdato` · `slutdato` | Ufuldstændige datoer tilladt. |
| `nuvaerende` | `ja` / `nej` |
| `primaer` | `ja` / `nej`. Højst én primær pr. kilde. Giver primær titel og organisation. |
| `dokumentation` | |
| `verificeret_dato` | |

### 6–9 · Kildetyper, Kilderoller og relationerne

**Kildetyper** og **Kilderoller**: F + `noegle`, `navn`, `beskrivelse`, `aktiv` (`ja`/`nej`), `sortering`. Standardværdierne fra §12 oprettes ved en ny fil.

**KildeTypeRelationer**: F + `kilde_id`, `kildetype_id`.
**KildeRolleRelationer**: F + `kilde_id`, `kilderolle_id`. Rollen i en konkret historie står i `Kildeanvendelse.kilderolle_id`.

### 10 · JournalistiskeProfiler

Én række pr. tekstindførsel, så hver indførsel kan have eget grundlag og egen dato.

| Kolonne | Indhold |
|---|---|
| F | |
| `kilde_id` | |
| `felt` | `ekspertise` · `faglig_viden` · `personlige_erfaringer` · `relevant_baggrund` · `tidligere_anvendelse` · `fremtidig_anvendelse` · `interesser` · `bindinger` · `faglige_begraensninger` · `formidlingsevne` · `kontaktoplevelser` · `journalistiske_noter` · `anbefalinger` |
| `tekst` | |
| `grundlag` | Se fælles værdilister. |
| `dato` | |
| `synlighed` | |

---

## 4. Emner og organisering

**11 · Emneord**: F + `navn`, `normaliseret` *(afledt)*, `stofomraade_id` (valgfri), `beskrivelse`, `sammenflettet_til_id` (efter sammenfletning peger det gamle emneord på det nye og skjules), `aktiv`.

**12 · Emnetilknytninger**: F + `objekt_type`, `objekt_id`, `emneord_id`, `foreslaaet` (`ja` hvis det kom fra et forslag, som brugeren godkendte).

**13 · Stofområder**: F + `noegle`, `navn`, `beskrivelse`, `aktiv`, `sortering`. Standard: politik, kultur, kriminalitet, erhverv, sundhed, transport, uddannelse, miljø, sport, social.

**14 · Stoftilknytninger**: F + `objekt_type`, `objekt_id`, `stofomraade_id`.

**21 · Samlinger**: F + `navn`, `beskrivelse`, `type` (`manuel` / `dynamisk`), `gemt_soegning_id` (dynamisk), `ejer_id`, `synlighed`, `sortering`.

**22 · Samlingsmedlemmer**: F + `samling_id`, `objekt_type`, `objekt_id`, `sortering`.

**23 · Favoritter**: F + `bruger_id`, `objekt_type`, `objekt_id`.

---

## 5. Journalistisk arbejde

### 15 · Kontakthistorik

| Kolonne | Indhold |
|---|---|
| F | |
| `kilde_id` | |
| `case_id` · `anvendelse_id` | Valgfri. |
| `dato` · `tidspunkt` | `tidspunkt` som `HH:mm`. |
| `kontaktform` | `telefon` · `sms` · `email` · `fysisk_moede` · `videomoede` · `interview` · `baggrundssamtale` · `ubesvaret` · `andet` |
| `emne` · `referat` · `resultat` | |
| `journalist_id` | |
| `opfoelgning_dato` | Opretter en Opfølgning, når udfyldt. |
| `aftale_anonymitet` · `aftale_citat` · `aftale_baggrund` | `ja` / `nej` / tom. Gælder kun denne kontakt (§16). |
| `aftale_note` | |

### 16 · Kildeanvendelse

| Kolonne | Indhold |
|---|---|
| F | |
| `kilde_id` | |
| `artikel_id` · `case_id` | Valgfri. |
| `dato` | |
| `historie_emne` · `arbejdstitel` · `vinkel` | |
| `kilderolle_id` | Rollen i netop denne historie. |
| `bidrag` | Hvad kilden konkret bidrog med. |
| `interviewform` | Nøgle fra Kategorier (`interviewform`): telefon, fysisk, video, e-mail, skriftligt, andet. |
| `journalist_id` · `medie` | |
| `artikel_url` · `publiceringsdato` | Kan også ligge i Artikler. |
| `status` | `overvejet` · `kontaktet` · `interviewet` · `baggrund` · `publiceret` · `ikke_anvendt` |
| `aftale_anonymitet` · `aftale_citat` · `aftale_baggrund` · `aftale_note` | Som Kontakthistorik. |
| `noter` | |

### 17 · Artikler

F + `titel`, `url`, `medie`, `publiceringsdato`, `journalist_id`, `stofomraade_id`, `noter`.

### 18 · Cases

| Kolonne | Indhold |
|---|---|
| F | |
| `case_nr` | Læsbart løbenummer `CASE-0001`. |
| `arbejdstitel` · `beskrivelse` · `problemstilling` | |
| `personlige_erfaringer` · `vinkler` | |
| `geografi` · `kommune` | |
| `oprindelse` | Hvor casen kom fra (læsertip, kilde, opslag …). |
| `aktualitet` | Fri tekst eller dato. |
| `journalist_id` | |
| `tidligere_publiceringer` | |
| `naeste_opfoelgning` | |
| `seneste_kontakt` | *(afledt)* |
| `status` | `mulig` · `ikke_kontaktet` · `kontakt_forsoegt` · `kontakt_etableret` · `kraever_opfoelgning` · `relevant_nu` · `tidligere_anvendt` · `afventer` · `ikke_aktuel` · `arkiveret` |
| `foelsom` · `synlighed` | |

Stofområde, emneord og dokumentation ligger i relationsarkene.

### 19 · Casekilder

F + `case_id`, `kilde_id`, `rolle` (fri tekst: "forælder", "skoleleder"), `note`.

### Kildeanvendelse.paa_vegne *(skemaversion 10)*

`ja` = kilden udtaler sig på vegne af en myndighed eller organisation (talsperson), `nej` = på egne vegne, tom = appen foreslår ud fra kildetype (Pressekontakt), titel (presse, kommunikation, talsperson …) og funktioner. Talspersoner har deres egen kategori i artiklernes køns- og aldersfordeling.

### Artikler: geografi *(skemaversion 11)*

`sted` (fx Fensmark), `kommune` (rettes til navnet på listen over de 98 kommuner, fx "næstved kommune" → "Næstved") og `land` (tomt = Danmark; ellers fx Tyskland = udlandet).

### Artikler: tone og historietype *(skemaversion 16)*

`tone` = `positiv`, `neutral` eller `negativ`. `historietype` = en af `helte`, `konstruktiv`, `kritisk`, `konflikt`, `ulykke`, `kriminalitet`, `service`, `portraet`, `nyhed`, `andet`. Begge er valgfrie.

### Artikelsamlinger: begivenheder *(skemaversion 16)*

`type` kan nu også være `begivenhed`. Begivenheder har `fra_dato`, `til_dato` og `sted`. For emner og sager er de tomme.

### Kilder: alder ved interview *(skemaversion 15)*

`alder_oplyst` = alderen, kilden har oplyst (helt tal). `alder_dato` = datoen for oplysningen. For engangskilder er det artiklens dato, ellers dagen hvor alderen blev skrevet eller rettet. Alderen på en anden dato regnes frem eller tilbage med hele kalenderår. Fødselsdato eller -år går forud. Statistikken over artikler bruger alderen på artiklens publiceringsdato.

### Artikelsamlinger og Samlingsartikler *(skemaversion 14)*

`Artikelsamlinger` (`asm_`): `navn` (unikt), `type` (`emne` eller `sag`), `beskrivelse`, `status` (`aktiv` eller `afsluttet`). `Samlingsartikler` (`asa_`): `samling_id`, `artikel_id`, `note`. En artikel kan ligge i flere samlinger, men kun én gang i hver. En samling eller artikel i papirkurven skjuler linkene uden at slette dem, så alt kommer igen ved gendannelse. Sammenfletning af artikler flytter linkene.

### Organisationer: konstituering *(skemaversion 12–13)*

`flertal` = partierne bag konstitueringen (borgmesterflertallet), adskilt af semikolon, fx "Socialdemokratiet; Venstre". `flertal_note` = fx "Konstitueringsaftale 2026–2029". `opposition` (skemaversion 13) = partierne i oppositionen, samme format. Er `opposition` tom, regnes alle partier uden for flertallet som opposition. Er den udfyldt, er et parti, der hverken står i flertal eller opposition, "ikke placeret". Løsgængere (partiet "Uden for partierne", UP) placeres hver for sig. De står med deres kilde-id (`kil_…`) i `flertal` eller `opposition`.

`presse_orden` = den valgte rækkefølge på organisationens pressekontakter: kilde-id'er adskilt af semikolon. Pressekontakter, der ikke står i listen, kommer bagefter. *Skemaversion 17.*

`kontakt_orden` = den valgte rækkefølge på organisationens kontaktpersoner, opbygget på samme måde. Grupperne bevarer deres egen rækkefølge, og listen afgør kun rækkefølgen inden for hver gruppe. *Skemaversion 18.*

### 19a · Caseartikler *(skemaversion 4)*

F + `case_id`, `artikel_id` (→ Artikler), `note` (fx "Første artikel", "Opfølgning"). En artikel kan høre til flere cases. Artikler, som en kilde i casen er registreret med (Kildeanvendelse med både `case_id` og `artikel_id`), vises også på casen uden en række her. Et link fra en kilde til en artikel gemmes som Kildeanvendelse med status `publiceret`.

### 19b · Udvalg *(skemaversion 6)*

F + `organisation_id`, `navn`, `kortnavn`, `noter`, `aktiv` (ja/nej – "nej" = nedlagt). Navnet er unikt i organisationen. "Teknik- og Miljøudvalget", "teknik og miljø" og "Udvalget for Teknik og Miljø" regnes for samme udvalg.

### 19c · Udvalgsposter *(skemaversion 6)*

F + `udvalg_id`, `kilde_id`, `rolle` (`formand`, `naestformand`, `medlem`, `stedfortraeder`), `startdato`, `slutdato` (år eller dato), `nuvaerende` (ja/nej), `note`. En kilde kan kun have én nuværende post i samme udvalg. Slettes kilden permanent, slettes dens poster med.

### 20 · Relationer

| Kolonne | Indhold |
|---|---|
| F | |
| `fra_type` · `fra_id` | `kilde` / `organisation` / `case` |
| `til_type` · `til_id` | |
| `relationstype` | Nøgle fra Kategorier (`relationstype`): ansat_hos, tidligere_ansat_hos, medlem_af, formand_for, bestyrelsesmedlem_i, anbefalet_af, pressemedarbejder_for, kontaktperson_for, tilknyttet_case … |
| `beskrivelse` | |
| `startdato` · `slutdato` | |
| `kildehenvisning` | Dokumentation for relationen (påkrævet ved verificering). |
| `verificering` | `verificeret` · `ikke_verificeret` · `tvivlsom` |

Relationer udledes aldrig automatisk (§19). Ansættelser vises dog også ud fra Organisationstilknytninger uden at blive kopieret hertil.

### 24 · Noter

F + `objekt_type`, `objekt_id`, `tekst`, `grundlag`, `synlighed`, `bruger_id`.

### 25 · Dokumentation

F + `objekt_type`, `objekt_id`, `titel`, `type` (`link` · `placering` · `reference`), `url_eller_placering`, `dato`, `note`.

### 26 · Indbakke

F + `type` (`laesertip` · `potentiel_kilde` · `interessant_person` · `kontaktoplysninger` · `signatur` · `henvisning` · `link` · `mulig_case`), `titel`, `tekst`, `url`, `status` (`ny` · `behandlet` · `konverteret` · `kasseret`), `konverteret_til_type`, `konverteret_til_id`, `bruger_id`.

### 27 · Kildeefterlysninger

F + `historie`, `beskrivelse`, `kildetype_id`, `kilderolle_id`, `emneord_tekst`, `geografi`, `deadline`, `status` (`aaben` · `fundet` · `lukket`), `fundet_kilde_id`, `journalist_id`.

### 28 · Opfølgninger

F + `titel`, `beskrivelse`, `dato`, `tidspunkt`, `journalist_id`, `prioritet` (`lav` · `normal` · `hoej`), `status` (`aaben` · `afsluttet`), `udsat_fra` (oprindelig dato ved udsættelse), `objekt_type`, `objekt_id`, `afsluttet_dato`.

---

## 6. Felter, konfiguration og system

### 29 · Brugerfelter

| Kolonne | Indhold |
|---|---|
| F | |
| `noegle` | Unik, fx `parti_forkortelse`. |
| `navn` | Visningsnavn. |
| `felttype` | `tekst` · `langtekst` · `dato` · `ja_nej` · `valg` · `flervalg` · `url` · `tal` |
| `valgmuligheder` | Semikolonsepareret (`valg`, `flervalg`). |
| `objekt_type` | `kilde` (standard) / `organisation` / `case` |
| `kildetype_noegler` | Semikolonsepareret liste af kildetyper, feltet vises for. Tom = alle. |
| `gruppe` | Overskrift i formularen ("Politik", "Forskning"). |
| `standard` | `ja` = systemfelt fra §13 (B-17). |
| `aktiv` · `sortering` | |

Standardfelter (udsnit): `parti`, `parti_forkortelse`, `tidligere_partier`, `politisk_niveau`, `valgperiode`, `politiske_poster`, `udvalg`, `maerkesager`, `ordfoererskaber` (politiker) · `ekspertise_omraader`, `forskningsomraader`, `specialer`, `uddannelse`, `akademisk_titel`, `publikationer`, `forskningsprofil_url`, `orcid`, `formidlingssprog`, `faglige_begraensninger` (ekspert/forsker) · `relevant_problemstilling`, `livsomstaendigheder`, `mulige_vinkler`, `tidligere_medvirken`, `aftaler_medvirken`, `aftaler_foto_video`, `aktualitet`, `saerlige_kontaktbetingelser` (erfaringskilde/caseperson) · `ansvarsomraader`, `presseberedskab`, `aabningstider`, `alternative_pressekontakter` (pressekontakt) · `virksomhed`, `branche`, `cvr`, `ejerforhold`, `bestyrelsesposter` (erhverv) · `forening`, `funktion`, `ansvarsomraade`, `daekningsomraade` (forening).

### 30 · Brugerfeltværdier

F + `felt_id`, `objekt_type`, `objekt_id`, `vaerdi` (flervalg semikolonsepareret).

### 31 · Kategorier

F + `liste`, `noegle`, `navn`, `aktiv`, `sortering`.
Lister: `organisationstype`, `relationstype`, `interviewform`, `kontaktkategori`, `indbakketype`, `medie`.

### 32 · Synonymer

F + `udtryk`, `synonymer` (semikolonsepareret), `type` (`synonym` / `forkortelse`).
Eksempler: `skolelukning; skolelukninger; lukning af skole` · `FL; Fælleslisten` (fiktivt parti fra demodata) · `PPR; pædagogisk-psykologisk rådgivning`.

### 33 · Brugere

F + `navn`, `initialer`, `email`, `rolle` (`superadministrator` · `journalist` · `laesebruger`), `aktiv`. I 1.0 findes én bruger med rollen `superadministrator`.

### 34 · GemteSøgninger

F + `navn`, `bruger_id`, `soegetekst`, `filtre_json`, `sortering`.

### 35 · Importprofiler

F + `navn`, `format`, `kolonnematch_json`, `tildelinger_json`, `tegnsaet`, `separator`.

### 36 · Importhistorik

F + `tidspunkt`, `bruger_id`, `filnavn`, `format`, `antal_oprettet`, `antal_opdateret`, `antal_sprunget_over`, `backup_fil`, `status` (`gennemfoert` · `fortrudt` · `delvist_fortrudt`), `fortrudt_tidspunkt`.

### 37 · Ændringslog

Ingen fælles kolonner (rækker ændres aldrig).

| Kolonne | Indhold |
|---|---|
| `id` | `log_…` |
| `tidspunkt` · `bruger_id` | |
| `handling` | `opret` · `ret` · `slet` · `gendan` · `slet_permanent` · `flet` · `import` · `fortryd_import` · `migrering` |
| `ark` · `raekke_id` | |
| `felt` | Tom ved opret/slet. |
| `gammel_vaerdi` · `ny_vaerdi` | Tømmes ved permanent sletning (B-12). |
| `batch_id` | Grupperer ændringer fra samme handling (import, sammenfletning, masseændring). |

### 38 · Eksportlog

`id`, `tidspunkt`, `bruger_id`, `format`, `omfang` (`enkelt` · `markerede` · `samling` · `filter` · `alle`), `antal`, `felter` (feltnøgler, aldrig værdier).

### 39 · Indstillinger

`noegle`, `vaerdi`, `beskrivelse`. Eksempler: `kopiformat_navn_titel_parti`, `backup_frekvens_timer`, `backup_opbevaring_dage`, `papirkurv_slettefrist_dage`, `aendringslog_slettefrist_maaneder`, `standard_land`, `standard_landekode`.
Personlige indstillinger uden kildedata (tema, layout, kolonner) ligger i browseren.

### 40 · Metadata

`noegle`, `vaerdi`: `fil_id` (UUID for kartoteket), `skemaversion`, `appversion`, `oprettet`, `sidst_skrevet`, `sidst_skrevet_af` (`Kildekartotek 1.0.0`), `kontrolsum_<ark>` (SHA-256 over arkets celleværdier).

---

## 7. Migrering og validering

- **Skemaversion 2 (Kildekartotek 1.1):** kolonnerne `kildeart`, `funktion`, `ring_ikke` og `bemanding` i Kilder og `sikker_post` i Kontaktoplysninger, samt standardlisten `funktion` i Kategorier. Filer fra 1.0 opgraderes automatisk ved åbning: der tages backup, kolonnerne og listen tilføjes, og filen gemmes. Datakontrollen nævner ikke de nye kolonner som mangler.
- `Metadata.skemaversion` styrer migreringer. Hver migrering er en ren funktion `v(n) → v(n+1)`, der kun tilføjer ark, kolonner og standardværdier eller flytter data. Den sletter aldrig. Der tages backup før migrering.
- Validering ved indlæsning (B-10):
  - Påkrævede ark og kolonner findes. Manglende kolonner kan tilføjes automatisk efter godkendelse.
  - `id` har gyldigt præfiks og er unikt i arket.
  - Henvisninger (`*_id`) peger på eksisterende, ikke-permanent-slettede rækker.
  - Værdilister indeholder kendte nøgler.
  - Datoer er gyldige ISO 8601.
  - Telefonnumre og andre tekstfelter er ikke konverteret til tal.
  - Højst én `primaer = ja` pr. kanal og objekt.
- Resultatet vises som en valideringsrapport på dansk med ark, række-ID, felt og foreslået handling. Fejl, der forhindrer sikker brug (manglende ark, dublerede ID'er), blokerer lagring, indtil de er løst.

---

## 8. Entitetsrelationer (forenklet)

```
Organisationer ─┬─< Organisationstilknytninger >─ Kilder
  (overordnet)  │                                  │
                ├─< Kontaktoplysninger >───────────┤
                ├─< Navnealiaser >─────────────────┤
                │                                  ├─< KildeTypeRelationer >─ Kildetyper
                │                                  ├─< KildeRolleRelationer >─ Kilderoller
                │                                  ├─< JournalistiskeProfiler
                │                                  ├─< Kontakthistorik
                │                                  ├─< Kildeanvendelse >─ Artikler
                │                                  └─< Casekilder >─ Cases
Kilder · Organisationer · Cases ─< Emnetilknytninger >─ Emneord ─ Stofområder
Kilder · Organisationer · Cases ─< Relationer >─ Kilder · Organisationer · Cases
Alle objekter ─< Noter · Dokumentation · Opfølgninger · Samlingsmedlemmer · Favoritter · Brugerfeltværdier
```


## Dokumentkilder (skemaversion 19)

Dokumenter og hjemmesider, som en artikel bygger på, fx en dagsorden, en rapport eller en hjemmeside. De er hverken personer eller organisationer og står derfor i deres eget ark.

| Kolonne | Indhold |
|---|---|
| `id` | `dok_…` |
| `artikel_id` | Artiklen |
| `type` | dagsorden, hjemmeside, rapport, aktindsigt, pressemeddelelse, sociale_medier, data, lov, hoeringssvar, anklageskrift, retsmoedebegaering, andet |
| `titel` | Titel. Mangler den, dannes den ud fra linket |
| `url` | Link, kun http(s). Altid tom for anklageskrift og retsmødebegæring |
| `dato` | Dokumentets dato (ÅÅÅÅ-MM-DD) |
| `organisation_id` | Myndighed eller afsender (valgfri) |
| `note` | Fx punkt eller side |
| `journalnummer` | Politiets journalnummer. Kun for anklageskrift og retsmødebegæring. *Skemaversion 35.* |

Dokumenter flyttes med, når artikler sammenflettes, og slettes sammen med artiklen.


## Artikelrelationer (skemaversion 20)

Relaterede artikler, fx tidligere artikler om samme sag eller en opfølgning. En relation gælder begge veje og gemmes kun én gang.

| Kolonne | Indhold |
|---|---|
| `id` | `arl_…` |
| `artikel_id` | Den ene artikel |
| `relateret_id` | Den anden artikel |
| `note` | Reserveret til en kort note |

Ved sammenfletning flyttes relationerne til den artikel, der beholdes. Dubletter og relationer mellem de to sammenflettede artikler fjernes. Når en artikel slettes, slettes dens relationer også.


## Importhistorik: aendringer_json (skemaversion 21)

Ved artikelimporter (`format` = `artikler`) gemmes de felter, importen ændrede på eksisterende artikler, som JSON: `[{ id, foer: {...}, efter: {...} }]`. Det bruges til at fortryde importen. Kun felter, der stadig har den importerede værdi, sættes tilbage.


## Artikler: ekstra_kommuner og ekstra_steder (skemaversion 22)

Sekundære kommuner og steder ud over den primære `kommune` og det primære `sted`, adskilt af semikolon. Fra 1.48 gemmes steder som `Sted|Kommune` i `ekstra_steder`, mens `ekstra_kommuner` kun indeholder hele kommuner uden sted. Sekundære stofområder ligger i *Stoftilknytninger* med `objekt_type` = `artikel`. Kommunenavne normaliseres efter kommunelisten. Geografifilteret matcher både primære og sekundære.


## Artikelsamlinger: case_id (skemaversion 23)

Valgfri kobling til en case. Samlingens artikler er så de direkte tilføjede plus casens artikler (Caseartikler og kildeanvendelser i casen). Nye artikler, der lægges i en samling med case, gemmes som Caseartikler.

## Årshjul (skemaversion 24)

- `Artikler.artikelstatus`: tom = udgivet (alle artikler fra før 1.50), `ide` eller `planlagt`. Planlagte artikler har tom `publiceringsdato` og tæller ikke med i statistikken eller i Artikelbanken, før de er udgivet.
- `Artikler.planlagt_dato`: den planlagte dato (ÅÅÅÅ-MM-DD) eller tom. Bevares efter udgivelse.
- `Artikelsamlinger.gentagelse`: tom = én gang, `aarlig` = hvert år på samme dato fra `fra_dato`. Kræver `fra_dato`. En årlig begivenheds artikler hører til den udgave, der svarer til artiklens år (udgivelsesdato eller planlagt dato).
- Ved udgivelse sættes `publiceringsdato`, og kildeanvendelser med status `publiceret` på artiklen får samme `dato` og `publiceringsdato`.

## Artikelsamlinger: udgaver (skemaversion 25)

- `gentagelse`: tom, `aarlig` (samme dato), `aarlig_ugedag`, `hvert_2`, `hvert_4` (samme ugedag) eller `datoer` (uregelmæssigt).
- `udgaver`: kendte datoer for de andre udgaver end `fra_dato`/`til_dato`, adskilt af `; `, hver `ÅÅÅÅ-MM-DD` eller `ÅÅÅÅ-MM-DD/ÅÅÅÅ-MM-DD`. År uden kendt udgave anslås ud fra den seneste kendte (ikke ved `datoer`); anslåede udgaver gemmes ikke.
- En artikel hører til den udgave, der ligger nærmest dens dato (udgivelsesdato eller planlagt dato). Uden dato: den næste kommende udgave.

## Valgt udgave og kommune (skemaversion 26)

- `Samlingsartikler.udgave`: fra-datoen for den udgave af en gentagen begivenhed, artiklen er lagt på, eller tom (= udgaven tættest på artiklens dato). Kan pege på en anslået udgave. Rettes en udgaves dato, rettes valget med; fjernes udgaven, tømmes valget.
- `Artikelsamlinger.kommune`: begivenhedens kommune (navn som i kommunelisten).

## Artikelsamlinger: kategori (skemaversion 27)

- `kategori`: begivenhedens type: `politik`, `valg`, `kultur`, `sport`, `erhverv`, `maerkedag`, `saeson` (sæsonhistorie), `andet` eller tom.

### Artikelsamlinger.kommune – Flere steder

Værdien `Flere steder` betyder, at begivenheden foregår flere steder (fx 1. maj). Så bruges artiklernes `kommune` og `ekstra_kommuner` som begivenhedens kommuner i filtre og visninger.

### Artikelsamlinger.links (skema 28)

Links til fx arrangøren, ét pr. linje i formatet `https://adresse | tekst` (teksten er valgfri). Kun http- og https-adresser gemmes.

### Artikelsamlinger.foerste_gang (skema 29)

Hvornår begivenheden blev holdt første gang: et årstal (`1945`) eller en dato (`1945-05-05`). Bruges til jubilæer: rund = hvert 10. år, halvrund = 5, 15, 25 …


### Artikelsamlinger.fra_tid og til_tid (skema 31)

Valgfrit start- og sluttidspunkt på en begivenhed, gemt som `TT:MM` (fx `19:30`). Tidspunktet gælder alle begivenhedens datoer og vises kun, når det er udfyldt: `kl. 19.30–22.00`, `kl. 19.30` eller `til kl. 22.00`. Migreringen fra skema 30 tilføjer kolonnerne tomme; der tages backup først, og intet eksisterende ændres. Importen fra Årshjulet udfylder dem fra kolonnerne Starttidspunkt/Sluttidspunkt (eller Tidspunkt), hvis de findes, og kun når feltet er tomt.

### Artikler: læsertal (skema 30)

`sidevisninger` og `konverteringer` er hele tal. `sidevisninger_dato` og `konverteringer_dato` er datoen for seneste opdatering af hvert tal.

`antal_ord` og `antal_anslag` er hele tal. `prioritet` er `a`, `b`, `c` eller `note` (A-, B- eller C-historie eller note). De tre felter bruges kun i statistikken. *Skemaversion 37.*

### Artikelsamlinger.inaktiv (skema 32)

`ja` betyder, at begivenheden er inaktiv i Årshjulet: den skjules i hjul og liste, indtil den gøres aktiv igen, eller *Vis inaktive* slås til. Tom = aktiv. Gælder alle begivenhedens datoer. Migreringen fra skema 31 tilføjer kolonnen tom (backup først; intet ændres). Runde fødselsdage, der er gjort inaktive, gemmes i Indstillinger under nøglen `aarshjul_inaktive_foedselsdage` som en JSON-liste af `kilde-id|dato`. Importen fra Årshjul-appen læser kolonnen *Inaktiv* for nye begivenheder.

### Artikelsamlinger.praecision (skema 33)

Omtrentlig tid på en begivenhed. Tom betyder fast dato. `uge` betyder hele ugen omkring fra_dato (mandag–søndag). `maaned` betyder hele måneden, eller månederne fra fra_dato til til_dato. `periode` betyder, at fra_dato og til_dato er omtrentlige yderpunkter. `ukendt` betyder endnu uden tidspunkt: begivenheden har ingen udgaver og står under fanen *Uden dato* i Årshjulet. Udgaverne udvides til hele ugen eller måneden, når de beregnes. De gemte datoer ændres ikke, og en tilbagevendende begivenhed gentages som før. Migreringen fra skema 32 tilføjer kolonnen tom (backup først; intet ændres). Importen fra Årshjul-appen læser kolonnen *Præcision*.


## Artikler: indhold (skemaversion 34)

Særligt indhold i artiklen, adskilt af semikolon: `video`, `billedserie`, `grafik`, `lyd`, `liveblog`.
