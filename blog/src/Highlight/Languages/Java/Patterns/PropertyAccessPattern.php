<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java\Patterns;

use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'foo.bar', output: 'bar')]
#[PatternTest(input: 'foo.bar.baz', output: ['bar', 'baz'])]
#[PatternTest(input: 'String...args', output: null)]
final readonly class PropertyAccessPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string {
        return '@[\w$.]+(*SKIP)(*FAIL)|(?<!\.)\.(?<match>[A-Za-z_$][\w$]*+)(?!\()';
    }

    public function getTokenType(): TokenTypeEnum {
        return TokenTypeEnum::PROPERTY;
    }
}
