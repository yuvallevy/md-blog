<?php

declare(strict_types=1);

namespace Blog\Highlight\Languages\Java;

use Blog\Highlight\Languages\Java\Patterns\AnnotationPattern;
use Blog\Highlight\Languages\Java\Patterns\CharPattern;
use Blog\Highlight\Languages\Java\Patterns\ClassNamePattern;
use Blog\Highlight\Languages\Java\Patterns\ContextualKeywordPattern;
use Blog\Highlight\Languages\Java\Patterns\FunctionCallPattern;
use Blog\Highlight\Languages\Java\Patterns\KeywordPattern;
use Blog\Highlight\Languages\Java\Patterns\MethodReferencePattern;
use Blog\Highlight\Languages\Java\Patterns\MultilineCommentPattern;
use Blog\Highlight\Languages\Java\Patterns\NumberPattern;
use Blog\Highlight\Languages\Java\Patterns\OperatorPattern;
use Blog\Highlight\Languages\Java\Patterns\PropertyAccessPattern;
use Blog\Highlight\Languages\Java\Patterns\SinglelineCommentPattern;
use Blog\Highlight\Languages\Java\Patterns\StringPattern;
use Blog\Highlight\Languages\Java\Patterns\TextBlockPattern;
use Blog\Highlight\Languages\Java\Patterns\TypeNamePattern;
use Tempest\Highlight\Languages\Base\BaseLanguage;

/**
 * Up to date with Java 27, including preview features.
 */
final class JavaLanguage extends BaseLanguage
{
    // `sealed` and `non-sealed` must come before either a type declaration or another modifier.
    private const string BEFORE_TYPE_DECLARATION =
        '(?=\s+(?:public|protected|private|abstract|static|strictfp|class|interface)\b)';

    public function getName(): string {
        return 'java';
    }

    public function getPatterns(): array {
        return [
            ...parent::getPatterns(),

            new OperatorPattern('->'),
            new OperatorPattern('::'),
            new OperatorPattern('&&'),
            new OperatorPattern('||'),
            new OperatorPattern('=='),
            new OperatorPattern('!='),
            new OperatorPattern('<='),
            new OperatorPattern('>='),

            // KEYWORDS
            new KeywordPattern('_'),
            new KeywordPattern('abstract'),
            new KeywordPattern('assert'),
            new KeywordPattern('boolean'),
            new KeywordPattern('break'),
            new KeywordPattern('byte'),
            new KeywordPattern('case'),
            new KeywordPattern('catch'),
            new KeywordPattern('char'),
            new KeywordPattern('class'),
            new KeywordPattern('const'),
            new KeywordPattern('continue'),
            new KeywordPattern('default'),
            new KeywordPattern('do'),
            new KeywordPattern('double'),
            new KeywordPattern('else'),
            new KeywordPattern('enum'),
            new KeywordPattern('extends'),
            new KeywordPattern('false'),
            new KeywordPattern('final'),
            new KeywordPattern('finally'),
            new KeywordPattern('float'),
            new KeywordPattern('for'),
            new KeywordPattern('goto'),
            new KeywordPattern('if'),
            new KeywordPattern('implements'),
            new KeywordPattern('import'),
            new KeywordPattern('instanceof'),
            new KeywordPattern('int'),
            new KeywordPattern('interface'),
            new KeywordPattern('long'),
            new KeywordPattern('native'),
            new KeywordPattern('new'),
            new KeywordPattern('null'),
            new KeywordPattern('package'),
            new KeywordPattern('private'),
            new KeywordPattern('protected'),
            new KeywordPattern('public'),
            new KeywordPattern('return'),
            new KeywordPattern('short'),
            new KeywordPattern('static'),
            new KeywordPattern('strictfp'),
            new KeywordPattern('super'),
            new KeywordPattern('switch'),
            new KeywordPattern('synchronized'),
            new KeywordPattern('this'),
            new KeywordPattern('throw'),
            new KeywordPattern('throws'),
            new KeywordPattern('transient'),
            new KeywordPattern('true'),
            new KeywordPattern('try'),
            new KeywordPattern('void'),
            new KeywordPattern('volatile'),
            new KeywordPattern('while'),

            // CONTEXTUAL KEYWORDS
            new ContextualKeywordPattern('non-sealed', after: self::BEFORE_TYPE_DECLARATION),
            new ContextualKeywordPattern('sealed', after: self::BEFORE_TYPE_DECLARATION),
            new ContextualKeywordPattern('permits', after: '(?=\s+(?!instanceof\b)[A-Za-z_$@])'),
            new ContextualKeywordPattern('record', after: '(?=\s+[A-Za-z_$][\w$]*\s*[<(])'),
            new ContextualKeywordPattern('var', after: '(?=\s+[A-Za-z_$])'),
            // A guard, i.e. somewhere between `case` and the arrow or colon, and not the name of a variable.
            new ContextualKeywordPattern(
                'when',
                before: '\bcase\s+(?:(?!->)[^;:{}])+?[\w$)]\s+',
                after: '(?!\s*(?:->|[:,)]))',
            ),
            // A statement, i.e. not the left side of an assignment or any other operator.
            new ContextualKeywordPattern('yield', after: '(?=\s+(?!!=)[^\s=;,.)\]*\/%&|^<>?:])'),

            // MODULE KEYWORDS
            new ContextualKeywordPattern('open', after: '(?=\s+module\s)'),
            // Can be either a declaration or an import.
            new ContextualKeywordPattern('module', after: '(?=\s+[A-Za-z_$][\w$.]*\s*[{;])'),
            new ContextualKeywordPattern('requires', after: '(?=\s+(?:(?:transitive|static)\s+)*[\w$.]+\s*;)'),
            new ContextualKeywordPattern('transitive', before: '\brequires\s+(?:static\s+)?', after: '(?=\s+[A-Za-z_$])'),
            new ContextualKeywordPattern('exports', after: '(?=\s+[\w$.]+(?:\s*;|\s+to\s))'),
            new ContextualKeywordPattern('opens', after: '(?=\s+[\w$.]+(?:\s*;|\s+to\s))'),
            new ContextualKeywordPattern('to', before: '\b(?:exports|opens)\s+[\w$.]+\s+'),
            new ContextualKeywordPattern('uses', after: '(?=\s+[\w$.]+\s*;)'),
            new ContextualKeywordPattern('provides', after: '(?=\s+[\w$.]+\s+with\s)'),
            new ContextualKeywordPattern('with', before: '\bprovides\s+[\w$.]+\s+'),

            // COMMENTS
            new MultilineCommentPattern(),
            new SinglelineCommentPattern(),

            // TYPES
            new AnnotationPattern(),
            new ClassNamePattern(),
            new TypeNamePattern(),

            // PROPERTIES
            new FunctionCallPattern(),
            new MethodReferencePattern(),
            new PropertyAccessPattern(),

            // VALUES
            new NumberPattern(),
            new TextBlockPattern(),
            new StringPattern(),
            new CharPattern(),
        ];
    }
}
