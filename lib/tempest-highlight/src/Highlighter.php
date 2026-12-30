<?php

declare(strict_types=1);

namespace Lean_Code_Blocks\Tempest\Highlight;

use ReflectionClass;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Apache\ApacheLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Base\Injections\GutterInjection;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Bash\BashLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\BBCode\BBCodeLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Blade\BladeLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\C\CLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Cpp\CppLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\CSharp\CSharpLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Css\CssLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Diff\DiffLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\DocComment\DocCommentLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Dockerfile\DockerfileLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\DotEnv\DotEnvLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Gdscript\GdscriptLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Go\GoLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Graphql\GraphqlLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Html\HtmlLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Http\HttpLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ini\IniLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Java\JavaLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\JavaScript\JavaScriptLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Json\JsonLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Jsx\JsxLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Kotlin\KotlinLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Markdown\MarkdownLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Nginx\NginxLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Php\PhpLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Python\PythonLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Ruby\RubyLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Rust\RustLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Scss\ScssLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sema\SemaLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Sql\SqlLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Svelte\SvelteLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Swift\SwiftLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terminal\TerminalLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Terraform\TerraformLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Text\TextLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Toml\TomlLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Tsx\TsxLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Twig\TwigLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\TypeScript\TypeScriptLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Vue\VueLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Xml\XmlLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Languages\Yaml\YamlLanguage;
use Lean_Code_Blocks\Tempest\Highlight\Themes\CssTheme;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\DynamicTokenType;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\GroupTokens;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\ParseTokens;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\RenderTokens;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\ShiftTokens;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\Token;
use Lean_Code_Blocks\Tempest\Highlight\Tokens\TokenTypeEnum;

final class Highlighter
{
    private array $languages = [];
    private ?GutterInjection $gutterInjection = null;
    private ?Language $currentLanguage = null;
    private bool $isNested = false;
    private readonly ParseTokens $parseTokens;
    private readonly GroupTokens $groupTokens;
    private readonly ShiftTokens $shiftTokens;
    private readonly RenderTokens $renderTokens;
    private array $patterns = [];
    private array $afterInjections = [];
    /** @var array<int, Injection[]> */
    private array $beforeInjectionsCache = [];
    /** @var array<int, Injection[]> */
    private array $afterInjectionsCache = [];
    private ?self $nestedHighlighter = null;

    public function __construct(
        public readonly Theme $theme = new CssTheme(),
        public readonly Language|null $fallbackLanguage = new TextLanguage(),
    ) {
        $this->addLanguage(new ApacheLanguage())
            ->addLanguage(new BashLanguage())
            ->addLanguage(new BBCodeLanguage())
            ->addLanguage(new BladeLanguage())
            ->addLanguage(new CSharpLanguage())
            ->addLanguage(new CLanguage())
            ->addLanguage(new CppLanguage())
            ->addLanguage(new CssLanguage())
            ->addLanguage(new DiffLanguage())
            ->addLanguage(new DocCommentLanguage())
            ->addLanguage(new DockerfileLanguage())
            ->addLanguage(new GdscriptLanguage())
            ->addLanguage(new GoLanguage())
            ->addLanguage(new GraphqlLanguage())
            ->addLanguage(new HtmlLanguage())
            ->addLanguage(new HttpLanguage())
            ->addLanguage(new JavaLanguage())
            ->addLanguage(new JavaScriptLanguage())
            ->addLanguage(new JsonLanguage())
            ->addLanguage(new KotlinLanguage())
            ->addLanguage(new MarkdownLanguage())
            ->addLanguage(new NginxLanguage())
            ->addLanguage(new PhpLanguage())
            ->addLanguage(new PythonLanguage())
            ->addLanguage(new RubyLanguage())
            ->addLanguage(new RustLanguage())
            ->addLanguage(new ScssLanguage())
            ->addLanguage(new SemaLanguage())
            ->addLanguage(new SqlLanguage())
            ->addLanguage(new SwiftLanguage())
            ->addLanguage(new TerminalLanguage())
            ->addLanguage(new TextLanguage())
            ->addLanguage(new TerraformLanguage())
            ->addLanguage(new TomlLanguage())
            ->addLanguage(new TypeScriptLanguage())
            ->addLanguage(new XmlLanguage())
            ->addLanguage(new YamlLanguage())
            ->addLanguage(new DotEnvLanguage())
            ->addLanguage(new IniLanguage())
            ->addLanguage(new TwigLanguage())
            ->addLanguage(new SvelteLanguage())
            ->addLanguage(new VueLanguage())
            ->addLanguage(new JsxLanguage())
            ->addLanguage(new TsxLanguage());

        $this->parseTokens = new ParseTokens();
        $this->groupTokens = new GroupTokens();
        $this->shiftTokens = new ShiftTokens();
        $this->renderTokens = new RenderTokens($this->theme);
    }

