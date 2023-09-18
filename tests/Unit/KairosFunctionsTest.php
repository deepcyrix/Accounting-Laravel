<?php

namespace Tests\Unit;

use Carbon\Carbon;
use Tests\TestCase;

class KairosFunctionsTest extends TestCase
{
    // public function testWelcome()
    // {
    //     $morningTime = '09'; // Set the current hour to 9
    //     $afternoonTime = '14'; // Set the current hour to 14
    //     $eveningTime = '20'; // Set the current hour to 20

    //     $this->assertEquals('Good morning', welcome($morningTime));
    //     $this->assertEquals('Good afternoon', welcome($afternoonTime));
    //     $this->assertEquals('Good evening', welcome($eveningTime));
    // }

    // public function testWeekDay()
    // {
    //     $startDate = '2023-05-01'; // Monday
    //     $endDate = '2023-05-07';   // Sunday

    //     $currentDate = $startDate;
    //     $expectedWeekday = 1; // Monday

    //     while ($currentDate <= $endDate) {
    //         $this->assertEquals($expectedWeekday, weekDay($currentDate));

    //         // Move to the next day
    //         $currentDate = date('Y-m-d', strtotime($currentDate . '+1 day'));
    //         $expectedWeekday = ($expectedWeekday % 7) + 1; // Increment the expected weekday cyclically
    //     }
    // }

    // public function testGetQuarterlyRecurrences()
    // {
    //     $startDate = '2023-01-27';
    //     $endDate = '2023-12-12';
    //     $expectedDate = '2023-05-25';
    //     $recurrences = getQuarterlyRecurrences($startDate, $endDate, $expectedDate);
    //     var_dump($recurrences);
    //     assert(count($recurrences) === 3);
    //     assert($recurrences[0] === '2023-05-25');
    //     assert($recurrences[1] === '2023-08-25');
    //     assert($recurrences[2] === '2023-11-25');

    //     $startDate = '2023-01-27';
    //     $endDate = '2023-12-12';
    //     $expectedDate = '2023-05-25';
    //     $recurrences = getQuarterlyRecurrences($startDate, $endDate, $expectedDate);
    //     assert(count($recurrences) === 3);
    //     assert($recurrences[0] === '2023-05-25');
    //     assert($recurrences[1] === '2023-08-25');
    //     assert($recurrences[2] === '2023-11-25');

    //     $startDate = '2022-01-01';
    //     $endDate = '2022-12-31';
    //     $expectedDate = '2022-03-15';
    //     $recurrences = getQuarterlyRecurrences($startDate, $endDate, $expectedDate);
    //     assert(count($recurrences) === 4);
    //     assert($recurrences[0] === '2022-03-15');
    //     assert($recurrences[1] === '2022-06-15');
    //     assert($recurrences[2] === '2022-09-15');
    //     assert($recurrences[3] === '2022-12-15');

    //     $startDate = '2023-04-01';
    //     $endDate = '2024-03-31';
    //     $expectedDate = '2023-12-31';
    //     $recurrences = getQuarterlyRecurrences($startDate, $endDate, $expectedDate);
    //     assert(count($recurrences) === 4);
    //     assert($recurrences[0] === '2023-12-31');
    //     assert($recurrences[1] === '2024-03-31');
    //     assert($recurrences[2] === '2024-06-30');
    //     assert($recurrences[3] === '2024-09-30');

    //     // Test case with no recurrences
    //     $startDate = '2023-01-01';
    //     $endDate = '2023-12-31';
    //     $expectedDate = '2023-02-28';
    //     $recurrences = getQuarterlyRecurrences($startDate, $endDate, $expectedDate);
    //     assert(count($recurrences) === 0);

    //     echo 'All test cases passed successfully!';
    // }

    // public function testGetCycleCount()
    // {
    //     // Test Case 1
    //     $startDate1 = '2023-05-22';
    //     $endDate1 = '2023-05-31';

