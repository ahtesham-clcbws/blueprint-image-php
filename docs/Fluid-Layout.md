# Fluid Layout & Text Wrapping

One of the most powerful features of the **Blueprint Image** engine is its ability to handle content that changes in length, such as attendance reports with variable class counts or dynamic subject lists in a report card.

## 1. Dynamic Canvas Height

Unlike traditional GD scripts where you must know the image height before you start drawing, Blueprint Image automatically resizes its canvas to fit your content.

### How it works:
1.  The **Reflow Engine** performs a measurement pass on your blueprint.
2.  It calculates the "intrinsic height" based on all nested children, padding, and margins.
3.  The **Renderer** then spawns a GD image with exactly the required height.

### Usage:
Simply omit the `height` property from your root `layout` style, or set it to a small value. The engine will expand it if the content requires more space.

---

## 2. Automatic Text Wrapping

Text elements in Blueprint Image are aware of their parent's width constraints.

### Horizontal Constraints:
If you provide a `width` in a text node's style, the engine will:
1.  Calculate how much text fits on one line.
2.  Break the text into multiple lines at word boundaries.
3.  Expand the container's height to prevent vertical clipping.

### Example:
```json
{
    "type": "div",
    "props": {
        "style": { "width": 150 },
        "children": "This text is very long and will wrap automatically."
    }
}
```

---

## 3. The "Browser" Logic
The engine prioritizes vertical growth. As a developer, you only need to decide the **Width** of your report (e.g., `800px` for WhatsApp mobile or `1200px` for Desktop). The final image will be as tall as it needs to be to show 100% of your data.
