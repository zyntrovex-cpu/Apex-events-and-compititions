<?php
/**
 * Single source of truth for the All Karachi Table Tennis League 2026
 * registration form. The live form (register-tt-league.php), the server-
 * side handler (handlers/register_tt_league.php) and the downloadable
 * PDF (downloads/registration-form-pdf.php) all read from here, so
 * editing one spec updates every surface at once.
 */

return [
    'event' => [
        'name'       => 'All Karachi Table Tennis League 2026',
        'date'       => 'Sunday, 20 December 2026',
        'time'       => '12 PM – 5 PM (report by 11:30 AM)',
        'venue'      => 'Al-Kawthar University',
        'venue_addr' => 'Street 9, Block 7, Main University Road, Gulshan-e-Iqbal, Karachi',
        'prize_pool' => 'Rs 25,000 (Rs 5,000 to each category winner)',
        'deadline'   => 'Friday, 18 December 2026',
        'website'    => 'apexcompetitions.org/table-tennis-league',
        'whatsapp'   => '0330 2051914',
        'whatsapp2'  => '0332 3872881-82',
        'jazzcash_payee' => 'Wajeeha Siddique',
    ],
    'categories' => [
        'mens_team'      => ["Men's / Boys' Team",       2, "Men's / Boys'",       'Team of 2'],
        'womens_team'    => ["Women's / Girls' Team",    2, "Women's / Girls'",    'Team of 2'],
        'mens_singles'   => ["Men's / Boys' Singles",    1, "Men's / Boys'",       '1 player'],
        'womens_singles' => ["Women's / Girls' Singles", 1, "Women's / Girls'",    '1 player'],
        'mixed_doubles'  => ['Mixed Doubles',            2, 'Mixed',               '1 male + 1 female'],
    ],
    'fees' => [
        'singles' => 'Rs 500',
        'team'    => 'Rs 1,000',
        'partner' => '1 FREE entry per APEX partner institute',
    ],
    'fields' => [
        ['key' => 'category',            'label' => 'Category',                      'type' => 'choice', 'required' => true],
        ['key' => 'institute_name',      'label' => 'Institute name',                'type' => 'text',   'required' => true],
        ['key' => 'player1_name',        'label' => 'Player 1 — Full name (CAPS)',   'type' => 'text',   'required' => true],
        ['key' => 'player1_student_id',  'label' => 'Player 1 — Student ID / reg.',  'type' => 'text',   'required' => true],
        ['key' => 'player2_name',        'label' => 'Player 2 — Full name (CAPS)',   'type' => 'text',   'required' => 'if_team'],
        ['key' => 'player2_student_id',  'label' => 'Player 2 — Student ID / reg.',  'type' => 'text',   'required' => 'if_team'],
        ['key' => 'contact_whatsapp',    'label' => 'Contact (WhatsApp)',            'type' => 'tel',    'required' => true, 'hint' => '11 digits starting 03'],
        ['key' => 'partner_free_entry',  'label' => 'Partner institute free entry',  'type' => 'check',  'required' => false, 'hint' => 'Payment screenshot not needed'],
        ['key' => 'payment_screenshot',  'label' => 'JazzCash payment screenshot',   'type' => 'file',   'required' => 'unless_partner_free', 'hint' => 'JPG / PNG / PDF, max 5 MB'],
    ],
    'rules_short' => [
        'Straight knockout. Best of 3 games to 10 points.',
        'A category is dropped if it has fewer than 4 registrations.',
        'Players must report by 11:30 AM; late players may forfeit.',
        'Matching kit colours for team and mixed doubles pairs.',
        'Fees are non-refundable, except when a category is dropped.',
    ],
];
