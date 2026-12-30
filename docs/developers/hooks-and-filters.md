# Hooks and filters

This is the public extension surface of Lean Code Blocks. Anything not listed here is internal and may change without notice. That includes the `Lean_Code_Blocks` namespace and the library bundled under it.

## Compatibility

- A filter's name and arguments don't change within a major version. New arguments are only added at the end
- Any change that could break an integration is listed in `CHANGELOG.md`

## Filters

### `lean_code_blocks_languages`

Filters the languages that are highlighted and offered in the editor.

**Parameters:**

- `array<string,string> $languages`: labels, keyed by the name used in the `language-…` class

**Returns:** `array<string,string>`

```php
/**
 * Offer CSS and YAML in Code blocks.
 *
 * @param array $languages Labels, keyed by language name.
 * @return array
 */
function my_theme_add_code_languages( $languages ) {
	$languages['css']  = 'CSS';
	$languages['yaml'] = 'YAML';

	return $languages;
}
add_filter( 'lean_code_blocks_languages', 'my_theme_add_code_languages' );
```

The key must be a name the bundled library knows, or the code stays plain. Besides the defaults, these include `apache`, `css`, `diff`, `dockerfile`, `go`, `graphql`, `html`, `java`, `jsx`, `kotlin`, `markdown`, `nginx`, `python`, `ruby`, `rust`, `scss`, `sql`, `swift`, `toml`, `twig`, `typescript`, `xml` and `yaml`.

### `lean_code_blocks_updater_enabled`

Return false to stop the plugin checking GitHub for updates.

**Parameters:**

- `bool $enabled`: true by default

```php
add_filter( 'lean_code_blocks_updater_enabled', '__return_false' );
```

## Other public contracts

- **Language classes:** `language-{name}`, on the block's `<pre>` in post content and on its `<code>` in the output
- **CSS custom properties:** see [theming](../theming.md)
- **Abilities:** see [Abilities API](abilities.md)
- **Script and style handles:** `lean-code-blocks` (style), `lean-code-blocks-copy` and `lean-code-blocks-editor` (scripts)
