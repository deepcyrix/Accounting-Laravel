<?php

namespace App\Helpers;

use InvalidArgumentException;
use setasign\Fpdi\Fpdi;

/**
 * BIR Form 1702Q (January 2018 ENCS) - Quarterly Income Tax Return for
 * Corporations, Partnerships and Other Non-Individual Taxpayers.
 *
 * Template: 3 pages, 612 x 936 pt (215.9 x 330.2 mm "long" bond). Put the blank
 * form at public/pdf/templates/BIR_1702Q.pdf (or set BIR1702QHelper::$templatePath).
 * Pages 1-2 are the fillable return. Page 3 is the ATC table + instructions and
 * is only appended when $data['include_instructions'] is true.
 *
 * All geometry was read from the template's own drawing data (tick marks, rules,
 * checkbox rectangles), not eyeballed. Tables are stored in PDF points (1/72 in)
 * exactly as measured and converted to mm (Fpdi default) when drawing.
 *
 * ---------------------------------------------------------------------------
 * AMOUNTS
 * ---------------------------------------------------------------------------
 * Every amount cell on this form is WHOLE PESOS (the form says "Do NOT enter
 * centavos; 49 centavos or less drop down, 50 or more round up"), so values are
 * rounded to the nearest peso. Accepts int/float/"1,234.50"/"(1,234.50)"/"-1234".
 * null / '' / 0 prints nothing (blank). Negative values (overpayments / excess
 * credits) print NEGATIVE_MARK in the cell before the first digit.
 * Nothing is auto-computed: pass the totals you want printed.
 *
 * ---------------------------------------------------------------------------
 * DATA KEYS ($data)
 * ---------------------------------------------------------------------------
 * Dates are digit strings; slashes are tolerated and stripped.
 *
 * Page 1 - header / Part I
 *   calendar_type  'calendar' | 'fiscal'
 *   year_ended     "MMYYYY" or "MMYY"  (printed as MM / 20 YY)
 *   quarter        1 | 2 | 3
 *   amended        bool                  (item 4)
 *   mcit           bool                  (item 5, pre-printed "IC 055 MCIT" row)
 *   atc, atc_description                 (item 5, second row, e.g. "IC 010")
 *   tin            first 9 digits used - the 00000 branch code is pre-printed
 *   rdo_code       3 digits (zero-padded)
 *   taxpayer_name  registered name (76 chars across the 2 rows, then it shrinks)
 *   address        68 chars across the 2 rows, then it shrinks
 *   zip_code       4 digits
 *   contact_number 11 cells, email 27 cells (both shrink to one line if longer)
 *   deduction_method 'itemized' | 'osd'  (item 12)
 *   tax_relief     bool                  (item 13), tax_relief_specify (item 13A)
 *
 * Page 1 - Part II (items 14-25, see AMOUNTS above)
 *   item_14 .. item_25
 *   num_attachments  up to 3 digits      (item 26)
 *
 * Page 1 - signatories
 *   signatory_name, signatory_title, signatory_tin   (President / Authorized Rep.)
 *   treasurer_name, treasurer_title, treasurer_tin   (Treasurer / Asst. Treasurer)
 *
 * Page 1 - Part III (details of payment)
 *   pay27_bank (5), pay27_number (7), pay27_date "MMDDYYYY", pay27_amount
 *   pay28_bank,     pay28_number,     pay28_date,             pay28_amount
 *   pay29_number,   pay29_date,       pay29_amount            (no bank column)
 *   pay30_specify (27 chars), pay30_amount
 *
 * Page 2 - Part IV
 *   Schedule 1 (A = Exempt, B = Special):
 *     s1_1a .. s1_9a, s1_1b .. s1_9b, s1_10b (rate, e.g. 10 or 2.5), s1_11b, s1_12b, s1_13b
 *     (A items 10 and 11 are pre-printed 0% / 000 on the form)
 *   Schedule 2 (regular rate): s2_1 .. s2_9, s2_10 (rate, e.g. 30), s2_11, s2_12, s2_13
 *   Schedule 3 (MCIT):         s3_1 .. s3_4, s3_6   (item 5 "2%" is pre-printed)
 *   Schedule 4 (credits):      s4_1 .. s4_6,
 *                              s4_a_specify, s4_a_amount, s4_b_specify, s4_b_amount, s4_7
 */
