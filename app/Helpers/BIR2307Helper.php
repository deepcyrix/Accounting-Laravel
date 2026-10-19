<?php

namespace App\Helpers;

use setasign\Fpdi\Fpdi;

/**
 * BIR Form 2307 (Jan 2018 ENCS) generator.
 *
 * All coordinates below were measured directly from the official template
 * (612 x 936 pt = 215.9 x 330.2 mm "long" bond) using its ruled lines/boxes,
 * not eyeballed. Units are mm (Fpdi default).
 *
 * IMPORTANT ASSUMPTIONS (must match how you build $data):
 *  - period_from / period_to, payor_doi/doe, payee_doi/doe: pass as an
 *    8-character digit-only string "MMDDYYYY" (no slashes). The template
 *    already prints the slashes; feeding "01/15/2024" will push 2 extra
 *    characters through the loop and drift everything after it.
 *  - Each payment table (income / money) supports a MAX of 10 line items,
 *    one per ruled row. The description is rendered on a single line and
 *    truncated with an ellipsis if it does not fit the ruled column.
 *    Data keys for rows 2..10 use the suffix "_2".."_10" for the
 *    quantity/amount fields (1stQtr_2, amount_2, tax_withheld_2, ...) and
 *    the numeric suffix 2..10 for desc/atc (nature_of_payment2, atc2, ...).
 */
class BIR2307Helper
{
    // ---- Part III grid, measured from the ruled lines on the template ----
    // Row TOP y-position for each of the 10 income rows, and the Total row.
    private const INCOME_ROW_TOP = [129.0, 133.9, 138.7, 143.5, 148.4, 153.2, 158.0, 162.8, 167.7, 172.5];
    private const INCOME_TOTAL_TOP = 177.2;

    // Money-payments table starts right after the income Total row.
    private const MONEY_ROW_TOP = [188.8, 193.7, 198.5, 203.3, 208.1, 213.0, 217.8, 222.6, 227.4, 232.3];
    private const MONEY_TOTAL_TOP = 237.1;

    // Column left-edges (with a small left pad already baked in) shared by
    // both tables. Actual ruled boundaries were: desc 6.7-62.6, atc 62.6-77.8,
    // q1 77.8-103.0, q2 103.0-129.2, q3 129.2-154.6, total 154.6-180.2,
    // tax 180.2-210.4.
    private const COL_DESC_X = 7.5;
    private const COL_DESC_W = 54;   // usable width for the description
    private const COL_ATC_X = 63.5;
    private const COL_ATC_W = 13.5;  // ATC cell width (column is 62.6-77.8)

    // Left ruled edge of each numeric column (used as the Cell() origin).
    private const COL_Q1_LEFT = 77.8;
    private const COL_Q2_LEFT = 103.0;
    private const COL_Q3_LEFT = 129.2;
    private const COL_TOTAL_LEFT = 154.6;
    private const COL_TAX_LEFT = 180.2;

    // Right ruled edge of each numeric column. Amounts are right-aligned
    // against (rightEdge - AMOUNT_PAD) using a Cell() of width
    // (rightEdge - leftEdge - AMOUNT_PAD).
    private const COL_Q1_RIGHT = 103.0;
    private const COL_Q2_RIGHT = 129.2;
    private const COL_Q3_RIGHT = 154.6;
    private const COL_TOTAL_RIGHT = 180.2;
    private const COL_TAX_RIGHT = 210.4;

    private const AMOUNT_PAD = 0.6; // gap kept between the amount and the ruled line

    // Max width for the Part I/II address lines: they start at x=12 and must
    // stop before the ZIP digit boxes, which begin at x=191.14 on the
    // template (1.6mm gap). Longer addresses shrink the font size to stay
    // on their single ruled row instead of wrapping back.
    public const ADDR_MAX_W = 177.5;

    // Font size adjustment for long addresses: instead of wrapping,
    // reduce font size down to a minimum to keep it on one line.
    private const ADDR_FONT_MIN = 4.0;      // smallest font size (pt)
    private const ADDR_FONT_BASE = 9.0;     // default font size (pt)

    private const ROW_HEIGHT = 4.83; // measured pitch of the ruled rows

