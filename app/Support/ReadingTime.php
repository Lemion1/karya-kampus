<?php

namespace App\Support;

readonly class ReadingTime
{
    public int $minutes;

    public function __construct(string $content)
    {
        $wordCount = str_word_count(strip_tags($content));
        $this->minutes = max(1, (int) ceil($wordCount / 200));
    }
}
