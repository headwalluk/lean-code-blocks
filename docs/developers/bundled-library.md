# Bundled library

`lib/tempest-highlight/` is a modified copy of [tempest/highlight](https://github.com/tempestphp/highlight), under its MIT licence. `VERSION.txt` there records the release and commit. Don't edit the copy by hand: `bin/update-highlighter.sh` writes it.

The script fetches one pinned release, checks its commit hash, and then:

- moves it into the `Lean_Code_Blocks\Tempest\Highlight` namespace, so it can't clash with another plugin's copy
- removes the CommonMark and Ellison integrations, which need other packages, and the theme stylesheets
- removes the author markup from the base language. The library treats sequences such as `{+ … +}`, `{_ … _}` and `{:name: … :}` as instructions, and removes or hides them. Real code can contain them

## Our own languages

`includes/languages/` extends the library where its output was too plain:

- **Shell** matches commands and keywords by position, and leaves IP addresses and version numbers whole
- **JSON** adds numbers, `true`, `false` and `null`, and accepts any property name
- **JavaScript and PHP** add numbers. JavaScript also gets template strings, and PHP colours whole function parameters, not just their types

A JSON body after HTTP headers is highlighted as JSON by `Syntax_Highlighter`.

## Updating

1. Change `LIBRARY_VERSION` and `LIBRARY_COMMIT` in `bin/update-highlighter.sh`, and run it
2. Read the diff. If the script stops because the base language has a new injection, check what it does to real code first
3. Check every offered language with real samples, including the sequences above
4. Record the new version in `CHANGELOG.md`
