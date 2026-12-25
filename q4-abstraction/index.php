<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/TextDocument.php';
require_once __DIR__ . '/SpreadsheetDocument.php';
require_once __DIR__ . '/ReportGenerator.php';

$notes = new TextDocument(
    'DCIT 201 OOP Notes',
    'Jeroen Nii Atchere Cobblah',
    '2026-12-25',
    'Abstract classes define shared state and template methods while interfaces enforce contracts.'
);

$grades = new SpreadsheetDocument(
    'Semester Scores',
    'Jeroen Nii Atchere Cobblah',
    '2026-12-25',
    [
        ['Course', 'Score'],
        ['DCIT 201', 84.5],
        ['STAT 112', 72.0],
    ]
);

$generator = new ReportGenerator();
echo $generator->generateSummaryReport([$notes, $grades]) . "\n\n";

echo $notes->render() . "\n\n";
echo $grades->render() . "\n\n";

$index = $generator->buildSearchIndex([$notes, $grades]);
echo 'Indexed "abstract": ' . implode(', ', $index['abstract'] ?? []) . "\n";
echo 'Indexed "dcit": ' . implode(', ', $index['dcit'] ?? []) . "\n";

try {
    new ReflectionClass(Document::class)->newInstanceArgs(['Bad', 'Author', '2026-12-25']);
} catch (Throwable $e) {
    echo 'Abstract instantiation blocked: ' . $e->getMessage() . "\n";
}