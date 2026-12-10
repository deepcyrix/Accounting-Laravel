<?php

namespace App\Helpers;

use InvalidArgumentException;
use setasign\Fpdi\Fpdi;

/**
 * BIR Form 1601-EQ (January 2019 ENCS) - Quarterly Remittance Return of
 * Creditable Income Taxes Withheld (Expanded).
 *
 * Template: 2 pages, 612 x 936 pt (215.9 x 330.2 mm "long" bond). Put the blank
 * form at public/pdf/templates/BIR_1601EQ.pdf (or set BIR1601EQHelper::$templatePath).
 * Page 1 is the return. Page 2 is the ATC schedule; only its TIN / name header
 * is filled in.
 *
 * All geometry was read from the template's own drawing data (tick marks, rules,
 * checkbox rectangles), not eyeballed. Tables are stored in PDF points (1/72 in)
 * exactly as measured and converted to mm (Fpdi default) when drawing.
 *
 * ---------------------------------------------------------------------------
 * AMOUNTS
 * ---------------------------------------------------------------------------
 * Amount cells are pesos + centavos (the "." cell is pre-printed). Accepts
 * int/float/"1,234.50"/"(1,234.50)"/"-1234.5"; rounded to 2 decimals.
 * null or '' prints nothing; 0 prints 0.00. Negative values (over-remittance)
 * print NEGATIVE_MARK in the cell before the first peso digit.
 * Nothing is auto-computed: pass the totals (items 19, 25, 26, 30, 31) you want printed.
 *
 * ---------------------------------------------------------------------------
 * DATA KEYS ($data)
 * ---------------------------------------------------------------------------
 * Header
 *   year             4 digits (item 1)
 *   quarter          1 | 2 | 3 | 4        (item 2)
 *   amended          bool                  (item 3)
 *   any_tax_withheld bool                  (item 4)
 *   num_sheets       up to 2 digits        (item 5)
 *
 * Part I
 *   tin              first 9 digits are the TIN; digits 10-14 (if present) are the branch code
 *   branch_code      5 digits; overrides the tin tail. Defaults to 00000 when a TIN is given
 *   rdo_code         3 digits (zero-padded)
 *   withholding_agent_name   40 cells, then shrinks (item 8; also printed on page 2)
 *   address          40 + 31 cells across the 2 rows, then shrinks (item 9)
 *   zip_code         4 digits (item 9A)
 *   contact_number   12 cells (item 10)
 *   category         'private' | 'government' (item 11)
 *   email            34 cells (item 12)
 *
 * Part II
 *   rows             list of up to 6 arrays (items 13-18), each with:
 *                      atc (5 chars), tax_base, tax_rate (10 / '10' / '10%' / '1/2 of 1%'), tax_withheld
 *   item_19 .. item_31     amounts (see AMOUNTS)
 *   over_remittance  'refund' | 'tcc' | 'carry_over'   (one box only)
 *
 * Signatories (printed name above the "Signature over Printed Name" caption)
 *   individual_name, individual_title, individual_tin
 *   non_individual_name, non_individual_title, non_individual_tin
 *   agent_accreditation_no, agent_issue_date, agent_expiry_date   (dates: MMDDYYYY, printed MM/DD/YYYY)
 *
 * Part III (details of payment)
 *   pay32_bank (5), pay32_number (6), pay32_date "MMDDYYYY", pay32_amount   (Cash/Bank Debit Memo)
 *   pay33_bank,     pay33_number,     pay33_date,            pay33_amount   (Check)
 *   pay34_number,   pay34_date,       pay34_amount                          (Tax Debit Memo)
 *   pay35_specify (26 chars), pay35_amount                                  (Others)
 */
class BIR1601EQHelper
{
    /** Override when the template is not at public/pdf/templates/BIR_1601EQ.pdf */
    public static ?string $templatePath = null;

    /** mm per PDF point. */
    private const PT = 25.4 / 72;

    /** Printed in the cell before the first peso digit of a negative amount. */
    private const NEGATIVE_MARK = '-';

    private const DIGIT_PT = 9;
    private const TEXT_PT = 8;
    private const FONT_MIN_PT = 4.5;

    // ======================================================================
    // SHARED GRIDS (points)
    // ======================================================================

