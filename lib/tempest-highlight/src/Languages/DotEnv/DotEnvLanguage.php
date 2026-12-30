<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\DotEnv;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\DotEnv\Patterns\DotEnvCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\DotEnv\Patterns\DotEnvKeyPattern;

final class DotEnvLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'dotenv';
    }

    #[Override]
    public function getAliases(): array
    {
        return ['env'];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),
            new DotEnvKeyPattern(),
            new DotEnvCommentPattern(),
        ];
    }
}
