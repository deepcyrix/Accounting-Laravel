<?php

//Description: Helper functions in relation to date and time manipulation
use App\Models\User;
use Carbon\Carbon;
use Spatie\Activitylog\Models\Activity;

/**
 * Parses the provided date string using Carbon library or defaults to the current date if no date is given.
 *
 * @param  string|null  $date  The date string to be parsed (nullable).
 * @return Carbon\Carbon Returns a Carbon instance representing the parsed date.
 */
function dateParse(?string $date = null)
{
    return Carbon::parse($date ?? date('Y-m-d'));
}

/**
 * @param  int|string|null  $currentHour
 * @return string
 */
function greetings($currentHour = null)
{
    if ($currentHour === null) {
        $currentHour = date('H');
    }

    $greetings = [
        'Good Morning',
        'Good Afternoon',
        'Good Evening',
        'Good Night',
    ];

    if ($currentHour >= 4 && $currentHour < 12) {
        $greeting = $greetings[0]; // Morning (4:00 AM to 11:59 AM)
    } elseif ($currentHour >= 12 && $currentHour < 17) {
        $greeting = $greetings[1]; // Afternoon (12:00 PM to 4:59 PM)
    } elseif ($currentHour >= 17 && $currentHour < 20) {
        $greeting = $greetings[2]; // Evening (5:00 PM to 7:59 PM)
    } else {
        $greeting = $greetings[3]; // Night (8:00 PM to 3:59 AM)
    }

    return $greeting;
}

/**
 * @param  string  $date
 * @return string|false
 */
function weekDay($date)
{
    return date('N', strtotime($date));
}

/**
 * @param  string  $date
 * @return string|false
 */
function displayDate($date, ?string $fallback = null)
{
    if ($date) {
        date('M d, Y', strtotime($date));
    } else {
        return $fallback ? $fallback : 'No data..';
    }

    return date('N', strtotime($date));
}

/**
 * @param  string  $dateString
 * @return bool
 */
function ymdDateFormat($dateString)
{
    $format = 'Y-m-d';
    $date = Carbon::createFromFormat($format, $dateString);

    return $date && $date->format($format) === $dateString;
}

/**
 * @param  string  $string
 * @return string[]
 */
function getRangePeriod($string)
{
    $dateParts = explode(' - ', $string);
    if (count($dateParts) == 2) {
        $startDate = trim($dateParts[0]);
        $endDate = trim($dateParts[1]);
        $dateParts = [date('Y-m-d', strtotime($startDate)), date('Y-m-d', strtotime($endDate))];
    } else {
        $dateParts = [date('Y-m-d'), date('Y-m-d')];
    }

    return $dateParts;
}

/**
 * @param  string  $start
 * @param  string  $end
 * @param  string  $dayOfWeek
 * @return int
 */
function countDayInPeriod($start, $end, $dayOfWeek)
{
    $startDate = new DateTime($start);
    $endDate = new DateTime($end);

    $interval = new DateInterval('P1D'); // 1 day interval
    $period = new DatePeriod($startDate, $interval, $endDate->modify('+1 day'));

    $count = 0;
    foreach ($period as $date) {
        if ($date->format('N') == $dayOfWeek) { // N represents day of the week (1 - Monday, 7 - Sunday)
            $count++;
        }
    }

    return $count;
}

/**
 * @param  string  $startDate
 * @param  string  $endDate
 * @param  string  $expectedDate
 * @return string[]
 */
function getQuarterlyRecurrences($startDate, $endDate, $expectedDate)
{
    $recurrences = [];
    $currentDate = Carbon::parse($expectedDate);
    $endDate = Carbon::parse($endDate);

    if ($currentDate->between($startDate, $endDate)) {
        $recurrences[] = $currentDate->toDateString();
    }

    while ($currentDate->addMonths(3)->lte($endDate)) {
        $recurrences[] = $currentDate->toDateString();
    }

    return $recurrences;
}

/**
 * @param  string  $startDate
 * @param  string  $endDate
 * @param  string  $cycleType
 * @return int
 */
