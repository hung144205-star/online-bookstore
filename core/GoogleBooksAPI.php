<?php

class GoogleBooksAPI {
    private string $apiKey;
    private string $baseUrl = 'https://www.googleapis.com/books/v1/volumes';

    public function __construct() {
        $this->apiKey = $_ENV['googlebookskey'];
    }

    public function search(string $keyword, int $maxResults = 10): array {
        $url = $this->baseUrl
             . '?q=' . urlencode($keyword)
             . '&maxResults=' . $maxResults
             . '&key=' . $this->apiKey;

        return $this->fetchJson($url);
    }

    public function getById(string $googleId): array {
        $url = $this->baseUrl . '/' . urlencode($googleId)
             . '?key=' . $this->apiKey;

        return $this->fetchJson($url);
    }

    private function fetchJson(string $url): array {
        $ctx = stream_context_create([
            'http' => [
                'timeout' => 10,
                'ignore_errors' => true
            ]
        ]);
        $response = file_get_contents($url, false, $ctx);
        if ($response === false) return [];

        // Kiểm tra HTTP status code
        $statusLine = $http_response_header[0] ?? '';
        if (!str_contains($statusLine, '200')) {
            // Xử lý rate limit (HTTP 429)
            if (str_contains($statusLine, '429')) {
                return ['error' => 'Quota API đã hết. Vui lòng thử lại sau.'];
            }
            return [];
        }

        return json_decode($response, true) ?? [];
    }
}