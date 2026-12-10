<?php

namespace App\Helpers;

use InvalidArgumentException;
use setasign\Fpdi\Fpdi;

/**
 * BIR Form 2550Q (April 2024 ENCS) - Quarterly Value-Added Tax Return generator.
 *
 * Template: 2 pages, 612 x 1008 pt (215.9 x 355.6 mm "legal"). Put the blank
 * form at public/pdf/templates/BIR_2550Q.pdf (or set BIR2550QHelper::$templatePath).
 *
 * All geometry below was read from the template's own drawing data (tick marks,
 * rules, checkbox rectangles), NOT eyeballed. The tables are kept in PDF points
 * (1/72 in) exactly as measured, and converted to mm (Fpdi default) at draw time.
 *
 * ---------------------------------------------------------------------------
 * DATA KEYS ($data)
 * ---------------------------------------------------------------------------
 * Dates are digit strings; slashes are tolerated and stripped:
 *   year_ended "MMYYYY", period_from / period_to "MMDDYYYY",
 *   tax_agent_doi / tax_agent_doe "MMDDYYYY", pay27_date.. "MMDDYYYY".
 *
 * Page 1 - header / Part I
 *   calendar_type  'calendar' | 'fiscal'
 *   year_ended, quarter (1-4), period_from, period_to
 *   amended (bool), short_period (bool)
 *   tin            first 9 digits are used - the 5-digit branch code
 *                  (00000) is pre-printed on this form
 *   rdo_code       3 digits
 *   taxpayer_name  registered name (non-individual) or already-formatted name
 *   taxpayer_last_name / taxpayer_first_name / taxpayer_middle_name
 *                  (individual; printed "LAST, FIRST MIDDLE")
 *   address, zip_code, contact_number, email
 *   classification 'micro' | 'small' | 'medium' | 'large'
 *   tax_relief (bool), tax_relief_specify
 *
 * Page 1 - Part II (amounts: number, numeric string, "1,234.50", "(1,234.50)" or null)
 *   item_15 .. item_26, item_19_specify
 *   Negative values (excess input tax / credits) are printed with NEGATIVE_MARK
 *   in the cell left of the first digit. Nothing is auto-computed: pass the
 *   totals (items 20, 21, 25, 26) you want printed.
 *
 * Page 1 - signatory + Part III
 *   is_individual (bool, default: true when taxpayer_last_name is given)
 *   signatory_name, signatory_designation  (title / TIN)
 *   tax_agent_acc_no, tax_agent_doi, tax_agent_doe
 *   pay27_bank (5), pay27_number (6), pay27_date, pay27_amount
 *   pay28_bank,     pay28_number,     pay28_date, pay28_amount
 *   pay29_number,   pay29_date,       pay29_amount          (no bank column)
 *   pay30_specify (25 chars), pay30_amount
 *
 * Page 2 - Part IV (suffix a = "Sales/Purchases" column, b = "Tax" column)
 *   item_31a item_31b item_32a item_33a item_34a item_34b item_35b item_36b
 *   item_37b item_38b .. item_43b item_42_specify
 *   item_44a/b .. item_47a/b item_47_specify item_48a item_49a item_50a/b
 *   item_51b item_52b .. item_61b item_56_specify
 *
 * Page 2 - Part V (rows are arrays; the form has 2 rows per schedule, extra
 * rows are ignored - attach additional sheets as the form instructs)
 *   schedule1       [[date, source_code, description, amount, balance,
 *                     est_life, recognized_life, allowable, carry], ...]
 *   schedule1_total_e, schedule1_total_i
 *   schedule2_direct, schedule2_exempt_sales, schedule2_total_sales,
 *   schedule2_not_direct, schedule2_ratable, schedule2_total
 *   schedule3       [[period, agent_name, income_payment, tax_withheld], ...]
 *   schedule3_total
 *   schedule4       [[period, miller, taxpayer, or_number, amount_paid], ...]
 *   schedule4_total
 */
class BIR2550QHelper
{
    /** Override when the template is not at public/pdf/templates/BIR_2550Q.pdf */
    public static ?string $templatePath = null;