    // Amounts sit on the vertical centre of their ruled cell. Write(0, ...)
    // leaves the glyph band within ~0.1mm of the given y, so this is half
    // the row pitch less the padding already baked into the *_ROW_TOP
    // constants.
    private const ROW_NUM_Y_OFFSET = self::ROW_HEIGHT / 2 - 0.2; // = 2.215

    // Vertical nudge for the description / ATC within their ruled row so the
    // glyph band sits on the same centre line as the amounts.
    private const ROW_TEXT_Y_OFFSET = 0.9;

    // ---- TIN grid (3-3-3-4 digits), same x-grid used by payee and payor ----
    private const TIN_X = [73.10, 77.75, 82.40, 91.32, 95.97, 100.62, 109.43, 114.08, 118.73, 127.59, 132.24, 138.76, 145.28, 151.80];
    private const TIN_W = [4.65, 4.65, 4.65, 4.65, 4.65, 4.65, 4.65, 4.65, 4.65, 6, 6.70, 4.65, 3, .01];
    private const PAYEE_TIN_Y = 49.3;
    private const PAYOR_TIN_Y = 89.9;

    // ---- ZIP grid (4 digits) ----
    private const ZIP_X = [191.14, 195.39, 200.13, 204.79];
    private const PAYEE_ZIP_Y = 68.8;
    private const PAYOR_ZIP_Y = 109.4;

    // ---- Period From/To (8 digits each: MMDDYYYY) ----
    private const PERIOD_FROM_X = [53.44, 57.99, 62.73, 67.59, 72.01, 76.56, 81.29, 86.16];
    private const PERIOD_TO_X = [140.78, 145.33, 150.08, 154.94, 159.37, 163.92, 168.66, 173.53];
    private const PERIOD_Y = 40;

    // ---- Signature block (measured; both blocks share the same x-grid,
    // payee block is the payor block shifted +27.2mm down the page). ----
    private const PAYOR_SIG_NAME_Y = 259.7;
    private const PAYOR_SIG_DESIG_Y = 263.2;
    private const PAYOR_ROW_Y = 273.5;      // acc. no. + date of issue/expiry row
    private const SIG_BLOCK_OFFSET = 27.2;  // payee block = payor block + this

    // The signatory name/designation sit in a full-width ruled cell on the
    // template (ruled lines run x=6.7mm to x=210.6mm); both texts are
    // centred inside it.
    private const SIG_CELL_LEFT = 7.0;
    private const SIG_CELL_W = 203.3;

    private const TAX_ACC_NO_X = 50;

    // Date of Issue: 8 digit slots (MM DD | YYYY)
    private const DOI_X = [111.9, 116.38, 121.11, 125.95, 130.4, 134.88, 139.6, 144.44];
    // Date of Expiry: 8 digit slots (MM DD | YYYY)
    private const DOE_X = [171.9, 176.45, 181.19, 186.05, 190.5, 195.02, 199.76, 204.62];

    /**
     * Payee name for Part I. When the caller passes the vendor's name
     * parts (an individual payee), print them BIR-style as
     * "Lastname, Firstname Middlename"; otherwise the supplier_name
     * (company name) is printed unchanged.
     */
    public static function formatPayeeName(array $data): string
    {
        $companyName = trim((string) ($data['payee_company_name'] ?? ''));
        $lastName = trim((string) ($data['payee_last_name'] ?? ''));

        // A company vendor prints its company name, mirroring Vendor::$entry
        // precedence; only individual payees get the BIR name order.
        if ($companyName !== '' || $lastName === '') {
            return (string) ($data['supplier_name'] ?? '');
        }

        $parts = array_filter([
            trim((string) ($data['payee_first_name'] ?? '')),
            trim((string) ($data['payee_middle_name'] ?? '')),
        ], fn ($part) => $part !== '');

        return $lastName . ', ' . implode(' ', $parts);
    }

