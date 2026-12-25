<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Document.php';
require_once __DIR__ . '/Indexable.php';

final class TextDocument extends Document implements Indexable
{
    public function __construct(
        string $title,
        string $author,
        string $createdAt,
        private string $body
    ) {
        parent::__construct($title, $author, $createdAt);
    }

    public function getType(): string
    {
        return 'TextDocument';
    }

    public function wordCount(): int
    {
        $trimmed = trim($this->body);
        if ($trimmed === '') {
            return 0;
        }

        return str_word_count($trimmed);
    }

    public function render(): string
    {
        return "=== {$this->title} ===\n{$this->body}";
    }

    public function getSearchText(): string
    {
        return "{$this->title} {$this->author} {$this->body}";
    }

    /** @return string[] */
    public function getKeywords(): array
    {
        $words = preg_split('/\W+/', strtolower($this->getSearchText()), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $filtered = array_filter($words, static fn(string $w): bool => strlen($w) >= 4);

        return array_values(array_unique($filtered));
    }
}