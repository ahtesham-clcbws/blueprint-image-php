<?php

require __DIR__ . '/vendor/autoload.php';

use Ahtesham\BlueprintImage\BlueprintImage;

function renderDemo($jsonFile, $outputImage) {
    if (!file_exists($jsonFile)) {
        echo "Error: Blueprint $jsonFile not found.\n";
        return;
    }

    echo "Rendering demo: $jsonFile -> $outputImage...\n";
    
    $jsonContent = file_get_contents($jsonFile);
    
    try {
        $generator = new BlueprintImage();
        $generator->loadJson($jsonContent)->save(__DIR__ . '/' . $outputImage);
        echo "Success: Image saved to $outputImage\n";
    } catch (\Exception $e) {
        echo "Error rendering $jsonFile: " . $e->getMessage() . "\n";
    }
}

// Render the Attendance Monitor Demo
renderDemo(__DIR__ . '/demos/attendance_monitor.json', 'demo_attendance_monitor.png');

// Render the Student Report Card Demo
renderDemo(__DIR__ . '/demos/student_report_card.json', 'demo_student_report_card.png');

echo "\nAll demos rendered successfully!\n";
