# Versionshistorik

Versionsnummeret står nederst i menuen og under *Mere* i appen.

## 1.88.4 – 2. januar 2027

- Rettet: I felterne *Fra* og *Til* under filtrene for omfang og sidevisninger mistede feltet fokus efter hvert ciffer, så man skulle klikke i det igen. Nu kan man skrive hele tallet i ét stræk.

## 1.88.3 – 2. januar 2027

- Artikelbanken har fået et filter for **Omfang** ved siden af *Læsertal*. Det har tre valg:
  - **Uregistreret omfang** viser artikler uden både antal ord og antal anslag.
  - **Antal ord fra–til …** viser artikler med et antal ord i det interval, du skriver.
  - **Antal anslag fra–til …** virker på samme måde for anslag.
- Valget *Uden antal ord* fra 1.88.2 er flyttet fra filteret *Læsertal* til filteret *Omfang*, hvor det hedder *Uregistreret omfang*.

## 1.88.2 – 2. januar 2027

- Filteret *Læsertal* i Artikelbanken har fået valget **Uden antal ord**. Det viser de artikler, hvor antal ord endnu ikke er registreret, så du nemt kan finde dem og udfylde tallet.

## 1.88.1 – 2. januar 2027

- Når en artikel har fået antal ord eller anslag, er tallene låst. Kortet *Omfang og prioritet* viser dem som tekst, fx "1.114 ord · 6.391 anslag". Du kan først ændre dem efter at have trykket **Ret omfang**. Så kommer du ikke til at rette omfanget, når du vil rette sidevisninger eller konverteringer.
- Prioriteten kan stadig ændres med ét klik.

## 1.88.0 – 1. januar 2027

- **Omfang og prioritet på artikler.** Artikelsiden har fået kortet *Omfang og prioritet*:
  - **Prioritet:** A-historie, B-historie, C-historie eller Note. Prioriteten gemmes med ét klik, og et klik mere fjerner den.
  - **Antal ord** og **antal anslag**. Tal med punktum, fx 3.900, er tilladt. Et tomt felt fjerner tallet.
  - Felterne bruges kun i statistikken.
- **Statistik i Artikelbanken:**
  - Nøgletallene *ord pr. artikel* og *anslag pr. artikel*.
  - Søjler for *Prioritet*, *Ord pr. artikel efter prioritet*, *Anslag pr. artikel efter prioritet*, *Sidevisninger pr. artikel efter prioritet* og *Ord pr. artikel efter historietype*.
  - Listen *Længste artikler*.
  - Snittene regnes kun på artikler, der har et tal.
- Rettet: Et løst "0" kunne stå i Artikelbankens statistik, når ingen artikler havde læsertal.
- Skemaversion 37: kolonnerne `antal_ord`, `antal_anslag` og `prioritet` i Artikler. Ældre filer opgraderes automatisk ved åbning, og der tages backup først.

## 1.87.5 – 1. januar 2027

- Artikellisten har fået egne ikoner for **Grafik eller kort** (et lilla kort) og **Lyd eller podcast** (en orange mikrofon).
- Er en artikel markeret med flere slags indhold, vises kun ét ikon. Rækkefølgen er video, billedserie, liveblog, grafik eller kort og til sidst lyd eller podcast.
- Knapperne under *Indhold* på artikelsiden har fået samme ikoner.

## 1.87.4 – 28. december 2026

- **Print / PDF af årshjulet:**
  - Linjen under overskriften viser ikke længere "Kildekartotek" og antal punkter.
  - Dato og tid for udskriften er nu et valg, *Dato og tid for udskriften*, og står som "Udskrevet 28.12.2026 kl. 10.15". Valget er slået fra som standard.
  - Valgte filtre står der stadig, fx "Runde fødselsdage · 50 år".
- Rettet: Et løst "0" kunne stå ved siden af menuen *Type* i årshjulet.

## 1.87.3 – 28. december 2026

- **Årshjulet kan filtrere runde fødselsdage.**
  - Menuen *Type* har fået valget **Runde fødselsdage**. Før forsvandt fødselsdagene, så snart du valgte en type.
  - Når du ser runde fødselsdage, kommer menuen **Alder** frem, så du kan vise fx kun 50-årsdage.
  - Begge filtre kan kombineres med kommunefilteret.
- **Kommune direkte fra årshjulet.** Fødselsdagskortet har en knap til at knytte en kommune til personen. Kommunen gemmes på kilden, står på kortet og bruges af kommunefilteret.

## 1.87.2 – 28. december 2026

- Sorteringen i Artikelbanken har fået **Færrest kilder** ved siden af *Flest kilder*.
- Når du sorterer efter antal kilder, deles listen i grupper som "4 kilder · 1 artikel". Artikler uden kilder samles under "Ingen kilder".
- Sorteringen efter antal kilder er hurtigere i store artikelbanker.

## 1.87.1 – 27. december 2026

- Søgefeltet i Artikelbanken finder nu også artikler på en unavngiven kildes navn og interne note. Søger du fx på den sigtedes navn, får du de artikler, hvor personen medvirker. Navnet står stadig ikke i listen, hvor kilden kun er "Sigtet".

## 1.87.0 – 27. december 2026

- **Unavngivne kilder vises kun ved typen.** I artikler, lister, søgeresultater og print står en sigtet kun som "Sigtet".
- **Intern note:** Feltet *Uddybning* hedder nu **Intern note**. Noten står kun på kildens egen side, under navnet og fødselsdatoen, og under *Avanceret → Noter*. Du kan søge på noten, men den står ikke i søgeresultatet.
- **Eksisterende kilder:** Ældre unavngivne kilder, der hedder fx "Sigtet, Rumænsk tyv", rettes automatisk, første gang filen åbnes i den nye version. Navnet bliver "Sigtet", og "Rumænsk tyv" bliver en intern note. Der tages backup først, og intet slettes.
- Skemaversion 36. Den ændrer ingen kolonner.

## 1.86.1 – 27. december 2026

- Dialogen *Unavngiven kilde* har fået feltet **Fødselsdato eller -år**, fx 12-03-1988 eller 1988.
- På kildens egen side står fødselsdatoen og alderen sammen med navnet, fx "Født: 12.03.1988 (38 år)". Andre steder vises højst alderen, og kilden kommer ikke med på listen over runde fødselsdage.

## 1.86.0 – 27. december 2026

- **Retsdokumenter.** *Dokumenter og hjemmesider* har to nye typer: **Anklageskrift** og **Retsmødebegæring**.
  - Når du vælger en af dem, forsvinder feltet *Link*. I stedet kommer feltet **Politiets journalnummer**, fx 4400-80123-00456-26. Et retsdokument kan ikke gemmes med et link.
  - Skriver du ingen titel, bliver den fx "Anklageskrift, j.nr. 4400-80123-00456-26".
  - Journalnummeret er søgbart. Under *Brug et dokument, du har brugt før* kan du finde samme anklageskrift igen, når du skriver om sagen næste gang. Journalnummeret kommer også med i Print / PDF.
- Skemaversion 35: kolonnen `journalnummer` i Dokumentkilder. Ældre filer opgraderes automatisk ved åbning, og der tages backup først.

## 1.85.2 – 27. december 2026

- I dialogen *Unavngiven kilde* kan du nu også skrive **telefon og e-mail**, så du kan kontakte fx et vidne eller en forurettet igen. Ligesom navnet står de på kildens egen side, hvor Ring, SMS og E-mail virker som for andre kilder.
- Navn og kontaktoplysninger kan bruges ved alle typer: Tiltalt, Sigtet, Domfældt, Forurettet, Vidne, Anonym kilde og dine egne typer.

## 1.85.1 – 27. december 2026

- Du kan søge en unavngiven kilde frem på dens navn, både i den globale søgning og i kildelisten. Navnet står aldrig i søgeresultatet. Der står kun "Navn: Skjult – åbn kilden for at se det".
- Når du er inde på kildens side, står navnet direkte under rollen. Du skal ikke længere trykke *Vis navn*.

## 1.85.0 – 27. december 2026

- **Unavngivne kilder kan få et navn.** Dialogen *Unavngiven kilde* har nu et valgfrit felt til navn. Navnet vises ikke i lister, artikler, print og e-maillister, hvor kilden står ved sin rolle, fx "Tiltalt, mand fra Næstved". På kildens egen side står navnet først, når du trykker **Vis navn**. Det vises kun, til du forlader siden.
- **Når en sigtet eller tiltalt går igen,** og du skriver et navn, der allerede er registreret, foreslår dialogen den eksisterende kilde. **Brug i artiklen** genbruger den, så samme person kan følges gennem sagen. Du kan også finde kilden på navnet i søgningen og i *Tilføj kilde*.
- Uden navn oprettes kilden som før på ny i hver artikel.

## 1.84.1 – 27. december 2026

- **Print / PDF** i Artikelbanken har fået valget **Kommune (egen kolonne)**. Kolonnen viser artiklens kommune og eventuelle andre kommuner. Artikler fra udlandet viser landet.

## 1.84.0 – 27. december 2026

- **Unavngivne kilder.** Artiklens kildeliste har en ny knap: **+ Unavngiven**. Den er til fx en tiltalt, der ikke nævnes ved navn.
  - Du vælger typen med ét klik: Tiltalt, Sigtet, Domfældt, Forurettet, Vidne eller Anonym kilde. *Anden type* tilføjer din egen.
  - Uddybning, by, køn, alder og kilde til udtalelsen kan udfyldes, men er ikke påkrævet. Kilden vises som fx "Tiltalt, mand fra Næstved".
  - Der registreres aldrig et navn. Kilden oprettes på ny i hver artikel, så to tiltalte i to sager ikke bliver blandet sammen. Den står ikke i den store kildeliste, foreslås ikke til genbrug og kommer ikke med på dubletlisten. Den tæller med i artiklens kilder og i statistikken.
  - Tiltalt, Sigtet, Domfældt og Forurettet får rollen *Partskilde*, og Vidne får *Øjenvidne*. Rollen kan rettes bagefter.
- *Indstillinger → Unavngivne kilder* lister typerne. Her kan du tilføje, fjerne og flytte dem.
- Dommere og anklagere registreres fortsat bedst som organisationen, fx *Retten i Næstved* eller *Anklagemyndigheden*.

## 1.83.0 – 27. december 2026

- **Print / PDF** i Artikelbanken har flere valg, delt i tre grupper:
  - *Om artiklen:* medie, sted og stofområde, URL, kort beskrivelse, historietype og indhold, emneord, relaterede artikler.
  - *Kilder:* medvirkende kilder, antal kilder og dokumenter.
  - *Læsertal:* sidevisninger og konverteringer.
- Antal og læsertal står i egne kolonner med tallene højrestillet. Øverst står det samlede antal kilder og dokumenter og summen af sidevisninger og konverteringer. Summen viser, hvor mange artikler der har tal.
- URL og linjen med medie, sted og stofområde kan nu fravælges.

## 1.82.1 – 26. december 2026

- Filteret *Stofområde* i Artikelbanken har fået valget **Uden stofområde**. Det viser de artikler, der hverken har et primært eller et sekundært stofområde, så du kan finde dem og give dem et.

## 1.82.0 – 26. december 2026

- *Indstillinger* har fået afsnittet **Stofområder**. Det viser de stofområder, du har, og knappen **Tilføj og ret …** åbner samme vindue som i Artikelbanken. Her kan du tilføje, omdøbe, flytte, skjule og slette stofområder. Hidtil lå det kun i menuen *…* i Artikelbanken.

## 1.81.2 – 26. december 2026

- Ikonerne for billedserie og liveblog i artikellisten er nu lige så tydelige som video: billedserie er hvid på grøn, og liveblog er hvid på rød. Video er stadig hvid på blå.

## 1.81.1 – 26. december 2026

- I artikellisten viser ikonet nu også billedserier og liveblogs. Video trumfer billedserie, og billedserie trumfer liveblog. En artikel med både video og billedserie får altså video-ikonet.

## 1.81.0 – 26. december 2026

- Artiklens side har fået kortet **Indhold**. Her markerer du med et klik, om artiklen har **video**, billedserie, grafik eller kort, lyd eller podcast eller er en liveblog. Klik igen for at fjerne markeringen.
- I artikellisten har artikler med video et udfyldt afspil-ikon i stedet for dokumentikonet, og indholdet står under rubrikken.
- Artikelbanken har fået filteret **Indhold**, fx *Med video* eller *Uden video m.m.*
- Statistikken viser fordelingen under *Indhold i artiklerne*.
- I masseredigering kan knappen **Indhold** markere eller fjerne fx video på alle markerede artikler.
- Markeringen gemmes i den nye kolonne `indhold` i arket *Artikler* (skemaversion 34). Ældre filer får kolonnen automatisk første gang, de åbnes.

## 1.80.0 – 26. december 2026

- Dokumenter og hjemmesider kan genbruges. Når du tilføjer et dokument til en artikel, står **Brug et dokument, du har brugt før** øverst i vinduet. Søg i titel, link eller afsender, og klik på dokumentet. Så udfyldes type, titel, link, dato, afsender og note, og du kan rette det, der er anderledes. Hvert dokument står kun én gang, med antallet af artikler, det er brugt i. Dokumenter, artiklen allerede har, vises ikke.

## 1.79.0 – 26. december 2026

