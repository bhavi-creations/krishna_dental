<?php
require_once __DIR__ . '/blog_overrides.php';

/** Only the reviewed, well-formed fragments in blog_article_copy.php are parsed as XML. */
function blog_replace_block(DOMElement $block, string $html): void
{
    if ($html === '') {
        $block->parentNode->removeChild($block);
        return;
    }
    $fragment = $block->ownerDocument->createDocumentFragment();
    $fragment->appendXML($html);
    $block->parentNode->replaceChild($fragment, $block);
}

/** Keep both boundaries intact until the complete range has been located. */
function blog_replace_range(DOMXPath $xpath, array $range): void
{
    $end = $range['before'] ?? $range['through'];
    $selected = [];
    foreach ($xpath->query('/html/body/*') as $block) {
        $text = blog_normalize_text($block->textContent);
        if (!$selected && strpos($text, $range['from']) !== 0) {
            continue;
        }
        if ($selected && strpos($text, $end) === 0) {
            if (isset($range['through'])) {
                $selected[] = $block;
            }
            blog_replace_block(array_shift($selected), $range['html']);
            foreach ($selected as $old) {
                $old->parentNode->removeChild($old);
            }
            return;
        }
        $selected[] = $block;
    }
}

function blog_change_tag(DOMElement $node, string $tag): void
{
    $replacement = $node->ownerDocument->createElement($tag);
    foreach ($node->attributes as $attr) {
        $replacement->setAttribute($attr->name, $attr->value);
    }
    while ($node->firstChild) {
        $replacement->appendChild($node->firstChild);
    }
    $node->parentNode->replaceChild($replacement, $node);
}

