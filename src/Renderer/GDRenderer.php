<?php

namespace Ahtesham\BlueprintImage\Renderer;

use Ahtesham\BlueprintImage\Layout\Box;
use Ahtesham\BlueprintImage\Layout\LayoutEngine;
use GdImage;

class GDRenderer
{
    private GdImage $image;
    private array $colors = [];
    private string $defaultFont = '/usr/share/fonts/TTF/DejaVuSans-Bold.ttf';
    private LayoutEngine $layoutEngine;

    public function __construct()
    {
        $this->layoutEngine = new LayoutEngine();
    }

    public function render(array $blueprint, Box $layout): GdImage
    {
        $this->image = imagecreatetruecolor((int)$layout->width, (int)$layout->height);
        
        imagealphablending($this->image, false);
        imagesavealpha($this->image, true);
        $transparent = imagecolorallocatealpha($this->image, 255, 255, 255, 127);
        imagefill($this->image, 0, 0, $transparent);
        imagealphablending($this->image, true);

        $this->drawNode($blueprint['layout'], $layout, 0, 0);

        return $this->image;
    }

    private function drawNode(array $node, Box $box, float $offsetX, float $offsetY): void
    {
        $style = $node['props']['style'] ?? [];
        $x = (int)($offsetX + $box->x);
        $y = (int)($offsetY + $box->y);
        $w = (int)$box->width;
        $h = (int)$box->height;

        if (isset($style['backgroundColor'])) {
            $color = $this->getColor($style['backgroundColor']);
            $radius = (int)($style['borderRadius'] ?? 0);
            
            if ($radius > 0) {
                $this->imagefilledroundedrectangle($this->image, $x, $y, $x + $w, $y + $h, $radius, $color);
            } else {
                imagefilledrectangle($this->image, $x, $y, $x + $w, $y + $h, $color);
            }
        }

        if (isset($style['borderBottom'])) {
            $parts = explode(' ', $style['borderBottom']);
            $borderColor = $this->getColor($parts[2] ?? '#cccccc');
            imageline($this->image, $x, $y + $h, $x + $w, $y + $h, $borderColor);
        }

        if ($node['type'] === 'img' && isset($node['props']['src'])) {
            $this->drawImage($node['props']['src'], $x, $y, $w, $h);
            return;
        }

        $children = $node['props']['children'] ?? [];
        if (!is_array($children)) $children = $children ? [$children] : [];

        $childIndex = 0;
        foreach ($children as $child) {
            if (is_string($child)) {
                $this->drawText($child, $style, $x + $box->paddingLeft, $y + $box->paddingTop, (float)($style['width'] ?? ($w - $box->paddingLeft - $box->paddingRight)));
                continue;
            }

            if (isset($box->children[$childIndex])) {
                $this->drawNode($child, $box->children[$childIndex], $x, $y);
                $childIndex++;
            }
        }
    }

    private function drawText(string $text, array $style, float $x, float $y, float $maxWidth): void
    {
        $color = $this->getColor($style['color'] ?? '#000000');
        $fontSize = (float)($style['fontSize'] ?? 12);
        $font = $style['fontFamily'] ?? $this->defaultFont;

        $textSize = $this->layoutEngine->measureText($text, $style, $maxWidth);
        $lines = $textSize['lines'];
        $lineHeight = $fontSize * 1.4;

        foreach ($lines as $index => $line) {
            $bbox = imagettfbbox($fontSize, 0, $font, $line);
            if (!$bbox) continue;
            $ascent = abs($bbox[5]);
            
            $lineY = $y + $ascent + ($index * $lineHeight);
            imagettftext($this->image, $fontSize, 0, (int)$x, (int)$lineY, $color, $font, $line);
        }
    }

    private function drawImage(string $path, float $x, float $y, float $w, float $h): void
    {
        if (!file_exists($path)) return;
        $srcImg = @imagecreatefrompng($path);
        if (!$srcImg) return;

        imagecopyresampled($this->image, $srcImg, (int)$x, (int)$y, 0, 0, (int)$w, (int)$h, imagesx($srcImg), imagesy($srcImg));
    }

    private function imagefilledroundedrectangle($img, $x1, $y1, $x2, $y2, $radius, $color): void
    {
        imagefilledrectangle($img, $x1 + $radius, $y1, $x2 - $radius, $y2, $color);
        imagefilledrectangle($img, $x1, $y1 + $radius, $x2, $y2 - $radius, $color);
        imagefilledellipse($img, $x1 + $radius, $y1 + $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($img, $x2 - $radius, $y1 + $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($img, $x1 + $radius, $y2 - $radius, $radius * 2, $radius * 2, $color);
        imagefilledellipse($img, $x2 - $radius, $y2 - $radius, $radius * 2, $radius * 2, $color);
    }

    private function getColor(string $hex): int
    {
        if (isset($this->colors[$hex])) return $this->colors[$hex];
        $hex = str_replace('#', '', $hex);
        if (strlen($hex) === 3) {
            $r = hexdec(str_repeat(substr($hex, 0, 1), 2));
            $g = hexdec(str_repeat(substr($hex, 1, 1), 2));
            $b = hexdec(str_repeat(substr($hex, 2, 1), 2));
        } else {
            $r = hexdec(substr($hex, 0, 2)); $g = hexdec(substr($hex, 2, 2)); $b = hexdec(substr($hex, 4, 2));
        }
        $color = imagecolorallocate($this->image, $r, $g, $b);
        $this->colors[$hex] = $color;
        return $color;
    }
}
