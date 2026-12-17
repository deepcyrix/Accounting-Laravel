<?php

namespace App\Helpers;

use InvalidArgumentException;
use setasign\Fpdi\Fpdi;

/**
 * BIR Form 1702-RT (January 2018 ENCS) - Annual Income Tax Return for
 * Corporations, Partnerships and Other Non-Individual Taxpayers subject only
 * to the REGULAR income tax rate.
 *
 * Template: 4 pages, 612 x 936 pt. Put the blank form at
 * public/pdf/templates/BIR_1702RT.pdf (or set BIR1702RTHelper::$templatePath).
 *
 * Pages 1 and 2 are filled: page 1 = header, Part I, Part II, Part III;
 * page 2 = Part IV (Computation of Tax, items 27-59). Pages 3 and 4 (Part VI
 * schedules, NOLCO, MCIT, Schedule V) are NOT filled by this helper yet.
 *
 * All geometry (points, 1/72 in) was measured from the form's own drawing data:
 * horizontal rules for row bands, vertical tick marks for comb cells, and
 * checkbox rectangles.
 *
 * ---------------------------------------------------------------------------
 * AMOUNTS
 * ---------------------------------------------------------------------------
 * Every amount is WHOLE PESOS ("49 centavos or less drop down, 50 or more
 * round up"). Accepts int/float/"1,234.50"/"(1,234.50)"/"-1234". null or ''
 * prints nothing; 0 prints 0. Negative values (overpayments, excess credits)
 * print NEGATIVE_MARK in the cell before the first digit.
 * Nothing is auto-computed: pass the figures you want printed.
 *
 * ---------------------------------------------------------------------------
 * DATA KEYS ($data)
 * ---------------------------------------------------------------------------
 * Dates are digit strings; slashes are tolerated and stripped.
 *
 * Page 1 - header / Part I
 *   calendar_type      'calendar' | 'fiscal'                    (item 1)
 *   year_ended         "MMYYYY" or "MMYY"                       (item 2)
 *   amended            bool                                     (item 3)
 *   short_period       bool                                     (item 4)
 *   mcit               bool  - pre-printed "IC 055 MCIT" row    (item 5)
 *   atc, atc_description    second ATC row, e.g. "IC 010"       (item 5)
 *   tin                first 9 digits used; 00000 branch is pre-printed (item 6)
 *   rdo_code           up to 3 digits, zero-padded              (item 7)
 *   taxpayer_name      registered name                          (item 8)
 *   address            registered address                       (item 9)
 *   zip_code           4 digits                                 (item 9A)
 *   date_of_incorporation  "MMDDYYYY"                           (item 10)
 *   contact_number     11 cells                                 (item 11)
 *   email              32 cells                                 (item 12)
 *   deduction_method   'itemized' | 'osd'                       (item 13)
 *
 * Page 1 - Part II (items 14-22)
 *   item_14 .. item_21 amounts
 *   overpayment_option 'refund' | 'tcc' | 'carry_over'   (only when item 16/21 is an overpayment)
 *   num_attachments    up to 3 digits                           (item 22)
 *
 * Page 1 - signatories
 *   signatory_name, signatory_title, signatory_tin   (President / Authorized Rep.)
 *   treasurer_name, treasurer_title, treasurer_tin   (Treasurer / Asst. Treasurer)
 *
 * Page 1 - Part III (details of payment)
 *   pay23_bank (5), pay23_number (7), pay23_date "MMDDYYYY", pay23_amount   Cash/Bank Debit Memo
 *   pay24_bank,     pay24_number,     pay24_date,            pay24_amount   Check
 *   pay25_number,   pay25_date,       pay25_amount                          Tax Debit Memo (no bank)
 *   pay26_specify (38 cells), pay26_amount                                  Others
 *
 * Page 2 - header
 *   tin (first 9 digits), taxpayer_name (same as page 1)
 *
 * Page 2 - Part IV (items 27-59)
 *   item_27 .. item_39 amounts
 *   item_40            applicable income tax rate, whole percent (e.g. 25 or 30)
 *   item_41 .. item_52 amounts
 *   other_53_specify, item_53    "Other tax credits/payments" row 1 (specify + amount)
 *   other_54_specify, item_54    "Other tax credits/payments" row 2 (specify + amount)
 *   item_55 .. item_59 amounts
 */
