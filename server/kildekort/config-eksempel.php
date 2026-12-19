<?php
/*
 * Kildekartotek · Telefonbog – indstillinger (eksempel: omdøb til config.php og skift koden)
 *
 * OPSAETNINGSKODE: Skriv denne kode i Kildekartotek, når du sætter telefonbogen op.
 * Den bruges kun til den første opsætning. Skift den gerne til din egen lange kode.
 */
const OPSAETNINGSKODE = 'SKIFT-MIG-TIL-EN-LANG-TILFAELDIG-KODE';

// Mappen på webhotellet, hvor index.php ligger (set fra domænets rod)
const BASIS = '/kildekort';

// Webappens adresse – kun den må tale med API'et fra en browser
const TILLADTE_ORIGINS = ['https://roberthendel-dk.github.io'];
