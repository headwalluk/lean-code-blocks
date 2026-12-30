<?php
/**
 * Abilities Class
 *
 * @package Lean_Code_Blocks
 * @since 0.2.0
 */

namespace Lean_Code_Blocks;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * Lets an authorised agent list Code blocks, set their languages and preview highlighting.
 *
 * @since 0.2.0
 */
class Abilities {

	/**
	 * Register the ability category.
	 *
	 * @since 0.2.0
	 */
	public function register_category(): void {
		wp_register_ability_category(
			ABILITY_CATEGORY,
			array(
				'label'       => PLUGIN_NAME,
				'description' => __( 'Lists Code blocks, sets their languages and previews syntax highlighting.', 'lean-code-blocks' ),
			)
		);
	}

	/**
	 * Register every ability.
	 *
	 * @since 0.2.0
	 */
	public function register_abilities(): void {
		$block_schema = $this->get_block_schema();

		wp_register_ability(
			ABILITY_GET_LANGUAGES,
			array(
				'label'               => __( 'Get the code languages', 'lean-code-blocks' ),
				'description'         => __( 'Returns the languages this site can highlight in Code blocks, and other names accepted for them. To write a new Code block with a language, add the class prefix and the language name to the block as a CSS class, such as language-json.', 'lean-code-blocks' ),
				'category'            => ABILITY_CATEGORY,
				'output_schema'       => array(
					'type'       => 'object',
					'properties' => array(
						'languages'    => array(
							'type'  => 'array',
							'items' => array(
								'type'       => 'object',
								'properties' => array(
									'name'    => array( 'type' => 'string' ),
									'label'   => array( 'type' => 'string' ),
									'aliases' => array(
										'type'  => 'array',
										'items' => array( 'type' => 'string' ),
									),
								),
							),
						),
						'class_prefix' => array( 'type' => 'string' ),
					),
				),
				'execute_callback'    => array( $this, 'get_languages' ),
				'permission_callback' => array( $this, 'can_edit_posts' ),
				'meta'                => $this->get_meta( true ),
			)
		);

		wp_register_ability(
			ABILITY_LIST_CODE_BLOCKS,
			array(
				'label'               => __( 'List Code blocks', 'lean-code-blocks' ),
				'description'         => __( 'Lists the Code blocks in one post, or in every post the user can edit, with each block\'s language, its code and whether it is highlighted. Use it to find blocks with no language before setting one.', 'lean-code-blocks' ),
				'category'            => ABILITY_CATEGORY,
				'input_schema'        => array(
					'type'                 => 'object',
					'properties'           => array(
						'post_id'               => array(
							'type'        => 'integer',
							'minimum'     => 1,
							'description' => __( 'Only this post or page. Leave it out to list the whole site.', 'lean-code-blocks' ),
						),
						'without_language_only' => array(
							'type'        => 'boolean',
							'default'     => false,
							'description' => __( 'Only blocks that have no language.', 'lean-code-blocks' ),
						),
						'limit'                 => array(
							'type'        => 'integer',
							'minimum'     => 1,
							'maximum'     => ABILITIES_LIMIT_MAX,
							'default'     => ABILITIES_LIMIT_DEFAULT,
							'description' => __( 'The most posts to return.', 'lean-code-blocks' ),
						),
						'offset'                => array(
							'type'        => 'integer',
							'minimum'     => 0,
							'default'     => 0,
							'description' => __( 'How many posts to skip.', 'lean-code-blocks' ),
						),
					),
					'additionalProperties' => false,
					'default'              => array(),
				),
				'output_schema'       => array(
					'type'       => 'object',
					'properties' => array(
						'total_posts' => array(
							'type'        => 'integer',
							'description' => __( 'How many posts matched, before limit and offset.', 'lean-code-blocks' ),
						),
						'posts'       => array(
							'type'  => 'array',
							'items' => array(
								'type'       => 'object',
								'properties' => array(
									'post_id'   => array( 'type' => 'integer' ),
									'post_type' => array( 'type' => 'string' ),
									'status'    => array( 'type' => 'string' ),
									'title'     => array( 'type' => 'string' ),
									'url'       => array( 'type' => 'string' ),
									'blocks'    => array(
										'type'  => 'array',
										'items' => $block_schema,
									),
								),
							),
						),
					),
				),
				'execute_callback'    => array( $this, 'list_code_blocks' ),
				'permission_callback' => array( $this, 'can_edit_posts' ),
				'meta'                => $this->get_meta( true ),
			)
		);

		wp_register_ability(
			ABILITY_SET_BLOCK_LANGUAGES,
			array(
				'label'               => __( 'Set the languages of Code blocks', 'lean-code-blocks' ),
				'description'         => __( 'Sets or clears the language of one or more Code blocks in a post, and saves the post. Nothing else in the post changes. List the post\'s Code blocks first: each change needs the block\'s index and code_hash from that list. If any change is not valid, nothing is saved and every problem is reported.', 'lean-code-blocks' ),
				'category'            => ABILITY_CATEGORY,
				'input_schema'        => array(
					'type'                 => 'object',
					'properties'           => array(
						'post_id' => array(
							'type'    => 'integer',
							'minimum' => 1,
						),
						'changes' => array(
							'type'     => 'array',
							'minItems' => 1,
							'items'    => array(
								'type'                 => 'object',
								'properties'           => array(
									'index'     => array(
										'type'        => 'integer',
										'minimum'     => 0,
										'description' => __( 'The block\'s index in the list.', 'lean-code-blocks' ),
									),
									'code_hash' => array(
										'type'        => 'string',
										'description' => __( 'The block\'s code_hash in the list. It shows that the block has not changed since.', 'lean-code-blocks' ),
									),
									'language'  => array(
										'type'        => 'string',
										'description' => __( 'A language name or alias, or an empty string to clear the language.', 'lean-code-blocks' ),
									),
								),
								'required'             => array( 'index', 'code_hash', 'language' ),
								'additionalProperties' => false,
							),
						),
						'dry_run' => array(
							'type'        => 'boolean',
							'default'     => false,
							'description' => __( 'Check the changes and return the result without saving.', 'lean-code-blocks' ),
						),
					),
					'required'             => array( 'post_id', 'changes' ),
					'additionalProperties' => false,
				),
				'output_schema'       => array(
					'type'       => 'object',
					'properties' => array(
						'post_id'       => array( 'type' => 'integer' ),
						'is_saved'      => array(
							'type'        => 'boolean',
							'description' => __( 'False for a dry run, or when every block already had its language.', 'lean-code-blocks' ),
						),
						'changed_count' => array( 'type' => 'integer' ),
						'blocks'        => array(
							'type'        => 'array',
							'items'       => $block_schema,
							'description' => __( 'Every Code block in the post, after the changes.', 'lean-code-blocks' ),
						),
					),
				),
				'execute_callback'    => array( $this, 'set_block_languages' ),
				'permission_callback' => array( $this, 'can_edit_post' ),
				'meta'                => $this->get_meta( false ),
			)
		);

		wp_register_ability(
			ABILITY_HIGHLIGHT_CODE,
			array(
				'label'               => __( 'Preview highlighted code', 'lean-code-blocks' ),
				'description'         => __( 'Returns the HTML that visitors would see inside a Code block for some code and a language. Nothing is saved. Do not put this HTML in a post: save plain code with a language instead.', 'lean-code-blocks' ),
				'category'            => ABILITY_CATEGORY,
				'input_schema'        => array(
					'type'                 => 'object',
					'properties'           => array(
						'code'     => array(
							'type'        => 'string',
							'minLength'   => 1,
							'maxLength'   => ABILITIES_CODE_MAX_LENGTH,
							'description' => __( 'Plain code, not HTML.', 'lean-code-blocks' ),
						),
						'language' => array(
							'type'        => 'string',
							'description' => __( 'A language name or alias.', 'lean-code-blocks' ),
						),
					),
					'required'             => array( 'code', 'language' ),
					'additionalProperties' => false,
				),
				'output_schema'       => array(
					'type'       => 'object',
					'properties' => array(
						'language'       => array( 'type' => 'string' ),
						'is_highlighted' => array(
							'type'        => 'boolean',
							'description' => __( 'False when the code would be shown plain.', 'lean-code-blocks' ),
						),
						'html'           => array( 'type' => 'string' ),
					),
				),
				'execute_callback'    => array( $this, 'highlight_code' ),
				'permission_callback' => array( $this, 'can_edit_posts' ),
				'meta'                => $this->get_meta( true ),
			)
		);
	}

