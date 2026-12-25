<?php

namespace Database\Seeders\Support;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SeedImage
{
    /**
     * Generate and store a lightweight SVG illustration for demo data.
     */
    public static function create(string $path, string $title, string $subtitle, int $variant = 0): string
    {
        $disk = Storage::disk('public');
        $directory = dirname($path);

        File::ensureDirectoryExists($disk->path($directory));
        $disk->put($path, static::render($title, $subtitle, $variant));

        return $path;
    }

    /**
     * Render a scenic SVG card with the given title and subtitle.
     */
    public static function render(string $title, string $subtitle, int $variant = 0): string
    {
        $palettes = [
            ['sky_top' => '#d8f3dc', 'sky_bottom' => '#f1faee', 'sun' => '#f9c74f', 'far' => '#74c69d', 'mid' => '#40916c', 'near' => '#1b4332', 'water' => '#90e0ef'],
            ['sky_top' => '#ffe5d9', 'sky_bottom' => '#fff1e6', 'sun' => '#ffb703', 'far' => '#f4a261', 'mid' => '#e76f51', 'near' => '#6d3b2c', 'water' => '#ffd6a5'],
            ['sky_top' => '#caf0f8', 'sky_bottom' => '#e0fbfc', 'sun' => '#ffd166', 'far' => '#48cae4', 'mid' => '#0096c7', 'near' => '#023e8a', 'water' => '#ade8f4'],
            ['sky_top' => '#e0c3fc', 'sky_bottom' => '#f3e8ff', 'sun' => '#ffafcc', 'far' => '#b8c0ff', 'mid' => '#8e9aaf', 'near' => '#3d405b', 'water' => '#cdb4db'],
            ['sky_top' => '#d9ed92', 'sky_bottom' => '#f4f9e9', 'sun' => '#ffd166', 'far' => '#b5e48c', 'mid' => '#76c893', 'near' => '#1a759f', 'water' => '#99d98c'],
            ['sky_top' => '#ffd6a5', 'sky_bottom' => '#fdffb6', 'sun' => '#ff9f1c', 'far' => '#caffbf', 'mid' => '#9bf6ff', 'near' => '#3a5a40', 'water' => '#a8dadc'],
        ];

        $palette = $palettes[$variant % count($palettes)];
        $titleEscaped = htmlspecialchars($title, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $subtitleEscaped = htmlspecialchars($subtitle, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $waterPath = match ($variant % 3) {
            0 => 'M430 800 C 520 700, 610 675, 730 665 C 810 658, 905 628, 1000 585 C 1040 630, 1000 720, 940 800 Z',
            1 => 'M260 800 C 360 720, 470 700, 610 690 C 760 680, 870 640, 980 590 C 1020 650, 970 730, 900 800 Z',
            default => 'M560 800 C 640 715, 720 670, 820 650 C 930 628, 1010 595, 1080 550 C 1100 630, 1040 730, 980 800 Z',
        };

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800" role="img" aria-label="{$titleEscaped}">
  <defs>
    <linearGradient id="sky" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="{$palette['sky_top']}"/>
      <stop offset="100%" stop-color="{$palette['sky_bottom']}"/>
    </linearGradient>
    <linearGradient id="shade" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="#000000" stop-opacity="0"/>
      <stop offset="100%" stop-color="#000000" stop-opacity="0.68"/>
    </linearGradient>
    <linearGradient id="water" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%" stop-color="{$palette['water']}" stop-opacity="0.90"/>
      <stop offset="100%" stop-color="#ffffff" stop-opacity="0.60"/>
    </linearGradient>
  </defs>

  <rect width="1200" height="800" fill="url(#sky)"/>
  <circle cx="930" cy="170" r="125" fill="{$palette['sun']}" opacity="0.16"/>
  <circle cx="930" cy="170" r="82" fill="{$palette['sun']}" opacity="0.92"/>

  <path d="M0 470 C 150 370, 260 390, 380 450 C 500 510, 610 330, 760 380 C 900 425, 1010 370, 1200 455 L 1200 800 L 0 800 Z" fill="{$palette['far']}" opacity="0.72"/>
  <path d="M0 555 C 140 480, 300 505, 430 560 C 580 625, 730 480, 890 520 C 1010 550, 1100 525, 1200 490 L 1200 800 L 0 800 Z" fill="{$palette['mid']}" opacity="0.90"/>
  <path d="M0 665 C 170 600, 320 640, 470 680 C 650 727, 810 610, 980 645 C 1090 666, 1150 655, 1200 635 L 1200 800 L 0 800 Z" fill="{$palette['near']}"/>
  <path d="{$waterPath}" fill="url(#water)" opacity="0.80"/>

  <g fill="{$palette['near']}" opacity="0.88">
    <path d="M145 655 L170 585 L195 655 Z"/>
    <rect x="166" y="650" width="8" height="30"/>
    <path d="M235 630 L255 578 L275 630 Z"/>
    <rect x="251" y="626" width="7" height="24"/>
    <path d="M1020 625 L1044 565 L1068 625 Z"/>
    <rect x="1040" y="620" width="8" height="28"/>
  </g>

  <g fill="none" stroke="{$palette['mid']}" stroke-width="4" stroke-linecap="round" opacity="0.65">
    <path d="M270 210 q 18 -16 36 0 q 18 -16 36 0"/>
    <path d="M350 250 q 14 -12 28 0 q 14 -12 28 0"/>
  </g>

  <rect x="0" y="595" width="1200" height="205" fill="url(#shade)"/>
  <text x="60" y="64" fill="#ffffff" opacity="0.88" font-family="Arial, Helvetica, sans-serif" font-size="22" font-weight="700" letter-spacing="3">SIWIDA · WISATA DESA</text>
  <text x="60" y="690" fill="#ffffff" font-family="Arial, Helvetica, sans-serif" font-size="46" font-weight="700">{$titleEscaped}</text>
  <text x="62" y="735" fill="#ffffff" opacity="0.88" font-family="Arial, Helvetica, sans-serif" font-size="24">{$subtitleEscaped}</text>
</svg>
SVG;
    }
}