class BIR1702RTHelper
{
    /** Override when the template is not at public/pdf/templates/BIR_1702RT.pdf */
    public static ?string $templatePath = null;

    /** mm per PDF point. */
    private const PT = 25.4 / 72;

    /** Printed in the cell before the first digit of a negative amount. */
    private const NEGATIVE_MARK = '-';

    private const DIGIT_PT = 9;

    private const TEXT_PT = 8;

    private const FONT_MIN_PT = 4.5;

    // ======================================================================
    // SHARED GRIDS (points)
    // ======================================================================

    /**
     * 38-cell comb (39 boundaries): name, address and contact rows, page 1.
     * Also page 2 header (TIN = cells 0-8, branch zeros = cells 9-13, name = cells 14-37).
     */
    private const FULL_B = [18.0, 33.24, 48.36, 63.5, 78.62, 93.86, 108.98, 124.1, 139.34, 154.46,
        169.58, 184.82, 199.97, 215.09, 230.33, 245.45, 260.57, 275.81, 290.93, 306.05, 321.29,
        336.43, 351.55, 366.79, 381.91, 397.03, 412.15, 427.39, 442.51, 457.75, 472.9, 488.02,
        503.14, 518.38, 533.5, 548.74, 563.86, 578.98, 594.24];

    /** 12-cell whole-peso comb (13 boundaries) for the amount column (items 14-59). */
    private const AMT_B = [412.15, 427.39, 442.51, 457.75, 472.9, 488.02, 503.14, 518.38, 533.5,
        548.74, 563.86, 578.98, 594.24];

    // ======================================================================
    // PAGE 1 GEOMETRY
    // ======================================================================

    private const ROW_YEAR = [152.04, 163.92];

    private const YEAR_MM_B = [33.84, 47.16, 60.6];

    private const YEAR_YY_B = [82.56, 95.88, 108.72];

    private const ROW_TIN = [182.18, 198.86];

    private const TIN_B = [
        [215.09, 230.33, 245.45, 260.57],
        [275.81, 290.93, 306.05, 321.29],
        [336.43, 351.55, 366.79, 381.91],
    ];

    private const RDO_B = [533.5, 548.74, 563.86, 578.98];

    // Name: three 38-cell combs.
    private const ROWS_NAME = [[209.7, 229.1], [229.0, 248.4], [248.5, 267.9]];

    // Address: rows 1-2 are 38-cell combs, row 3 is 30 cells plus the ZIP (item 9A).
    private const ROWS_ADDR = [[278.7, 298.1], [298.2, 317.6], [317.5, 336.9]];

    private const ADDR3_CELLS = 30;

    private const ZIP_B = [533.5, 548.74, 563.86, 578.98, 594.24];

    // Items 10-12.
    private const ROW_DATE_CONTACT = [337.4, 356.3];

    private const DATE_MM_IDX = [11, 12, 13];     // FULL_B boundaries

    private const DATE_DD_IDX = [14, 15, 16];

    private const DATE_YYYY_IDX = [17, 18, 19, 20, 21];

    private const CONTACT_CELLS = 11;             // FULL_B[27..38]

    private const ROW_EMAIL = [356.5, 375.8];

    // Checkboxes [x0, y0, x1, y1].
    private const BOX = [
        'calendar' => [49.8, 128.88, 63.24, 140.76],
        'fiscal' => [106.08, 128.52, 119.52, 140.4],
        'amended_yes' => [160.32, 144.72, 173.64, 156.6],
        'amended_no' => [203.28, 144.72, 216.72, 156.6],
        'short_yes' => [256.08, 144.72, 269.4, 156.6],
        'short_no' => [299.4, 144.72, 312.72, 156.6],
        'atc1' => [564.0, 138.0, 576.9, 147.1],
        'atc2' => [564.0, 150.7, 576.9, 160.0],
        'itemized' => [135.72, 379.08, 149.16, 391.08],
        'osd' => [351.96, 379.44, 365.4, 391.32],
        'refund' => [36.24, 589.08, 49.68, 600.96],
        'tcc' => [129.6, 588.84, 142.92, 600.72],
        'carry_over' => [336.48, 588.96, 349.8, 600.84],
    ];

