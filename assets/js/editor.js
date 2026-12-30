/**
 * Lean Code Blocks: adds a language control to the Code block's sidebar.
 */
( function ( wp, settings ) {
	'use strict';

	const { InspectorControls } = wp.blockEditor;
	const { PanelBody, SelectControl } = wp.components;
	const { createHigherOrderComponent } = wp.compose;
	const { createElement, Fragment } = wp.element;

	/**
	 * Split a class attribute into its class names.
	 */
	function getClassNames( className ) {
		return ( className || '' ).split( /\s+/ ).filter( Boolean );
	}

	/**
	 * Check whether a class name holds a language, in any case, as the server does.
	 */
	function isLanguageClass( name ) {
		return name.toLowerCase().startsWith( settings.classPrefix );
	}

	/**
	 * Get the language stored in the block's classes, resolving aliases.
	 */
	function getLanguage( className ) {
		const languageClass = getClassNames( className ).find( isLanguageClass );
		const language = languageClass ? languageClass.slice( settings.classPrefix.length ).toLowerCase() : '';

		return settings.aliases[ language ] || language;
	}

	/**
	 * Replace the language class, keeping every other class.
	 */
	function setLanguage( className, language ) {
		const classNames = getClassNames( className ).filter( ( name ) => ! isLanguageClass( name ) );
		if ( language ) {
			classNames.push( settings.classPrefix + language );
		}

		return classNames.length ? classNames.join( ' ' ) : undefined;
	}

	/**
	 * Get the choices, adding the current language when it isn't one the site offers.
	 */
	function getOptions( language ) {
		const options = [ { value: '', label: settings.notSet }, ...settings.languages ];
		if ( ! options.some( ( option ) => option.value === language ) ) {
			options.push( { value: language, label: language } );
		}

		return options;
	}

	const withLanguageControl = createHigherOrderComponent( function ( BlockEdit ) {
		return function ( props ) {
			if ( props.name !== settings.blockName ) {
				return createElement( BlockEdit, props );
			}

			const language = getLanguage( props.attributes.className );

			return createElement(
				Fragment,
				null,
				createElement( BlockEdit, props ),
				createElement(
					InspectorControls,
					null,
					createElement(
						PanelBody,
						{ title: settings.panelTitle },
						createElement( SelectControl, {
							label: settings.label,
							value: language,
							options: getOptions( language ),
							onChange: ( newLanguage ) =>
								props.setAttributes( { className: setLanguage( props.attributes.className, newLanguage ) } ),
							__next40pxDefaultSize: true,
							__nextHasNoMarginBottom: true,
						} )
					)
				)
			);
		};
	}, 'withLeanCodeBlocksLanguageControl' );

	wp.hooks.addFilter( 'editor.BlockEdit', 'lean-code-blocks/language-control', withLanguageControl );
} )( window.wp, window.leanCodeBlocksEditor );