    /** 40-cell comb used by name / address / email rows (and page 2 header). */
    private const FULL_B = [17.64, 31.92, 46.32, 60.72, 75.02, 89.42, 103.82, 118.22, 132.5, 146.9,
        161.3, 175.58, 189.98, 204.41, 218.69, 233.09, 247.37, 261.65, 276.05, 290.45, 304.73,
        319.01, 333.43, 347.83, 362.11, 376.39, 390.79, 405.19, 419.47, 433.87, 448.15, 462.46,
        476.86, 491.14, 505.42, 519.7, 534.1, 549.1, 564.22, 579.34, 594.48];

    // Amount grids: whole-peso cells, then the 2 centavo cells (the dot cell is pre-printed).
    private const BASE_PESO_B = [104.18, 118.46, 132.74, 147.02, 161.42, 175.7, 189.98, 204.41,
        218.57, 232.85, 247.25, 261.53, 275.93];                       // 12 cells
    private const BASE_CENT_B = [290.33, 304.61, 319.01];
    private const TAX_PESO_B = [390.67, 405.07, 419.47, 433.75, 448.03, 462.46, 476.74, 491.02,
        505.3, 519.7, 533.98, 549.1];                                   // 11 cells
    private const TAX_CENT_B = [564.22, 579.22, 594.48];
    private const PAY_PESO_B = [390.79, 405.19, 419.47, 433.87, 448.15, 462.46, 476.86, 491.14,
        505.42, 519.7, 534.1, 549.1];                                   // 11 cells
    private const PAY_CENT_B = [564.22, 579.34, 594.48];

    // ======================================================================
    // PAGE 1 GEOMETRY
    // ======================================================================

    private const ROW_YEAR = [110.5, 127.5];
    private const YEAR_B = [32.04, 46.44, 60.84, 75.26, 89.66];
    private const SHEETS_B = [522.34, 536.74, 551.14];

    private const ROW_TIN = [144.0, 162.0];
    private const TIN_B = [
        [233.09, 247.37, 261.65, 276.05],
        [290.45, 304.73, 319.01, 333.43],
        [347.83, 362.11, 376.39, 390.79],
    ];
    private const BRANCH_B = [405.19, 419.47, 433.87, 448.15, 462.46, 476.86];
    private const RDO_B = [549.1, 564.22, 579.34, 594.48];

    private const ROW_NAME = [173.5, 190.0];
    private const ROWS_ADDR = [[199.5, 217.4], [217.4, 234.4]];
    private const ADDR2_CELLS = 31;
    private const ZIP_B = [534.1, 549.1, 564.22, 579.34, 594.48];
    private const ROW_CONTACT = [234.9, 252.3];
    private const CONTACT_CELLS = 12;           // x = 103.82 .. 276.05
    private const CONTACT_FIRST = 6;            // index into FULL_B of 103.82
    private const ROW_EMAIL = [255.5, 273.2];

    // Checkboxes [x0, y0, x1, y1].
    private const BOX = [
        'q1' => [117.6, 114.1, 131.0, 125.6],
        'q2' => [161.6, 114.5, 175.1, 126.0],
        'q3' => [204.6, 114.6, 218.0, 126.0],
        'q4' => [248.6, 114.1, 262.1, 125.6],
        'amended_yes' => [305.6, 114.5, 319.1, 126.0],
        'amended_no' => [349.6, 114.4, 363.0, 125.9],
        'withheld_yes' => [406.6, 114.1, 420.0, 125.6],
        'withheld_no' => [449.6, 114.2, 463.0, 125.8],
        'private' => [447.5, 238.1, 460.8, 249.6],
        'government' => [519.6, 238.1, 533.0, 249.6],
        'refund' => [191.2, 631.1, 204.6, 642.6],
        'tcc' => [267.4, 631.1, 280.8, 642.6],
        'carry_over' => [413.2, 630.7, 426.5, 642.2],
    ];

    // Part II rows 13-18 [top, bottom].
    private const P2_ROWS = [
        13 => [295.7, 313.1], 14 => [313.1, 330.7], 15 => [330.7, 348.0],
        16 => [348.0, 365.6], 17 => [365.6, 383.0], 18 => [383.0, 400.5],
    ];
    private const ATC_B = [32.64, 46.8, 61.2, 75.5, 89.78, 104.18];
    private const RATE_BOX = [319.01, 390.67];

