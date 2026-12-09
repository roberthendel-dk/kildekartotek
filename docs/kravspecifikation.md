# Kildekartotek
## Kravspecifikation og udviklingsprompt v1.0

### 1. Rolle og opgave

Du er senior fullstack-udvikler, softwarearkitekt, UX-designer og specialist i intuitive digitale arbejdsredskaber.

Du skal udvikle en komplet, funktionel og responsiv webapp med navnet **Kildekartotek**.

Webappen er et professionelt kildekartotek til journalister og redaktioner. Den skal kombinere funktionaliteten fra en traditionel kontaktbog med et journalistisk researchværktøj, en casebank og et system til registrering af kildeanvendelse.

Webappen skal kunne fungere uden en traditionel database. Alle strukturerede data skal som udgangspunkt gemmes i en central Excel-fil i XLSX-format.

**Applikationsnavn:** Kildekartotek  
**Undertitel:** Dit journalistiske netværk  
**Udviklerangivelse:** Udviklet af RH  
**Version:** 1.0  
**Sprog:** Dansk

### 2. Overordnet formål

Webappen skal gøre det muligt for journalister at:

- Finde kontaktoplysninger på eksisterende kilder hurtigt.
- Opbygge et personligt eller fælles journalistisk netværk.
- Finde relevante eksperter og fagpersoner.
- Finde erfaringskilder og casepersoner.
- Registrere, hvad kilder tidligere har været anvendt til.
- Registrere kilders ekspertise, erfaringer og interesser.
- Finde alternative kilder til journalistiske historier.
- Registrere kontakter, interviews og publiceringer.
- Organisere kilder efter emner, geografi og organisationer.
- Importere eksisterende kontakter fra andre systemer.
- Eksportere kontakter til telefoner og kontaktprogrammer.
- Bevare journalistisk viden og historik over tid.
- Undersøge egen kildebrug.

### 3. Grundlæggende designprincipper

Webappen må ikke føles som et Excel-ark eller et tungt CRM-system.

Den skal være intuitiv, hurtig og overskuelig, selv om datamodellen bagved er omfattende.

Følgende principper skal gennemsyre hele løsningen:

- Simpel visning som standard.
- Avancerede funktioner efter behov.
- Så få klik som muligt.
- Ingen unødvendige obligatoriske felter.
- Ingen visning af tomme felter på almindelige kontaktkort.
- Hurtig adgang til navn, telefonnummer og e-mail.
- Hurtig oprettelse og redigering af kontakter.
- Gennemgående søgning.
- Genkendelig navigation.
- Samme data på tværs af alle visninger.
- Ingen dobbeltregistrering.
- Ingen dekorative elementer uden funktionelt formål.

Målsætningen er, at en journalist skal kunne finde kontaktoplysninger på en eksisterende kilde på under fem sekunder og oprette en ny kilde på under ti sekunder.

### 4. Visuel identitet og design

Design webappen med inspiration fra moderne Apple-programmer, professionelle kontaktprogrammer og gennemarbejdede SaaS-løsninger.

Designet skal fremstå som et professionelt produkt, ikke som en generisk AI-genereret administrationsside.

Anvend:

- Mørk marineblå venstremenu på desktop.
- Lys, neutral baggrund.
- Hvide eller diskret tonede indholdsflader.
- Blå som gennemgående accentfarve.
- Grøn til vellykkede handlinger.
- Orange til relevante advarsler.
- Rød til fejl og kritiske handlinger.
- Professionel sans-serif-typografi.
- Diskrete skygger.
- Afrundede hjørner.
- Ensartede ikoner, eksempelvis Lucide.
- God luft mellem elementerne.
- Tydeligt visuelt hierarki.
- Begrænset brug af badges.
- Begrænset brug af store dashboardbokse.
- Ingen unødvendige farvegradienter.

Understøt lys tilstand, mørk tilstand og automatisk tilpasning til operativsystemets indstillinger.

Profilbilleder skal være valgfrie. Hvis en kilde ikke har et profilbillede, vises vedkommendes initialer.

### 5. Navigation

På desktop anvendes en fast venstremenu, som kan minimeres.

#### Kartotek

- Overblik
- Alle kilder
- Casebank
- Organisationer
- Netværk

#### Mit arbejde

- Indbakke
- Favoritter
- Samlinger
- Historik
- Opfølgninger

#### System

- Statistik
- Vedligeholdelse
- Import og eksport
- Indstillinger
- Administration

Menupunkter, som brugeren ikke har adgang til, skal ikke vises.

På mobil anvendes en kompakt topmenu og en bundmenu med:

- Kilder
- Cases
- Ny
- Favoritter
- Mere

Søgefunktionen skal være let tilgængelig fra alle sider.

### 6. Overblik

Forsiden skal give et hurtigt og praktisk overblik.

Vis relevante oplysninger om:

- Samlet antal kilder.
- Antal cases.
- Antal organisationer.
- Kommende opfølgninger.
- Senest tilføjede kilder.
- Senest anvendte kilder.
- Senest viste kilder.
- Favoritter.
- Seneste aktivitet.
- Kontakter, der kræver verificering.
- Mulige dubletter.

Tilføj genveje til:

- Ny kilde.
- Ny case.
- Ny organisation.
- Registrér kontakt.
- Registrér kildeanvendelse.
- Importér kontakter.

Overblikket må ikke være overfyldt. Brugeren skal kunne vælge, hvilke moduler der vises.

### 7. Kildeoversigt

Kildeoversigten skal understøtte tre layoutformer:

1. Listevisning.
2. Kompakt tabelvisning.
3. Kontaktkortvisning.

På desktop skal det desuden være muligt at anvende en todelt visning med kildelisten til venstre og den valgte kildeprofil til højre.

Kildeoversigten skal kunne vise:

- Navn.
- Profilbillede eller initialer.
- Primær titel.
- Organisation.
- Kildetype.
- Kilderoller.
- Geografi.
- Emneord.
- Foretrukket telefonnummer.
- Foretrukken e-mail.
- Seneste kontakt.
- Seneste journalistiske anvendelse.
- Favoritstatus.

Brugeren skal kunne vælge synlige kolonner.

Understøt sortering efter navn, efternavn, organisation, titel, seneste kontakt, seneste anvendelse, oprettelsesdato og seneste opdatering.

Tilføj mulighed for at markere flere kilder og foretage massehandlinger.

### 8. Tre informationsniveauer

Dette er et centralt krav.

#### Niveau 1: Hurtigvisning

Fra søgeresultater og kildelister skal brugeren kunne åbne et kompakt kontaktkort uden at forlade oversigten.

Vis kun:

