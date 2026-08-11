<?php
function jsdate($y, $m, $d, $h, $i, $s, $v) {
    $y += floor($m / 12);
    $m = $m % 12;
    if ($m < 0) $m += 12;
    $isLeap = ($y % 4 === 0 && ($y % 100 !== 0 || $y % 400 === 0));
    $daysInMonth = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
    $dayOfYear = $daysInMonth[$m] + ($isLeap && $m >= 2 ? 1 : 0) + $d - 1;
    $days_to_Y = ($y - 1) * 365 + floor(($y - 1) / 4) - floor(($y - 1) / 100) + floor(($y - 1) / 400);
    $daysFrom1970 = $days_to_Y - 719162;
    $day = $daysFrom1970 + $dayOfYear;
    $time = (($h * 60 + $i) * 60 + $s) * 1000 + $v;
    return $day * 86400000 + $time;
}

$ms = jsdate(2016, 5, 3, 2, 21, 43, 678);
echo "ms: $ms\n";
echo gmdate('Y-m-d H:i:s', $ms / 1000) . "." . ($ms % 1000) . "\n";
echo "expected: 2016-06-03 02:21:43.678\n";
$ms = jsdate(1, 0, 1, 2, 21, 43, 678);
echo "ms: $ms\n";
