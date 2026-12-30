# Abilities API

Lean Code Blocks registers four abilities with the WordPress Abilities API, in the `lean-code-blocks` category. An AI agent, a script or WP-CLI can use them to find a site's Code blocks and set their languages.

Ability names, input fields and output fields don't change within a major version. New fields may be added.

## Permission

- Every ability needs a user who can `edit_posts`
- Setting languages, or listing one post, also needs permission to edit that post. A site-wide list leaves out posts the user can't edit

A refusal is an `ability_invalid_permissions` error. Listing one post that doesn't exist, or that the user can't edit, is a `lean_code_blocks_post_unavailable` error.

The abilities are marked as public, so they are available over REST and to MCP servers that offer public abilities. The permissions above still apply.

## Calling them

With WP-CLI, name a user, because WP-CLI has none by default:

```bash
wp ability run lean-code-blocks/list-code-blocks --post_id=42 --user=admin
wp ability run lean-code-blocks/set-block-languages --input=- --user=admin < changes.json
```

Over REST, the read-only abilities use `GET` and `set-block-languages` uses `POST`:

```
GET  /wp-json/wp-abilities/v1/abilities/lean-code-blocks/list-code-blocks/run?input[post_id]=42
POST /wp-json/wp-abilities/v1/abilities/lean-code-blocks/set-block-languages/run
```

## `lean-code-blocks/get-languages`

**Input:** none.

**Output:** `languages`, each with its `name`, `label` and `aliases`, and `class_prefix` (`language-`).

To write a new Code block with a language, give the block the class yourself. No ability is needed:

```html
<!-- wp:code {"className":"language-json"} -->
<pre class="wp-block-code language-json"><code>{ "ok": true }</code></pre>
<!-- /wp:code -->
```

## `lean-code-blocks/list-code-blocks`

**Input:** every field is optional.

| Field | Type | Meaning |
|-------|------|---------|
| `post_id` | integer | Only this post. Omitted: the whole site |
| `without_language_only` | boolean | Only blocks with no language. Default false |
| `limit` | integer | The most posts to return, 1 to 100. Default 20 |
| `offset` | integer | Posts to skip. Default 0 |

**Output:** `total_posts` (matches before paging) and `posts`. Each post has `post_id`, `post_type`, `status`, `title`, `url` and `blocks`. Posts with no matching block are left out.

Each block has:

| Field | Type | Meaning |
|-------|------|---------|
| `index` | integer | Position among the post's Code blocks, from 0. Blocks nested in other blocks count too |
| `language` | string | Language name, with aliases resolved. Empty for none |
| `is_highlighted` | boolean | Whether visitors see it highlighted |
| `has_formatting` | boolean | Whether it holds bold text, links or similar. Such blocks are never highlighted |
| `code` | string | The code as plain text |
| `code_hash` | string | Identifies the code. Needed to set the language |

## `lean-code-blocks/set-block-languages`

**Input:**

| Field | Type | Meaning |
|-------|------|---------|
| `post_id` | integer | Required |
| `changes` | array | Required. Each has `index`, `code_hash` and `language`. An empty `language` clears it |
| `dry_run` | boolean | Check the changes and return the result without saving. Default false |

```json
{
  "post_id": 42,
  "changes": [
    { "index": 0, "code_hash": "0123456789ab", "language": "bash" },
    { "index": 1, "code_hash": "ba9876543210", "language": "json" }
  ]
}
```

**Output:** `post_id`, `is_saved`, `changed_count` and `blocks`, which lists every Code block in the post after the changes.

- All the changes are saved together, as one revision. The rest of the post's content isn't touched
- Setting a language that a block already has saves nothing

If something is wrong, nothing is saved and you get one of these errors:

| Error | Meaning |
|-------|---------|
| `lean_code_blocks_invalid_changes` | At least one change isn't valid. The message names every problem |
| `lean_code_blocks_content_restricted` | The post holds content, such as an iframe, that WordPress would remove when this user saves it. A dry run reports this too. Use an account that may save that content |
| `lean_code_blocks_post_locked` | Someone else has the post open in the editor |
| `lean_code_blocks_post_changed` | Something else changed the post at the same time. List the blocks again and retry |

A page cache may need clearing afterwards, as after any change made outside the editor.

## `lean-code-blocks/highlight-code`

Previews highlighting. Nothing is saved.

**Input:** `code` (required, plain text up to 100,000 characters) and `language` (required).

**Output:** `language`, `is_highlighted` and `html`. Don't put this HTML in a post: save plain code with a language class.