- Navn.
- Titel.
- Organisation.
- Primært telefonnummer.
- Primær e-mail.
- Kopieringsknapper.
- Mulighed for at ringe eller sende e-mail.

#### Niveau 2: Simpel kontaktvisning

Alle kildeprofiler skal som standard åbne i simpel visning.

Dette gælder også, hvis brugeren tidligere har åbnet en anden kontakt i avanceret visning.

Den simple visning skal fungere som en almindelig, overskuelig kontaktbog.

Vis:

- Profilbillede eller initialer.
- Fulde navn.
- Primær titel.
- Primær organisation.
- Foretrukket telefonnummer.
- Foretrukken e-mail.
- Eventuelle relevante kontaktbetingelser.
- Favoritmarkering.

Tilføj handlinger til:

- Ring.
- Send SMS.
- Send e-mail.
- Kopiér telefonnummer.
- Kopiér e-mail.
- Kopiér navn.
- Kopiér navn og titel.
- Eksportér kontaktfil.
- Redigér kontaktoplysninger.

Hvis kilden har flere telefonnumre eller e-mailadresser, vises en diskret funktion med teksten »Vis alle kontaktoplysninger«.

Avancerede journalistiske oplysninger, statistikker, historikker og relationer må ikke fylde i standardvisningen.

#### Niveau 3: Avanceret kildevisning

På den enkelte kontakt skal der være en tydelig omskifter:

**Simpel | Avanceret**

Ved valg af avanceret visning får brugeren adgang til den fulde kildeprofil.

Opdel den avancerede profil i faner:

- Overblik
- Journalistisk profil
- Anvendelse
- Kontaktlog
- Cases
- Relationer
- Noter
- Dokumentation
- Historik

På mobil skal avancerede oplysninger kunne vises som kompakte sektioner, der kan foldes ud og ind.

Simpel og avanceret visning skal anvende de samme data. Der må ikke oprettes separate kontaktprofiler.

### 9. Stamoplysninger om kilder

Hver kilde skal have et automatisk genereret, permanent og unikt ID.

Understøt følgende felter:

- Fornavn.
- Mellemnavn eller flere mellemnavne.
- Efternavn.
- Kaldenavn.
- Tidligere navn.
- Alternativ stavemåde.
- Automatisk genereret visningsnavn.
- Brugerdefineret visningsnavn.
- Profilbillede.
- Primær titel.
- Organisation.
- Afdeling.
- Geografisk tilknytning.
- By.
- Kommune.
- Region.
- Land.
- Sprog.
- Kildetyper.
- Kilderoller.
- Personlig eller fælles synlighed.
- Favoritstatus.
- Aktiv eller arkiveret status.

Der skal være korrekt understøttelse af danske specialtegn, flere mellemnavne, sammensatte efternavne og navne med bindestreger.

Systemet skal kunne håndtere personer, hvor kun en del af navnet er kendt.

Ved import af et samlet navnefelt skal systemet foreslå en opdeling, som brugeren kan korrigere.

### 10. Flere kontaktoplysninger

En kilde skal kunne have et ubegrænset antal telefonnumre, e-mailadresser, adresser, hjemmesider og profiler på sociale medier.

Kontaktoplysninger må ikke begrænses til faste kolonner som Telefon 1 og Telefon 2.

#### Telefonnumre

Hvert telefonnummer skal have:

- Telefonnummer.
- Landekode.
- Tilknytning: arbejde, privat eller andet.
- Type: mobil, fastnet, omstilling eller andet.
- Brugerdefineret betegnelse.
- Primært eller foretrukket nummer.
- SMS muligt: ja, nej eller ukendt.
- Status.
- Seneste verificeringsdato.
- Kildehenvisning.
- Eventuel bemærkning.
- Synlighed.
- Tilladelse til almindelig kontakteksport.

Eksempler:

- Arbejdsmobil.
- Privatmobil.
- Arbejdsfastnet.
- Privatfastnet.
- Direkte nummer.
- Omstilling.
- Pressetelefon.

#### E-mailadresser

Hver e-mailadresse skal have:

- E-mailadresse.
- Tilknytning.
- Brugerdefineret betegnelse.
- Primær status.
- Verificeringsdato.
- Status.
- Synlighed.
- Eventuelle bemærkninger.

#### Øvrige kontaktoplysninger

Understøt:

- Hjemmesider.
- LinkedIn.
- Facebook.
- Instagram.
- X.
- Bluesky.
- Threads.
- Mastodon.
- TikTok.
- Signal.
- WhatsApp.
- Andre kontaktkanaler.
- Arbejdsadresser.
- Private adresser, hvor det er nødvendigt og forsvarligt.

Brugeren skal kunne tilføje egne kontaktkategorier.

Telefonnumre skal kunne findes ved søgning med og uden landekode, mellemrum og bindestreger.

Telefonnumre skal gemmes som tekst i Excel, så formatering og eventuelle indledende nuller bevares.

### 11. Titler og organisatoriske tilknytninger

En kilde skal kunne have flere samtidige og tidligere titler, arbejdspladser og organisatoriske tilknytninger.

Hver tilknytning skal indeholde:

- Titel.
- Organisation.
- Afdeling.
- Funktion.
- Startdato.
- Slutdato.
- Nuværende eller tidligere.
- Primær titel.
- Dokumentation.
- Seneste verificering.

Tidligere titler og arbejdspladser skal bevares og være søgbare.

### 12. Kildetyper og kilderoller

Systemet skal skelne mellem kildetype og journalistisk kilderolle.

#### Kildetyper

Eksempelvis:

- Politiker.
- Forsker.
- Ekspert.
- Embedsmand.
- Offentligt ansat.
- Fagperson.
- Borger.
- Erhvervsdrivende.
- Virksomhedsleder.
- Pressekontakt.
- Foreningsperson.
- Kulturperson.
- Kunstner.
- Idrætsudøver.
- Fagforeningsrepræsentant.
- Aktivist.
- Journalist.
- Øvrige.

#### Journalistiske kilderoller

- Ekspertkilde.
- Erfaringskilde.
- Partskilde.
- Caseperson.
- Øjenvidne.
- Baggrundskilde.
- Beslutningstager.

En person skal kunne have flere typer og roller.

Kilderollen skal desuden kunne registreres for den enkelte journalistiske historie, fordi en kilde kan have forskellige roller i forskellige sammenhænge.

Administrator skal kunne oprette, redigere og deaktivere kategorier.

### 13. Dynamiske kildefelter

Vis relevante supplerende felter afhængigt af valgte kildetyper.

#### Politikere

- Parti.
- Partiforkortelse.
- Tidligere partitilhørsforhold.
- Politisk niveau.
- Valgperiode.
- Politiske poster.
- Udvalg.
- Mærkesager.
- Ordførerskaber.

