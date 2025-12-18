<?php
// $filename = "newfile.txt";
// $text = "จักรนารายณ์" . date("Y-m-d H:i:s") . PHP_EOL;

// // FILE_APPEND = เขียนต่อท้าย
// file_put_contents($filename, $text, FILE_APPEND);

// echo "บันทึกข้อมูลเรียบร้อย";

$filename = "newfile.txt";
$text = "สิริกุล กลับมาเรียนแล้ว" . date("H:i:s") . "\n";

$file = fopen($filename, "a"); // a = append
fwrite($file, $text);
fclose($file);

echo "เขียนข้อมูลต่อท้ายไฟล์แล้ว";
?>