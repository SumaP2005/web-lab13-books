<?php
namespace App;

/**
 * The only class that talks to the outside world. Open Library needs no API key.
 */
class LibraryClient
{
    private const URL = 'https://openlibrary.org/search.json';

    public function search(string $query): array
    {
        $url = self::URL . '?' . http_build_query([
            'q'      => $query,
            'limit'  => 10,
            'fields' => 'title,author_name,first_publish_year',
        ]);
        $context = stream_context_create(['http' => [
            'timeout'       => 15,
            'ignore_errors' => true,
            'user_agent'    => 'web-lab13-books (student project)',
        ]]);
        $body = @file_get_contents($url, false, $context);
        if ($body === false) {
            throw new \RuntimeException('The library API cannot be reached.');
        }
        $data = json_decode($body, true);
        if (!is_array($data)) {
            throw new \RuntimeException('The library API sent no JSON.');
        }
        return $data;
    }
}