    // Items 19-31 (tax withheld column only).
    private const TOTAL_ROWS = [
        19 => [400.5, 417.9], 20 => [417.9, 435.3], 21 => [435.3, 452.8], 22 => [452.8, 470.2],
        23 => [470.2, 487.7], 24 => [487.7, 505.2], 25 => [505.2, 522.7], 26 => [522.7, 540.1],
        27 => [540.1, 557.6], 28 => [557.6, 575.0], 29 => [575.0, 592.4], 30 => [592.4, 609.9],
        31 => [609.9, 627.3],
    ];

    // Signatories: printed name + "title / TIN" line stacked above the caption (y = 707).
    private const SIG_NAME_ROW = [681.5, 694.0];
    private const SIG_SUB_ROW = [694.5, 706.0];
    private const SIG_INDIVIDUAL_X = [18.4, 304.4];
    private const SIG_NONINDIVIDUAL_X = [304.9, 593.8];

    // Tax agent accreditation row.
    private const AGENT_ROW = [726.1, 736.4];
    private const AGENT_NO_X = [132.5, 275.7];
    private const AGENT_ISSUE_X = [347.5, 433.5];
    private const AGENT_EXPIRY_X = [505.1, 593.8];

    // Part III rows [top, bottom].
    private const PAY_ROWS = [
        32 => [772.8, 790.2], 33 => [790.2, 807.7], 34 => [807.7, 826.0], 35 => [836.0, 853.7],
    ];
    private const PAY_BANK_B = [118.58, 132.86, 147.26, 161.54, 175.82, 190.22];
    private const PAY_NUMBER_B = [190.22, 204.53, 218.81, 233.09, 247.37, 261.65, 276.05];
    private const PAY_DATE_B = [276.05, 290.45, 304.73, 319.01, 333.43, 347.83, 362.11, 376.39, 390.79];
    private const PAY_SPECIFY_B = [17.64, 32.64, 46.92, 61.32, 75.62, 89.9, 104.3, 118.58, 132.86,
        147.26, 161.54, 175.82, 190.22, 204.53, 218.81, 233.09, 247.37, 261.65, 276.05, 290.45,
        304.73, 319.01, 333.43, 347.83, 362.11, 376.39, 390.79];

    // ======================================================================
    // PAGE 2 GEOMETRY
    // ======================================================================

    private const ROW_P2_HEADER = [110.5, 128.0];

    // ======================================================================
    // PUBLIC API
    // ======================================================================

    public static function generate($data, $outputFile)
    {
        $data = (array) $data;
        $path = self::$templatePath ?? public_path('pdf/templates/BIR_1601EQ.pdf');

        $pdf = new Fpdi();
        $pdf->SetAutoPageBreak(false);
        $pdf->SetMargins(0, 0, 0);
        $pdf->setSourceFile($path);

        self::page1($pdf, $data);
        self::page2($pdf, $data);

        $pdf->Output('F', $outputFile);

        return $outputFile;
    }

    // ======================================================================
    // PAGES
    // ======================================================================

    private static function newPage(Fpdi $pdf, int $pageNo): void
    {
        $tpl = $pdf->importPage($pageNo);
        $size = $pdf->getTemplateSize($tpl);
        $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
        $pdf->useTemplate($tpl, 0, 0, $size['width'], $size['height']);
        $pdf->SetTextColor(0, 0, 0);
    }

