<?php
/**
 * Post Code Blocks Class
 *
 * @package Lean_Code_Blocks
 * @since 0.2.0
 */

namespace Lean_Code_Blocks;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * Reads and changes the Code blocks in a post's content, leaving every other byte as it was.
 *
 * @since 0.2.0
 */
class Post_Code_Blocks {

	/**
	 * Matches a saved Code block. Code blocks can't be nested, and "<" is escaped inside one.
	 * The attributes expression is the one WP_Block_Parser uses.
	 */
	private const SAVED_BLOCK_PATTERN = '~<!--\s+wp:(?:core/)?code\s+(?P<attributes>{(?:(?:[^}]+|}+(?=})|(?!}\s+/?-->).)*+)?}\s+)?-->(?P<html>.*?)<!--\s+/wp:(?:core/)?code\s+-->~s';

	/**
	 * Get a record of each Code block, in document order, nested blocks included.
	 *
	 * @since 0.2.0
	 *
	 * @param string $post_content Post content.
	 * @return array<int,array<string,mixed>>
	 */
	public function get_records( string $post_content ): array {
		$records = array();

		foreach ( $this->find_blocks( $post_content ) as $index => $block ) {
			$records[] = $this->build_record( $index, $block['html'][0] );
		}

		return $records;
	}

	/**
	 * Check whether a post holds a Code block, without the cost of building records.
	 *
	 * @since 0.2.0
	 *
	 * @param string $post_content             Post content.
	 * @param bool   $is_without_language_only Count only blocks that have no language.
	 * @return bool
	 */
	public function has_blocks( string $post_content, bool $is_without_language_only ): bool {
		$has_blocks = false;

		foreach ( $this->find_blocks( $post_content ) as $block ) {
			if ( ! $is_without_language_only || '' === $this->get_language( Plugin::instance()->get_code_block()->split_html( $block['html'][0] ) ) ) {
				$has_blocks = true;
				break;
			}
		}

		return $has_blocks;
	}

