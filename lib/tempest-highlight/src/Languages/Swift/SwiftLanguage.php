<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Swift;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Swift\Patterns\SwiftAttributePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Swift\Patterns\SwiftFunctionPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Swift\Patterns\SwiftKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Swift\Patterns\SwiftLiteralPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Swift\Patterns\SwiftMultilineCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Swift\Patterns\SwiftMultilineStringPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Swift\Patterns\SwiftNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Swift\Patterns\SwiftSinglelineCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Swift\Patterns\SwiftStringPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Swift\Patterns\SwiftTypeAnnotationPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Swift\Patterns\SwiftTypeDeclarationPattern;

class SwiftLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'swift';
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),

            // KEYWORDS
            new SwiftKeywordPattern(),

            // ATTRIBUTES
            new SwiftAttributePattern(),

            // TYPES
            new SwiftTypeDeclarationPattern(),
            new SwiftTypeAnnotationPattern(),

            // PROPERTIES
            new SwiftFunctionPattern(),

            // COMMENTS
            new SwiftMultilineCommentPattern(),
            new SwiftSinglelineCommentPattern(),

            // NUMBERS
            new SwiftNumberPattern(),

            // LITERALS
            new SwiftLiteralPattern(),

            // VALUES
            new SwiftMultilineStringPattern(),
            new SwiftStringPattern(),
        ];
    }
}