    // Item 5 - second (blank) ATC row: code and description.
    private const ATC2_CODE = [341.59, 391.15, 150.74, 159.98];

    private const ATC2_DESC = [404.11, 551.5, 150.74, 159.98];

    // Part II rows [top, bottom]: items 14..21 (12-cell AMT_B comb).
    private const P1_ROWS = [
        14 => [410.9, 429.9], 15 => [429.9, 449.2], 16 => [449.2, 468.7], 17 => [479.6, 498.9],
        18 => [498.9, 518.3], 19 => [518.3, 537.7], 20 => [537.7, 557.1], 21 => [557.1, 576.6],
    ];

    // Item 22 - number of attachments (3 cells).
    private const ATTACH_B = [533.5, 548.74, 563.86, 578.98];

    private const ATTACH_ROW = [668.38, 679.9];

    // Signatories.
    private const SIG_NAME_ROW = [669.0, 688.5];

    private const SIG_LEFT_X = [18.7, 275.2];

    private const SIG_RIGHT_X = [275.7, 517.9];

    private const SIG_ROW = [690.0, 704.4];

    private const SIG_TITLE_LEFT = [93.74, 169.58];

    private const SIG_TIN_LEFT = [199.97, 275.69];

    private const SIG_TITLE_RIGHT = [351.55, 427.27];

    private const SIG_TIN_RIGHT = [457.63, 518.38];

    // Part III rows [top, bottom].
    private const PAY_ROWS = [
        23 => [731.1, 750.1], 24 => [750.6, 769.5], 25 => [769.5, 788.9],
        26 => [783.0, 802.0], 'spec' => [802.3, 812.8],
    ];

    private const PAY_BANK_B = [133.34, 147.74, 162.14, 176.54, 190.94, 205.37];

    private const PAY_NUMBER_B = [205.37, 219.77, 234.29, 248.69, 263.09, 277.49, 291.89, 306.29];

    private const PAY_DATE_B = [306.29, 320.69, 335.11, 349.51, 363.91, 378.31, 392.71, 407.11, 421.51];

    private const PAY_AMT_B = [421.51, 435.91, 450.43, 464.86, 479.26, 493.66, 508.06, 522.46,
        536.86, 551.26, 565.66, 580.06, 594.6];

    // Item 26 specify line: full-width 38-cell comb (same grid as FULL_B).
    private const PAY_SPECIFY_B = self::FULL_B;

    // ======================================================================
    // PAGE 2 GEOMETRY
    // ======================================================================

    private const ROW_P2_HEADER = [155.5, 169.9];

    /** Item rows [top, bottom] on page 2, derived from the horizontal rules. */
    private const P2_ROWS = [
        27 => [185.9, 204.9], 28 => [204.9, 224.2], 29 => [224.2, 243.6], 30 => [243.6, 263.1],
        31 => [263.1, 282.4], 32 => [282.4, 301.8], 33 => [301.8, 321.3],
        34 => [332.1, 351.5], 35 => [351.5, 370.8], 36 => [370.8, 390.3], 37 => [390.3, 409.7],
        38 => [421.7, 441.0], 39 => [441.0, 460.5],
        41 => [478.8, 498.2], 42 => [498.2, 517.5], 43 => [517.5, 537.0],
        44 => [547.8, 567.2], 45 => [567.2, 586.6], 46 => [586.6, 606.0], 47 => [606.0, 625.4],
        48 => [625.4, 644.9], 49 => [644.9, 664.2], 50 => [664.2, 683.6], 51 => [683.6, 703.1],
        52 => [703.1, 722.4],
        55 => [772.1, 791.5], 56 => [791.5, 810.9],
        57 => [826.8, 845.8], 58 => [845.8, 865.2], 59 => [865.2, 885.6],
    ];

