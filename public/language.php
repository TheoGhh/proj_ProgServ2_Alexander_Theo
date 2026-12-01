<?php
require_once __DIR__ . '/../src/autoloader.php';

use I18n\Translator;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $language = $_POST['language'] ?? '';

    if (Translator::isSupported($language)) {
        Translator::saveLanguage($language);
    }
}

// Retour sur la page d'origine, uniquement si c'est une page de notre site
$redirect = $_POST['redirect'] ?? '/public/index.php';
if (!str_starts_with($redirect, '/') || str_starts_with($redirect, '//')) {
    $redirect = '/public/index.php';
}

header('Location: ' . $redirect);
exit;
