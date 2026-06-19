<?php

require_once __DIR__ . '/calculator.php';

header('Content-Type: application/json; charset=utf-8');

try {
    if (!isset($_GET['a'], $_GET['op'], $_GET['b'])) {
        throw new Exception('缺少参数。请提供 a、op、b，例如：?a=3&op=add&b=5');
    }

    $a = $_GET['a'];
    $op = $_GET['op'];
    $b = $_GET['b'];

    if (!is_numeric($a) || !is_numeric($b)) {
        throw new Exception('参数 a 和 b 必须是数字');
    }

    $a = (float)$a;
    $b = (float)$b;

    $result = calculate($a, $op, $b);

    echo json_encode([
        'success' => true,
        'a' => $a,
        'op' => $op,
        'b' => $b,
        'result' => $result
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

} catch (Exception $e) {
    http_response_code(400);

    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}