    //     $this->assertEquals(10, getCycleCount($startDate1, $endDate1, 'daily'));
    //     $this->assertEquals(2, getCycleCount($startDate1, $endDate1, 'weekly'));
    //     $this->assertEquals(1, getCycleCount($startDate1, $endDate1, 'monthly'));
    //     $this->assertEquals(1, getCycleCount($startDate1, $endDate1, 'quarterly'));
    //     $this->assertEquals(1, getCycleCount($startDate1, $endDate1, 'yearly'));

    //     // Test Case 2
    //     $startDate2 = '2023-06-01';
    //     $endDate2 = '2023-06-30';

    //     $this->assertEquals(30, getCycleCount($startDate2, $endDate2, 'daily'));
    //     $this->assertEquals(5, getCycleCount($startDate2, $endDate2, 'weekly'));
    //     $this->assertEquals(1, getCycleCount($startDate2, $endDate2, 'monthly'));
    //     $this->assertEquals(1, getCycleCount($startDate2, $endDate2, 'quarterly'));
    //     $this->assertEquals(1, getCycleCount($startDate2, $endDate2, 'yearly'));

    //     // Test Case 3
    //     $startDate3 = '2023-04-15';
    //     $endDate3 = '2023-07-31';

    //     $this->assertEquals(108, getCycleCount($startDate3, $endDate3, 'daily'));
    //     $this->assertEquals(16, getCycleCount($startDate3, $endDate3, 'weekly'));
    //     $this->assertEquals(4, getCycleCount($startDate3, $endDate3, 'monthly'));
    //     $this->assertEquals(2, getCycleCount($startDate3, $endDate3, 'quarterly'));
    //     $this->assertEquals(1, getCycleCount($startDate3, $endDate3, 'yearly'));
    // }

    // public function testHumanify()
    // {
    //     //Test with Carbon instance
    //     $now = Carbon::now();
    //     $date = $now->subMinutes(5);
    //     $result = humanify($date);
    //     $expected = '5 minutes ago';
    //     $this->assertEquals($expected, $result);

    //     //Test without Carbon instance
    //     $date = '2023-05-22';
    //     $result = humanify($date);
    //     $expected = 'no time details..';
    //     $this->assertEquals($expected, $result);
    // }

    // public function testAesDate()
    // {
    //     $date = '2023-05-22';
    //     // Test for daily period type
    //     $result1 = aesDate($date, 'daily');
    //     $expected1 = 'May 22';
    //     $this->assertEquals($expected1, $result1);

    //     // Test for monthly period type
    //     $result2 = aesDate($date, 'monthly');
    //     $expected2 = 'May 2023';
    //     $this->assertEquals($expected2, $result2);

    //     // Test for quarterly period type
    //     $result3 = aesDate($date, 'quarterly');
    //     $expected3 = 'Q2 2023';
    //     $this->assertEquals($expected3, $result3);

    //     // Test for yearly period type
    //     $result4 = aesDate($date, 'yearly');
    //     $expected4 = '2023';
    //     $this->assertEquals($expected4, $result4);

    //     // Test for invalid period type
    //     $result5 = aesDate($date, 'invalid');
    //     $expected5 = 'May 22';
    //     $this->assertEquals($expected5, $result5);
    // }

    // public function testGetQuarterEndDates()
    // {
    //     $this->assertEquals(['2023-03-31', '2023-06-30', '2023-09-30', '2023-12-31'], getQuarterEndDates(2023));
    //     // Add more assertions for other years
    // }

    // public function testGetQuarter()
    // {
    //     $this->assertEquals(1, getQuarter('2023-01-01'));
    //     $this->assertEquals(2, getQuarter('2023-06-01'));
    //     $this->assertEquals(4, getQuarter('2023-12-31'));
    //     // Add more assertions for other dates
    // }

