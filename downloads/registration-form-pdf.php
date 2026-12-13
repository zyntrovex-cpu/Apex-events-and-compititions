<?php
/**
 * Dynamic PDF export of the All Karachi Table Tennis League 2026
 * registration form. The layout is generated from the same spec file as
 * the live online form, so any update to the form reflects here on the
 * next download — no separate PDF file to keep in sync.
 */

require_once dirname(__DIR__) . '/config/app.php';
require_once dirname(__DIR__) . '/vendor/fpdf/fpdf.php';

$spec = require dirname(__DIR__) . '/includes/tt_league_form_spec.php';
$ev   = $spec['event'];
$cats = $spec['categories'];

// Transliterate to Latin-1 so FPDF (core fonts) renders typographic quotes/dashes.
function tx(string $s): string {
    $s = str_replace(
        ["\xE2\x80\x99","\xE2\x80\x98","\xE2\x80\x9C","\xE2\x80\x9D","\xE2\x80\x93","\xE2\x80\x94","\xC2\xB7","\xE2\x80\xA2","\xC2\xA0","\xE2\x80\xA6","\xC2\xA3"],
        ["'","'","\"","\"","-","-","·","-"," ","...","GBP"],
        $s
    );
    // Rs and common unicode kept; convert the remainder to Windows-1252 (Latin-1 superset).
    return @iconv('UTF-8', 'windows-1252//TRANSLIT', $s) ?: $s;
}

class RegForm extends FPDF {
    public $ev = [];
    function Header() {
        // Top brand bar
        $this->SetFillColor(14, 26, 43); // navy
        $this->Rect(0, 0, 210, 26, 'F');
        // Orange accent block on the left (stand-in for the triangular logo)
        $this->SetFillColor(245, 110, 46);
        $this->Rect(10, 6, 4, 14, 'F');
        // Title text
        $this->SetTextColor(255);
        $this->SetFont('Helvetica','B',16);
        $this->SetXY(20, 6);
        $this->Cell(120, 7, tx('APEX EVENTS & COMPETITIONS'));
        $this->SetFont('Helvetica','',9);
        $this->SetXY(20, 14);
        $this->Cell(120, 5, tx('All Karachi Table Tennis League 2026 - Team Registration'));
        // Right side event date
        $this->SetFont('Helvetica','B',10);
        $this->SetXY(140, 6);
        $this->Cell(60, 6, tx('Sun 20 Dec 2026'), 0, 0, 'R');
        $this->SetFont('Helvetica','',8);
        $this->SetXY(140, 13);
        $this->Cell(60, 5, tx('12 PM - 5 PM | Al-Kawthar University'), 0, 0, 'R');
        $this->SetXY(140, 18);
        $this->Cell(60, 5, tx('Return before Fri 18 Dec 2026'), 0, 0, 'R');

        $this->SetY(32);
        $this->SetTextColor(0);
    }