    private const ROW_ITEM40 = [460.5, 478.8];

    private const RATE_B = [548.74, 563.86, 578.98];   // 2 digit cells, "%" printed at 578.98+

    /** Other tax credits (items 53, 54): specify comb starts after the item label, amount = AMT_B. */
    private const ROW_OTHER_53 = [732.7, 752.6];

    private const ROW_OTHER_54 = [752.6, 772.1];

    private const OTHER_SPEC_B = [48.36, 63.5, 78.62, 93.86, 108.98, 124.1, 139.34, 154.46, 169.58,
        184.82, 199.97, 215.09, 230.33, 245.45, 260.57, 275.81, 290.93, 306.05, 321.29, 336.43,
        351.55, 366.79, 381.91, 397.03, 412.15];

    // ======================================================================
    // PUBLIC API
    // ======================================================================

    public static function generate($data, $outputFile)
    {
        $data = (array) $data;
        $path = self::$templatePath ?? public_path('pdf/templates/BIR_1702RT.pdf');

        $pdf = new Fpdi;
        $pdf->SetAutoPageBreak(false);
        $pdf->SetMargins(0, 0, 0);
        $pageCount = $pdf->setSourceFile($path);

        self::page1($pdf, $data);
        self::page2($pdf, $data);

        for ($page = 3; $page <= $pageCount; $page++) {
            self::newPage($pdf, $page);
        }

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

        /* ---- items 1-5 ---- */
        $cal = strtolower((string) ($d['calendar_type'] ?? ''));
        if (in_array($cal, ['calendar', 'fiscal'], true)) {
            self::check($pdf, $cal);
        }

        $ye = self::digits($d['year_ended'] ?? '');
        if (strlen($ye) >= 4) {
            self::cells($pdf, substr($ye, 0, 2), self::fromBounds(self::YEAR_MM_B), self::ROW_YEAR);
            self::cells($pdf, substr($ye, -2), self::fromBounds(self::YEAR_YY_B), self::ROW_YEAR);
        }

        if (isset($d['amended'])) {
            self::check($pdf, $d['amended'] ? 'amended_yes' : 'amended_no');
        }
        if (isset($d['short_period'])) {
            self::check($pdf, $d['short_period'] ? 'short_yes' : 'short_no');
        }

        if (! empty($d['mcit'])) {
            self::check($pdf, 'atc1');
        }
        $atc = (string) ($d['atc'] ?? '');
        if (trim($atc) !== '') {
            [$x0, $x1, $t, $b] = self::ATC2_CODE;
            self::text($pdf, $atc, $x0, $x1, $t, $b, 'C', 7);
            [$x0, $x1, $t, $b] = self::ATC2_DESC;
            self::text($pdf, (string) ($d['atc_description'] ?? ''), $x0, $x1, $t, $b, 'C', 7);
            self::check($pdf, 'atc2');
        }

        /* ---- Part I ---- */
        $tinCells = [];
        foreach (self::TIN_B as $group) {
            $tinCells = array_merge($tinCells, self::fromBounds($group));
        }
        self::cells($pdf, substr(self::digits($d['tin'] ?? ''), 0, 9), $tinCells, self::ROW_TIN);

        $rdo = self::digits($d['rdo_code'] ?? '');
        if ($rdo !== '') {
            $rdo = str_pad(substr($rdo, 0, 3), 3, '0', STR_PAD_LEFT);
        }
        self::cells($pdf, $rdo, self::fromBounds(self::RDO_B), self::ROW_TIN);

        $full = self::fromBounds(self::FULL_B);   // 38 cells

        self::wrapRows($pdf, (string) ($d['taxpayer_name'] ?? ''), [
            [$full, self::ROWS_NAME[0]],
            [$full, self::ROWS_NAME[1]],
            [$full, self::ROWS_NAME[2]],
        ]);

        self::wrapRows($pdf, (string) ($d['address'] ?? ''), [
            [$full, self::ROWS_ADDR[0]],
            [$full, self::ROWS_ADDR[1]],
            [array_slice($full, 0, self::ADDR3_CELLS), self::ROWS_ADDR[2]],
        ]);
        self::cells($pdf, substr(self::digits($d['zip_code'] ?? ''), 0, 4), self::fromBounds(self::ZIP_B), self::ROWS_ADDR[2]);

        // Item 10 - date of incorporation (MM / DD / YYYY).
        $dt = substr(self::digits($d['date_of_incorporation'] ?? ''), 0, 8);
        if ($dt !== '') {
            self::cellsAt($pdf, substr($dt, 0, 2), self::DATE_MM_IDX, self::ROW_DATE_CONTACT);
            self::cellsAt($pdf, substr($dt, 2, 2), self::DATE_DD_IDX, self::ROW_DATE_CONTACT);
            self::cellsAt($pdf, substr($dt, 4, 4), self::DATE_YYYY_IDX, self::ROW_DATE_CONTACT);
        }

        // Item 11 - contact number (11 cells).
        self::fieldText($pdf, (string) ($d['contact_number'] ?? ''),
            array_slice($full, 27), self::ROW_DATE_CONTACT);

        // Item 12 - email (32 cells).
        self::fieldText($pdf, (string) ($d['email'] ?? ''), array_slice($full, 6), self::ROW_EMAIL, false);

        // Item 13 - method of deductions.
        $method = strtolower((string) ($d['deduction_method'] ?? ''));
        if (in_array($method, ['itemized', 'osd'], true)) {
            self::check($pdf, $method);
        }

        /* ---- Part II ---- */
        foreach (self::P1_ROWS as $item => $row) {
            self::amount($pdf, $d["item_{$item}"] ?? null, self::AMT_B, $row, "item_{$item}");
        }

        $opt = strtolower((string) ($d['overpayment_option'] ?? ''));
        if (in_array($opt, ['refund', 'tcc', 'carry_over'], true)) {
            self::check($pdf, $opt);
        }

        $att = substr(self::digits($d['num_attachments'] ?? ''), 0, 3);
        if ($att !== '') {
            self::cells($pdf, str_pad($att, 3, ' ', STR_PAD_LEFT), self::fromBounds(self::ATTACH_B), self::ATTACH_ROW);
        }

        /* ---- signatories ---- */
        [$r0, $r1] = self::SIG_NAME_ROW;
        self::text($pdf, (string) ($d['signatory_name'] ?? ''), self::SIG_LEFT_X[0], self::SIG_LEFT_X[1], $r0, $r1, 'C', 9, 'B');
        self::text($pdf, (string) ($d['treasurer_name'] ?? ''), self::SIG_RIGHT_X[0], self::SIG_RIGHT_X[1], $r0, $r1, 'C', 9, 'B');

        [$t, $b] = self::SIG_ROW;
        self::text($pdf, (string) ($d['signatory_title'] ?? ''), self::SIG_TITLE_LEFT[0], self::SIG_TITLE_LEFT[1], $t, $b, 'C', 7);
        self::text($pdf, (string) ($d['signatory_tin'] ?? ''), self::SIG_TIN_LEFT[0], self::SIG_TIN_LEFT[1], $t, $b, 'C', 7.5);
        self::text($pdf, (string) ($d['treasurer_title'] ?? ''), self::SIG_TITLE_RIGHT[0], self::SIG_TITLE_RIGHT[1], $t, $b, 'C', 7);
        self::text($pdf, (string) ($d['treasurer_tin'] ?? ''), self::SIG_TIN_RIGHT[0], self::SIG_TIN_RIGHT[1], $t, $b, 'C', 7.5);

        /* ---- Part III - details of payment ---- */
        // 23 Cash/Bank Debit Memo, 24 Check: bank, number, date, amount.
        foreach ([23, 24] as $n) {
            $row = self::PAY_ROWS[$n];
            self::fieldText($pdf, (string) ($d["pay{$n}_bank"] ?? ''), self::fromBounds(self::PAY_BANK_B), $row);
            self::fieldText($pdf, (string) ($d["pay{$n}_number"] ?? ''), self::fromBounds(self::PAY_NUMBER_B), $row);
            self::cells($pdf, self::digits($d["pay{$n}_date"] ?? ''), self::fromBounds(self::PAY_DATE_B), $row);
            self::amount($pdf, $d["pay{$n}_amount"] ?? null, self::PAY_AMT_B, $row, "pay{$n}_amount");
        }

        // 25 Tax Debit Memo: number, date, amount (no bank column).
        $row = self::PAY_ROWS[25];
        self::fieldText($pdf, (string) ($d['pay25_number'] ?? ''), self::fromBounds(self::PAY_NUMBER_B), $row);
        self::cells($pdf, self::digits($d['pay25_date'] ?? ''), self::fromBounds(self::PAY_DATE_B), $row);
        self::amount($pdf, $d['pay25_amount'] ?? null, self::PAY_AMT_B, $row, 'pay25_amount');

        // 26 Others: specify (own line) and amount.
        self::fieldText($pdf, (string) ($d['pay26_specify'] ?? ''), self::fromBounds(self::PAY_SPECIFY_B), self::PAY_ROWS['spec']);
        self::amount($pdf, $d['pay26_amount'] ?? null, self::PAY_AMT_B, self::PAY_ROWS[26], 'pay26_amount');
    }