- Artikelbank: artiklerne kan sorteres på andet end dato. Mulighederne er nyeste eller ældste først, flest eller færrest sidevisninger, flest konverteringer, højest konverteringsrate, flest kilder og titel A–Å. Ved anden sortering end dato vises listen samlet i stedet for pr. måned.
- Artikelbank: nyt filter for læsertal. Du kan vælge artikler, der har konverteret, artikler uden konverteringer, artikler med sidevisninger, sidevisninger fra–til (fx 4.000–7.500) eller artikler uden registrerede tal. Filteret gælder også nøgletal, Statistik, Print og e-mail-listen.
- Sidevisninger og konverteringer står nu i artikelrækken, når de er registreret.

## 1.78.1 – 26. december 2026

- Begivenhedstypen *Politisk møde* hedder nu *Politik*. Så passer den også til budgetforhandlinger, forlig og andre politiske begivenheder med omtrentlig tid. De filtreres sammen med byråds- og udvalgsmøderne. Koden (`politik`) er uændret, så ingen data ændres.

## 1.78.0 – 26. december 2026

- Begivenheder kan have en omtrentlig tid. Under *Hvornår* kan du vælge fast dato, en uge, en måned, en omtrentlig periode eller *Endnu uden tidspunkt*. Omtrentlige begivenheder vises i Årshjulet med en stiplet datoboks (fx *uge 44*, *sep 2027* eller *ca. 25 sep*), en stiplet bue på hjulet og mærket *Ikke fastlagt*. De står øverst i den måned, hvor perioden begynder. Begivenheder endnu uden tidspunkt står under fanen *Uden dato* (tidligere *Idéer uden dato*) med knappen *Sæt tid*. En tilbagevendende begivenhed, fx budgetforhandlinger hvert år i september–oktober, kommer automatisk med hvert år.
- Skemaversion 33: kolonnen `praecision` på Artikelsamlinger. Der tages backup først, og intet eksisterende ændres.

## 1.77.0 – 26. december 2026

- Årshjul: et punkt kan gøres inaktivt med knappen *Gør inaktiv*, når det ikke er relevant lige nu. Det gælder både begivenheder og runde fødselsdage. Inaktive punkter skjules i hjul, liste og print, indtil du slår *Vis inaktive* til eller vælger *Gør aktiv*. Når de vises, er de nedtonede og har mærket *Inaktiv*. Begivenheder kan også gøres inaktive under Ret begivenhed. På en tilbagevendende begivenhed gælder det alle datoer.
- Skemaversion 32: kolonnen `inaktiv` på Artikelsamlinger. Der tages backup først, og intet eksisterende ændres.

## 1.76.1 – 26. december 2026

- Årshjul › Print / PDF: årshjulet kom med to gange i udskriften. Nu kommer det med én gang med farveforklaringen under.

## 1.76.0 – 26. december 2026

- Årshjul › Print / PDF har fået flere valg. Under *Hvad kommer med* kan du vælge periode (hele visningen eller kun fra i dag og frem). Du kan også vælge, hvilke artikler der står under punkterne: alle, kun planlagte (så tidligere dækning udelades), kun udgivne eller ingen. Begivenheder og fødselsdage uden artikler kan udelades. Under *Kolonner* kan du til- og fravælge tidspunkt, type, sted og antal artikler og få en tom kolonne til noter. Dialogen viser hele tiden, hvor mange punkter der kommer med.

## 1.75.2 – 26. december 2026

- Årshjul: listen ligner nu visningen i Årshjul-appen. Titlen står stort og fedt; under den en linje med farveprik og type, ugedag og tidspunkt samt sted; og nederst små mærker for antal artikler, jubilæum og anslået dato. Kommende dage uden artikler får mærket *Ingen artikler planlagt*. Datoboksen viser også året, og månedsoverskrifterne har en farvet streg i årstidens farve.

## 1.75.1 – 26. december 2026

- Årshjul: rækkerne er ryddet op. Titlen står for sig, og tidspunkt, type og jubilæum står som små mærker på linjen under. Antal artikler står altid øverst til højre, også når titlen er lang.
- Årshjul › Tilbagevendende begivenheder: hver række viser nu næste dato (med tidspunkt), gentagelse, type og sted samt antal artikler.

## 1.75.0 – 26. december 2026

- Begivenheder kan have start- og sluttidspunkt. Felterne er valgfrie og vises kun, når de er udfyldt, fx *kl. 19.30–22.00*: i Årshjulet (også når kortet er foldet sammen), på listen over begivenheder og på begivenhedens side.
- Skemaversion 31: kolonnerne `fra_tid` og `til_tid` på Artikelsamlinger. Der tages backup før migreringen, og intet eksisterende ændres.

## 1.74.1 – 25. december 2026

- Læsertal på artiklens side har fået links til artiklens statistik i Kilkaya. ID'et findes i sn.dk-adressen. Artikler fra før 20. oktober 2026 får to links, ét til den gamle adresse og ét til den nye. Nyere artikler får kun det nye link.
- Statistik: store tal i bjælkediagrammerne brydes ikke længere over to linjer.

## 1.74.0 – 25. december 2026

- Artikelbank har fået en *Statistik*-visning. Den bygger på de artikler, der matcher filtrene, og viser nøgletal (sidevisninger, konverteringer, konverteringsrate, kilder pr. artikel og andel kvinder), artikler og sidevisninger pr. måned, historietyper, stofområder, geografi (kommuner og steder), medier samt topti over flest sidevisninger og konverteringer.

## 1.73.2 – 25. december 2026

- Artikelbank › Begivenheder: knapperne står nu på titellinjen til højre, ligesom under Artikler, med *Ny begivenhed* yderst til højre. Underteksten er gjort kortere.

## 1.73.1 – 25. december 2026

- Artikelbank › Begivenheder: *Ny begivenhed* står nu først og *Importér fra Årshjul* bagefter.

## 1.73.0 – 25. december 2026

- Artikelbank › Begivenheder: ny knap, **Importér fra Årshjul**. Den læser en fil lavet med knappen *Til Kildekartotek* i Redaktionelt Årshjul (version 2.32), dvs. begivenheder, politiske møder og historiske mærkedage, og viser først, hvad der sker:
  - **Nye begivenheder** oprettes med type, gentagelse, datoer, sted, kommune eller *Flere steder*, links og første gang.
  - **Eksisterende begivenheder** (samme navn, eller fx "Byrådsmøde i Næstved") overskrives aldrig. De får kun nye datoer, og tomme felter bliver udfyldt.
  - Importerer du samme fil igen, sker der ingenting. Der tages en sikkerhedskopi før importen.

## 1.72.0 – 25. december 2026

- Dokumenter og hjemmesider (fx en dagsorden) tæller nu med som kilder:
  - **Kildetal i lister**: i Artikelbanken, på begivenheder og i andre artikellister står der fx "1 kilde · 2 dokumenter".
  - **Statistik**: *kilder pr. artikel* regner personer og dokumenter sammen. Artikler, der kun bygger på dokumenter, tæller også med. Holder du musen over tallet, står snittet for kun personer. Køn, alder, kildetyper og kontaktform regnes stadig kun på personer.

## 1.71.0 – 25. december 2026

- Artikelsiden har fået kortet **Læsertal** med felterne *Sidevisninger* og *Konverteringer*. Hvert tal gemmes med den dato, det blev opdateret, og datoen vises under feltet, fx "12.500 · opdateret 25.12.2026". Ændrer du kun det ene tal, beholder det andet sin dato. Et tomt felt fjerner tallet.
- Skema 30: nye kolonner på Artikler: `sidevisninger`, `sidevisninger_dato`, `konverteringer`, `konverteringer_dato`. Ældre filer får dem tomme ved opgradering, og der tages sikkerhedskopi først.

## 1.70.3 – 25. december 2026

- Rettet: en enkeltstående begivenhed stod under Begivenheder én gang for hvert år, den havde artikler fra, fx både 2026 og 2027. Nu står den kun under begivenhedens eget år med alle artiklerne. Har den ingen dato, bruges året for den første artikel.

## 1.70.2 – 25. december 2026

- Begivenheder og samlinger: hver artikel har nu et linkikon, der åbner selve artiklen i en ny fane, ligesom i Artikelbanken. Det gælder også artiklerne under hvert punkt i Årshjulet.

## 1.70.1 – 25. december 2026

- Artikelbank › Begivenheder: ny rullemenu til sortering, efter dato (næste udgave i det samlede overblik), **navn** eller **flest artikler**. Den virker i alle tre visninger. I årsvisningen sorteres der inden for hvert år.

## 1.70.0 – 25. december 2026

- Artikelbank › Begivenheder har fået et valg ved siden af år, type og kommune:
  - **Efter år**, som før.
  - **Tilbagevendende samlet**: hver tilbagevendende begivenhed står én gang med gentagelse, type, kommune, næste udgave, antal udgaver og antal artikler i alt. Listen er sorteret efter næste udgave, og kommende jubilæer er fremhævet.
  - **Kun enkeltstående**: årsvisningen uden de tilbagevendende.

## 1.69.1 – 25. december 2026

- Vedligeholdelse: et par under *Overlappende emneord* kan afvises med **Ikke overlappende**, fx Fodbold / Fodboldekspert. Parret vises så ikke igen, heller ikke under Emneord i Indstillinger, hvor det kan afvises med *(afvis)*. Afvisningerne gemmes i Excel-filen.

## 1.69.0 – 25. december 2026

- Artikelsiden har fået kortet **Stofområde** over Historietype. Ét klik slår et stofområde til eller fra. En artikel kan have flere stofområder, og det første er det primære. Fjernes det primære, rykker det næste op.

## 1.68.0 – 25. december 2026

- Begivenheder har fået feltet **Første gang**, et år eller en dato, fx 1945 for Danmarks Befrielse. Det bruges til at vise jubilæer:
  - I Årshjulet står antallet af år ved hver udgave, og runde (10, 20, 30 …) og halvrunde (5, 15, 25 …) jubilæer er fremhævet, fx *80-års jubilæum*.
  - Ny fane i Årshjulet: **Jubilæer** viser årets runde og halvrunde jubilæer.
  - På begivenhedens side står "første gang 1945", og ved hver dato står fx "80 år – rundt jubilæum".
  - Jubilæet kommer også med i Print / PDF og Generer overblik.
- Skema 29: ny kolonne `Artikelsamlinger.foerste_gang`. Ældre filer får den tom ved opgradering, og der tages sikkerhedskopi først.

## 1.67.0 – 25. december 2026

- Begivenheder og samlinger har fået feltet **Links**, fx arrangørens hjemmeside eller programmet. Skriv ét link pr. linje, eventuelt med en tekst efter adressen, fx `https://streetcut.dk Arrangørens side`. Linkene står under beskrivelsen på begivenhedens side og åbner i en ny fane.
- Webadresser, der står direkte i beskrivelsen, kan nu også klikkes.
- Skema 28: ny kolonne `Artikelsamlinger.links`. Ældre filer får kolonnen tom ved opgradering, og der tages sikkerhedskopi først.

## 1.66.0 – 25. december 2026

- Årshjul: to nye knapper.
  - **Print / PDF** udskriver det, du ser: år, måned eller *I dag*-periode, med de valgte filtre for fane, type og kommune. Man kan tage selve hjulet med farveforklaring, artiklerne under hvert punkt og idéer uden dato med. Vælg *Gem som PDF* i udskriftsvinduet.
  - **Generer overblik** laver en tekst over det samme udsnit, måned for måned: dato, navn, type, sted og artikler, med fravalg. Den kan kopieres ind i en e-mail eller et dokument.

## 1.65.3 – 24. december 2026

- Årshjul: runde fødselsdage, der er passeret uden en artikel om kilden (inden for 14 dage), skjules nu også som standard. Krydset hedder nu *Vis overståede begivenheder og fødselsdage uden artikler (n)*.

## 1.65.2 – 24. december 2026

- Årshjul: begivenheder, der er overstået og ikke har nogen artikler, er skjult som standard, både i hjulet, i listen og i kommunefilteret. Sæt kryds i *Vis overståede begivenheder uden artikler (n)* for at se dem. Begivenheder med en planlagt artikel vises stadig.

## 1.65.1 – 24. december 2026

- Masseredigering af artikler (*Ret felter …*): ny linje, **Fjern medie**. Den viser de medier, der står på de markerede artikler, med antal, og fjerner det valgte medie fra dem alle. Andre medier bevares, så det er nemt at rette en forkert tagging.

## 1.65.0 – 24. december 2026

- Ny begivenhedstype: **Sæsonhistorie**, fx skolestart, sommerferie, badesæson, høst og julehandel. Den har sin egen farve i Årshjulet og kan vælges i typefilteret. Navne som "Skolestart" og "Julehandel" får typen automatisk.

## 1.64.8 – 24. december 2026

- Kodegennemgang: hele appen er tjekket automatisk for variabler, der bruges uden at findes (den slags fejl, der fik Begivenheder til at gå ned). Der var ingen flere.
- Går en side alligevel ned, vises nu en besked med *Gå til Overblik* og *Genindlæs* i stedet for at appen hænger. Menuer og links virker stadig, og data røres ikke.

## 1.64.7 – 24. december 2026

- Rettet: Artikelbankens visning **Begivenheder** gik ned med en fejl, så snart der var begivenheder (fejl fra 1.64.0). Det fik også linket *‹ Begivenheder* på en begivenhed og Artikelbank i menuen til at holde op med at virke bagefter.

## 1.64.6 – 24. december 2026

- Tryk går ikke længere tabt, fx på Artikelbank i Mere-menuen. Før blev siden tegnet om, når filen var gemt, og ramte det et tryk, forsvandt det. Nu opdateres kun topbjælken, når der gemmes, og siden tegnes aldrig om, mens man trykker.

## 1.64.5 – 24. december 2026

