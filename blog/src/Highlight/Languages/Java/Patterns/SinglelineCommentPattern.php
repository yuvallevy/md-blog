<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java\Patterns;

use Blog\Highlight\Languages\Java\LexicalGrammar;
use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '// foo', output: '// foo')]
#[PatternTest(input: '/// Markdown *documentation*', output: '/// Markdown *documentation*')]
#[PatternTest(input: '"https://example.com"', output: null)]
final readonly class SinglelineCommentPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string {
        return LexicalGrammar::only(LexicalGrammar::SINGLELINE_COMMENT);
    }

    public function getTokenType(): TokenTypeEnum {
        return TokenTypeEnum::COMMENT;
    }
}