    // public function testGetYearEndDates()
    // {
    //     $this->assertEquals('2023-12-31', getYearEndDates(2023));
    //     // Add more assertions for other years
    // }

    // public function testIsPastDue()
    // {
    //     // Test for past due date
    //     $this->assertTrue(isPastDue('2023-05-20', date('Y-m-d')));

    //     // Test for current date (not past due)
    //     $this->assertFalse(isPastDue(date('Y-m-d'), date('Y-m-d')));

    //     // Test for future date (not past due)
    //     $this->assertFalse(isPastDue('2024-01-01', date('Y-m-d')));
    // }

    // public function testDaysPastDue()
    // {
    //     // Test for past due date
    //     $this->assertEquals(472, daysPastDue('2022-01-01', '2023-04-18'));

    //     // Test for current date (not past due)
    //     $this->assertEquals(0, daysPastDue(date('Y-m-d'), date('Y-m-d')));

    //     // Test for future date (not past due)
    //     $this->assertEquals(0, daysPastDue('2024-01-01', '2023-05-22'));

    //     // Test for one-day difference
    //     $this->assertEquals(1, daysPastDue('2023-05-21', '2023-05-22'));

    //     // Test for multiple-day difference
    //     $this->assertEquals(10, daysPastDue('2023-05-10', '2023-05-20'));

    //     // Test for same dates
    //     $this->assertEquals(0, daysPastDue('2023-05-22', '2023-05-22'));

    //     // Test for reversed order of dates
    //     $this->assertEquals(0, daysPastDue('2023-05-27', '2023-05-22'));
    // }

    // public function testDaysBefore()
    // {
    //     $currentDate = date('Y-m-d');
    //     $expectedNumDays = 5;
    //     $workingDays = daysBefore($expectedNumDays);

    //     // Check the number of working days
    //     $this->assertCount($expectedNumDays, $workingDays);

    //     // Check if the expected dates are present (excluding weekends)
    //     $expectedDates = [];
    //     $date = $currentDate;
    //     $daysCount = 0;
    //     while ($daysCount < $expectedNumDays) {
    //         $dayOfWeek = date('N', strtotime($date));
    //         if ($dayOfWeek <= 5) { // Check if the day is a weekday (Monday to Friday)
    //             $expectedDates[] = $date;
    //             $daysCount++;
    //         }
    //         $date = date('Y-m-d', strtotime('-1 day', strtotime($date))); // Move to the previous day
    //     }

    //     // Convert dates to string format for accurate comparison
    //     $expectedDates = array_map('strval', $expectedDates);
    //     $workingDays = array_map('strval', $workingDays);

    //     // Check if the expected dates are present (excluding weekends)
    //     foreach ($expectedDates as $date) {
    //         $this->assertContains($date, $workingDays);
    //     }
    // }

    // public function testDaysFromNow()
    // {
    //     $numDays = 5;
    //     $startDate = date('Y-m-d');
    //     $expected = [$startDate];
    //     $date = $startDate;
    //     $daysCount = 0;

    //     while ($daysCount < $numDays - 1) { // subtract 1 to account for starting date
    //         $nextDay = date('Y-m-d', strtotime($date . ' +1 day'));
    //         $dayOfWeek = date('N', strtotime($nextDay)); // Get day of the week (1 = Monday, 7 = Sunday)
    //         if ($dayOfWeek <= 5) { // Check if the day is a weekday (Monday to Friday)
    //             $expected[] = $nextDay;
    //             $daysCount++;
    //         }
    //         $date = $nextDay; // Move to the next day
    //     }

    //     $actual = daysFromNow($numDays);
    //     $this->assertEquals($expected, $actual);
    // }

