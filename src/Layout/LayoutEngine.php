<?php

namespace Ahtesham\BlueprintImage\Layout;

class LayoutEngine
{
    private string $defaultFont = '/usr/share/fonts/TTF/DejaVuSans-Bold.ttf';

    public function compute(array $node, float $maxWidth, float $maxHeight): Box
    {
        $box = $this->measure($node, $maxWidth, $maxHeight);
        $this->arrange($node, $box, $box->width, $box->height);
        return $box;
    }

    private function measure(array $node, float $maxWidth, float $maxHeight): Box
    {
        $style = $node['props']['style'] ?? [];
        $box = new Box();
        $this->applyPadding($box, $style);

        $children = $node['props']['children'] ?? [];
        if (!is_array($children)) $children = $children ? [$children] : [];

        if (count($children) === 1 && is_string($children[0])) {
            $constrainWidth = (float)($style['width'] ?? ($maxWidth - $box->paddingLeft - $box->paddingRight));
            $textSize = $this->measureText($children[0], $style, $constrainWidth);
            
            $box->width = (float)($style['width'] ?? ($textSize['width'] + $box->paddingLeft + $box->paddingRight));
            $box->height = (float)($style['height'] ?? ($textSize['height'] + $box->paddingTop + $box->paddingBottom));
            return $box;
        }

        $flexDirection = $style['flexDirection'] ?? 'row';
        $gap = (float)($style['gap'] ?? 0);
        $contentWidth = 0;
        $contentHeight = 0;

        foreach ($children as $child) {
            if (is_string($child)) continue;

            $childMaxWidth = ($flexDirection === 'column') 
                ? (isset($style['width']) ? ($style['width'] - $box->paddingLeft - $box->paddingRight) : ($maxWidth - $box->paddingLeft - $box->paddingRight))
                : ($maxWidth - $box->paddingLeft - $box->paddingRight - $contentWidth);

            $childBox = $this->measure($child, $childMaxWidth, $maxHeight);
            $box->children[] = $childBox;

            if ($flexDirection === 'column') {
                $contentHeight += $childBox->height + $gap;
                $contentWidth = max($contentWidth, $childBox->width);
            } else {
                $contentWidth += $childBox->width + $gap;
                $contentHeight = max($contentHeight, $childBox->height);
            }
        }

        if (count($box->children) > 1) {
            if ($flexDirection === 'column') $contentHeight -= $gap;
            else $contentWidth -= $gap;
        }

        $box->width = (float)($style['width'] ?? ($contentWidth + $box->paddingLeft + $box->paddingRight));
        $box->height = (float)($style['height'] ?? ($contentHeight + $box->paddingTop + $box->paddingBottom));

        return $box;
    }

    private function arrange(array $node, Box $box, float $finalWidth, float $finalHeight): void
    {
        $style = $node['props']['style'] ?? [];
        $flexDirection = $style['flexDirection'] ?? 'row';
        $justifyContent = $style['justifyContent'] ?? 'flex-start';
        $alignItems = $style['alignItems'] ?? 'flex-start';
        $gap = (float)($style['gap'] ?? 0);

        $innerWidth = $finalWidth - $box->paddingLeft - $box->paddingRight;
        $innerHeight = $finalHeight - $box->paddingTop - $box->paddingBottom;

        $currentX = $box->paddingLeft;
        $currentY = $box->paddingTop;

        $distributionGap = $gap;
        if ($flexDirection === 'row' && $justifyContent === 'space-between' && count($box->children) > 1) {
            $totalChildWidth = 0;
            foreach ($box->children as $cb) $totalChildWidth += $cb->width;
            $distributionGap = ($innerWidth - $totalChildWidth) / (count($box->children) - 1);
        }

        $children = $node['props']['children'] ?? [];
        if (!is_array($children)) $children = $children ? [$children] : [];

        $childIndex = 0;
        foreach ($children as $child) {
            if (is_string($child)) continue;

            $childBox = $box->children[$childIndex++];
            $cStyle = $child['props']['style'] ?? [];
            $mTop = (float)($cStyle['marginTop'] ?? 0);

            if ($flexDirection === 'column' && !isset($cStyle['width'])) {
                $childBox->width = $innerWidth;
            }

            $childBox->x = $currentX;
            if ($flexDirection === 'row' && $alignItems === 'center') {
                $childBox->y = $box->paddingTop + ($innerHeight - $childBox->height) / 2;
            } else {
                $childBox->y = $currentY + $mTop;
            }

            $this->arrange($child, $childBox, $childBox->width, $childBox->height);

            if ($flexDirection === 'column') {
                $currentY += $childBox->height + $gap + $mTop;
            } else {
                $currentX += $childBox->width + $distributionGap;
            }
        }
    }

    public function measureText(string $text, array $style, float $maxWidth = 0): array
    {
        $fontSize = (float)($style['fontSize'] ?? 12);
        $font = $style['fontFamily'] ?? $this->defaultFont;
        $lines = $this->wrapText($text, $fontSize, $font, $maxWidth);
        
        $totalHeight = 0;
        $maxLineWidth = 0;
        $lineHeightFactor = 1.4;

        foreach ($lines as $line) {
            $bbox = imagettfbbox($fontSize, 0, $font, $line);
            if ($bbox) {
                $maxLineWidth = max($maxLineWidth, abs($bbox[4] - $bbox[0]));
            }
        }

        $totalHeight = count($lines) * $fontSize * $lineHeightFactor;

        return [
            'width' => (float)$maxLineWidth,
            'height' => (float)$totalHeight,
            'lines' => $lines
        ];
    }

    private function wrapText(string $text, float $fontSize, string $font, float $maxWidth): array
    {
        if ($maxWidth <= 0) return [$text];

        $words = explode(' ', $text);
        $lines = [];
        $currentLine = '';

        foreach ($words as $word) {
            $testLine = $currentLine === '' ? $word : $currentLine . ' ' . $word;
            $bbox = imagettfbbox($fontSize, 0, $font, $testLine);
            $width = abs($bbox[4] - $bbox[0]);

            if ($width <= $maxWidth) {
                $currentLine = $testLine;
            } else {
                if ($currentLine !== '') $lines[] = $currentLine;
                $currentLine = $word;
            }
        }
        if ($currentLine !== '') $lines[] = $currentLine;

        return $lines;
    }

    private function applyPadding(Box $box, array $style): void
    {
        $p = (float)($style['padding'] ?? 0);
        $box->setPadding(
            (float)($style['paddingTop'] ?? $p),
            (float)($style['paddingRight'] ?? $p),
            (float)($style['paddingBottom'] ?? $p),
            (float)($style['paddingLeft'] ?? $p)
        );
    }
}
