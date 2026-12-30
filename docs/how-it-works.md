# How it works

When WordPress renders a Code block, the plugin reads the language from the block's `language-…` class, colours the code on the server and sends the result as ordinary HTML. The post itself is never changed.

## What loads, and where

- **Pages with a Code block** get one small stylesheet and one small script, for the copy button
- **Pages without one** get nothing

The output is the same for every visitor, so page caching works as usual. Highlighted code isn't stored separately, because highlighting takes a few milliseconds at most for normal samples.

## When code is left plain

The plugin would rather show plain code than wrong code. A block is left uncoloured, with its copy button, when:

- it has no language, or a language the site doesn't offer
- it contains formatting added in the editor, such as bold text or a link
- the highlighted text doesn't match the original exactly. This is checked every time, and a mismatch is written to the PHP error log. The known cause is code containing any of the characters `❶❷❸❹❿`, which the highlighting library uses internally

Feeds get the original block.

## Long lines

Long lines scroll sideways instead of wrapping, so a command is never split across lines. They wrap when printed. You can [choose wrapping instead](theming.md#layout).

## Shortcodes

A shortcode inside a Code block is shown, not run.

## The copy button

The button is added by JavaScript, and only where the browser allows copying (HTTPS pages and `localhost`). It copies the code exactly, works from the keyboard, and announces the result to screen readers. If copying fails, a message says so.

## Turning the plugin off

Your code samples stay as they were, uncoloured. The language is part of the saved block, so it is still there if you turn the plugin back on, even if you edited the post in between. Uninstalling removes only the plugin's cached update information.

## Privacy

The plugin stores nothing about visitors and sets no cookies.

Its only outbound requests are for updates. At most every 12 hours it asks GitHub for the latest release, and reads that release's requirements. When someone opens **View details**, it also reads the changelog. GitHub sees the server's IP address, but these requests don't name the site. When an update is installed, WordPress itself downloads the zip from GitHub, and that request does include the site's URL. The updater can be [turned off](developers/hooks-and-filters.md#lean_code_blocks_updater_enabled).
