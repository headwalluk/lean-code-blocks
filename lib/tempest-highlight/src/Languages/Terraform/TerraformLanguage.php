<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Terraform;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Bash\Patterns\BashCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Bash\Patterns\BashNumberPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Css\Patterns\CssCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\Patterns\JsSinglelineCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\DoubleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terraform\Patterns\TerraformBlockTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terraform\Patterns\TerraformBooleanPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terraform\Patterns\TerraformHeredocPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terraform\Patterns\TerraformInterpolationPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terraform\Patterns\TerraformKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terraform\Patterns\TerraformOperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terraform\Patterns\TerraformPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terraform\Patterns\TerraformTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terraform\Patterns\TerraformVariablePattern;

class TerraformLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'terraform';
    }

    #[Override]
    public function getAliases(): array
    {
        return ['tf', 'hcl', 'terragrunt'];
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

            // COMMENTS
            new CssCommentPattern(),
            new BashCommentPattern(),
            new JsSinglelineCommentPattern(),

            // VALUES
            new TerraformHeredocPattern(),
            new DoubleQuoteValuePattern(),

            // BLOCK TYPES
            new TerraformBlockTypePattern(),

            // KEYWORDS
            new TerraformKeywordPattern(),

            // TYPES
            new TerraformTypePattern(),

            // BOOLEANS
            new TerraformBooleanPattern(),

            // VARIABLES
            new TerraformVariablePattern(),

            // INTERPOLATION
            new TerraformInterpolationPattern(),

            // PROPERTIES
            new TerraformPropertyPattern(),

            // OPERATORS
            new TerraformOperatorPattern(),

            // NUMBERS
            new BashNumberPattern(),
        ];
    }
}
