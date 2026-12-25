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
     * Render a scenic SVG illustration for demo data.
     */
    public static function render(string $title, string $subtitle, int $variant = 0): string
    {
        $palettes = [
            ['sky_top' => '#6ee7b7', 'sky_bottom' => '#ecfdf5', 'sun' => '#fde047', 'far' => '#34d399', 'mid' => '#10b981', 'near' => '#065f46', 'water' => '#a5f3fc'],
            ['sky_top' => '#fdba74', 'sky_bottom' => '#fff7ed', 'sun' => '#fde68a', 'far' => '#fca5a5', 'mid' => '#ea580c', 'near' => '#7c2d12', 'water' => '#fde68a'],
            ['sky_top' => '#7dd3fc', 'sky_bottom' => '#eff6ff', 'sun' => '#fef08a', 'far' => '#60a5fa', 'mid' => '#2563eb', 'near' => '#1e3a8a', 'water' => '#bae6fd'],
            ['sky_top' => '#c4b5fd', 'sky_bottom' => '#faf5ff', 'sun' => '#fbcfe8', 'far' => '#a78bfa', 'mid' => '#7c3aed', 'near' => '#3b0764', 'water' => '#ddd6fe'],
            ['sky_top' => '#86efac', 'sky_bottom' => '#f0fdf4', 'sun' => '#facc15', 'far' => '#4ade80', 'mid' => '#22c55e', 'near' => '#166534', 'water' => '#67e8f9'],
            ['sky_top' => '#fca5a5', 'sky_bottom' => '#fffbeb', 'sun' => '#fdba74', 'far' => '#fcd34d', 'mid' => '#d97706', 'near' => '#78350f', 'water' => '#fde68a'],
        ];

        $palette = $palettes[$variant % count($palettes)];
        $label = htmlspecialchars($title.' — '.$subtitle, ENT_QUOTES | ENT_XML1, 'UTF-8');
        $waterPath = match ($variant % 3) {
            0 => 'M430 800 C 520 700, 610 675, 730 665 C 810 658, 905 628, 1000 585 C 1040 630, 1000 720, 940 800 Z',
            1 => 'M260 800 C 360 720, 470 700, 610 690 C 760 680, 870 640, 980 590 C 1020 650, 970 730, 900 800 Z',
            default => 'M560 800 C 640 715, 720 670, 820 650 C 930 628, 1010 595, 1080 550 C 1100 630, 1040 730, 980 800 Z',
        };

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 800" role="img" aria-label="{$label}">
  <title>{$label}</title>
  <defs>
    <linearGradient id="sky" x1="0" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="{$palette['sky_top']}"/>
      <stop offset="100%" stop-color="{$palette['sky_bottom']}"/>
    </linearGradient>
    <linearGradient id="water" x1="0" y1="0" x2="1" y2="0">
      <stop offset="0%" stop-color="{$palette['water']}" stop-opacity="0.95"/>
      <stop offset="100%" stop-color="#ffffff" stop-opacity="0.65"/>
    </linearGradient>
  </defs>

  <rect width="1200" height="800" fill="url(#sky)"/>
  <circle cx="930" cy="170" r="130" fill="{$palette['sun']}" opacity="0.18"/>
  <circle cx="930" cy="170" r="82" fill="{$palette['sun']}" opacity="0.95"/>

  <g fill="#ffffff" opacity="0.30">
    <ellipse cx="250" cy="175" rx="95" ry="22"/>
    <ellipse cx="330" cy="160" rx="70" ry="20"/>
    <ellipse cx="720" cy="120" rx="80" ry="18"/>
  </g>

  <path d="M0 470 C 150 370, 260 390, 380 450 C 500 510, 610 330, 760 380 C 900 425, 1010 370, 1200 455 L 1200 800 L 0 800 Z" fill="{$palette['far']}" opacity="0.78"/>
  <path d="M0 555 C 140 480, 300 505, 430 560 C 580 625, 730 480, 890 520 C 1010 550, 1100 525, 1200 490 L 1200 800 L 0 800 Z" fill="{$palette['mid']}" opacity="0.92"/>
  <path d="M0 665 C 170 600, 320 640, 470 680 C 650 727, 810 610, 980 645 C 1090 666, 1150 655, 1200 635 L 1200 800 L 0 800 Z" fill="{$palette['near']}"/>
  <path d="{$waterPath}" fill="url(#water)" opacity="0.85"/>

  <g fill="{$palette['near']}" opacity="0.92">
    <path d="M145 655 L170 585 L195 655 Z"/>
    <rect x="166" y="650" width="8" height="30"/>
    <path d="M235 630 L255 578 L275 630 Z"/>
    <rect x="251" y="626" width="7" height="24"/>
    <path d="M1020 625 L1044 565 L1068 625 Z"/>
    <rect x="1040" y="620" width="8" height="28"/>
    <path d="M1108 650 L1127 600 L1146 650 Z"/>
    <rect x="1123" y="646" width="8" height="26"/>
  </g>

  <g fill="none" stroke="{$palette['mid']}" stroke-width="4" stroke-linecap="round" opacity="0.65">
    <path d="M270 210 q 18 -16 36 0 q 18 -16 36 0"/>
    <path d="M350 250 q 14 -12 28 0 q 14 -12 28 0"/>
  </g>
</svg>
SVG;
    }
}
