# Versionshistorik

Versionsnummeret står nederst i menuen og under *Mere* i appen.

## 1.0.0 – 13. december 2026

Første færdige version. Én bruger, data i én Excel-fil på computeren eller i Dropbox.

### Fase 7 – Samlet test og levering
- Accepttest af alle 27 scenarier i kravspecifikationens §49 (se `testrapport.md`).
- Ændringsloggen ryddes nu automatisk efter den valgte slettefrist (*Indstillinger → Papirkurv → Historik*).
- Eksempelfiler: `eksempel/kildekartotek-eksempel.xlsx` (fiktive demodata) og `eksempel/kildekartotek-tom.xlsx`.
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
