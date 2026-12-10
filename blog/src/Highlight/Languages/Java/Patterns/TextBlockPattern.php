<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java\Patterns;

use Blog\Highlight\Languages\Java\LexicalGrammar;
use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(
    input: 'var s = """
    say "hello"
    """;',
    output: '"""
    say "hello"
    """'
)]
final readonly class TextBlockPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string {
        return LexicalGrammar::only(LexicalGrammar::TEXT_BLOCK);
    }

    public function getTokenType(): TokenTypeEnum {
        return TokenTypeEnum::VALUE;
    }
}
