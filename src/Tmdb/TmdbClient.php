<?php

namespace Tmdb;

class TmdbClient {
    const TMDB_CONFIGURATION_FILE = __DIR__ . '/../../config/tmdb.ini';
    const API_URL = 'https://api.themoviedb.org/3';

    private string $token;

    public function __construct() {
        $config = parse_ini_file(self::TMDB_CONFIGURATION_FILE);

        if (!$config) {
            throw new \Exception("Erreur lors de la lecture du fichier de configuration : " . self::TMDB_CONFIGURATION_FILE);
        }

        $this->token = $config['token'];
    }

    // Les films les plus votés, 20 par page
    public function getMovies(int $page): array {
        return $this->get('/discover/movie', [
            'sort_by' => 'vote_count.desc',
            'page' => $page
        ])['results'];
    }

    public function getMovieCast(int $movieId): array {
        return $this->get("/movie/$movieId/credits")['cast'];
    }

    private function get(string $path, array $params = []): array {
        $params['language'] = 'fr-FR';
        $curl = curl_init(self::API_URL . $path . '?' . http_build_query($params));

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_ENCODING => '',
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $this->token,
                'Accept: application/json'
            ]
        ]);

        $response = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_RESPONSE_CODE);

        if ($response === false || $status !== 200) {
            throw new \Exception("Erreur de l'API TMDB (code HTTP $status) " . curl_error($curl));
        }

        return json_decode($response, true, 512, JSON_THROW_ON_ERROR);
    }
}
