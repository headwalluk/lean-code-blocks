<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\TypeScript;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\JavaScriptLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\CombinedJsKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\TypeScript\Patterns\TsBuiltInTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\TypeScript\Patterns\TsDecoratorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\TypeScript\Patterns\TsGenericPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\TypeScript\Patterns\TsMethodPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\TypeScript\Patterns\TsTypeAnnotationPattern;

class TypeScriptLanguage extends JavaScriptLanguage
{
    private const array TS_KEYWORDS = [
        'type', 'declare', 'readonly', 'namespace', 'keyof', 'infer',
        'satisfies', 'abstract', 'is', 'module', 'override', 'asserts',
    ];

    #[Override]
    public function getName(): string
    {
        return 'ts';
    }

    #[Override]
    public function getAliases(): array
    {
        return ['typescript'];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new CombinedJsKeywordPattern(self::TS_KEYWORDS),
            new TsBuiltInTypePattern(),
            new TsTypeAnnotationPattern(),
            new TsDecoratorPattern(),
            new TsGenericPattern(),
            new TsMethodPattern(),
        ];
    }
}
