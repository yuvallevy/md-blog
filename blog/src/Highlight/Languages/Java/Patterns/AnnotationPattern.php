<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java\Patterns;

use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: '@Override', output: 'Override')]
#[PatternTest(input: '@Table.Column(name = "id")', output: 'Table.Column')]
#[PatternTest(input: 'public @interface Foo', output: null)]
final readonly class AnnotationPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string {
        return '@(?!interface\b)(?<match>[A-Za-z_$][\w$]*(?:\.[A-Za-z_$][\w$]*)*)';
    }

    public function getTokenType(): TokenTypeEnum {
        return TokenTypeEnum::ATTRIBUTE;
    }
}
