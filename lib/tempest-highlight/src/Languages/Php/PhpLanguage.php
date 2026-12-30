<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Php;

use Override;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections\PhpAttributeInstanceInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections\PhpAttributePlainInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections\PhpDocCommentInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections\PhpFunctionParametersInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Injections\PhpHeredocInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\AttributeTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\CastPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\CatchTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\ClassNamePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\ClassPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\ClassResolutionPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\ClosureDebugPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\CombinedKeywordPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\ConstantNamePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\ConstantPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\ConstantTypesPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\DoubleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\EnumBackedTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\EnumCasePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\ExtendsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\FunctionCallPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\FunctionNamePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\GroupedTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\ImplementsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\InlineNamespacePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\InstanceOfPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\MultilineSingleDocCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\NamedArgumentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\NamespacePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\NestedFunctionCallPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\NewObjectPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\OperatorPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PhpAsymmetricPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PhpCloseTagPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PhpOpenTagPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PropertyAccessPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PropertyHookGetPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PropertyHookSetParameterTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PropertyHookSetPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\PropertyTypesPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\ReturnTypePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\ShortFunctionReferencePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\SinglelineCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\SingleQuoteValuePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\StaticClassCallPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\StaticPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\UntypedClassPropertyPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\UseAsPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\UseFunctionNamePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\UseFunctionPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\UsePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\Patterns\VariablePattern;

class PhpLanguage extends BaseLanguage
{
    private const array KEYWORDS = [
        'null', 'parent', 'true', 'false', '__halt_compiler',
        'abstract', 'and', 'as', 'break', 'callable', 'case',
        'catch', 'class', 'clone', 'const', 'continue', 'declare',
        'default', 'die', 'do', 'echo', 'else', 'elseif', 'empty',
        'enum', 'enddeclare', 'endfor', 'endforeach', 'endif',
        'endswitch', 'endwhile', 'eval', 'exit', 'extends', 'final',
        'finally', 'fn', 'for', 'foreach', 'function', 'global',
        'goto', 'if', 'implements', 'include', 'include_once',
        'instanceof', 'insteadof', 'interface', 'isset', 'list',
        'match', 'namespace', 'new', 'or', 'print', 'private',
        'protected', 'public', 'readonly', 'require', 'require_once',
        'return', 'static', 'switch', 'throw', 'trait', 'try',
        'unset', 'use', 'while', 'xor', 'yield', 'yield from',
    ];

    public function getName(): string
    {
        return 'php';
    }

    #[Override]
    public function getInjections(): array
    {
        return [
            ...parent::getInjections(),
            new PhpHeredocInjection(),
            new PhpDocCommentInjection(),
            new PhpAttributePlainInjection(),
            new PhpAttributeInstanceInjection(),
            new PhpFunctionParametersInjection(),
        ];
    }

    #[Override]
    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),

            new CastPattern(),

            new PhpOpenTagPattern(),
            new PhpCloseTagPattern(),
            new UseFunctionNamePattern(),
            new UseFunctionPattern(),
            new ClassNamePattern(),
            new NamedArgumentPattern(),
            new OperatorPattern('&&'),
            new OperatorPattern('\|\|'),
            new OperatorPattern('<=>'),
            new OperatorPattern('\?'),
            new FunctionNamePattern(),

            // KEYWORDS
            new PhpAsymmetricPropertyPattern(),
            new CombinedKeywordPattern(self::KEYWORDS),
            new ClassResolutionPattern(),
            new ShortFunctionReferencePattern(),
            new PropertyHookSetPattern(),
            new PropertyHookGetPattern(),
            new InlineNamespacePattern(),

            // COMMENTS
            new MultilineSingleDocCommentPattern(),
            new SinglelineCommentPattern(),

            // TYPES
            new AttributeTypePattern(),
            new ImplementsPattern(),
            new ExtendsPattern(),
            new UsePattern(),
            new NamespacePattern(),
            new PropertyTypesPattern(),
            new ConstantTypesPattern(),
            new ReturnTypePattern(),
            new StaticClassCallPattern(),
            new NewObjectPattern(),
            new InstanceOfPattern(),
            new UseAsPattern(),
            new CatchTypePattern(),
            new EnumBackedTypePattern(),
            new GroupedTypePattern(),
            new PropertyHookSetParameterTypePattern(),
            new ClosureDebugPattern(),

            // PROPERTIES
            new ClassPropertyPattern(),
            new PropertyAccessPattern(),
            new NestedFunctionCallPattern(),
            new FunctionCallPattern(),
            new ConstantPropertyPattern(),
            new ConstantNamePattern(),
            new UntypedClassPropertyPattern(),
            new EnumCasePattern(),
            new StaticPropertyPattern(),

            // VARIABLES
            new VariablePattern(),

            // VALUES
            new SingleQuoteValuePattern(),
            new DoubleQuoteValuePattern(),
        ];
    }
}
