<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Pulisce l'input utente per sicurezza
 */
function pulisciInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Logga un errore in modo sicuro
 */
function logError($messaggio, $context = []) {
    $timestamp = date('Y-m-d H:i:s');
    $contextStr = !empty($context) ? json_encode($context) : '';
    $logMessage = "[$timestamp] $messaggio";
    if ($contextStr) {
        $logMessage .= " - Context: $contextStr";
    }
    error_log($logMessage);
}

/**
 * Redirect a pagina di errore 500 con messaggio
 */
function redirectToError500($messaggioUtente = "Si è verificato un errore. Riprova più tardi.") {
    $_SESSION['errore_500'] = $messaggioUtente;
    header("Location: /500.php");
    exit();
}

/**
 * Valida che un valore sia un intero positivo
 */
function validaInteroPositivo($valore, $nomecampo = 'valore') {
    // Verifica che sia numerico, che sia uguale alla sua conversione intera, e che sia positivo
    if (!is_numeric($valore) || $valore != intval($valore) || intval($valore) <= 0) {
        return false;
    }
    return true;
}

/**
 * Valida formato data (Y-m-d)
 */
function validaData($data) {
    $d = DateTime::createFromFormat('Y-m-d', $data);
    return $d && $d->format('Y-m-d') === $data;
}

/**
 * Valida formato orario (HH:MM)
 */
function validaOrario($orario) {
    return (bool) preg_match('/^([0-1][0-9]|2[0-3]):[0-5][0-9]$/', $orario);
}

/**
 * Carica un template HTML dalla cartella corretta
 */
function caricaTemplate($nomeFile) {
    static $cache = [];
    
    if (isset($cache[$nomeFile])) {
        return $cache[$nomeFile];
    }

    $path = __DIR__ . '/../html/' . $nomeFile; 
    if (file_exists($path)) {
        $contenuto = @file_get_contents($path);
        if ($contenuto === false) {
            logError("Impossibile leggere il template: $nomeFile");
            redirectToError500("Errore nel caricamento della pagina");
        }
        $cache[$nomeFile] = $contenuto;
        return $cache[$nomeFile];
    }
    logError("Template non trovato: $nomeFile");
    redirectToError500("Pagina non disponibile");
}


/**
 * Costruisce la pagina finale unendo header, footer e contenuto
 */
function costruisciPagina($contentHTML, $breadcrumb, $paginaAttiva = "") {

    // 1. Carico i template comuni
    $pathTemplates = __DIR__ . '/../html/templates/';
    $header = file_get_contents($pathTemplates . 'header.html');
    $footer = file_get_contents($pathTemplates . 'footer.html');

    // 2. GESTIONE FAVICON
    $favicon = '<link rel="icon" type="image/x-icon" href="/assets/favicons/apex/favicon.ico" />
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicons/apex/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="/assets/favicons/apex/favicon-16x16.png" />
    <link rel="apple-touch-icon" sizes="180x180" href="/assets/favicons/apex/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="192x192" href="/assets/favicons/apex/android-chrome-192x192.png" />
    <link rel="icon" type="image/png" sizes="512x512" href="/assets/favicons/apex/android-chrome-512x512.png" />';

    // 3. Gestione Breadcrumb
    $header = str_replace('[BREADCRUMB]', $breadcrumb, $header);

    // 4. Gestione "currentLink" nel menu
    if ($paginaAttiva != "") {
        $pathDaCercare = "./pages/" . $paginaAttiva;
        if ($paginaAttiva == "index.php") {
            $pathDaCercare = "./src/index.php";
        }

        $find = 'href="'.$pathDaCercare.'"';
        $replace = 'id="currentLink" aria-current="page"';
        $header = str_replace($find, $replace, $header);
    }

    // 5. Unisco tutto
    $paginaFinale = str_replace('[HEADER]', $header, $contentHTML);
    $paginaFinale = str_replace('[FOOTER]', $footer, $paginaFinale);
    $paginaFinale = str_replace('[FAVICON]', $favicon, $paginaFinale);

    return $paginaFinale;
}
?>