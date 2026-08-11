<?php

class PursJSDate {
    public $time;

    public function __construct($time) {
        $this->time = (float)$time;
    }

    private function getDT() {
        if (is_nan($this->time)) return null;
        $seconds = floor($this->time / 1000);
        $millis = $this->time - ($seconds * 1000);
        return \DateTimeImmutable::createFromFormat('U.u', sprintf('%F', $this->time / 1000.0), new \DateTimeZone('UTC'));
    }

    public function getTime() {
        return $this->time;
    }

    public function toISOString() {
        $dt = $this->getDT();
        if (!$dt) throw new \Exception("Invalid Date");
        return $dt->format('Y-m-d\TH:i:s.v\Z');
    }

    public function toUTCString() {
        $dt = $this->getDT();
        if (!$dt) throw new \Exception("Invalid Date");
        return $dt->format('D, d M Y H:i:s \G\M\T');
    }

    public function toDateString() {
        $dt = $this->getDT();
        if (!$dt) return "Invalid Date";
        return $dt->format('D M d Y');
    }

    public function toTimeString() {
        $dt = $this->getDT();
        if (!$dt) return "Invalid Date";
        return $dt->format('H:i:s \G\M\TO');
    }

    public function toString() {
        $dt = $this->getDT();
        if (!$dt) return "Invalid Date";
        return $dt->format('D M d Y H:i:s \G\M\TO');
    }
}

$exports['now'] = function() {
    return new PursJSDate(microtime(true) * 1000.0);
};

$exports['isValid'] = function($date) {
    return !is_nan($date->getTime());
};

$exports['toInstantImpl'] = function($just, $nothing, $date) {
    $t = $date->getTime();
    if (is_nan($t)) return $nothing;
    return $just($t);
};

$exports['fromInstant'] = function($instant) {
    return new PursJSDate($instant);
};

$exports['jsdate'] = function($parts) {
    $y = $parts->year;
    $m = $parts->month + 1;
    $d = $parts->day;
    $h = $parts->hour;
    $i = $parts->minute;
    $s = $parts->second;
    $v = $parts->millisecond;
    $dt = \DateTimeImmutable::createFromFormat('Y-n-j H:i:s.v', sprintf('%04d-%d-%d %02d:%02d:%02d.%03d', $y, $m, $d, $h, $i, $s, $v), new \DateTimeZone('UTC'));
    if (!$dt) return new PursJSDate(NAN);
    return new PursJSDate((float)$dt->format('U.u') * 1000.0);
};

$exports['jsdateLocal'] = function($parts) {
    return function() use ($parts) {
        $y = $parts->year;
        $m = $parts->month + 1;
        $d = $parts->day;
        $h = $parts->hour;
        $i = $parts->minute;
        $s = $parts->second;
        $v = $parts->millisecond;
        $dt = \DateTimeImmutable::createFromFormat('Y-n-j H:i:s.v', sprintf('%04d-%d-%d %02d:%02d:%02d.%03d', $y, $m, $d, $h, $i, $s, $v));
        if (!$dt) return new PursJSDate(NAN);
        return new PursJSDate((float)$dt->format('U.u') * 1000.0);
    };
};

$exports['dateMethod'] = function($method, $date) {
    return $date->$method();
};

$exports['dateMethodEff'] = function($method, $date) {
    return function() use ($method, $date) {
        return $date->$method();
    };
};

$exports['parse'] = function($dateString) {
    return function() use ($dateString) {
        try { if (strlen($dateString) > 10 && $dateString[10] === ":") $dateString[10] = "T";
            $dt = new \DateTimeImmutable($dateString);
            return new PursJSDate((float)$dt->format('U.u') * 1000.0);
        } catch (\Exception $e) {
            return new PursJSDate(NAN);
        }
    };
};

$exports['fromTime'] = function($time) {
    return new PursJSDate($time);
};

return $exports;
