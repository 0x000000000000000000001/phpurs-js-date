<?php
declare(strict_types=1);

namespace Data\JSDate;

final class PursJSDate
{
    public float $time;

    public function __construct(float $time)
    {
        $this->time = $time;
    }

    private function toDateTime(): ?\DateTimeImmutable
    {
        if (\is_nan($this->time)) {
            return null;
        }
        $dateTime = \DateTimeImmutable::createFromFormat(
            'U.u',
            \sprintf('%F', $this->time / 1000.0),
            new \DateTimeZone('UTC'),
        );
        return $dateTime === false ? null : $dateTime;
    }

    public function getTime(): float
    {
        return $this->time;
    }

    public function toISOString(): string
    {
        $dateTime = $this->toDateTime();
        if ($dateTime === null) {
            throw new \Exception('Invalid Date');
        }
        return $dateTime->format('Y-m-d\TH:i:s.v\Z');
    }

    public function toUTCString(): string
    {
        $dateTime = $this->toDateTime();
        if ($dateTime === null) {
            throw new \Exception('Invalid Date');
        }
        return $dateTime->format('D, d M Y H:i:s \G\M\T');
    }

    public function toDateString(): string
    {
        $dateTime = $this->toDateTime();
        if ($dateTime === null) {
            return 'Invalid Date';
        }
        return $dateTime->format('D M d Y');
    }

    public function toTimeString(): string
    {
        $dateTime = $this->toDateTime();
        if ($dateTime === null) {
            return 'Invalid Date';
        }
        return $dateTime->format('H:i:s \G\M\TO');
    }

    public function toString(): string
    {
        $dateTime = $this->toDateTime();
        if ($dateTime === null) {
            return 'Invalid Date';
        }
        return $dateTime->format('D M d Y H:i:s \G\M\TO');
    }
}

function now(): PursJSDate
{
    return new PursJSDate(\microtime(true) * 1000.0);
}

function isValid(PursJSDate $date): bool
{
    return !\is_nan($date->getTime());
}

function toInstantImpl(callable $just, mixed $nothing, PursJSDate $date): mixed
{
    $t = $date->getTime();
    if (\is_nan($t)) {
        return $nothing;
    }
    return $just($t);
}

function fromInstant(float $instant): PursJSDate
{
    return new PursJSDate($instant);
}

function jsdate(object $parts): PursJSDate
{
    $year = (float) $parts->year;
    $month = (float) $parts->month;
    $day = (float) $parts->day;
    $hour = (float) $parts->hour;
    $minute = (float) $parts->minute;
    $second = (float) $parts->second;
    $millisecond = (float) $parts->millisecond;
    if (
        \is_nan($year) ||
        \is_nan($month) ||
        \is_nan($day) ||
        \is_nan($hour) ||
        \is_nan($minute) ||
        \is_nan($second) ||
        \is_nan($millisecond)
    ) {
        return new PursJSDate(\NAN);
    }

    $year += \floor($month / 12);
    $monthInt = (int) $month % 12;
    if ($monthInt < 0) {
        $monthInt += 12;
    }
    $yearInt = (int) $year;
    $isLeap = $yearInt % 4 === 0 && ($yearInt % 100 !== 0 || $yearInt % 400 === 0);
    $daysBeforeMonth = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
    $dayOfYear = $daysBeforeMonth[$monthInt] + ($isLeap && $monthInt >= 2 ? 1 : 0) + $day - 1;
    $daysBeforeYear =
        ($year - 1) * 365 +
        \floor(($year - 1) / 4) -
        \floor(($year - 1) / 100) +
        \floor(($year - 1) / 400);
    $daysFrom1970 = $daysBeforeYear - 719162;
    $daysSinceEpoch = $daysFrom1970 + $dayOfYear;
    $millisecondsInDay = (($hour * 60 + $minute) * 60 + $second) * 1000 + $millisecond;

    return new PursJSDate($daysSinceEpoch * 86400000 + $millisecondsInDay);
}

function jsdateLocal(object $parts): PursJSDate
{
    $year = (float) $parts->year;
    $month = (float) $parts->month + 1.0;
    $day = (float) $parts->day;
    $hour = (float) $parts->hour;
    $minute = (float) $parts->minute;
    $second = (float) $parts->second;
    $millisecond = (float) $parts->millisecond;
    if (
        \is_nan($year) ||
        \is_nan($month) ||
        \is_nan($day) ||
        \is_nan($hour) ||
        \is_nan($minute) ||
        \is_nan($second) ||
        \is_nan($millisecond)
    ) {
        return new PursJSDate(\NAN);
    }
    $dateTime = \DateTimeImmutable::createFromFormat(
        'Y-n-j H:i:s.v',
        \sprintf(
            '%04d-%d-%d %02d:%02d:%02d.%03d',
            (int) $year,
            (int) $month,
            (int) $day,
            (int) $hour,
            (int) $minute,
            (int) $second,
            (int) $millisecond,
        ),
    );
    if ($dateTime === false) {
        return new PursJSDate(\NAN);
    }
    return new PursJSDate((float) $dateTime->format('U.u') * 1000.0);
}

function dateMethod(string $method, PursJSDate $date): mixed
{
    return $date->$method();
}

function dateMethodEff(string $method, PursJSDate $date): \Closure
{
    return static fn(): mixed => $date->$method();
}

function parse(string $dateString): PursJSDate
{
    try {
        if (\strlen($dateString) > 10 && $dateString[10] === ':') {
            $dateString[10] = 'T';
        }
        $dateTime = new \DateTimeImmutable($dateString);
        return new PursJSDate((float) $dateTime->format('U.u') * 1000.0);
    } catch (\Exception) {
        return new PursJSDate(\NAN);
    }
}

function fromTime(float $time): PursJSDate
{
    return new PursJSDate($time);
}