- Mobil: valget mellem Artikler, Artikelsamlinger og Begivenheder i Artikelbanken er en rullemenu, ligesom fanerne i Årshjulet. Det samme gælder valget mellem relationer og forbindelser i Netværk. På computeren er der stadig knapper.

## 1.64.4 – 24. december 2026

- Kommunefilteret viser igen kun kommuner, der har noget i det valgte år (ændringen fra 1.64.2 er rullet tilbage). Antallet står stadig i parentes. Kommuner fra begivenheder flere steder og begivenheder uden egen kommune kommer med via artiklerne.

## 1.64.3 – 24. december 2026

- Begivenheder uden egen kommune, fx en 1. maj eller et folketingsvalg oprettet før 1.64.0, henter nu kommunerne fra deres artikler, som *Foregår flere steder* gør. De vises i kommunefilteret, i listerne og som filter på begivenhedens side.
- Har en artikel kun et sted, fx Haslev, bruges stedets kommune.

## 1.64.2 – 24. december 2026

- Årshjul og Begivenheder: kommunefilteret viser alle kommuner, du arbejder med (fra begivenheder, artikler og kilder), og ikke kun dem med noget i det valgte år. I Årshjulet står antallet for året i parentes, fx Vordingborg (0).

## 1.64.1 – 24. december 2026

- Årshjul: et løst "0" over månedslisten er væk.

## 1.64.0 – 24. december 2026

- Begivenheder kan **foregå flere steder**, fx 1. maj, Danmarks Befrielse eller kommunalvalg. Sæt kryds i *Foregår flere steder* i stedet for at skrive en kommune. Så er det artiklernes kommune (også ekstra kommuner), der bestemmer, hvor begivenheden hører til.
  - Navne som 1. maj, Befrielsen, Grundlovsdag, Sankt Hans og valg afkrydses automatisk, og mærkedagene får typen Mærkedag.
  - Kommunefilteret i Årshjulet og under Begivenheder viser begivenheden i hver kommune, der har en artikel om den.
  - På begivenhedens side står det, hvor artiklerne er fra, fx Næstved (2) · Faxe (1), og et tryk filtrerer listen.
  - I listerne står kommunerne, fx "Faxe, Næstved", i stedet for én kommune.
  - Gemmes i Excel som kommunen "Flere steder" – ingen ændring af filens opbygning.

## 1.63.0 – 24. december 2026

- Artikelsiden har en ny knap, **Føj til begivenhed**. Den lægger artiklen på en begivenhed, og ved en tilbagevendende begivenhed vælger man udgave.
- Mobil: knappen **Download fil** i topbjælken viser kun ikonet, så den ikke stikker ud over skærmen.

## 1.62.9 – 24. december 2026

- iPhone: søgevinduet følger tastaturet ligesom dialogerne. Resultatlisten kan rulles, også når tastaturet er lukket, og siden bagved ligger stille.
- Mobil: "Esc" i søgevinduet er nu en knap med teksten **Luk**, så vinduet kan lukkes med et tryk.

## 1.62.8 – 24. december 2026

- iPhone: dialoger måler skærmen igen, når tastaturet har åbnet, og holder det aktive felt synligt. Man kan rulle inde i dialogen, og siden bagved ligger stille, mens dialogen er åben.

## 1.62.7 – 24. december 2026

- iPhone: dialoger og paneler (fx Ret begivenhed) bliver ikke længere skåret af, når tastaturet åbner. De følger nu den synlige del af skærmen over tastaturet.
- Mobil: dialoger og paneler kan ikke længere rykke sidelæns. Lange emneord og stofområder (fx i Ny artikel) gjorde før dialogen bredere end skærmen.

## 1.62.6 – 24. december 2026

- Mobil: små pop op-menuer (fx valg af kildeform på en artikel) holder sig inden for skærmen; lange punkter brydes over to linjer.

## 1.62.5 – 24. december 2026

- Mobil: hele appen er gennemgået for indhold, der gjorde siden bredere end skærmen, så den låser i siderne, når man scroller:
  - Rullemenuer med lange valgmuligheder (fx samlinger og steder i Artikelbanken og filtrene i Statistik) holder sig nu inden for deres plads.
  - Lange links og e-mailadresser (fx i Indbakken) brydes over flere linjer.
  - Rækker i Netværk skubber ikke længere knappen ud over kanten ved lange navne.
  - Lange navne i overskrifter på kilde-, organisations-, case- og samlingssider brydes over flere linjer.

## 1.62.4 – 24. december 2026

- iPhone: søgefelter og andre felter har nu 16 px skrift på mobil, så Safari ikke zoomer ind, når man trykker i dem (det fik siden til at virke bredere end skærmen).

## 1.62.3 – 24. december 2026

- Årshjul: klik på det store årstal (ved pilene eller midt i hjulet) for at vise hele året.

## 1.62.2 – 24. december 2026

- Mobil: kildelisten bliver ikke længere bredere end skærmen, når navne eller søgetræf er lange – teksten afkortes med … i stedet.

## 1.62.1 – 24. december 2026

- Årshjul: mærket "Gentages"/"Hvert år" vises ikke længere på listen. Gentagelsen er en egenskab ved begivenheden og ses på begivenhedens side.

## 1.62.0 – 24. december 2026

- Årshjul: **I dag** viser nu begivenheder og artikler fra i dag og 14, 30, 60 eller 90 dage frem (standard 60). Perioden kan gå hen over nytår, og den er markeret med en blå bue i hjulet. Et klik på en måned, *Hele året* eller et andet år går tilbage til den normale visning.

## 1.61.2 – 24. december 2026

- På mobilen er Årshjulets faner (Alt, Begivenheder, Tilbagevendende begivenheder …) en rullemenu, så alle kan ses.

## 1.61.1 – 24. december 2026

- Knappen **I dag** ved året i Årshjulet (også på mobilen) hopper til i år og den aktuelle måned. Den erstatter *I år*.

## 1.61.0 – 24. december 2026

- Mobilens bundmenu har nu **Årshjul** i stedet for *Cases*. Casebanken ligger under *Mere*.

## 1.60.3 – 24. december 2026

- På mobilen står Kildekartotekets logo øverst til venstre i stedet for sidens titel. Et tryk på logoet fører til Overblikket.

## 1.60.2 – 24. december 2026

- På mobilen fører et tryk på sidens titel øverst til venstre til Overblikket.

## 1.60.1 – 24. december 2026

- Årshjulet står nu også i menuen *Mere* på mobilen, lige under Overblik.

## 1.60.0 – 24. december 2026

### Nyt udseende i Årshjulet
- **Selve hjulet** står til venstre (øverst på mobil): årets måneder i årstidsfarver med antal punkter, en prik eller bue for hver begivenhed, rund fødselsdag og planlagt artikel, og en rød streg for i dag. Farven viser typen (politisk møde, kultur, sport osv.), og forklaringen står under hjulet.
- **Klik på en måned i hjulet** for at vælge den. **Klik på en prik** for at åbne punktet i listen.
- Til højre: år, filtre, månedsknapper i årstidsfarver (som i Redaktionelt Årshjul) og listen. Datoer og månedsoverskrifter har årstidens farve.
- Virker i både lyst og mørkt tema.

## 1.59.0 – 24. december 2026

- **Type på begivenheder**: *Politisk møde*, *Valg*, *Kultur*, *Sport*, *Erhverv*, *Mærkedag* eller *Andet*. Typen foreslås ud fra navnet, fx *Byrådsmøde* → politisk møde og *Jazzfestival* → kultur, og kan altid ændres.
- Årshjulet, fanen *Tilbagevendende begivenheder* og listen over begivenheder kan filtreres på type. Typen står ved begivenheden.
- Valg af år i listen over begivenheder og på begivenhedens side er nu en rullemenu som *Alle kommuner*.
- Skemaversion 27: kolonnen `kategori` i *Artikelsamlinger*. Filen opgraderes automatisk med backup først.

## 1.58.1 – 24. december 2026

- Hedder en begivenhed fx *Byrådsmøde Faxe*, udfyldes kommunen automatisk, hvis den er tom. Begivenheder, der holdes i flere kommuner, oprettes som én begivenhed pr. kommune (fx *Byrådsmøde Faxe* og *Byrådsmøde Næstved*), så kommunefilteret kan adskille dem.

## 1.58.0 – 24. december 2026

- **Månedsvælger i Årshjulet**: en række med årets måneder og antallet af punkter i hver. Klik på en måned for kun at se den; *Alle* viser hele året igen.
- Årshjulet viser nu som standard hele året, også de tidligere måneder.
- Fanen *Tilbagevendende begivenheder* har fået luft i venstre side.

## 1.57.1 – 24. december 2026

- Fanen *Tilbagevendende begivenheder* er gjort enklere: én linje pr. begivenhed med navn og antal artikler i parentes. Klik på navnet for at åbne begivenheden, eller på blyanten for at rette den.

## 1.57.0 – 24. december 2026

- Ny fane i Årshjulet: **Tilbagevendende begivenheder**. Den viser hver serie én gang, uanset år, med gentagelse, sted, kommune, antal datoer og artikler og den næste og seneste udgave. Herfra kan du **rette den overordnede begivenhed**, tilføje en dato, sætte den næste dato, når den er anslået, og oprette en ny tilbagevendende begivenhed. Kommunefilteret virker også her.

## 1.56.0 – 24. december 2026

- **Kommende begivenheder på Overblikket**: begivenheder, der begynder inden for 90 dage eller er i gang, med dato, sted, hvor længe der er til, og hvor mange artikler (og planlagte artikler) hver udgave har. Gentagne begivenheder står med årstal, og anslåede datoer er markeret. Klik for at åbne begivenheden; *Årshjul* åbner hele året.
- Modulet er slået til automatisk og kan flyttes eller slås fra under *Tilpas*.

## 1.55.0 – 24. december 2026

- **Markér flere artikler på en begivenheds side.** Knappen *Markér* ved artiklerne giver afkrydsningsfelter, også ét pr. udgave, så du kan markere alle artiklerne i en udgave på én gang. Med **Læg på udgave …** lægges de markerede på den rigtige udgave (eller tilbage på automatisk), og *Fjern fra begivenheden* fjerner dem.
- Udgaveknappen ved hver artikel er gjort kortere (fx *2026 auto*), så der er mere plads til titlen.

## 1.54.1 – 24. december 2026

- I listen over begivenheder står gentagne begivenheder med årstal efter navnet, fx *Haslev Festdage 2027*. Årstallet vises kun; navnet gemmes stadig uden.

## 1.54.0 – 24. december 2026

### Én begivenhed, mange datoer
- **Tilføj dato** på begivenhedens side og i Årshjulet. Den nye dato står straks i Årshjulet, så du kan lægge artikler på den. Navnet behøver ikke et årstal, fx *Haslev Festdage* eller *Gisselfeld Kultursaloner*. En enkeltstående begivenhed bliver automatisk til en serie, når den får en dato mere.
- **Flere udgaver i samme år**, fx flere kultursaloner, står hver for sig i Årshjulet og på begivenhedens side.
- Begivenhedens side har kortet **Datoer** med alle udgaver: ret eller fjern en dato, og se, hvor mange artikler hver har. Opretter du en ny begivenhed med et navn, der findes, foreslår appen *Tilføj dato* i stedet.

### Vælg udgave for hver artikel
- Knappen **Udgave: 2027** ved hver artikel i en gentagen begivenhed (på begivenhedens side og i Årshjulet) vælger, hvilken udgave artiklen hører til. Fx kan en artikel fra 2026 høre til 2027-udgaven, også mens 2027-datoen er anslået. Uden valg bruges udgaven tættest på artiklens dato, markeret *(auto)*.
- *Læg på begivenhed …* og *Tilføj eksisterende* kan lægge alle de valgte artikler på én bestemt udgave.
- Valget følger med, når en dato rettes. Fjernes datoen, falder artiklerne tilbage til automatisk.

### Kommune på begivenheder
- Begivenheder har feltet **Kommune**. Det udfyldes ud fra stedet, når kartoteket kender stedet.
- Årshjulet og listen over begivenheder i Artikelbanken kan filtreres på kommune. Årshjulets filter gælder også planlagte artikler og runde fødselsdage (artiklens og kildens kommune).

### Datointervaller
- Bindestreg (-) og tankestreg (–) sidestilles i datointervaller, med eller uden mellemrum, fx *26.07.2027-28.07.2027* og *2019 – 2022*.
- Skemaversion 26: kolonnerne `udgave` i *Samlingsartikler* og `kommune` i *Artikelsamlinger*. Filen opgraderes automatisk med backup først.

## 1.53.0 – 24. december 2026

### Tilføj eksisterende artikler fra Årshjulet
- Ved siden af *Planlæg artikel* er der nu **Tilføj eksisterende**. Du vælger artikler (som standard fra det viste år, eller alle år) og derefter begivenheden. Forhåndsvisningen viser, hvilke udgaver artiklerne havner under.
- En udfoldet begivenhed har også **Tilføj eksisterende**. Den viser artiklerne omkring netop den udgave, en uge før og efter, og har *Markér alle viste / ingen*.

## 1.52.0 – 24. december 2026

