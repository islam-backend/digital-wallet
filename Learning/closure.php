<?php

//$currency = 'SAR';
//
//$label = function (int $halalas) use($currency) {
//    return $halalas . ' ' . $currency;
//};
//
//echo $label(1050);



//$count = 0;
//
//$add = function () use (&$count) {
//    $count++;
//    echo "inside: $count\n";
//};
//
//$add();
//$add();
//$add();
//
//echo "outside: $count\n";

$lines = ['PAY 100', '', '   ', 'PAY 250', '','PAY 300', ''];
$rejected = 0;

$valid = array_filter($lines, function (string $line) use (&$rejected): bool {
    $isValid = trim($line) !== '';

    if (!$isValid) {
        $rejected++;
    }

    return $isValid;
});

print_r($valid);
echo $rejected;

//$lines = ['PAY 100', '', '   ', 'PAY 250', ''];
//
//$valid = array_filter($lines, function (string $line): bool {
//    return trim($line) !== '';
//});
//
//print_r($valid);