#### Eksperter og forskere

- Ekspertise.
- Forskningsområder.
- Specialer.
- Uddannelse.
- Akademiske titler.
- Publikationer.
- Forskningsprofil.
- ORCID eller tilsvarende.
- Formidlingssprog.
- Faglige begrænsninger.

#### Erfaringskilder og casepersoner

- Personlige erfaringer.
- Relevant problemstilling.
- Baggrund.
- Relevante livsomstændigheder.
- Mulige journalistiske vinkler.
- Tidligere medvirken.
- Ønske om genkontakt.
- Tidligere aftaler om medvirken.
- Tidligere aftaler om fotografering og video.
- Aktualitet.
- Særlige kontaktbetingelser.

Registrér kun oplysninger, der er journalistisk relevante og nødvendige.

#### Pressekontakter

- Ansvarsområder.
- Presseberedskab.
- Åbningstider.
- Alternative pressekontakter.

#### Erhvervskilder

- Virksomhed.
- Branche.
- CVR-nummer.
- Ejerforhold.
- Bestyrelsesposter.

#### Foreningskilder

- Forening.
- Funktion.
- Ansvarsområde.
- Geografisk dækningsområde.

Administrator skal kunne oprette egne felter og knytte dem til bestemte kildetyper.

### 14. Journalistisk kildeprofil

Dette er en af webappens vigtigste funktioner.

Hver kilde skal kunne have selvstændige fritekstfelter til:

- Ekspertise.
- Faglig viden.
- Personlige erfaringer.
- Relevant baggrund.
- Tidligere journalistisk anvendelse.
- Mulig fremtidig anvendelse.
- Interesser.
- Bindinger.
- Faglige begrænsninger.
- Formidlingsevne.
- Kontaktoplevelser.
- Journalistiske noter.
- Anbefalinger af andre kilder.

Tilføj desuden strukturerede, søgbare emneord.

Eksempel:

**Ekspertise:** Kommunaløkonomi, budgetforhandlinger og kommunale besparelser.

**Tidligere anvendelse:** Interviewet om de økonomiske konsekvenser af skolelukninger.

**Mulig fremtidig anvendelse:** Budgetforlig, kommunale prioriteringer og velfærdsøkonomi.

**Emneord:** Kommunalpolitik, skolelukninger, økonomi og budgetter.

Registreringerne skal gøre det muligt at finde relevante kilder, selv om journalisten ikke kan huske deres navne.

Undgå generelle troværdighedsscorer. Registrér i stedet konkrete, relevante og begrundede erfaringer.

Skeln tydeligt mellem verificerede fakta, kildens egne oplysninger og journalistens observationer.

### 15. Registrering af journalistisk kildeanvendelse

En kilde skal kunne have et ubegrænset antal anvendelsesregistreringer.

Hver registrering skal indeholde:

- Dato.
- Historiens emne.
- Arbejdstitel eller rubrik.
- Journalistisk vinkel.
- Kildens rolle.
- Hvad kilden konkret bidrog med.
- Interviewform.
- Ansvarlig journalist.
- Medie eller redaktion.
- Link til artikel.
- Publiceringsdato.
- Status.
- Relevante noter.

Understøt statusser som:

- Overvejet som kilde.
- Kontaktet.
- Interviewet.
- Bidraget med baggrund.
- Medvirket i offentliggjort historie.
- Ikke anvendt.

Det skal være muligt at registrere en kildeanvendelse direkte fra kontaktkortet uden at udfylde alle felter.

Når en anvendelse registreres, kan systemet foreslå nye emneord. Brugeren skal selv godkende forslagene.

### 16. Kontaktlog

Registrér kontakt med kilder i en selvstændig tidslinje.

Kontaktloggen skal understøtte:

- Telefonopkald.
- SMS.
- E-mail.
- Fysisk møde.
- Videomøde.
- Interview.
- Baggrundssamtale.
- Ubesvaret henvendelse.
- Anden kontakt.

Hver kontaktregistrering skal indeholde dato, tidspunkt, kontaktform, emne, referat, resultat, ansvarlig journalist og eventuel opfølgningsdato.

Aftaler om anonymitet, citater, baggrund og anden brug af oplysninger skal knyttes til den konkrete journalistiske sammenhæng.

Tidligere aftaler må ikke automatisk opfattes som gældende for fremtidige historier.

### 17. Casebank

Casebanken skal være et selvstændigt modul.

Formålet er at gøre det lettere at finde mennesker med personlige erfaringer, som kan illustrere journalistiske problemstillinger.

En case er ikke nødvendigvis identisk med en person. Flere personer skal kunne knyttes til én case, og samme person skal kunne indgå i flere cases.

Hver case skal indeholde:

- Unikt case-ID.
- Arbejdstitel.
- Kort beskrivelse.
- Journalistisk problemstilling.
- Personlige erfaringer.
- Mulige vinkler.
- Tilknyttede kilder.
- Emneord.
- Stofområde.
- Geografi.
- Oprindelse.
- Dokumentation.
- Aktualitet.
- Ansvarlig journalist.
- Oprettelsesdato.
- Seneste kontakt.
- Seneste opdatering.
- Tidligere publiceringer.
- Næste opfølgning.
- Status.

Understøt statusser som:

- Mulig case.
- Ikke kontaktet.
- Kontakt forsøgt.
- Kontakt etableret.
- Kræver opfølgning.
- Relevant nu.
- Tidligere anvendt.
- Afventer.
- Ikke længere aktuel.
- Arkiveret.

Eksempler på cases:

- Forældre til børn på en lukningstruet skole.
- Pendlere med gentagne togforsinkelser.
- Erfaringer fra plejefamilier.
- Pårørende til plejehjemsbeboere.
- Selvstændige i mindre handelsbyer.

Casebanken skal kunne søges og filtreres uafhængigt af det almindelige kildekartotek.

### 18. Organisationer

Organisationer skal kunne oprettes uafhængigt af enkeltpersoner.

Understøt blandt andet kommuner, virksomheder, myndigheder, universiteter, institutioner, foreninger, politiske partier og fagforeninger.

Registrér:

- Organisationsnavn.
- Alternative navne.
- Organisationstype.
- CVR-nummer.
- Adresse.
- Geografisk område.
- Hjemmeside.
- Hovednummer.
- Pressetelefon.
- E-mailadresser.
- Afdelinger.
- Åbningstider.
- Presseberedskab.
- Tilknyttede kilder.
- Tidligere tilknyttede kilder.
- Links til presserum.
- Links til dagsordener og referater.
- Journalistiske noter.
- Emneord.
- Dokumentation.

