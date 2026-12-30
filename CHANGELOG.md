# Changelog

All notable changes to Lean Code Blocks will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- An icon on the Updates screen, and a banner in the "View details" panel. The installed version supplies them, so the icon first appears with the update after this one.

## [1.0.0] — 2026-12-30

The first release.

### Added

- Server-side syntax highlighting for the WordPress Code block: HTTP, INI, JavaScript, JSON, PHP and shell, using tempest/highlight 2.30.0.
- A language dropdown in the block's sidebar. The language is stored as a `language-…` class on the block.
- A copy button on every Code block, on HTTPS pages.
- Long lines scroll sideways instead of wrapping. Set `--lean-code-blocks-white-space` to wrap them.
- CSS custom properties for the colour, weight and style of each kind of token.
- Four abilities for AI agents, REST and WP-CLI: get the languages, list Code blocks, set their languages and preview highlighted code.
- The `lean_code_blocks_languages` filter, to offer more languages.
- Translations: Dutch, French, German, Greek, Italian, Polish, Spanish and British English.