### Gentagne begivenheder med egne datoer
- En gentagen begivenhed har nu **sin egen dato for hver udgave**, fx Haslev Festdage i sidste weekend af juli, som ikke falder på samme dato hvert år. Under *Gentages* kan du vælge *Hvert år, samme dato* (fx 5. maj), *Hvert år, samme ugedag* (fx festivaler), *Hvert 2. år* eller *Hvert 4. år, samme ugedag* (fx kommunalvalg) eller *Uregelmæssigt, kun egne datoer* (fx folketingsvalg).
- Udgaver, du ikke har skrevet en dato for, **anslås** ud fra den seneste kendte udgave og står med *Anslået dato*. Ret dem med *Sæt dato* i Årshjulet, eller skriv datoerne i *Ret begivenhed*.
- **Artikler fordeles på den udgave, der ligger tættest på deres dato.** Efteromtale i januar hører til valget i november, og forhåndsomtale til det kommende.
- Begivenhedens side grupperer artiklerne pr. udgave med dato og har knapper til **hvert år**, så nøgletal, kilder og statistik kan ses for ét år ad gangen. Siden viser også den næste udgave og har knappen *Planlæg artikel*.
- Fanen *Begivenheder* i Årshjulet kan vise *Alle*, *Gentagne* eller *Kun én gang*.

### Mange artikler på én begivenhed
- Markerer du artikler i Artikelbanken, har bjælken knappen **Læg på begivenhed …** med søgning efter begivenheder. Den viser, hvordan artiklerne fordeles på udgaverne, før du gemmer, og kan oprette en ny begivenhed.
- *Tilføj artikler* på en begivenhed kan vise artiklerne omkring en bestemt udgave og har *Markér alle viste / ingen*.

### Overskueligt årshjul og runde fødselsdage
- Begivenheder og fødselsdage står nu på **én linje med dato, navn og antal artikler**. Klik for at folde ud og se artikler og knapper.
- Under en rund fødselsdag vises artikler, hvor kilden medvirker inden for to uger af dagen. **Tilføj artikel** kobler allerede skrevne artikler til kilden, også ved tidligere fødselsdage. En planlagt artikel om en kommende fødselsdag får kilden koblet på.
- Skemaversion 25: kolonnen `udgaver` i *Artikelsamlinger*. Filen opgraderes automatisk med backup først.

## 1.51.0 – 24. december 2026

### Faner i Årshjulet
- Under året er der nu faner: **Alt**, **Begivenheder**, **Planlagte artikler**, **Runde fødselsdage** og **Idéer uden dato**. Hver fane viser, hvor mange punkter den har i året.
- **Runde fødselsdage** står nu i årshjulet på dagen: kilder med fuld fødselsdato, der fylder 18, 25, 30, 40, 50, 60, 65, 70, 75, 80, 85, 90, 95 eller 100 år. Engangskilder, arkiverede kilder og funktioner tæller ikke med, ligesom på Overblikket. *Planlæg artikel* ved en fødselsdag opretter en idé med navn og dato udfyldt.

## 1.50.0 – 23. december 2026

### Årshjul
- Ny side **Årshjul** under *Mit arbejde*. Den viser året måned for måned med dine begivenheder og artikler: både dem, der er udgivet, og dem, du planlægger. Skift år med pilene. I indeværende år vises de kommende måneder; slå *Vis også tidligere måneder* til for resten.
- **Planlæg artikel**: en arbejdstitel, status (*Idé* eller *Planlagt*), en planlagt dato, en begivenhed og noter. Idéer uden dato står under *Uden dato*. Kilder kan kobles på med det samme fra artiklens side.
- **Markér som udgivet** (fra Årshjulet eller artiklens side) sætter udgivelsesdato, link og medie. Artiklen flytter så til Artikelbanken.
- **Planlagte artikler tæller ikke med i statistikken**, før de er udgivet: hverken i artikelstatistikken, i kildebrug eller i menuens antal i Artikelbanken. Ved udgivelse får kildernes medvirken udgivelsesdatoen.
- Begivenheder kan **gentages hvert år** (*Gentages* i *Ret begivenhed*). De står så i årshjulet hvert år fra fra-datoen, og hver udgave viser artiklerne fra sit eget år. 29. februar bliver til 28. februar i år uden skuddag, og begivenheder hen over nytår følger med.
- Skemaversion 24: kolonnerne `artikelstatus` og `planlagt_dato` i *Artikler* og `gentagelse` i *Artikelsamlinger*. Ældre filer opgraderes automatisk med backup først. Alle eksisterende artikler er udgivne og uændrede.

## 1.49.2 – 23. december 2026

### Rettelser og forbedringer i casebanken
- **Alle samlingens artikler vises nu i casen.** Var en artikelsamling knyttet til en case, viste casen kun sine egne artikler og ikke dem, der lå direkte i samlingen. Nu viser casens kort *Publiceret* alle artiklerne, så case og samling har samme antal. Krydset ved en artikel fra samlingen fjerner den fra samlingen.
- **Skift kilderolle med ét klik.** Hver kilde i casen har fået en rolleknap (fx *Ekspert* eller *Vælg rolle*). Den åbner en menu med de almindelige roller: Case, Pårørende, Ekspert, Partskilde, Myndighed, Øjenvidne og Kontaktperson. *Anden rolle eller note …* åbner det fulde vindue. Rollen står på knappen i stedet for i teksten under navnet.
- Kilder med en lang titel skubbede knapperne ud af kortet. Det er rettet.

## 1.49.1 – 23. december 2026

### Rettelser
- **Vælg registreret artikel** (fx fra *Link til artikel* på en case) viste tomme rækker med et bygningsikon i stedet for artiklernes titler. Nu vises titel, medie og dato med et artikelikon.
- Søgningen i samme vindue viste højst 30 artikler og fandt ikke altid alle. Den bruger nu samme søgning som Artikelbanken og viser alle træffere. Uden søgning vises alle artikler, nyeste først.
- Knyttes en artikelsamling, der allerede har artikler, til en case, kommer artiklerne nu også med i casen.

## 1.49.0 – 23. december 2026

### Artikelsamling knyttet til en case
- Når du opretter eller retter en artikelsamling, kan du vælge **Knyt til case**. Så er casens artikler automatisk med i samlingen, og artikler, du lægger i samlingen, kommer også med i casen. Artiklerne skal altså kun tilføjes ét sted.
- Samlingens side viser, hvilken case den er knyttet til, og casens kort *Publiceret* viser, hvilken samling casen er med i.
- Fjerner du en artikel fra en samling, der er knyttet til en case, fjernes den også fra casen. Artikler, der kun er med, fordi en kilde i casen er registreret i dem, er mærket *Via casens kilde* og kan ikke fjernes fra samlingen.
- Samlingsfilteret i Artikelbanken og artiklens kort *Samlinger* tager casens artikler med.
- Koblingen gemmes i den nye kolonne `case_id` i arket *Artikelsamlinger* (skemaversion 23). Ældre filer får kolonnen automatisk første gang, de åbnes.

## 1.48.1 – 23. december 2026

- Steder uden kommune kobles nu automatisk til den kommune, de er kendt under fra andre artikler eller kilder. Står Haslev allerede et sted sammen med Faxe, får Haslev automatisk Faxe som kommune, når du gemmer en artikel, og i geografifilteret står den under Faxe og ikke under *Steder uden kommune*. Et sted med samme navn som en kommune hører til den kommune. Steder, der i kartoteket står under flere forskellige kommuner, kobles kun, hvis den ene klart dominerer.

## 1.48.0 – 23. december 2026

### Andre steder og kommuner hører nu sammen
- Under *Redigér* er de to felter *Flere steder* og *Flere kommuner* erstattet af **Andre steder og kommuner** med én række pr. sted: sted i den ene boks og kommune i den anden. Skal hele kommunen med, udfyldes kun kommunen. Med *Tilføj endnu et sted eller en kommune* tilføjer du flere rækker, og krydset fjerner en række. Så blandes sted og kommune ikke længere sammen, heller ikke når der er tre eller flere.
- Artiklens toplinje viser det primære sted og "+ 3 steder". Under *Oplysninger* og i print står hele geografien, fx "Fensmark (Næstved); Haslev (Faxe); Vordingborg Kommune".
- I geografifilteret står sekundære steder under deres kommune, og filteret forstår parrene (Haslev i Faxe).
- Data i det gamle format fra 1.47 kan stadig læses.

### Flere stofområder
- En artikel kan have flere stofområder. Under *Redigér* hedder feltet nu *Primært stofområde*, og nedenunder vælger du **Flere stofområder** med et klik.
- Filteret *Stofområde* i Artikelbanken finder artiklen under alle dens stofområder. Artiklens side og print viser dem alle.
- De sekundære stofområder gemmes i det eksisterende ark *Stoftilknytninger* (objekt_type `artikel`), så skemaet er uændret.

## 1.47.0 – 23. december 2026

### Sekundære kommuner og steder
- En artikel kan nu berøre flere kommuner og steder. Under *Redigér* er der kommet to nye felter, **Flere steder** og **Flere kommuner**, ud over det primære sted og den primære kommune. Flere navne adskilles med komma.
- Kommunenavne rettes automatisk efter den officielle liste (fx bliver "faxe kommune" til "Faxe"). Den primære kommune og det primære sted gentages ikke blandt de sekundære.
- På artiklens side og i print vises de sekundære som "også Haslev, Faxe, Vordingborg".
- Geografifilteret i Artikelbanken finder artiklen under både den primære og de sekundære kommuner og steder, og søgningen finder dem også.
- De gemmes i de nye kolonner `ekstra_kommuner` og `ekstra_steder` i arket *Artikler* (skemaversion 22). Ældre filer får kolonnerne automatisk første gang, de åbnes.

## 1.46.0 – 23. december 2026

### Egne historietyper og "Positiv fortælling"
- **Positiv fortælling** er tilføjet som fast historietype.
- Du kan oprette dine egne historietyper. På artiklens side opretter knappen **+ Egen type** en ny type og sætter den på artiklen med det samme. Under *Indstillinger → Historietyper* kan du oprette, omdøbe og slette dine egne typer og se, hvor mange artikler der bruger dem.
- Dine egne typer fungerer som de faste: i filteret, i masseredigering, under *Redigér* og i statistikken. Slettes en egen type, fjernes den fra artiklerne, men artiklerne bevares.
- Egne typer gemmes i Excel-filen i arket *Indstillinger* (nøglen `egne_historietyper`), så skemaet er uændret.

## 1.45.0 – 23. december 2026

### Flere medier på samme artikel
- En artikel kan nu have flere medier, fx når den har været bragt i flere søstermedier. Artiklens side har fået kortet **Medier**, hvor du tilføjer medier (flere ad gangen med komma) og fjerner dem med krydset. Klik på et medie for at se alle artikler i det.
- Feltet *Medie* under *Redigér* tager også flere medier, adskilt af komma eller semikolon.
- Medie-filteret i Artikelbanken finder artiklen under hvert af dens medier. I lister, print og e-mail-lister står medierne adskilt af komma.
- I masseredigering **tilføjer** *Tilføj medie* nu mediet til de markerede artikler i stedet for at erstatte det, de har.
- Medierne gemmes i den eksisterende kolonne `medie`, adskilt af semikolon, så skemaet er uændret.

## 1.44.0 – 23. december 2026

### Fælles papirkurv i menuen
- **Papirkurv** ligger nu i venstremenuen under System, og på mobil under *Mere*. Tallet viser, hvor meget der ligger i den. Siden viser både slettede kilder og slettede artikler, og du kan vælge *Alle*, *Kilder* eller *Artikler*.
- Hver kilde og artikel kan gendannes eller slettes permanent. **Tøm papirkurven** sletter alt med det samme, og *Slet alle kilder* og *Slet alle artikler* tømmer én del ad gangen. Der tages altid en backup først.
- Valget *Papirkurv* i kildelisten og knappen *Papirkurv* i Artikelbanken fører nu til den fælles side.

## 1.43.0 – 23. december 2026

### Fortryd en artikelimport
- Når du har importeret artikler, viser beskeden knappen **Fortryd** i ti sekunder. Du kan også fortryde senere under *Tidligere artikelimporter* nederst i vinduet *Importér artikler*.
- En fortrydelse sletter de artikler, importen oprettede, og giver eksisterende artikler deres gamle oplysninger tilbage. Det gælder dog kun felter, du ikke har ændret siden. Emneord og samlinger, som importen oprettede, fjernes også, hvis intet andet bruger dem.
- Artikler, du har ændret eller brugt efter importen, fx ved at tilføje kilder, dokumenter eller relaterede artikler, bevares. Importen markeres så som *Delvist fortrudt*.
- Der tages en backup, før importen fortrydes. Artikelimporter gemmes i *Importhistorik* med ændringerne i den nye kolonne `aendringer_json` (skemaversion 21) og vises ikke længere blandt kildeimporterne.

### Papirkurv i Artikelbanken
- Ligger der slettede artikler, viser Artikelbanken knappen **Papirkurv (n)**. Her kan du gendanne en artikel, slette den permanent eller **Tømme papirkurven** med det samme. Der tages en backup først.
- Gendannes en artikel, kommer dens links til cases, dokumenter og relaterede artikler også tilbage.
- Slettes en artikel permanent, forsvinder dens dokumenter, relationer, emneord og placering i samlinger. Kildernes registrerede anvendelser bevares med artiklens adresse.

## 1.42.1 – 22. december 2026

### Rettelser i mulige dubletter
- Under *Datakvalitet* og i forsidemodulet *Mulige dubletter* har hvert par fået knappen **Ikke samme person**. Parret forsvinder så fra listerne og bliver ikke foreslået igen. Hidtil fandtes knappen kun på siden *Dubletter*.
- Forsidemodulet tog ikke højde for par, der allerede var markeret som forskellige personer. Det gør det nu.
- To kilder med samme efternavn, titel og organisation foreslås ikke længere som dubletter, når fornavnene er forskellige, fx Hanne og Per Sørensen. Et forbogstav (H.), et kaldenavn eller en lille stavefejl kan stadig give et forslag.
- En person og en funktion eller organisation, fx et omstillingsnummer, foreslås aldrig som dubletter, heller ikke når de har samme telefonnummer.

