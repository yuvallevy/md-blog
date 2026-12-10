<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java\Patterns;

use Blog\Highlight\Languages\Java\LexicalGrammar;
use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: "char c = '\\n';", output: "'\\n'")]
#[PatternTest(input: "char c = '\\'';", output: "'\\''")]
#[PatternTest(input: "f(\"don't\", 'x')", output: "'x'")]
final readonly class CharPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string {
        return LexicalGrammar::only(LexicalGrammar::CHAR);
    }

    public function getTokenType(): TokenTypeEnum {
        return TokenTypeEnum::VALUE;
    }
}