Ved åbning af en organisation skal brugeren kunne se alle tilknyttede kontaktpersoner.

Understøt over- og underorganisationer, eksempelvis en kommune og dens institutioner.

### 19. Relationer og netværk

Det skal være muligt at registrere dokumenterede relationer mellem:

- Personer.
- Organisationer.
- Cases.

Relationstyper kan eksempelvis være:

- Ansat hos.
- Tidligere ansat hos.
- Medlem af.
- Formand for.
- Bestyrelsesmedlem i.
- Anbefalet af.
- Pressemedarbejder for.
- Kontaktperson for.
- Tilknyttet case.

Hver relation skal kunne have en beskrivelse, periode, kildehenvisning og verificeringsstatus.

Vis relationerne både som en almindelig liste og som en interaktiv netværksgraf.

Systemet må ikke automatisk udlede udokumenterede personlige eller organisatoriske forbindelser.

### 20. Emneord, stofområder og samlinger

Understøt tre organisatoriske niveauer.

**Stofområder:** Overordnede journalistiske kategorier såsom politik, kultur, kriminalitet, erhverv, sundhed, transport og uddannelse.

**Emneord:** Specifikke søgeord såsom skolelukninger, kommunaløkonomi og plejefamilier.

**Samlinger:** Brugeroprettede grupper af kilder, organisationer og cases.

En kilde skal kunne indgå i flere samlinger og have flere emneord.

Brugeren skal kunne oprette egne emneord, sammenflette ensartede emneord og tilføje emneord til flere kilder samtidig.

Understøt også dynamiske samlinger baseret på gemte søgekriterier.

### 21. Søgning

Søgefunktionen er webappens vigtigste funktion.

Den skal være global og søge på tværs af alle oplysninger, som brugeren har adgang til.

Søg i:

- Navne.
- Mellemnavne.
- Kaldenavne.
- Tidligere navne.
- Telefonnumre.
- E-mailadresser.
- Titler.
- Tidligere titler.
- Organisationer.
- Geografi.
- Kildetyper.
- Kilderoller.
- Ekspertise.
- Personlige erfaringer.
- Tidligere anvendelse.
- Emneord.
- Noter.
- Cases.
- Artikler.

Understøt:

- Delvise søgeord.
- Stavefejl.
- Synonymer.
- Forkortelser.
- Danske specialtegn.
- Flere samtidige søgeord.
- Normalisering af telefonnumre.
- Søgning på alternative navne.

Søgeresultater skal vise, hvorfor en kilde matcher søgningen.

Hvis brugeren søger efter »skolelukninger«, skal resultatet eksempelvis kunne vise en ekspert i skoleøkonomi, en forælder med personlig erfaring og en politiker, der tidligere har udtalt sig om emnet.

Søgningen skal som udgangspunkt fungere uden en betalt AI-tjeneste.

### 22. Filtrering

Understøt kombinerbare filtre for:

- Kildetype.
- Kilderolle.
- Stofområde.
- Emneord.
- Kommune.
- Region.
- Land.
- Organisation.
- Titel.
- Sprog.
- Favoritter.
- Kontaktstatus.
- Verificeringsstatus.
- Tidligere anvendelse.
- Seneste kontakt.
- Seneste opdatering.
- Cases.
- Synlighed.
- Ansvarlig journalist.
- Arkiveringsstatus.
- Kilder, der ønsker genkontakt.
- Kilder med telefonnummer.
- Kilder med e-mail.
- Kilder, der endnu ikke har medvirket i en historie.

Understøt gemte søgninger og hurtig nulstilling af filtre.

### 23. Find lignende kilder

På kildeprofiler skal der være en funktion med navnet »Find lignende kilder«.

Funktionen skal sammenligne:

- Ekspertise.
- Erfaringer.
- Emneord.
- Stofområder.
- Kilderoller.
- Geografi.
- Organisationer.
- Tidligere anvendelse.

Forslagene skal begrundes med konkrete match.

Tilføj en funktion til at finde alternative relevante kilder, der ikke har været anvendt for nylig.

### 24. Indbakke og potentielle kilder

Indbakken skal være et sted, hvor journalisten hurtigt kan gemme oplysninger til senere bearbejdning.

Understøt registrering af:

- Læsertip.
- Potentielle kilder.
- Interessante personer.
- Kontaktoplysninger fra hjemmesider.
- E-mailsignaturer.
- Henvisninger fra andre kilder.
- Links til opslag og artikler.
- Mulige cases.

En registrering skal senere kunne konverteres til en kilde, organisation eller case.

Tilføj en enkel funktion til kildeefterlysninger, hvor journalisten beskriver, hvilken type kilde der mangler til en historie.

### 25. Importfunktion

Import skal være en central funktion allerede i version 1.0.

Understøt:

- Outlook CSV.
- Apple Kontakter vCard.
- iCloud vCard.
- Google Kontakter CSV.
- Google Kontakter vCard.
- Excel XLSX.
- Generiske CSV-filer.
- VCF-filer med én eller flere kontakter.
- Kopierede tabeller.
- Kopierede e-mailsignaturer.
- Kopieret kontakttekst.

Importen skal håndtere forskellige sprog, tegnsæt, separatorer og kolonnenavne.

Bevar mellemnavne, alternative navne, flere telefonnumre, e-mailadresser, titler, organisationer og kontaktkategorier, når oplysningerne findes i importfilen.

#### Importguide

Importen skal gennemføres i følgende trin:

1. Vælg fil.
2. Identificér filformat.
3. Vis eksempler på indholdet.
4. Foreslå automatisk feltmatch.
5. Giv mulighed for manuelt feltmatch.
6. Kontrollér datakvalitet.
7. Identificér mulige dubletter.
8. Vis konsekvenserne af importen.
9. Giv mulighed for massetildeling af kategorier.
10. Opret sikkerhedskopi.
11. Gennemfør import.
12. Vis resultat.

Det skal være muligt at gemme importprofiler, så samme type kontaktfil kan importeres igen uden nyt manuelt feltmatch.

#### Massetildeling

Ved import skal brugeren kunne tildele alle eller udvalgte kontakter:

- Kildetype.
- Kilderolle.
- Emneord.
- Organisation.
- Kommune.
- Stofområde.
- Samling.
- Ansvarlig journalist.
- Synlighed.

Systemet må ikke automatisk overskrive eksisterende journalistiske noter, historikker, cases eller ekspertise.

Registrér importhistorik og understøt sikker fortrydelse af en import uden at overskrive urelaterede efterfølgende ændringer.

### 26. Dubletkontrol og sammenfletning

Dubletkontrol skal anvendes ved import og manuel oprettelse.