class BIR1702QHelper
{
    /** Override when the template is not at public/pdf/templates/BIR_1702Q.pdf */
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

    /** 38-cell comb used by name / address / contact rows (page 1). */
    private const FULL_B = [18.0, 33.24, 48.36, 63.5, 78.62, 93.86, 108.98, 124.1, 139.34, 154.46,
        169.58, 184.82, 199.97, 215.09, 230.33, 245.45, 260.57, 275.81, 290.93, 306.05, 321.29,
        336.43, 351.55, 366.79, 381.91, 397.03, 412.15, 427.39, 442.51, 457.75, 472.9, 488.02,
        503.14, 518.38, 533.5, 548.74, 563.86, 578.98, 594.24];

    /** 12-cell whole-peso comb, column A (Exempt, page 2) and column B / single column. */
    private const A_B = [230.33, 245.45, 260.57, 275.81, 290.93, 306.05, 321.29, 336.43, 351.55,
        366.79, 381.91, 397.03, 412.15];

    private const B_B = [412.15, 427.39, 442.51, 457.75, 472.9, 488.02, 503.14, 518.38, 533.5,
        548.74, 563.86, 578.98, 594.24];

    // ======================================================================
    // PAGE 1 GEOMETRY
    // ======================================================================

    private const ROW_YEAR = [149.0, 161.0];

    private const YEAR_MM_B = [33.8, 47.2, 60.6];

    private const YEAR_YY_B = [82.6, 95.9, 108.7];

    private const ROW_TIN = [178.8, 195.6];

    private const TIN_B = [
        [215.09, 230.33, 245.45, 260.57],
        [275.81, 290.93, 306.05, 321.29],
        [336.43, 351.55, 366.79, 381.91],
    ];

    private const RDO_B = [533.5, 548.74, 563.86, 578.98];

    private const ROWS_NAME = [[207.3, 225.6], [225.6, 243.9]];

    private const ROWS_ADDR = [[256.0, 274.1], [274.1, 292.4]];

    private const ADDR2_CELLS = 30;

    private const ZIP_B = [533.5, 548.74, 563.86, 578.98, 594.24];

    private const ROW_CONTACT = [304.4, 322.7];

    private const CONTACT_CELLS = 11;

    private const ROW_RELIEF = [342.7, 361.2];

    private const RELIEF_FIRST_CELL = 19; // index into FULL_B where item 13A cells begin (x=306.05)

    // Checkboxes [x0, y0, x1, y1].
    private const BOX = [
        'calendar' => [49.8, 123.1, 63.2, 135.0],
        'fiscal' => [106.1, 122.8, 119.5, 134.6],
        'q1' => [155.4, 138.5, 168.7, 150.4],
        'q2' => [182.8, 138.7, 196.2, 150.6],
        'q3' => [211.8, 138.2, 225.2, 150.2],
        'amended_yes' => [256.1, 140.2, 269.4, 152.0],
        'amended_no' => [299.4, 140.2, 312.7, 152.0],
        'itemized' => [135.7, 326.0, 149.2, 337.9],
        'osd' => [352.0, 326.3, 365.4, 338.3],
        'relief_yes' => [178.8, 344.3, 192.2, 356.3],
        'relief_no' => [220.8, 344.4, 234.1, 356.3],
        'atc1' => [564.0, 133.3, 576.9, 142.6],
        'atc2' => [564.0, 146.2, 576.9, 155.3],
    ];

    // Item 5 - second (blank) ATC row.
    private const ATC2_CODE = [354.5, 393.4, 146.0, 155.6];

    private const ATC2_DESC = [404.6, 551.0, 146.0, 155.6];

    // Part II rows [top, bottom]: items 14..25 (whole-peso comb B_B).
    private const P1_ROWS = [
        14 => [378.1, 397.2], 15 => [397.2, 416.6], 16 => [416.6, 436.0], 17 => [436.0, 455.5],
        18 => [455.5, 474.8], 19 => [474.8, 494.2], 20 => [494.2, 513.7], 21 => [513.7, 533.0],
        22 => [533.0, 552.4], 23 => [552.4, 571.9], 24 => [571.9, 591.2], 25 => [592.5, 611.8],
    ];

    // Item 26 - number of attachments (3 cells).
    private const ATTACH_B = [533.7, 548.7, 563.9, 579.0];

    private const ATTACH_ROW = [674.2, 695.1];