	/**
	 * Allow a user who can edit posts.
	 *
	 * @since 0.2.0
	 *
	 * @return bool
	 */
	public function can_edit_posts(): bool {
		return current_user_can( ABILITIES_CAPABILITY );
	}

	/**
	 * Allow a user who can edit the post named in the input.
	 *
	 * @since 0.2.0
	 *
	 * @param mixed $input Ability input.
	 * @return bool
	 */
	public function can_edit_post( mixed $input = null ): bool {
		$post_id = is_array( $input ) ? (int) ( $input['post_id'] ?? 0 ) : 0;

		return $post_id > 0 && current_user_can( 'edit_post', $post_id );
	}

	/**
	 * Run lean-code-blocks/get-languages.
	 *
	 * @since 0.2.0
	 *
	 * @return array
	 */
	public function get_languages(): array {
		$languages = array();
		foreach ( get_languages() as $language => $label ) {
			$languages[] = array(
				'name'    => $language,
				'label'   => $label,
				'aliases' => array_keys( LANGUAGE_ALIASES, $language, true ),
			);
		}

		return array(
			'languages'    => $languages,
			'class_prefix' => LANGUAGE_CLASS_PREFIX,
		);
	}

	/**
	 * Run lean-code-blocks/list-code-blocks.
	 *
	 * @since 0.2.0
	 *
	 * @param mixed $input Validated input.
	 * @return array|\WP_Error
	 */
	public function list_code_blocks( mixed $input = null ): array|\WP_Error {
		$input                    = is_array( $input ) ? $input : array();
		$post_id                  = (int) ( $input['post_id'] ?? 0 );
		$is_without_language_only = (bool) filter_var( $input['without_language_only'] ?? false, FILTER_VALIDATE_BOOLEAN );
		$limit                    = min( ABILITIES_LIMIT_MAX, max( 1, (int) ( $input['limit'] ?? ABILITIES_LIMIT_DEFAULT ) ) );
		$offset                   = max( 0, (int) ( $input['offset'] ?? 0 ) );

		if ( $post_id > 0 && ! $this->can_edit_post( $input ) ) {
			$result = $this->get_post_error();
		} else {
			$posts = array();
			foreach ( $post_id > 0 ? array( $post_id ) : $this->find_post_ids() as $candidate_id ) {
				$record = $this->build_post_record( $candidate_id, $is_without_language_only );
				if ( $record['blocks'] ) {
					$posts[] = $record;
				}
			}

			$result = array(
				'total_posts' => count( $posts ),
				'posts'       => array_slice( $posts, $offset, $limit ),
			);
		}

		return $result;
	}

