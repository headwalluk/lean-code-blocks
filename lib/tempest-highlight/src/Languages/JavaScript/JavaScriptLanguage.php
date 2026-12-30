<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Injections\JsDocInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\CombinedJsKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsClassNamePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsDoubleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsMethodPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsMultilineCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsNewObjectPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsObjectPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsSinglelineCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsSingleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsStaticClassPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsStaticPropertyPattern;

class JavaScriptLanguage extends BaseLanguage
{
    private const array KEYWORDS = [
        'set', 'of', 'get', 'from', 'eval', 'async', 'as', 'break',
        'case', 'catch', 'class', 'const', 'continue', 'debugger',
        'default', 'delete', 'do', 'else', 'export', 'extends',
        'false', 'finally', 'for', 'function', 'if', 'import', 'in',
        'instanceof', 'new', 'null', 'return', 'super', 'switch',
        'this', 'throw', 'true', 'try', 'typeof', 'var', 'void',
        'while', 'with', 'let', 'static', 'yield', 'await', 'enum',
        'implements', 'interface', 'package', 'private', 'protected',
        'public', 'constructor',
    ];

    public function getName(): string
    {
        return 'js';
    }

    #[Override]
    public function getAliases(): array
    {
        return [
            'javascript',
            'node',
        ];
    }

    #[Override]
    public function getInjections(): array
    {
        return [
            ...parent::getInjections(),
            new JsDocInjection(),
        ];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new CombinedJsKeywordPattern(self::KEYWORDS),

            // COMMENTS
            new JsMultilineCommentPattern(),
            new JsSinglelineCommentPattern(),

            // TYPES
            new JsClassNamePattern(),
            new JsNewObjectPattern(),
            new JsStaticClassPattern(),

            // PROPERTIES
            new JsPropertyPattern(),
            new JsObjectPropertyPattern(),
            new JsMethodPattern(),
            new JsStaticPropertyPattern(),

            // VALUES
            new JsSingleQuoteValuePattern(),
            new JsDoubleQuoteValuePattern(),
        ];
    }
}
