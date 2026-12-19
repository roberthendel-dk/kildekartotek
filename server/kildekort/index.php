<?php
/*
 * Kildekartotek · Telefonbog (skrivebeskyttet CardDAV)
 *
 * Giver iPhone skrivebeskyttet adgang til kildernes navne, numre og mails.
 * Telefonbogen sendes krypteret fra webappen og kan kun læses med telefonens
 * adgangskode. Serveren logger intet indhold og ingen adgangskoder.
 *
 * Stier (under BASIS):
 *   /                     CardDAV-kontekst (current-user-principal)
 *   /principal/           brugerens principal (addressbook-home-set)
 *   /bog/                 adressebøgernes hjem
 *   /bog/kilder/          adressebogen "Kildekartotek"
 *   /bog/kilder/<uid>.vcf kontaktkort (vCard 3.0)
 *   /api/opsaet           POST  første opsætning (kræver opsætningskoden fra config.php)
 *   /api/telefonbog       POST  ny krypteret telefonbog (kræver upload-nøgle)
 *   /api/status           GET   status (kræver upload-nøgle)
 *   /api/spaer            POST  spær forbindelsen og slet telefonbogen (kræver upload-nøgle)
 */
declare(strict_types=1);

require __DIR__ . '/config.php';

const VERSION = '1.0.0';
const NS_DAV = 'DAV:';
const NS_CARD = 'urn:ietf:params:xml:ns:carddav';
const NS_CS = 'http://calendarserver.org/ns/';
const MAX_UPLOAD = 8 * 1024 * 1024;

ini_set('display_errors', '0');
ini_set('log_errors', '0');          // intet må havne i en log – heller ikke ved fejl
header_remove('X-Powered-By');
header('X-Robots-Tag: noindex, nofollow, noarchive');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store, private');

$DATA = __DIR__ . '/data';
$metode = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$sti = sti();

try {
    if (str_starts_with($sti, '/api/')) { api($sti, $metode); }
    else { dav($sti, $metode); }
} catch (Throwable $e) {
    // Ingen detaljer ud – og intet i loggen
    svar(500, 'Serverfejl', 'text/plain; charset=utf-8');
}

/* ───────────── Fælles ───────────── */

/** Stien efter BASIS, altid med foranstillet "/". */
function sti(): string {
    $uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
    $basis = rtrim(BASIS, '/');
    if ($basis !== '' && str_starts_with($uri, $basis)) { $uri = substr($uri, strlen($basis)); }
    $uri = '/' . ltrim($uri, '/');
    return preg_replace('#/+#', '/', $uri);
}
function href(string $sti): string { return rtrim(BASIS, '/') . $sti; }

function svar(int $kode, string $krop = '', string $type = 'text/plain; charset=utf-8', array $headere = []): never {
    http_response_code($kode);
    if ($krop !== '' || $type !== '') { header('Content-Type: ' . $type); }
    foreach ($headere as $n => $v) { header("$n: $v"); }
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'HEAD') { echo $krop; }
    exit;
}
function json(int $kode, array $data): never {
    svar($kode, json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), 'application/json; charset=utf-8');
}
function laesJson(string $fil): ?array {
    if (!is_file($fil)) { return null; }
    $d = json_decode((string) file_get_contents($fil), true);
    return is_array($d) ? $d : null;
}
/** Atomisk skrivning: midlertidig fil og omdøbning, så en halv fil aldrig kan læses. */
function skrivAtomisk(string $fil, string $indhold): void {
    $tmp = $fil . '.' . bin2hex(random_bytes(6)) . '.tmp';
    if (file_put_contents($tmp, $indhold, LOCK_EX) === false) { throw new RuntimeException('skrivning'); }
    @chmod($tmp, 0600);
    if (!rename($tmp, $fil)) { @unlink($tmp); throw new RuntimeException('omdøbning'); }
}
function b64d(string $s): string {
    $r = base64_decode(strtr($s, '-_', '+/'), true);
    if ($r === false) { throw new InvalidArgumentException('base64'); }
    return $r;
}

