<?php
$content = file_get_contents("src/Data/JSDate.php");
$jsdate_code = <<<'CODE'
$exports['jsdate'] = function($parts) {
    $y = $parts->year;
    $m = $parts->month;
    $d = $parts->day;
    $h = $parts->hour;
    $i = $parts->minute;
    $s = $parts->second;
    $v = $parts->millisecond;
    if (is_nan($y) || is_nan($m) || is_nan($d) || is_nan($h) || is_nan($i) || is_nan($s) || is_nan($v)) return new PursJSDate(NAN);
    
    $y += floor($m / 12);
    $m = $m % 12;
    if ($m < 0) $m += 12;
    $isLeap = ($y % 4 === 0 && ($y % 100 !== 0 || $y % 400 === 0));
    $daysInMonth = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
    $dayOfYear = $daysInMonth[$m] + ($isLeap && $m >= 2 ? 1 : 0) + $d - 1;
    $days_to_Y = $y * 365 + floor(($y - 1) / 4) - floor(($y - 1) / 100) + floor(($y - 1) / 400);
    $daysFrom1970 = $days_to_Y - 719162;
    $day = $daysFrom1970 + $dayOfYear;
    $time = (($h * 60 + $i) * 60 + $s) * 1000 + $v;
    
    return new PursJSDate($day * 86400000 + $time);
};
CODE;

// Find $exports['jsdate'] and replace it
$pattern = "/\\\$exports\['jsdate'\] = function\\(\\\$parts\\) \\{.*?\\};/s";
$content = preg_replace($pattern, $jsdate_code, $content);

file_put_contents("src/Data/JSDate.php", $content);