function getCycleCount($startDate, $endDate, $cycleType)
{
    $start = Carbon::createFromFormat('Y-m-d', $startDate);
    $end = Carbon::createFromFormat('Y-m-d', $endDate)->endOfDay();

    switch ($cycleType) {
        case 'daily':
            return $end->diffInDays($start) + 1;
        case 'weekly':
            return $start->diffInWeeks($end, false) + 1;
        case 'monthly':
            $monthDiff = $start->diffInMonths($end);

            return $monthDiff >= 0 ? ($monthDiff + 1) : 0;
        case 'quarterly':
            return $start->quarter <= $end->quarter ? ($end->quarter - $start->quarter + 1) : 0;
        case 'yearly':
            return $start->isSameYear($end) ? 1 : 0;
        default:
            return 0;
    }
}

/**
 * @param  string  $quarter
 * @return int[]
 */
function getValidMonthsForQuarter($quarter)
{
    $validMonths = [];
    switch ($quarter) {
        case 1:
            $validMonths = [1, 2, 3];
            break;
        case 2:
            $validMonths = [4, 5, 6];
            break;
        case 3:
            $validMonths = [7, 8, 9];
            break;
        case 4:
            $validMonths = [10, 11, 12];
            break;
    }

    return $validMonths;
}

/**
 * @param  int|string  $monthNumber
 * @return string
 */
function getMonthName($monthNumber)
{
    if ($monthNumber < 1 || $monthNumber > 12) {
        return false;
    }

    return date('M', mktime(0, 0, 0, $monthNumber, 1));
}

/**
 * @param  \Carbon\Carbon|mixed  $monthNumber
 * @return string
 */
function humanify($date)
{
    if ($date instanceof Carbon) {
        return $date->diffForHumans();
    } else {
        return 'no time details..';
    }
}

/**
 * @param  string  $date
 * @param  string  $periodType
 * @return string
 */
function aesDate($date, $periodType = 'daily')
{
    switch ($periodType) {
        case 'Monthly':
            return date('M Y', strtotime($date));
            break;
        case 'Quarterly':
            return 'Q'.getQuarter($date).' '.date('Y', strtotime($date));
            break;
        case 'Annually':
            return date('Y', strtotime($date));
            break;
        default:
            return date('M d', strtotime($date));
            break;
    }
}

/**
 * @param  string|int  $year
 * @return string
 */
function getQuarterEndDates($year)
{
    $end_dates = [];
    for ($quarter = 1; $quarter <= 4; $quarter++) {
        $month = ($quarter - 1) * 3 + 3;
        $end_dates[] = date('Y-m-d', mktime(0, 0, 0, $month + 1, 0, $year));
    }

    return $end_dates;
}

/**
 * @param  string  $date
 * @return int
 */
function getQuarter($date)
{
    $month = date('n', strtotime($date));

    return ceil($month / 3);
}

/**
 * @param  string  $year
 * @return string
 */
function getYearEndDates($year)
{
    return date('Y-m-d', strtotime("$year-12-31"));
}

function isPastDue($due, $date)
{
    return daysPastDue($due, $date) > 0 ? true : false;
}

/**
 * @param  string  $due
 * @param  string  $date
 * @return int|float
 */
function daysPastDue($due, $date)
{
    // usage:
    // $date1 = '2022-01-01';
    // $date2 = '2023-04-18';
    // $daysPastDue = calculateDaysPastDue($date1, $date2);
    // echo "The second date is $daysPastDue days past due.";

    $timestamp1 = strtotime($due);
    $timestamp2 = strtotime($date);

    // Calculate the difference in seconds between the two dates
    $differenceInSeconds = $timestamp2 - $timestamp1;

    // Calculate the number of days past due
    $daysPastDue = floor($differenceInSeconds / (60 * 60 * 24));

    // If the second date is not greater than the first, return 0
    if ($daysPastDue <= 0) {
        return 0;
    }

    return $daysPastDue;
}

/**
 * @param  int  $numDays
 * @param  string|null  $date
 * @return int[]
 */