/* ───────────── Begrænsning af forkerte forsøg ───────────── */

function ipNoegle(): string { return hash('sha256', ($_SERVER['REMOTE_ADDR'] ?? '') . '|' . OPSAETNINGSKODE); }
function forsoeg(): array { global $DATA; return laesJson("$DATA/forsoeg.json") ?? []; }
function laastUde(): bool {
    $f = forsoeg()[ipNoegle()] ?? null;
    return $f && $f['antal'] >= 10 && time() - $f['tid'] < 900;
}
function registrerFejl(): void {
    global $DATA;
    $alle = array_filter(forsoeg(), fn($f) => time() - $f['tid'] < 3600);
    $n = ipNoegle(); $f = $alle[$n] ?? ['antal' => 0, 'tid' => time()];
    $alle[$n] = ['antal' => $f['antal'] + 1, 'tid' => time()];
    @skrivAtomisk("$DATA/forsoeg.json", json_encode($alle));
    usleep(700000);
}
function nulstilFejl(): void {
    global $DATA;
    $alle = forsoeg(); $n = ipNoegle();
    if (isset($alle[$n])) { unset($alle[$n]); @skrivAtomisk("$DATA/forsoeg.json", json_encode($alle)); }
}

/* ───────────── API til webappen ───────────── */

function cors(): void {
    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
    if (in_array($origin, TILLADTE_ORIGINS, true)) {
        header('Access-Control-Allow-Origin: ' . $origin);
        header('Vary: Origin');
        header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
        header('Access-Control-Allow-Headers: Authorization, Content-Type');
        header('Access-Control-Max-Age: 600');
    }
}
function uploadNoegle(): string {
    $auth = authHeader();
    return stripos($auth, 'bearer ') === 0 ? trim(substr($auth, 7)) : '';
}
function kraevUpload(array $konto): void {
    if (laastUde()) { json(429, ['fejl' => 'For mange forkerte forsøg. Prøv igen om et kvarter.']); }
    $n = uploadNoegle();
    if ($n === '' || !hash_equals($konto['upload_hash'], hash('sha256', $n))) { registrerFejl(); json(401, ['fejl' => 'Forkert upload-nøgle.']); }
    nulstilFejl();
}