## 1.42.0 – 22. december 2026

### Tonen er fjernet – historietypen er nok
- Tonen (positiv, neutral, negativ) er fjernet fra artiklens side, fra *Redigér*, fra masseredigering, fra filteret og fra statistikken. Kortet på artiklens side hedder nu bare **Historietype**.
- Filteret i Artikelbanken hedder **Alle historietyper** og har fået valget *Uden historietype*, så du kan finde de artikler, der mangler en type.
- Masseredigeringen har fået knappen **Historietype**, som tilføjer en type til alle markerede artikler.
- Toner, du allerede har sat, bliver liggende i kolonnen `tone` i Excel-filen. De bliver bare ikke vist længere.

## 1.41.0 – 22. december 2026

### Relaterede artikler
- Artiklens side har fået kortet **Relaterede artikler**. Med **+** vælger du artikler fra Artikelbanken, fx tidligere artikler om samme sag eller en opfølgning. Du kan også indsætte et link. Findes artiklen ikke i forvejen, oprettes den ud fra linket.
- Relationen gælder begge veje, så artiklerne kan ses fra hinanden. Krydset fjerner relationen, men ikke artiklen.
- Relationerne gemmes i det nye ark *Artikelrelationer* (skemaversion 20). Ældre filer får arket automatisk første gang, de åbnes.

## 1.40.1 – 22. december 2026

- I **Liste til e-mail** vælger du nu, hvilke artikler listen skal handle om: dem, du har på skærmen, de markerede artikler eller en bestemt samling eller begivenhed. Bagefter kan du sætte og fjerne flueben ved de enkelte artikler. *Vælg alle* og *Fravælg alle* gør det hurtigt.

## 1.40.0 – 22. december 2026

### Liste til e-mail
- Artikelbanken har fået knappen **Liste til e-mail** ved siden af *Print / PDF*. Den laver en tekstliste med dato og rubrik på én linje og linket på den næste. Listen bygger på det, du ser, med de filtre og den søgning, du har valgt.
- Du kan vælge, om dato, medie og link skal med, om der skal være en tom linje mellem artiklerne, og om de nyeste eller ældste skal stå først. Teksten opdateres, mens du vælger.
- *Kopiér liste* lægger teksten i udklipsholderen, så du kan sætte den ind i en e-mail.

## 1.39.2 – 22. december 2026

- Ny historietype: **112 / politi og beredskab**. Brug den sammen med de andre typer, fx *112 + Ulykke / tragedie* eller *112 + Heltehistorie*, så du kan filtrere og tælle alle 112-historier samlet og stadig se, hvad de handler om.

## 1.39.1 – 22. december 2026

### Flere historietyper på samme artikel
- En artikel kan nu have flere historietyper, fx både *Kritisk / afslørende* og *Heltehistorie*. Klik på alle dem, der passer, på artiklens side eller under *Redigér*.
- Filteret i Artikelbanken finder artiklen under hver af dens historietyper. Statistikken tæller den med under dem alle.
- I masseredigering **tilføjer** *Historietype* nu typen til de markerede artikler i stedet for at erstatte de typer, de har i forvejen.
- Typerne gemmes i den eksisterende kolonne `historietype`, adskilt af semikolon, så skemaet er uændret.

## 1.39.0 – 22. december 2026

### Tone og historietype med ét klik
- Artiklens side har fået kortet **Tone og historietype**. Tonen vælges med ét klik (positiv, neutral eller negativ), og historietypen ligeså (fx kritisk/afslørende, heltehistorie, konflikt eller konstruktiv). Klikker du igen, fjernes valget. Hidtil lå begge felter gemt inde i *Ret artikel*.
- Artikelbanken har fået filteret **Alle toner og typer**, så du fx kan se alle kritiske artikler eller alle artikler, der endnu ikke har fået en tone.

## 1.38.1 – 22. december 2026

- Når du tilføjer artikler til en begivenhed, vises nu alle artikler som standard, også ældre og nyere end begivenheden. Det er praktisk til fx forhåndsomtale, senere opfølgning og andre år. *Kun omkring begivenheden* (begivenhedens datoer ± en uge) kan vælges, når du vil indsnævre listen.
- Listen i *Tilføj artikler* viste ved en fejl ordet "false" nederst. Det er rettet.

## 1.38.0 – 21. december 2026

### Begivenheder får deres egen fane
- Artikelbanken har fået fanen **Begivenheder** ved siden af Artikler og Artikelsamlinger. Begivenhederne står ikke længere blandt artikelsamlingerne.
- Begivenhederne er sorteret efter år, med det nyeste øverst. Øverst kan du vælge ét år eller *Alle år*.
- En tilbagevendende begivenhed, fx *Haslev Festdage*, kan rumme artiklerne fra alle årene. Den står så under hvert år, den har artikler i, med antallet af artikler det år. På begivenhedens egen side er artiklerne opdelt efter år, og når du åbner den fra et bestemt år, hopper siden til det år.
- Knappen **Ny begivenhed** opretter en artikelsamling, hvor typen Begivenhed er valgt på forhånd.

## 1.37.0 – 21. december 2026

### Print og PDF fra Artikelbanken
- Artikelbanken har fået knappen **Print / PDF**. Den udskriver den liste, du ser, med de filtre og den søgning, du har valgt, opdelt efter måned.
- Du vælger selv, hvad der kommer med: medvirkende kilder (valgt på forhånd), kort beskrivelse, dokumenter og hjemmesider samt emneord.
- Vælg *Gem som PDF* i udskriftsvinduet for at få en PDF-fil. Udskriften er mærket fortrolig, fordi den kan indeholde kildernes navne. Kontaktoplysninger kommer aldrig med.

## 1.36.0 – 21. december 2026

### Dokumenter og hjemmesider som kilder
- Artiklens side har fået kortet **Dokumenter og hjemmesider**. Med **+** tilføjer du fx en dagsorden, et referat, en rapport, en aktindsigt, en pressemeddelelse, data eller en hjemmeside, som artiklen bygger på.
- Hvert dokument har type, titel, link, dato, myndighed eller afsender og en note, fx "punkt 7". Det er nok at udfylde enten titel eller link. Uden titel bruges linkets adresse som titel.
- Myndigheden eller afsenderen vælges blandt organisationerne i kartoteket. Skriver du en, der ikke findes, oprettes den som ny organisation.
- Søgningen i Artikelbanken og den store søgning finder artikler på dokumenternes titel, afsender og link.
- Artikelbankens nøgletal viser, hvor mange dokumenter og hjemmesider der er brugt som kilde, og i hvor mange artikler. Samlingerne viser fordelingen på typer.
- Dokumenterne gemmes i det nye ark *Dokumentkilder* (skemaversion 19). Ældre filer får arket automatisk første gang, de åbnes.

### Rettelse
- Kategorien *Talsperson* i køns- og aldersstatistikken har fået et kortere navn, så den ikke bliver skåret af.

## 1.35.2 – 21. december 2026

- Artiklens korte beskrivelse vises ikke længere i artikellisterne, men kun på artiklens egen side. Søgningen finder den stadig.

## 1.35.1 – 21. december 2026

### Rettelser
- **Kort beskrivelse** har fået samme margen som resten af kortet. Afsnittene står med luft imellem, og skriften er lige så stor som i resten af appen.
- **Tekstfelter med flere linjer** (fx noter, beskrivelser og ansvarsområder) var tomme, når man åbnede dem for at rette. Teksten var gemt, men blev ikke vist i feltet, så man risikerede at skrive den gamle tekst over. Nu står den gemte tekst i feltet. Feltet til beskrivelsen er også gjort højere, når der allerede står tekst i det.

## 1.35.0 – 21. december 2026

### Rækkefølge på kontaktpersoner
- Kortet *Kontaktpersoner* på organisationens side har fået samme knap til at skifte rækkefølge som pressekontakterne. Den vises, når der er mindst to kontaktpersoner.
- Er kontaktpersonerne delt i grupper, fx politikere og administration, bestemmer du rækkefølgen inden for hver gruppe. Grupperne bliver, hvor de er.
- Rækkefølgen gemmes i kartoteket i den nye kolonne `kontakt_orden` i arket *Organisationer* (skemaversion 18). Ældre filer får kolonnen automatisk første gang, de åbnes.

## 1.34.0 – 21. december 2026

### Rækkefølge på pressekontakter
- Har en organisation mere end én pressekontakt, viser kortet *Pressekontakter* en knap til at skifte rækkefølge (pilene ved siden af +). Træk i ⋮⋮ eller brug pilene, og tryk *Gem*. Den, der står øverst, er den, du ringer til først.
- Rækkefølgen gemmes i kartoteket i den nye kolonne `presse_orden` i arket *Organisationer* (skemaversion 17). Ældre filer får kolonnen automatisk første gang, de åbnes.
- Nye pressekontakter kommer nederst, indtil du flytter dem.

## 1.33.0 – 21. december 2026

### Tilføj pressekontakter på organisationen
- Kortet **Pressekontakter** på en organisations side vises nu altid og har et **+**. Med det vælger du en kilde fra kildelisten og gør vedkommende til pressekontakt hos organisationen.
- Er personen ikke allerede knyttet til organisationen, spørger appen om titel og afdeling. Titlen er udfyldt med *Pressekontakt*, men kan rettes, fx til *Pressechef*. Personen får både en tilknytning til organisationen og kildetypen Pressekontakt.
- Er personen allerede kontaktperson hos organisationen, tilføjes kun kildetypen, og tilknytningen bliver som den er.

## 1.32.0 – 21. december 2026

### Kort beskrivelse af artikler
- Øverst på artiklens side står nu kortet **Kort beskrivelse**, hvor du kan skrive, hvad artiklen handler om, og gemme den direkte på siden. Bagefter kan du rette den med *Ret beskrivelse*.
- Beskrivelsen vises under rubrikken i Artikelbankens liste, i samlinger og under *Publiceret* på kilderne. Den forkortes til to linjer.
- Søgningen finder artiklen på ord fra beskrivelsen.
- Feltet hed tidligere *Noter*. Det er det samme felt (kolonnen `noter` i arket *Artikler*), så tidligere noter vises nu som beskrivelse. Skemaet er uændret.

## 1.31.0 – 21. december 2026

### Historik for udvalgsposter
- Kildens profil viser stadig de nuværende udvalgsposter øverst. Under dem kan *Tidligere udvalgsposter* foldes ud, så hele historikken kan ses.
- I redigeringen har nuværende poster fået knappen **Afslut post**. Den gør posten til en tidligere post og sætter slutåret til i år, hvis det mangler eller ligger ude i fremtiden. Det sker også, når fluebenet ved *Nuværende* fjernes.
- Når *Fjern* trykkes på en gemt post, beder appen om bekræftelse og forklarer, at posten så også forsvinder fra historikken.
- Markeres personens tilknytning til kommunen eller regionen som tidligere, afsluttes vedkommendes nuværende udvalgsposter dér automatisk ved gem. De bevares som historik med tilknytningens slutår.

## 1.30.0 – 21. december 2026

### Emneord på artikler
- Artiklens side har fået sektionen **Emneord**. Skriv et eller flere emneord (adskilt af komma), og tryk Enter eller *Tilføj*. Feltet foreslår emneord, der findes i forvejen. Artikler og kilder bruger samme emneordsliste.
- Klik på et emneord for at se alle artikler med det. Filteret står som et mærke over listen og kan fjernes med krydset.
- Søgningen i Artikelbanken og den store søgning finder artikler på deres emneord.
- Ved masseredigering tilføjer knappen *Emneord* et eller flere emneord til alle markerede artikler.
- Import af artikellister forstår kolonnen "Emneord" (også "Nøgleord" og "Tags"), med flere ord adskilt af semikolon.
- Emneordene gemmes i det eksisterende ark *Emnetilknytninger*, så skemaet er uændret.

### Engangskilder
- *Ny engangskilde* tager nu også en eksakt fødselsdato, fx 12-03-1950. Et årstal alene virker stadig.

## 1.29.1 – 21. december 2026

- Meddelelsen *Datakontrollen har … bemærkninger til filen* på Overblik kan lukkes med krydset. Den vises igen, hvis antallet af bemærkninger ændrer sig. Valget gemmes kun i denne browser. Fejl, der forhindrer lagring, kan ikke lukkes.

## 1.29.0 – 21. december 2026

- **En organisation kan være kilde i en artikel**, fx "Midt- og Vestsjællands Politi", når det ikke er en bestemt person. Under *Tilføj kilde* kan du nu vælge en organisation. Kartoteket bruger organisationens egen kilde, en funktionskilde med organisationens navn, eller opretter den første gang.
- Organisationen tæller som talsperson i statistikken og ikke som mand eller kvinde. Artiklen kan findes ved at søge på organisationen.

## 1.28.3 – 21. december 2026

- **Ny engangskilde** har altid feltet *Organisation*, ikke kun ved talspersoner. Feltet foreslår eksisterende organisationer og viser, om kilden knyttes til en organisation, der findes i forvejen, eller om en ny oprettes. Kilder oprettet via *Ny kilde* og hurtig oprettelse havde allerede feltet.

## 1.28.2 – 21. december 2026

- Aldersstatistikken og aldersfilteret har fået gruppen **Under 18 år**. Den tidligere gruppe "Under 30 år" er delt i *Under 18 år* og *18–29 år*. Gemte søgninger med "Under 30 år" virker stadig og omfatter begge grupper.