Sammenlign:

- Normaliserede telefonnumre.
- E-mailadresser.
- Fulde navne.
- Navne uden mellemnavne.
- Alternative stavemåder.
- Organisationer.
- Titler.

Vis mulige dubletter og forklar, hvorfor systemet vurderer dem som dubletter.

Ved sammenfletning skal brugeren kunne sammenligne felter side om side og vælge, hvilke oplysninger der bevares.

Flere forskellige telefonnumre og e-mailadresser skal kunne bevares.

Tilknyttede cases, kontakter, noter, relationer, samlinger og anvendelsesregistreringer skal flyttes korrekt til den bevarede profil.

Sammenfletning må ikke ske automatisk alene på baggrund af navnelighed.

### 27. Eksport

Understøt eksport af:

- En enkelt kilde.
- Flere markerede kilder.
- Favoritter.
- Samlinger.
- Filtrerede søgeresultater.
- Organisationers kontaktpersoner.
- Hele kartoteket inden for brugerens rettigheder.

Understøt følgende formater:

- vCard (.vcf).
- Outlook CSV.
- Google CSV.
- Generisk CSV.
- Excel (.xlsx).
- PDF.
- Printvenlig kontaktliste.
- JSON til teknisk datamigrering.

#### vCard-eksport

Dette er en central funktion.

Webappen skal generere rigtige, downloadbare VCF-filer, der kan importeres i almindelige kontaktprogrammer.

Understøt vCard 3.0 som kompatibilitetsformat og eventuelt vCard 4.0 som alternativ.

Bevar så vidt muligt:

- Fornavn.
- Mellemnavne.
- Efternavn.
- Visningsnavn.
- Titel.
- Organisation.
- Afdeling.
- Flere telefonnumre.
- Telefonnummerets type og tilknytning.
- Flere e-mailadresser.
- Hjemmeside.
- Adresse.
- Eventuelt profilbillede.

Brugeren skal kunne vælge, hvilke oplysninger eksporten indeholder.

Private kontaktoplysninger og journalistiske noter må ikke medtages som standard.

Kontrollér kompatibilitet med Apple Kontakter, iPhone, Outlook og Google Kontakter. Vær opmærksom på, at kontaktprogrammer ikke nødvendigvis fortolker alle vCard-egenskaber ens.

### 28. Journalistiske kopieringsfunktioner

Tilføj hurtige kopieringsknapper til:

- Fulde navn.
- Efternavn.
- Navn og titel.
- Navn og organisation.
- Navn og partitilhørsforhold.
- Navn, titel og partitilhørsforhold.
- Telefonnummer.
- E-mailadresse.
- Samlede kontaktoplysninger.

Eksempel:

- Fornavn Mellemnavn Efternavn.
- Fornavn Mellemnavn Efternavn (RV).
- Byrådsmedlem Fornavn Mellemnavn Efternavn (RV).

Formater skal genereres ud fra de registrerede oplysninger og kunne tilpasses under indstillinger.

### 29. Opfølgninger

Brugeren skal kunne oprette opfølgningsopgaver knyttet til kilder, organisationer og cases.

Hver opfølgning skal have:

- Titel.
- Beskrivelse.
- Dato.
- Eventuelt tidspunkt.
- Ansvarlig journalist.
- Prioritet.
- Status.
- Tilknyttet profil eller case.

Vis kommende og overskredne opfølgninger.

Tilføj mulighed for at markere opfølgninger som afsluttede, udsætte dem eller eksportere dem som kalenderaftaler i ICS-format.

### 30. Statistik og kildebredde

Statistikken skal hjælpe journalisten med at forstå sin kildebrug.

Understøt opgørelser over:

- Antal kilder.
- Nye kilder over tid.
- Antal kontakter.
- Antal interviews.
- Antal anvendte kilder.
- Antal unikke anvendte kilder.
- Hyppigst anvendte kilder.
- Fordeling på kilderoller.
- Fordeling på kildetyper.
- Geografisk fordeling.
- Fordeling på organisationer.
- Fordeling på stofområder.
- Kilder, der sjældent anvendes.
- Antal cases.
- Anvendte cases.
- Kilder, der ikke er kontaktet længe.

Giv mulighed for filtrering efter periode, journalist, redaktion og stofområde.

Skeln klart mellem kontaktede, interviewede og publicerede kilder.

Vis statistikken med enkle diagrammer og tabeller.

### 31. Vedligeholdelse

Opret et modul til vedligeholdelse af kartoteket.

Vis blandt andet:

- Mulige dubletter.
- Manglende kontaktoplysninger.
- Ikke verificerede kontaktoplysninger.
- Muligvis forældede titler.
- Forældede telefonnumre.
- Forældede e-mailadresser.
- Cases, der kræver genkontrol.
- Kilder, der ikke er opdateret længe.
- Ubrugte eller overlappende emneord.
- Ugyldige eller brudte relationer.

Brugeren skal kunne markere oplysninger som verificerede.

Systemet skal kunne foreslå opdateringer, men må ikke automatisk ændre faktuelle kildeoplysninger uden godkendelse.

### 32. Arkivering, papirkurv og historik

Understøt arkivering af inaktive kilder.

Arkiverede kilder skal som standard ikke vises i almindelige søgeresultater, men skal kunne findes via filtre.

Implementér:

- Ændringshistorik.
- Oprettelsesdato.
- Seneste ændringsdato.
- Oprettet af.
- Senest ændret af.
- Importhistorik.
- Papirkurv.
- Gendannelse.
- Permanent sletning.
- Kontrolleret gendannelse af tidligere oplysninger.

Historik og sikkerhedskopier skal respektere adgangskontrol og fastlagte slettefrister.

### 33. Excel som database

Excel-filen skal fungere som den centrale strukturerede datakilde.

Anvend én projektmappe med navnet:

`kildekartotek.xlsx`

Opdel data i logiske, relaterede ark.

Foreslået arkstruktur:

