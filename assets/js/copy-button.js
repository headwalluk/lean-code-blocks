/**
 * Lean Code Blocks: adds a copy button to each Code block.
 */
( function () {
	'use strict';

	const SVG_NAMESPACE = 'http://www.w3.org/2000/svg';
	const STATUS_DURATION = 4000;
	const ICON_PATHS = {
		copy: 'M9 9h11v11H9zM15 9V4H4v11h5',
		copied: 'M5 13l4 4L19 7',
		failed: 'M6 6l12 12M18 6L6 18',
	};

	/**
	 * Get the code as plain text, with <br> as a line break.
	 */
	function getCodeText( codeElement ) {
		const codeCopy = codeElement.cloneNode( true );
		for ( const lineBreak of codeCopy.querySelectorAll( 'br' ) ) {
			lineBreak.replaceWith( '\n' );
		}

		return codeCopy.textContent;
	}

	/**
	 * Add a copy button and its status message to one Code block.
	 */
	function addCopyButton( preElement, labels ) {
		const codeElement = preElement.querySelector( ':scope > code' );
		if ( ! codeElement ) {
			return;
		}

		const icon = document.createElementNS( SVG_NAMESPACE, 'svg' );
		const iconPath = document.createElementNS( SVG_NAMESPACE, 'path' );
		icon.setAttribute( 'viewBox', '0 0 24 24' );
		icon.setAttribute( 'aria-hidden', 'true' );
		iconPath.setAttribute( 'd', ICON_PATHS.copy );
		icon.append( iconPath );

		const button = document.createElement( 'button' );
		button.type = 'button';
		button.className = 'lean-code-blocks-button';
		button.title = labels.copy;
		button.setAttribute( 'aria-label', labels.copy );
		button.append( icon );

		const status = document.createElement( 'span' );
		status.className = 'lean-code-blocks-status';
		status.setAttribute( 'role', 'status' );

		let resetTimer = 0;

		const showState = function ( state, message ) {
			iconPath.setAttribute( 'd', ICON_PATHS[ state ] );
			status.textContent = message;
		};

		button.addEventListener( 'click', async function () {
			window.clearTimeout( resetTimer );
			showState( 'copy', '' );

			try {
				await navigator.clipboard.writeText( getCodeText( codeElement ) );
				showState( 'copied', labels.copied );
			} catch ( error ) {
				showState( 'failed', labels.failed );
				window.console.error( 'Lean Code Blocks: copying failed.', error );
			}

			resetTimer = window.setTimeout( showState, STATUS_DURATION, 'copy', '' );
		} );

		preElement.append( button, status );
	}

	/**
	 * Add a button to every block, where the browser allows copying.
	 */
	function addCopyButtons() {
		// The clipboard API exists only on HTTPS pages and localhost.
		if ( navigator.clipboard && window.leanCodeBlocksCopy ) {
			for ( const preElement of document.querySelectorAll( 'pre.lean-code-blocks' ) ) {
				addCopyButton( preElement, window.leanCodeBlocksCopy );
			}
		}
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', addCopyButtons );
	} else {
		addCopyButtons();
	}
} )();
