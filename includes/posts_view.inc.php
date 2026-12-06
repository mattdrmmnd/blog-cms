<?php

declare(strict_types=1);

use League\CommonMark\CommonMarkConverter;

require_once __DIR__ . '/../vendor/autoload.php';

// Holds formatting helpers shared by the public post pages

// Returns a one-line excerpt of a post body, at most $length characters plus "…".
// Plain text: escape it with htmlspecialchars() where it's printed.
function post_excerpt(string $body, int $length): string
{   
    // Markdown to HTML, then plain text with & and < back as normal characters
    $text = strip_tags(post_markdown($body));
    $text = htmlspecialchars_decode($text);

    // Turn every run of whitespace (line breaks, tabs, extra spaces) into one space
    $text = preg_replace('/\s+/', ' ', $text);

    // Short enough already: return it whole, with no …
    if (mb_strlen($text) <= $length) {
        return $text;
    }
    
    // Cut to the max length
    $cut = mb_substr($text, 0, $length);

    // Back up to the last space so a word isn't cut in half (false when there's no space)
    $lastSpace = mb_strrpos($cut, ' ');

    if ($lastSpace !== false) {
        $cut = mb_substr($cut, 0, $lastSpace);
    }

    return $cut . '…';
}

// Converts a Markdown post body to safe HTML. Already escaped: print it as is
function post_markdown(string $body): string
{
    $converter = new CommonMarkConverter([
        'html_input' => 'escape',
        'allow_unsafe_links' => false,
        'renderer' => ['soft_break' => "<br>\n"]
    ]);

    return $converter->convert($body)->getContent();
}
