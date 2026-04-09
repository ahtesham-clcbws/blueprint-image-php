<?php

require __DIR__ . '/vendor/autoload.php';

use Ahtesham\BlueprintImage\BlueprintImage;

$data = [
    ['Class' => 'Nur',  'Ratio' => '0 / 0',   'Percent' => 0,    'Status' => 'Regular Class Day'],
    ['Class' => 'KG',   'Ratio' => '8 / 13',  'Percent' => 81.5, 'Status' => 'Regular Class Day'],
    ['Class' => 'I',    'Ratio' => '12 / 18', 'Percent' => 66.7, 'Status' => 'Regular Class Day'],
    ['Class' => 'II',   'Ratio' => '13 / 21', 'Percent' => 61.9, 'Status' => 'Regular Class Day'],
    ['Class' => 'III',  'Ratio' => '19 / 23', 'Percent' => 82.6, 'Status' => 'Regular Class Day'],
    ['Class' => 'IV',   'Ratio' => '0 / 20',  'Percent' => 0,    'Status' => 'Regular Class Day'],
    ['Class' => 'V',    'Ratio' => '9 / 16',  'Percent' => 56.3, 'Status' => 'Regular Class Day'],
    ['Class' => 'VI',   'Ratio' => '9 / 15',  'Percent' => 60.0, 'Status' => 'Regular Class Day'],
    ['Class' => 'VII',  'Ratio' => '8 / 15',  'Percent' => 53.3, 'Status' => 'Regular Class Day'],
    ['Class' => 'VIII', 'Ratio' => '12 / 15', 'Percent' => 80.0, 'Status' => 'Regular Class Day'],
];

// Map data to blueprint nodes
$rows = array_map(function($item) {
    return [
        'type' => 'div',
        'props' => [
            'style' => [
                'display' => 'flex',
                'justifyContent' => 'space-between',
                'padding' => '12',
                'borderBottom' => '1px solid #f1f5f9'
            ],
            'children' => [
                [
                    'type' => 'span',
                    'props' => [
                        'style' => ['fontSize' => 11, 'color' => '#334155'],
                        'children' => $item['Class'] . ": " . $item['Ratio'] . " (" . $item['Percent'] . "%)"
                    ]
                ],
                [
                    'type' => 'span',
                    'props' => [
                        'style' => [
                            'fontSize' => 9, 
                            'fontWeight' => 'bold', 
                            'color' => ($item['Percent'] > 0 ? '#10b981' : '#ef4444')
                        ],
                        'children' => ($item['Percent'] > 0 ? 'ACTIVE' : 'NO DATA')
                    ]
                ]
            ]
        ]
    ];
}, $data);

$blueprint = [
    'width' => 700,
    'height' => 850,
    'layout' => [
        'type' => 'div',
        'props' => [
            'style' => [
                'display' => 'flex',
                'flexDirection' => 'column',
                'backgroundColor' => '#f1f5f9',
                'padding' => 20,
                'width' => 700,
                'height' => 850,
            ],
            'children' => [
                // Header
                [
                    'type' => 'div',
                    'props' => [
                        'style' => [
                            'display' => 'flex',
                            'flexDirection' => 'column',
                            'backgroundColor' => '#ffffff',
                            'padding' => 24,
                            'width' => 660,
                        ],
                        'children' => [
                            ['type' => 'div', 'props' => ['style' => ['color' => '#94a3b8', 'fontSize' => 9], 'children' => 'CAMPUS INTELLIGENCE']],
                            ['type' => 'div', 'props' => ['style' => ['color' => '#1e293b', 'fontSize' => 14, 'paddingTop' => 4], 'children' => 'Strategic Operational Monitor | TGS']]
                        ]
                    ]
                ],
                // Full Content Table
                [
                    'type' => 'div',
                    'props' => [
                        'style' => [
                            'display' => 'flex',
                            'flexDirection' => 'column',
                            'backgroundColor' => '#ffffff',
                            'marginTop' => 15,
                            'width' => 660,
                        ],
                        'children' => $rows
                    ]
                ],
                // Footer
                [
                    'type' => 'div',
                    'props' => [
                        'style' => [
                            'display' => 'flex',
                            'backgroundColor' => '#1e293b',
                            'padding' => 24,
                            'marginTop' => 15,
                            'width' => 660,
                        ],
                        'children' => [
                            ['type' => 'div', 'props' => ['style' => ['color' => '#ffffff', 'fontSize' => 12], 'children' => 'Combined Attendance: 90 / 156 (57.7%)']]
                        ]
                    ]
                ]
            ]
        ]
    ]
];

$generator = new BlueprintImage($blueprint);
$generator->save(__DIR__ . '/full_report_test.png');

echo "Full report test generated successfully!\n";