function api(string $sti, string $metode): void {
    global $DATA;
    cors();
    if ($metode === 'OPTIONS') { svar(204, '', ''); }
    if (!is_dir($DATA) && !mkdir($DATA, 0700, true)) { json(500, ['fejl' => 'Datamappen kan ikke oprettes.']); }
    $konto = laesJson("$DATA/konto.json");

    if ($sti === '/api/opsaet' && $metode === 'POST') {
        if (strlen(OPSAETNINGSKODE) < 16 || str_starts_with(OPSAETNINGSKODE, 'SKIFT-MIG')) { json(503, ['fejl' => 'Skift opsætningskoden i config.php på serveren til en lang, tilfældig kode.']); }
        if (laastUde()) { json(429, ['fejl' => 'For mange forkerte forsøg. Prøv igen om et kvarter.']); }
        $d = json_decode((string) file_get_contents('php://input', false, null, 0, 65536), true);
        if (!is_array($d)) { json(400, ['fejl' => 'Ugyldig forespørgsel.']); }
        if (!hash_equals(OPSAETNINGSKODE, (string) ($d['opsaetningskode'] ?? ''))) { registrerFejl(); json(403, ['fejl' => 'Forkert opsætningskode.']); }
        // Er der allerede en forbindelse, kræves dens upload-nøgle for at lave en ny
        if ($konto && !hash_equals($konto['upload_hash'], hash('sha256', uploadNoegle()))) { registrerFejl(); json(409, ['fejl' => 'Der er allerede en forbindelse. Spær den først i webappen, eller slet mappen data på serveren.']); }
        nulstilFejl();
        $bruger = (string) ($d['brugernavn'] ?? '');
        $ny = [
            'brugernavn' => $bruger,
            'salt' => (string) ($d['salt'] ?? ''),
            'iterationer' => (int) ($d['iterationer'] ?? 0),
            'verifikation' => (string) ($d['verifikation'] ?? ''),
            'upload_hash' => (string) ($d['upload_hash'] ?? ''),
            'oprettet' => gmdate('c'),
        ];
        if (!preg_match('/^[a-z0-9._-]{3,40}$/', $bruger) || strlen(b64d($ny['salt'])) < 16 || $ny['iterationer'] < 50000 || $ny['iterationer'] > 2000000
            || !preg_match('/^[0-9a-f]{64}$/', $ny['verifikation']) || !preg_match('/^[0-9a-f]{64}$/', $ny['upload_hash'])) {
            json(400, ['fejl' => 'Ugyldige opsætningsdata.']);
        }
        @unlink("$DATA/telefonbog.json");
        skrivAtomisk("$DATA/konto.json", json_encode($ny));
        json(200, ['ok' => true, 'server' => VERSION]);
    }

    if (!$konto) { json(404, ['fejl' => 'Forbindelsen er ikke sat op.']); }

    if ($sti === '/api/status' && $metode === 'GET') {
        kraevUpload($konto);
        $t = laesJson("$DATA/telefonbog.json");
        json(200, ['ok' => true, 'server' => VERSION, 'version' => $t['version'] ?? null, 'antal' => $t['antal'] ?? 0, 'modtaget' => $t['modtaget'] ?? null]);
    }
    if ($sti === '/api/telefonbog' && $metode === 'POST') {
        kraevUpload($konto);
        $raa = (string) file_get_contents('php://input', false, null, 0, MAX_UPLOAD + 1);
        if (strlen($raa) > MAX_UPLOAD) { json(413, ['fejl' => 'Telefonbogen er for stor.']); }
        $d = json_decode($raa, true);
        if (!is_array($d) || !isset($d['iv'], $d['data'], $d['version'])) { json(400, ['fejl' => 'Ugyldig telefonbog.']); }
        // Afvis alt, der ikke kan dekrypteres med kontoens nøgle? Det kan serveren ikke afgøre uden adgangskoden.
        // Derfor kontrolleres kun formen her; telefonen afviser selv et ugyldigt indhold med en fejl (aldrig en tom bog).
        $iv = b64d((string) $d['iv']); $data = b64d((string) $d['data']);
        if (strlen($iv) !== 12 || strlen($data) < 17 || !preg_match('/^[0-9a-f]{16,64}$/', (string) $d['version'])) { json(400, ['fejl' => 'Ugyldig telefonbog.']); }
        $t = ['iv' => $d['iv'], 'data' => $d['data'], 'version' => $d['version'], 'antal' => max(0, (int) ($d['antal'] ?? 0)), 'modtaget' => gmdate('c')];
        skrivAtomisk("$DATA/telefonbog.json", json_encode($t));
        json(200, ['ok' => true, 'version' => $t['version'], 'antal' => $t['antal'], 'modtaget' => $t['modtaget']]);
    }
    if ($sti === '/api/spaer' && $metode === 'POST') {
        kraevUpload($konto);
        @unlink("$DATA/telefonbog.json");
        @unlink("$DATA/konto.json");
        json(200, ['ok' => true]);
    }
    json(404, ['fejl' => 'Ukendt adresse.']);
}

/* ───────────── Login for telefonen ───────────── */

