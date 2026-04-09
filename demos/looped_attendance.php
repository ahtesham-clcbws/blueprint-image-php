<?php

require __DIR__ . '/../vendor/autoload.php';

use Ahtesham\BlueprintImage\BlueprintImage;

/**
 * STEP 1: Define your raw data
 */
$attendanceData = [
    ['Class' => 'Nur',  'Ratio' => '0 / 0',   'Percent' => 0,    'Status' => 'Regular Class Day'],
    ['Class' => 'KG',   'Ratio' => '8 / 13',  'Percent' => 61.5, 'Status' => 'Regular Class Day'],
    ['Class' => 'I',    'Ratio' => '12 / 18', 'Percent' => 66.7, 'Status' => 'Regular Class Day'],
    ['Class' => 'II',   'Ratio' => '13 / 21', 'Percent' => 61.9, 'Status' => 'Regular Class Day'],
    ['Class' => 'III',  'Ratio' => '19 / 23', 'Percent' => 82.6, 'Status' => 'Regular Class Day'],
    ['Class' => 'IV',   'Ratio' => '10 / 20', 'Percent' => 50.0, 'Status' => 'Regular Class Day'],
    ['Class' => 'V',    'Ratio' => '9 / 16',  'Percent' => 56.3, 'Status' => 'Regular Class Day'],
    ['Class' => 'VI',   'Ratio' => '9 / 15',  'Percent' => 60.0, 'Status' => 'Regular Class Day'],
    ['Class' => 'VII',  'Ratio' => '8 / 15',  'Percent' => 53.3, 'Status' => 'Regular Class Day'],
    ['Class' => 'VIII', 'Ratio' => '12 / 15', 'Percent' => 80.0, 'Status' => 'Regular Class Day'],
];

/**
 * STEP 2: The "Looped JSON" Logic
 */
$rows = [];
foreach ($attendanceData as $item) {
    $barFillColor = '#ef4444'; 
    if ($item['Percent'] >= 80) $barFillColor = '#10b981';
    else if ($item['Percent'] >= 50) $barFillColor = '#f59e0b';

    $rows[] = [
        'type' => 'div',
        'props' => [
            'style' => [
                'display' => 'flex',
                'flexDirection' => 'row',
                'alignItems' => 'center',
                'padding' => '15 20',
                'borderBottom' => '1px solid #f1f5f9'
            ],
            'children' => [
                ['type' => 'div', 'props' => ['style' => ['width' => 200, 'fontSize' => 12, 'color' => '#1e293b'], 'children' => $item['Class']]],
                ['type' => 'div', 'props' => ['style' => ['width' => 150, 'fontSize' => 12, 'color' => '#475569'], 'children' => $item['Ratio']]],
                [
                    'type' => 'div', 
                    'props' => [
                        'style' => ['width' => 200, 'height' => 8, 'backgroundColor' => '#f1f5f9', 'borderRadius' => 4],
                        'children' => [
                            ['type' => 'div', 'props' => ['style' => ['width' => ($item['Percent'] * 2), 'height' => 8, 'backgroundColor' => ($item['Percent'] > 0 ? $barFillColor : '#f1f5f9'), 'borderRadius' => 4]]]
                        ]
                    ]
                ],
                ['type' => 'div', 'props' => ['style' => ['width' => 150, 'fontSize' => 11, 'color' => '#059669', 'textAlign' => 'right'], 'children' => $item['Status']]]
            ]
        ]
    ];
}

/**
 * STEP 3: Assemble the Final Blueprint
 */
$blueprint = [
    'width' => 800,
    'layout' => [
        'type' => 'div',
        'props' => [
            'style' => [
                'display' => 'flex',
                'flexDirection' => 'column',
                'backgroundColor' => '#f8fafc',
                'padding' => 20,
                'width' => 800
            ],
            'children' => [
                // Header (Card Style)
                [
                    'type' => 'div',
                    'props' => [
                        'style' => ['display' => 'flex', 'flexDirection' => 'row', 'alignItems' => 'center', 'backgroundColor' => '#ffffff', 'padding' => 20, 'borderRadius' => 12, 'border' => '1px solid #e2e8f0'],
                        'children' => [
                            ['type' => 'img', 'props' => ['src' => __DIR__ . '/../school_icon.png', 'style' => ['width' => 40, 'height' => 40, 'marginRight' => 20]]],
                            ['type' => 'div', 'props' => ['style' => ['display' => 'flex', 'flexDirection' => 'column'], 'children' => [
                                ['type' => 'div', 'props' => ['style' => ['fontSize' => 9, 'color' => '#64748b'], 'children' => 'CAMPUS INTELLIGENCE']],
                                ['type' => 'div', 'props' => ['style' => ['fontSize' => 14, 'color' => '#1e293b'], 'children' => 'Strategic Operational Monitor']]
                            ]]]
                        ]
                    ]
                ],
                // Data Table Card
                [
                    'type' => 'div',
                    'props' => [
                        'style' => ['display' => 'flex', 'flexDirection' => 'column', 'backgroundColor' => '#ffffff', 'borderRadius' => 12, 'border' => '1px solid #e2e8f0', 'marginTop' => 20, 'padding' => 10],
                        'children' => [
                            ['type' => 'div', 'props' => ['style' => ['padding' => '15 20', 'fontSize' => 11, 'color' => '#0891b2'], 'children' => 'SCHOOL/CLASS ATTENDANCE']],
                            ['type' => 'div', 'props' => ['style' => ['display' => 'flex', 'flexDirection' => 'row', 'padding' => '10 20'], 'children' => [
                                ['type' => 'div', 'props' => ['style' => ['width' => 200, 'fontSize' => 10, 'color' => '#94a3b8'], 'children' => 'CLASS']],
                                ['type' => 'div', 'props' => ['style' => ['width' => 150, 'fontSize' => 10, 'color' => '#94a3b8'], 'children' => 'RATIO']],
                                ['type' => 'div', 'props' => ['style' => ['width' => 200, 'fontSize' => 10, 'color' => '#94a3b8'], 'children' => 'PERCENTAGE']]
                            ]]],
                            ...$rows,
                            [
                                'type' => 'div',
                                'props' => [
                                    'style' => ['display' => 'flex', 'flexDirection' => 'row', 'alignItems' => 'center', 'padding' => 20, 'backgroundColor' => '#f8fafc', 'borderRadius' => '0 0 12 12'],
                                    'children' => [
                                        ['type' => 'div', 'props' => ['style' => ['width' => 150, 'fontSize' => 12, 'color' => '#1e293b'], 'children' => 'COMBINED:']],
                                        ['type' => 'div', 'props' => ['style' => ['width' => 150, 'fontSize' => 12, 'color' => '#0891b2'], 'children' => '100 / 156']],
                                        ['type' => 'div', 'props' => ['style' => ['width' => 300, 'fontSize' => 12, 'color' => '#0891b2'], 'children' => '64.1% SCHOOL HEALTH']]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        ]
    ]
];

/**
 * STEP 4: Render and Save
 * Use absolute paths relative to root or __DIR__
 */
$generator = new BlueprintImage($blueprint);
$generator->save(__DIR__ . '/../final_looped_report.png');

file_put_contents(__DIR__ . '/final_looped_report.json', json_encode($blueprint, JSON_PRETTY_PRINT));

echo "Looping report generated successfully!\n";
