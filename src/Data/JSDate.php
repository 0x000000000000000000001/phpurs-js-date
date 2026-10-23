<?php

class PursJSDate
{
    public $time;

    public function __construct($time)
    {
        $this->time = (float) $time;
    }

    private function toDateTime()
    {
        if (is_nan($this->time)) {
            return null;
        }
        return \DateTimeImmutable::createFromFormat(
            'U.u',
            sprintf('%F', $this->time / 1000.0),
            new \DateTimeZone('UTC'),
        );
    }

    public function getTime()
    {
        return $this->time;
    }

    public function toISOString()
    {
        $dateTime = $this->toDateTime();
        if (!$dateTime) {
            throw new \Exception('Invalid Date');
        }
        return $dateTime->format('Y-m-d\TH:i:s.v\Z');
    }

    public function toUTCString()
    {
        $dateTime = $this->toDateTime();
        if (!$dateTime) {
            throw new \Exception('Invalid Date');
        }
        return $dateTime->format('D, d M Y H:i:s \G\M\T');
    }

    public function toDateString()
    {
        $dateTime = $this->toDateTime();
        if (!$dateTime) {
            return 'Invalid Date';
        }
        return $dateTime->format('D M d Y');
    }

    public function toTimeString()
    {
        $dateTime = $this->toDateTime();
        if (!$dateTime) {
            return 'Invalid Date';
        }
        return $dateTime->format('H:i:s \G\M\TO');
    }

    public function toString()
    {
        $dateTime = $this->toDateTime();
        if (!$dateTime) {
            return 'Invalid Date';
        }
        return $dateTime->format('D M d Y H:i:s \G\M\TO');
    }
}

$exports['now'] = function () {
    return new PursJSDate(microtime(true) * 1000.0);
};

$exports['isValid'] = function ($date) {
    return !is_nan($date->getTime());
};

$exports['toInstantImpl'] = function ($just, $nothing, $date) {
    $t = $date->getTime();
    if (is_nan($t)) {
        return $nothing;
    }
    return $just($t);
};

$exports['fromInstant'] = function ($instant) {
    return new PursJSDate($instant);
};

$exports['jsdate'] = function ($parts) {
    $year = $parts->year;
    $month = $parts->month;
    $day = $parts->day;
    $hour = $parts->hour;
    $minute = $parts->minute;
    $second = $parts->second;
    $millisecond = $parts->millisecond;
    if (
        is_nan($year) ||
        is_nan($month) ||
        is_nan($day) ||
        is_nan($hour) ||
        is_nan($minute) ||
        is_nan($second) ||
        is_nan($millisecond)
    ) {
        return new PursJSDate(NAN);
    }

    $year += floor($month / 12);
    $month = $month % 12;
    if ($month < 0) {
        $month += 12;
    }
    $isLeap = $year % 4 === 0 && ($year % 100 !== 0 || $year % 400 === 0);
    $daysBeforeMonth = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
    $dayOfYear = $daysBeforeMonth[$month] + ($isLeap && $month >= 2 ? 1 : 0) + $day - 1;
    $daysBeforeYear =
        ($year - 1) * 365 +
        floor(($year - 1) / 4) -
        floor(($year - 1) / 100) +
        floor(($year - 1) / 400);
    $daysFrom1970 = $daysBeforeYear - 719162;
    $daysSinceEpoch = $daysFrom1970 + $dayOfYear;
    $millisecondsInDay = (($hour * 60 + $minute) * 60 + $second) * 1000 + $millisecond;

    return new PursJSDate($daysSinceEpoch * 86400000 + $millisecondsInDay);
};

$exports['jsdateLocal'] = function ($parts) {
    return function () use ($parts) {
        $year = $parts->year;
        $month = $parts->month + 1;
        $day = $parts->day;
        $hour = $parts->hour;
        $minute = $parts->minute;
        $second = $parts->second;
        $millisecond = $parts->millisecond;
        if (
            is_nan($year) ||
            is_nan($month) ||
            is_nan($day) ||
            is_nan($hour) ||
            is_nan($minute) ||
            is_nan($second) ||
            is_nan($millisecond)
        ) {
            return new PursJSDate(NAN);
        }
        $dateTime = \DateTimeImmutable::createFromFormat(
            'Y-n-j H:i:s.v',
            sprintf(
                '%04d-%d-%d %02d:%02d:%02d.%03d',
                $year,
                $month,
                $day,
                $hour,
                $minute,
                $second,
                $millisecond,
            ),
        );
        if (!$dateTime) {
            return new PursJSDate(NAN);
        }
        return new PursJSDate((float) $dateTime->format('U.u') * 1000.0);
    };
};

$exports['dateMethod'] = function ($method, $date) {
    return $date->$method();
};

$exports['dateMethodEff'] = function ($method, $date) {
    return function () use ($method, $date) {
        return $date->$method();
    };
};

$exports['parse'] = function ($dateString) {
    return function () use ($dateString) {
        try {
            if (strlen($dateString) > 10 && $dateString[10] === ':') {
                $dateString[10] = 'T';
            }
            $dateTime = new \DateTimeImmutable($dateString);
            return new PursJSDate((float) $dateTime->format('U.u') * 1000.0);
        } catch (\Exception $e) {
            return new PursJSDate(NAN);
        }
    };
};

$exports['fromTime'] = function ($time) {
    return new PursJSDate($time);
};

return $exports;