    public static function generate($data, $outputFile)
    {
        $pdf = new Fpdi();

        $pdf->setSourceFile(public_path('pdf/templates/BIR_2307.pdf'));
        $template = $pdf->importPage(1);
        $size = $pdf->getTemplateSize($template);

        $pdf->AddPage($size['orientation'], [$size['width'], $size['height']]);
        $pdf->useTemplate($template, 0, 0, $size['width'], $size['height']);

        $pdf->SetFont('Arial', '', 9);

        self::writeDigitString($pdf, $data['period_from'] ?? '', self::PERIOD_FROM_X, self::PERIOD_Y);
        self::writeDigitString($pdf, $data['period_to'] ?? '', self::PERIOD_TO_X, self::PERIOD_Y);

        /* =============== PART I – PAYEE INFO =============== */

        $pdf->SetXY(12, 61);
        $pdf->Write(0, self::formatPayeeName($data));

        self::writeTin($pdf, $data['tin'] ?? '', self::PAYEE_TIN_Y);

        // Payee address: single line, shrink font if needed to fit width.
        $pdf->SetFont('Arial', '', self::ADDR_FONT_BASE);
        self::writeAddressFitted($pdf, 71, (string) ($data['address'] ?? ''));

        self::writeZip($pdf, $data['zip_code'] ?? '', self::PAYEE_ZIP_Y);

        // Foreign address
        $pdf->SetFont('Arial', '', self::ADDR_FONT_BASE);
        self::writeAddressFitted($pdf, 82, (string) ($data['foreign_address'] ?? ''));

        /* =============== PART II – PAYOR INFO =============== */

        $pdf->SetXY(12, 102);
        $pdf->Write(0, $data['payor_name'] ?? '');

        self::writeTin($pdf, $data['payor_tin'] ?? '', self::PAYOR_TIN_Y);
        self::writeBranchCode($pdf, $data['payor_branch_code'] ?? '', self::PAYOR_TIN_Y);

        // Payor address
        $pdf->SetFont('Arial', '', self::ADDR_FONT_BASE);
        self::writeAddressFitted($pdf, 112, (string) ($data['payor_address'] ?? ''));

        self::writeZip($pdf, $data['payor_zip_code'] ?? '', self::PAYOR_ZIP_Y);

        /* =============== PART III – INCOME PAYMENTS (max 10 rows) =============== */

        $incomeRows = self::collectRows($data, [
            'desc' => 'nature_of_payment', 'atc' => 'atc',
            'q1' => '1stQtr', 'q2' => '2ndQtr', 'q3' => '3rdQtr',
            'amt' => 'amount', 'tax' => 'tax_withheld',
        ]);
        self::writePaymentTable($pdf, $incomeRows, self::INCOME_ROW_TOP);

        self::writeRowTotals($pdf, self::INCOME_TOTAL_TOP, [
            $data['total1st'] ?? '', $data['total2nd'] ?? '', $data['total3rd'] ?? '',
            $data['totalAmount'] ?? '', $data['total_tax_withheld'] ?? '',
        ]);

        /* =============== PART III – MONEY PAYMENTS (max 10 rows) =============== */

        $moneyRows = self::collectRows($data, [
            'desc' => 'money_payments', 'atc' => 'money_atc',
            'q1' => 'money_1stQtr', 'q2' => 'money_2ndQtr', 'q3' => 'money_3rdQtr',
            'amt' => 'money_amount', 'tax' => 'money_tax_withheld',
        ]);
        self::writePaymentTable($pdf, $moneyRows, self::MONEY_ROW_TOP);

        self::writeRowTotals($pdf, self::MONEY_TOTAL_TOP, [
            $data['money_total1st'] ?? '', $data['money_total2nd'] ?? '', $data['money_total3rd'] ?? '',
            $data['money_total_amount'] ?? '', $data['total_tax_for_qtr'] ?? '',
        ]);

        /* =============== SIGNATORIES =============== */

        self::writeSignatureBlock($pdf, 0, [
            'name' => $data['payor_signatory_name'] ?? '',
            'designation' => $data['payor_signatory_designation'] ?? '',
            'acc_no' => $data['payor_tax_acc_no'] ?? '',
            'doi' => $data['payor_doi'] ?? '',
            'doe' => $data['payor_doe'] ?? '',
        ]);

        self::writeSignatureBlock($pdf, self::SIG_BLOCK_OFFSET, [
            'name' => $data['payee_signatory_name'] ?? '',
            'designation' => $data['payee_signatory_designation'] ?? '',
            'acc_no' => $data['payee_tax_acc_no'] ?? '',
            'doi' => $data['payee_doi'] ?? '',
            'doe' => $data['payee_doe'] ?? '',
        ]);

        $pdf->Output('F', $outputFile);

        return $outputFile;
    }

