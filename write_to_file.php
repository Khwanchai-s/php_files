<?php
$myfile = fopen("newfile.txt", "w") or die("Unable to open file!");
$txt = "ชลวัตร ร่ำไร\n";
fwrite($myfile, $txt);
$txt = "ไพรัตน์ ไม่ได้อะไร\n";
fwrite($myfile, $txt);
fclose($myfile);
echo "บันทึกข้อมูลเรียบร้อย";
?>