    // Signatories: printed name sits at the bottom of the signature box.
    private const SIG_NAME_ROW = [671.5, 685.0];

    private const SIG_LEFT_X = [18.7, 275.2];

    private const SIG_RIGHT_X = [275.7, 517.9];

    private const SIG_ROW = [695.5, 710.2];

    private const SIG_TITLE_LEFT = [93.74, 169.58];

    private const SIG_TIN_LEFT = [199.97, 275.69];

    private const SIG_TITLE_RIGHT = [351.55, 427.27];

    private const SIG_TIN_RIGHT = [457.63, 518.38];

    // Part III rows [top, bottom].
    private const PAY_ROWS = [27 => [738.8, 758.3], 28 => [758.3, 777.7], 29 => [777.7, 797.0], 30 => [809.4, 828.3]];

    private const PAY_BANK_B = [133.34, 147.74, 162.14, 176.54, 190.94, 205.37];

    private const PAY_NUMBER_B = [205.37, 219.77, 234.29, 248.69, 263.09, 277.49, 291.89, 306.29];

    private const PAY_DATE_B = [306.29, 320.69, 335.11, 349.51, 363.91, 378.31, 392.71, 407.11, 421.51];

    private const PAY_AMT_B = [421.51, 435.91, 450.43, 464.86, 479.26, 493.66, 508.06, 522.46,
        536.86, 551.26, 565.66, 580.06, 594.6];

    private const PAY_SPECIFY_B = [18.0, 34.44, 50.88, 67.46, 83.9, 100.34, 116.78, 133.34, 147.74,
        162.14, 176.54, 190.94, 205.37, 219.77, 234.29, 248.69, 263.09, 277.49, 291.89, 306.29,
        320.69, 335.11, 349.51, 363.91, 378.31, 392.71, 407.11, 421.51];

    // ======================================================================
    // PAGE 2 GEOMETRY
    // ======================================================================

    private const ROW_P2_HEADER = [91.5, 108.7];

    private const P2_TIN_B = [18.0, 33.24, 48.48, 63.62, 78.86, 94.1, 109.34, 124.46, 139.7, 154.82];

    private const P2_NAME_B = [230.69, 245.81, 260.93, 276.17, 291.29, 306.41, 321.53, 336.79,
        351.91, 367.15, 382.27, 397.39, 412.51, 427.75, 442.87, 458.11, 473.26, 488.38, 503.5,
        518.74, 533.86, 548.98, 564.22, 579.34, 594.6];

    // Schedule 1 rows (items 1-13). Column A used by items 1-9 only.
    private const S1_ROWS = [
        1 => [136.3, 153.4], 2 => [153.4, 170.5], 3 => [170.5, 187.6], 4 => [187.6, 204.7],
        5 => [204.7, 221.8], 6 => [221.8, 238.9], 7 => [238.9, 256.0], 8 => [256.0, 273.2],
        9 => [273.2, 290.2], 10 => [290.2, 308.5], 11 => [308.5, 325.6], 12 => [325.6, 343.9],
        13 => [344.0, 363.1],
    ];

    // Item 10 (col B) rate: two integer cells, printed dot, one decimal cell.
    private const S1_RATE_INT_B = [518.38, 533.5, 548.74];

    private const S1_RATE_DEC_B = [563.86, 578.98];

    private const S2_ROWS = [
        1 => [378.8, 395.8], 2 => [395.8, 413.0], 3 => [413.0, 430.0], 4 => [430.0, 447.2],
        5 => [447.2, 464.2], 6 => [464.2, 481.3], 7 => [481.3, 498.4], 8 => [498.4, 515.5],
        9 => [515.5, 532.6], 10 => [532.6, 549.7], 11 => [549.7, 566.8], 12 => [566.8, 583.9],
        13 => [584.8, 601.8],
    ];

    private const S2_RATE_B = [548.74, 563.86, 578.98];

    private const S3_ROWS = [
        1 => [618.6, 635.5], 2 => [635.5, 652.5], 3 => [652.5, 669.7], 4 => [669.7, 686.7],
        6 => [706.0, 723.2],
    ];

    private const S4_ROWS = [
        1 => [740.0, 756.8], 2 => [756.8, 774.0], 3 => [774.0, 791.0], 4 => [791.0, 808.2],
        5 => [808.2, 825.2], 6 => [825.2, 842.4], 'a' => [854.2, 871.4], 'b' => [871.4, 888.6],
        7 => [888.7, 905.7],
    ];