	/**
	 * Run lean-code-blocks/set-block-languages.
	 *
	 * @since 0.2.0
	 *
	 * @param mixed $input Validated input.
	 * @return array|\WP_Error
	 */
	public function set_block_languages( mixed $input = null ): array|\WP_Error {
		$input       = is_array( $input ) ? $input : array();
		$post        = $this->can_edit_post( $input ) ? get_post( (int) $input['post_id'] ) : null;
		$changes     = is_array( $input['changes'] ?? null ) ? $input['changes'] : array();
		$is_dry_run  = (bool) filter_var( $input['dry_run'] ?? false, FILTER_VALIDATE_BOOLEAN );
		$code_blocks = Plugin::instance()->get_post_code_blocks();

		if ( ! $post instanceof \WP_Post ) {
			return $this->get_post_error();
		}

		$old_records = $code_blocks->get_records( $post->post_content );
		$languages   = array();
		$problems    = array();

		foreach ( $changes as $change ) {
			$problem = $this->find_change_problem( $change, $old_records, $languages );
			if ( '' === $problem ) {
				$languages[ (int) $change['index'] ] = resolve_language( $change['language'] );
			} else {
				$problems[] = $problem;
			}
		}

		// Blocks that already have the language are left exactly as they are.
		$languages = array_filter(
			$languages,
			fn( string $language, int $index ): bool => $language !== $old_records[ $index ]['language'],
			ARRAY_FILTER_USE_BOTH
		);

		$editing_user_id = $this->get_editing_user_id( $post->ID );
		$is_saved        = false;

		if ( $problems ) {
			$result = new \WP_Error( 'lean_code_blocks_invalid_changes', implode( ' ', $problems ), array( 'status' => 400 ) );
		} elseif ( $editing_user_id > 0 && ! $is_dry_run ) {
			$result = new \WP_Error( 'lean_code_blocks_post_locked', __( 'Someone else has this post open in the editor, so nothing was saved.', 'lean-code-blocks' ), array( 'status' => 409 ) );
		} else {
			$new_content = $code_blocks->set_languages( $post->post_content, $languages );
			$result      = null;

			if ( $languages && ! $is_dry_run ) {
				$saved_id = wp_update_post(
					wp_slash(
						array(
							'ID'           => $post->ID,
							'post_content' => $new_content,
						)
					),
					true
				);

				if ( is_wp_error( $saved_id ) ) {
					$result = $saved_id;
				} else {
					$is_saved    = true;
					$new_content = (string) get_post_field( 'post_content', $post->ID, 'raw' );
				}
			}

			$result ??= array(
				'post_id'       => $post->ID,
				'is_saved'      => $is_saved,
				'changed_count' => count( $languages ),
				'blocks'        => $code_blocks->get_records( $new_content ),
			);
		}

		return $result;
	}

