<?php

/**
 * Renders a pure PHP template file and makes the optional variables available to the template
 *
 * @param string $filename The path to the PHP template file to include.
 * @param array|null $args An associative array of variables to make available in the template. Optional.
 *
 * @return void
 */
function renderTemplate($filename, $args = null)
{
    if ($args != null) {
        extract($args);
    }

    include $filename;
}

/**
 * Renders a pure PHP template file into a string and makes the optional variables available to the template
 *
 * @param string $filename The path to the PHP template file to include.
 * @param array|null $args An associative array of variables to make available in the template. Optional.
 *
 * @return string The rendered template
 */
function renderTemplateToString($filename, $args = null)
{
    ob_start();
    renderTemplate($filename, $args);
    return ob_get_clean();
}

?>