    // "Other tax credits" specify combs (23 cells each).
    private const S4_SPECIFY_B = [48.36, 63.5, 78.62, 93.86, 108.98, 124.1, 139.34, 154.46, 169.58,
        184.82, 199.97, 215.09, 230.33, 245.45, 260.57, 275.81, 290.93, 306.05, 321.29, 336.43,
        351.55, 366.79, 381.91, 397.03];

    // ======================================================================
    // PUBLIC API
    // ======================================================================

    public static function generate($data, $outputFile)
    {
        $data = (array) $data;
        $path = self::$templatePath ?? public_path('pdf/templates/BIR_1702Q.pdf');

        $pdf = new Fpdi;
        $pdf->SetAutoPageBreak(false);
        $pdf->SetMargins(0, 0, 0);
        $pdf->setSourceFile($path);

        self::page1($pdf, $data);
        self::page2($pdf, $data);

        if (! empty($data['include_instructions'])) {
            self::newPage($pdf, 3);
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

        /* ---- header ---- */
        $cal = strtolower((string) ($d['calendar_type'] ?? ''));
        if (in_array($cal, ['calendar', 'fiscal'], true)) {
            self::check($pdf, $cal);
        }

        $ye = self::digits($d['year_ended'] ?? '');
        if (strlen($ye) >= 4) {
            $mm = substr($ye, 0, 2);
            $yy = substr($ye, -2); // MMYYYY and MMYY both end in the 2-digit year
            self::cells($pdf, $mm, self::fromBounds(self::YEAR_MM_B), self::ROW_YEAR);
            self::cells($pdf, $yy, self::fromBounds(self::YEAR_YY_B), self::ROW_YEAR);
        }

        if (isset($d['quarter']) && $d['quarter'] !== '') {
            $q = (int) $d['quarter'];
            if ($q < 1 || $q > 3) {
                throw new InvalidArgumentException('quarter: the 1702Q only covers quarters 1-3.');
            }
            self::check($pdf, 'q'.$q);
        }
        if (isset($d['amended'])) {
            self::check($pdf, $d['amended'] ? 'amended_yes' : 'amended_no');
        }

        // Item 5 - ATC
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

        $grid = self::fromBounds(self::FULL_B); // 38 cells

        self::twoLines($pdf, (string) ($d['taxpayer_name'] ?? ''), $grid, self::ROWS_NAME[0],
            $grid, self::ROWS_NAME[1]);

        self::twoLines($pdf, (string) ($d['address'] ?? ''), $grid, self::ROWS_ADDR[0],
            array_slice($grid, 0, self::ADDR2_CELLS), self::ROWS_ADDR[1]);
        self::cells($pdf, substr(self::digits($d['zip_code'] ?? ''), 0, 4), self::fromBounds(self::ZIP_B), self::ROWS_ADDR[1]);

        self::fieldText($pdf, (string) ($d['contact_number'] ?? ''), array_slice($grid, 0, self::CONTACT_CELLS), self::ROW_CONTACT);
        self::fieldText($pdf, (string) ($d['email'] ?? ''), array_slice($grid, self::CONTACT_CELLS), self::ROW_CONTACT, false);

        $method = strtolower((string) ($d['deduction_method'] ?? ''));
        if (in_array($method, ['itemized', 'osd'], true)) {
            self::check($pdf, $method);
        }
        if (isset($d['tax_relief'])) {
            self::check($pdf, $d['tax_relief'] ? 'relief_yes' : 'relief_no');
        }
        self::fieldText($pdf, (string) ($d['tax_relief_specify'] ?? ''),
            array_slice($grid, self::RELIEF_FIRST_CELL), self::ROW_RELIEF);

        /* ---- Part II ---- */
        foreach (self::P1_ROWS as $item => $row) {
            self::amount($pdf, $d["item_{$item}"] ?? null, self::B_B, $row, "item_{$item}");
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
        foreach ([27, 28, 29, 30] as $n) {
            $row = self::PAY_ROWS[$n];
            if ($n <= 28) {
                self::fieldText($pdf, (string) ($d["pay{$n}_bank"] ?? ''), self::fromBounds(self::PAY_BANK_B), $row);
            }
            if ($n <= 29) {
                self::fieldText($pdf, (string) ($d["pay{$n}_number"] ?? ''), self::fromBounds(self::PAY_NUMBER_B), $row);
                self::cells($pdf, self::digits($d["pay{$n}_date"] ?? ''), self::fromBounds(self::PAY_DATE_B), $row);
            } else {
                self::fieldText($pdf, (string) ($d['pay30_specify'] ?? ''), self::fromBounds(self::PAY_SPECIFY_B), $row);
            }
            self::amount($pdf, $d["pay{$n}_amount"] ?? null, self::PAY_AMT_B, $row, "pay{$n}_amount");
        }
    }

    private static function page2(Fpdi $pdf, array $d): void
    {
        self::newPage($pdf, 2);

        /* ---- header ---- */
        self::cells($pdf, substr(self::digits($d['tin'] ?? ''), 0, 9), self::fromBounds(self::P2_TIN_B), self::ROW_P2_HEADER);
        self::fieldText($pdf, (string) ($d['taxpayer_name'] ?? ''), self::fromBounds(self::P2_NAME_B), self::ROW_P2_HEADER);

        /* ---- Schedule 1 ---- */
        foreach (self::S1_ROWS as $item => $row) {
            if ($item <= 9) {
                self::amount($pdf, $d["s1_{$item}a"] ?? null, self::A_B, $row, "s1_{$item}a");
            }
            if ($item === 10) {
                self::rateOneDecimal($pdf, $d['s1_10b'] ?? null, $row, 's1_10b');

                continue;
            }
            self::amount($pdf, $d["s1_{$item}b"] ?? null, self::B_B, $row, "s1_{$item}b");
        }

        /* ---- Schedule 2 ---- */
        foreach (self::S2_ROWS as $item => $row) {
            if ($item === 10) {
                self::rateWhole($pdf, $d['s2_10'] ?? null, $row, 's2_10');

                continue;
            }
            self::amount($pdf, $d["s2_{$item}"] ?? null, self::B_B, $row, "s2_{$item}");
        }

        /* ---- Schedule 3 (item 5 MCIT rate "2%" is pre-printed) ---- */
        foreach (self::S3_ROWS as $item => $row) {
            self::amount($pdf, $d["s3_{$item}"] ?? null, self::B_B, $row, "s3_{$item}");
        }

        /* ---- Schedule 4 ---- */
        foreach (self::S4_ROWS as $item => $row) {
            if ($item === 'a' || $item === 'b') {
                self::fieldText($pdf, (string) ($d["s4_{$item}_specify"] ?? ''), self::fromBounds(self::S4_SPECIFY_B), $row);
                self::amount($pdf, $d["s4_{$item}_amount"] ?? null, self::B_B, $row, "s4_{$item}_amount");

                continue;
            }
            self::amount($pdf, $d["s4_{$item}"] ?? null, self::B_B, $row, "s4_{$item}");
        }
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
     * Text that spans two comb rows (name, address). Word-wraps into the two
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
            $first = $first === '' ? $w : $first.' '.$w;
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
            $try = $first === '' ? $w : $first.' '.$w;
            if (strlen($try) > $n1) {
                $rest = implode(' ', array_slice($words, $i));

                return ($first !== '' && strlen($rest) <= $n2) ? [$first, $rest] : null;
            }
            $first = $try;
        }

        return [$first, ''];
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

    /** Schedule 1 item 10 (col B): "NN.N" - two integer cells, printed dot, one decimal cell. */
    private static function rateOneDecimal(Fpdi $pdf, $value, array $row, string $label): void
    {
        $rate = self::parseRate($value, $label);
        if ($rate === null) {
            return;
        }
        [$int, $dec] = explode('.', number_format($rate, 1, '.', ''));
        if (strlen($int) > 2) {
            throw new InvalidArgumentException("{$label}: rate must be below 100.");
        }
        self::cells($pdf, str_pad($int, 2, ' ', STR_PAD_LEFT), self::fromBounds(self::S1_RATE_INT_B), $row);
        self::cells($pdf, $dec, self::fromBounds(self::S1_RATE_DEC_B), $row);
    }

    /** Schedule 2 item 10: whole-number rate in two cells. */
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
        self::cells($pdf, str_pad($int, 2, ' ', STR_PAD_LEFT), self::fromBounds(self::S2_RATE_B), $row);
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