    // public function testWeeksBefore()
    // {
    //     // Test Case 1: Default number of Fridays (5)
    //     $numFridays = 5;
    //     $expected = [
    //         date('Y-m-d', strtotime('last Friday')),
    //         date('Y-m-d', strtotime('2 weeks ago Friday')),
    //         date('Y-m-d', strtotime('3 weeks ago Friday')),
    //         date('Y-m-d', strtotime('4 weeks ago Friday')),
    //         date('Y-m-d', strtotime('5 weeks ago Friday')),
    //     ];
    //     $actual = $this->weeksBefore($numFridays);
    //     $this->assertEquals($expected, $actual);

    //     // Test Case 2: Custom number of Fridays (3)
    //     $numFridays = 3;
    //     $expected = [
    //         date('Y-m-d', strtotime('last Friday')),
    //         date('Y-m-d', strtotime('2 weeks ago Friday')),
    //         date('Y-m-d', strtotime('3 weeks ago Friday')),
    //     ];
    //     $actual = weeksBefore($numFridays);
    //     $this->assertEquals($expected, $actual);
    // }

    // public function testWeeksFromNow()
    // {
    //     // Test for 5 future Fridays
    //     $expectedResult = [
    //         date('Y-m-d', strtotime('next Friday')),
    //         date('Y-m-d', strtotime('next Friday +1 week')),
    //         date('Y-m-d', strtotime('next Friday +2 weeks')),
    //         date('Y-m-d', strtotime('next Friday +3 weeks')),
    //         date('Y-m-d', strtotime('next Friday +4 weeks')),
    //     ];
    //     $this->assertEquals($expectedResult, weeksFromNow(5));

    //     // Test for 0 future Fridays
    //     $this->assertEquals([date('Y-m-d', strtotime('next Friday'))], weeksFromNow(0));
    // }

    // public function testMonthsBefore()
    // {
    //     // Test case 1: Default value (4 months)
    //     $result = monthsBefore();
    //     // Expected output: Array with the last 4 weekdays of the previous months and the latest weekday of the current month
    //     // Example: ["2023-01-27", "2023-02-24", "2023-03-31", "2023-04-28", "2023-05-22"]
    //     $this->assertEquals(5, count($result));
    //     $this->assertMatchesRegularExpression('/^\d{4}-\d{2}-\d{2}$/', $result[0]);
    //     // Add more assertions for other dates in the array

    //     // Test case 2: Custom number of months (2 months)
    //     $result = monthsBefore(2);
    //     // Expected output: Array with the last 2 weekdays of the previous months and the latest weekday of the current month
    //     // Example: ["2023-03-31", "2023-04-28", "2023-05-22"]
    //     $this->assertEquals(3, count($result));
    //     // Add assertions for the expected dates

    //     // Add more test cases as needed
    // }

    // public function testMonthsFromNow()
    // {
    //     // Test case 1: Default value (5 months)
    //     $result = monthsFromNow();
    //     // Expected output: Array with the latest weekday of the current month and the last 4 weekdays of the next months
    //     // Example: ["2023-05-22", "2023-06-30", "2023-07-28", "2023-08-25", "2023-09-29"]
    //     $this->assertEquals(5, count($result));
    //     // Add assertions for the expected dates

    //     // Test case 2: Custom number of months (3 months)
    //     $result = monthsFromNow(3);
    //     // Expected output: Array with the latest weekday of the current month and the last 3 weekdays of the next months
    //     // Example: ["2023-05-22", "2023-06-30", "2023-07-28", "2023-08-25"]
    //     $this->assertEquals(4, count($result));
    //     // Add assertions for the expected dates

    //     // Add more test cases as needed
    // }

    // public function testQuartersBefore()
    // {
    //     // Test case 1: Default value (4 quarters)
    //     $result = quartersBefore();
    //     // Expected output: Array with the last 4 weekdays of the previous quarters and the latest weekday of the current quarter
    //     // Example: ["2022-12-30", "2023-03-31", "2023-06-30", "2023-09-29", "2023-05-22"]
    //     $this->assertEquals(5, count($result));
    //     // Add assertions for the expected dates

