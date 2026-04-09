<?php

namespace Ahtesham\BlueprintImage;

use Ahtesham\BlueprintImage\Layout\LayoutEngine;
use Ahtesham\BlueprintImage\Renderer\GDRenderer;
use GdImage;

class BlueprintImage
{
    private array $blueprint;
    private LayoutEngine $layoutEngine;
    private GDRenderer $renderer;

    public function __construct(array $blueprint = [])
    {
        $this->blueprint = $blueprint;
        $this->layoutEngine = new LayoutEngine();
        $this->renderer = new GDRenderer();
    }

    public static function make(array $blueprint = []): self
    {
        return new self($blueprint);
    }

    public function load(array $blueprint): self
    {
        $this->blueprint = $blueprint;
        return $this;
    }

    public function loadJson(string $json): self
    {
        $this->blueprint = json_decode($json, true);
        return $this;
    }

    public function render(): GdImage
    {
        $width = (float)($this->blueprint['width'] ?? 800);
        // Step 1: Compute layout with a very large height to find natural content height
        $layout = $this->layoutEngine->compute($this->blueprint['layout'], $width, 50000);
        
        // Step 2: Use the ACTUAL computed height for the final render
        return $this->renderer->render($this->blueprint, $layout);
    }

    public function save(string $path): bool
    {
        $image = $this->render();
        return imagepng($image, $path);
    }

    public function png(): string
    {
        $image = $this->render();
        ob_start();
        imagepng($image);
        return ob_get_clean();
    }
}