function daysBefore($numDays = 5, $date = null)
{
    if ($date === null) {
        $date = date('Y-m-d');
    }

    $workingDays = [];
    $workingDays[] = $date;
    $daysCount = 0;
    while ($daysCount < $numDays - 1) { // subtract 1 to account for starting date
        $nextDay = date('Y-m-d', strtotime($date.' -1 day'));
        $dayOfWeek = date('N', strtotime($nextDay)); // Get day of the week (1 = Monday, 7 = Sunday)
        if ($dayOfWeek <= 7) { // Check if the day is a weekday (Monday to Friday)
            $workingDays[] = $nextDay;
            $daysCount++;
        }
        $date = $nextDay; // Move to the next day
    }

    return $workingDays;
}

/**
 * @param  int  $numDays
 * @param  string|null  $date
 * @return int[]
 */
function daysFromNow($numDays = 5, $date = null)
{
    if ($date === null) {
        $date = date('Y-m-d');
    }

    $workingDays = [];
    $workingDays[] = $date;
    $daysCount = 0;
    while ($daysCount < $numDays - 1) { // subtract 1 to account for starting date
        $nextDay = date('Y-m-d', strtotime($date.' +1 day'));
        $dayOfWeek = date('N', strtotime($nextDay)); // Get day of the week (1 = Monday, 7 = Sunday)
        if ($dayOfWeek <= 7) { // Check if the day is a weekday (Monday to Friday)
            $workingDays[] = $nextDay;
            $daysCount++;
        }
        $date = $nextDay; // Move to the next day
    }

    return $workingDays;
}

/**
 * @param  int  $numFridays
 * @param  string|null  $date
 * @return array
 */
function weeksBefore($numFridays = 5, $date = null)
{
    if ($date === null) {
        $date = date('Y-m-d');
    }

    $fridays = [];
    //$date = date('Y-m-d');
    $dayOfWeek = date('N', strtotime($date)); // Get day of the week (1 = Monday, 7 = Sunday)

    // Get this week's Friday
    $nextFriday = date('Y-m-d', strtotime($date));
    if ($dayOfWeek != 5) {
        $nextFriday = date('Y-m-d', strtotime('next Friday', strtotime($date)));
    }
    $fridays[] = $nextFriday;

    // Get previous Fridays
    while (count($fridays) < $numFridays) {
        $previousFriday = date('Y-m-d', strtotime('last Friday', strtotime($date)));
        $fridays[] = $previousFriday;
        $date = $previousFriday;
    }

    return array_reverse($fridays);
}

/**
 * @param  int  $numFridays
 * @param  string|null  $date
 * @return array
 */
function weeksFromNow($numFridays = 5, $date = null)
{
    if ($date === null) {
        $date = date('Y-m-d');
    }

    $fridays = [];
    //$date = date('Y-m-d');
    $dayOfWeek = date('N', strtotime($date)); // Get day of the week (1 = Monday, 7 = Sunday)
    $nextFriday = date('Y-m-d', strtotime($date));
    if ($dayOfWeek != 5) {
        $nextFriday = date('Y-m-d', strtotime('next Friday', strtotime($date)));
    }
    $daysCount = 0;
    while ($daysCount < $numFridays) {
        $fridays[] = $nextFriday;
        $daysCount++;
        $nextFriday = date('Y-m-d', strtotime($nextFriday.' +7 day')); // Move to the next Friday
    }

    return $fridays;
}

/**
 * @param  int  $numMonths
 * @param  string|null  $date
 * @return array
 */
function monthsBefore($numMonths = 4, $date = null)
{
    if ($date === null) {
        $date = date('Y-m-d');
    }

    // Get current month's latest weekday that is not greater than today
    $latestWeekday = date('Y-m-d');
    if (date('N', strtotime($latestWeekday)) >= 6) { // If today is weekend, get last friday
        $latestWeekday = date('Y-m-d', strtotime('last friday', strtotime($latestWeekday)));
    }

    // Get last four months' last weekday
    $dates = [];
    for ($i = 0; $i <= $numMonths; $i++) {
        $date = new DateTimeImmutable("last day of -$i month");
        while ($date->format('N') >= 6) {
            $date = $date->modify('-1 day');
        }
        $dates[] = $date->format('Y-m-d');
    }

    // Replace the first date with the latest weekday
    $dates[0] = $latestWeekday;

    // Reverse the array to have the dates in ascending order
    $dates = array_reverse($dates);

    return $dates;
}

