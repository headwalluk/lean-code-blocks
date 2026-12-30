<?php
/**
 * Abilities Class
 *
 * @package Lean_Code_Blocks
 * @since 1.0.0
 */

namespace Lean_Code_Blocks;

// Exit if accessed directly.
defined( 'ABSPATH' ) || die();

/**
 * Lets an authorised agent list Code blocks, set their languages and preview highlighting.
 *
 * @since 1.0.0
 */
class Abilities {

	/**
	 * Register the ability category.
	 *
	 * @since 1.0.0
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
	 * @since 1.0.0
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
	 * @since 1.0.0
	 *
	 * @return bool
	 */
	public function can_edit_posts(): bool {
		return current_user_can( ABILITIES_CAPABILITY );
	}

	/**
	 * Allow a user who can edit the post named in the input.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed $input Ability input.
	 * @return bool
	 */
	public function can_edit_post( mixed $input = null ): bool {
		$post_id = is_array( $input ) ? (int) ( $input['post_id'] ?? 0 ) : 0;

		return $post_id > 0 && $this->can_edit_posts() && current_user_can( 'edit_post', $post_id );
	}

	/**
	 * Run lean-code-blocks/get-languages.
	 *
	 * @since 1.0.0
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
	 * @since 1.0.0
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
			$matching_ids = $this->find_matching_ids( $post_id > 0 ? array( $post_id ) : $this->find_candidate_ids(), $is_without_language_only );
			$posts        = array();
			foreach ( array_slice( $matching_ids, $offset, $limit ) as $matching_id ) {
				$posts[] = $this->build_post_record( $matching_id, $is_without_language_only );
			}

			$result = array(
				'total_posts' => count( $matching_ids ),
				'posts'       => $posts,
			);
		}

		return $result;
	}

	/**
	 * Run lean-code-blocks/set-block-languages.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed $input Validated input.
	 * @return array|\WP_Error
	 */
	public function set_block_languages( mixed $input = null ): array|\WP_Error {
		$input      = is_array( $input ) ? $input : array();
		$post_id    = (int) ( $input['post_id'] ?? 0 );
		$changes    = is_array( $input['changes'] ?? null ) ? $input['changes'] : array();
		$is_dry_run = (bool) filter_var( $input['dry_run'] ?? false, FILTER_VALIDATE_BOOLEAN );

		if ( ! $this->can_edit_post( $input ) ) {
			$result = $this->get_post_error();
		} elseif ( $is_dry_run ) {
			$result = $this->apply_changes( $post_id, $changes, true );
		} elseif ( ! $this->acquire_lock( $post_id ) ) {
			$result = $this->get_conflict_error();
		} else {
			try {
				// Another request may have saved the post while this one waited.
				clean_post_cache( $post_id );
				$result = $this->apply_changes( $post_id, $changes, false );
			} finally {
				$this->release_lock( $post_id );
			}
		}

		return $result;
	}