/** Only remove blank editor formatting. Keep named targets, media and accessible labels. */
function blog_blank_element(DOMXPath $xpath, DOMElement $node): bool
{
    return blog_normalize_text($node->textContent) === ''
        && !$xpath->evaluate('boolean(descendant-or-self::*[@id or @name or @role or @title or @aria-label or @aria-labelledby]
            | .//*[not(self::br or self::span or self::strong or self::b or self::em or self::i or self::u)])', $node);
}

function blog_article_links(DOMXPath $xpath, int $id, string $language, array $copy): void
{
    foreach ($xpath->query('/html/body//a[@href]') as $link) {
        $url = $link->getAttribute('href');
        if ($id === 73 && $language === 'en' && preg_match('~(?:^|/)fullblog\.php\?id=68(?:[&#]|$)~', $url)) {
            return; // The editor already added this article link.
        }
        $text = blog_normalize_text($link->textContent);
        if ($id === 61 && $language === 'te' && $url === 'https://krishnadentacureclinic.com/doctors'
            && strpos($text, 'డాక్టర్ బి. సురేష్ కుమార్') === 0) {
            $link->setAttribute('href', '/doctors.php');
        }
        if ($url !== ($copy['emptyLink'] ?? null)) {
            continue;
        }
        if (($id === 54 || $id === 58) && $text === 'www.krishnadentacureclinic.com') {
            $link->setAttribute('href', '/');
        } elseif (blog_blank_element($xpath, $link)) {
            $link->parentNode->replaceChild($link->ownerDocument->createTextNode(' '), $link);
        }
    }

    if ($id === 73 && $language === 'en') {
        foreach ($xpath->query('/html/body/h2 | /html/body/h3') as $heading) {
            if (blog_normalize_text($heading->textContent) === 'Tooth Replacement Options') {
                $paragraph = $heading->ownerDocument->createElement('p');
                $link = $heading->ownerDocument->createElement('a', 'What happens after losing a tooth in an accident?');
                $link->setAttribute('href', '/fullblog.php?id=68');
                $paragraph->appendChild($link);
                $heading->parentNode->insertBefore($paragraph, $heading);
                break;
            }
        }
    }
}

function blog_article_headings(DOMXPath $xpath, int $id, string $language, array $copy): void
{
    if (isset($copy['emptyHeading'])) {
        foreach ($xpath->query('/html/body/*') as $block) {
            if (in_array($block->tagName, $copy['emptyHeading'], true)
                && blog_blank_element($xpath, $block)
                && !$xpath->evaluate('boolean(following-sibling::*[normalize-space()])', $block)) {
                $block->parentNode->removeChild($block);
            }
        }
    }

    $headings = $xpath->query('/html/body/*[self::h2 or self::h3 or self::h4]');
    $first = $headings->item(0);
    if (!$first) {
        return;
    }
    $title = blog_normalize_text($first->textContent);
    if (isset($copy['heading']) && $title === $copy['heading'][0]) {
        blog_replace_text($first, $copy['heading'][1]);
    }

    // Confirm the original heading level and topic before promoting any sections.
    if ([$first->tagName, $title] !== ($copy['promote'] ?? null)) {
        return;
    }
    foreach ($headings as $heading) {
        $text = blog_normalize_text($heading->textContent);
        if ($text === '') {
            continue;
        }
        if ($heading->tagName === $copy['promote'][0]) {
            blog_change_tag($heading, 'h2');
        } elseif ($id === 54 && $language === 'te' && $heading->tagName === 'h4') {
            if (preg_match('/^[1-3]\./', $text)) {
                blog_change_tag($heading, 'h3');
            } elseif (strpos($text, 'మీ చిగుళ్ల ఆరోగ్యాన్ని') === 0) {
                blog_change_tag($heading, 'p');
            }
        }
    }
}

/** Retain a single formatting wrapper but discard obsolete inline ranking links. */
function blog_replace_text(DOMElement $node, string $text): void
{
    if ($node->childNodes->length === 1 && in_array($node->firstChild->nodeName, ['span', 'strong'], true)) {
        $node = $node->firstChild;
    }
    $node->textContent = $text;
}

function blog_article_body(int $id, string $language, string $html): string
{
    $copy = blog_article_copy($id, $language);
    if ($html === '' || !array_diff_key($copy, ['intro' => true])) {
        return $html;
    }

    // Quill often splits a sentence across spans. Match the text of whole blocks.
    $doc = new DOMDocument('1.0', 'UTF-8');
    $doc->loadHTML('<html><head><meta charset="UTF-8"></head><body>' . $html . '</body></html>',
        LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($doc);
    if (isset($copy['range'])) {
        blog_replace_range($xpath, $copy['range']);
    }
    if (isset($copy['experience'])) {
        $item = $xpath->query('/html/body/ol[1]/li[1]')->item(0);
        if ($item && blog_normalize_text($item->textContent) === $copy['experience'][0]) {
            blog_replace_block($item, $copy['experience'][1]);
        }
    }
    if (isset($copy['list'])) {
        foreach ($xpath->query('/html/body/ol') as $list) {
            if (strpos(blog_normalize_text($list->textContent), $copy['list'][0]) === 0) {
                blog_replace_block($list, $copy['list'][1]);
                break;
            }
        }
    }
    if (isset($copy['text'])) {
        foreach ($xpath->query('/html/body/p | /html/body/h3 | /html/body/ol/li | /html/body/ul/li') as $block) {
            $text = blog_normalize_text($block->textContent);
            if (!isset($copy['text'][$text]) || $block->getElementsByTagName('a')->length) {
                continue;
            }
            // Quill places an empty marker span before the text of each list item.
            if ($block->tagName === 'li' && $block->lastChild instanceof DOMElement
                && blog_normalize_text($block->lastChild->textContent) === $text) {
                $block = $block->lastChild;
            }
            blog_replace_text($block, $copy['text'][$text]);
        }
    }
    foreach ($xpath->query('/html/body/p') as $paragraph) {
        $text = blog_normalize_text($paragraph->textContent);
        if (isset($copy['labels'][$text])) {
            blog_replace_block($paragraph, $copy['labels'][$text]);
            continue;
        }
        if ($id === 54 && $language === 'en' && $text === 'FAQs') {
            blog_change_tag($paragraph, 'h2');
            continue;
        }
        foreach ($copy['paragraphs'] ?? [] as $prefix => $new) {
            if (strpos($text, $prefix) === 0) {
                if ($new === '' || $new[0] === '<') {
                    blog_replace_block($paragraph, $new);
                } else {
                    blog_replace_text($paragraph, $new);
                }
                break;
            }
        }
    }
    blog_article_links($xpath, $id, $language, $copy);
    blog_article_headings($xpath, $id, $language, $copy);

    $result = '';
    foreach ($doc->getElementsByTagName('body')->item(0)->childNodes as $child) {
        $result .= $doc->saveHTML($child);
    }
    return $result;
}

/** Keep root-relative article links working in an XAMPP subdirectory. */
function blog_local_links(string $html, string $sitePath): string
{
    if ($sitePath === '') {
        return $html;
    }
    return preg_replace_callback('~href="/(?!/)~', fn() => 'href="' . $sitePath . '/', $html);
}
