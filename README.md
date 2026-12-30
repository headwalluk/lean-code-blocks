# Lean Code Blocks

[![Version](https://img.shields.io/github/v/release/headwalluk/lean-code-blocks?label=version&color=blue)](https://github.com/headwalluk/lean-code-blocks/releases/latest)
[![PHP](https://img.shields.io/badge/PHP-8.4+-purple.svg)](https://www.php.net/)
[![WordPress](https://img.shields.io/badge/WordPress-7.2+-21759B.svg)](https://wordpress.org/)
[![License](https://img.shields.io/badge/license-GPL--2.0+-green.svg)](LICENSE)

Lean Code Blocks adds syntax highlighting and a copy button to the Code block that comes with WordPress. The code is coloured on the server, so no highlighter runs in the visitor's browser, and pages without code load nothing from the plugin.

![A PHP sample on a light background and a shell sample on a dark one, both highlighted, each with a copy button](docs/images/code-blocks.png)

It is for people who publish code samples and want them readable without slowing the site down. There is no new block type and no settings page. Existing Code blocks keep working, and turning the plugin off leaves plain, readable code.

## Documentation

### Site owners

- [Getting started](docs/getting-started.md): requirements, installing, and choosing a language for a block
- [How it works](docs/how-it-works.md): what happens to a block, when code is left plain, and privacy
- [Theming](docs/theming.md): changing the colours, weights and styles

### Developers

- [Hooks and filters](docs/developers/hooks-and-filters.md): the public extension surface
- [Abilities API](docs/developers/abilities.md): listing Code blocks and setting their languages from an AI agent, REST or WP-CLI
- [Bundled library](docs/developers/bundled-library.md): what is in `lib/` and how to update it
- [Changelog](CHANGELOG.md): every release
- [Security policy](SECURITY.md): how to report a vulnerability

## Licence

GPL v2 or later. See [LICENSE](LICENSE). The bundled [tempest/highlight](https://github.com/tempestphp/highlight) library is MIT licensed.
