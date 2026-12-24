<?php

namespace App\Support;

use DOMComment;
use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Str;

final class BlogContent
{
    private const TAGS = ['p', 'br', 'hr', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'strong', 'b', 'em', 'i', 'u', 's', 'del', 'ul', 'ol', 'li', 'blockquote', 'pre', 'code', 'a', 'img', 'figure', 'figcaption', 'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td', 'caption', 'div', 'span', 'sup', 'sub'];
    private const DROP = ['script', 'style', 'iframe', 'object', 'embed', 'svg', 'math', 'template', 'video', 'audio', 'source', 'link', 'meta', 'base', 'form', 'input', 'button', 'textarea', 'select'];

    public static function render(string $raw): string
    {
        $raw = str_replace('\\n', "\n", $raw);
        if (strip_tags($raw) === $raw) {
            $raw = Str::markdown($raw, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        try {
            $doc->loadHTML('<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body>'.$raw.'</body></html>', LIBXML_NONET);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $body = $doc->getElementsByTagName('body')->item(0);
        if (!$body) {
            return '';
        }

        self::sanitizeChildren($body);
        $result = '';
        foreach ($body->childNodes as $child) {
            $result .= $doc->saveHTML($child);
        }

        return $result;
    }

    private static function sanitizeChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $child) {
            if ($child instanceof DOMComment || !in_array($child->nodeType, [XML_ELEMENT_NODE, XML_TEXT_NODE], true)) {
                $parent->removeChild($child);
                continue;
            }
            if (!$child instanceof DOMElement) {
                continue;
            }
            $tag = strtolower($child->tagName);
            if (in_array($tag, self::DROP, true)) {
                $parent->removeChild($child);
                continue;
            }
            self::sanitizeChildren($child);
            if (!in_array($tag, self::TAGS, true)) {
                while ($child->firstChild) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);
                continue;
            }

            foreach (iterator_to_array($child->attributes) as $attribute) {
                $name = strtolower($attribute->name);
                $value = $attribute->value;
                $keep = match ($tag) {
                    'a' => ($name === 'href' && self::safeUrl($value, true)) || $name === 'title',
                    'img' => ($name === 'src' && self::safeUrl($value, false)) || $name === 'alt' || $name === 'title' || (in_array($name, ['width', 'height'], true) && preg_match('/^\d{1,4}$/D', $value)),
                    'td', 'th' => in_array($name, ['rowspan', 'colspan'], true) && preg_match('/^\d{1,2}$/D', $value),
                    default => false,
                };
                if (!$keep) {
                    $child->removeAttributeNode($attribute);
                }
            }
            if ($tag === 'img') {
                if (!$child->hasAttribute('src')) {
                    $parent->removeChild($child);
                } else {
                    $child->setAttribute('loading', 'lazy');
                }
            }
        }
    }

    private static function safeUrl(string $value, bool $link): bool
    {
        $value = trim($value);
        if ($value === '' || preg_match('/[\x00-\x20\x7f\\\\]/', $value) || str_starts_with($value, '//')) {
            return false;
        }
        if (preg_match('~^https?://[^/]+~i', $value)) {
            return true;
        }
        if ($link && preg_match('~^(?:mailto:|tel:)~i', $value)) {
            return true;
        }
        if (preg_match('~^[a-z][a-z0-9+.-]*:~i', $value)) {
            return false;
        }

        return $link || preg_match('~^/?(?:images/|blog/media/|storage/|discovery/)~', $value);
    }
}
