<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections\PhpAttributeInstanceInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections\PhpAttributePlainInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections\PhpDocCommentInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\ClassPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\CombinedKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\MultilineSingleDocCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\NewObjectPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PhpAsymmetricPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\SinglelineCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\TypeForVariablePattern;

final class PhpTypeLanguage extends BaseLanguage
{
    private const array KEYWORDS = [
        'public', 'private', 'protected',
        'null', 'true', 'false',
        'new', 'readonly',
    ];

    public function getName(): string
    {
        return 'phptype';
    }

    #[Override]
    public function getInjections(): array
    {
        return [
            ...parent::getInjections(),
            new PhpAttributePlainInjection(),
            new PhpAttributeInstanceInjection(),
            new PhpDocCommentInjection(),
        ];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),

            // COMMENTS
            new MultilineSingleDocCommentPattern(),
            new SinglelineCommentPattern(),

            new CombinedKeywordPattern(self::KEYWORDS),

            new TypeForVariablePattern(),
            new ClassPropertyPattern(),
            new NewObjectPattern(),
            new PhpAsymmetricPropertyPattern(),
        ];
    }
}
