<?php

declare(strict_types=1);

namespace MadCat34\Test;

/**
 * Turns a text into a URL slug: lowercase ASCII words joined by a separator.
 */
final class Slugger
{
    public function __construct(private readonly string $separator = '-')
    {
    }

    public function slug(string $text): string
    {
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
        $words = preg_split('/[^a-z0-9]+/', strtolower($ascii === false ? $text : $ascii), -1, PREG_SPLIT_NO_EMPTY);

        return implode($this->separator, $words === false ? [] : $words);
    }
}
