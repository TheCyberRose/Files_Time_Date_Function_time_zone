
التعامل مع الملفات //

<?php

// مثال (1):
//  قراءة وكتابة ملف

$filename = 'example.txt';
$content = @file_get_contents($filename);
if ($content === false) {
    echo "File not found or cannot be read: $filename\n";
} else {
    echo "File content:\n$content\n";
}

file_put_contents('output.txt', "Hello Manosh!\nNew line.\n", FILE_APPEND);
echo "Written to output.txt\n";
?>


<?php

// مثال (2):
//  قراءة ملف سطر بسطر

$fp = fopen('example.txt', 'r');
if (!$fp) {
    echo "Failed to open file\n";
    exit;
}
while (($line = fgets($fp)) !== false) {
    echo "Line: " . rtrim($line) . "\n";
}
fclose($fp);
?>

<?php

// مثال (3):
//  الكتابة مع قفل الملف

$fp = fopen('log.txt', 'a');
if (flock($fp, LOCK_EX)) {
    fwrite($fp, date('Y-m-d H:i:s') . " - Logged\n");
    fflush($fp);
    flock($fp, LOCK_UN);
    echo "Log saved\n";
} else {
    echo "Failed to lock file\n";
}
fclose($fp);
?>


<?php

// مثال (4):
//  التحقق من وجود الملف وحذفه

$path = 'temp_file.txt';
if (file_exists($path)) {
    echo "$path exists, deleting...\n";
    unlink($path);
    echo "Deleted\n";
} else {
    echo "$path does not exist\n";
}
?>

<?php

// مثال (5):
//  عرض حجم الملف وآخر تعديل

$path = 'example.txt';
if (file_exists($path)) {
    echo "File size: " . filesize($path) . " bytes\n";
    echo "Last modified: " . date('Y-m-d H:i:s', filemtime($path)) . "\n";
} else {
    echo "File does not exist\n";
}
?>


<?php

// مثال (6):
//  قراءة محتويات مجلد

$dir = '.';
$files = scandir($dir);
echo "Directory listing:\n";
foreach ($files as $f) {
    echo "- $f\n";
}
?>


<?php

// مثال (7):
//  التحقق من صلاحيات القراءة والكتابة

$file = 'example.txt';
echo is_readable($file) ? "$file is readable\n" : "$file is not readable\n";
echo is_writable($file) ? "$file is writable\n" : "$file is not writable\n";
?>

