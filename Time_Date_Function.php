
دوال الوقت والتاريخ //

<?php

// مثال (1):
//  عرض الوقت الحالي

$now = time();
echo "Timestamp: $now\n";
echo "Date: " . date('Y-m-d H:i:s', $now) . "\n";
?>


<?php

// مثال (2):
//  تحويل نص إلى تاريخ

$str = "next monday";
$ts = strtotime($str);
echo "strtotime('$str') = $ts\n";
echo "Date: " . date('Y-m-d', $ts) . "\n";
?>


<?php

// مثال (3):
//  إنشاء تاريخ باستخدام mktime

$ts = mktime(15, 30, 0, 12, 31, 2025);
echo "Custom date: " . date('Y-m-d H:i:s', $ts) . "\n";
?>


<?php

// مثال (4):
//  استخدام DateTime مع modify

$dt = new DateTime('2025-12-01 10:00:00');
echo "Original: " . $dt->format('Y-m-d H:i:s') . "\n";
$dt->modify('+3 days 2 hours');
echo "Modified: " . $dt->format('Y-m-d H:i:s') . "\n";
?>



<?php

// مثال (5):
//  حساب الفرق بين تاريخين

$d1 = new DateTime('2025-12-01');
$d2 = new DateTime('2026-01-15');
$diff = $d1->diff($d2);
echo "Difference: {$diff->days} days\n";
?>


<?php

// مثال (6):
//  التحقق من صحة تاريخ

$month = 2; 
$day = 29; 
$year = 2024;

echo checkdate($month, $day, $year)
    ? "Valid date\n"
    : "Invalid date\n";
?>


<?php

// مثال (7):
//  استخراج أجزاء التاريخ

$g = getdate();
echo "Day: {$g['mday']}, Month: {$g['mon']}, Year: {$g['year']}\n";
?>