    private static function page1(Fpdi $pdf, array $d): void
    {
        self::newPage($pdf, 1);

        /* ---- header ---- */
        $year = substr(self::digits($d['year'] ?? ''), 0, 4);
        self::cells($pdf, $year, self::fromBounds(self::YEAR_B), self::ROW_YEAR);

        if (isset($d['quarter']) && $d['quarter'] !== '') {
            $q = (int) $d['quarter'];
            if ($q < 1 || $q > 4) {
                throw new InvalidArgumentException('quarter: must be 1-4.');
            }
            self::check($pdf, 'q' . $q);
        }
        if (isset($d['amended'])) {
            self::check($pdf, $d['amended'] ? 'amended_yes' : 'amended_no');
        }
        if (isset($d['any_tax_withheld'])) {
            self::check($pdf, $d['any_tax_withheld'] ? 'withheld_yes' : 'withheld_no');
        }
        self::cells($pdf, substr(self::digits($d['num_sheets'] ?? ''), 0, 2),
            self::fromBounds(self::SHEETS_B), self::ROW_YEAR);

        /* ---- Part I ---- */
        [$tin, $branch] = self::tinParts($d);
        $tinCells = [];
        foreach (self::TIN_B as $group) {
            $tinCells = array_merge($tinCells, self::fromBounds($group));
        }
        self::cells($pdf, $tin, $tinCells, self::ROW_TIN);
        self::cells($pdf, $branch, self::fromBounds(self::BRANCH_B), self::ROW_TIN);

        $rdo = self::digits($d['rdo_code'] ?? '');
        if ($rdo !== '') {
            $rdo = str_pad(substr($rdo, 0, 3), 3, '0', STR_PAD_LEFT);
        }
        self::cells($pdf, $rdo, self::fromBounds(self::RDO_B), self::ROW_TIN);

        $grid = self::fromBounds(self::FULL_B); // 40 cells

        self::fieldText($pdf, (string) ($d['withholding_agent_name'] ?? ''), $grid, self::ROW_NAME);

        self::twoLines($pdf, (string) ($d['address'] ?? ''), $grid, self::ROWS_ADDR[0],
            array_slice($grid, 0, self::ADDR2_CELLS), self::ROWS_ADDR[1]);
        self::cells($pdf, substr(self::digits($d['zip_code'] ?? ''), 0, 4),
            self::fromBounds(self::ZIP_B), self::ROWS_ADDR[1]);

        self::fieldText($pdf, (string) ($d['contact_number'] ?? ''),
            array_slice($grid, self::CONTACT_FIRST, self::CONTACT_CELLS), self::ROW_CONTACT);

        $cat = strtolower((string) ($d['category'] ?? ''));
        if ($cat !== '') {
            if (!in_array($cat, ['private', 'government'], true)) {
                throw new InvalidArgumentException("category: must be 'private' or 'government'.");
            }
            self::check($pdf, $cat);
        }

        self::fieldText($pdf, (string) ($d['email'] ?? ''), array_slice($grid, self::CONTACT_FIRST),
            self::ROW_EMAIL, false);

        /* ---- Part II - rows 13-18 ---- */
        $rows = array_values((array) ($d['rows'] ?? []));
        if (count($rows) > count(self::P2_ROWS)) {
            throw new InvalidArgumentException('rows: the form has room for ' . count(self::P2_ROWS) . ' lines (items 13-18).');
        }
        foreach ($rows as $i => $r) {
            $r = (array) $r;
            $item = 13 + $i;
            $rowY = self::P2_ROWS[$item];

            self::fieldText($pdf, (string) ($r['atc'] ?? ''), self::fromBounds(self::ATC_B), $rowY);
            self::amount($pdf, $r['tax_base'] ?? null, self::BASE_PESO_B, self::BASE_CENT_B, $rowY, "rows[{$i}].tax_base");
            self::rateText($pdf, $r['tax_rate'] ?? null, $rowY);
            self::amount($pdf, $r['tax_withheld'] ?? null, self::TAX_PESO_B, self::TAX_CENT_B, $rowY, "rows[{$i}].tax_withheld");
        }

        /* ---- items 19-31 ---- */
        foreach (self::TOTAL_ROWS as $item => $row) {
            self::amount($pdf, $d["item_{$item}"] ?? null, self::TAX_PESO_B, self::TAX_CENT_B, $row, "item_{$item}");
        }

        $over = strtolower((string) ($d['over_remittance'] ?? ''));
        if ($over !== '') {
            if (!in_array($over, ['refund', 'tcc', 'carry_over'], true)) {
                throw new InvalidArgumentException("over_remittance: must be 'refund', 'tcc' or 'carry_over'.");
            }
            self::check($pdf, $over);
        }

        /* ---- signatories ---- */
        foreach (['individual' => self::SIG_INDIVIDUAL_X, 'non_individual' => self::SIG_NONINDIVIDUAL_X] as $who => $x) {
            self::text($pdf, (string) ($d["{$who}_name"] ?? ''), $x[0], $x[1],
                self::SIG_NAME_ROW[0], self::SIG_NAME_ROW[1], 'C', 9, 'B');

            $title = trim((string) ($d["{$who}_title"] ?? ''));
            $tin = trim((string) ($d["{$who}_tin"] ?? ''));
            $sub = trim($title . ($title !== '' && $tin !== '' ? ' / ' : '') . ($tin !== '' ? 'TIN ' . $tin : ''));
            self::text($pdf, $sub, $x[0], $x[1], self::SIG_SUB_ROW[0], self::SIG_SUB_ROW[1], 'C', 7.5);
        }

        /* ---- tax agent accreditation ---- */
        [$t, $b] = self::AGENT_ROW;
        self::text($pdf, (string) ($d['agent_accreditation_no'] ?? ''), self::AGENT_NO_X[0], self::AGENT_NO_X[1], $t, $b, 'C', 8);
        self::text($pdf, self::dateText($d['agent_issue_date'] ?? ''), self::AGENT_ISSUE_X[0], self::AGENT_ISSUE_X[1], $t, $b, 'C', 8);
        self::text($pdf, self::dateText($d['agent_expiry_date'] ?? ''), self::AGENT_EXPIRY_X[0], self::AGENT_EXPIRY_X[1], $t, $b, 'C', 8);

        /* ---- Part III - details of payment ---- */
        foreach (self::PAY_ROWS as $n => $row) {
            if ($n <= 33) {
                self::fieldText($pdf, (string) ($d["pay{$n}_bank"] ?? ''), self::fromBounds(self::PAY_BANK_B), $row);
            }
            if ($n <= 34) {
                self::fieldText($pdf, (string) ($d["pay{$n}_number"] ?? ''), self::fromBounds(self::PAY_NUMBER_B), $row);
                self::cells($pdf, substr(self::digits($d["pay{$n}_date"] ?? ''), 0, 8), self::fromBounds(self::PAY_DATE_B), $row);
            } else {
                self::fieldText($pdf, (string) ($d['pay35_specify'] ?? ''), self::fromBounds(self::PAY_SPECIFY_B), $row);
            }
            self::amount($pdf, $d["pay{$n}_amount"] ?? null, self::PAY_PESO_B, self::PAY_CENT_B, $row, "pay{$n}_amount");
        }
    }

