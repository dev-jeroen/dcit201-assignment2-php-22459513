<?php
// Jeroen Nii Atchere Cobblah | 22459513 | Question 4
declare(strict_types=1);

abstract class Document
{
    public function __construct(
        protected string $title,
        protected string $author,
        protected readonly string $createdAt
    ) {
        if (trim($this->title) === '') {
            throw new InvalidArgumentException('Document title cannot be empty.');
        }

        if (trim($this->author) === '') {
            throw new InvalidArgumentException('Document author cannot be empty.');
        }
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function getAuthor(): string
    {
        return $this->author;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }

    abstract public function getType(): string;

    abstract public function wordCount(): int;

    abstract public function render(): string;

    public function summary(): string
    {
        return sprintf(
            '[%s] "%s" by %s (%d words, created %s)',
            $this->getType(),
            $this->title,
            $this->author,
            $this->wordCount(),
            $this->createdAt
        );
    }
}