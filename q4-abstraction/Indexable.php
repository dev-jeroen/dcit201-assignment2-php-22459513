<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 4
declare(strict_types=1);

interface Indexable
{
    public function getSearchText(): string;

    /** @return string[] */
    public function getKeywords(): array;
}