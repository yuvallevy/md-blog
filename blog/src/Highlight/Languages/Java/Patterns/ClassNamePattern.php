<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java\Patterns;

use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'public class UserService', output: 'UserService')]
#[PatternTest(input: 'record Point(int x, int y) {}', output: 'Point')]
#[PatternTest(input: 'Object record = null;', output: null)]
final readonly class ClassNamePattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string {
        return '(?<![\w$.])(?:class|interface|enum|record(?=\s+[\w$]+\s*[<(]))\s+(?<match>[A-Za-z_$][\w$]*)';
    }

    public function getTokenType(): TokenTypeEnum {
        return TokenTypeEnum::TYPE;
    }
}
