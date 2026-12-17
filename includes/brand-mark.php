<?php
/**
 * Brand Identity & SVG Ribbon-S Helpers — Shree Saadhana Group of Companies
 *
 * Preserves the exact supplied original logo (`saadhana tech` on a clean white
 * ground) paired with the SHREE SAADHANA / GROUP OF COMPANIES parent lockup.
 */

declare(strict_types=1);

/**
 * Render the exact-proportion Ribbon-S SVG with individual animatable parts.
 */
function render_ribbon_svg(string $class = 'ribbon-svg', bool $withGuides = false, string $id = ''): string
{
    $idAttr = $id !== '' ? ' id="' . e($id) . '"' : '';
    $guides = '';
    if ($withGuides) {
        $guides = <<<'SVG'
  <g class="ribbon-svg__guides" aria-hidden="true">
    <line x1="160" y1="347" x2="565" y2="347" stroke="currentColor" stroke-opacity="0.14" stroke-width="1"/>
    <line x1="160" y1="45" x2="565" y2="45" stroke="currentColor" stroke-opacity="0.14" stroke-width="1"/>
    <rect x="234" y="34" width="259" height="315" fill="none" stroke="currentColor" stroke-opacity="0.12" stroke-width="1" stroke-dasharray="4 6"/>
  </g>
SVG;
    }

    return <<<SVG
<svg{$idAttr} class="{$class}" viewBox="160 10 410 375" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Shree Saadhana Ribbon S emblem">
{$guides}
  <path class="ribbon-part ribbon-part--top"
        d="M242 146 L242 114 C242 96 254 86 274 81 L486 35 L486 93 L318 130 L242 146 Z"
        fill="#176747"/>
  <path class="ribbon-part ribbon-part--mid"
        d="M242 138 C242 153 252 161 271 171 L439 257 C461 268 486 260 486 239 L486 226 C486 218 475 211 459 203 L318 130 L242 138 Z"
        fill="#0B382A"/>
  <path class="ribbon-part ribbon-part--bottom"
        d="M486 227 L486 263 C486 282 473 292 452 297 L242 343 L242 284 L434 242 L486 227 Z"
        fill="#176747"/>
  <path class="ribbon-trace"
        d="M486 64 L268 112 C252 116 248 134 268 145 L460 242 C480 252 476 269 456 274 L242 316"
        stroke="#D9A520"
        stroke-width="2.2"
        stroke-linecap="round"
        stroke-linejoin="round"
        fill="none"/>
  <rect class="ribbon-square ribbon-square--bl" x="173" y="320" width="53" height="53" fill="#D9A520"/>
  <rect class="ribbon-square ribbon-square--tr" x="502" y="20" width="53" height="53" fill="#D9A520"/>
</svg>
SVG;
}

/**
 * Render the refined Shree Saadhana Parent Brand Lockup:
 * Displays the original unaltered supplied logo on its crisp clean white background
 * alongside SHREE SAADHANA / GROUP OF COMPANIES.
 */
function render_brand_lockup(string $theme = 'dark', bool $asLink = true, string $extraClass = ''): string
{
    $imgHtml = render_picture(
        '/assets/images/brand/saadhana-logo-white-bg.webp',
        '/assets/images/brand/saadhana-logo-white-bg.png',
        'Shree Saadhana Technology original logo',
        'brand-lockup__logo-img',
        715,
        524,
        false
    );

    $inner = <<<HTML
<span class="brand-lockup__mark">{$imgHtml}</span>
<span class="brand-lockup__divider" aria-hidden="true"></span>
<span class="brand-lockup__wording">
  <span class="brand-lockup__parent">SHREE SAADHANA</span>
  <span class="brand-lockup__sub">GROUP OF COMPANIES</span>
</span>
HTML;

    $cls = trim("brand-lockup brand-lockup--{$theme} {$extraClass}");

    if ($asLink) {
        $home = e(url('/'));
        return "<a href=\"{$home}\" class=\"{$cls}\" aria-label=\"Shree Saadhana Group of Companies Home\">{$inner}</a>";
    }

    return "<div class=\"{$cls}\">{$inner}</div>";
}
