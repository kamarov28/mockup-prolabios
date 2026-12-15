<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Emergency Fallback Category Structure
    |--------------------------------------------------------------------------
    | Used only when product_categories table is empty or unavailable.
    */
    'default_categories' => [
        'microbiology' => [
            'name' => 'Microbiology',
            'subs' => [
                'food-safety' => 'Food Safety',
                'antimicrobial' => 'Antimicrobial Susceptibility Testing',
                'identification' => 'Microbiological Identification',
                'preservation' => 'Microorganisms Preservation System (BactoBank)',
                'staining' => 'Microbial Staining & Fixatives',
                'consumables' => 'Consumables',
                'mic-test' => 'MIC Test Strip',
                'qc-organisms' => 'QC Organisms',
                'dip-slide' => 'Dip slide',
                'chemical-indicator' => 'Chemical Indicator',
                'latex-agglutination' => 'Latex Agglutination Kits',
                'ready-to-use-culture-media' => 'Ready To Use Culture Media',
                'biological-indicators' => 'Biological Indicators',
                'dehydrated-culture-media' => 'Dehydrated Culture Media',
                'immunology' => 'Immunology',
                'endotoxin' => 'Endotoxin',
            ],
        ],
        'reference-standards' => [
            'name' => 'Reference Standards',
            'subs' => [
                'pharmaceutical' => 'Pharmaceutical Reference Standards',
                'green-standards' => 'Green Standards',
                'environmental' => 'Environmental Standards',
                'food-beverages' => 'Food and Beverages Standards',
                'agro-chemical' => 'Agro Chemical Standards',
            ],
        ],
        'device' => [
            'name' => 'Device',
            'subs' => [
                'bsc-lfc' => 'Bio Safety Cabinet (BSC) and Laminar Flow Cabinet (LFC)',
                'microbiological-instruments' => 'Microbiological Instruments',
                'liquid-handling' => 'Liquid Handling',
                'thermometer' => 'Thermometer',
            ],
        ],
        'instruments' => [
            'name' => 'Instruments',
            'subs' => [
                'liofilchem-giotto-2' => "Liofilchem\u{00AE} Giotto 2",
                'agar-filler' => 'Agar Filler',
                'agar-preparator' => 'Agar Preparator',
                'kinetic-incubating-reader' => 'Kinetic Incubating Microplate Reader',
                'mica-diamidex' => "MICA\u{00AE} Diamidex - Counting Microorganisms Faster",
            ],
        ],
        'food-beverage' => [
            'name' => 'Food & Beverage',
            'subs' => [
                'food-safety' => 'Food Safety',
            ],
        ],
        'veterinary' => [
            'name' => 'Veterinary',
            'subs' => [
                'veterinary-diagnostics' => 'Veterinary Diagnostics',
            ],
        ],
        'chemistry' => [
            'name' => 'Chemistry',
            'subs' => [
                'chemical-indicator' => 'Chemical Indicator',
            ],
        ],
        'consumable' => [
            'name' => 'Consumable',
            'subs' => [
                'consumables' => 'Consumables',
            ],
        ],
    ],
];