## 1.28.1 – 21. december 2026

- **Søgning i Artikelbanken finder også artikler ud fra deres samlinger.** Navn, beskrivelse og sted på emner, sager og begivenheder er med, så fx "festdage" finder artiklerne i "Haslev Festdage 2026". Den store søgning øverst gør det samme.

## 1.28.0 – 21. december 2026

### Tone og historietype
- Artikler har fået felterne **Tone** (positiv, neutral, negativ) og **Historietype**: heltehistorie, konstruktiv/løsning, kritisk/afslørende, konflikt, ulykke/tragedie, kriminalitet, service/forbruger, portræt, nyhed/orientering og andet.
- De sættes under *Ret artikel* og ved masseredigering. *Ret felter …* og knappen *Tone* sætter tonen på alle markerede.
- **Statistik** (artikler, samlinger og statistiksiden med grundlag "I artikler") har fået kortene:
  - *Artiklernes tone* og *Historietyper*
  - *Tone fordelt på kildetype*
  - *Tone fordelt på køn*
  - *Tone fordelt på geografi* (kommune, eller land ved udland)
  Kortene vises, når mindst én artikel har en tone. Tallene står også som tekst under hver bjælke.

### Begivenheder
- Artikelsamlinger kan nu også være en **begivenhed**, fx "Haslev Festdage 2026", med fra- og til-dato og sted.
- *Tilføj artikler* viser først artiklerne fra begivenhedens periode med en uge før og efter. Det kan slås fra.

### Engangskilder i flere artikler
- *Ny engangskilde* foreslår eksisterende kilder med samme navn eller betegnelse. *Brug i artiklen* genbruger kilden i stedet for at oprette en dublet.
- *Tilføj kilde* finder også engangskilder, og de er mærket. Engangskilder står stadig ikke i den store kildeliste.
- Skemaversion 16. Ældre filer opgraderes automatisk med backup først.

## 1.27.0 – 21. december 2026

### Kilder uden direkte kontakt
- Feltet *Interviewform* hedder nu **Kontakt eller kilde til udtalelsen**. Ud over telefon, fysisk møde, video, e-mail og skriftligt svar kan du vælge kilder uden direkte kontakt:
  - opslag på sociale medier (fx Facebook)
  - pressemeddelelse
  - citat fra andet medie
  - dokument, rapport eller aktindsigt
  - offentligt møde, tale eller debat
- På artiklens side har hver medvirkende kilde en knap, der viser og ændrer formen. Kilder uden direkte kontakt har stiplet kant. *Ny engangskilde* har også feltet.
- Statistikken for artikler, samlinger og statistiksiden (grundlag "I artikler") har fået kortet **Kontakt med kilderne**: direkte kontakt, uden direkte kontakt og ikke angivet.
- På mobilen står knapperne ved de medvirkende kilder nu på en linje under navnet, så navnene ikke klemmes.

## 1.26.0 – 21. december 2026

### Alder ved interview
- Kilder og engangskilder har fået feltet **Alder ved interview** ved siden af fødselsdato/-år. Alderen gemmes med datoen for oplysningen. For engangskilder er det artiklens dato.
- **Statistikken regner alderen på artiklens dato.** En kilde, der var 29 ved interviewet, tæller som "under 30" i den artikel, også selvom hun er ældre i dag. Det gælder også kilder med fødselsår eller fødselsdato. Kildelistens aldersfilter og statistikken for hele kartoteket bruger alderen i dag.
- Artiklens side viser kildens alder på artiklens dato, fx "29 år".
- Skemaversion 15. Ældre filer opgraderes automatisk med backup først.

### Stofområder
- I Artikelbanken under **⋯ → Ret stofområder …** kan du omdøbe, sortere, tilføje, skjule og slette stofområder. Omdøbte områder beholder deres artikler, kilder og emneord. Et område, der er i brug, kan skjules men ikke slettes.
- Artikelsamlinger kan rettes direkte fra oversigten med blyanten.

### Tests
- To tests med faste datoer i december 2026 fejlede, når datoen var passeret. De bruger nu datoer langt ude i fremtiden. Appen var ikke berørt.

## 1.25.1 – 20. december 2026

- **Søgning i Artikelbanken finder nu artikler ud fra de medvirkende kilders organisation**, også alternative navne. Søger du fx på "Sydsjællands og Lolland-Falsters Politi", vises artiklerne, hvor myndighedens talsperson medvirker. Ordene må stå i en anden rækkefølge.
- Den store søgning øverst finder også artikler på kildernes organisation.

## 1.25.0 – 20. december 2026

- **Talspersoner kan findes på organisationen.** I *Ny engangskilde* kommer feltet *Organisation eller myndighed*, når du sætter flueben ved "Udtaler sig på vegne af …". Kilden knyttes til organisationen. Findes den allerede, bruges den eksisterende.
- **Søgning i kildelisten finder også engangskilder**, fx talspersoner og øjenvidner, på navn, betegnelse eller organisation. De er mærket *Engangskilde*. Uden søgning står de stadig ikke i listen.
- Almindelige kilder, der er talspersoner, kunne allerede findes på deres organisation.

## 1.24.0 – 20. december 2026

- Periodevalget i Artikelbanken har fået **hvert år med artikler** (fx 2026, 2025, 2024) og **Vælg periode …** med fra- og til-dato. Begge datoer tæller med. Byttes de om, retter appen det selv.

## 1.23.0 – 19. december 2026

- **Masseredigering i Artikelbanken.** Klik *Markér* ved filtrene, og sæt flueben ved artiklerne, eller vælg alle viste. Bjælken har:
  - *Ret felter …* til sted, kommune, land, stofområde og medie. Kun de felter, du slår til, ændres.
  - *Stofområde*, som sætter ét stofområde direkte.
  - *Læg i samling*, i en eksisterende eller ny samling.
  - *Papirkurv*.
- Kommune og land normaliseres som ellers, fx "næstved kommune" → "Næstved" og "Danmark" → tom. Ved 10 artikler eller flere tages en backup først.

## 1.22.0 – 19. december 2026

- Geografifilteret i Artikelbanken kan nu vælge **flere kommuner, steder og lande på én gang**. Knappen *Alle steder* åbner en liste, hvor stederne står under deres kommune eller land. Listen har søgning og viser antal artikler. Vælger du en kommune, kommer alle dens steder med.
- De valgte står som mærker under filtrene. Klik på krydset for at fjerne ét, eller vælg *Ryd geografi*.

## 1.21.0 – 19. december 2026

### Telefonbog på iPhone
- Ny sektion i **Indstillinger: Telefonbog på iPhone**. Kilderne kan vises i Kontakter på iPhone som en særskilt, skrivebeskyttet konto via CardDAV. Så kan du finde og ringe til en kilde fra Kontakter og se navnet, når kilden ringer.
- Med kommer navn, telefonnumre, e-mails, organisation og stilling for alle kilder med et nummer eller en mail. Kilder i papirkurven holdes ude. Noter og andre oplysninger kommer aldrig med.
- Telefonbogen krypteres i browseren og sendes til en lille PHP-server på dit eget webhotel (mappen `server/` i repoet). Den opdateres automatisk, når du gemmer.
- Opsætningen viser server, brugernavn og en adgangskode, der kun vises den ene gang. Der er en vejledning til iPhone og en profil, der kan hentes. *Ny adgangskode* og *Spær forbindelsen* findes under menuen.
- Se beslutning B-31 og acceptprøverne i `docs/telefonbog-acceptproever.md`.

## 1.20.2 – 19. december 2026

- Datoer, der er skrevet på dansk direkte i Excel, rettes automatisk til ÅÅÅÅ-MM-DD, når filen åbnes. Det gælder fx "01-01-2026", "1.1.2026" og "1. januar 2026". Filkontrollen viser rettelsen, og den gemmes ved næste lagring. Kun datoer, der ikke kan forstås, giver stadig en advarsel.

## 1.20.1 – 19. december 2026

- **Ny engangskilde** har fået felterne *Telefon* og *E-mail*. De gemmes som kildens private kontaktoplysninger. Bliver engangskilden en fast kilde, følger de med, når du klikker *Flyt til kildelisten* på kontaktkortet.
- Medvirkende kilder på artiklens side har fået ring- og mailknapper, også engangskilder.

## 1.20.0 – 19. december 2026

### Forbindelser i kartoteket
- *Netværk* har fået visningen **Forbindelser i kartoteket**. Den kobler kilder, der allerede hænger sammen i kartoteket: samme organisation, samme udvalg, samme case og samme artikel. Dokumenterede relationer mellem kilderne indgår også.
- Uden en valgt kilde vises de kilder, der har flest forbindelser. Vælger du en kilde, vises en **stjernetegning** med kilden i midten og de 16 stærkeste forbindelser rundt om. Under den står en liste over alle forbindelser med grundene, fx "Strandby Kommune" og "Økonomiudvalget". Klikker du på en person i tegningen, bliver vedkommende midtpunkt.
- Du kan filtrere på typen af forbindelse: relation, organisation, udvalg, case eller artikel.
- **Bogmærket** ved en forbindelse åbner *Ny relation* med begge kilder og grundene udfyldt. Så kan du selv registrere forbindelsen som en dokumenteret relation.
- Kildens fane *Relationer* (under Avanceret) viser også de vigtigste forbindelser og har et link til netværket.
- Forbindelserne gemmes ikke og er ikke relationer (beslutning B-03a). Engangskilder og kilder i papirkurven indgår ikke.

## 1.19.0 – 19. december 2026

- **Tilpas overblikket** kan nu også bestemme rækkefølgen af modulerne. Træk i ⋮⋮ eller brug pilene op og ned. Genveje og nøgletal står fast øverst.
- På en bred skærm fordeles modulerne i to kolonner i den valgte rækkefølge. Første modul står til venstre, andet til højre og så videre. På mobilen står de i én kolonne i rækkefølgen.
- Valget gemmes kun i denne browser, ligesom hvilke moduler der vises. *Nulstil* giver standardrækkefølgen igen.

## 1.18.2 – 19. december 2026

- Kortet *Kilderoller* er fjernet fra statistiksiden. Kilderoller kan stadig registreres på kilderne og bruges i søgning og filtre.

## 1.18.1 – 19. december 2026

- Artikellisten i Artikelbanken er delt op i måneder, fx "December 2026 · 3 artikler", med de nyeste øverst. Artikler uden dato står til sidst under "Uden dato". Opdelingen følger filtrene.

## 1.18.0 – 19. december 2026

### Artikelsamlinger
- Artikelbanken har fået fanen **Artikelsamlinger**. En samling grupperer artikler under et **emne**, fx "Skolestruktur", eller en **sag**, fx "Sagen om havnebadet". En artikel kan ligge i flere samlinger.
- Hver samling har sin egen side. Artiklerne står som en tidslinje opdelt i måneder. Siden viser også nøgletal, de kilder der har medvirket mest, og statistik over køn, alder, kildetyper, partier og flertal/opposition.
- På en artikels side kan du lægge artiklen i en samling, eksisterende eller ny, og fjerne den igen.
- På samlingens side vælger du artikler med søgning og flueben under *Tilføj artikler*.
- Artikellisten kan filtreres på samling.
- **Import:** Du kan lægge alle importerede artikler i en samling, også dem der allerede findes. En kolonne "Samling", "Emne" eller "Sag" i filen bruges også. Samlinger, der ikke findes, bliver oprettet.
- En samling i papirkurven kan gendannes med alle sine artikler. Artiklerne selv bliver aldrig slettet sammen med samlingen.
- Skemaversion 14. Ældre filer opgraderes automatisk med backup først.

## 1.17.3 – 19. december 2026

- *Konstituering* viser nu totalen i parentes ved Flertal og Opposition, fx "Flertal (3)". Tallet er antal politikere i kartoteket fra gruppens partier plus placerede løsgængere. Det er ikke antal mandater.

## 1.17.2 – 19. december 2026

- *Konstituering* på kommunens side er gjort tydeligere. Hver gruppe har nu sin overskrift øverst og en streg imellem. Flertallets partier er farvet blå. På mobilen står overskriften over partierne.

## 1.17.1 – 19. december 2026

### Løsgængere
- Nyt parti i listen: **Uden for partierne (UP)**. "Løsgænger", "løsgængere", "Uden for partierne" og "UP" bliver alle genkendt. Det gælder også i titler, fx "Byrådsmedlem, løsgænger".
- I *Konstituering* placeres hver løsgænger for sig i flertal eller opposition, fordi løsgængere ikke nødvendigvis står samme sted.
- En løsgænger uden placering tæller som *Flertal ikke angivet*. Det gælder også, selvom de øvrige partier uden for flertallet regnes som opposition.

## 1.17.0 – 19. december 2026

### Partier i flertal og opposition
- I *Konstituering* på en kommunes eller regions side angiver du nu for hvert parti, om det er i **flertallet** eller i **oppositionen**. Du kan tilføje partier, også dem uden politikere i kartoteket, og lokallister.
- Statistikken bruger placeringen direkte. Har du angivet en opposition, tælles partier, der hverken står i flertal eller opposition, som *Flertal ikke angivet*.
- Skemaversion 13. Ældre filer opgraderes automatisk med backup først. Konstitueringer fra 1.16 virker uændret.

### Borgmester
- Titlen "Formand for Byrådet" eller "Formand for Kommunalbestyrelsen" bliver rettet til **Borgmester**, både når du gemmer og i eksisterende kilder, når filen åbnes. Et partibogstav bevares, fx "Borgmester (V)".
- Er en politiker registreret som formand i udvalget *Byrådet* eller *Kommunalbestyrelsen*, vises posten som *Borgmester*.

