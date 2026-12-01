<?php

namespace I18n;

class Translator {
    const COOKIE_NAME = 'lang';
    const COOKIE_LIFETIME = 30 * 24 * 60 * 60; // 30 jours
    const DEFAULT_LANGUAGE = 'fr';
    const SUPPORTED_LANGUAGES = ['fr', 'en'];

    private string $language;
    private array $translations;

    public function __construct() {
        $this->language = self::DEFAULT_LANGUAGE;

        // On n'accepte que les langues de la white list
        $cookieLanguage = $_COOKIE[self::COOKIE_NAME] ?? null;
        if (self::isSupported($cookieLanguage)) {
            $this->language = $cookieLanguage;
        }

        $this->translations = require __DIR__ . '/translations/' . $this->language . '.php';
    }

    public static function isSupported(?string $language): bool {
        return in_array($language, self::SUPPORTED_LANGUAGES, true);
    }

    public function getLanguage(): string {
        return $this->language;
    }

    public function translate(string $key, array $params = []): string {
        // Clé absente → on affiche la clé, l'oubli se voit tout de suite
        $text = $this->translations[$key] ?? $key;

        // Remplace les paramètres {nom} par leur valeur
        foreach ($params as $name => $value) {
            $text = str_replace('{' . $name . '}', (string) $value, $text);
        }

        return $text;
    }

    public static function saveLanguage(string $language): void {
        setcookie(self::COOKIE_NAME, $language, [
            'expires' => time() + self::COOKIE_LIFETIME,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}