    public function withGutter(int $startAt = 1): self
    {
        $clone = clone $this;

        $clone->gutterInjection = new GutterInjection($startAt);
        $clone->nestedHighlighter = null;

        return $clone;
    }

    public function getGutterInjection(): ?GutterInjection
    {
        return $this->gutterInjection;
    }

    public function addLanguage(Language $language): self
    {
        $this->languages[$language->getName()] = $language;

        foreach ($language->getAliases() as $alias) {
            $this->languages[$alias] = $language;
        }

        $this->nestedHighlighter = null;

        return $this;
    }

    public function parse(string $content, null|string|Language $language): string
    {
        if (! $this->isNested) {
            $content = str_replace(Escape::TOKEN_KEYS, '', $content);
        }

        if (is_string($language)) {
            $language = $this->languages[$language] ?? null;
        }

        $language ??= $this->fallbackLanguage;

        $this->currentLanguage = $language;

        $content = $this->normalizeNewline($content);

        return $this->parseContent($content, $language);
    }

    public function getTheme(): Theme
    {
        return $this->theme;
    }

    public function getCurrentLanguage(): ?Language
    {
        return $this->currentLanguage;
    }

    public function getSupportedLanguageNames(): array
    {
        return array_keys($this->languages);
    }

    public function setCurrentLanguage(Language $language): void
    {
        $this->currentLanguage = $language;
    }

    public function nested(): self
    {
        $clone = clone $this;

        $clone->isNested = true;
        $clone->nestedHighlighter = null;

        return $clone;
    }

    private function getNestedHighlighter(): self
    {
        if ($this->nestedHighlighter instanceof Highlighter) {
            return $this->nestedHighlighter;
        }

        $this->nestedHighlighter = $this->nested();

        return $this->nestedHighlighter;
    }

    private function parseContent(string $content, Language $language): string
    {
        $tokens = [];
        $nestedHighlighter = $this->getNestedHighlighter();

        // Before Injections
        foreach ($this->getBeforeInjections($language) as $injection) {
            $parsedInjection = $injection->parse($content, $nestedHighlighter);

            if ($tokens !== [] && $parsedInjection->replacements !== []) {
                $tokens = ($this->shiftTokens)($tokens, $parsedInjection->replacements, $content, $parsedInjection->content);
            }

            $content = $parsedInjection->content;

            foreach ($parsedInjection->tokens as $token) {
                $tokens[] = $token;
            }
        }

        // Patterns
        if ($tokens === []) {
            $tokens = $this->parseTokens->parse($content, $this->getPatterns($language));
        } else {
            foreach ($this->parsePatternsAroundMarkers($content, $tokens, $language) as $token) {
                $tokens[] = $token;
            }
        }

        $groupedTokens = ($this->groupTokens)($tokens);
        $content = ($this->renderTokens)($content, $groupedTokens);

        // After Injections
        foreach ($this->getAfterInjections($language) as $injection) {
            $parsedInjection = $injection->parse($content, $nestedHighlighter);
            $content = $parsedInjection->content;
        }

        if ($this->isNested) {
            return $content;
        }

        return $this->theme->escape($content);
    }

