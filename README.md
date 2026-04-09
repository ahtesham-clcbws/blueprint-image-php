# Blueprint Image for PHP

**Universal JSON-to-Static-UI Engine.**  
Render high-fidelity, premium image reports using a familiar flexbox-like JSON schema. No headless browsers, no Puppeteer—just pure, high-performance PHP GD.

---

## 🖼️ High-Fidelity Gallery

| Operational Monitoring | Student Report Cards |
| :---: | :---: |
| ![Operational Monitor](demo_attendance_monitor.png) | ![Report Card](demo_student_report_card.png) |

---

## 🚀 Why Blueprint Image?

Most image generation libraries either require heavy headless browsers or force you to manually calculate X/Y coordinates for every element. **Blueprint Image** solves this by providing:

- **Two-Pass Reflow Layout Engine**: Automatic measurement and arrangement of nested elements.
- **Intrinsic Sizing**: Containers automatically grow to fit their content.
- **Fluid Layouts**: Auto-expanding canvas height and multi-line text wrapping.
- **Pure PHP GD**: High performance, shared-hosting compatible, no external dependencies.
- **Universal Schema**: Uses the exact same JSON format as modern Satori/HTML-to-SVG engines.

---

## 📦 Installation

Install via Composer:

```bash
composer require ahtesham/blueprint-image-php
```

---

## 🛠️ Quick Start

### 1. Simple Rendering from PHP Array
```php
use Ahtesham\BlueprintImage\BlueprintImage;

$blueprint = [
    'width' => 600,
    'layout' => [
        'type' => 'div',
        'props' => [
            'style' => [
                'backgroundColor' => '#1e293b',
                'padding' => 40,
                'borderRadius' => 20
            ],
            'children' => 'Hello from Blueprint Image!'
        ]
    ]
];

BlueprintImage::make($blueprint)->save('hello_world.png');
```

### 2. Loading from JSON
```php
BlueprintImage::make()->loadJson($jsonString)->save('report.png');
```

---

## 📘 Documentation

- [Blueprint Schema Guide](docs/Blueprint-Schema.md) — Comprehensive reference for styles and nodes.
- [Fluid Layout & Wrapping](docs/Fluid-Layout.md) — How to handle variable-length content.
- [Laravel Integration](docs/Laravel-Integration.md) — Facades, Service Providers, and best practices.
- [Dynamic Report Generation](demos/looped_attendance.php) — looping through data to build reports.

---

## 🛡️ License

The MIT License (MIT). Please see [License File](LICENSE) for more information.

---

## 🤝 Contributing

Authored by **Ahtesham <ahtesham2000@gmail.com>** for the Momin Scholar Program and Universal Branding.
