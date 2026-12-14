<?php

namespace App\Helpers;

class TextSanitizer
{
    /**
     * Normalize double-encoded UTF-8 mojibake characters into clean UTF-8.
     */
    public static function cleanMojibake(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return $value;
        }

        $replacements = [
            "\xC3\xA2\xE2\x82\xAC\x22"         => "\u{2013}", // en-dash
            "\xC3\xA2\xE2\x82\xAC\xE2\x80\x9C" => "\u{2013}", // en-dash
            "\xC3\xA2\xE2\x82\xAC\xE2\x80\x9D" => "\u{2014}", // em-dash
            "\xC3\xA2\xE2\x84\xA2\xC2\xA2"     => "\u{2122}", // trademark
            "\xC3\xA2\xE2\x82\xAC\xC5\x93"     => "\u{201C}", // left double quote
            "\xC3\xA2\xE2\x82\xAC\x20"         => "\u{201D}", // right double quote
            "\xC3\xA2\xE2\x82\xAC\xE2\x84\xA2" => "\u{2019}", // right single quote
            "\xC3\xA2\xE2\x82\xAC\xCB\x9C"     => "\u{2018}", // left single quote
            "\xC3\x82\xC2\xAE"                 => "\u{00AE}", // registered
            "\xC3\xA2\xE2\x82\xAC\xC2\xA2"     => "\u{2022}", // bullet
        ];

        return strtr($value, $replacements);
    }
}