/**
 * @param  int  $numMonths
 * @param  string|null  $date
 * @return array
 */
function monthsFromNow($numMonths = 5, $date = null)
{
    if ($date === null) {
        $date = date('Y-m-d');
    }

    // Get the first weekday of the current month
    $firstWeekday = date('Y-m-01');
    if (date('N', strtotime($firstWeekday)) >= 6) { // If the 1st day is a weekend, get the following Monday
        $firstWeekday = date('Y-m-d', strtotime('next monday', strtotime($firstWeekday)));
    }

    // Get the last weekday of each of the next four months
    $dates = [];
    for ($i = 0; $i < $numMonths; $i++) {
        $date = new DateTimeImmutable("last day of +$i month");
        while ($date->format('N') >= 6) {
            $date = $date->modify('-1 day');
        }
        $dates[] = $date->format('Y-m-d');
    }

    // Replace the first date with the latest weekday
    //$dates[0] = $firstWeekday;

    return $dates;
}

/**
 * @param  int  $numQuarters
 * @param  string|null  $date
 * @return array
 */
function quartersBefore($numQuarters = 4, $date = null)
{
    if ($date === null) {
        $date = date('Y-m-d');
    }

    // Get current quarter's latest weekday that is not greater than today
    $latestWeekday = date('Y-m-d');
    if (date('N', strtotime($latestWeekday)) >= 6) { // If today is weekend, get last friday
        $latestWeekday = date('Y-m-d', strtotime('last friday', strtotime($latestWeekday)));
    }
    $latestQuarter = ceil(date('n') / 3); // Get the current quarter
    $latestYear = date('Y'); // Get the current year

    // Get last four quarters' last weekday
    $dates = [];
    for ($i = 0; $i <= $numQuarters; $i++) {
        $quarter = $latestQuarter - $i;
        $year = $latestYear;
        if ($quarter <= 0) {
            $quarter += 4;
            $year -= 1;
        }
        $date = new DateTimeImmutable("$year-".($quarter * 3).'-01 last day of');
        while ($date->format('N') >= 6) {
            $date = $date->modify('-1 day');
        }
        $dates[] = $date->format('Y-m-d');
    }

    // Replace the first date with the latest weekday
    $dates[0] = $latestWeekday;

    // Reverse the array to have the dates in ascending order
    $dates = array_reverse($dates);

    return $dates;
}

/**
 * @param  int  $numQuarters
 * @param  string|null  $date
 * @return array
 */
function quartersFromNow($numQuarters = 5, $date = null)
{
    if ($date === null) {
        $date = date('Y-m-d');
    }

    // Get current quarter's latest weekday that is not greater than the given date
    $latestWeekday = $date;
    if (date('N', strtotime($latestWeekday)) >= 6) { // If given date is a weekend, get the next monday
        $latestWeekday = date('Y-m-d', strtotime('next monday', strtotime($latestWeekday)));
    }
    $latestQuarter = ceil(date('n', strtotime($latestWeekday)) / 3); // Get the current quarter
    $latestYear = date('Y', strtotime($latestWeekday)); // Get the current year

    // Get next four quarters' last weekday
    $dates = [];
    for ($i = 0; $i < $numQuarters; $i++) {
        $quarter = $latestQuarter + $i;
        $year = $latestYear;
        if ($quarter > 4) {
            $quarter -= 4;
            $year += 1;
        }
        $date = new DateTimeImmutable("$year-".($quarter * 3).'-01 last day of');
        while ($date->format('N') >= 6) {
            $date = $date->modify('-1 day');
        }
        $dates[] = $date->format('Y-m-d');
    }

    // Replace the last date with the latest weekday
    //$dates[$numQuarters - 1] = $latestWeekday;

    return $dates;
}