## 1.16.0 – 19. december 2026

### Flertal og opposition
- Kommuner og regioner har fået sektionen **Konstituering** på organisationens side. Her vælger du partierne bag konstitueringen (borgmesterflertallet) og kan skrive en note, fx "Konstitueringsaftale 2026–2029". Siden viser flertallet og oppositionen med antal politikere pr. parti.
- **Statistik** har fået kortet **Politikere: flertal og opposition**. Hver politiker placeres ud fra sit parti og konstitueringen i sin kommune eller region. Mangler parti eller konstituering, står det som *Parti ikke angivet* eller *Flertal ikke angivet*.
- Artiklens side viser også politikerne fordelt på flertal og opposition. Talspersoner tæller ikke med.
- Skemaversion 12. Ældre filer opgraderes automatisk med backup først.

## 1.15.1 – 19. december 2026

- **Partiforkortelser følger Ritzau**: S (Socialdemokratiet), V, M, SF, DD, LA, K (Konservative), EL, RV, ALT, DF, KD og BP. Listebogstaverne fra valgsedlen (A, B, C, F, I, O, Ø, Å, Æ) og KF genkendes stadig, når du skriver dem, men gemmes med Ritzaus forkortelse. "A" bliver altså til "Socialdemokratiet (S)", og "Byrådsmedlem (Ø)" giver Enhedslisten (EL).
- Når filen åbnes, rettes gemte forkortelser for de landsdækkende partier til Ritzaus. Lokale lister røres ikke.
- **Statistik**: *Politikere fordelt på parti* viser kun partinavnet.

## 1.15.0 – 19. december 2026

### Geografi for politikere udfyldes automatisk
- En kilde med en nuværende politisk post i en kommune (gruppen Politikere, en politisk titel som byrådsmedlem eller borgmester, kildetypen Politiker eller en udvalgspost) får **kommunen** udfyldt automatisk. En regionspolitiker får **regionen**.
- Kommunens navn findes ud fra organisationens kommunefelt eller navnet ("Næstved Kommune" → Næstved, "Københavns Kommune" → København).
- Felter, du selv har udfyldt, **overskrives aldrig**. Administrative medarbejdere får ikke kommunen.
- Udfyldningen sker, når du gemmer en kilde, knytter en politiker til kommunen, ændrer gruppen til Politikere eller tilføjer en udvalgspost, og ved import. Når filen åbnes, udfyldes manglende felter for eksisterende politikere. Du får en besked om, hvor mange der blev udfyldt, og ændringerne gemmes som alle andre ændringer.

## 1.14.1 – 19. december 2026

- **Statistik** med grundlaget *I artikler* har fået kortet **Artiklernes geografi**. Hver artikel vises med sit sted, og er stedet ikke udfyldt, vises kommunens navn. Artikler fra udlandet vises som "Sted (Land)" eller landet. Kortet med kildernes geografi hedder her *Kildernes geografi*.

## 1.14.0 – 19. december 2026

### Geografi i artikelbanken
- Artikler har fået **Sted** (fx Fensmark eller Karrebæksminde), **Kommune** (forslag fra listen over Danmarks 98 kommuner) og **Land**, som kun udfyldes, hvis historien foregår i udlandet.
- Nyt filter **Geografi** i artikelbanken: *Danmark (alle)*, hver kommune, *Udlandet (alle)* og hvert land. Søgningen finder også stednavne.
- Geografien vises i artikellisten og på artikelsiden, fx "Fensmark · Næstved" eller "Puttgarden · Tyskland".
- Import: Kolonnerne Sted/By, Kommune og Land genkendes. En eksisterende artikel uden kommune får den udfyldt. Kommunenavne rettes til listen ("næstved kommune" → "Næstved").
- Ved sammenlægning af dubletter udfyldes tom geografi fra dubletten.
- Rettet: Valgboksen for stofområde i artikeldialogen manglede en label til skærmlæsere.
- Skemaversion 11. Ældre filer opgraderes automatisk med backup først.

## 1.13.0 – 19. december 2026

### Talspersoner
- En kilde, der udtaler sig **på vegne af en myndighed eller organisation**, fx en pressemedarbejder, tæller nu som **talsperson** i artikelstatistikken i stedet for som mand eller kvinde.
- Markeringen gælder den enkelte artikel. Appen foreslår den for kilder med kildetypen Pressekontakt, titler som pressechef, kommunikationsmedarbejder og talsperson, og for funktioner som Pressetelefon og Vagtchef.
- På artikelsiden har hver medvirkende kilde en knap: **Egne vegne** / **Talsperson**. Klik for at skifte. Feltet findes også i *Registrér anvendelse* og ved *+ Engangskilde*.
- Køn og alder har kategorien *Talsperson (på vegne af organisation)*. Andelen af kvinder regnes kun blandt kilder, der udtaler sig på egne vegne, og nøgletallene viser antallet af talspersoner.
- Funktioner, der medvirker i artikler, tæller nu med som talspersoner.
- Skemaversion 10. Ældre filer opgraderes automatisk med backup først. Eksisterende anvendelser får forslaget automatisk.

## 1.12.2 – 19. december 2026

- Rettet: Sletteknapper i dialoger (fx *Slet* på en SoMe-profil, *Fjern fra udvalget* og *Slet registrering*) blev vist som en rød klods uden synlig tekst. De vises nu som rød tekst uden baggrund og står til venstre, væk fra *Gem*.

## 1.12.1 – 19. december 2026

- Massebjælken (*Markér flere* i kildelisten) har fået knappen **Køn** med Kvinde, Mand, Andet og Ikke angivet. Ét klik giver alle markerede kilder samme kønsmarkering. Funktioner springes over, og beskeden fortæller, hvor mange der blev ændret. *Køn og alder …* og *Ret felter …* findes stadig.

## 1.12.0 – 19. december 2026

### Sociale medier (SoMe)
- Ny fane **SoMe** på kontaktkortet (avanceret visning) med kildens profiler, sorteret efter tjeneste. **Tilføj profil** har en hjælpetekst, der passer til tjenesten, og hver profil kan kopieres, rettes og slettes.
- Tjenester: **Facebook (privat)**, **Facebook (side)**, **Instagram**, **X**, **Bluesky**, **TikTok**, **Telegram**, **WhatsApp** og **Signal**, plus LinkedIn, Threads og Mastodon. Listen kan tilpasses under *Indstillinger → Kategorier*.
- Links laves ud fra det, du skriver: "@navn" bliver til profilens adresse (fx instagram.com/navn, x.com/navn, bsky.app/profile/navn.bsky.social, tiktok.com/@navn, t.me/navn). Et telefonnummer giver et link til WhatsApp (wa.me), Signal eller Telegram, og danske numre får +45. Du kan også indsætte hele adressen. Ugyldige værdier giver ingen link.
- Facebook (privat) markeres som privat og eksporteres derfor ikke som standard. Samme profil kan ikke tilføjes to gange.
- Eksisterende filer: "Facebook" omdøbes til "Facebook (privat)" (eksisterende profiler følger med), og Facebook (side) og Telegram tilføjes. Skemaversion 9 med automatisk backup først.

## 1.11.0 – 19. december 2026

### Fuld fødselsdato
- Feltet under *Redigér → Diverse* hedder nu **Fødselsdato eller -år**. Skriv et år ("1975") eller en dato ("12-03-1975", "12.3.1975", "1975-03-12" eller "12. marts 1975"). Datoen kan ikke ligge i fremtiden, og ugyldige datoer som 31-02-1975 afvises. Funktioner (myndigheder) har ikke feltet.
- Ved fuld dato viser kontaktkortet datoen, den præcise alder og "fylder … om … dage", når fødselsdagen er inden for 30 dage. Statistikken bruger stadig året.
- **Overblik** har et nyt modul, **Runde fødselsdage**, der viser kilder, der fylder 18, 25, 30, 40, 50, 60, 65, 70, 75, 80, 85, 90, 95 eller 100 inden for 60 dage. Modulet kan slås fra under *Tilpas*. Engangskilder og arkiverede kilder tæller ikke.
- Hurtig udfyldning af køn og alder accepterer også fuld dato.
- Import: Fødselsdag/Birthday fra Outlook og Google og BDAY fra vCard gemmes nu som fuld dato, når den kendes.
- Skemaversion 8. Ældre filer opgraderes automatisk med backup først. Fødselsår, der allerede er udfyldt, bevares.

## 1.10.0 – 19. december 2026

### Import af artikellister
- **Artikelbank → Importér** læser en liste over artikler fra Excel (.xlsx), CSV eller indsat tekst. Kolonnerne **Titel**, **URL** og **Dato** (udgivelsesdato) genkendes automatisk. Det samme gælder medie, stofområde og noter. Du kan rette tildelingen.
- Datoer læses i de almindelige formater: 12-03-2026, 12.3.2026, 12/03/26, 2026-03-12, "12. marts 2026", "March 12, 2026" og Excels datoceller. En dato, der ikke kan læses, springes over med en advarsel.
- **Dubletkontrol** med samme genkendelse som resten af artikelbanken (uden www, https, sporingskoder og skråstreg, eller titel og medie):
  - *Ny*: oprettes.
  - *Opdateres*: artiklen findes, og tomme felter, fx dato, udfyldes.
  - *Findes allerede*: intet nyt, springes over.
  - *Dublet i filen*: samme artikel som en tidligere række.
  - *Mulig dublet*: samme titel med et andet link. Fravalgt fra start, så du selv tager stilling.
  - *Fejl*: fx et ugyldigt link.
- Forhåndsvisning med faner, **Vælg alle / Fravælg alle** og et flueben pr. række. Intet gemmes, før du trykker *Importér*, og der tages backup først. Samme fil to gange giver ingen dubletter.
- Mediet foreslås ud fra domænet, hvis kolonnen mangler. Sporingskoder (utm_, fbclid m.fl.) fjernes fra links, når de gemmes.

## 1.9.0 – 19. december 2026

### Engangskilder
- I artikelbanken kan du under *Medvirkende kilder* tilføje en **engangskilde**, fx et øjenvidne. Skriv en betegnelse ("Øjenvidne, Strandvejen"), et navn eller begge, og angiv køn, fødselsår, kildetype og rolle i artiklen. Rollen *Øjenvidne* og typen *Borger* er forvalgt.
- Engangskilder vises **ikke** i kildelisten, i tallet ved *Alle kilder*, i netværket, i kvalitetslisterne eller i statistikken over hele kartoteket. De **tæller med** i statistikken over anvendte kilder og *I artikler*, så kønsfordelingen bliver rigtig.
- De kan stadig findes i søgningen (mærket *Engangskilde*), så du kan genbruge en kilde, der dukker op igen.
- Kildelisten har visningen **Engangskilder**. Kontaktkortet har en knap **Flyt til kildelisten**. Massebjælken har **Gør til engangskilde**, og under *Redigér → Diverse* kan du slå det til og fra.
- Masseredigering: Rækker med én ændring skifter til næste række, og artikelsidens knapper er flyttet under listen, så de passer på mobil.
- Skemaversion 7. Ældre filer opgraderes automatisk med backup først.

## 1.8.0 – 19. december 2026

### Masseredigering
- **Køn og alder …** i massebjælken (*Markér flere* i kildelisten) åbner en hurtig liste med én række pr. markeret kilde. Vælg Kvinde, Mand, Andet eller Ikke angivet og skriv fødselsår. Med tastaturet: markér en række og tryk **K**, **M**, **A** eller **0**, så springer du til næste række. Pil op og ned flytter. Intet gemmes, før du trykker *Gem*.
- **Ret felter …** sætter samme værdi på alle markerede kilder: køn, kommune, region, land, sprog, synlighed eller ønsker genkontakt. Kun de felter, du slår til, ændres. Funktioner får ikke køn.
- **Statistik** viser, hvor mange kilder der mangler køn eller fødselsår, med knappen **Udfyld …**, der åbner den hurtige liste med netop dem.
- Der tages backup først, når 10 eller flere kilder ændres.

## 1.7.0 – 19. december 2026

### Udvalg og udvalgsposter
- Kommuner og regioner har fået sektionen **Udvalg** på organisationens side. Hvert udvalg viser sine medlemmer med rolle (formand, næstformand, medlem, stedfortræder), parti og periode. Tidligere medlemmer kan foldes ud.
- **+ Udvalg** opretter et udvalg med forslag til de almindelige navne. **+ Medlem** tilføjer en kilde, og perioden forudfyldes fra personens politiske post. Blyanten retter rolle og periode eller fjerner posten. Udvalg kan rettes, markeres som nedlagt eller slettes.
- **Opret udvalgsposter ud fra titler**: Har du titler som "Formand for Ældre- og Sundhedsudvalget", foreslås udvalgsposter med rolle og periode. Manglende udvalg oprettes. Titlerne bevares.
- I **Redigér → Titler og organisationer → Politik** har politikere en liste over udvalgsposter med udvalg, rolle, fra/til og nuværende. Skriver du et nyt udvalg, oprettes det under kommunen.
- Kontaktkortet viser nuværende udvalg, og den avancerede visning viser alle poster. Kontaktpersonerne på kommunens side viser fx "Byrådsmedlem · Venstre (V) · Formand, Teknik- og Miljøudvalget".
- **Søgning** finder politikere på udvalg og rolle (fx "formand teknik"). Nyt filter *Udvalg* i kildelisten.
- **Ingen dubletter**: Udvalgsnavne genkendes på tværs af skrivemåder, og samme person kan ikke have to nuværende poster i samme udvalg.
- Det gamle fritekstfelt *Udvalg* vises kun, hvis det allerede er udfyldt.
- Skemaversion 6 (nye ark *Udvalg* og *Udvalgsposter*). Ældre filer opgraderes automatisk med backup først.

