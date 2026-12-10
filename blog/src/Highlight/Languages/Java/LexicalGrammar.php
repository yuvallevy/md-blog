<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java;

/**
 * Regex fragments for the parts of Java whose contents must not be read as code.
 *
 * Tempest runs each pattern over the whole source independently, so a naive comment pattern would
 * mistake the string `"/api/*"` for the start of a comment, and a naive string pattern would pair up
 * the wrong quotes after a text block or `'"'`. To avoid that, `only` skips over all the other fragments.
 */
final class LexicalGrammar
{
    public const string SINGLELINE_COMMENT = '\/\/[^\n]*';
    public const string MULTILINE_COMMENT = '\/\*[\s\S]*?\*\/';
    public const string TEXT_BLOCK = '"""[^"\\\\]*+(?:(?:\\\\[\s\S]|"(?!""))[^"\\\\]*+)*+"""';
    public const string STRING = '"(?!"")(?:[^"\\\\\n]++|\\\\.)*+"';
    public const string CHAR = "'(?:[^'\\\\\\n]++|\\\\.)++'";

    private const array ALL = [
        self::SINGLELINE_COMMENT,
        self::MULTILINE_COMMENT,
        self::TEXT_BLOCK,
        self::STRING,
        self::CHAR,
    ];

    /**
     * Builds a regex that matches the given fragment, but not inside of any of the others.
     */
    public static function only(string $fragment): string {
        $others = implode('|', array_diff(self::ALL, [$fragment]));

        return "/(?:{$others})(*SKIP)(*FAIL)|(?<match>{$fragment})/";
    }
}