/**
 * @param  int  $numYears
 * @param  string|null  $date
 * @return array
 */
function yearsBefore($numYears = 4, $date = null)
{
    if ($date === null) {
        $date = date('Y-m-d');
    }

    // Get current year's latest day that is not greater than today
    $latestDay = date('Y-m-d');
    if (date('N', strtotime($latestDay)) >= 6) { // If today is weekend, get last friday
        $latestDay = date('Y-m-d', strtotime('last friday', strtotime($latestDay)));
    }

    // Get last four years' last day
    $dates = [];
    for ($i = 0; $i < $numYears; $i++) {
        $date = new DateTimeImmutable("-$i year December 31st");
        while ($date->format('N') >= 6) {
            $date = $date->modify('-1 day');
        }
        $dates[] = $date->format('Y-m-d');
    }

    // Replace the first date with the latest day
    $dates[0] = $latestDay;

    // Reverse the array to have the dates in ascending order
    $dates = array_reverse($dates);

    return $dates;
}

/**
 * @param  int  $numYears
 * @param  string|null  $date
 * @return array
 */
function yearsFromNow($numYears = 5, $date = null)
{
    if ($date === null) {
        $date = date('Y-m-d');
    }

    // Get current year's latest day that is not greater than the given date
    $latestDay = $date;
    if (date('N', strtotime($latestDay)) >= 6) { // If given date is a weekend, set to last day of the year
        $latestDay = date('Y-12-31', strtotime($latestDay));
    }
    $latestYear = date('Y', strtotime($latestDay)); // Get the current year

    // Get next four years' last day
    $dates = [];
    for ($i = 0; $i < $numYears; $i++) {
        $year = $latestYear + $i;
        $date = new DateTimeImmutable("$year-12-31");
        while ($date->format('N') >= 6) {
            $date = $date->modify('-1 day');
        }
        $dates[] = $date->format('Y-m-d');
    }

    // Replace the last date with the latest day
    //$dates[0] = $latestDay;

    return $dates;
}

function generateDateRange($startDate, $endDate)
{
    $start = new DateTimeImmutable($startDate);
    $end = new DateTimeImmutable($endDate);
    $dateRange = [];

    while ($start <= $end) {
        $dateRange[] = $start->format('Y-m-d');
        $start = $start->modify('+1 day');
    }

    return $dateRange;
}

function getValidDailyFromRange($startDate, $endDate)
{
    $validDays = [];
    $startDate = Carbon::parse($startDate)->startOfDay(); // Start from the beginning of the week
    $endDate = Carbon::parse($endDate)->endOfDay();

    while ($startDate->lte($endDate)) {
        $validDays[] = [
            'start_date' => $startDate->copy()->toDateString(),
            'end_date' => $startDate->copy()->endOfDay()->toDateString(), // End of the week (Friday)
        ];
        $startDate->addDay(); // Move to the next day
    }

    return $validDays;
}

function getValidWeeksFromRange($startDate, $endDate)
{
    $validWeeks = [];
    $startDate = Carbon::parse($startDate)->startOfWeek(); // Start from the beginning of the week
    $endDate = Carbon::parse($endDate);

    while ($startDate->lte($endDate)) {
        $validWeeks[] = [
            'start_date' => $startDate->copy()->toDateString(),
            'end_date' => $startDate->copy()->addDays(6)->toDateString(),
        ];
        
        // Move to the next week
        $startDate->addWeek();
    }

    // Start on Saturday
    // while ($startDate->lte($endDate)) {
    //     if ($startDate->dayOfWeek === Carbon::SATURDAY) {
    //         $validWeeks[] = [
    //             'start_date' => $startDate->copy()->toDateString(),
    //             'end_date' => $startDate->copy()->addDays(6)->toDateString(), // End of the week (Friday)
    //         ];
    //     }
    //     $startDate->addDay(); // Move to the next day
    // }

    return $validWeeks;
}

