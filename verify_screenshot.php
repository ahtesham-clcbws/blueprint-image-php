<?php

require __DIR__ . '/vendor/autoload.php';

use Ahtesham\BlueprintImage\BlueprintImage;

$data = [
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

$rows = array_map(function($item) {
    // Fill color logic
    $fillColor = '#ef4444'; // Red
    if ($item['Percent'] >= 80) $fillColor = '#10b981'; // Green
    else if ($item['Percent'] >= 50) $fillColor = '#f59e0b'; // Orange

    return [
        'type' => 'div',
        'props' => [
            'style' => [
                'display' => 'flex',
                'flexDirection' => 'row',
                'alignItems' => 'center',
                'padding' => 15,
                'borderBottom' => '1px solid #f1f5f9'
            ],
            'children' => [
                // Class Name
                ['type' => 'div', 'props' => ['style' => ['width' => 180, 'fontSize' => 11, 'color' => '#1e293b'], 'children' => $item['Class']]],
                // Ratio
                ['type' => 'div', 'props' => ['style' => ['width' => 180, 'fontSize' => 11, 'color' => '#475569', 'fontStyle' => 'italic'], 'children' => $item['Ratio']]],
                // Progress Bar
                [
                    'type' => 'div',
                    'props' => [
                        'style' => [
                            'display' => 'flex',
                            'width' => 200,
                            'height' => 8,
                            'backgroundColor' => '#f1f5f9',
                            'borderRadius' => 4,
                        ],
                        'children' => [
                            [
                                'type' => 'div',
                                'props' => [
                                    'style' => [
                                        'width' => ($item['Percent'] * 2) ?: 1, // 200px track
                                        'height' => 8,
                                        'backgroundColor' => ($item['Percent'] > 0 ? $fillColor : '#f1f5f9'),
                                        'borderRadius' => 4,
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                // Status
                [
                    'type' => 'div',
                    'props' => [
                        'style' => [
                            'width' => 160, 
                            'fontSize' => 11, 
                            'color' => ($item['Percent'] > 0 || $item['Ratio'] === '0 / 0' ? '#059669' : '#ef4444'), 
                            'textAlign' => 'right'
                        ], 
                        'children' => $item['Status']
                    ]
                ]
            ]
        ]
    ];
}, $data);

$blueprint = [
    'width' => 800,
    'height' => 900,
    'layout' => [
        'type' => 'div',
        'props' => [
            'style' => [
                'display' => 'flex',
                'flexDirection' => 'column',
                'backgroundColor' => '#f8fafc',
                'padding' => 20,
                'width' => 800,
                'height' => 900,
            ],
            'children' => [
                // Header Panel
                [
                    'type' => 'div',
                    'props' => [
                        'style' => [
                            'display' => 'flex',
                            'flexDirection' => 'row',
                            'justifyContent' => 'space-between',
                            'alignItems' => 'center',
                            'backgroundColor' => '#ffffff',
                            'padding' => 20,
                            'borderRadius' => 12,
                            'border' => '1px solid #e2e8f0',
                        ],
                        'children' => [
                            [
                                'type' => 'div',
                                'props' => [
                                    'style' => ['display' => 'flex', 'flexDirection' => 'row', 'alignItems' => 'center'],
                                    'children' => [
                                        // Real PNG Icon
                                        [
                                            'type' => 'img', 
                                            'props' => [
                                                'src' => '/home/ahtesham/.gemini/antigravity/brain/24e5a953-16fc-4e31-8191-7b3afaa35837/school_icon_1775729441162.png',
                                                'style' => ['width' => 30, 'height' => 30, 'marginRight' => 15]
                                            ]
                                        ],
                                        [
                                            'type' => 'div',
                                            'props' => [
                                                'style' => ['display' => 'flex', 'flexDirection' => 'column'],
                                                'children' => [
                                                    ['type' => 'div', 'props' => ['style' => ['fontSize' => 9, 'color' => '#64748b'], 'children' => 'CAMPUS INTELLIGENCE']],
                                                    ['type' => 'div', 'props' => ['style' => ['fontSize' => 14, 'color' => '#1e293b'], 'children' => 'Strategic Operational Monitor']]
                                                ]
                                            ]
                                        ]
                                    ]
                                ]
                            ],
                            // Dropdown pill
                            ['type' => 'div', 'props' => ['style' => ['backgroundColor' => '#eff6ff', 'padding' => '8 15', 'borderRadius' => 20, 'border' => '1px solid #e2e8f0', 'color' => '#1e293b', 'fontSize' => 12], 'children' => 'TGS \/']]
                        ]
                    ]
                ],
                // Main Table Panel
                [
                    'type' => 'div',
                    'props' => [
                        'style' => [
                            'display' => 'flex',
                            'flexDirection' => 'column',
                            'backgroundColor' => '#ffffff',
                            'marginTop' => 20,
                            'borderRadius' => 12,
                            'border' => '1px solid #e2e8f0',
                            'padding' => 10,
                        ],
                        'children' => [
                            // Section Header
                            [
                                'type' => 'div',
                                'props' => [
                                    'style' => ['display' => 'flex', 'justifyContent' => 'space-between', 'padding' => '15 20', 'borderBottom' => '1px solid #e2e8f0'],
                                    'children' => [
                                        ['type' => 'div', 'props' => ['style' => ['color' => '#0891b2', 'fontSize' => 11], 'children' => 'SCHOOL/CLASS ATTENDANCE']],
                                        ['type' => 'div', 'props' => ['style' => ['color' => '#1e293b', 'fontSize' => 11, 'backgroundColor' => '#f8fafc', 'padding' => '4 10', 'borderRadius' => 5, 'border' => '1px solid #e2e8f0'], 'children' => '09 Apr 2026']]
                                    ]
                                ]
                            ],
                            // Table Labels
                            [
                                'type' => 'div',
                                'props' => [
                                    'style' => ['display' => 'flex', 'flexDirection' => 'row', 'padding' => '10 15'],
                                    'children' => [
                                        ['type' => 'div', 'props' => ['style' => ['width' => 180, 'fontSize' => 10, 'color' => '#94a3b8'], 'children' => 'CLASS']],
                                        ['type' => 'div', 'props' => ['style' => ['width' => 180, 'fontSize' => 10, 'color' => '#94a3b8'], 'children' => 'RATIO']],
                                        ['type' => 'div', 'props' => ['style' => ['width' => 200, 'fontSize' => 10, 'color' => '#94a3b8'], 'children' => 'PERCENTAGE']],
                                        ['type' => 'div', 'props' => ['style' => ['width' => 160, 'fontSize' => 10, 'color' => '#94a3b8', 'textAlign' => 'right'], 'children' => 'DAY STATUS']]
                                    ]
                                ]
                            ],
                            // Class Rows
                            ...$rows,
                            // Footer
                            [
                                'type' => 'div',
                                'props' => [
                                    'style' => [
                                        'display' => 'flex',
                                        'flexDirection' => 'row',
                                        'alignItems' => 'center',
                                        'padding' => 20,
                                        'backgroundColor' => '#f8fafc',
                                        'borderRadius' => '0 0 12 12'
                                    ],
                                    'children' => [
                                        ['type' => 'div', 'props' => ['style' => ['width' => 180, 'fontSize' => 14, 'color' => '#1e293b'], 'children' => 'COMBINED:']],
                                        ['type' => 'div', 'props' => ['style' => ['width' => 180, 'fontSize' => 14, 'color' => '#0891b2'], 'children' => '100 \/ 156']],
                                        ['type' => 'div', 'props' => ['style' => ['width' => 360, 'fontSize' => 14, 'color' => '#0891b2'], 'children' => '64.1% SCHOOL HEALTH']]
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

$generator = new BlueprintImage($blueprint);
$generator->save(__DIR__ . '/screenshot_replication.png');

echo "Screenshot replication generated successfully!\n";
