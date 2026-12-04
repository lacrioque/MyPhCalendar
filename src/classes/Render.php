<?php

require_once __DIR__ . '/Calendar.php';

class Render {
    private const WEEKDAYS = ['Montag', 'Dienstag', 'Mittwoch', 'Donnerstag', 'Freitag', 'Samstag', 'Sonntag'];

    /**
     * Returns a Bootstrap HTML fragment for the calendar's selected date range.
     */
    public function render(Calendar $calendar): string {
        $date = (clone $calendar->startDate)->setTime(0, 0);
        $endDate = (clone $calendar->endDate)->setTime(0, 0);
        $holidaysByDay = [];

        foreach ($calendar->getHolidaysForRangeAndCountry() as $holiday) {
            // An annual holiday can occur more than once in a longer date range.
            $holidaysByDay[$holiday->date->format('m-d')][spl_object_id($holiday)] = $holiday;
        }

        ob_start();
        ?>
        <section aria-label="Kalender">
            <h1 class="h3">Kalender</h1>
            <p>Heute: <?= $calendar->now->format('d.m.Y') ?></p>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <caption>
                        <?= $calendar->startDate->format('d.m.Y') ?> – <?= $calendar->endDate->format('d.m.Y') ?>
                        · <?= $this->escape($calendar->county) ?>
                    </caption>
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Wochentag</th>
                            <th scope="col">Datum</th>
                            <th scope="col">Feiertage</th>
                            <th scope="col">Termine</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php for (; $date <= $endDate; $date->modify('+1 day')): ?>
                            <?php
                            $isToday = $date->format('Y-m-d') === $calendar->now->format('Y-m-d');
                            $holidays = $holidaysByDay[$date->format('m-d')] ?? [];
                            $nextDay = (clone $date)->modify('+1 day');
                            $appointments = array_filter($calendar->appointments, static function(Appointment $appointment) use ($date, $nextDay) {
                                return $appointment->startDateTime < $nextDay && $appointment->endDateTime > $date;
                            });
                            ?>
                            <tr<?= $isToday ? ' class="table-primary"' : '' ?>>
                                <th scope="row"><?= self::WEEKDAYS[(int) $date->format('N') - 1] ?></th>
                                <td>
                                    <time datetime="<?= $date->format('Y-m-d') ?>"><?= $date->format('d.m.Y') ?></time>
                                    <?php if ($isToday): ?><span class="badge text-bg-primary">Heute</span><?php endif; ?>
                                </td>
                                <td>
                                    <?php foreach ($holidays as $holiday): ?>
                                        <span class="badge text-bg-danger"><?= $this->escape($holiday->name) ?></span>
                                    <?php endforeach; ?>
                                    <?php if (!$holidays): ?>—<?php endif; ?>
                                </td>
                                <td>
                                    <?php foreach ($appointments as $appointment): ?>
                                        <div class="mb-2">
                                            <strong><?= $this->escape($appointment->title) ?></strong>
                                            <small class="d-block text-body-secondary">
                                                <?= $appointment->startDateTime->format('d.m.Y H:i') ?> – <?= $appointment->endDateTime->format('d.m.Y H:i') ?>
                                            </small>
                                            <div><?= nl2br($this->escape($appointment->description)) ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                    <?php if (!$appointments): ?>—<?php endif; ?>
                                </td>
                            </tr>
                        <?php endfor; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    private function escape(string $value): string {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
