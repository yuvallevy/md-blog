<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java\Patterns;

use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\Tokens\TokenTypeEnum;

/**
 * Matches a word that is only a keyword in certain contexts, and a regular identifier anywhere else.
 * `$before` and `$after` are regexes for what must surround the word for it to count as a keyword.
 */
final readonly class ContextualKeywordPattern implements Pattern
{
    use IsPattern;

    public function __construct(
        private string $keyword,
        private string $before = '',
        private string $after = '',
    ) {}

    public function getPattern(): string {
        return "/{$this->before}(?<![\\w\$.])(?<match>{$this->keyword})(?![\\w\$]){$this->after}/";
    }

    public function getTokenType(): TokenTypeEnum {
        return TokenTypeEnum::KEYWORD;
    }
}