    private static function page2(Fpdi $pdf, array $d): void
    {
        self::newPage($pdf, 2);

        $grid = self::fromBounds(self::FULL_B);
        [$tin, $branch] = self::tinParts($d);
        self::cells($pdf, $tin . $branch, array_slice($grid, 0, 14), self::ROW_P2_HEADER);
        self::fieldText($pdf, (string) ($d['withholding_agent_name'] ?? ''), array_slice($grid, 14), self::ROW_P2_HEADER);
    }

    // ======================================================================
    // DRAWING PRIMITIVES
    // ======================================================================

    private static function mm(float $pt): float
    {
        return $pt * self::PT;
    }

    /** [[x0,x1], ...] cells from a boundary list. */
    private static function fromBounds(array $bounds): array
    {
        $cells = [];
        for ($i = 0; $i < count($bounds) - 1; $i++) {
            $cells[] = [$bounds[$i], $bounds[$i + 1]];
        }
        return $cells;
    }

    /** Draws an "X" centred in a checkbox. */
    private static function check(Fpdi $pdf, string $box): void
    {
        [$x0, $y0, $x1, $y1] = self::BOX[$box];
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->SetXY(self::mm($x0), self::mm($y0));
        $pdf->Cell(self::mm($x1 - $x0), self::mm($y1 - $y0), 'X', 0, 0, 'C');
    }

    /** One character per cell, each centred in its cell. Spaces leave the cell empty. */
    private static function cells(Fpdi $pdf, string $text, array $cells, array $row): void
    {
        if ($text === '') {
            return;
        }
        $pdf->SetFont('Arial', '', self::DIGIT_PT);
        foreach (str_split($text) as $i => $ch) {
            if (!isset($cells[$i])) {
                break;
            }
            if ($ch === ' ') {
                continue;
            }
            [$x0, $x1] = $cells[$i];
            $pdf->SetXY(self::mm($x0), self::mm($row[0]));
            $pdf->Cell(self::mm($x1 - $x0), self::mm($row[1] - $row[0]), $ch, 0, 0, 'C');
        }
    }

