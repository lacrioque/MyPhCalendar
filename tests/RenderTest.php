<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class RenderTest extends TestCase
{
    public function testRendersEveryDayAndHighlightsTodayWithoutChangingTheCalendar(): void
    {
        $calendar = self::calendar('2026-12-24 12:00:00', '2026-12-26 18:00:00');
        $calendar->now = new DateTime('2026-12-25');
        $originalStart = clone $calendar->startDate;
        $originalEnd = clone $calendar->endDate;
        $renderer = new Render();
        $this->expectOutputString('');

        $html = $renderer->render($calendar);
        $document = new DOMDocument();
        $document->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($document);

        self::assertSame(3, $xpath->query('//tbody/tr')->length);
        self::assertSame(1, $xpath->query('//tr[@class="table-primary"]/td/time[@datetime="2026-12-25"]')->length);
        self::assertStringContainsString('Donnerstag', $html);
        self::assertStringContainsString('Heute: 25.12.2026', $html);
        self::assertEquals($originalStart, $calendar->startDate);
        self::assertEquals($originalEnd, $calendar->endDate);
        self::assertSame($html, $renderer->render($calendar));
    }

    public function testEscapesAppointmentHolidayAndCountryText(): void
    {
        $county = '<script>county</script>';
        $holiday = self::holiday('2020-12-25', '<b>Christmas</b>', $county);
        $appointment = self::appointment('2026-12-25 10:00:00', '2026-12-25 11:00:00');
        $appointment->title = '<script>alert("title")</script>';
        $appointment->description = '<img src=x onerror=alert(1)>';
        $calendar = self::calendar('2026-12-25', '2026-12-25', [$appointment], [$holiday], $county);

        $html = (new Render())->render($calendar);

        self::assertStringNotContainsString('<script>', $html);
        self::assertStringNotContainsString('<img', $html);
        self::assertStringContainsString('&lt;script&gt;county&lt;/script&gt;', $html);
        self::assertStringContainsString('&lt;b&gt;Christmas&lt;/b&gt;', $html);
        self::assertStringContainsString('&lt;script&gt;alert(&quot;title&quot;)&lt;/script&gt;', $html);
        self::assertStringContainsString('&lt;img src=x onerror=alert(1)&gt;', $html);
    }

    public function testRendersAnnualHolidaysOncePerOccurrenceForTheSelectedCountry(): void
    {
        $holiday = self::holiday('2020-12-25', 'Christmas');
        $otherCountry = self::holiday('2020-12-25', 'Other country', 'DE-BE');
        $calendar = self::calendar('2026-12-25', '2027-12-25', [], [$holiday, $otherCountry]);

        $html = (new Render())->render($calendar);

        self::assertSame(2, substr_count($html, 'Christmas'));
        self::assertStringNotContainsString('Other country', $html);
        self::assertSame('2020-12-25', $holiday->date->format('Y-m-d'));
    }

    public function testShowsAppointmentsOnOverlappingDaysAndExcludesTheMidnightEndDate(): void
    {
        $overnight = self::appointment('2026-12-24 23:00:00', '2026-12-25 01:00:00', 'Night shift');
        $untilMidnight = self::appointment('2026-12-24 22:00:00', '2026-12-25 00:00:00', 'Late meeting');
        $outsideRange = self::appointment('2026-12-27 10:00:00', '2026-12-27 11:00:00', 'Outside range');
        $calendar = self::calendar('2026-12-24', '2026-12-26', [$overnight, $untilMidnight, $outsideRange]);
        $html = (new Render())->render($calendar);
        $document = new DOMDocument();
        $document->loadHTML($html, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING);
        $xpath = new DOMXPath($document);
        $christmasEve = $xpath->query('//tr[td/time[@datetime="2026-12-24"]]')->item(0)->textContent;
        $christmasDay = $xpath->query('//tr[td/time[@datetime="2026-12-25"]]')->item(0)->textContent;
        $boxingDay = $xpath->query('//tr[td/time[@datetime="2026-12-26"]]')->item(0)->textContent;

        self::assertStringContainsString('Night shift', $christmasEve);
        self::assertStringContainsString('Night shift', $christmasDay);
        self::assertStringNotContainsString('Night shift', $boxingDay);
        self::assertStringContainsString('Late meeting', $christmasEve);
        self::assertStringNotContainsString('Late meeting', $christmasDay);
        self::assertStringNotContainsString('Outside range', $html);
        self::assertStringContainsString('24.12.2026 23:00', $html);
        self::assertStringContainsString('25.12.2026 01:00', $html);
        self::assertStringContainsString('Test description', $html);
    }

    private static function calendar(string $start, string $end, array $appointments = [], array $holidays = [], string $county = 'DE-BY'): Calendar
    {
        return new Calendar($county, $appointments, $holidays, new DateTime($start), new DateTime($end));
    }

    private static function holiday(string $date, string $name, string $county = 'DE-BY'): Holiday
    {
        $holiday = self::createStub(Holiday::class);
        $holiday->name = $name;
        $holiday->county = $county;
        $holiday->date = new DateTime($date);

        return $holiday;
    }

    private static function appointment(string $start, string $end, string $title = 'Test appointment'): Appointment
    {
        $appointment = self::createStub(Appointment::class);
        $appointment->title = $title;
        $appointment->description = 'Test description';
        $appointment->startDateTime = new DateTime($start);
        $appointment->endDateTime = new DateTime($end);

        return $appointment;
    }
}