| Ark | Indhold |
|---|---|
| Kilder | Personers stamoplysninger |
| Navnealiaser | Alternative og tidligere navne |
| Kontaktoplysninger | Telefonnumre, e-mails og kontaktkanaler |
| Organisationer | Organisationers stamoplysninger |
| Organisationstilknytninger | Titler, funktioner og perioder |
| Kildetyper | Definitioner af kildetyper |
| KildeTypeRelationer | Kildernes typer |
| Kilderoller | Definitioner af roller |
| KildeRolleRelationer | Kildernes roller |
| JournalistiskeProfiler | Ekspertise, erfaringer og anvendelighed |
| Emneord | Emneordsregister |
| Kildeemner | Relationer mellem kilder og emneord |
| Stofområder | Journalistiske stofområder |
| Kontakthistorik | Registrerede henvendelser |
| Kildeanvendelse | Journalistiske anvendelsesregistreringer |
| Artikler | Artikler og publiceringer |
| Cases | Casebank |
| Casekilder | Relationer mellem cases og kilder |
| Caseemner | Cases og emneord |
| Relationer | Kildenetværk |
| Samlinger | Brugeroprettede samlinger |
| Samlingsmedlemmer | Indhold i samlinger |
| Favoritter | Personlige favoritter |
| Noter | Journalistiske noter |
| Dokumentation | Dokument- og kildehenvisninger |
| Indbakke | Potentielle kilder og tip |
| Kildeefterlysninger | Efterspurgte kilder |
| Opfølgninger | Opfølgningsopgaver |
| Brugerfelter | Brugerdefinerede felter |
| Brugerfeltværdier | Værdier i egne felter |
| Brugere | Brugeridentifikation og roller |
| GemteSøgninger | Brugerens søgekriterier |
| Importprofiler | Gemte feltmatch |
| Importhistorik | Importregistreringer |
| Ændringslog | Ændringshistorik |
| Indstillinger | Systemkonfiguration |
| Metadata | Filversion og databaseskema |

Den endelige arkstruktur må gerne normaliseres yderligere, hvis det giver en mere robust løsning.

Anvend permanente unikke ID'er til relationer. Brug ikke rækkenumre, navne eller telefonnumre som primærnøgler.

Excel-filen skal kunne åbnes i almindelig Excel, men manuel redigering uden for webappen skal håndteres med tydelig validering og konfliktkontrol.

### 34. Lagringsmuligheder

Design et abstrakt datalag, så lagringsmetoden kan ændres uden at ombygge brugerfladen.

Understøt følgende muligheder, hvor hostingmiljøet tillader det:

#### A. Lokal Excel-fil

Brugeren kan vælge en eksisterende XLSX-fil eller oprette en ny.

Understøt direkte læsning og lagring i den valgte fil via File System Access API i browsere, der understøtter det.

Genbrug senest valgte fil, hvor browserens tilladelser tillader det.

Tilbyd manuel upload og download som fallback.

#### B. Dropbox

Integrér Dropbox via officielle API'er og OAuth.

Understøt læsning, lagring, revisionskontrol og synkronisering af den centrale Excel-fil.

Adgangstokens og hemmeligheder skal håndteres sikkert.

#### C. Centralt webhotel

Understøt en serverbaseret løsning, eksempelvis med PHP, hvis hostingmiljøet egner sig til det.

Excel-filen skal ligge uden for den offentligt tilgængelige webmappe.

Backend skal håndtere læsning, validering, adgangskontrol, fillåsning, skriveoperationer og backup.

#### D. OneDrive eller SharePoint

Forbered et datalager baseret på officielle Microsoft Graph-integrationer, hvis relevante kontotyper og tilladelser understøtter det.

#### Fælles krav

- Ingen hardcodede API-nøgler.
- Ingen offentligt tilgængelige Excel-filer.
- Ingen skjulte afhængigheder af betalingstjenester.
- Tydelig fejlmelding ved manglende forbindelse.
- Vis seneste vellykkede synkronisering.
- Automatisk lagring ved vellykkede ændringer.
- Kontrol for eksterne ændringer.
- Versionskontrol.
- Håndtering af samtidige skriveoperationer.
- Ingen tavs overskrivning.
- Kontrol af filens integritet.
- Migrering mellem skemaversioner.

Excel-filen er den autoritative datakilde. Eventuel cache må ikke udvikle sig til en skjult, separat database.

### 35. Lagringsstatus

Vis altid en diskret statusindikator for dataforbindelsen.

Mulige statusser:

- Excel tilknyttet.
- Alle ændringer gemt.
- Gemmer.
- Ændringer afventer.
- Offline.
- Synkroniserer.
- Adgang mangler.
- Konflikt registreret.
- Lagring mislykkedes.

Ved fejl skal brugeren kunne se, hvilke ændringer der eventuelt ikke er gemt.

Tillad kun arbejde offline, hvis data og ikke-gemte ændringer kan håndteres forsvarligt. Følsomme kildeoplysninger må ikke automatisk gemmes ukrypteret i browserens permanente lager.

### 36. Brugere og adgangskontrol

Webappen skal kunne bruges både personligt og af en mindre redaktion.

Understøt rollerne:

**Superadministrator**

- Administrerer systemet.
- Administrerer brugere og rettigheder.
- Konfigurerer lagring.
- Administrerer stamdata.
- Administrerer backup og migrering.

**Journalist**

- Opretter og redigerer kilder.
- Opretter cases.
- Registrerer anvendelse.
- Administrerer egne noter, samlinger og favoritter.
- Importerer og eksporterer efter tildelte rettigheder.

**Læsebruger**

- Søger og læser tilladte oplysninger.
- Kan eventuelt eksportere almindelige kontaktoplysninger.

Understøt personlig og fælles synlighed.

Hvis flere brugere har adgang, skal adgangskontrollen håndhæves på serveren. Det er ikke tilstrækkeligt at skjule oplysninger i brugerfladen.

Hvis private noter ikke kan beskyttes forsvarligt i en fælles Excel-fil, skal de placeres i et særskilt beskyttet datalager eller en særskilt adgangsbegrænset projektmappe.

Forbered integration med en sikker loginløsning, eksempelvis SSO via en eksisterende identitetsudbyder.

### 37. Sikkerhed og journalistisk kildebeskyttelse

Sikkerhed er et ufravigeligt krav.

Implementér:

- HTTPS.
- Sikker autentifikation.
- Serverbaseret adgangskontrol ved fælles brug.
- Beskyttelse mod uautoriseret eksport.
- Beskyttelse mod CSRF og XSS.
- Validering af importerede filer.
- Beskyttelse mod CSV- og formelinjektion.
- Sikker håndtering af hemmeligheder og adgangstokens.
- Ændringslog og relevante eksportlogs.
- Automatiske sikkerhedskopier.
- Kontrollerede slettefunktioner.
- Dataminimering.
- Konfigurerbare slettefrister.
- Ingen tredjepartstracking.
- Ingen unødvendig ekstern behandling af kildeoplysninger.
- Ingen automatisk overførsel af kontaktdata til AI-tjenester.

Logs må ikke unødigt indeholde fortrolige kontaktoplysninger.

Fortrolige og anonyme kilders identitet må ikke registreres i et almindeligt fælles Excel-baseret kartotek. Den type kildebeskyttelse kræver en særskilt sikkerhedsløsning og risikovurdering.

