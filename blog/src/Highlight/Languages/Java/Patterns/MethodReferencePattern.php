<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java\Patterns;

use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'String::length', output: 'length')]
final readonly class MethodReferencePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string {
        return '::\s*(?<match>[A-Za-z_$][\w$]*)';
    }

    public function getTokenType(): TokenTypeEnum {
        return TokenTypeEnum::PROPERTY;
    }
}