	/**
	 * Find the blocks whose saved attributes can't be read, so can't be changed safely.
	 *
	 * @since 0.2.0
	 *
	 * @param string $post_content Post content.
	 * @return array<int,int> Block indexes.
	 */
	public function find_damaged_blocks( string $post_content ): array {
		$damaged_indexes = array();

		foreach ( $this->find_blocks( $post_content ) as $index => $block ) {
			$attributes_json = trim( $block['attributes'][0] ?? '' );
			$attributes      = json_decode( $attributes_json );
			$is_readable     = $attributes instanceof \stdClass && is_string( $attributes->className ?? '' ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- Core's attribute name.

			if ( '' !== $attributes_json && ! $is_readable ) {
				$damaged_indexes[] = $index;
			}
		}

		return $damaged_indexes;
	}

	/**
	 * Set the language of some blocks. Other content is returned byte for byte.
	 *
	 * @since 0.2.0
	 *
	 * @param string            $post_content Post content.
	 * @param array<int,string> $languages    Language names, or empty strings to clear, keyed by block index.
	 * @return string
	 */
	public function set_languages( string $post_content, array $languages ): string {
		// Work backwards, so that earlier offsets stay correct.
		foreach ( array_reverse( $this->find_blocks( $post_content ), true ) as $index => $block ) {
			if ( ! array_key_exists( $index, $languages ) ) {
				continue;
			}

			$new_block    = $this->build_block( $block['attributes'][0] ?? '', $block['html'][0], $languages[ $index ] );
			$post_content = substr_replace( $post_content, $new_block, $block[0][1], strlen( $block[0][0] ) );
		}

		return $post_content;
	}

	/**
	 * Find the saved blocks, with their offsets.
	 *
	 * @since 0.2.0
	 *
	 * @param string $post_content Post content.
	 * @return array
	 */
	private function find_blocks( string $post_content ): array {
		preg_match_all( self::SAVED_BLOCK_PATTERN, $post_content, $blocks, PREG_SET_ORDER | PREG_OFFSET_CAPTURE );

		return $blocks;
	}

	/**
	 * Describe one block.
	 *
	 * @since 0.2.0
	 *
	 * @param int    $index      Position among the post's Code blocks, from 0.
	 * @param string $block_html The block's saved HTML.
	 * @return array<string,mixed>
	 */
	private function build_record( int $index, string $block_html ): array {
		$code_block = Plugin::instance()->get_code_block();
		$parts      = $code_block->split_html( $block_html );
		$code_html  = $parts[1] ?? $block_html;
		$code       = is_null( $parts ) ? null : decode_code_html( $code_html );
		$language   = $this->get_language( $parts );

		return array(
			'index'          => $index,
			'language'       => $language,
			'is_highlighted' => ! is_null( $code ) && $this->is_highlighted( $code, $language ),
			'has_formatting' => is_null( $code ),
			'code'           => $code ?? get_code_text( $code_html ),
			'code_hash'      => substr( md5( $code_html ), 0, 12 ),
		);
	}

	/**
	 * Get the language of a block that has been split.
	 *
	 * @since 0.2.0
	 *
	 * @param ?array $parts Result of Code_Block::split_html().
	 * @return string Language name, or an empty string.
	 */
	private function get_language( ?array $parts ): string {
		return is_null( $parts ) ? '' : resolve_language( Plugin::instance()->get_code_block()->find_language( $parts[0] ) );
	}

	/**
	 * Check whether visitors see the code highlighted.
	 *
	 * @since 0.2.0
	 *
	 * @param string $code     Plain code.
	 * @param string $language Language name.
	 * @return bool
	 */
	private function is_highlighted( string $code, string $language ): bool {
		return LANGUAGE_TEXT !== $language
			&& array_key_exists( $language, get_languages() )
			&& ! is_null( Plugin::instance()->get_highlighter()->highlight( $code, $language ) );
	}

	/**
	 * Build a saved block with a new language class, as the editor would save it.
	 *
	 * @since 0.2.0
	 *
	 * @param string $attributes_json The block's saved attributes, or an empty string.
	 * @param string $block_html      The block's saved HTML.
	 * @param string $language        Language name, or an empty string to clear it.
	 * @return string
	 */
	private function build_block( string $attributes_json, string $block_html, string $language ): string {
		// Decoded as an object, so that an empty object in the attributes isn't saved back as a list.
		$attributes  = json_decode( $attributes_json );
		$attributes  = $attributes instanceof \stdClass ? $attributes : new \stdClass();
		$class_names = preg_split( '~\s+~', (string) ( $attributes->className ?? '' ), -1, PREG_SPLIT_NO_EMPTY ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- Core's attribute name.
		$class_names = array_filter( $class_names, array( $this, 'is_other_class' ) );

		if ( '' !== $language ) {
			$class_names[] = LANGUAGE_CLASS_PREFIX . $language;
		}

		if ( $class_names ) {
			$attributes->className = implode( ' ', $class_names ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- Core's attribute name.
		} else {
			unset( $attributes->className ); // phpcs:ignore WordPress.NamingConventions.ValidVariableName.UsedPropertyNotSnakeCase -- Core's attribute name.
		}

		$attributes_text = (array) $attributes ? serialize_block_attributes( $attributes ) . ' ' : '';

		return "<!-- wp:code {$attributes_text}-->" . $this->replace_language_class( $block_html, $language ) . '<!-- /wp:code -->';
	}

	/**
	 * Replace the language class in the block's HTML.
	 *
	 * @since 0.2.0
	 *
	 * @param string $block_html The block's saved HTML.
	 * @param string $language   Language name, or an empty string to clear it.
	 * @return string
	 */
	private function replace_language_class( string $block_html, string $language ): string {
		$tags = new \WP_HTML_Tag_Processor( $block_html );

		while ( $tags->next_tag() ) {
			$tag_name = $tags->get_tag();

			if ( 'PRE' === $tag_name || 'CODE' === $tag_name ) {
				$class_names = preg_split( '~\s+~', (string) $tags->get_attribute( 'class' ), -1, PREG_SPLIT_NO_EMPTY );
				foreach ( $class_names as $class_name ) {
					if ( ! $this->is_other_class( $class_name ) ) {
						$tags->remove_class( $class_name );
					}
				}
			}

			if ( 'PRE' === $tag_name && '' !== $language ) {
				$tags->add_class( LANGUAGE_CLASS_PREFIX . $language );
			}
		}

		return $tags->get_updated_html();
	}

	/**
	 * Check that a class isn't a language class.
	 *
	 * @since 0.2.0
	 *
	 * @param string $class_name Class name.
	 * @return bool
	 */
	private function is_other_class( string $class_name ): bool {
		return ! str_starts_with( strtolower( $class_name ), LANGUAGE_CLASS_PREFIX );
	}
}