	/**
	 * Run lean-code-blocks/highlight-code.
	 *
	 * @since 0.2.0
	 *
	 * @param mixed $input Validated input.
	 * @return array
	 */
	public function highlight_code( mixed $input = null ): array {
		$input       = is_array( $input ) ? $input : array();
		$code        = str_replace( array( "\r\n", "\r" ), "\n", (string) ( $input['code'] ?? '' ) );
		$language    = resolve_language( (string) ( $input['language'] ?? '' ) );
		$highlighted = null;

		if ( LANGUAGE_TEXT !== $language && array_key_exists( $language, get_languages() ) ) {
			$highlighted = Plugin::instance()->get_highlighter()->highlight( $code, $language );
		}

		return array(
			'language'       => $language,
			'is_highlighted' => ! is_null( $highlighted ),
			'html'           => $highlighted ?? esc_html( $code ),
		);
	}

	/**
	 * Find what is wrong with one requested change.
	 *
	 * @since 0.2.0
	 *
	 * @param mixed             $change    The change.
	 * @param array             $records   The post's current block records.
	 * @param array<int,string> $languages Changes accepted so far, keyed by block index.
	 * @return string The problem, or an empty string.
	 */
	private function find_change_problem( mixed $change, array $records, array $languages ): string {
		$index    = is_array( $change ) ? (int) ( $change['index'] ?? -1 ) : -1;
		$language = is_array( $change ) ? resolve_language( (string) ( $change['language'] ?? '' ) ) : '';

		if ( ! isset( $records[ $index ] ) ) {
			/* translators: %d: block index */
			$problem = sprintf( __( 'Block %d does not exist.', 'lean-code-blocks' ), $index );
		} elseif ( isset( $languages[ $index ] ) ) {
			/* translators: %d: block index */
			$problem = sprintf( __( 'Block %d is listed more than once.', 'lean-code-blocks' ), $index );
		} elseif ( ( $change['code_hash'] ?? '' ) !== $records[ $index ]['code_hash'] ) {
			/* translators: %d: block index */
			$problem = sprintf( __( 'Block %d does not match its code_hash. List the blocks again.', 'lean-code-blocks' ), $index );
		} elseif ( '' !== $language && ! array_key_exists( $language, get_languages() ) ) {
			/* translators: 1: block index, 2: language name, 3: list of language names */
			$problem = sprintf( __( 'Block %1$d: "%2$s" is not a language this site offers. Use one of: %3$s.', 'lean-code-blocks' ), $index, $language, implode( ', ', array_keys( get_languages() ) ) );
		} else {
			$problem = '';
		}

		return $problem;
	}

	/**
	 * Find the posts that hold a Code block and that the user can edit.
	 *
	 * @since 0.2.0
	 *
	 * @return array<int,int>
	 */
	private function find_post_ids(): array {
		global $wpdb;

		$post_types   = array_values( array_intersect( get_post_types( array( 'show_ui' => true ) ), get_post_types_by_support( 'editor' ) ) );
		$placeholders = implode( ', ', array_fill( 0, count( $post_types ), '%s' ) );
		$post_ids     = array();

		if ( $post_types ) {
			// phpcs:disable WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL, WordPress.DB.PreparedSQLPlaceholders -- WP_Query can't search for block markup; the placeholders are built above.
			$post_ids = $wpdb->get_col(
				$wpdb->prepare(
					"SELECT ID FROM {$wpdb->posts} WHERE post_type IN ( {$placeholders} ) AND post_status NOT IN ( 'trash', 'auto-draft', 'inherit' ) AND ( post_content LIKE %s OR post_content LIKE %s ) ORDER BY ID ASC",
					array( ...$post_types, '%' . $wpdb->esc_like( 'wp:code ' ) . '%', '%' . $wpdb->esc_like( 'wp:core/code ' ) . '%' )
				)
			);
			// phpcs:enable
		}

		return array_values( array_filter( array_map( 'intval', $post_ids ), fn( int $post_id ): bool => current_user_can( 'edit_post', $post_id ) ) );
	}

