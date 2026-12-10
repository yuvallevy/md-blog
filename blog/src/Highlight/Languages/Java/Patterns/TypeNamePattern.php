<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java\Patterns;

use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

/**
 * By convention, only types and constants are capitalized in Java.
 */
#[PatternTest(input: 'private List<Foo> items;', output: ['List', 'Foo'])]
#[PatternTest(input: 'if (o instanceof Point(var x, var y))', output: 'Point')]
#[PatternTest(input: '@Override', output: null)]
final readonly class TypeNamePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string {
        return '@[\w$.]+(*SKIP)(*FAIL)|(?<![\w$])(?<match>[A-Z][\w$]*)';
    }

    public function getTokenType(): TokenTypeEnum {
        return TokenTypeEnum::TYPE;
    }
}