    /** Writes a digit-only string one character per fixed x-slot. */
    private static function writeDigitString(Fpdi $pdf, string $value, array $xPositions, float $y): void
    {
        $digits = str_split(preg_replace('/[^0-9]/', '', $value));
        foreach ($xPositions as $i => $x) {
            if (!isset($digits[$i])) break;
            $pdf->SetXY($x, $y);
            $pdf->Write(0, $digits[$i]);
        }
    }

    /** TIN: up to 14 digits across the 3-3-3-4 grid, each cell centered. */
    private static function writeTin(Fpdi $pdf, string $tin, float $y): void
    {
        $digits = str_split(preg_replace('/[^0-9]/', '', $tin));
        $pdf->SetFont('Arial', '', 9);
        foreach (self::TIN_X as $i => $x) {
            if (!isset($digits[$i])) break;
            $pdf->SetXY($x, $y);
            $pdf->Cell(self::TIN_W[$i], 5, $digits[$i], 0, 0, 'C');
        }
    }

    /** ZIP: up to 4 digits. */
    private static function writeZip(Fpdi $pdf, string $zip, float $y): void
    {
        $digits = str_split(preg_replace('/[^0-9]/', '', $zip));
        $pdf->SetFont('Arial', '', 9);
        foreach (self::ZIP_X as $i => $x) {
            if (!isset($digits[$i])) break;
            $pdf->SetXY($x, $y);
            $pdf->Cell(5, 5, $digits[$i], 0, 0, 'C');
        }
    }

    /** Branch code: 5 digits in TIN grid positions 9-13. */
    private static function writeBranchCode(Fpdi $pdf, string $branchCode, float $y): void
    {
        $digits = str_split(preg_replace('/[^0-9]/', '', $branchCode));
        $pdf->SetFont('Arial', '', 9);

        for ($i = 9; $i <= 13; $i++) {
            $digitIndex = $i - 9;
            if (!isset($digits[$digitIndex])) break;
            $pdf->SetXY(self::TIN_X[$i], $y);
            $pdf->Cell(self::TIN_W[$i], 5, $digits[$digitIndex], 0, 0, 'C');
        }
    }

    /**
     * Pulls up to 10 line items out of $data for one of the two payment
     * tables. Each entry occupies a single ruled row.
     *
     * Data key naming (row 1 has no suffix; rows 2..10 use "_2".."_10"
     * for the amount/quarter fields, and "2".."10" for desc/atc):
     *   row 1:  nature_of_payment1, atc1, 1stQtr,   2ndQtr,   3rdQtr,   amount,    tax_withheld
     *   row 2:  nature_of_payment2, atc2, 1stQtr_2, 2ndQtr_2, 3rdQtr_2, amount_2,  tax_withheld_2
     *   ...
     *   row 10: nature_of_payment10, atc10, 1stQtr_10, 2ndQtr_10, 3rdQtr_10, amount_10, tax_withheld_10
     */
    private static function collectRows(array $data, array $keys): array
    {
        $rows = [];
        for ($i = 1; $i <= 10; $i++) {
            $suffix = $i === 1 ? '' : "_{$i}";
            $numSuffix = (string) $i;

            $descKey = $keys['desc'] . $numSuffix;
            $desc = $data[$descKey] ?? '';
            if (empty($desc)) continue;

            $rows[] = [
                'desc' => $desc,
                'atc' => $data[$keys['atc'] . $numSuffix] ?? '',
                'q1' => $data[$keys['q1'] . $suffix] ?? '',
                'q2' => $data[$keys['q2'] . $suffix] ?? '',
                'q3' => $data[$keys['q3'] . $suffix] ?? '',
                'amt' => $data[$keys['amt'] . $suffix] ?? '',
                'tax' => $data[$keys['tax'] . $suffix] ?? '',
            ];
        }
        return $rows;
    }

