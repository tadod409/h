<?php
// السماح للوحة التحكم بقراءة البيانات
header("Access-Control-Allow-Origin: *");
header("Content-Type: text/plain; charset=UTF-8");

// التحقق من وجود ملف السجلات وقراءته
if (file_exists('logs.txt')) {
    echo file_get_contents('logs.txt');
} else {
    // إذا كان الملف غير موجود بعد (لم يتم تسجيل أي بيانات)
    echo ""; 
}
?>