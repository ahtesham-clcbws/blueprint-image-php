# Blueprint Schema Guide

The Blueprint Schema is a JSON-based layout definition format inspired by CSS Flexbox and modern UI libraries like React/Vue.

## Node Structure

Every element in a blueprint is a "Node". A node has three main properties:

| Property | Type | Description |
| :--- | :--- | :--- |
| `type` | `string` | The type of element (`div`, `img`). |
| `props` | `array` | Contains `style` and `children`. |
| `children` | `string\|array` | Nested nodes or raw text content. |

---

## Supported Styles

Blueprint Image supports a curated subset of CSS properties optimized for high-fidelity image rendering.

### Layout (Flexbox)
- `display`: Only `flex` is currently supported for containers.
- `flexDirection`: `row` (default) or `column`.
- `justifyContent`: `flex-start`, `space-between`, `center`.
- `alignItems`: `flex-start`, `center`.
- `gap`: Spacing between children.

### Sizing & Spacing
- `width`: Fixed width in pixels. (Required for the root element).
- `height`: Fixed height in pixels. (If omitted, the engine calculates height automatically).
- `padding`: Universal padding.
- `paddingTop`, `paddingRight`, `paddingBottom`, `paddingLeft`: Individual control.
- `marginTop`: spacing above an element.

### Aesthetics
- `backgroundColor`: Hex color (e.g., `#ffffff`, `#1e293b`).
- `borderRadius`: Rounded corners (e.g., `15`).
- `borderBottom`: Short-hand for row separators (e.g., `1px solid #e2e8f0`).

### Typography
- `fontSize`: Numeric size in pixels.
- `color`: Hex color for text.
- `textAlign`: `left` (default), `right`, or `center`.

---

## Image Node (`img`)

To render a PNG image, use the `img` type with a `src` property.

```json
{
    "type": "img",
    "props": {
        "src": "/path/to/logo.png",
        "style": {
            "width": 50,
            "height": 50
        }
    }
}
```

> [!WARNING]
> Only PNG format is currently supported for the `img` node to maintain transparency and high fidelity.
