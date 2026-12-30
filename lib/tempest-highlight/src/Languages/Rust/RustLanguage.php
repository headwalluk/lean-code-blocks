<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Rust;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns\RustAttributePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns\RustCharacterPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns\RustCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns\RustFunctionPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns\RustKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns\RustLifetimePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns\RustLiteralPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns\RustMacroPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns\RustNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns\RustOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns\RustPunctuationPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns\RustStringPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\Patterns\RustTypePattern;

final class RustLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'rust';
    }

    #[Override]
    public function getAliases(): array
    {
        return ['rs'];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new RustCommentPattern(),
            new RustAttributePattern(),
            new RustStringPattern(),
            new RustCharacterPattern(),
            new RustLifetimePattern(),
            new RustNumberPattern(),
            new RustLiteralPattern(),
            new RustKeywordPattern(),
            new RustTypePattern(),
            new RustMacroPattern(),
            new RustFunctionPattern(),
            new RustOperatorPattern(),
            new RustPunctuationPattern(),
        ];
    }
}