    /**
     * Writes payment rows. Each payment occupies a single ruled row:
     * description (truncated to fit) + ATC code + 5 right-aligned amounts.
     */
    private static function writePaymentTable(Fpdi $pdf, array $rows, array $rowTops): void
    {
        $maxEntries = count($rowTops);

        foreach (array_slice($rows, 0, $maxEntries) as $i => $row) {
            $rowY = $rowTops[$i];

            // Description: single line, truncated to fit the ruled column,
            // centred horizontally (and vertically, via the cell height)
            // inside the cell — same treatment as the ATC column.
            $pdf->SetFont('Arial', 'B', 7);
            $desc = self::truncateToWidth($pdf, (string) $row['desc'], self::COL_DESC_W);
            $pdf->SetXY(self::COL_DESC_X, $rowY + self::ROW_TEXT_Y_OFFSET);
            $pdf->Cell(self::COL_DESC_W, 2.2, $desc, 0, 0, 'L');

            // ATC
            $pdf->SetFont('Arial', '', 6);
            $pdf->SetXY(self::COL_ATC_X, $rowY + self::ROW_TEXT_Y_OFFSET);
            $pdf->Cell(self::COL_ATC_W, 2.2, (string) $row['atc'], 0, 0, 'C');

            // Amounts
            $pdf->SetFont('Arial', '', 7);
            $textY = $rowY + self::ROW_NUM_Y_OFFSET;

            self::writeAmount($pdf, self::COL_Q1_LEFT,    self::COL_Q1_RIGHT,    $textY, (string) $row['q1']);
            self::writeAmount($pdf, self::COL_Q2_LEFT,    self::COL_Q2_RIGHT,    $textY, (string) $row['q2']);
            self::writeAmount($pdf, self::COL_Q3_LEFT,    self::COL_Q3_RIGHT,    $textY, (string) $row['q3']);
            self::writeAmount($pdf, self::COL_TOTAL_LEFT, self::COL_TOTAL_RIGHT, $textY, (string) $row['amt']);
            self::writeAmount($pdf, self::COL_TAX_LEFT,   self::COL_TAX_RIGHT,   $textY, (string) $row['tax']);
        }
    }

    /** Writes the 5 totals ([q1, q2, q3, amount, tax]) into a table's Total row. */
    private static function writeRowTotals(Fpdi $pdf, float $top, array $totals): void
    {
        $pdf->SetFont('Arial', 'B', 8);
        $y = $top + self::ROW_NUM_Y_OFFSET;

        self::writeAmount($pdf, self::COL_Q1_LEFT,    self::COL_Q1_RIGHT,    $y, (string) ($totals[0] ?? ''));
        self::writeAmount($pdf, self::COL_Q2_LEFT,    self::COL_Q2_RIGHT,    $y, (string) ($totals[1] ?? ''));
        self::writeAmount($pdf, self::COL_Q3_LEFT,    self::COL_Q3_RIGHT,    $y, (string) ($totals[2] ?? ''));
        self::writeAmount($pdf, self::COL_TOTAL_LEFT, self::COL_TOTAL_RIGHT, $y, (string) ($totals[3] ?? ''));
        self::writeAmount($pdf, self::COL_TAX_LEFT,   self::COL_TAX_RIGHT,   $y, (string) ($totals[4] ?? ''));
    }

    /**
     * Right-aligns an amount inside its ruled cell.
     *
     * Uses Cell() with an explicit cell width = (rightEdge - leftEdge - PAD)
     * and the 'R' alignment flag. FPDF does the alignment internally, so it
     * does not depend on GetStringWidth() returning a sane value.
     */
    private static function writeAmount(Fpdi $pdf, float $leftEdge, float $rightEdge, float $y, string $text): void
    {
        $text = trim((string) $text);
        if ($text === '') {
            return;
        }

        $cellWidth = $rightEdge - $leftEdge - self::AMOUNT_PAD;
        if ($cellWidth <= 0) {
            return;
        }

        $pdf->SetXY($leftEdge, $y);
        $pdf->Cell($cellWidth, 0, $text, 0, 0, 'R');
    }

