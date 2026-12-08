<h1>Практическая 5</h1>
<h2>Задание 1</h2>
<?php
$str = 'Hello!(hi world)!';
$start = 0;
$end = 0;
for ($i = 0; $i < strlen($str); $i++) {
    if ($str[$i] == '(') $start = $i;
    if ($str[$i] == ')') $end = $i;
}
for ($i =$start + 1; $i < $end; $i++) {
    echo $str[$i];
}
echo '<br>';
?> 
<h2>Задача 2</h2>
<?php 
$str = 'Hello beautiful world.';
$count = 0;
$word = false;
for ($i = 0; $i < strlen($str); $i++) {
if ($str[$i] != ' ' && $str[$i] != '.') {
    if (!$word) $count++;
    $word = true;
}
else {
    $word = false;
}
}
echo $count;
?>
<h2>Задание 3</h2>
<?php 
$str = 'Apple book anna level';
$word =' ';
for ($i = 0; $i <= strlen($str); $i++) {
    if ($i < strlen($str) && $str[$i] != ' ') {
        $word = $word . $str[$i];
    } else {
    if (strlen($word) > 0) {
        if ($word[0] == $word[strlen($word) - 1]) {
            echo $word . ' ';
        }
    }
     $word = '';
    }
}
?>
<h2>Задание 4</h2>
