<h1>Анонимные функции</h1>
<h2>Применение коллбека</h2>
<?php 
$nums = [22, 4, 5, 77, 45, 8];
$res = array_map(function($num) {
    return $num ** 2;
}, $nums);
var_dump($res);
?>
<p>Отфильтруйте массив, чтобы в него попали числа меньше 30, испозуя анонимную функцию</p>
<?php 
function ($num) {
    return $num < 30;
}

?>
<h2>Анонимные функции в переменной</h2>
<?php 
$funs = function($a){
    return $a ** 3;
};
echo $funs(3);
?>
<h2>Захват внешних переменных</h2>
<?php 
$k = 2;
$res = array_filter($nums, function($num) use ($k){
    return $num % $k == 0;
});
var_dump($res);
?>