    /** mm per PDF point. */
    private const PT = 25.4 / 72;

    /** Printed in the cell before the first peso digit of a negative amount. */
    private const NEGATIVE_MARK = '-';

    private const DIGIT_PT = 9;      // digit-cell font size

    private const TEXT_PT = 8;       // plain text fields

    private const FONT_MIN_PT = 4.5; // smallest size used when shrinking to fit

    // ======================================================================
    // PAGE 1 GEOMETRY (points)
    // ======================================================================

    // [top, bottom] of each comb row.
    private const ROW_YEAR = [109.0, 125.0];

    private const ROW_PERIOD = [137.1, 153.6];

    private const ROW_TIN = [169.6, 186.0];

    private const ROW_NAME = [197.6, 214.9];

    private const ROW_ADDR1 = [226.0, 243.4];

    private const ROW_ADDR2 = [244.4, 261.8];

    private const ROW_CONTACT = [273.0, 290.3];

    private const ROW_RELIEF = [311.0, 329.2];

    // Cell boundaries (left border, dividers..., right border).
    private const YEAR_B = [304.6, 318.85, 333.0, 347.25, 361.48, 375.98, 390.02];

    private const FROM_B = [64.25, 78.42, 92.28, 106.53, 120.58, 134.63, 148.63, 162.63, 176.48];

    private const TO_B = [204.68, 218.95, 233.1, 247.35, 261.5, 275.65, 289.85, 304.45, 318.6];

    // TIN: 3 groups of 3 digits (the 00000 branch code is pre-printed).
    private const TIN_P1_B = [
        [233.1, 247.35, 261.55, 275.6],
        [289.8, 304.45, 318.65, 332.8],
        [347.0, 361.28, 375.78, 389.83],
    ];

    private const RDO_B = [546.85, 562.1, 576.3, 590.5];

    // 40-cell rows: name, address line 1, contact + email.
    private const GRID40_DIVIDERS = [
        36.1, 50.2, 64.3, 78.42, 92.32, 106.53, 120.62, 134.63, 148.63, 162.63,
        176.53, 190.63, 204.73, 218.95, 233.15, 247.35, 261.55, 275.65, 289.85, 304.45,
        318.65, 332.85, 347.05, 361.28, 375.78, 389.87, 404.37, 418.87, 432.98, 447.18,
        461.37, 475.58, 489.78, 504.0, 518.2, 532.4, 546.9, 562.1, 576.3,
    ];

    private const GRID_LEFT = 22.0;

    private const GRID_RIGHT = 590.5;

    private const ADDR2_CELLS = 32; // address line 2: first 32 cells of the grid

    private const CONTACT_CELLS = 13; // contact no.: first 13 cells, email = the other 27

    private const ZIP_B = [532.35, 546.9, 562.1, 576.3, 590.5];

    private const RELIEF_B = [361.28, 375.78, 389.87, 404.37, 418.87, 432.98, 447.18,
        461.37, 475.58, 489.78, 504.0, 518.2, 532.4, 546.9, 562.1, 576.3, 590.5]; // 16 cells

    // Checkbox rectangles [x0, y0, x1, y1].
    private const BOX = [
        'calendar' => [74.0, 110.3, 87.7, 122.5],
        'fiscal' => [141.2, 110.0, 154.8, 122.2],
        'q1' => [434.6, 109.8, 448.3, 122.0],
        'q2' => [470.4, 110.5, 484.1, 122.7],
        'q3' => [512.6, 109.9, 526.2, 122.1],
        'q4' => [554.3, 110.1, 567.9, 122.3],
        'amended_yes' => [347.1, 139.5, 360.7, 151.7],
        'amended_no' => [389.6, 138.9, 403.3, 151.1],
        'short_yes' => [475.8, 138.9, 489.5, 151.1],
        'short_no' => [533.3, 139.3, 546.9, 151.5],
        'micro' => [161.5, 293.7, 174.9, 305.6],
        'small' => [231.8, 293.6, 245.2, 305.5],
        'medium' => [302.3, 293.6, 315.7, 305.5],
        'large' => [389.6, 294.6, 403.0, 306.5],
        'relief_yes' => [191.8, 313.4, 205.2, 325.3],
        'relief_no' => [235.1, 313.4, 248.5, 325.3],
    ];