function authHeader(): string {
    $a = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    if ($a === '' && function_exists('getallheaders')) {
        foreach (getallheaders() as $n => $v) { if (strcasecmp((string) $n, 'Authorization') === 0) { $a = (string) $v; } }
    }
    return $a;
}
/** Kontrollerer Basic-login og returnerer nøglen til telefonbogen. Afviser med 401 ellers. */
function login(): string {
    global $DATA;
    $kraev = fn() => svar(401, 'Log ind med brugernavn og adgangskode fra Kildekartotek.', 'text/plain; charset=utf-8', ['WWW-Authenticate' => 'Basic realm="Kildekartotek", charset="UTF-8"']);
    $konto = laesJson("$DATA/konto.json");
    if (!$konto) { $kraev(); }
    if (laastUde()) { svar(429, 'For mange forkerte forsøg.', 'text/plain; charset=utf-8', ['Retry-After' => '900']); }
    $bruger = $_SERVER['PHP_AUTH_USER'] ?? ''; $kode = $_SERVER['PHP_AUTH_PW'] ?? '';
    $a = authHeader();
    if ($bruger === '' && stripos($a, 'basic ') === 0) {
        $dek = base64_decode(substr($a, 6), true) ?: '';
        [$bruger, $kode] = array_pad(explode(':', $dek, 2), 2, '');
    }
    if ($bruger === '' && $kode === '') { $kraev(); }
    $noegle = hash_pbkdf2('sha256', $kode, b64d($konto['salt']), $konto['iterationer'], 32, true);
    $ok = hash_equals($konto['brugernavn'], $bruger) & hash_equals($konto['verifikation'], hash_hmac('sha256', 'kildekartotek-verifikation', $noegle));
    if (!$ok) { registrerFejl(); $kraev(); }
    nulstilFejl();
    return $noegle;
}

/* ───────────── Telefonbogen ───────────── */

/**
 * Dekrypterer og returnerer kortene som [uid => vCard-tekst].
 * Kan telefonbogen ikke læses, svares 503 – aldrig en tom adressebog.
 */
function kort(string $noegle): array {
    global $DATA;
    $t = laesJson("$DATA/telefonbog.json");
    $utilgaengelig = fn() => svar(503, 'Telefonbogen er ikke tilgængelig lige nu.', 'text/plain; charset=utf-8', ['Retry-After' => '3600']);
    if (!$t) { $utilgaengelig(); }
    $raa = b64d($t['data']); $iv = b64d($t['iv']);
    $klar = openssl_decrypt(substr($raa, 0, -16), 'aes-256-gcm', $noegle, OPENSSL_RAW_DATA, $iv, substr($raa, -16), 'kildekartotek-telefonbog');
    if ($klar === false) { $utilgaengelig(); }
    $d = json_decode($klar, true);
    if (!is_array($d) || !isset($d['kort']) || !is_array($d['kort'])) { $utilgaengelig(); }
    $ud = [];
    foreach ($d['kort'] as $k) {
        if (!is_array($k) || !preg_match('/^[a-z0-9]{16,64}$/', (string) ($k['uid'] ?? ''))) { continue; }
        $ud[$k['uid']] = vcard($k);
    }
    return $ud;
}

