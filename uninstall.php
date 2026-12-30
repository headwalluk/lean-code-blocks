<?php
/**
 * Lean Code Blocks uninstaller
 *
 * The plugin stores no settings. Language classes are part of post content and are kept.
 *
 * @package Lean_Code_Blocks
 */

namespace Lean_Code_Blocks;

// Bail out if not invoked by WordPress's uninstall handler.
defined( 'WP_UNINSTALL_PLUGIN' ) || die();

require_once __DIR__ . '/includes/class-github-updater.php';

Github_Updater::delete_cache( basename( __DIR__ ) );
