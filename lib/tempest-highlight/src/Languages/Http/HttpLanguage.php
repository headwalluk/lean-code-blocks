<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight\Languages\Http;

use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\BaseLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Http\Patterns\HttpAttributePattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Http\Patterns\HttpCommentPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Http\Patterns\HttpMethodPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Http\Patterns\HttpStatusPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Http\Patterns\HttpUrlPattern;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Http\Patterns\HttpVersionPattern;

class HttpLanguage extends BaseLanguage
{
    public function getName(): string
    {
        return 'http';
    }

    public function getAliases(): array
    {
        return ['https'];
    }

    public function getPatterns(): array
    {
        return [
            ...parent::getPatterns(),

            // HTTP Comments
            new HttpCommentPattern(),

            // Start Line: Methods (GET, POST)
            new HttpMethodPattern(),

            // Start Line: HTTP Version (HTTP/1.1, HTTP/2)
            new HttpVersionPattern(),

            // Start Line: URL/Path
            new HttpUrlPattern(),

            // Response: Status Codes (200, 404)
            new HttpStatusPattern(),

            // Headers: Attribute names
            new HttpAttributePattern(),
        ];
    }
}