/** vCard 3.0-escaping af én værdi. */
function v(string $s): string {
    $s = str_replace(["\r\n", "\r"], "\n", $s);
    return str_replace(['\\', ';', ',', "\n"], ['\\\\', '\\;', '\\,', '\\n'], $s);
}
/** Folder linjer til højst 75 oktetter uden at skære UTF-8-tegn over. */
function fold(string $linje): string {
    $ud = ''; $max = 75;
    while (strlen($linje) > $max) {
        $snit = $max;
        while ($snit > 0 && (ord($linje[$snit]) & 0xC0) === 0x80) { $snit--; }
        $ud .= substr($linje, 0, $snit) . "\r\n ";
        $linje = substr($linje, $snit); $max = 74;
    }
    return $ud . $linje . "\r\n";
}
function vcard(array $k): string {
    $l = ['BEGIN:VCARD', 'VERSION:3.0', 'PRODID:-//Kildekartotek//Telefonbog ' . VERSION . '//DA', 'UID:' . $k['uid']];
    $fn = trim((string) ($k['fn'] ?? '')) ?: 'Uden navn';
    $l[] = 'FN:' . v($fn);
    $n = $k['n'] ?? [];
    if (!empty($n['efternavn']) || !empty($n['fornavn'])) {
        $l[] = 'N:' . v((string) ($n['efternavn'] ?? '')) . ';' . v((string) ($n['fornavn'] ?? '')) . ';' . v((string) ($n['mellemnavne'] ?? '')) . ';;';
    } else {
        $l[] = 'N:' . v($fn) . ';;;;';   // N er påkrævet i vCard 3.0
    }
    if (!empty($k['org'])) { $l[] = 'ORG:' . v((string) $k['org']); }
    if (!empty($k['titel'])) { $l[] = 'TITLE:' . v((string) $k['titel']); }
    $typer = ['mobil' => 'CELL', 'arbejde' => 'WORK', 'privat' => 'HOME', 'andet' => 'VOICE'];
    foreach (($k['tel'] ?? []) as $i => $t) {
        $nr = preg_replace('/[^0-9+]/', '', (string) ($t['nr'] ?? ''));
        if ($nr === '') { continue; }
        $ty = []; foreach ((array) ($t['typer'] ?? []) as $x) { if (isset($typer[$x])) { $ty[] = $typer[$x]; } }
        $ty = array_values(array_unique($ty ?: ['VOICE']));
        if ($i === 0) { $ty[] = 'PREF'; }
        $l[] = 'TEL;TYPE=' . implode(',', $ty) . ':' . $nr;
    }
    foreach (($k['email'] ?? []) as $i => $e) {
        $adr = trim((string) ($e['adresse'] ?? ''));
        if ($adr === '' || !filter_var($adr, FILTER_VALIDATE_EMAIL)) { continue; }
        $ty = ['INTERNET', ($e['type'] ?? '') === 'privat' ? 'HOME' : 'WORK'];
        if ($i === 0) { $ty[] = 'PREF'; }
        $l[] = 'EMAIL;TYPE=' . implode(',', $ty) . ':' . v($adr);
    }
    $l[] = 'END:VCARD';
    return implode('', array_map('fold', $l));
}
function etag(string $vcard): string { return '"' . substr(hash('sha256', $vcard), 0, 32) . '"'; }

/* ───────────── CardDAV ───────────── */

