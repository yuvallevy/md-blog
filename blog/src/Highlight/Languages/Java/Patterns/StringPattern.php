<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java\Patterns;

use Blog\Highlight\Languages\Java\LexicalGrammar;
use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'return "hello";', output: '"hello"')]
#[PatternTest(input: 'return "say \\"hi\\"";', output: '"say \\"hi\\""')]
#[PatternTest(
    input: '"""
    hello %s
    """.formatted("world")',
    output: '"world"'
)]
final readonly class StringPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string {
        return LexicalGrammar::only(LexicalGrammar::STRING);
    }

    public function getTokenType(): TokenTypeEnum {
        return TokenTypeEnum::VALUE;
    }
}
