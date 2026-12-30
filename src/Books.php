<?php
namespace App;

/**
 * Pure functions: no network, no database – easy to test.
 */
class Books
{
    /** ["A", "B"] -> "A, B" */
    public static function authors(array $names): string
    {
        return $names === [] ? 'Unknown author' : implode(', ', $names);
    }

    /** The raw Open Library answer -> only what the page needs. */
    public static function summarize(array $raw): array
    {
        if (!isset($raw['docs']) || !is_array($raw['docs'])) {
            throw new \InvalidArgumentException('The API answer has no list of books.');
        }

        $books = [];
        foreach ($raw['docs'] as $doc) {
            if (!isset($doc['title'])) {
                continue;
            }
            $books[] = [
                'title'  => $doc['title'],
                'author' => self::authors($doc['author_name'] ?? []),
                'year'   => $doc['first_publish_year'] ?? null,
            ];
        }
        return $books;
    }
}