    //     // Test case 2: Custom number of quarters (2 quarters)
    //     $result = quartersBefore(2);
    //     // Expected output: Array with the last 2 weekdays of the previous quarters and the latest weekday of the current quarter
    //     // Example: ["2023-06-30", "2023-09-29", "2023-05-22"]
    //     $this->assertEquals(3, count($result));
    //     // Add assertions for the expected dates

    //     // Add more test cases as needed
    // }

    // public function testQuartersFromNow()
    // {
    //     // Test case 1: Default value (5 quarters)
    //     $result = quartersFromNow();
    //     // Expected output: Array with the latest weekday of the current quarter and the last 4 weekdays of the next quarters
    //     // Example: ["2023-05-22", "2023-08-25", "2023-11-24", "2024-02-23", "2024-05-24"]
    //     $this->assertEquals(5, count($result));
    //     // Add assertions for the expected dates

    //     // Test case 2: Custom number of quarters (3 quarters)
    //     $result = quartersFromNow(3);
    //     // Expected output: Array with the latest weekday of the current quarter and the last 3 weekdays of the next quarters
    //     // Example: ["2023-05-22", "2023-08-25", "2023-11-24", "2024-02-23"]
    //     $this->assertEquals(4, count($result));
    //     // Add assertions for the expected dates

    //     // Add more test cases as needed
    // }

    // public function testYearsBefore()
    // {
    //     // Test case 1: Default value (4 years)
    //     $result = yearsBefore();
    //     // Expected output: Array with the last 4 days of the previous years and the latest day of the current year
    //     // Example: ["2019-12-31", "2020-12-31", "2021-12-31", "2022-12-31", "2023-05-22"]
    //     $this->assertEquals(5, count($result));
    //     // Add assertions for the expected dates

    //     // Test case 2: Custom number of years (2 years)
    //     $result = yearsBefore(2);
    //     // Expected output: Array with the last 2 days of the previous years and the latest day of the current year
    //     // Example: ["2021-12-31", "2022-12-31", "2023-05-22"]
    //     $this->assertEquals(3, count($result));
    //     // Add assertions for the expected dates

    //     // Add more test cases as needed
    // }

    // public function testYearsFromNow()
    // {
    //     // Test case 1: Default value (5 years)
    //     $result = yearsFromNow();
    //     // Expected output: Array with the latest day of the current year and the last 4 days of the next years
    //     // Example: ["2023-05-22", "2024-12-31", "2025-12-31", "2026-12-31", "2027-12-31"]
    //     $this->assertEquals(5, count($result));
    //     // Add assertions for the expected dates

    //     // Test case 2: Custom number of years (3 years)
    //     $result = yearsFromNow(3);
    //     // Expected output: Array with the latest day of the current year and the last 3 days of the next years
    //     // Example: ["2023-05-22", "2024-12-31", "2025-12-31", "2026-12-31"]
    //     $this->assertEquals(4, count($result));
    //     // Add assertions for the expected dates

    //     // Add more test cases as needed
    // }

    // // public function testTraceLogWithGroup()
    // // {
    // //     // Prepare
    // //     $model = $this->getMockBuilder(\App\Models\SalesOrder::class)->getMock();
    // //     $model->method('getTable')->willReturn('sales_orders');
    // //     $log = 'Log message';
    // //     $group = 'inflows';
    // //     $event = 'Event name';

    // //     // Act
    // //     tracelog($model, $log, $group, $event);

    // //     // Assert
    // //     // Add assertions to check if the log was created with the expected properties and values
    // // }

    // // public function testTraceLogWithoutGroup()
    // // {
    // //     // Prepare
    // //     $model = $this->getMockBuilder(ExampleModel::class)->getMock();
    // //     $model->method('getTable')->willReturn('unknown_table');
    // //     $log = 'Log message';

    // //     // Act
    // //     tracelog($model, $log);

    // //     // Assert
    // //     // Add assertions to check if the log was created with the 'others' group and the expected properties and values
    // // }
}
