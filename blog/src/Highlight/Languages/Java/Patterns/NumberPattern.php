<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java\Patterns;

use Tempest\Highlight\IsPattern;
use Tempest\Highlight\Pattern;
use Tempest\Highlight\PatternTest;
use Tempest\Highlight\Tokens\TokenTypeEnum;

#[PatternTest(input: 'var x = 12_345.67f;', output: '12_345.67f')]
#[PatternTest(input: '0xFF_FFL', output: '0xFF_FFL')]
#[PatternTest(input: '0b1010', output: '0b1010')]
#[PatternTest(input: '0x1.8p-3', output: '0x1.8p-3')]
#[PatternTest(input: 'x = .5e-10;', output: '.5e-10')]
#[PatternTest(input: 'x1', output: null)]
final readonly class NumberPattern implements Pattern
{
    use IsPattern;

    public function getPattern(): string {
        $hex = '0[xX][\da-fA-F_]*(?:\.[\da-fA-F_]*)?(?:[pP][+-]?\d[\d_]*)?[lLfFdD]?';
        $binary = '0[bB][01_]+[lL]?';
        $decimal = '(?:\d[\d_]*(?:\.[\d_]*)?|\.\d[\d_]*)(?:[eE][+-]?\d[\d_]*)?[lLfFdD]?';

        return "(?<![\\w\$])(?<match>{$hex}|{$binary}|{$decimal})(?![\\w\$])";
    }

    public function getTokenType(): TokenTypeEnum {
        return TokenTypeEnum::NUMBER;
    }
}
