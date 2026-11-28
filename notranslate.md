# Preventing translation with `notranslate`

Use `class="notranslate"` on a normal HTML element when a piece of content must stay in its original language. This is **not** a custom `<notranslate>` tag.

The browser Google Translate element used by this plugin respects this class. The private continued plugin documents the same convention in its translation editor, and the `mtranslate` backend HTML API also skips text nodes whose parent or any ancestor has a class containing `notranslate`.

## Inline text

```html
<p>Ship to <span class="notranslate">Myridia AB</span> today.</p>
```

Only `Myridia AB` stays unchanged; the rest of the sentence is translated.

## Whole block

```html
<div class="notranslate">
  <h2>Legal notice</h2>
  <p>Registered company name, address, and jurisdiction.</p>
</div>
```

Wrapping a block protects all nested text. The backend checks the text node's parent and every ancestor, so this works for both browser translation and the `mtranslate` HTML API.

## Codes, names, and order numbers

```html
<p>Order <span class="notranslate">AB-12345</span> has shipped.</p>
<p>Model: <span class="notranslate">XR-2000</span></p>
<span class="notranslate">SKU</span>
```

Use this for identifiers, product codes, brand names, and short strings that must not be rewritten.

## Code samples

```html
<pre class="notranslate"><code>SELECT * FROM orders WHERE status = 'open';</code></pre>
```

Wrapping the `<pre>` protects the `<code>` text inside it.

## WordPress block editor

In the block editor, select the block, open **Advanced**, and add `notranslate` to **Additional CSS class(es)**. This works for Paragraph, Heading, Group, and most other core blocks.

## In a theme template or shortcode

```html
<p>Company: <span class="notranslate">Myridia AB</span></p>
```

## In PHP

```php
<span class="notranslate"><?php echo esc_html(get_bloginfo('name')); ?></span>
```

For a whole block in a template:

```php
<div class="notranslate">
  <?php echo wp_kses_post(get_the_content()); ?>
</div>
```

## What does not work

- `<notranslate>...</notranslate>` as a custom tag. Use a real element with the class.
- Plain text translation. It has no HTML structure to inspect.
- Adding the class with JavaScript after translation has already started. Put it in the rendered HTML.
- Expecting the class to protect attribute values. It protects visible text inside the element.

## Quick rule

Wrap the exact text you want to preserve:

```html
<span class="notranslate">DO NOT TRANSLATE THIS</span>
```
