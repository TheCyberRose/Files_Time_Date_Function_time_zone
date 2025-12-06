
التعامل مع المنطقه الزمنيه//

<?php

// مثال (1):
//  تغيير المنطقة الزمنية

date_default_timezone_set('Asia/Aden');
echo "Timezone: " . date_default_timezone_get() . "\n";
echo "Time: " . date('Y-m-d H:i:s') . "\n";
?>


<?php

// مثال (2):
//  إنشاء كائن DateTime بمنطقة معينة

$tz = new DateTimeZone('Europe/Paris');
$dt = new DateTime('now', $tz);
echo "Paris: " . $dt->format('Y-m-d H:i:s') . "\n";
?>


<?php

// مثال (3):
//  تحويل الوقت بين منطقتين

$dt = new DateTime('2025-12-06 12:00:00', new DateTimeZone('UTC'));
echo "UTC: " . $dt->format('Y-m-d H:i:s') . "\n";

$dt->setTimezone(new DateTimeZone('Asia/Aden'));
echo "Aden: " . $dt->format('Y-m-d H:i:s') . "\n";
?>


<?php

// مثال (4):
//  عرض أول 10 مناطق زمنية

$zones = DateTimeZone::listIdentifiers();
for ($i = 0; $i < 10; $i++) {
    echo "- {$zones[$i]}\n";
}
?>


<?php

// مثال (5):
//  حساب الفرق الزمني لمنطقة

$tz = new DateTimeZone('Europe/London');
$dt = new DateTime('2025-06-01 12:00:00', $tz);
$offset = $tz->getOffset($dt);
echo "London Offset: " . ($offset/3600) . " hours\n";
?>


<?php

// مثال (6):
//  استخدام DateTimeImmutable

$original = new DateTimeImmutable('2025-12-06 09:00:00', new DateTimeZone('UTC'));
$converted = $original->setTimezone(new DateTimeZone('Asia/Aden'));

echo "Original: " . $original->format('Y-m-d H:i:s') . "\n";
echo "Converted: " . $converted->format('Y-m-d H:i:s') . "\n";
?>



<?php

// مثال (7): 
// قراءة تاريخ بتنسيق ISO8601

$str = '2025-12-06T12:00:00+02:00';
$dt = new DateTime($str);
echo "Parsed: " . $dt->format(DateTime::ATOM) . "\n";

$dt->setTimezone(new DateTimeZone('Asia/Aden'));
echo "Converted: " . $dt->format('Y-m-d H:i:sP') . "\n";
?>

