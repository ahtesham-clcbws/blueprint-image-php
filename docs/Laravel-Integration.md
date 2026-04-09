# Laravel Integration

Blueprint Image is designed to feel like a native part of the Laravel ecosystem.

## 1. Setup

The package includes an auto-registered Service Provider and Facade. If you are using Laravel 8+, the setup is zero-config.

### Optional Config Publishing:
```bash
php artisan vendor:publish --provider="Ahtesham\BlueprintImage\BlueprintImageServiceProvider" --tag="config"
```

---

## 2. Using the Facade

The `BlueprintImage` facade provides a clean, expressive syntax for generating images from your controllers or jobs.

```php
use Ahtesham\BlueprintImage\Facades\BlueprintImage;

public function generateReport()
{
    $blueprint = [ ... ];
    
    return BlueprintImage::make($blueprint)->save(storage_path('app/public/report.png'));
}
```

---

## 3. Real-World Example: WhatsApp Attendance Image

You can use the library to generate a dynamic image and then send it via your WhatsApp bridge:

```php
public function sendAttendance(School $school)
{
    $data = $school->getDailyAttendance();
    
    // 1. Generate the image
    $path = storage_path("attendance_{$school->id}.png");
    BlueprintImage::make($this->getAttendanceBlueprint($data))->save($path);
    
    // 2. Send via WhatsApp Bridge
    $this->whatsAppService->sendImage($school->admin_phone, $path);
}
```

---

## 4. Blade-to-Blueprint (Pro Tip)

For the best developer experience, we recommend building your blueprints using standard PHP arrays in a dedicated Service class, allowing you to use Laravel's helpers like `number_format()`, `now()`, and `config()` directly inside the blueprint metadata.