    /**
     * Truncates $text so that, in the currently active font, it fits within
     * $maxWidth mm. Appends an ASCII ellipsis ("...") when truncation is
     * necessary. Font must already be set before calling this.
     *
     * If GetStringWidth() returns a non-positive width for a non-empty
     * string (which happens when the font isn't registered with FPDF —
     * a common FPDI gotcha), we fall back to a conservative character-count
     * estimate so we still avoid visual overflow.
     */
    public static function truncateToWidth(Fpdi $pdf, string $text, float $maxWidth): string
    {
        if ($text === '' || $maxWidth <= 0) {
            return '';
        }

        $width = $pdf->GetStringWidth($text);

        if ($width <= 0) {
            // Font not registered — fall back to a rough character-count cut.
            // At 7pt bold Arial, avg glyph ≈ 2.0mm.
            $maxChars = max(1, (int) floor($maxWidth / 2.0));
            if (strlen($text) <= $maxChars) {
                return $text;
            }
            return rtrim(substr($text, 0, max(1, $maxChars - 3))) . '...';
        }

        if ($width <= $maxWidth) {
            return $text;
        }

        $ellipsis = '...';
        $target = $maxWidth - $pdf->GetStringWidth($ellipsis);
        if ($target <= 0) {
            return $ellipsis;
        }

        $len = strlen($text);
        while ($len > 0 && $pdf->GetStringWidth(substr($text, 0, $len)) > $target) {
            $len--;
        }

        return $len > 0 ? rtrim(substr($text, 0, $len)) . $ellipsis : $ellipsis;
    }

    /**
     * Writes an address at the given baseline Y on a single line.
     * If the address is too wide, reduces font size down to ADDR_FONT_MIN
     * to make it fit within ADDR_MAX_W. No truncation — the font just
     * gets as small as needed (min 6pt).
     */
    private static function writeAddressFitted(Fpdi $pdf, float $baselineY, string $text): void
    {
        if ($text === '') {
            return;
        }

        // Find the largest font size that fits (down to minimum)
        $fontSize = self::ADDR_FONT_BASE;
        $pdf->SetFont('Arial', '', $fontSize);
        $width = $pdf->GetStringWidth($text);

        while ($width > self::ADDR_MAX_W && $fontSize > self::ADDR_FONT_MIN) {
            $fontSize -= 0.5;
            $pdf->SetFont('Arial', '', $fontSize);
            $width = $pdf->GetStringWidth($text);
        }

        // At this point we accept whatever width at minimum font size —
        // no truncation, no ellipsis.
        $pdf->SetXY(12, $baselineY);
        $pdf->Write(0, $text);
    }

    /** One signature block (payor or payee), at a fixed y-offset from the payor block. */
    private static function writeSignatureBlock(Fpdi $pdf, float $yOffset, array $s): void
    {
        // Name and designation are centred inside their full-width ruled
        // cells. Cell() aligns internally, so this does not rely on
        // GetStringWidth() returning a sane value (a common FPDI gotcha).
        $pdf->SetFont('Arial', 'B', 9);
        $pdf->SetXY(self::SIG_CELL_LEFT, self::PAYOR_SIG_NAME_Y + $yOffset);
        $pdf->Cell(self::SIG_CELL_W, 0, (string) $s['name'], 0, 0, 'C');

        $pdf->SetFont('Arial', 'I', 7);
        $pdf->SetXY(self::SIG_CELL_LEFT, self::PAYOR_SIG_DESIG_Y + $yOffset);
        $pdf->Cell(self::SIG_CELL_W, 0, (string) $s['designation'], 0, 0, 'C');

        $rowY = self::PAYOR_ROW_Y + $yOffset;

        $pdf->SetFont('Arial', '', 9);
        $pdf->SetXY(self::TAX_ACC_NO_X, $rowY);
        $pdf->Write(0, (string) $s['acc_no']);

        self::writeDigitString($pdf, (string) $s['doi'], self::DOI_X, $rowY);
        self::writeDigitString($pdf, (string) $s['doe'], self::DOE_X, $rowY);
    }
}
