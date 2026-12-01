<?php

namespace App\Lib;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Allow-list based HTML cleaner for rich text written in the admin editor.
 * Keeps safe formatting markup and strips scripts, event handlers,
 * dangerous URLs and unsafe inline styles.
 */
class HtmlSanitizer
{
    protected static $allowedTags = [
        'p', 'br', 'hr', 'b', 'strong', 'i', 'em', 'u', 's', 'strike', 'sub', 'sup', 'small', 'mark',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'ul', 'ol', 'li', 'blockquote', 'pre', 'code',
        'a', 'img', 'figure', 'figcaption', 'span', 'div', 'font',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption',
    ];

    // Removed together with everything inside them
    protected static $droppedTags = [
        'script', 'style', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet', 'form', 'input',
        'button', 'textarea', 'select', 'option', 'svg', 'math', 'link', 'meta', 'base', 'template',
        'noscript', 'audio', 'video', 'source', 'canvas', 'title', 'head',
    ];

    protected static $allowedAttributes = [
        '*'    => ['style', 'title', 'align'],
        'a'    => ['href', 'target', 'rel'],
        'img'  => ['src', 'alt', 'width', 'height'],
        'font' => ['color', 'size', 'face'],
        'td'   => ['colspan', 'rowspan'],
        'th'   => ['colspan', 'rowspan'],
        'ol'   => ['start', 'type'],
    ];

    protected static $allowedStyles = [
        'text-align', 'color', 'background-color', 'font-weight', 'font-style', 'text-decoration', 'font-size',
    ];

    public static function clean($html)
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        $dom = new DOMDocument();
        $previous = libxml_use_internal_errors(true);
        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><div id="sanitizer-root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $dom->getElementById('sanitizer-root');
        if (!$root) {
            return e(strip_tags($html));
        }

        static::cleanChildren($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    protected static function cleanChildren(DOMNode $node)
    {
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child->nodeType === XML_COMMENT_NODE || $child->nodeType === XML_PI_NODE) {
                $node->removeChild($child);
                continue;
            }

            if (!$child instanceof DOMElement) {
                continue;
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, static::$droppedTags, true)) {
                $node->removeChild($child);
                continue;
            }

            static::cleanChildren($child);

            if (!in_array($tag, static::$allowedTags, true)) {
                // Unknown tag: keep its (already cleaned) content, drop the tag itself
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            static::cleanAttributes($child, $tag);
        }
    }

    protected static function cleanAttributes(DOMElement $element, $tag)
    {
        $allowed = array_merge(static::$allowedAttributes['*'], static::$allowedAttributes[$tag] ?? []);

        $attributes = [];
        foreach ($element->attributes as $attribute) {
            $attributes[] = $attribute->nodeName;
        }

        foreach ($attributes as $name) {
            $lower = strtolower($name);
            $value = $element->getAttribute($name);

            if (!in_array($lower, $allowed, true)) {
                $element->removeAttribute($name);
                continue;
            }

            if (in_array($lower, ['href', 'src'], true) && !static::isSafeUrl($value, $lower === 'src')) {
                $element->removeAttribute($name);
                continue;
            }

            if ($lower === 'style') {
                $style = static::cleanStyle($value);
                if ($style === '') {
                    $element->removeAttribute($name);
                } else {
                    $element->setAttribute('style', $style);
                }
                continue;
            }

            if (in_array($lower, ['width', 'height', 'colspan', 'rowspan', 'start', 'size'], true) && !preg_match('/^\d{1,4}%?$/', $value)) {
                $element->removeAttribute($name);
            }
        }

        if ($tag === 'a' && $element->getAttribute('target') !== '') {
            $element->setAttribute('target', '_blank');
            $element->setAttribute('rel', 'noopener noreferrer nofollow');
        }

        if ($tag === 'img' && !$element->hasAttribute('src')) {
            $element->parentNode->removeChild($element);
        }
    }

    protected static function isSafeUrl($url, $isImage = false)
    {
        $url = trim(html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $url = preg_replace('/[\x00-\x20\x7F]+/', '', $url);

        if ($url === '' || str_starts_with($url, '#') || str_starts_with($url, '/')) {
            return $url !== '' && !str_starts_with($url, '//');
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if ($scheme === '') {
            return !str_contains($url, ':');
        }

        $allowed = $isImage ? ['http', 'https'] : ['http', 'https', 'mailto', 'tel'];
        return in_array($scheme, $allowed, true);
    }

    protected static function cleanStyle($style)
    {
        $clean = [];
        foreach (explode(';', $style) as $rule) {
            if (!str_contains($rule, ':')) {
                continue;
            }
            [$property, $value] = array_map('trim', explode(':', $rule, 2));
            $property = strtolower($property);

            if (!in_array($property, static::$allowedStyles, true)) {
                continue;
            }
            if (preg_match('/(expression|javascript|url\s*\(|@import|behavior|[<>\\\\])/i', $value)) {
                continue;
            }
            if (!preg_match('/^[#\w\s\.,%\-\(\)]+$/', $value)) {
                continue;
            }
            $clean[] = $property . ': ' . $value;
        }

        return implode('; ', $clean);
    }
}
