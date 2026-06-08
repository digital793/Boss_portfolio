<?php
require_once __DIR__ . '/includes/bootstrap.php';

// Clear existing map projects first to avoid duplicates
db()->exec("DELETE FROM cms_content WHERE module = 'map_projects'");

$projects = [
    // 2024-present
    [
        'module' => 'map_projects',
        'title' => 'Anna Nagar Tower Park',
        'tag' => 'Parks & Sports',
        'subtitle' => '₹8 Cr',
        'year_label' => '2022',
        'excerpt' => 'Complete renovation of the iconic Tower Park with new amenities, green spaces, and recreational facilities for the community.',
        'map_constituency' => 'annanagar',
        'map_period' => '2024-present',
        'map_pin_x' => 160,
        'map_pin_y' => 238,
        'investment_label' => '₹8 Cr',
        'beneficiaries_label' => '25,000+',
        'is_active' => 1
    ],
    [
        'module' => 'map_projects',
        'title' => 'Anna Nagar Flyover Phase II',
        'tag' => 'Roads',
        'subtitle' => '₹42 Cr',
        'year_label' => '2023',
        'excerpt' => 'Construction of the second phase of the Anna Nagar flyover easing traffic congestion on the Western Expressway.',
        'map_constituency' => 'annanagar',
        'map_period' => '2024-present',
        'map_pin_x' => 195,
        'map_pin_y' => 252,
        'investment_label' => '₹42 Cr',
        'beneficiaries_label' => '80,000+',
        'is_active' => 1
    ],
    [
        'module' => 'map_projects',
        'title' => 'Ayanavaram Govt School',
        'tag' => 'Education',
        'subtitle' => '₹2 Cr',
        'year_label' => '2021',
        'excerpt' => 'Renovation and digital infrastructure upgrade for the government school, benefitting over 800 students with modern classrooms.',
        'map_constituency' => 'villivakkam',
        'map_period' => '2024-present',
        'map_pin_x' => 165,
        'map_pin_y' => 118,
        'investment_label' => '₹2 Cr',
        'beneficiaries_label' => '800+',
        'is_active' => 1
    ],
    [
        'module' => 'map_projects',
        'title' => 'Padi IT Park',
        'tag' => 'Digital',
        'subtitle' => '₹16 Cr',
        'year_label' => '2024',
        'excerpt' => 'State-of-the-art IT park development at Padi to boost digital employment and entrepreneurship in North-West Chennai.',
        'map_constituency' => 'villivakkam',
        'map_period' => '2024-present',
        'map_pin_x' => 262,
        'map_pin_y' => 138,
        'investment_label' => '₹16 Cr',
        'beneficiaries_label' => '3,000+',
        'is_active' => 1
    ],
    // 2019-2024
    [
        'module' => 'map_projects',
        'title' => 'Villivakkam Temple Restoration',
        'tag' => 'Parks & Sports',
        'subtitle' => '₹2.5 Cr',
        'year_label' => '2020',
        'excerpt' => 'Heritage restoration of the historic Abirami Amman Temple with modern facilities.',
        'map_constituency' => 'villivakkam',
        'map_period' => '2019-2024',
        'map_pin_x' => 200,
        'map_pin_y' => 105,
        'investment_label' => '₹2.5 Cr',
        'beneficiaries_label' => '8,000+',
        'is_active' => 1
    ],
    [
        'module' => 'map_projects',
        'title' => 'Anna Nagar Main Road Upgrade',
        'tag' => 'Roads',
        'subtitle' => '₹18 Cr',
        'year_label' => '2020',
        'excerpt' => 'Major road widening and resurfacing project on Anna Nagar Main Road.',
        'map_constituency' => 'annanagar',
        'map_period' => '2019-2024',
        'map_pin_x' => 230,
        'map_pin_y' => 240,
        'investment_label' => '₹18 Cr',
        'beneficiaries_label' => '50,000+',
        'is_active' => 1
    ]
];

foreach ($projects as $p) {
    $cols = array_keys($p);
    $placeholders = array_fill(0, count($cols), '?');
    $sql = "INSERT INTO cms_content (" . implode(',', $cols) . ") VALUES (" . implode(',', $placeholders) . ")";
    $st = db()->prepare($sql);
    $st->execute(array_values($p));
}

echo "Inserted " . count($projects) . " sample map projects.\n";