function getValidMonthsFromRange($startDate, $endDate)
{
    $validMonths = [];
    $startDate = Carbon::parse($startDate)->startOfMonth();
    $endDate = Carbon::parse($endDate)->endOfMonth();

    while ($startDate->lte($endDate)) {
        $validMonths[] = [
            'start_date' => $startDate->copy()->toDateString(),
            'end_date' => $startDate->copy()->endOfMonth()->toDateString(),
        ];
        $startDate->addMonth(); // Move to the next month
    }

    return $validMonths;
}

function getValidQuartersFromRange($startDate, $endDate)
{
    $validQuarters = [];
    $startDate = Carbon::parse($startDate)->startOfQuarter(); // Start from the beginning of the quarter
    $endDate = Carbon::parse($endDate)->endOfQuarter(); // End at the end of the quarter

    while ($startDate->lte($endDate)) {
        $validQuarters[] = [
            'start_date' => $startDate->copy()->toDateString(),
            'end_date' => $startDate->copy()->endOfQuarter()->toDateString(), // End of the quarter
        ];
        $startDate->addQuarter(); // Move to the next quarter
    }

    return $validQuarters;
}

function getValidYearsFromRange($startDate, $endDate)
{
    $validPeriods = [];
    $startDate = Carbon::parse($startDate)->startOfYear(); // Start from the beginning of the year
    $endDate = Carbon::parse($endDate)->endOfYear(); // End at the end of the year

    while ($startDate->lte($endDate)) {
        $validPeriods[] = [
            'start_date' => $startDate->copy()->toDateString(),
            'end_date' => $startDate->copy()->endOfYear()->toDateString(), // End of the year
        ];
        $startDate->addYear(); // Move to the next year
    }

    return $validPeriods;
}

/**
 * @param  \Illuminate\Database\Eloquent\Model|mixed  $model
 * @param  string  $log  (format: 'start with verb past tense')
 * @param  bool|false  $approval
 * @param  mixed|null  $event
 * @return array
 */
function tracelog($model, $log, $approval = 0, $event = null)
{
    $inflows = ['sales_orders', 'invoices', 'acknowledgement_receipts', 'other_inflows'];
    $outflows = ['cash_advances', 'project_cash_advances', 'payment_requests', 'cash_vouchers', 'petty_cash_vouchers', 'check_vouchers', 'telex_vouchers', 'budget_allocations'];
    $funds = ['custodians', 'fund_accounts', 'fund_balances', 'fund_transactions'];
    $banks = ['bank_accounts', 'bank_balances', 'bank_statements', 'bank_transactions'];
    $databases = ['projects', 'vendors', 'customers'];
    $user = auser();
    $userId = $user?->id ?? null;
    $orgId = $user?->active_organization_id ?? null;

    $table = $model->getTable();
    $group = 'others';
    $groups = [
        'inflows' => $inflows,
        'outflows' => $outflows,
        'funds' => $funds,
        'banks' => $banks,
        'databases' => $databases,
    ];
    foreach ($groups as $groupName => $tables) {
        if (in_array($table, $tables)) {
            $group = $groupName;
            break;
        }
    }

    $approvalId = null;
    if ($approval) {
        if ($user) {
            $prefix = substr($user->first_name, 0, 1).
                substr($user->last_name, 0, 3).
                str_pad($user->id, 3, '0', STR_PAD_LEFT);
            $count = approvalCount($user->id);
            $approvalId = strtoupper($prefix).'-'.str_pad($count, 4, '0', STR_PAD_LEFT);
        }
    }

    $activity = activity()
        ->performedOn($model)
        ->useLog($model->getTable())
        ->causedBy($userId)
        ->withProperties([
            'organization_id' => $orgId,
            'group' => $group,
            'approval_id' => $approvalId,
        ])
        ->log($log);

    if ($event) {
        $activity->event($event);
    }
}

function approvalCount($userId)
{
    $activitiesCnt = Activity::where('causer_type', User::class)
        ->where('causer_id', $userId)
        ->whereNotNull('properties->approval_id')
        ->count() + 1;

    return max($activitiesCnt, 1);
}

function generateShortUUID($length = 5) {
    $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

