<?php


$amount = "10.av";
//"156.50"  15650
//"10.555"
//"abc"
//"10.5"    1050
//"99.99"   9999
//"1"       100
//"0.29"    29
$parts = explode('.', $amount);

$riyal    = $parts[0];
$fraction = $parts[1] ?? '';
$fraction = str_pad($fraction, 2, '0', STR_PAD_RIGHT);
var_dump($fraction);

if(strlen($fraction) > 2 || !ctype_digit($riyal) || !ctype_digit($fraction)){
    throw new InvalidArgumentException('there is an error');
}
$money = (int)($riyal . $fraction);
//$fraction = strlen($fraction);

var_dump($money);
