# Theming

Every colour, weight and style is a CSS custom property. Set the ones you want to change in your theme's stylesheet or in **Additional CSS**:

```css
:root {
	--lean-code-blocks-keyword-color: #7a1fa2;
	--lean-code-blocks-keyword-weight: 700;
	--lean-code-blocks-comment-style: normal;
}
```

The property names won't change within a major version.

## The defaults

The plugin doesn't set a background, a text colour or a font: those come from your theme. The default token colours come in a dark and a light version, and the plugin picks one from your theme's own code colour: dark text gets dark tokens, and light text gets light ones. They meet WCAG AA on the usual light and dark code backgrounds. On a mid-tone background, or if you set your own colours, check the contrast.

## Tokens

Each token has three properties: `--lean-code-blocks-{token}-color`, `--lean-code-blocks-{token}-weight` and `--lean-code-blocks-{token}-style`. They take any `color`, `font-weight` and `font-style` value.

| Token | Used for |
|-------|----------|
| `attribute` | HTTP header names, PHP attributes |
| `comment` | Comments. Italic by default |
| `generic` | Command-line options such as `--force` |
| `keyword` | Language keywords, HTTP methods, INI section headings |
| `literal` | `true`, `false` and `null` in JSON |
| `number` | Numbers |
| `operator` | Operators. The same colour as plain text by default |
| `property` | Function and property names, JSON and INI keys |
| `type` | Class and type names, shell commands |
| `value` | Strings |
| `variable` | Variables |

The class on each token is `lean-code-blocks-{token}`. Prefer the properties to the classes.

## The copy button

| Property | Default | Sets |
|----------|---------|------|
| `--lean-code-blocks-button-color` | the code's text colour | Icon colour |
| `--lean-code-blocks-button-size` | `2rem` | Width and height, and the space kept clear beside the code |
| `--lean-code-blocks-button-offset` | `0.25rem` | Distance from the corner |
| `--lean-code-blocks-status-background` | `#1e1e1e` | Background of the "Copied" message |
| `--lean-code-blocks-status-color` | `#fff` | Text of the "Copied" message |

## Layout

No wrapper is added around the block. The `<pre>` is still the outermost element, so existing rules for its size, margin and background keep working. 
Long lines scroll sideways inside the `<code>`, so commands aren't broken across lines. They wrap when printed. To wrap them on screen too, as WordPress does without the plugin:

```css
:root {
	--lean-code-blocks-white-space: break-spaces;
}
```

A long line never widens the column around it. If your layout sizes a block to fit its contents, such as a flex container with `align-items: flex-start`, give the block a width.
