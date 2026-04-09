<?php

require __DIR__ . '/vendor/autoload.php';

use Ahtesham\BlueprintImage\BlueprintImage;

// THE "WOW" FINAL TEST: Academic Performance Dashboard
$blueprint = [
    'width' => 800,
    'height' => 600,
    'layout' => [
        'type' => 'div',
        'props' => [
            'style' => [
                'display' => 'flex',
                'flexDirection' => 'column',
                'backgroundColor' => '#0f172a',
                'padding' => 40,
                'width' => 800,
                'height' => 600,
            ],
            'children' => [
                // Header
                [
                    'type' => 'div',
                    'props' => [
                        'style' => [
                            'display' => 'flex',
                            'justifyContent' => 'space-between',
                            'alignItems' => 'center',
                            'borderBottom' => '1px solid #334155',
                            'paddingBottom' => 20,
                        ],
                        'children' => [
                            [
                                'type' => 'div',
                                'props' => [
                                    'style' => ['color' => '#38bdf8', 'fontSize' => 20],
                                    'children' => 'MOMIN SCHOLAR PORTAL'
                                ]
                            ],
                            [
                                'type' => 'div',
                                'props' => [
                                    'style' => ['color' => '#94a3b8', 'fontSize' => 12],
                                    'children' => 'SESSION 2026-27'
                                ]
                            ]
                        ]
                    ]
                ],
                // Student Info Hero
                [
                    'type' => 'div',
                    'props' => [
                        'style' => [
                            'display' => 'flex',
                            'backgroundColor' => '#1e293b',
                            'padding' => 30,
                            'marginTop' => 30,
                            'borderRadius' => 12,
                        ],
                        'children' => [
                            [
                                'type' => 'div',
                                'props' => [
                                    'style' => [
                                        'display' => 'flex',
                                        'flexDirection' => 'column',
                                    ],
                                    'children' => [
                                        ['type' => 'div', 'props' => ['style' => ['color' => '#ffffff', 'fontSize' => 24], 'children' => 'Ahtesham Anwaar']],
                                        ['type' => 'div', 'props' => ['style' => ['color' => '#38bdf8', 'fontSize' => 14], 'children' => 'Student ID: MSP-2026-001']]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                // Performance Grid Simulation
                [
                    'type' => 'div',
                    'props' => [
                        'style' => [
                            'display' => 'flex',
                            'justifyContent' => 'space-between',
                            'marginTop' => 30,
                        ],
                        'children' => [
                            [
                                'type' => 'div',
                                'props' => [
                                    'style' => ['backgroundColor' => '#0ea5e9', 'padding' => 20, 'width' => 230],
                                    'children' => [
                                        ['type' => 'div', 'props' => ['style' => ['color' => '#ffffff', 'fontSize' => 10], 'children' => 'ATTENDANCE']],
                                        ['type' => 'div', 'props' => ['style' => ['color' => '#ffffff', 'fontSize' => 22, 'paddingTop' => 10], 'children' => '98.5%']]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'div',
                                'props' => [
                                    'style' => ['backgroundColor' => '#8b5cf6', 'padding' => 20, 'width' => 230],
                                    'children' => [
                                        ['type' => 'div', 'props' => ['style' => ['color' => '#ffffff', 'fontSize' => 10], 'children' => 'CURRENT GPA']],
                                        ['type' => 'div', 'props' => ['style' => ['color' => '#ffffff', 'fontSize' => 22, 'paddingTop' => 10], 'children' => '3.92']]
                                    ]
                                ]
                            ],
                            [
                                'type' => 'div',
                                'props' => [
                                    'style' => ['backgroundColor' => '#10b981', 'padding' => 20, 'width' => 230],
                                    'children' => [
                                        ['type' => 'div', 'props' => ['style' => ['color' => '#ffffff', 'fontSize' => 10], 'children' => 'RANK']],
                                        ['type' => 'div', 'props' => ['style' => ['color' => '#ffffff', 'fontSize' => 22, 'paddingTop' => 10], 'children' => '1st / 156']]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ],
                // Footer
                [
                    'type' => 'div',
                    'props' => [
                        'style' => [
                            'display' => 'flex',
                            'justifyContent' => 'center',
                            'marginTop' => 'auto',
                            'padding' => 20,
                            'borderTop' => '1px solid #334155',
                        ],
                        'children' => [
                            ['type' => 'div', 'props' => ['style' => ['color' => '#64748b', 'fontSize' => 11], 'children' => 'CONFIDENTIAL • FOR AUTHORIZED USE ONLY']]
                        ]
                    ]
                ]
            ]
        ]
    ]
];

$generator = new BlueprintImage($blueprint);
$generator->save(__DIR__ . '/academic_dashboard_final.png');

echo "Final premium dashboard generated successfully!\n";