	/**
	 * Describe a post and its Code blocks.
	 *
	 * @since 0.2.0
	 *
	 * @param int  $post_id                  Post ID.
	 * @param bool $is_without_language_only Leave out blocks that have a language.
	 * @return array
	 */
	private function build_post_record( int $post_id, bool $is_without_language_only ): array {
		$post   = get_post( $post_id );
		$blocks = $post instanceof \WP_Post ? Plugin::instance()->get_post_code_blocks()->get_records( $post->post_content ) : array();

		if ( $is_without_language_only ) {
			$blocks = array_values( array_filter( $blocks, fn( array $block ): bool => '' === $block['language'] ) );
		}

		return array(
			'post_id'   => $post_id,
			'post_type' => (string) get_post_type( $post_id ),
			'status'    => (string) get_post_status( $post_id ),
			'title'     => html_entity_decode( (string) get_post_field( 'post_title', $post_id, 'raw' ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ),
			'url'       => (string) get_permalink( $post_id ),
			'blocks'    => $blocks,
		);
	}

	/**
	 * Get the ID of another user who has the post open in the editor.
	 *
	 * @since 0.2.0
	 *
	 * @param int $post_id Post ID.
	 * @return int User ID, or 0.
	 */
	private function get_editing_user_id( int $post_id ): int {
		if ( ! function_exists( 'wp_check_post_lock' ) ) {
			require_once ABSPATH . 'wp-admin/includes/post.php';
		}

		return (int) wp_check_post_lock( $post_id );
	}

	/**
	 * Build the error for a post that doesn't exist or that the user can't edit.
	 *
	 * @since 0.2.0
	 *
	 * @return \WP_Error
	 */
	private function get_post_error(): \WP_Error {
		return new \WP_Error( 'lean_code_blocks_post_unavailable', __( 'There is no such post, or you are not allowed to edit it.', 'lean-code-blocks' ), array( 'status' => 404 ) );
	}

	/**
	 * Get the output schema of one Code block.
	 *
	 * @since 0.2.0
	 *
	 * @return array
	 */
	private function get_block_schema(): array {
		return array(
			'type'       => 'object',
			'properties' => array(
				'index'          => array(
					'type'        => 'integer',
					'description' => __( 'Position among the post\'s Code blocks, from 0.', 'lean-code-blocks' ),
				),
				'language'       => array(
					'type'        => 'string',
					'description' => __( 'Language name, or an empty string for none.', 'lean-code-blocks' ),
				),
				'is_highlighted' => array(
					'type'        => 'boolean',
					'description' => __( 'Whether visitors see the code highlighted.', 'lean-code-blocks' ),
				),
				'has_formatting' => array(
					'type'        => 'boolean',
					'description' => __( 'Whether the code holds formatting, such as bold text or a link. Such blocks are never highlighted.', 'lean-code-blocks' ),
				),
				'code'           => array(
					'type'        => 'string',
					'description' => __( 'The code as plain text.', 'lean-code-blocks' ),
				),
				'code_hash'      => array(
					'type'        => 'string',
					'description' => __( 'Identifies the code, for setting its language.', 'lean-code-blocks' ),
				),
			),
		);
	}

	/**
	 * Get the metadata of an ability.
	 *
	 * @since 0.2.0
	 *
	 * @param bool $is_read_only Whether the ability changes nothing.
	 * @return array
	 */
	private function get_meta( bool $is_read_only ): array {
		return array(
			'annotations'  => array(
				'readonly'    => $is_read_only,
				'destructive' => false,
				'idempotent'  => true,
			),
			'public'       => true,
			'show_in_rest' => true,
			// Read by the WordPress MCP Adapter, which hides abilities without it.
			'mcp'          => array( 'public' => true ),
		);
	}
}
