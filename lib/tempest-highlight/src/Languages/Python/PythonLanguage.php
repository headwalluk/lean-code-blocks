<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Python;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\DoubleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\SingleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Python\Patterns\PyArgumentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Python\Patterns\PyBuiltinPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Python\Patterns\PyClassNamePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Python\Patterns\PyCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Python\Patterns\PyDecoratorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Python\Patterns\PyFunctionPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Python\Patterns\PyKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Python\Patterns\PyLogicalValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Python\Patterns\PyNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Python\Patterns\PyOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Python\Patterns\PyTripleDoubleQuoteStringPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Python\Patterns\PyTripleSingleQuoteStringPattern;

class PythonLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'python';
    }

    #[Override]
    public function getAliases(): array
    {
        return ['py'];
    }

    #[Override]
    public function getInjections(): array
    {
        return [
            ...parent::getInjections(),
        ];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),

            // KEYWORDS
            new PyKeywordPattern(),

            // PROPERTY
            new PyClassNamePattern(),
            new PyDecoratorPattern(),
            new PyFunctionPattern(),

            // TYPES
            new PyBuiltinPattern(),

            // COMMENTS
            new PyCommentPattern(),

            // NUMBERS
            new PyNumberPattern(),

            // LITERALS
            new PyLogicalValuePattern(),

            // OPERATORS
            new PyOperatorPattern(),

            // VALUES
            new SingleQuoteValuePattern(),
            new DoubleQuoteValuePattern(),
            new PyTripleDoubleQuoteStringPattern(),
            new PyTripleSingleQuoteStringPattern(),

            // VARIABLES
            new PyArgumentPattern(),
        ];
    }
}