    function Footer() {
        $this->SetY(-14);
        $this->SetFont('Helvetica','',8);
        $this->SetTextColor(100);
        $this->Cell(0, 5, tx('apexcompetitions.org/table-tennis-league  |  WhatsApp 0330 2051914 / 0332 3872881-82'), 0, 1, 'C');
        $this->Cell(0, 4, tx('Page ') . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    /* small helper — colored section band */
    function SectionBand(string $title) {
        $this->Ln(2);
        $this->SetFillColor(245, 197, 66); // yellow accent
        $this->SetTextColor(14, 26, 43);
        $this->SetFont('Helvetica','B',11);
        $this->Cell(0, 7, '  ' . tx($title), 0, 1, 'L', true);
        $this->Ln(1);
        $this->SetTextColor(0);
    }

    function LabeledLine(string $label, float $labelW = 55, float $lineW = 0) {
        $this->SetFont('Helvetica','B',9);
        $this->Cell($labelW, 7, tx($label));
        $this->SetFont('Helvetica','',9);
        $w = $lineW > 0 ? $lineW : (190 - $labelW);
        $y = $this->GetY();
        $x = $this->GetX();
        $this->Line($x, $y + 6, $x + $w, $y + 6);
        $this->Cell($w, 7, '');
        $this->Ln(7);
    }

    function Checkbox(string $label, float $w = 60) {
        $y = $this->GetY();
        $x = $this->GetX();
        $this->Rect($x + 1, $y + 1.5, 3.5, 3.5);
        $this->SetFont('Helvetica','',9);
        $this->Cell($w, 7, '      ' . tx($label));
    }
}

$pdf = new RegForm('P','mm','A4');
$pdf->ev = $ev;
$pdf->AliasNbPages();
$pdf->SetTitle('All Karachi Table Tennis League 2026 - Registration Form');
$pdf->SetAuthor('APEX Events & Competitions');
$pdf->SetCreator('apexcompetitions.org');
$pdf->SetMargins(12, 32, 12);
$pdf->SetAutoPageBreak(true, 18);
$pdf->AddPage();

// Intro paragraph
$pdf->SetFont('Helvetica','',9);
$intro = sprintf(
    'Straight knockout | Prize pool %s | Trophies, medals and certificates | Title: Apex All Karachi Champion. Return before %s on WhatsApp %s or %s, or online at %s. One form per entry (team, singles player or mixed pair). Fill in CAPITAL letters.',
    $ev['prize_pool'], $ev['deadline'], $ev['whatsapp'], $ev['whatsapp2'], $ev['website']
);
$pdf->MultiCell(0, 4.6, tx($intro));
$pdf->Ln(1);

/* 1. Institution & team manager */
$pdf->SectionBand('1. Institution and team manager');
$pdf->SetFont('Helvetica','B',9);
$pdf->Cell(40, 7, tx('Institution type:'));
$pdf->Checkbox('University', 30);
$pdf->Checkbox('College', 24);
$pdf->Checkbox('Institute', 26);
$pdf->Checkbox('Other:', 55);
$pdf->Ln(8);

$pdf->LabeledLine('Institution name', 45);
$pdf->LabeledLine('Campus / area',    45, 60);
$pdf->SetXY($pdf->GetX() + 60, $pdf->GetY() - 7);
$pdf->LabeledLine('Head of sports / Principal', 55);
$pdf->LabeledLine('Team manager',     45, 60);
$pdf->SetXY($pdf->GetX() + 60, $pdf->GetY() - 7);
$pdf->LabeledLine('Designation',      35);
$pdf->LabeledLine('Mobile / WhatsApp', 45, 60);
$pdf->SetXY($pdf->GetX() + 60, $pdf->GetY() - 7);
$pdf->LabeledLine('Email',            25);

/* 2. Category */
$pdf->SectionBand('2. Category (tick one)');
$pdf->SetFont('Helvetica','',9);
$col = 0;
foreach ($cats as $key => $meta) {
    [$label, $count, $divisionLabel, $compo] = $meta;
    $pdf->Checkbox($label . ' (' . $compo . ')', 95);
    $col++;
    if ($col % 2 === 0) $pdf->Ln(6);
}
if ($col % 2 !== 0) $pdf->Ln(6);
$pdf->SetFont('Helvetica','I',8);
$pdf->SetTextColor(70);
$pdf->MultiCell(0, 4.5, tx('Players: Team 2 | Singles 1 | Mixed Doubles 2 (1 male + 1 female). A category is dropped if it has fewer than 4 registrations.'));
$pdf->SetTextColor(0);

/* 3. Player details */
$pdf->SectionBand('3. Player details (maximum 2 players)');
$pdf->SetFont('Helvetica','B',9);
$pdf->SetFillColor(246, 243, 236);
$pdf->Cell(8,  7, '#',                   1, 0, 'C', true);
$pdf->Cell(60, 7, tx('Player name'),     1, 0, 'L', true);
$pdf->Cell(14, 7, tx('M/F'),             1, 0, 'C', true);
$pdf->Cell(42, 7, tx('Programme / class'),1, 0, 'L', true);
$pdf->Cell(36, 7, tx('Student reg. no.'),1, 0, 'L', true);
$pdf->Cell(26, 7, tx('Mobile'),          1, 1, 'L', true);
$pdf->SetFont('Helvetica','',9);
for ($i = 1; $i <= 2; $i++) {
    $pdf->Cell(8,  9, (string)$i, 1, 0, 'C');
    $pdf->Cell(60, 9, '',          1);
    $pdf->Cell(14, 9, '',          1);
    $pdf->Cell(42, 9, '',          1);
    $pdf->Cell(36, 9, '',          1);
    $pdf->Cell(26, 9, '',          1, 1);
}
$pdf->SetFont('Helvetica','I',8);
$pdf->SetTextColor(70);
$pdf->MultiCell(0, 4.5, tx('No ID copies needed - just the registration number. Singles: fill in row 1 only.'));
$pdf->SetTextColor(0);

/* 4. Entry fee */
$pdf->SectionBand('4. Entry fee');
$pdf->SetFont('Helvetica','B',9);
$pdf->MultiCell(0, 5.2, tx('Singles ' . $spec['fees']['singles'] . ' | Doubles / Team ' . $spec['fees']['team'] . '. ' . $spec['fees']['partner'] . '.'));
$pdf->SetFont('Helvetica','',9);
$pdf->MultiCell(0, 4.6, tx('Pay via JazzCash to ' . $ev['jazzcash_payee'] . ' and attach the payment screenshot (or submit online at ' . $ev['website'] . ').'));
$pdf->Ln(1);
$pdf->SetFont('Helvetica','B',9);
$pdf->Cell(30, 7, tx('This entry is:'));
$pdf->Checkbox('Partner institute free entry (1 per institute)', 90);
$pdf->Checkbox('Paid - Transaction ID:', 70);
$pdf->SetFont('Helvetica','',9);
$x = $pdf->GetX();
$y = $pdf->GetY();
$pdf->Line($x - 38, $y + 6, $x + 2, $y + 6);
$pdf->Ln(8);

/* 5. Declaration */
$pdf->SectionBand('5. Declaration');
$pdf->SetFont('Helvetica','',9);
$pdf->MultiCell(0, 4.8, tx('We confirm that every player listed is an enrolled student of this institution and agree to the league rules. APEX may photograph, film and livestream matches.'));
$pdf->Ln(1);
$pdf->SetFont('Helvetica','B',9);
$pdf->Cell(28, 9, tx('Name'), 1);
$pdf->Cell(78, 9, '',        1);
$pdf->Cell(28, 9, tx('Signature'), 1);
$pdf->Cell(52, 9, '',        1, 1);
$pdf->Cell(28, 9, tx('Date'), 1);
$pdf->Cell(78, 9, '',        1);
$pdf->Cell(28, 9, tx('Stamp & sign (partner free entry)'), 1);
$pdf->Cell(52, 9, '',        1, 1);

/* Footer note — sponsors & contact */
$pdf->Ln(3);
$pdf->SetFont('Helvetica','I',8);
$pdf->SetTextColor(70);
$pdf->MultiCell(0, 4, tx('Presented by Dada Farm | Venue partner: Al-Kawthar University | Sponsors: Aaima Ai, PrimXact, MIR Construction Company, Pets Dunya'));
$pdf->SetTextColor(0);

// Send as attachment with dated filename
$filename = 'apex-tt-league-registration-form-' . date('Y-m-d') . '.pdf';
$pdf->Output('D', $filename);
