<h1>Практическая 5.2</h1>
<h2>Задание 1</h2>
<?php
$str = "Hello (mi) words!"; 
$start = strpos($str, '('); 
$end = strpos($str, ')'); 
$length = $end - $start - 1; 
$result = substr($str, $start + 1, $length); 
echo $result; 
?>
<h2>Задание 2</h2>
<?php
$str = "My cat is black."; 
$str = str_replace('.', '', $str); 
$words = explode(' ', $str); 
$count = count($words); 
echo "Количество слов: " . $count; 
?>
<h2>Задание 3</h2>
<?php
$str = "cat dog anna level"; 
$words = explode(' ', $str); 
$result = []; 
foreach ($words as $word) { 
    $first = substr($word, 0, 1); 
    $last = substr($word, -1, 1); 
    if ($first == $last) { 
        $result[] = $word; 
    }
}
echo implode(', ', $result); 
?>
<h2>Задание 4</h2>
<?php
$str = "abracadabra"; 
$chars = str_split($str); 
$uniqueChars = array_unique($chars); 
$count = count($uniqueChars); 
echo "Различных символов: " . $count; 
?>
<h2>Задание 5</h2>
<?php
$str = "rock star track"; 
$r = substr_count($str, 'r'); 
$k = substr_count($str, 'k'); 
$t = substr_count($str, 't'); 
$total = $r + $k + $t; 
echo "Общее количество: " . $total; 
?>
<h2>Задание 6</h2>
<?php
$str = "The quick brown fox jumps over the lazy dog"; 
$words = explode(' ', $str); 
$lengths = array_map('mb_strlen', $words); 
$min = min($lengths); 
$max = max($lengths); 
echo "Самое короткое: $min, самое длинное: $max"; 
?>
<h2>Задание 7</h2>
<?php
$str = "ааабааааабааа"; 
preg_match_all('/а/', $str, $matches);
$longest = max(array_map('mb_strlen', $matches[0])); 
echo "Самая длинная последовательность: " . $longest; 
?>