    // Part II amount grid (12 peso cells, grey dot cell, 2 centavo cells).
    private const P1_PESO_B = [375.63, 389.87, 404.28, 418.8, 432.98, 447.18, 461.4,
        475.58, 489.78, 504.0, 518.1, 532.3, 546.85];

    private const P1_CENT_B = [562.05, 576.2, 591.4];

    // Part II rows [top, bottom]: items 15..26.
    private const P1_ITEM_ROWS = [
        15 => [344.65, 362.9], 16 => [373.8, 392.0], 17 => [392.0, 410.3],
        18 => [410.3, 428.5], 19 => [428.5, 446.8], 20 => [446.8, 465.0],
        21 => [465.0, 483.3], 22 => [483.3, 501.5], 23 => [501.5, 519.8],
        24 => [519.8, 538.0], 25 => [538.0, 556.3], 26 => [556.3, 574.5],
    ];

    // Item 19 "Other credits (Specify)" white field [x0, x1, top, bottom].
    private const ITEM19_SPECIFY = [173.3, 368.1, 431.8, 443.2];

    // Signature block.
    private const SIG_INDIVIDUAL_X = [22.8, 318.6];

    private const SIG_NONINDIVIDUAL_X = [319.1, 591.5];

    private const SIG_NAME_ROW = [641.0, 652.0];

    private const SIG_DESIG_ROW = [652.0, 662.0];

    private const AGENT_ROW = [683.0, 701.9];

    private const AGENT_ACC_X = [147.5, 289.1];

    private const AGENT_DOI_X = [348.0, 432.7];

    private const AGENT_DOE_X = [505.5, 591.5];

    // Part III - Details of payment.
    private const PAY_ROWS = [27 => [738.5, 755.6], 28 => [755.6, 772.7], 29 => [772.7, 789.8], 30 => [800.6, 817.9]];

    private const PAY_BANK_B = [106.58, 120.93, 135.13, 149.33, 163.53, 177.88];

    private const PAY_NUMBER_B = [177.88, 192.13, 206.33, 220.65, 234.95, 249.15, 263.4];

    private const PAY_DATE_B = [263.4, 277.65, 291.8, 306.25, 320.6, 334.85, 349.05, 363.37, 377.52];

    private const PAY_PESO_B = [377.52, 391.87, 406.08, 420.33, 434.58, 448.78, 462.93,
        477.28, 491.58, 505.79, 520.0, 534.3, 548.85];

    private const PAY_CENT_B = [563.55, 577.9, 592.0];

    private const PAY_SPECIFY_B = [21.9, 36.0, 50.1, 64.2, 78.42, 92.53, 106.58, 120.93, 135.13,
        149.33, 163.53, 177.88, 192.13, 206.33, 220.65, 234.95, 249.15, 263.4, 277.65, 291.8,
        306.25, 320.6, 334.85, 349.05, 363.37, 377.52];

    // ======================================================================
    // PAGE 2 GEOMETRY (points)
    // ======================================================================

    private const ROW_P2_HEADER = [89.7, 107.0];

    private const TIN_P2_B = [22.1, 36.2, 50.3, 64.4, 78.53, 92.62, 106.7, 120.72, 134.83, 148.9];

    private const NAME_P2_B = [219.6, 233.95, 248.15, 262.35, 276.45, 290.65, 305.05, 319.35,
        333.55, 347.65, 361.87, 376.08, 390.28, 404.48, 418.68, 432.87, 447.08, 461.28,
        475.48, 489.68, 503.9, 518.0, 532.2, 546.8, 561.5, 575.7, 590.0];

    // Column A (sales / purchases) and column B (tax).
    private const A_PESO_B = [162.48, 176.63, 190.73, 204.94, 219.15, 233.35, 247.55,
        261.75, 275.95, 290.2, 304.45, 318.75, 332.9];

    private const A_CENT_B = [347.6, 361.87, 376.02];