    /**
     * Comb text: one character per cell when it fits, otherwise the whole
     * string on a single line shrunk to the row's full width.
     */
    private static function fieldText(Fpdi $pdf, string $text, array $cells, array $row, bool $upper = true): void
    {
        $text = self::clean($text, $upper);
        if ($text === '') {
            return;
        }
        if (strlen($text) <= count($cells)) {
            self::cells($pdf, $text, $cells, $row);
            return;
        }
        self::text($pdf, $text, $cells[0][0], end($cells)[1], $row[0], $row[1], 'L', self::DIGIT_PT, '', 1.0, false);
    }

    /** Plain text in a box, shrunk to fit its width. */
    private static function text(
        Fpdi $pdf, string $text, float $x0, float $x1, float $top, float $bottom,
        string $align = 'L', float $pt = self::TEXT_PT, string $style = '', float $pad = 1.2, bool $clean = true
    ): void {
        $text = $clean ? self::clean($text, true) : $text;
        if ($text === '') {
            return;
        }
        $avail = self::mm($x1 - $x0 - 2 * $pad);
        $size = $pt;
        $pdf->SetFont('Arial', $style, $size);
        while ($size > self::FONT_MIN_PT && $pdf->GetStringWidth($text) > $avail) {
            $size -= 0.25;
            $pdf->SetFont('Arial', $style, $size);
        }
        $pdf->SetXY(self::mm($x0 + $pad), self::mm($top));
        $pdf->Cell($avail, self::mm($bottom - $top), $text, 0, 0, $align);
    }

    /**
     * Text that spans two comb rows (address). Word-wraps into the two
     * combs when it fits; otherwise splits at a space and shrinks each half.
     */
    private static function twoLines(Fpdi $pdf, string $text, array $cells1, array $row1, array $cells2, array $row2): void
    {
        $text = self::clean($text, true);
        if ($text === '') {
            return;
        }
        $split = self::wrapTwo($text, count($cells1), count($cells2));
        if ($split !== null) {
            self::cells($pdf, $split[0], $cells1, $row1);
            self::cells($pdf, $split[1], $cells2, $row2);
            return;
        }

        $words = explode(' ', $text);
        $half = (int) ceil(strlen($text) / 2);
        $first = '';
        $rest = '';
        foreach ($words as $i => $w) {
            if ($first !== '' && strlen($first) + 1 + strlen($w) > $half) {
                $rest = implode(' ', array_slice($words, $i));
                break;
            }
            $first = $first === '' ? $w : $first . ' ' . $w;
        }
        self::text($pdf, $first, $cells1[0][0], end($cells1)[1], $row1[0], $row1[1], 'L', self::DIGIT_PT, '', 1.0, false);
        self::text($pdf, $rest, $cells2[0][0], end($cells2)[1], $row2[0], $row2[1], 'L', self::DIGIT_PT, '', 1.0, false);
    }

    /** Word-wraps into two lines of at most $n1 / $n2 characters, or null if impossible. */
    private static function wrapTwo(string $text, int $n1, int $n2): ?array
    {
        if (strlen($text) <= $n1) {
            return [$text, ''];
        }
        $words = explode(' ', $text);
        $first = '';
        foreach ($words as $i => $w) {
            $try = $first === '' ? $w : $first . ' ' . $w;
            if (strlen($try) > $n1) {
                $rest = implode(' ', array_slice($words, $i));
                return ($first !== '' && strlen($rest) <= $n2) ? [$first, $rest] : null;
            }
            $first = $try;
        }
        return [$first, ''];
    }