    private static function page2(Fpdi $pdf, array $d): void
    {
        self::newPage($pdf, 2);

        /* ---- header ---- */
        $full = self::fromBounds(self::FULL_B);
        self::cells($pdf, substr(self::digits($d['tin'] ?? ''), 0, 9), array_slice($full, 0, 9), self::ROW_P2_HEADER);
        self::fieldText($pdf, (string) ($d['taxpayer_name'] ?? ''), array_slice($full, 14), self::ROW_P2_HEADER);

        /* ---- Part IV: items 27-59 ---- */
        foreach (self::P2_ROWS as $item => $row) {
            self::amount($pdf, $d["item_{$item}"] ?? null, self::AMT_B, $row, "item_{$item}");
        }

        // Item 40 - applicable income tax rate (whole percent).
        self::rateWhole($pdf, $d['item_40'] ?? null, self::ROW_ITEM40, 'item_40');

        // Items 53-54 - other tax credits: specify text plus amount.
        self::fieldText($pdf, (string) ($d['other_53_specify'] ?? ''), self::otherSpecCells(), self::ROW_OTHER_53);
        self::amount($pdf, $d['item_53'] ?? null, self::AMT_B, self::ROW_OTHER_53, 'item_53');
        self::fieldText($pdf, (string) ($d['other_54_specify'] ?? ''), self::otherSpecCells(), self::ROW_OTHER_54);
        self::amount($pdf, $d['item_54'] ?? null, self::AMT_B, self::ROW_OTHER_54, 'item_54');
    }

