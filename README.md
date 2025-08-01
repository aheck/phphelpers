# PHP Helpers

This repository provides some PHP helpers that are useful for classic PHP
programming.

## Templates

There are two functions to work with pure PHP templates: `renderTemplate()` for
rendering a PHP template file directly to the output stream and
`renderTemplateToString()` to render a template file into a string for further
processing or to write it to a file, a database etc.

### Example Use

Template file:

```php
// template.php
<p>Hello, <?= htmlspecialchars($name) ?>!</p>
```

PHP code:

```php
// main.php
<?php
require_once("lib/template.php");

renderTemplate('template.php', ['name' => 'Bob']);
?>
```

Output:

```html
<p>Hello, Bob!</p>
```

## License

MIT License
