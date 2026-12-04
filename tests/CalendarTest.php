<?php

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class CalendarTest extends TestCase
{
    public function testConstructorKeepsSuppliedCalendarData(): void
    {
        $appointment = self::appointment();
        $holiday = self::holiday('2026-12-25');
        $startDate = new DateTime('2026-12-01');
        $endDate = new DateTime('2026-12-31');
        $before = new DateTime();

        $calendar = new Calendar('DE-BY', [$appointment], [$holiday], $startDate, $endDate);

        self::assertSame('DE-BY', $calendar->county);
        self::assertSame([$appointment], $calendar->appointments);
        self::assertSame([$holiday], $calendar->holidays);
        self::assertEquals($startDate, $calendar->startDate);
        self::assertEquals($endDate, $calendar->endDate);
        self::assertGreaterThanOrEqual($before, $calendar->now);
        self::assertLessThanOrEqual(new DateTime(), $calendar->now);
    }

    public function testDefaultRangeIsMondayThroughSundayOfTheCurrentWeek(): void
    {
        $calendar = new Calendar('DE-BY', [], []);
        $monday = (clone $calendar->now)->modify('Monday this week');
        $sunday = (clone $calendar->now)->modify('Sunday this week');

        self::assertSame($monday->format('Y-m-d'), $calendar->startDate->format('Y-m-d'));
        self::assertSame($sunday->format('Y-m-d'), $calendar->endDate->format('Y-m-d'));
    }

    public function testStartDateCanBeSpecifiedWithoutAnEndDate(): void
    {
        $startDate = new DateTime('2026-01-01');
        $calendar = new Calendar('DE-BY', [], [], $startDate);
        $sunday = (clone $calendar->now)->modify('Sunday this week');

        self::assertEquals($startDate, $calendar->startDate);
        self::assertSame($sunday->format('Y-m-d'), $calendar->endDate->format('Y-m-d'));
    }

    public function testEndDateCanBeSpecifiedWithoutAStartDate(): void
    {
        $endDate = new DateTime('2030-12-31');
        $calendar = new Calendar('DE-BY', [], [], endDate: $endDate);
        $monday = (clone $calendar->now)->modify('Monday this week');

        self::assertSame($monday->format('Y-m-d'), $calendar->startDate->format('Y-m-d'));
        self::assertEquals($endDate, $calendar->endDate);
    }

    public function testEmptyHolidayListReturnsAnEmptyArray(): void
    {
        $calendar = new Calendar(
            'DE-BY',
            [],
            [],
            new DateTime('2026-12-01'),
            new DateTime('2026-12-31'),
        );

        self::assertSame([], $calendar->getHolidaysForRangeAndCountry());
    }

    #[DataProvider('holidayRangeCases')]
    public function testFiltersHolidaysByDateRangeAndCountry(
        string $startDate,
        string $endDate,
        string $holidayDate,
        string $holidayCounty,
        bool $expectedMatch,
    ): void {
        $holiday = self::holiday($holidayDate, $holidayCounty);
        $calendar = new Calendar(
            'DE-BY',
            [],
            [$holiday],
            new DateTime($startDate),
            new DateTime($endDate),
        );

        self::assertSame(
            $expectedMatch ? [$holiday] : [],
            array_values($calendar->getHolidaysForRangeAndCountry()),
        );
    }

    public static function holidayRangeCases(): array
    {
        return [
            'matching date and country' => ['2026-12-01', '2026-12-31', '2026-12-25', 'DE-BY', true],
            'different country' => ['2026-12-01', '2026-12-31', '2026-12-25', 'DE-BE', false],
            'start date is included' => ['2026-12-10', '2026-12-20', '2026-12-10', 'DE-BY', true],
            'end date is included' => ['2026-12-10', '2026-12-20', '2026-12-20', 'DE-BY', true],
            'earlier day in the same month is excluded' => ['2026-12-10', '2026-12-20', '2026-12-09', 'DE-BY', false],
            'later day in the same month is excluded' => ['2026-12-10', '2026-12-20', '2026-12-21', 'DE-BY', false],
            'holiday recurs regardless of its stored year' => ['2026-12-01', '2026-12-31', '2025-12-25', 'DE-BY', true],
            'middle month of a longer range is included' => ['2026-11-01', '2027-01-31', '2026-12-25', 'DE-BY', true],
            'range crossing a year boundary' => ['2026-12-20', '2027-01-10', '2027-01-01', 'DE-BY', true],
            'holiday recurs across a year boundary' => ['2026-12-20', '2027-01-10', '2026-01-01', 'DE-BY', true],
            'outside a range crossing a year boundary' => ['2026-12-20', '2027-01-10', '2026-01-11', 'DE-BY', false],
            'single-day range' => ['2026-12-25', '2026-12-25', '2026-12-25', 'DE-BY', true],
            'leap day' => ['2028-02-28', '2028-03-01', '2028-02-29', 'DE-BY', true],
            'leap day does not occur in a non-leap year' => ['2027-02-28', '2027-03-01', '2028-02-29', 'DE-BY', false],
            'boundary times still include the whole calendar day' => ['2026-12-25 12:00:00', '2026-12-25 18:00:00', '2026-12-25', 'DE-BY', true],
        ];
    }

    public function testFilteringReturnsHolidaysInDateOrderWithoutChangingTheOriginalList(): void
    {
        $firstMatch = self::holiday('2026-12-26');
        $otherCountry = self::holiday('2026-12-25', 'DE-BE');
        $secondMatch = self::holiday('2026-12-25');
        $outsideRange = self::holiday('2027-01-01');
        $holidays = [$firstMatch, $otherCountry, $secondMatch, $outsideRange];
        $calendar = new Calendar(
            'DE-BY',
            [],
            $holidays,
            new DateTime('2026-12-01'),
            new DateTime('2026-12-31'),
        );

        self::assertSame(
            [$secondMatch, $firstMatch],
            array_values($calendar->getHolidaysForRangeAndCountry()),
        );
        self::assertSame($holidays, $calendar->holidays);
    }

    public function testFilteringDoesNotChangeDatesAndCanBeRepeated(): void
    {
        $holiday = self::holiday('2025-12-25');
        $holidayDate = clone $holiday->date;
        $startDate = new DateTime('2026-12-24 12:00:00');
        $endDate = new DateTime('2026-12-26 18:00:00');
        $originalStartDate = clone $startDate;
        $originalEndDate = clone $endDate;
        $calendar = new Calendar('DE-BY', [], [$holiday], $startDate, $endDate);

        self::assertSame([$holiday], $calendar->getHolidaysForRangeAndCountry());
        self::assertSame([$holiday], $calendar->getHolidaysForRangeAndCountry());
        self::assertEquals($originalStartDate, $calendar->startDate);
        self::assertEquals($originalEndDate, $calendar->endDate);
        self::assertEquals($originalStartDate, $startDate);
        self::assertEquals($originalEndDate, $endDate);
        self::assertEquals($holidayDate, $holiday->date);
    }

    public function testHolidayIsReturnedForEveryYearInTheRange(): void
    {
        $holiday = self::holiday('2020-01-01');
        $calendar = new Calendar(
            'DE-BY',
            [],
            [$holiday],
            new DateTime('2026-12-30'),
            new DateTime('2028-01-02'),
        );

        self::assertSame([$holiday, $holiday], $calendar->getHolidaysForRangeAndCountry());
    }

    private static function appointment(): Appointment
    {
        // Calendar needs the appointment data, not its constructor's database connection.
        $appointment = self::createStub(Appointment::class);
        $appointment->id = 1;
        $appointment->title = 'Test appointment';
        $appointment->description = 'Calendar test fixture';
        $appointment->startDateTime = new DateTime('2026-12-25 10:00:00');
        $appointment->endDateTime = new DateTime('2026-12-25 11:00:00');
        $appointment->calendarId = 1;

        return $appointment;
    }

    private static function holiday(string $date, string $county = 'DE-BY'): Holiday
    {
        // PHPUnit skips the database-backed constructor for these Calendar fixtures.
        $holiday = self::createStub(Holiday::class);
        $holiday->id = 1;
        $holiday->name = 'Test holiday';
        $holiday->county = $county;
        $holiday->date = new DateTime($date);
        $holiday->calendarId = 1;

        return $holiday;
    }
}