    /** @return array<int, array{0: float, 1: float}> */
    private static function otherSpecCells(): array
    {
        return self::fromBounds(self::OTHER_SPEC_B);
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
            if (! isset($cells[$i])) {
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

    /** Writes into the cells between boundary indices of $grid (used for the date fields). */
    private static function cellsAt(Fpdi $pdf, string $text, array $idx, array $row): void
    {
        $cells = [];
        for ($i = 0; $i < count($idx) - 1; $i++) {
            $cells[] = [self::FULL_B[$idx[$i]], self::FULL_B[$idx[$i + 1]]];
        }
        self::cells($pdf, $text, $cells, $row);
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
     * Text that spans several comb rows (name, address). Word-wraps into the
     * rows when it fits; otherwise the remainder is shrunk into the last row.
     *
     * @param  array<int, array{0: array, 1: array}>  $rows  [cells, [top, bottom]] per line
     */
    private static function wrapRows(Fpdi $pdf, string $text, array $rows): void
    {
        $text = self::clean($text, true);
        if ($text === '') {
            return;
        }
        $lines = self::wrapLines($text, array_map(fn ($r) => count($r[0]), $rows));
        foreach ($lines as $i => $line) {
            if ($i === count($rows) - 1 && $line['overflow']) {
                self::text($pdf, $line['text'], $rows[$i][0][0][0], end($rows[$i][0])[1],
                    $rows[$i][1][0], $rows[$i][1][1], 'L', self::DIGIT_PT, '', 1.0, false);

                return;
            }
            if ($line['text'] !== '') {
                self::cells($pdf, $line['text'], $rows[$i][0], $rows[$i][1]);
            }
        }
    }

    /**
     * Greedy word-wrap into lines of at most $caps[i] characters. Words that
     * would overflow the last line are kept there and flagged, so the caller
     * can shrink that line to fit.
     *
     * @return array<int, array{text: string, overflow: bool}>
     */
    private static function wrapLines(string $text, array $caps): array
    {
        $last = count($caps) - 1;
        $lines = array_fill(0, count($caps), '');
        $li = 0;
        foreach (explode(' ', $text) as $w) {
            $try = $lines[$li] === '' ? $w : $lines[$li].' '.$w;
            if ($li < $last && $lines[$li] !== '' && strlen($try) > $caps[$li]) {
                $li++;
                $lines[$li] = $w;
            } else {
                $lines[$li] = $try;
            }
        }
        $out = [];
        foreach ($lines as $i => $line) {
            $out[] = ['text' => $line, 'overflow' => $i === $last && strlen($line) > $caps[$last]];
        }

        return $out;
    }

    /**
     * Whole-peso amount in a 12-cell comb, right-aligned. Null / '' / 0 prints
     * nothing. Negative values print NEGATIVE_MARK before the digits.
     */
    private static function amount(Fpdi $pdf, $value, array $bounds, array $row, string $label): void
    {
        $parsed = self::parseAmount($value, $label);
        if ($parsed === null) {
            return;
        }
        [$neg, $pesos] = $parsed;
        $cells = self::fromBounds($bounds);
        $n = count($cells);
        if (strlen($pesos) > $n) {
            throw new InvalidArgumentException("{$label}: amount exceeds {$n} digits.");
        }

        $start = $n - strlen($pesos);
        $buffer = str_repeat(' ', $start).$pesos;
        if ($neg && $start > 0) {
            $buffer[$start - 1] = self::NEGATIVE_MARK;
        }
        self::cells($pdf, $buffer, $cells, $row);
    }

    /** Item 40: whole-percent rate in two cells. */
    private static function rateWhole(Fpdi $pdf, $value, array $row, string $label): void
    {
        $rate = self::parseRate($value, $label);
        if ($rate === null) {
            return;
        }
        $int = (string) (int) round($rate);
        if (strlen($int) > 2) {
            throw new InvalidArgumentException("{$label}: rate must be below 100.");
        }
        self::cells($pdf, str_pad($int, 2, ' ', STR_PAD_LEFT), self::fromBounds(self::RATE_B), $row);
    }

    // ======================================================================
    // VALUE HELPERS
    // ======================================================================

    /** @return array{0: bool, 1: string}|null [negative, whole-peso digits] */
    private static function parseAmount($value, string $label): ?array
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return null;
        }
        if (is_string($value)) {
            $s = trim($value);
            $neg = str_starts_with($s, '-') || (str_starts_with($s, '(') && str_ends_with($s, ')'));
            $s = preg_replace('/[^0-9.]/', '', $s);
            if ($s === '' || ! is_numeric($s)) {
                throw new InvalidArgumentException("{$label}: '{$value}' is not a valid amount.");
            }
            $num = (float) $s;
        } elseif (is_int($value) || is_float($value)) {
            $neg = $value < 0;
            $num = abs((float) $value);
        } else {
            throw new InvalidArgumentException("{$label}: unsupported amount type.");
        }

        $pesos = (string) (int) round($num); // 49 centavos drop down, 50+ round up
        if ($pesos === '0') {
            return null;
        }

        $neg = $neg && $pesos !== '0';

        return [$neg, $pesos];
    }

    private static function parseRate($value, string $label): ?float
    {
        if ($value === null || (is_string($value) && trim($value) === '')) {
            return null;
        }
        $s = preg_replace('/[^0-9.]/', '', (string) $value);
        if ($s === '' || ! is_numeric($s)) {
            throw new InvalidArgumentException("{$label}: '{$value}' is not a valid rate.");
        }

        return (float) $s;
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
