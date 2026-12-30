# CLAUDE.md

Repository: public
Follows the headwall-wp-plugin skill. Load it before working on this plugin; this file holds
only what is specific to Lean Code Blocks.

Tracked in HISP Projects: project 60. Planning, decisions and test notes are there.

## Project Overview

- **Namespace:** `Lean_Code_Blocks` · **Text domain:** `lean-code-blocks` · **Prefixes:** `lean_code_blocks_`, `LEAN_CODE_BLOCKS_`
- **PHP / WordPress floor:** 8.4 / 7.2. PHP is above the usual 8.2 because the bundled `tempest/highlight` requires 8.4
- Highlights the core Code block (`core/code`) on the server and adds a copy button. No new block type, no settings, no stored data

## Request flow

1. `Code_Block::render()` filters `render_block_core/code` and reads the language from the `language-…` class
2. `Syntax_Highlighter::highlight()` runs the library, then checks the text is unchanged and the only tags are our own spans. If not, it logs and the block stays plain. **Never remove that check**
3. Every `[` in the code is written as `&#91;`, highlighted or not, because `do_shortcode()` runs after blocks are rendered
4. The copy script and the stylesheet are enqueued from the render filter. Pages without code must load neither, so don't use `wp_enqueue_block_style()`: it loads on every page when on-demand block assets are off

## Key files

- `includes/class-code-block.php`: block output, front-end assets and the editor control's settings
- `includes/class-syntax-highlighter.php`: loads the library on first use, and the safety check
- `includes/class-abilities.php`: the four abilities, and who may run them
- `includes/class-post-code-blocks.php`: finds and changes blocks in post content. It edits only the blocks it is given, by offset; never re-serialise the whole post
- `includes/languages/`: our theme class and the languages we extend. Loaded only when code is highlighted
- `lib/tempest-highlight/`: third-party, written by `bin/update-highlighter.sh`. Never edit by hand (`docs/developers/bundled-library.md`)

## Conventions that differ

- The library has its own small autoloader, in `Syntax_Highlighter`. The plugin's own classes still use `require_once`
- Classes in `includes/languages/` use the library's camelCase method names, because they implement its interfaces
- No wrapper element around the `<pre>`: site layouts size it directly. The `<code>` is the scroll container, so the button can sit inside the `<pre>`

## Public contracts

`docs/developers/hooks-and-filters.md`, the abilities in `docs/developers/abilities.md` and the custom properties in `docs/theming.md`. The `language-` prefix and the language names are saved in post content, so they never change.

<!-- wp-translate:begin v=1.2.0 hash=4de74aac33d7b2f1a609397c814460943c29de0b3b315f45e43fce8985e1dab9 -->
## Translating this plugin (wp-translate conventions)

This plugin's `.po`/`.mo` files are generated from source by
[wp-translate](https://github.com/headwalluk/wp-translate-tool), which
machine-translates strings with DeepL. Machine translation is only as good as
the strings you give it — follow these conventions when adding or editing
user-facing text.

### 1. Disambiguate short or ambiguous strings with `_x()`

DeepL handles full sentences well but guesses badly on short, context-free
labels. Give it context with `_x()` (or `esc_html_x()`, `_ex()`):

```php
// Ambiguous out of context — DeepL may read "Sent" as "late", "Folder" as "leaflet"
__( 'Sent', 'lean-code-blocks' );

// Disambiguated — the context is passed to the translator and to DeepL
_x( 'Sent', 'email delivery status', 'lean-code-blocks' );
_x( 'Folder', 'IMAP mailbox', 'lean-code-blocks' );
_x( 'Open', 'verb; button label', 'lean-code-blocks' );
```

The context (2nd argument) is never shown to users. Use it whenever a string is a
single word, a short label, or has more than one plausible meaning.

### 2. Use placeholders, never concatenation

Build dynamic text with `printf`/`sprintf` so the whole sentence translates as a
unit, and add a `translators:` comment to explain each placeholder:

```php
/* translators: %s is the user's display name */
printf( esc_html__( 'Welcome back, %s', 'lean-code-blocks' ), $name );
```

Never split a sentence across multiple translation calls — word order differs
between languages.

### 3. Use `_n()` for anything that can be counted

Never build a count-dependent sentence by hand, and never settle for a single
form that reads correctly only for one number. Languages differ in how many
plural forms they have — English and German have two, French treats 0 as
singular, Polish and Russian have three, Japanese has one, Arabic has six — and
`_n()` is the only way to express that.

```php
// Wrong — "1 reviews", and untranslatable into languages with other forms
printf( esc_html__( '%d reviews', 'lean-code-blocks' ), $count );

// Right — wp-translate fills every form the target locale needs
printf(
    esc_html( _n( '%d review', '%d reviews', $count, 'lean-code-blocks' ) ),
    $count
);
```

Keep the placeholder in **both** forms, even when the singular reads fine
without it (`'%d review'`, not `'One review'`) — some locales use the singular
slot for other numbers too.

For a short or ambiguous countable noun, use `_nx()` — the plural equivalent of
`_x()` — so the context reaches DeepL:

```php
// "Review" alone is ambiguous: critique? opinion? inspection?
_nx( '%d review', '%d reviews', $count, 'customer feedback on a company', 'lean-code-blocks' );
```

**Locales needing more than two forms will have their extra slots left empty for
a human translator.** DeepL supplies a singular and a plural; nobody can invent
Polish's third form from those, and wp-translate deliberately leaves it blank
rather than filling it with a plausible guess. Expect to see empty
`msgstr[2]` entries in `pl_PL` — that is correct behaviour, not a failure.

### 4. Acronyms and technical tokens

wp-translate keeps common acronyms (`TLS`, `API`, `SMTP`, `URL`, `ID`, `UTC`, …)
verbatim automatically. If you introduce an unusual acronym or product name that
must not be translated, keep it as its own standalone string so it is recognised,
or ask the maintainer to add it to the tool's acronym list.

### 5. Don't translate dates — let WordPress localise them

Never add month or day-of-week names (full or abbreviated) as translatable
strings. DeepL frequently mistranslates short forms like `Mon`, `Tue`, `Jan`,
`Feb` even with context hints. WordPress already ships locale-aware names — use
`$wp_locale`:

```php
global $wp_locale;
$wp_locale->get_month( $month_number );        // "January" (1-based)
$wp_locale->get_month_abbrev( $month_name );   // "Jan"
$wp_locale->get_weekday( $weekday_number );     // "Monday" (0 = Sunday)
$wp_locale->get_weekday_abbrev( $weekday_name ); // "Mon"
```

For formatted dates, prefer `wp_date()` / `date_i18n()`, which localise month and
day names automatically.

### 6. English source dialect

Write source strings in standard English. wp-translate handles English targets
locally (no DeepL): `en`/`en_US` use the source as-is, and `en_GB`/`en_AU`/… get
American spellings converted to British automatically (`color` → `colour`).

### Running wp-translate

After changing strings, regenerate translations:

```bash
wp-translate /path/to/this-plugin              # auto-detect locales from languages/
wp-translate /path/to/this-plugin en_GB,fr_FR  # explicit locales
wp-translate /path/to/this-plugin --dry-run    # preview; no API calls, no writes
```

Requires WP-CLI (`wp`) and a DeepL API key at `~/.config/deepl.env`. The tool
regenerates the `.pot` from source, translates new/changed strings for each
locale, and compiles the `.mo` files.
<!-- wp-translate:end -->