	/**
	 * Check the requested changes, then save them or describe the outcome.
	 *
	 * @since 1.0.0
	 *
	 * @param int   $post_id    Post ID.
	 * @param array $changes    Requested changes.
	 * @param bool  $is_dry_run Whether to save nothing.
	 * @return array|\WP_Error
	 */
	private function apply_changes( int $post_id, array $changes, bool $is_dry_run ): array|\WP_Error {
		$post        = get_post( $post_id );
		$code_blocks = Plugin::instance()->get_post_code_blocks();

		if ( ! $post instanceof \WP_Post ) {
			return $this->get_post_error();
		}

		$old_records     = $code_blocks->get_records( $post->post_content );
		$damaged_indexes = $code_blocks->find_damaged_blocks( $post->post_content );
		$languages       = array();
		$problems        = array();

		foreach ( $changes as $change ) {
			$problem = $this->find_change_problem( $change, $old_records, $damaged_indexes, $languages );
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

		$new_content = $code_blocks->set_languages( $post->post_content, $languages );
		$is_saved    = false;

		if ( $problems ) {
			$result = new \WP_Error( 'lean_code_blocks_invalid_changes', implode( ' ', $problems ), array( 'status' => 400 ) );
		} elseif ( ! $is_dry_run && $this->get_editing_user_id( $post_id ) > 0 ) {
			$result = new \WP_Error( 'lean_code_blocks_post_locked', __( 'Someone else has this post open in the editor, so nothing was saved.', 'lean-code-blocks' ), array( 'status' => 409 ) );
		} elseif ( $languages && $this->would_lose_content( $post, $new_content ) ) {
			$result = new \WP_Error( 'lean_code_blocks_content_restricted', __( 'This post holds content that WordPress would remove or change if you saved it, so nothing was saved. Ask an administrator to make the change.', 'lean-code-blocks' ), array( 'status' => 403 ) );
		} else {
			$result = null;

			if ( $languages && ! $is_dry_run ) {
				$result      = $this->save_content( $post, $new_content );
				$is_saved    = is_null( $result );
				$new_content = $is_saved ? (string) get_post_field( 'post_content', $post_id, 'raw' ) : $new_content;
			}

			$result ??= array(
				'post_id'       => $post_id,
				'is_saved'      => $is_saved,
				'changed_count' => count( $languages ),
				'blocks'        => $code_blocks->get_records( $new_content ),
			);
		}

		return $result;
	}

	/**
	 * Save new content, unless the post has changed since it was read.
	 *
	 * @since 1.0.0
	 *
	 * @param \WP_Post $post        The post as it was read.
	 * @param string   $new_content New post content.
	 * @return ?\WP_Error Null when it was saved.
	 */
	private function save_content( \WP_Post $post, string $new_content ): ?\WP_Error {
		// The editor and other plugins don't use our lock, so check the database just before writing.
		clean_post_cache( $post->ID );
		$current_post = get_post( $post->ID );

		if ( ! $current_post instanceof \WP_Post || get_object_vars( $current_post ) !== get_object_vars( $post ) ) {
			$result = $this->get_conflict_error();
		} else {
			$saved_id = wp_update_post(
				wp_slash(
					array(
						'ID'           => $post->ID,
						'post_content' => $new_content,
					)
				),
				true
			);
			$result   = is_wp_error( $saved_id ) ? $saved_id : null;
		}

		return $result;
	}

	/**
	 * Check whether WordPress's own filters would alter the post when this user saves it.
	 *
	 * @since 1.0.0
	 *
	 * @param \WP_Post $post        The post.
	 * @param string   $new_content New post content.
	 * @return bool
	 */
	private function would_lose_content( \WP_Post $post, string $new_content ): bool {
		// wp_update_post() saves, and so filters, every one of these.
		$fields = array(
			'post_content'          => $new_content,
			'post_content_filtered' => $post->post_content_filtered,
			'post_excerpt'          => $post->post_excerpt,
			'post_title'            => $post->post_title,
		);

		$would_lose_content = false;
		foreach ( $fields as $field => $value ) {
			$saved_value = wp_unslash( sanitize_post_field( $field, wp_slash( $value ), $post->ID, 'db' ) );

			// Writing ">" as "&gt;" loses nothing.
			if ( wp_specialchars_decode( $saved_value ) !== wp_specialchars_decode( $value ) ) {
				$would_lose_content = true;
				break;
			}
		}

		return $would_lose_content;
	}

	/**
	 * Get the name of the database lock for a post. Lock names are shared by the whole database server.
	 *
	 * @since 1.0.0
	 *
	 * @param int $post_id Post ID.
	 * @return string
	 */
	private function get_lock_name( int $post_id ): string {
		global $wpdb;

		return ABILITIES_LOCK_PREFIX . md5( DB_NAME . '|' . $wpdb->posts . '|' . $post_id );
	}

	/**
	 * Wait for the lock on a post. The database drops it if the request dies.
	 *
	 * @since 1.0.0
	 *
	 * @param int $post_id Post ID.
	 * @return bool False when another request still holds it.
	 */
	private function acquire_lock( int $post_id ): bool {
		global $wpdb;

		return '1' === (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK( %s, %d )', $this->get_lock_name( $post_id ), ABILITIES_LOCK_WAIT_SECONDS ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- WordPress has no API for database locks.
	}

	/**
	 * Release the lock on a post.
	 *
	 * @since 1.0.0
	 *
	 * @param int $post_id Post ID.
	 */
	private function release_lock( int $post_id ): void {
		global $wpdb;

		$wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK( %s )', $this->get_lock_name( $post_id ) ) ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery -- WordPress has no API for database locks.
	}

	/**
	 * Run lean-code-blocks/highlight-code.
	 *
	 * @since 1.0.0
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
			'html'           => $highlighted ?? htmlspecialchars( $code, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8' ),
		);
	}

	/**
	 * Find what is wrong with one requested change.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed             $change          The change.
	 * @param array             $records         The post's current block records.
	 * @param array<int,int>    $damaged_indexes Blocks that can't be changed safely.
	 * @param array<int,string> $languages       Changes accepted so far, keyed by block index.
	 * @return string The problem, or an empty string.
	 */
	private function find_change_problem( mixed $change, array $records, array $damaged_indexes, array $languages ): string {
		$index    = is_array( $change ) ? (int) ( $change['index'] ?? -1 ) : -1;
		$language = is_array( $change ) ? resolve_language( (string) ( $change['language'] ?? '' ) ) : '';

		if ( ! isset( $records[ $index ] ) ) {
			/* translators: %d: block index */
			$problem = sprintf( __( 'Block %d does not exist.', 'lean-code-blocks' ), $index );
		} elseif ( isset( $languages[ $index ] ) ) {
			/* translators: %d: block index */
			$problem = sprintf( __( 'Block %d is listed more than once.', 'lean-code-blocks' ), $index );
		} elseif ( ( $change['code_hash'] ?? '' ) !== $records[ $index ]['code_hash'] ) {
			/* translators: 1: block index, 2: name of an input field */
			$problem = sprintf( __( 'Block %1$d does not match its %2$s. List the blocks again.', 'lean-code-blocks' ), $index, 'code_hash' );
		} elseif ( in_array( $index, $damaged_indexes, true ) ) {
			/* translators: %d: block index */
			$problem = sprintf( __( 'Block %d has damaged settings. Open the post in the editor and repair the block first.', 'lean-code-blocks' ), $index );
		} elseif ( '' !== $language && ! array_key_exists( $language, get_languages() ) ) {
			/* translators: 1: block index, 2: language name, 3: list of language names */
			$problem = sprintf( __( 'Block %1$d: "%2$s" is not a language this site offers. Use one of: %3$s.', 'lean-code-blocks' ), $index, $language, implode( ', ', array_keys( get_languages() ) ) );
		} else {
			$problem = '';
		}

		return $problem;
	}

	/**
	 * Find the posts whose content mentions a Code block.
	 *
	 * @since 1.0.0
	 *
	 * @return array<int,int>
	 */
	private function find_candidate_ids(): array {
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

		return array_map( 'intval', $post_ids );
	}

	/**
	 * Keep the posts that hold a wanted Code block and that the user can edit.
	 *
	 * @since 1.0.0
	 *
	 * @param array<int,int> $post_ids                 Post IDs.
	 * @param bool           $is_without_language_only Look only for blocks that have no language.
	 * @return array<int,int>
	 */
	private function find_matching_ids( array $post_ids, bool $is_without_language_only ): array {
		$code_blocks  = Plugin::instance()->get_post_code_blocks();
		$matching_ids = array();

		// Every post is read, so don't keep them all in memory.
		$was_suspended = wp_suspend_cache_addition();
		wp_suspend_cache_addition( true );

		try {
			foreach ( $post_ids as $post_id ) {
				if ( current_user_can( 'edit_post', $post_id ) && $code_blocks->has_blocks( (string) get_post_field( 'post_content', $post_id, 'raw' ), $is_without_language_only ) ) {
					$matching_ids[] = $post_id;
				}
			}
		} finally {
			wp_suspend_cache_addition( $was_suspended );
		}

		return $matching_ids;
	}

	/**
	 * Describe a post and its Code blocks.
	 *
	 * @since 1.0.0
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
	 * @since 1.0.0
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
	 * @since 1.0.0
	 *
	 * @return \WP_Error
	 */
	private function get_post_error(): \WP_Error {
		return new \WP_Error( 'lean_code_blocks_post_unavailable', __( 'There is no such post, or you are not allowed to edit it.', 'lean-code-blocks' ), array( 'status' => 404 ) );
	}

	/**
	 * Build the error for a post that is being changed by something else.
	 *
	 * @since 1.0.0
	 *
	 * @return \WP_Error
	 */
	private function get_conflict_error(): \WP_Error {
		return new \WP_Error( 'lean_code_blocks_post_changed', __( 'Something else was changing this post at the same time, so nothing was saved. List the blocks again and retry.', 'lean-code-blocks' ), array( 'status' => 409 ) );
	}

	/**
	 * Get the output schema of one Code block.
	 *
	 * @since 1.0.0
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
	 * @since 1.0.0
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