    /**
     * Markers like {_ and _} stay in the content until it's rendered, as hidden tokens, but patterns shouldn't
     * see them: `{_function` should match the `function` keyword, and `pre{_class_}post` shouldn't match `class`.
     * Patterns run on the content without markers, and the tokens they find are moved back onto the real content.
     *
     * Highlighted parts (from markers or custom classes) take precedence: a token that only partially
     * overlaps one of them is dropped, so that the highlighted part can be rendered as a whole.
     *
     * @param Token[] $tokens Tokens found by injections
     * @return Token[]
     */
    private function parsePatternsAroundMarkers(string $content, array $tokens, Language $language): array
    {
        $markers = [];
        $highlights = [];

        foreach ($tokens as $token) {
            if ($token->type === TokenTypeEnum::HIDDEN) {
                $markers[] = $token;
            } elseif ($token->type instanceof DynamicTokenType) {
                $highlights[] = $token;
            }
        }

        usort($markers, static fn (Token $a, Token $b): int => $a->start <=> $b->start);

        $contentWithoutMarkers = '';
        $removedMarkers = [];
        $cursor = 0;

        foreach ($markers as $marker) {
            if ($marker->start < $cursor) {
                continue;
            }

            $contentWithoutMarkers .= substr($content, $cursor, $marker->start - $cursor);
            $removedMarkers[] = $marker;
            $cursor = $marker->end;
        }

        $contentWithoutMarkers .= substr($content, $cursor);

        $patternTokens = [];

        foreach ($this->parseTokens->parse($contentWithoutMarkers, $this->getPatterns($language)) as $token) {
            if ($removedMarkers !== []) {
                // A marker right at the start of a token comes before it, a marker right at its end comes after it
                $start = $this->offsetWithMarkers($token->start, $removedMarkers, includeMarkersAtOffset: true);
                $end = $this->offsetWithMarkers($token->end, $removedMarkers, includeMarkersAtOffset: false);

                $token = new Token(
                    offset: $start,
                    value: substr($content, $start, $end - $start),
                    type: $token->type,
                    pattern: $token->pattern,
                );
            }

            foreach ($highlights as $highlight) {
                $crossesStart = $token->start < $highlight->start && $highlight->start < $token->end && $token->end < $highlight->end;
                $crossesEnd = $highlight->start < $token->start && $token->start < $highlight->end && $highlight->end < $token->end;

                if ($crossesStart || $crossesEnd) {
                    continue 2;
                }
            }

            $patternTokens[] = $token;
        }

        return $patternTokens;
    }

    /**
     * @param Token[] $markers
     */
    private function offsetWithMarkers(int $offset, array $markers, bool $includeMarkersAtOffset): int
    {
        $removedLength = 0;

        foreach ($markers as $marker) {
            $offsetWithoutMarkers = $marker->start - $removedLength;

            if ($offsetWithoutMarkers > $offset || ($offsetWithoutMarkers === $offset && ! $includeMarkersAtOffset)) {
                break;
            }

            $removedLength += $marker->length;
        }

        return $offset + $removedLength;
    }

    /**
     * @return Injection[]
     */
    private function getBeforeInjections(Language $language): array
    {
        $languageId = spl_object_id($language);

        if (isset($this->beforeInjectionsCache[$languageId])) {
            return $this->beforeInjectionsCache[$languageId];
        }

        $this->buildInjectionCaches($language);

        return $this->beforeInjectionsCache[$languageId];
    }

    /**
     * @return Injection[]
     */
    private function getAfterInjections(Language $language): array
    {
        if ($this->isNested) {
            return [];
        }

        $languageId = spl_object_id($language);

        if (! isset($this->afterInjectionsCache[$languageId])) {
            $this->buildInjectionCaches($language);
        }

        $afterInjections = $this->afterInjectionsCache[$languageId];

        if ($this->gutterInjection instanceof GutterInjection) {
            $afterInjections[] = $this->gutterInjection;
        }

        return $afterInjections;
    }

    private function buildInjectionCaches(Language $language): void
    {
        $languageId = spl_object_id($language);
        $before = [];
        $after = [];

        foreach ($language->getInjections() as $injection) {
            if ($this->isAfterInjection($injection)) {
                $after[] = $injection;
            } else {
                $before[] = $injection;
            }
        }

        $this->beforeInjectionsCache[$languageId] = $before;
        $this->afterInjectionsCache[$languageId] = $after;
    }

    private function normalizeNewline(string $subject): string
    {
        if (! str_contains($subject, "\r")) {
            return $subject;
        }

        return str_replace(["\r\n", "\r"], "\n", $subject);
    }

    private function getPatterns(Language $language): array
    {
        $languageId = spl_object_id($language);

        return $this->patterns[$languageId] ??= $language->getPatterns();
    }

    private function isAfterInjection(Injection $injection): bool
    {
        $class = $injection::class;

        return $this->afterInjections[$class] ??=
            new ReflectionClass($class)->getAttributes(After::class) !== [];
    }
}
