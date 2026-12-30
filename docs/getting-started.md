# Getting started

## Requirements

- WordPress 7.2 or later
- PHP 8.4 or later. The bundled highlighting library needs it
- HTTPS, for the copy button. Browsers don't let a page on plain HTTP use the clipboard, so the button isn't shown there

## Installing

1. Download `lean-code-blocks.zip` from the [latest release](https://github.com/headwalluk/lean-code-blocks/releases/latest)
2. In WordPress, go to **Plugins > Add New Plugin > Upload Plugin**, choose the zip and activate it

There is nothing to configure. Every Code block gets a copy button straight away.

## Choosing a language

1. Select a Code block in the editor
2. In the block's sidebar, open **Syntax highlighting** and choose a **Language**
3. Save the post and view it

<img src="images/language-dropdown.png" width="279" alt="The Code block's sidebar, with a Syntax highlighting panel and PHP chosen as the Language">

The colours and the copy button appear on the published page and in previews. In the editor, the code stays plain.

The languages are HTTP, INI, JavaScript, JSON, PHP, plain text and shell. A developer can [add more](developers/hooks-and-filters.md#lean_code_blocks_languages).

A block with no language stays plain and still gets the copy button.

## Setting many languages at once

An AI agent, a script or WP-CLI can list a site's Code blocks and set their languages through the [Abilities API](developers/abilities.md).

## Setting the language by hand

The language is stored as a CSS class on the block, such as `language-json`. You can type it into **Advanced > Additional CSS class(es)** instead of using the dropdown. The names are `bash` (shell), `http`, `ini`, `javascript`, `json`, `php` and `text`. These also work: `sh`, `shell`, `js`, `txt`, `plain` and `plaintext`.

## If something looks wrong

**The code has no colours.** Check that the block has a language, and look at the page rather than the editor. If your site has a page cache, clear it. Code with bold text, links or other formatting is always left plain: remove the formatting to highlight it. [How it works](how-it-works.md#when-code-is-left-plain) lists the other reasons.

**There is no copy button.** Check that the page's address starts with `https://`.

**The colours are hard to read.** The plugin chooses dark or light colours from your theme's code text colour, not its background. If they clash, set your own: see [Theming](theming.md).

**The language you need isn't listed.** A developer can [add it](developers/hooks-and-filters.md#lean_code_blocks_languages), if the bundled library supports it.
