<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubyCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubyConstantPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubyHashKeyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubyHeredocPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubyKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubyLiteralPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubyMethodNamePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubyNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubyOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubyPercentLiteralPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubyRegexPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubyStringPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubySymbolPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\Patterns\RubyVariablePattern;

class RubyLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'ruby';
    }

    #[Override]
    public function getAliases(): array
    {
        return ['rb'];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),

            // COMMENTS
            new RubyCommentPattern(),

            // VALUES
            new RubyHeredocPattern(),
            new RubyPercentLiteralPattern(),
            new RubyStringPattern(),
            new RubyRegexPattern(),

            // PROPERTIES
            new RubyMethodNamePattern(),
            new RubyHashKeyPattern(),

            // KEYWORDS
            new RubyKeywordPattern(),

            // TYPES
            new RubyConstantPattern(),

            // LITERALS
            new RubyLiteralPattern(),
            new RubySymbolPattern(),

            // VARIABLES
            new RubyVariablePattern(),

            // NUMBERS
            new RubyNumberPattern(),

            // OPERATORS
            new RubyOperatorPattern(),
        ];
    }
}