function dav(string $sti, string $metode): void {
    // Skrivemetoder afvises altid – også før login, så intet kan ændres
    if (in_array($metode, ['PUT', 'DELETE', 'MOVE', 'COPY', 'PROPPATCH', 'MKCOL', 'MKCALENDAR', 'LOCK', 'UNLOCK', 'POST', 'PATCH', 'ACL'], true)) {
        svar(403, '<?xml version="1.0" encoding="utf-8"?><d:error xmlns:d="DAV:"><d:need-privileges/></d:error>', 'application/xml; charset=utf-8', ['Allow' => 'OPTIONS, GET, HEAD, PROPFIND, REPORT']);
    }
    $allow = ['Allow' => 'OPTIONS, GET, HEAD, PROPFIND, REPORT', 'DAV' => '1, 3, addressbook'];
    if ($metode === 'OPTIONS') { svar(200, '', '', $allow); }
    if (!in_array($metode, ['GET', 'HEAD', 'PROPFIND', 'REPORT'], true)) { svar(405, 'Metoden er ikke tilladt.', 'text/plain; charset=utf-8', $allow); }

    // Et almindeligt besøg i en browser uden login får en kort forklaring
    if ($metode === 'GET' && in_array($sti, ['/', '/principal/', '/bog/', '/bog/kilder/'], true) && authHeader() === '') {
        svar(200, "Kildekartotek · Telefonbog\nDette er en skrivebeskyttet CardDAV-adresse til Kontakter på iPhone.\n", 'text/plain; charset=utf-8');
    }

    $noegle = login();
    $kort = null;
    $hentKort = function () use (&$kort, $noegle) { return $kort ??= kort($noegle); };

    $type = ressource($sti);
    if ($type === null) { svar(404, 'Findes ikke.', 'text/plain; charset=utf-8'); }

    if ($metode === 'GET' || $metode === 'HEAD') {
        if ($type[0] !== 'kort') { svar(200, "Kildekartotek · Telefonbog\n", 'text/plain; charset=utf-8'); }
        $alle = $hentKort();
        if (!isset($alle[$type[1]])) { svar(404, 'Kortet findes ikke.', 'text/plain; charset=utf-8'); }
        $vc = $alle[$type[1]];
        $et = etag($vc);
        if (trim($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $et) { svar(304, '', '', ['ETag' => $et]); }
        svar(200, $vc, 'text/vcard; charset=utf-8', ['ETag' => $et]);
    }

    $krop = (string) file_get_contents('php://input', false, null, 0, 1024 * 1024);
    $xml = null;
    if (trim($krop) !== '') {
        $xml = new DOMDocument();
        if (!@$xml->loadXML($krop, LIBXML_NONET)) { svar(400, 'Ugyldig XML.', 'text/plain; charset=utf-8'); }
    }

    if ($metode === 'PROPFIND') {
        $dybde = $_SERVER['HTTP_DEPTH'] ?? '1';
        $props = oenskedeProps($xml);
        $svar = [];
        if ($type[0] === 'kort') {
            $alle = $hentKort();
            if (!isset($alle[$type[1]])) { svar(404, 'Kortet findes ikke.', 'text/plain; charset=utf-8'); }
            $svar[] = propSvar($sti, $type, $props, $alle);
        } else {
            $svar[] = propSvar($sti, $type, $props, $type[0] === 'bog' ? $hentKort() : null);
            if ($dybde !== '0') {
                if ($type[0] === 'hjem') { $svar[] = propSvar('/bog/kilder/', ['bog'], $props, $hentKort()); }
                if ($type[0] === 'bog') { foreach ($hentKort() as $uid => $vc) { $svar[] = propSvar("/bog/kilder/$uid.vcf", ['kort', $uid], $props, $kort); } }
            }
        }
        multistatus($svar);
    }

    if ($metode === 'REPORT') {
        if (!$xml || $type[0] !== 'bog' && $type[0] !== 'kort') { svar(400, 'Ugyldig rapport.', 'text/plain; charset=utf-8'); }
        $rod = $xml->documentElement;
        $props = oenskedeProps($xml);
        $alle = $hentKort();
        $svar = [];
        if ($rod->namespaceURI === NS_CARD && $rod->localName === 'addressbook-multiget') {
            foreach ($rod->getElementsByTagNameNS(NS_DAV, 'href') as $h) {
                $href = rawurldecode(trim($h->textContent));
                $b = rtrim(BASIS, '/');
                $rel = ($b !== '' && str_starts_with($href, $b)) ? substr($href, strlen($b)) : $href;
                $t = ressource('/' . ltrim($rel, '/'));
                if ($t && $t[0] === 'kort' && isset($alle[$t[1]])) { $svar[] = propSvar("/bog/kilder/{$t[1]}.vcf", $t, $props, $alle); }
                else { $svar[] = ['href' => $href, 'status' => 404]; }
            }
            multistatus($svar);
        }
        if ($rod->namespaceURI === NS_CARD && $rod->localName === 'addressbook-query') {
            // Filtre ignoreres bevidst: alle kort udleveres, hvilket er tilladt for en lille, skrivebeskyttet bog
            foreach ($alle as $uid => $vc) { $svar[] = propSvar("/bog/kilder/$uid.vcf", ['kort', $uid], $props, $alle); }
            multistatus($svar);
        }
        svar(403, '<?xml version="1.0" encoding="utf-8"?><d:error xmlns:d="DAV:"><d:supported-report/></d:error>', 'application/xml; charset=utf-8');
    }
}

/** ['rod'] | ['principal'] | ['hjem'] | ['bog'] | ['kort', uid] | null */
function ressource(string $sti): ?array {
    if ($sti === '/' || $sti === '') { return ['rod']; }
    if (preg_match('#^/principal/?$#', $sti)) { return ['principal']; }
    if (preg_match('#^/bog/?$#', $sti)) { return ['hjem']; }
    if (preg_match('#^/bog/kilder/?$#', $sti)) { return ['bog']; }
    if (preg_match('#^/bog/kilder/([a-z0-9]{16,64})\.vcf$#', $sti, $m)) { return ['kort', $m[1]]; }
    return null;
}

/** Ønskede egenskaber som "ns|navn", eller null for allprop. */
function oenskedeProps(?DOMDocument $xml): ?array {
    if (!$xml) { return null; }
    $prop = $xml->getElementsByTagNameNS(NS_DAV, 'prop')->item(0);
    if (!$prop) { return null; }
    $ud = [];
    foreach ($prop->childNodes as $c) { if ($c instanceof DOMElement) { $ud[] = $c->namespaceURI . '|' . $c->localName; } }
    return $ud;
}

function ctag(array $alle): string { return substr(hash('sha256', implode('|', array_map(fn($u, $v) => $u . ':' . etag($v), array_keys($alle), $alle))), 0, 32); }

/** Egenskaber for én ressource: ['href', 'fundet' => [[ns, navn, DOM-bygger]], 'mangler' => [[ns, navn]]] */
function propSvar(string $sti, array $type, ?array $oensket, ?array $alle): array {
    $p = [];
    $samling = fn(array $ekstra = []) => function (DOMDocument $d, DOMElement $e) use ($ekstra) {
        $e->appendChild($d->createElementNS(NS_DAV, 'd:collection'));
        foreach ($ekstra as [$ns, $n]) { $e->appendChild($d->createElementNS($ns, $n)); }
    };
    $hrefEl = fn(string $s) => function (DOMDocument $d, DOMElement $e) use ($s) { $e->appendChild($d->createElementNS(NS_DAV, 'd:href', href($s))); };
    $tekst = fn(string $s) => fn(DOMDocument $d, DOMElement $e) => $e->appendChild($d->createTextNode($s));
    $laes = function (DOMDocument $d, DOMElement $e) {
        foreach (['read', 'read-current-user-privilege-set'] as $r) { $pr = $d->createElementNS(NS_DAV, 'd:privilege'); $pr->appendChild($d->createElementNS(NS_DAV, "d:$r")); $e->appendChild($pr); }
    };
    $p[NS_DAV . '|current-user-principal'] = $hrefEl('/principal/');
    $p[NS_DAV . '|principal-URL'] = $hrefEl('/principal/');
    $p[NS_DAV . '|current-user-privilege-set'] = $laes;
    $p[NS_DAV . '|owner'] = $hrefEl('/principal/');

    switch ($type[0]) {
        case 'rod':
            $p[NS_DAV . '|resourcetype'] = $samling();
            $p[NS_DAV . '|displayname'] = $tekst('Kildekartotek');
            break;
        case 'principal':
            $p[NS_DAV . '|resourcetype'] = $samling([[NS_DAV, 'd:principal']]);
            $p[NS_DAV . '|displayname'] = $tekst('Kildekartotek');
            $p[NS_CARD . '|addressbook-home-set'] = $hrefEl('/bog/');
            $p[NS_DAV . '|principal-collection-set'] = $hrefEl('/');
            break;
        case 'hjem':
            $p[NS_DAV . '|resourcetype'] = $samling();
            $p[NS_DAV . '|displayname'] = $tekst('Kildekartotek');
            break;
        case 'bog':
            $p[NS_DAV . '|resourcetype'] = $samling([[NS_CARD, 'card:addressbook']]);
            $p[NS_DAV . '|displayname'] = $tekst('Kildekartotek');
            $p[NS_CARD . '|addressbook-description'] = $tekst('Kilder fra Kildekartotek (skrivebeskyttet)');
            $p[NS_CS . '|getctag'] = $tekst(ctag($alle ?? []));
            $p[NS_DAV . '|getetag'] = $tekst('"' . ctag($alle ?? []) . '"');
            $p[NS_CARD . '|supported-address-data'] = function (DOMDocument $d, DOMElement $e) { $t = $d->createElementNS(NS_CARD, 'card:address-data-type'); $t->setAttribute('content-type', 'text/vcard'); $t->setAttribute('version', '3.0'); $e->appendChild($t); };
            $p[NS_CARD . '|max-resource-size'] = $tekst('102400');
            $p[NS_DAV . '|supported-report-set'] = function (DOMDocument $d, DOMElement $e) {
                foreach (['addressbook-multiget', 'addressbook-query'] as $r) { $s = $d->createElementNS(NS_DAV, 'd:supported-report'); $rp = $d->createElementNS(NS_DAV, 'd:report'); $rp->appendChild($d->createElementNS(NS_CARD, "card:$r")); $s->appendChild($rp); $e->appendChild($s); }
            };
            break;
        case 'kort':
            $vc = $alle[$type[1]];
            $p[NS_DAV . '|resourcetype'] = fn() => null;
            $p[NS_DAV . '|getetag'] = $tekst(etag($vc));
            $p[NS_DAV . '|getcontenttype'] = $tekst('text/vcard; charset=utf-8');
            $p[NS_DAV . '|getcontentlength'] = $tekst((string) strlen($vc));
            $p[NS_CARD . '|address-data'] = $tekst($vc);
            break;
    }
    $fundet = []; $mangler = [];
    if ($oensket === null) {
        foreach ($p as $k => $f) { if ($k !== NS_CARD . '|address-data') { $fundet[$k] = $f; } }
    } else {
        foreach ($oensket as $k) { if (isset($p[$k])) { $fundet[$k] = $p[$k]; } else { $mangler[] = $k; } }
    }
    return ['href' => href($sti), 'fundet' => $fundet, 'mangler' => $mangler];
}

function multistatus(array $svar): never {
    $d = new DOMDocument('1.0', 'utf-8');
    $ms = $d->createElementNS(NS_DAV, 'd:multistatus');
    $ms->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:card', NS_CARD);
    $ms->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:cs', NS_CS);
    $d->appendChild($ms);
    $praefiks = [NS_DAV => 'd', NS_CARD => 'card', NS_CS => 'cs'];
    foreach ($svar as $s) {
        $r = $d->createElementNS(NS_DAV, 'd:response');
        $r->appendChild($d->createElementNS(NS_DAV, 'd:href', htmlspecialchars($s['href'], ENT_XML1)));
        if (isset($s['status'])) {
            $r->appendChild($d->createElementNS(NS_DAV, 'd:status', 'HTTP/1.1 404 Not Found'));
        } else {
            foreach ([['fundet', '200 OK'], ['mangler', '404 Not Found']] as [$felt, $status]) {
                if (!$s[$felt]) { continue; }
                $ps = $d->createElementNS(NS_DAV, 'd:propstat');
                $pr = $d->createElementNS(NS_DAV, 'd:prop');
                foreach ($s[$felt] as $k => $byg) {
                    $navn = $felt === 'fundet' ? $k : $byg;
                    [$ns, $lokal] = explode('|', $navn, 2);
                    $el = isset($praefiks[$ns]) ? $d->createElementNS($ns, $praefiks[$ns] . ':' . $lokal) : $d->createElementNS($ns, 'x:' . $lokal);
                    if ($felt === 'fundet') { $byg($d, $el); }
                    $pr->appendChild($el);
                }
                $ps->appendChild($pr);
                $ps->appendChild($d->createElementNS(NS_DAV, 'd:status', "HTTP/1.1 $status"));
                $r->appendChild($ps);
            }
        }
        $ms->appendChild($r);
    }
    svar(207, $d->saveXML(), 'application/xml; charset=utf-8', ['DAV' => '1, 3, addressbook']);
}
