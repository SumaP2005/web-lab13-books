<?php
namespace Tests;

use App\Books;
use PHPUnit\Framework\TestCase;

class BooksTest extends TestCase
{
    public function test_summarize_keeps_only_what_the_page_needs(): void
    {
        $raw = ['numFound' => 1, 'docs' => [
            ['title' => 'Dune', 'author_name' => ['Frank Herbert'], 'first_publish_year' => 1965, 'key' => 'x'],
        ]];

        $this->assertSame(
            [['title' => 'Dune', 'author' => 'Frank Herbert', 'year' => 1965]],
            Books::summarize($raw)
        );
    }

    public function test_summarize_handles_missing_author_and_year(): void
    {
        $result = Books::summarize(['docs' => [['title' => 'Old book']]]);

        $this->assertSame('Unknown author', $result[0]['author']);
        $this->assertNull($result[0]['year']);
    }

    public function test_summarize_returns_empty_list_when_nothing_is_found(): void
    {
        $this->assertSame([], Books::summarize(['docs' => []]));
    }

    public function test_summarize_rejects_an_answer_without_books(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        Books::summarize(['error' => true]);
    }
}
