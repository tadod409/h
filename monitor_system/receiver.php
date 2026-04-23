<?php
// إعداد المنطقة الزمنية
date_default_timezone_set('Asia/Riyadh'); 

// السماح للإضافة بالاتصال (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// الاستجابة السريعة لطلبات المتصفح الأمنية (مهم جداً)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if ($data) {
        // إضافة بيانات السيرفر التلقائية (الـ IP والوقت)
        $data['server_ip'] = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';
        $data['timestamp'] = date('Y-m-d H:i:s');
        
        // حفظ البيانات في سطر واحد
        $logEntry = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n";
        file_put_contents('logs.txt', $logEntry, FILE_APPEND | LOCK_EX);
        
        echo json_encode(["status" => "success"]);
    } else {
        http_response_code(400);
        echo json_encode(["status" => "error", "message" => "Invalid Data"]);
    }
}
?>