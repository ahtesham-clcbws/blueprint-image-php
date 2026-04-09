<?php

namespace Ahtesham\BlueprintImage\Layout;

class Box
{
    public float $x = 0;
    public float $y = 0;
    public float $width = 0;
    public float $height = 0;
    
    public float $paddingTop = 0;
    public float $paddingRight = 0;
    public float $paddingBottom = 0;
    public float $paddingLeft = 0;
    public array $children = [];

    public function __construct(float $width = 0, float $height = 0)
    {
        $this->width = $width;
        $this->height = $height;
    }

    public function setPadding(float $top, float $right, float $bottom, float $left): void
    {
        $this->paddingTop = $top;
        $this->paddingRight = $right;
        $this->paddingBottom = $bottom;
        $this->paddingLeft = $left;
    }
}
