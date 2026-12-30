<?php
/**
 * Plugin constants
 *
 * @package Lean_Code_Blocks
 * @since 0.1.0
 */

namespace Lean_Code_Blocks;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * Plugin identity.
 */
const PLUGIN_NAME         = 'Lean Code Blocks';
const UPDATER_GITHUB_REPO = 'headwalluk/lean-code-blocks';

/**
 * The block the plugin extends.
 */
const CODE_BLOCK_NAME = 'core/code';

/**
 * CSS classes. LANGUAGE_CLASS_PREFIX is saved in post content, so its value never changes.
 */
const LANGUAGE_CLASS_PREFIX = 'language-';
const BLOCK_CLASS           = 'lean-code-blocks';
const TOKEN_CLASS_PREFIX    = 'lean-code-blocks-';

/**
 * Languages with their own handling.
 */
const LANGUAGE_BASH       = 'bash';
const LANGUAGE_HTTP       = 'http';
const LANGUAGE_JAVASCRIPT = 'javascript';
const LANGUAGE_JSON       = 'json';
const LANGUAGE_PHP        = 'php';
const LANGUAGE_TEXT       = 'text';

/**
 * Other names accepted in a language class, and the language each one means.
 */
const LANGUAGE_ALIASES = array(
	'js'        => LANGUAGE_JAVASCRIPT,
	'plain'     => LANGUAGE_TEXT,
	'plaintext' => LANGUAGE_TEXT,
	'sh'        => LANGUAGE_BASH,
	'shell'     => LANGUAGE_BASH,
	'txt'       => LANGUAGE_TEXT,
);

/**
 * Script and style handles.
 */
const HANDLE_STYLE         = 'lean-code-blocks';
const HANDLE_COPY_SCRIPT   = 'lean-code-blocks-copy';
const HANDLE_EDITOR_SCRIPT = 'lean-code-blocks-editor';

/**
 * Abilities API. The names are public contracts; see docs/developers/abilities.md.
 */
const ABILITY_CATEGORY            = 'lean-code-blocks';
const ABILITY_GET_LANGUAGES       = 'lean-code-blocks/get-languages';
const ABILITY_LIST_CODE_BLOCKS    = 'lean-code-blocks/list-code-blocks';
const ABILITY_SET_BLOCK_LANGUAGES = 'lean-code-blocks/set-block-languages';
const ABILITY_HIGHLIGHT_CODE      = 'lean-code-blocks/highlight-code';
const ABILITIES_CAPABILITY        = 'edit_posts';
const ABILITIES_LIMIT_DEFAULT     = 20;
const ABILITIES_LIMIT_MAX         = 100;
const ABILITIES_CODE_MAX_LENGTH   = 100000;
const ABILITIES_LOCK_PREFIX       = 'lean_code_blocks_';
const ABILITIES_LOCK_WAIT_SECONDS = 5;