    private const B_PESO_B = [376.02, 390.28, 404.48, 418.68, 432.87, 447.08, 461.28,
        475.48, 489.68, 503.9, 518.0, 532.2, 546.75];

    private const B_CENT_B = [561.45, 575.7, 590.0];

    // Part IV rows: item => [top, bottom, columns].
    private const P2_ITEMS = [
        31 => [132.2, 148.2, 'AB'], 32 => [148.2, 164.1, 'A'], 33 => [164.1, 180.1, 'A'],
        34 => [180.1, 197.8, 'AB'], 35 => [197.8, 213.7, 'B'], 36 => [213.7, 229.7, 'B'],
        37 => [229.7, 245.6, 'B'], 38 => [255.9, 271.9, 'B'], 39 => [271.9, 287.8, 'B'],
        40 => [287.8, 303.8, 'B'], 41 => [303.8, 319.7, 'B'], 42 => [319.7, 335.7, 'B'],
        43 => [335.7, 351.6, 'B'], 44 => [366.0, 381.9, 'AB'], 45 => [381.9, 397.8, 'AB'],
        46 => [397.8, 413.8, 'AB'], 47 => [413.8, 429.7, 'AB'], 48 => [429.7, 445.7, 'A'],
        49 => [445.7, 461.6, 'A'], 50 => [461.6, 479.9, 'AB'], 51 => [479.9, 495.9, 'B'],
        52 => [505.6, 523.3, 'B'], 53 => [523.3, 539.3, 'B'], 54 => [539.3, 555.2, 'B'],
        55 => [555.2, 571.2, 'B'], 56 => [571.2, 587.1, 'B'], 57 => [587.1, 603.1, 'B'],
        58 => [603.1, 619.0, 'B'], 59 => [619.0, 635.0, 'B'], 60 => [635.0, 650.9, 'B'],
        61 => [650.9, 666.8, 'B'],
    ];

    // "Others (Specify)" white fields [x0, x1, top, bottom].
    private const P2_SPECIFY = [
        42 => [109.3, 364.7, 322.2, 332.8],
        47 => [101.0, 161.5, 416.7, 426.7],
        56 => [110.8, 366.1, 573.7, 584.2],
    ];

    // Schedule 1: column x-ranges A..I and rows.
    private const S1_COLS = [[22.8, 79.88], [79.88, 112.87], [112.87, 187.68], [187.68, 270.3],
        [270.3, 336.6], [336.6, 390.52], [390.52, 449.02], [449.02, 518.15], [518.15, 589.7]];

    private const S1_ROWS = [[727.4, 735.9], [735.9, 744.5]];

    private const S1_TOTAL_ROW = [744.5, 753.6];

    // Schedule 2 (right-hand white boxes x 449.3..589.7).
    private const S2_RIGHT_X = [449.3, 589.7];

    private const S2_DIRECT_ROW = [774.7, 783.9];

    private const S2_RATABLE_ROW = [784.4, 793.6];

    private const S2_NUMERATOR = [112.9, 187.7, 793.6, 802.4];

    private const S2_DENOMINATOR = [112.9, 187.7, 802.4, 811.6];

    private const S2_NOT_DIRECT = [353.5, 441.1, 798.3, 806.8];

    private const S2_TOTAL_ROW = [811.9, 821.1];

    // Schedule 3: columns A..D; schedule 4: columns A..E.
    private const S3_COLS = [[22.8, 107.08], [107.08, 390.52], [390.52, 503.15], [503.15, 589.7]];

    private const S3_ROWS = [[842.6, 851.8], [851.8, 860.9]];

    private const S3_TOTAL_ROW = [860.9, 870.4];

    private const S4_COLS = [[22.8, 107.08], [107.08, 255.5], [255.5, 390.52], [390.52, 503.15], [503.15, 589.7]];

    private const S4_ROWS = [[891.3, 899.8], [899.8, 908.4]];

    private const S4_TOTAL_ROW = [908.4, 917.9];

    // ======================================================================
    // PUBLIC API
    // ======================================================================

