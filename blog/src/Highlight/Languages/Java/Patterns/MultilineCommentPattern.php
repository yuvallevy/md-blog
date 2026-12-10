<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java\Patterns;

use Blog\Highlight\Languages\Java\LexicalGrammar;
use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(
    input: 'bla; /**
 * hello
 */ foo',
    output: '/**
 * hello
 */'
)]
#[PatternTest(input: 'path("/api/*"); /* hello */', output: '/* hello */')]
final readonly class MultilineCommentPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string {
        return LexicalGrammar::only(LexicalGrammar::MULTILINE_COMMENT);
    }

    public function getTokenType(): TokenTypeEnum {
        return TokenTypeEnum::COMMENT;
    }
}