Tilføj en tydelig advarsel ved registrering af særligt følsomme oplysninger.

Indsæt følgende på relevante sider:

`<meta name="robots" content="noindex, nofollow, noarchive">`

Tilføj relevante HTTP-headere til beskyttelse mod indeksering og uhensigtsmæssig caching.

Noindex må aldrig betragtes som adgangsbeskyttelse.

### 38. Backup og versionsstyring

Implementér automatisk backup af Excel-filen.

Opret backup før:

- Masseimport.
- Sammenfletning af kilder.
- Større masseændringer.
- Skemamigrering.
- Gendannelse.

Brugeren skal kunne:

- Se tilgængelige sikkerhedskopier.
- Downloade en sikkerhedskopi.
- Kontrollere tidspunkt og version.
- Gendanne data.
- Konfigurere backupfrekvens.
- Konfigurere opbevaringsperiode.

Sikkerhedskopier skal beskyttes på samme niveau som de originale data.

### 39. Mobilversion og PWA

Webappen skal være fuldt responsiv og optimeret til iPhone, Android, tablet og desktop.

Mobilversionen må ikke blot være en nedskaleret desktopside.

Prioritér:

- Store trykflader.
- Enkel navigation.
- Hurtig søgning.
- Kompakt kildeoversigt.
- Simpelt kontaktkort som standard.
- Omskifter til avanceret visning på den enkelte kontakt.
- Klikbare telefonnumre.
- Klikbare e-mailadresser.
- Klik for SMS.
- Hurtig kopiering.
- vCard-eksport.
- Hurtig kildeoprettelse.
- Kontaktregistrering på farten.
- Sektioner, der kan foldes ud og ind.
- Filtre i en separat mobilvenlig menu.

Forbered webappen som en PWA med:

- Web app-manifest.
- App-ikon.
- Favicon.
- Installation på hjemmeskærmen.
- Service worker til forsvarlig caching af applikationens statiske filer.

Undgå ukontrolleret offline-caching af kildeoplysninger.

### 40. Desktopversion

Desktopversionen skal udnytte den større skærm effektivt.

Understøt:

- Fast venstremenu.
- Global søgning.
- Todelt kildeoversigt.
- Kompakte tabeller.
- Sidepaneler.
- Hurtigvisning.
- Tastaturbetjening.
- Massehandlinger.
- Resizable paneler, hvor det er hensigtsmæssigt.

Tilføj tastaturgenveje, eksempelvis:

- Cmd/Ctrl + K: Global søgning.
- Escape: Luk panel eller dialog.
- Pil op/ned: Navigér i søgeresultater.

Andre genveje må ikke kollidere unødigt med browserens eller operativsystemets standardgenveje.

Tilføj en oversigt over alle tilgængelige tastaturgenveje.

### 41. Hurtig oprettelse

Funktionen »Ny kilde« skal åbne en kompakt dialog eller et sidepanel.

Vis som standard kun:

- Fornavn.
- Mellemnavn.
- Efternavn.
- Titel.
- Organisation.
- Telefonnummer.
- E-mail.
- Kildetype.

Tilføj mulighed for at:

- Tilføje flere telefonnumre.
- Tilføje flere e-mails.
- Indsætte en e-mailsignatur.
- Oprette fra kopieret tekst.
- Tilføje et emneord.
- Åbne avancerede felter.
- Gemme og oprette næste kilde.

Kun et identificerende navn eller en midlertidig betegnelse skal være nødvendigt ved hurtig oprettelse.

Undgå at tvinge brugeren til at udfylde ukendte oplysninger.

### 42. Personlige indstillinger

Brugeren skal kunne tilpasse:

- Lys eller mørk tilstand.
- Standardlayout for kildelister.
- Synlige kolonner.
- Sortering.
- Kompakt eller almindelig visning.
- Dashboardmoduler.
- Standardfiltre.
- Favoritsamlinger.
- Kopieringsformater.
- Eksportindstillinger.
- Foretrukne stofområder.
- Geografiske standardfiltre.

Den simple kontaktvisning skal dog fortsat være udgangspunktet ved åbning af den enkelte kilde.

### 43. Tilgængelighed

Webappen skal følge relevante tilgængelighedsprincipper.

Understøt:

- Tastaturnavigation.
- Synlige fokusmarkeringer.
- Tilstrækkelig kontrast.
- Semantisk HTML.
- Skærmlæsevenlige felter og knapper.
- Tydelige fejlbeskeder.
- Korrekt label-tilknytning.
- Responsivt layout ved tekstforstørrelse.
- Statusmarkeringer, der ikke alene afhænger af farver.

### 44. Teknisk arkitektur

Vælg en robust, vedligeholdelsesvenlig teknisk løsning.

Anvend åbne standarder og gennemprøvede biblioteker.

Mulige komponenter:

- HTML5.
- CSS.
- JavaScript eller TypeScript.
- SheetJS eller andet egnet XLSX-bibliotek.
- Lucide Icons.
- Fuse.js eller tilsvarende til fleksibel søgning.
- Papa Parse eller tilsvarende til CSV-import.
- Et egnet vCard-bibliotek.
- Chart.js eller tilsvarende til statistik.
- PHP eller anden egnet backend til central fillagring.

Vurder bibliotekernes licenser og kompatibilitet.

Foretræk en enkel teknisk struktur uden unødvendigt tunge frameworks.

En standalone HTML-version kan anvendes til lokal enkeltbrugerbrug, hvor det er teknisk forsvarligt.

Central lagring, fælles adgang, private noter og sikker autentifikation kræver en passende backend. Løsningen må derfor ikke tvinges ind i én HTML-fil, hvis det underminerer sikkerhed eller dataintegritet.

Hold følgende funktioner adskilt:

- Brugerflade.
- Datamodel.
- Excel-integration.
- Lagringsadaptere.
- Søgemotor.
- Import og eksport.
- Adgangskontrol.
- Validering.
- Backup.
- Statistik.

Undgå at gøre løsningen afhængig af betalte AI-API'er.

### 45. Ydeevne

Webappen skal være hurtig ved almindelig journalistisk brug.

Design med henblik på kartoteker med flere tusinde kilder og et betydeligt antal kontakt- og anvendelsesregistreringer.

Anvend efter behov:

- Søgeindekser.
- Effektiv filtrering.
- Virtualiserede lister.
- Paginering.
- Forsinket indlæsning.
- Debouncing af søgning.
- Kontrolleret caching.
- Effektiv håndtering af Excel-filer.

Undgå at indlæse unødvendige billeder og dokumenter i Excel-filen.

Brug kun særskilt beskyttet fillagring til profilbilleder og dokumenter, hvis disse funktioner implementeres.