    /** Individual taxpayers print "LAST, FIRST MIDDLE"; others print the registered name. */
    public static function formatTaxpayerName(array $data): string
    {
        $last = trim((string) ($data['taxpayer_last_name'] ?? ''));
        if ($last === '') {
            return trim((string) ($data['taxpayer_name'] ?? ''));
        }
        $given = array_filter([
            trim((string) ($data['taxpayer_first_name'] ?? '')),
            trim((string) ($data['taxpayer_middle_name'] ?? '')),
        ], fn ($p) => $p !== '');

        return $given ? $last.', '.implode(' ', $given) : $last;
    }

    public static function generate($data, $outputFile)
    {
        $data = (array) $data;
        $path = self::$templatePath ?? public_path('pdf/templates/BIR_2550Q.pdf');

        $pdf = new Fpdi;
        $pdf->SetAutoPageBreak(false);
        $pdf->SetMargins(0, 0, 0);
        $pdf->setSourceFile($path);

        self::page1($pdf, $data, $path);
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

    private static function page1(Fpdi $pdf, array $d, string $path): void
    {
        self::newPage($pdf, 1);

        $isIndividual = array_key_exists('is_individual', $d)
            ? (bool) $d['is_individual']
            : trim((string) ($d['taxpayer_last_name'] ?? '')) !== '';

        /* ---- header ---- */
        $cal = strtolower((string) ($d['calendar_type'] ?? ''));
        if (in_array($cal, ['calendar', 'fiscal'], true)) {
            self::check($pdf, $cal);
        }
        self::cells($pdf, self::digits($d['year_ended'] ?? ''), self::fromBounds(self::YEAR_B), self::ROW_YEAR);
        if (in_array((int) ($d['quarter'] ?? 0), [1, 2, 3, 4], true)) {
            self::check($pdf, 'q'.(int) $d['quarter']);
        }
        self::cells($pdf, self::digits($d['period_from'] ?? ''), self::fromBounds(self::FROM_B), self::ROW_PERIOD);
        self::cells($pdf, self::digits($d['period_to'] ?? ''), self::fromBounds(self::TO_B), self::ROW_PERIOD);
        if (isset($d['amended'])) {
            self::check($pdf, $d['amended'] ? 'amended_yes' : 'amended_no');
        }
        if (isset($d['short_period'])) {
            self::check($pdf, $d['short_period'] ? 'short_yes' : 'short_no');
        }

        /* ---- Part I ---- */
        $tinCells = [];
        foreach (self::TIN_P1_B as $group) {
            $tinCells = array_merge($tinCells, self::fromBounds($group));
        }
        self::cells($pdf, substr(self::digits($d['tin'] ?? ''), 0, 9), $tinCells, self::ROW_TIN);
        $rdo = self::digits($d['rdo_code'] ?? '');
        if ($rdo !== '') {
            $rdo = str_pad(substr($rdo, 0, 3), 3, '0', STR_PAD_LEFT); // RDO codes are 3 digits ("7" -> "007")
        }
        self::cells($pdf, $rdo, self::fromBounds(self::RDO_B), self::ROW_TIN);

        $grid = self::grid40();
        self::fieldText($pdf, self::formatTaxpayerName($d), $grid, self::ROW_NAME);

        self::addressLines($pdf, (string) ($d['address'] ?? ''), $grid);
        self::cells($pdf, substr(self::digits($d['zip_code'] ?? ''), 0, 4), self::fromBounds(self::ZIP_B), self::ROW_ADDR2);

        self::fieldText($pdf, (string) ($d['contact_number'] ?? ''), array_slice($grid, 0, self::CONTACT_CELLS), self::ROW_CONTACT);
        self::fieldText($pdf, (string) ($d['email'] ?? ''), array_slice($grid, self::CONTACT_CELLS), self::ROW_CONTACT, false);

        $class = strtolower((string) ($d['classification'] ?? ''));
        if (in_array($class, ['micro', 'small', 'medium', 'large'], true)) {
            self::check($pdf, $class);
        }
        if (isset($d['tax_relief'])) {
            self::check($pdf, $d['tax_relief'] ? 'relief_yes' : 'relief_no');
        }
        self::fieldText($pdf, (string) ($d['tax_relief_specify'] ?? ''), self::fromBounds(self::RELIEF_B), self::ROW_RELIEF);

        /* ---- Part II ---- */
        foreach (self::P1_ITEM_ROWS as $item => $row) {
            self::amount($pdf, $d["item_{$item}"] ?? null, self::P1_PESO_B, self::P1_CENT_B, $row, "item_{$item}");
        }
        [$x0, $x1, $t, $b] = self::ITEM19_SPECIFY;
        self::text($pdf, (string) ($d['item_19_specify'] ?? ''), $x0, $x1, $t, $b, 'L', self::TEXT_PT);

        /* ---- signatory ---- */
        [$sx0, $sx1] = $isIndividual ? self::SIG_INDIVIDUAL_X : self::SIG_NONINDIVIDUAL_X;
        self::text($pdf, (string) ($d['signatory_name'] ?? ''), $sx0, $sx1, self::SIG_NAME_ROW[0], self::SIG_NAME_ROW[1], 'C', 9, 'B');
        self::text($pdf, (string) ($d['signatory_designation'] ?? ''), $sx0, $sx1, self::SIG_DESIG_ROW[0], self::SIG_DESIG_ROW[1], 'C', 7, 'I');

        [$at, $ab] = self::AGENT_ROW;
        self::text($pdf, (string) ($d['tax_agent_acc_no'] ?? ''), self::AGENT_ACC_X[0], self::AGENT_ACC_X[1], $at, $ab, 'C', self::TEXT_PT);
        self::text($pdf, self::slashDate($d['tax_agent_doi'] ?? ''), self::AGENT_DOI_X[0], self::AGENT_DOI_X[1], $at, $ab, 'C', self::TEXT_PT);
        self::text($pdf, self::slashDate($d['tax_agent_doe'] ?? ''), self::AGENT_DOE_X[0], self::AGENT_DOE_X[1], $at, $ab, 'C', self::TEXT_PT);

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
            self::amount($pdf, $d["pay{$n}_amount"] ?? null, self::PAY_PESO_B, self::PAY_CENT_B, $row, "pay{$n}_amount");
        }
    }

