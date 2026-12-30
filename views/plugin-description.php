<?php
/**
 * Plugin Description Template
 *
 * Printed by Github_Updater in the "View details" panel, which allows only basic HTML.
 *
 * @package Lean_Code_Blocks
 * @since 0.1.0
 */

namespace Lean_Code_Blocks;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

$lean_code_blocks_docs_url = 'https://github.com/' . UPDATER_GITHUB_REPO . '/tree/main/docs';

printf(
	'<p>%s</p>',
	esc_html(
		sprintf(
			/* translators: %s: plugin name */
			__( '%s adds syntax highlighting and a copy button to the Code block that comes with WordPress. The code is coloured on the server, so no highlighter runs in the browser, and pages without code load nothing from the plugin.', 'lean-code-blocks' ),
			PLUGIN_NAME
		)
	)
);

printf( '<h4>%s</h4>', esc_html__( 'What it does', 'lean-code-blocks' ) );

$lean_code_blocks_features = array(
	__( 'Adds a language dropdown to the Code block. There is no new block type and no settings page.', 'lean-code-blocks' ),
	__( 'Highlights HTTP, INI, JavaScript, JSON, PHP and shell code. Developers can offer more languages.', 'lean-code-blocks' ),
	__( 'Adds a copy button that works with a mouse, a keyboard and a screen reader.', 'lean-code-blocks' ),
	__( 'Takes its background and text colour from your theme. Every highlight colour can be changed with CSS.', 'lean-code-blocks' ),
);

echo '<ul>';
foreach ( $lean_code_blocks_features as $lean_code_blocks_feature ) {
	printf( '<li>%s</li>', esc_html( $lean_code_blocks_feature ) );
}
echo '</ul>';

printf( '<h4>%s</h4>', esc_html__( 'Before you start', 'lean-code-blocks' ) );

printf( '<p>%s</p>', esc_html__( 'Code stays plain until you choose a language for the block. The copy button appears only on HTTPS pages, because browsers do not allow copying on plain HTTP.', 'lean-code-blocks' ) );

printf( '<p><a href="%s">%s</a></p>', esc_url( $lean_code_blocks_docs_url ), esc_html__( 'Read the documentation', 'lean-code-blocks' ) );