### 46. Fejlhåndtering

Alle fejlbeskeder skal være på dansk og forklare, hvad brugeren kan gøre.

Håndtér blandt andet:

- Manglende Excel-fil.
- Flyttet Excel-fil.
- Beskadiget Excel-fil.
- Forkert filstruktur.
- Manglende adgang.
- Udløbet login.
- Ugyldig importfil.
- Ukendt kolonnenavn.
- Dubletter.
- Ugyldige kontaktoplysninger.
- Manglende internetforbindelse.
- Samtidige ændringer.
- Mislykket synkronisering.
- Mislykket eksport.
- Manglende lagerplads.

Systemet må aldrig vise, at en ændring er gemt, før lagringen faktisk er gennemført.

Tilføj en administratorvenlig diagnostikfunktion, der ikke afslører personlige kildeoplysninger.

### 47. Demodata

Lever et valgfrit demonstrationskartotek med tydeligt fiktive data.

Det skal indeholde forskellige typer kilder:

- Eksperter.
- Politikere.
- Embedsfolk.
- Erfaringskilder.
- Casepersoner.
- Pressekontakter.
- Erhvervsdrivende.
- Foreningspersoner.

Inkludér eksempler på:

- Flere telefonnumre.
- Flere e-mailadresser.
- Flere mellemnavne.
- Flere samtidige titler.
- Tidligere arbejdspladser.
- Flere kilderoller.
- Cases med flere tilknyttede personer.
- Kontakthistorik.
- Journalistiske anvendelser.
- Organisationer.
- Emneord.
- Favoritter.
- Opfølgninger.

Brug eksempel-domæner og ikke-opkaldsbare telefonnumre i demodata. Undgå at tildele virkelige personer opdigtede private kontaktoplysninger eller journalistiske noter.

Demodata skal kunne slettes uden at påvirke brugerens egne data.

### 48. Prioritering

#### Version 1.0 – Kernefunktioner

- Excel-baseret datalager.
- Kildeprofiler.
- Simpel og avanceret visning.
- Hurtigvisning.
- Flere kontaktoplysninger.
- Mellemnavne og alternative navne.
- Flere titler og organisationstilknytninger.
- Kildetyper og kilderoller.
- Dynamiske kildefelter.
- Ekspertise og erfaringer.
- Journalistisk anvendelse.
- Kontaktlog.
- Casebank.
- Organisationer.
- Søgning og filtre.
- Import fra Outlook, CSV, Excel og vCard.
- Eksport til vCard og CSV.
- Dubletkontrol og sammenfletning.
- Favoritter og samlinger.
- Backup.
- Sikkerhed.
- Mobilvenlig brugerflade.

#### Efterfølgende udvidelser

- Avanceret netværksgraf.
- Omfattende statistik.
- Avancerede kildeforslag.
- Udvidet redaktionelt samarbejde.
- Flere lagringsintegrationer.
- Yderligere automatisering.

Datamodellen skal fra begyndelsen tage højde for de efterfølgende udvidelser.

### 49. Test og acceptkriterier

Test mindst følgende scenarier:

1. Opret en kilde med flere mellemnavne.
2. Registrér flere private og arbejdsrelaterede telefonnumre.
3. Registrér flere e-mailadresser.
4. Luk og genåbn webappen, og kontrollér datalagring.
5. Find en kilde via et telefonnummer uden mellemrum.
6. Find en ekspert via et emneord.
7. Find en erfaringskilde via en tidligere case.
8. Registrér journalistisk anvendelse.
9. Knyt flere personer til samme case.
10. Knyt samme person til flere organisationer.
11. Importér en Outlook CSV-fil.
12. Importér en vCard-fil med flere kontakter.
13. Bevar mellemnavne ved import og eksport.
14. Identificér og sammenflet en dublet uden tab af historik.
15. Eksportér en kilde som kontaktfil.
16. Eksportér en hel samling som kontaktfil.
17. Kontrollér, at private oplysninger ikke eksporteres som standard.
18. Kontrollér, at kontakter altid åbner i simpel visning.
19. Skift mellem simpel og avanceret visning.
20. Test kontaktkortet på mobil.
21. Håndtér en mislykket lagring.
22. Håndtér samtidige ændringer uden tavst datatab.
23. Gendan en sikkerhedskopi.
24. Kontrollér adgangsrettigheder.
25. Kontrollér, at uautoriserede brugere ikke kan hente Excel-filen.
26. Kontrollér, at importerede felter ikke kan udløse skadelig kode eller formler.
27. Kontrollér, at arkivering og sletning fungerer korrekt.

Der skal skelnes mellem faktisk gennemførte tests og tests, der kræver eksterne konti, hosting eller fysiske enheder.

### 50. Leverancekrav

Lever en komplet, funktionel webapp.

Lever desuden:

- Komplet kildekode.
- Eksempel på Excel-database.
- Dokumenteret Excel-arkstruktur.
- Demodata.
- Installationsvejledning.
- Hostingvejledning.
- Vejledning til Dropbox-integration.
- Vejledning til central fillagring.
- Importvejledning.
- Eksportvejledning.
- Backup- og gendannelsesvejledning.
- Sikkerhedsbeskrivelse.
- Brugervejledning.
- Versionshistorik.
- Oversigt over tastaturgenveje.
- Testresultater.
- Liste over eventuelle kendte begrænsninger.

### 51. Instruktion til udviklingen

Begynd med at gennemgå kravspecifikationen og identificere tekniske afhængigheder, sikkerhedsrisici og eventuelle indbyrdes konflikter.

Fastlæg derefter:

1. Datamodel.
2. Teknisk arkitektur.
3. Lagringsstrategi.
4. Adgangsmodel.
5. Brugerfladens komponenter.
6. Implementeringsrækkefølge.
7. Teststrategi.

Byg derefter løsningen.

Lever ikke blot en visuel prototype, konceptbeskrivelse eller statisk mockup.

Alle funktioner, der fremstår aktive i brugerfladen, skal være implementeret og funktionelle. Funktioner, der kræver ekstern konfiguration, skal tydeligt angive dette.

Opfind ikke API-forbindelser, synkroniseringsresultater eller testresultater.

Hvis en funktion ikke kan implementeres forsvarligt inden for den valgte arkitektur, skal begrænsningen beskrives, og en realistisk løsning foreslås.

Bevar gennemgående den aftalte visuelle identitet.

Det vigtigste princip er:

**Kildekartotek skal være lige så enkelt at bruge som en almindelig kontaktbog, men have dybden fra et professionelt journalistisk researchværktøj.**

Brugeren skal aldrig bombarderes med oplysninger, som ikke er nødvendige for den aktuelle opgave.