    private static function page2(Fpdi $pdf, array $d): void
    {
        self::newPage($pdf, 2);

        /* ---- header: TIN + last name / registered name ---- */
        self::cells($pdf, substr(self::digits($d['tin'] ?? ''), 0, 9), self::fromBounds(self::TIN_P2_B), self::ROW_P2_HEADER);

        $last = trim((string) ($d['taxpayer_last_name'] ?? ''));
        $header = $last !== '' ? $last : trim((string) ($d['taxpayer_name'] ?? ''));
        self::fieldText($pdf, $header, self::fromBounds(self::NAME_P2_B), self::ROW_P2_HEADER);

        /* ---- Part IV ---- */
        foreach (self::P2_ITEMS as $item => [$top, $bottom, $cols]) {
            if (str_contains($cols, 'A')) {
                self::amount($pdf, $d["item_{$item}a"] ?? null, self::A_PESO_B, self::A_CENT_B, [$top, $bottom], "item_{$item}a");
            }
            if (str_contains($cols, 'B')) {
                self::amount($pdf, $d["item_{$item}b"] ?? null, self::B_PESO_B, self::B_CENT_B, [$top, $bottom], "item_{$item}b");
            }
        }
        foreach (self::P2_SPECIFY as $item => [$x0, $x1, $t, $b]) {
            self::text($pdf, (string) ($d["item_{$item}_specify"] ?? ''), $x0, $x1, $t, $b, 'L', self::TEXT_PT);
        }

        /* ---- Schedule 1 ---- */
        foreach (array_slice((array) ($d['schedule1'] ?? []), 0, count(self::S1_ROWS)) as $i => $row) {
            $row = array_values((array) $row);
            foreach (self::S1_COLS as $c => [$x0, $x1]) {
                $v = $row[$c] ?? '';
                $isMoney = in_array($c, [3, 4, 7, 8], true);
                $text = $isMoney ? self::money($v) : ($c === 0 ? self::slashDate($v) : (string) $v);
                self::text($pdf, $text, $x0, $x1, self::S1_ROWS[$i][0], self::S1_ROWS[$i][1],
                    $isMoney ? 'R' : 'C', 6.5);
            }
        }
        self::text($pdf, self::money($d['schedule1_total_e'] ?? null), self::S1_COLS[4][0], self::S1_COLS[4][1],
            self::S1_TOTAL_ROW[0], self::S1_TOTAL_ROW[1], 'R', 7, 'B');
        self::text($pdf, self::money($d['schedule1_total_i'] ?? null), self::S1_COLS[8][0], self::S1_COLS[8][1],
            self::S1_TOTAL_ROW[0], self::S1_TOTAL_ROW[1], 'R', 7, 'B');

        /* ---- Schedule 2 ---- */
        [$rx0, $rx1] = self::S2_RIGHT_X;
        self::text($pdf, self::money($d['schedule2_direct'] ?? null), $rx0, $rx1, self::S2_DIRECT_ROW[0], self::S2_DIRECT_ROW[1], 'R', 7);
        self::text($pdf, self::money($d['schedule2_ratable'] ?? null), $rx0, $rx1, self::S2_RATABLE_ROW[0], self::S2_RATABLE_ROW[1], 'R', 7);
        self::text($pdf, self::money($d['schedule2_total'] ?? null), $rx0, $rx1, self::S2_TOTAL_ROW[0], self::S2_TOTAL_ROW[1], 'R', 7, 'B');
        [$a, $b, $t, $u] = self::S2_NUMERATOR;
        self::text($pdf, self::money($d['schedule2_exempt_sales'] ?? null), $a, $b, $t, $u, 'R', 6.5);
        [$a, $b, $t, $u] = self::S2_DENOMINATOR;
        self::text($pdf, self::money($d['schedule2_total_sales'] ?? null), $a, $b, $t, $u, 'R', 6.5);
        [$a, $b, $t, $u] = self::S2_NOT_DIRECT;
        self::text($pdf, self::money($d['schedule2_not_direct'] ?? null), $a, $b, $t, $u, 'R', 6.5);

        /* ---- Schedule 3 ---- */
        foreach (array_slice((array) ($d['schedule3'] ?? []), 0, count(self::S3_ROWS)) as $i => $row) {
            $row = array_values((array) $row);
            foreach (self::S3_COLS as $c => [$x0, $x1]) {
                $isMoney = $c >= 2;
                $v = $row[$c] ?? '';
                self::text($pdf, $isMoney ? self::money($v) : (string) $v, $x0, $x1,
                    self::S3_ROWS[$i][0], self::S3_ROWS[$i][1], $isMoney ? 'R' : 'C', 6.5);
            }
        }
        self::text($pdf, self::money($d['schedule3_total'] ?? null), self::S3_COLS[3][0], self::S3_COLS[3][1],
            self::S3_TOTAL_ROW[0], self::S3_TOTAL_ROW[1], 'R', 7, 'B');

        /* ---- Schedule 4 ---- */
        foreach (array_slice((array) ($d['schedule4'] ?? []), 0, count(self::S4_ROWS)) as $i => $row) {
            $row = array_values((array) $row);
            foreach (self::S4_COLS as $c => [$x0, $x1]) {
                $isMoney = $c === 4;
                $v = $row[$c] ?? '';
                self::text($pdf, $isMoney ? self::money($v) : (string) $v, $x0, $x1,
                    self::S4_ROWS[$i][0], self::S4_ROWS[$i][1], $isMoney ? 'R' : 'C', 6.5);
            }
        }
        self::text($pdf, self::money($d['schedule4_total'] ?? null), self::S4_COLS[4][0], self::S4_COLS[4][1],
            self::S4_TOTAL_ROW[0], self::S4_TOTAL_ROW[1], 'R', 7, 'B');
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

    private static function grid40(): array
    {
        return self::fromBounds(array_merge([self::GRID_LEFT], self::GRID40_DIVIDERS, [self::GRID_RIGHT]));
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
    private static function cells(Fpdi $pdf, string $text, array $cells, array $row, string $style = ''): void
    {
        if ($text === '') {
            return;
        }
        $pdf->SetFont('Arial', $style, self::DIGIT_PT);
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

    /** Address over the 40-cell line 1 and the 32-cell line 2. */
    private static function addressLines(Fpdi $pdf, string $address, array $grid): void
    {
        $address = self::clean($address, true);
        if ($address === '') {
            return;
        }
        $line1 = $grid;
        $line2 = array_slice($grid, 0, self::ADDR2_CELLS);

        $split = self::wrapTwo($address, count($line1), count($line2));
        if ($split !== null) {
            self::cells($pdf, $split[0], $line1, self::ROW_ADDR1);
            self::cells($pdf, $split[1], $line2, self::ROW_ADDR2);

            return;
        }

        // Too long for the combs: split roughly in half at a space and shrink each half.
        $words = explode(' ', $address);
        $half = (int) ceil(strlen($address) / 2);
        $first = '';
        foreach ($words as $i => $w) {
            if (strlen($first) + strlen($w) > $half && $first !== '') {
                $rest = implode(' ', array_slice($words, $i));
                break;
            }
            $first = trim($first.' '.$w);
            $rest = '';
        }
        self::text($pdf, $first, $line1[0][0], end($line1)[1], self::ROW_ADDR1[0], self::ROW_ADDR1[1], 'L', self::DIGIT_PT, '', 1.0, false);
        self::text($pdf, $rest, $line2[0][0], end($line2)[1], self::ROW_ADDR2[0], self::ROW_ADDR2[1], 'L', self::DIGIT_PT, '', 1.0, false);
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
     * Amount in a 12-peso-digit + 2-centavo comb. Digits only (the template's
     * thick ticks are the thousand separators and the grey cell is the dot).
     * Null / '' prints nothing; 0 prints 0.00.
     */
    private static function amount(Fpdi $pdf, $value, array $pesoB, array $centB, array $row, string $label): void
    {
        $parsed = self::parseAmount($value, $label);
        if ($parsed === null) {
            return;
        }
        [$neg, $pesos, $cents] = $parsed;
        $pesoCells = self::fromBounds($pesoB);
        $n = count($pesoCells);
        if (strlen($pesos) > $n) {
            throw new InvalidArgumentException("{$label}: amount exceeds {$n} peso digits.");
        }

        $start = $n - strlen($pesos);
        $buffer = str_repeat(' ', $start).$pesos;
        if ($neg && $start > 0) {
            $buffer[$start - 1] = self::NEGATIVE_MARK;
        }
        self::cells($pdf, $buffer, $pesoCells, $row);
        self::cells($pdf, $cents, self::fromBounds($centB), $row);
    }

    // ======================================================================
    // VALUE HELPERS
    // ======================================================================

    /** @return array{0: bool, 1: string, 2: string}|null [negative, pesoDigits, 2-digit centavos] */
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

        $fixed = number_format(round($num, 2), 2, '.', '');
        [$pesos, $cents] = explode('.', $fixed);
        $neg = $neg && ((int) $pesos > 0 || (int) $cents > 0);

        return [$neg, $pesos, $cents];
    }

    /** "1,234.50" / "(1,234.50)" for plain-text schedule cells; '' for blank. */
    private static function money($value): string
    {
        $p = self::parseAmount($value, 'schedule amount');
        if ($p === null) {
            return '';
        }
        $text = number_format((float) ($p[1].'.'.$p[2]), 2);

        return $p[0] ? '('.$text.')' : $text;
    }

    private static function digits($value): string
    {
        return preg_replace('/[^0-9]/', '', (string) $value);
    }

    /** MMDDYYYY or any slashed form -> "MM/DD/YYYY"; anything else is returned as given. */
    private static function slashDate($value): string
    {
        $d = self::digits($value);
        if (strlen($d) === 8) {
            return substr($d, 0, 2).'/'.substr($d, 2, 2).'/'.substr($d, 4);
        }

        return trim((string) $value);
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
