<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Document.php';
require_once __DIR__ . '/Indexable.php';

final class ReportGenerator
{
    /**
     * @param Document[] $documents
     */
    public function generateSummaryReport(array $documents): string
    {
        $lines = ['DOCUMENT SUMMARY REPORT'];
        $totalWords = 0;

        foreach ($documents as $doc) {
            $lines[] = '- ' . $doc->summary();
            $totalWords += $doc->wordCount();
        }

        $lines[] = sprintf('Total documents: %d | Total words: %d', count($documents), $totalWords);

        return implode("\n", $lines);
    }

    /**
     * @param Indexable[] $items
     * @return array<string, string[]>
     */
    public function buildSearchIndex(array $items): array
    {
        $index = [];
        foreach ($items as $item) {
            foreach ($item->getKeywords() as $keyword) {
                $index[$keyword] ??= [];
                if ($item instanceof Document) {
                    $label = $item->getTitle();
                } else {
                    $label = $item::class;
                }

                if (!in_array($label, $index[$keyword], true)) {
                    $index[$keyword][] = $label;
                }
            }
        }

        ksort($index);
        return $index;
    }
}