    /**
     * Peso cells (right-aligned) + 2 centavo cells; the "." cell between them is
     * pre-printed. Null / '' prints nothing; 0 prints 0.00. Negative values print
     * NEGATIVE_MARK in the cell before the first peso digit.
     */
    private static function amount(Fpdi $pdf, $value, array $pesoBounds, array $centBounds, array $row, string $label): void
    {
        $parsed = self::parseAmount($value, $label);
        if ($parsed === null) {
            return;
        }
        [$neg, $pesos, $cents] = $parsed;
        $cells = self::fromBounds($pesoBounds);
        $n = count($cells);
        if (strlen($pesos) > $n) {
            throw new InvalidArgumentException("{$label}: amount exceeds {$n} peso digits.");
        }

        $start = $n - strlen($pesos);
        if ($neg && $start < 1) {
            throw new InvalidArgumentException("{$label}: no room for the negative mark.");
        }
        $buffer = str_repeat(' ', $start) . $pesos;
        if ($neg) {
            $buffer[$start - 1] = self::NEGATIVE_MARK;
        }
        self::cells($pdf, $buffer, $cells, $row);
        self::cells($pdf, $cents, self::fromBounds($centBounds), $row);
    }

    /** Tax rate in the single box between Tax Base and Tax Withheld. */
    private static function rateText(Fpdi $pdf, $value, array $row): void
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return;
        }
        if (is_int($value) || is_float($value) || (is_string($value) && is_numeric(trim($value)))) {
            $text = rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.') . '%';
        } else {
            $text = (string) $value;
        }
        [$x0, $x1] = self::RATE_BOX;
        self::text($pdf, $text, $x0, $x1, $row[0], $row[1], 'C', self::DIGIT_PT);
    }

    // ======================================================================
    // VALUE HELPERS
    // ======================================================================

    /** @return array{0: string, 1: string} [9-digit TIN, 5-digit branch code] */
    private static function tinParts(array $d): array
    {
        $all = self::digits($d['tin'] ?? '');
        if ($all === '') {
            return ['', ''];
        }
        $tin = substr($all, 0, 9);
        $branch = self::digits($d['branch_code'] ?? '');
        if ($branch === '') {
            $branch = substr($all, 9, 5);
        }
        $branch = $branch === '' ? '00000' : str_pad(substr($branch, 0, 5), 5, '0', STR_PAD_LEFT);

        return [$tin, $branch];
    }

    /** "MMDDYYYY" (slashes tolerated) -> "MM/DD/YYYY"; anything else is printed as given. */
    private static function dateText($value): string
    {
        $raw = trim((string) $value);
        $digits = self::digits($raw);
        if (strlen($digits) === 8) {
            return substr($digits, 0, 2) . '/' . substr($digits, 2, 2) . '/' . substr($digits, 4);
        }
        return $raw;
    }

    /** @return array{0: bool, 1: string, 2: string}|null [negative, peso digits, 2 centavo digits] */
    private static function parseAmount($value, string $label): ?array
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return null;
        }
        if (is_string($value)) {
            $s = trim($value);
            $neg = str_starts_with($s, '-') || (str_starts_with($s, '(') && str_ends_with($s, ')'));
            $s = preg_replace('/[^0-9.]/', '', $s);
            if ($s === '' || !is_numeric($s)) {
                throw new InvalidArgumentException("{$label}: '{$value}' is not a valid amount.");
            }
            $num = (float) $s;
        } elseif (is_int($value) || is_float($value)) {
            $neg = $value < 0;
            $num = abs((float) $value);
        } else {
            throw new InvalidArgumentException("{$label}: unsupported amount type.");
        }

        [$pesos, $cents] = explode('.', sprintf('%.2f', round($num, 2)));
        $pesos = (string) (int) $pesos;
        $neg = $neg && ($pesos !== '0' || $cents !== '00');

        return [$neg, $pesos, $cents];
    }

    private static function digits($value): string
    {
        return preg_replace('/[^0-9]/', '', (string) $value);
    }

    /** Upper-case, collapse whitespace, UTF-8 -> ISO-8859-1 (FPDF core-font encoding). */
    private static function clean(string $text, bool $upper): string
    {
        $text = preg_replace('/<br\s*\/?>/i', ' ', $text);
        $text = strip_tags($text);
        $text = trim(preg_replace('/\s+/u', ' ', $text));
        if ($upper) {
            $text = mb_strtoupper($text, 'UTF-8');
        }
        return mb_convert_encoding($text, 'ISO-8859-1', 'UTF-8');
    }
}
