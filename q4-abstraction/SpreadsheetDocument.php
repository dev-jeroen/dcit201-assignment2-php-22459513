<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Document.php';
require_once __DIR__ . '/Indexable.php';

final class SpreadsheetDocument extends Document implements Indexable
{
    /**
     * @param array<int, array<int, string|int|float>> $rows
     */
    public function __construct(
        string $title,
        string $author,
        string $createdAt,
        private array $rows
    ) {
        parent::__construct($title, $author, $createdAt);
    }

    public function getType(): string
    {
        return 'SpreadsheetDocument';
    }

    public function wordCount(): int
    {
        $total = 0;
        foreach ($this->rows as $row) {
            foreach ($row as $cell) {
                $text = trim((string) $cell);
                if ($text !== '') {
                    $total += count(preg_split('/\s+/', $text) ?: []);
                }
            }
        }

        return $total;
    }

    public function render(): string
    {
        $lines = ["=== {$this->title} ==="];
        foreach ($this->rows as $row) {
            $lines[] = implode(' | ', array_map(static fn($v): string => (string) $v, $row));
        }

        return implode("\n", $lines);
    }

    public function getSearchText(): string
    {
        $parts = [$this->title, $this->author];
        foreach ($this->rows as $row) {
            foreach ($row as $cell) {
                $parts[] = (string) $cell;
            }
        }

        return implode(' ', $parts);
    }

    /** @return string[] */
    public function getKeywords(): array
    {
        $words = preg_split('/\W+/', strtolower($this->getSearchText()), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $filtered = array_filter($words, static fn(string $w): bool => strlen($w) >= 3);

        return array_values(array_unique($filtered));
    }
}