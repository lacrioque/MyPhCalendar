<?php
require_once __DIR__ . '/Appointment.php';
require_once __DIR__ . '/Holiday.php';

/**
 * Represents a calendar with appointments and holidays.
 *
 * @property DateTime $now The current date and time.
 * @property string $county The country of the calendar.
 * @property Appointment[] $appointments The appointments on the calendar.
 * @property Holiday[] $holidays The holidays on the calendar.
 * @property DateTime $startDate The start date of the calendar.
 * @property DateTime $endDate The end date of the calendar.
 */
class Calendar {
    public DateTime $now;
    public string $county;
    public array $appointments;
    public array $holidays;
    public DateTime $startDate;
    public DateTime $endDate;

    /**
     * Constructs a new Calendar instance.
     *
     * @param string $county The country of the calendar.
     * @param Appointment[] $appointments The appointments on the calendar.
     * @param Holiday[] $holidays The holidays on the calendar.
     * @param DateTime|null $startDate The start date of the calendar.
     * @param DateTime|null $endDate The end date of the calendar.
     */
    public function __construct(
    string $county,
    array $appointments,
    array $holidays,
    ?DateTime $startDate = null,
    ?DateTime $endDate = null) {
        $this->now = new DateTime();

        $this->county = $county;
        $this->appointments = $appointments;
        $this->holidays = $holidays;

        if(!$startDate) {
            $startDate = new DateTime();
            $startDate->modify('Monday this week');
        }

        if(!$endDate) {
            $endDate = new DateTime();
            $endDate->modify('Sunday this week');
        }

        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    /**
     * Returns annual holiday matches in date order, including both range bounds.
     */
    public function getHolidaysForRangeAndCountry(): array {
        $holidays = array_filter($this->holidays, function(Holiday $holiday) {
            return $holiday->county === $this->county;
        });

        $holidaysInRange = [];
        $date = (clone $this->startDate)->setTime(0, 0);
        $endDate = (clone $this->endDate)->setTime(0, 0);
        for(; $date <= $endDate; $date->modify('+1 day')) {
            foreach($holidays as $holiday) {
                if($holiday->date->format('m-d') === $date->format('m-d')) {
                    $holidaysInRange[] = $holiday;
                }
            }
        }
        return $holidaysInRange;
    }
}
