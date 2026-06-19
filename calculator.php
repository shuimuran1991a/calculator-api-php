<?php

function calculate(float $a, string $op, float $b): float
{
    switch ($op) {
        case 'add':
            return $a + $b;

        case 'sub':
            return $a - $b;

        case 'mul':
            return $a * $b;

        case 'div':
            if ($b == 0.0) {
                throw new Exception('除数不能为 0');
            }
            return $a / $b;

        default:
            throw new Exception('不支持的运算符。支持 add、sub、mul、div');
    }
}