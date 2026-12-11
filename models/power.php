<?php
// Student: Osama Gharawi. Student ID: add your ID before submission.
declare(strict_types=1);
function power(float $base, int $exponent): float {
    if ($base == 0.0 && $exponent < 0) { throw new InvalidArgumentException('Zero cannot have a negative exponent.'); }
    $result = 1.0;
    $remaining = abs($exponent);
    while ($remaining > 0) {
        if ($remaining % 2 === 1) { $result *= $base; }
        $remaining = intdiv($remaining, 2);
        if ($remaining > 0) { $base *= $base; }
    }
    $result = $exponent < 0 ? 1.0 / $result : $result;
    if (!is_finite($result)) { throw new InvalidArgumentException('Result is outside the supported numeric range.'); }
    return $result;
}