## 1.6.0 – 19. december 2026

### Artikelbank
- Nyt punkt **Artikelbank** i menuen med alle publicerede artikler, nyeste først. Du kan søge i titel, medie, link og kildenavne og filtrere på periode, medie og stofområde. Øverst står nøgletal for udvalget: antal artikler, medvirkende kilder, kilder pr. artikel og andel kvinder.
- **Artikelside** med link, medie, dato, stofområde og noter samt:
  - medvirkende kilder: **Tilføj kilde**, **Ny kilde** (med den sædvanlige dubletkontrol), og fjern en kilde;
  - cases: **Knyt til case** og fjern;
  - kildernes køn, alder og kildetyper.
- **Statistik** har fået grundlaget **I artikler**: kilderne i de artikler, der er publiceret i perioden. Hver kilde tæller én gang pr. artikel, den medvirker i.

### Én artikel – ingen dubletter
- Artikelbanken, casebanken og kontaktkortene bruger det samme artikelregister. En artikel, der linkes fra en case eller et kontaktkort, står automatisk i artikelbanken, og kilder og cases, der tilføjes i artikelbanken, vises på kontaktkortet og casen.
- Links sammenlignes nu uden http/https, "www", #-anker, sporingsparametre (utm_, fbclid m.fl.), "/amp" og afsluttende skråstreg. Uden link genkendes samme titel og medie.
- Opretter du en artikel, der allerede findes, bliver du sendt til den eksisterende. Retter du linket til et, der allerede bruges, tilbydes sammenlægning.
- Mulige dubletter, fx fra import, vises øverst i artikelbanken. **Gennemgå** slår dem sammen: kilder og cases flyttes, tomme felter udfyldes, og dubletten lægges i papirkurven.
- Lægges en artikel i papirkurven, bevares kildernes anvendelser.

## 1.5.0 – 19. december 2026

### Køn og alder i statistikken
- Ny sektion **Diverse** under *Redigér* på personkilder med **Køn** (kvinde, mand, andet, ikke angivet) og **Fødselsår**. Fødselsåret valideres (fire cifre).
- **Statistik** viser nu *Køn* og *Alder* (under 30, 30–44, 45–59, 60–74, 75+ og ikke angivet) for de kilder, statistikken bygger på, fx de anvendte i en periode. Funktioner tæller ikke med.
- Nye filtre i kildelisten: *Køn* og *Alder*, inklusive *Ikke angivet*, så du kan finde dem, der mangler.
- Kontaktkortet (avanceret visning) viser køn og fødselsår med aldersgruppe.
- Import: Kolonnerne Køn/Gender og Fødselsdag/Birthday fra Outlook og Google samt GENDER og BDAY fra vCard genkendes. Kun årstallet gemmes.
- Demodata har fiktivt køn og fødselsår.
- Skemaversion 5. Ældre filer opgraderes automatisk med backup først. Eksisterende kilder står som *Ikke angivet*.

## 1.4.3 – 19. december 2026

- Organisationens side: En person med flere poster i samme organisation står nu kun én gang, både blandt nuværende kontaktpersoner, pressekontakter og *Tidligere tilknyttede*. Posterne står samlet i undertitlen med nyeste først, fx "Formand for Ældre- og Sundhedsudvalget (2022–2025) · Medlem af kommunalbestyrelsen (2018–2021)", og mærket *3 poster*. Hold musen over undertitlen for at se hele teksten.
- Personer, der stadig har en nuværende post, står ikke også under *Tidligere tilknyttede*.

## 1.4.2 – 14. december 2026

- Organisationens side: Pressekontakter og kontaktpersoner har nu samme **ring-** og **mailknap** som funktionerne. Knapperne bruger personens foretrukne nummer og e-mail og spørger først, hvis personen har bedt om ikke at blive ringet op i tidsrummet.

## 1.4.1 – 14. december 2026

- Importens forhåndsvisning har fået **Vælg alle / Fravælg alle** øverst i listen. Valget gælder de rækker, der vises i den aktuelle fane (*Alle*, *Nye*, *Tilføjes* eller *Springes over*). Feltet viser fx "2 af 4 valgt" og står som delvist markeret, når kun nogle er valgt. Rækker med fejl kan stadig ikke vælges.

## 1.4.0 – 13. december 2026

### Links til publicerede artikler
- **Casebank**: Ny sektion *Publiceret* på casens side. **Link til artikel** gemmer link, titel, medie, publiceringsdato og en note (fx "Opfølgning"). Artiklerne står nyeste først og åbner i et nyt vindue. Artikler, som casens kilder er registreret med, vises også (*Via kilde*). Caselisten viser antal artikler, og søgningen finder cases via artiklernes titler.
- **Kontaktpersoner**: **Registrér → Link til publiceret artikel …** og en knap under *Anvendelse*. Linket gemmes som en anvendelse med status *Medvirket i offentliggjort historie*. Kontaktkortet viser de seneste publicerede artikler.
- Samme artikel genbruges, når det samme link sættes ind igen. Man kan også vælge en registreret artikel. Medie foreslås ud fra tidligere artikler fra samme domæne. Links uden https:// accepteres.
- Artikler kan rettes med blyanten. Fjernes et link fra en case, bevares artiklen.
- Artikelvisningen (fra søgning) viser nu også de cases, artiklen hører til.
- Skemaversion 4 (nyt ark *Caseartikler*). Ældre filer opgraderes automatisk med backup først.

## 1.3.0 – 13. december 2026

### Parti og funktionsperiode for politikere
- **Parti**: Ét felt under *Redigér → Titler og organisationer → Politik*. Skriv partibogstav ("V"), navn ("Venstre") eller et lokalt parti med bogstav i parentes ("Strandbylisten (SL)"). Appen gemmer både navn og bogstav. Forslag til de landsdækkende partier, partier fra organisationer af typen politisk parti og partier, du allerede har brugt.
- Feltet vises for politikere: kildetype politiker, gruppen *Politikere* eller en politisk titel. Står partibogstavet i titlen, fx "Byrådsmedlem (Ø)", udfyldes partiet automatisk.
- **Funktionsperiode**: For politikere hedder start- og slutdato nu *Funktionsperiode fra/til* (fx 2026–2029). Hver post har sin egen periode. Er perioden udløbet, men posten stadig markeret som nuværende, vises *Periode udløbet*.
- Organisationssiden viser parti og periode ved politikerne, fx "Byrådsmedlem · Venstre (V) · 2026–2029". **Grupper …** har felter til parti og periode for alle politikere på én gang.
- Partibogstav vises efter titlen i kildelisten. Nyt filter *Parti*. Statistikken viser *Politikere fordelt på parti*.
- Rettet: Editoren spurgte "Luk uden at gemme?", selvom intet var ændret. Feltet til alternativt navn har fået en label til skærmlæsere.

## 1.2.0 – 13. december 2026

### Grupper i organisationer – fx politikere og administration
- Nyt felt **Gruppe** på personens titel og organisation (*Redigér → Titler og organisationer*). Vælg fx *Politikere*, *Administration*, *Ledelse* eller skriv en egen gruppe.
- Gruppen foreslås, mens du skriver titlen: borgmester, byrådsmedlem, udvalgsformand m.fl. → *Politikere*. Direktører, chefer, konsulenter, sekretærer m.fl. i en kommune eller region → *Administration*. Er titlen tom, bruges kildetypen (politiker/embedsmand). Du kan altid overskrive forslaget.
- Organisationssiden deler kontaktpersonerne op i grupper. **Grupper …** retter alle på én gang og foreslår grupper til dem, der ikke har en. Intet ændres, før du trykker *Gem grupper*.
- **Vis i kildelisten** ved hver gruppe og et nyt filter *Gruppe i organisation*, fx alle politikere i Strandby Kommune.
- Import foreslår grupper for nye personer. Demodata er delt op.
- Skemaversion 3. Ældre filer opgraderes automatisk med backup først. Eksisterende personer får ingen gruppe, før du vælger det.

## 1.1.1 – 13. december 2026

### Knyt en person til en oprettet organisation
- Under *Redigér → Titler og organisationer* viser feltet Organisation nu, om personen er **koblet** til en oprettet organisation eller kun gemt som tekst.
- **Vælg organisation …** åbner en liste over alle organisationer (søgbar). **Opret som organisation** laver teksten om til en ny organisation og kobler personen til den.
- Skriver man et andet navn, kobles personen fra igen. Organisationens andre navne (forkortelser, tidligere navne) bliver også genkendt.
- Samme status i *Ny kilde*.
- Ny handling på kontaktkortet: **Registrér → Knyt til organisation …** med titel, afdeling og valg af primær organisation.

## 1.1.0 – 13. december 2026

### Myndigheder og funktioner uden en person
- Ny slags kontakt: **funktion** – et nummer eller en adresse hos en myndighed eller organisation uden en bestemt person, fx politiets vagtchef, en pressetelefon, en aktindsigtspostkasse eller Arbejdstilsynets hovedmail.
- Vælg *Person* eller *Myndighed / funktion*, når du opretter eller redigerer. En funktion har funktion (med standardforslag), organisation, numre, e-mails, tidsrum hvor man ikke må ringe, bemanding/åbningstider og markering af sikker post.
- Kontaktkortet viser bemanding og advarer, når man ikke må ringe – og spørger, før der ringes i et forbudt tidsrum.
- Organisationssiden viser *Funktioner og hovedkontakter* med direkte Ring- og E-mail-knapper og en knap til at oprette en ny funktion. Funktioner står ikke blandt kontaktpersonerne.
- Kildelisten kan filtreres på personer eller funktioner, og funktioner vises med et bygningsikon.
- Import genkender myndigheder og funktioner (fx "Københavns Vestegns Politi: Vagtchefen", "Aktindsigtspostkasse / Greve Kommune", "Arbejdstilsynet") og foreslår dem som funktioner. Det kan ændres pr. kontakt i forhåndsvisningen.
- Eksport: funktioner bliver virksomhedskort i vCard (Apple Kontakter, Outlook og Google). Tidsrum og bemanding kommer med i noten.
- Statistikkens kildebredde tæller kun personer.
- Skemaversion 2. Filer fra 1.0 opgraderes automatisk med backup først.

## 1.0.0 – 13. december 2026

Første færdige version. Én bruger, data i én Excel-fil på computeren eller i Dropbox.

### Fase 7 – Samlet test og levering
- Accepttest af alle 27 scenarier i kravspecifikationens §49 (se `testrapport.md`).
- Ændringsloggen ryddes nu automatisk efter den valgte slettefrist (*Indstillinger → Papirkurv → Historik*).
- Eksempelfiler: `eksempel/kildekartotek-eksempel.xlsx` (fiktive demodata, også funktioner) og `eksempel/kildekartotek-tom.xlsx`.
- Vejledninger, sikkerhedsbeskrivelse, brugervejledning, tastaturoversigt og liste over kendte begrænsninger.

### Fase 6 – Statistik, vedligeholdelse, tastatur, app og tilgængelighed
- Statistik over kildebrug og kildebredde. Kontaktede, interviewede og publicerede kilder vises hver for sig.
- Vedligeholdelse med 11 kvalitetstjek. Appen foreslår, men ændrer intet uden godkendelse.
- Tastaturoversigt (`?`) og G-genveje til siderne.
- Kan installeres som app (manifest, ikoner og service worker, der kun cacher selve programmet).
- Tilgængelighed: "Gå til indhold", fokus ved sideskift, labels på alle felter og kontrast på mindst 4,5:1.

### Fase 5 – Import, eksport og dubletter
- Importguide for Outlook, Google, Apple Kontakter/vCard, Excel og indsat tekst, med forhåndsvisning, importprofiler og sikker fortrydelse.
- Eksport til vCard 3.0/4.0, Outlook-CSV, Google-CSV, generisk CSV, Excel, JSON og printvenlig liste/PDF.
- Dubletside og sammenfletning felt for felt.
- *Gem nu* er altid tilgængelig, også når alt er gemt (⌘S / Ctrl+S).
- Rettet: Outlook-eksporter med linjeskift og tomme linjer i noter blev læst som kontakttekst.

### Fase 4 – Journalistisk arbejde
- Kontaktlog og journalistisk anvendelse med aftaler pr. kontakt eller historie.
- Casebank, organisationer, netværk (relationer som liste), opfølgninger med kalenderfil, indbakke og kildeefterlysninger, historik og et overblik, man selv sammensætter.

### Fase 3 – Søgning
- Søgning med stavefejl, synonymer, telefonnumre og begrundelse for hvert resultat.
- Filtre, gemte søgninger, samlinger (faste og dynamiske), find lignende kilder og vedligeholdelse af emneord.

### Fase 2 – Kilder
- Kildeliste i liste-, tabel- og kortvisning. Kontaktkort i simpel og avanceret visning.
- Hurtig oprettelse, fuld redigering, kopieringsformater, arkiv, papirkurv og massehandlinger.

### Fase 1 – Fundament
- Én HTML-fil uden eksterne biblioteker, egen Excel-motor, lagring i lokal fil, upload/download eller Dropbox.
- Konfliktfletning, nødkopi, backup, datakontrol og demodata.

### Fase 0 – Analyse
- Beslutninger, datamodel, arkitektur, testplan og skitser.
