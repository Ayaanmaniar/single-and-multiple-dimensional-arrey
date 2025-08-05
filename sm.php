<?php
$singlearrey = ['ali', 'hamza', 'ayaan maniar'];
foreach ($singlearrey as $name) {
    echo $name . "<br>";
}
$multiarrey = [
    ['name' => 'ali','age' => '200','city' => 'karachi'],
    ['name' => 'hamza','age' => '180','city' => 'karachi'],
    ['name' => 'ayaan maniar','age' => '210','city' => 'karachi']
];
    echo $multiarrey[0]['name'] . "-" . $multiarrey[0]['age'] . "-" . $multiarrey[0]['city'] . "<br>";
    echo $multiarrey[1]['name'] . "-" . $multiarrey[1]['age'] . "-" . $multiarrey[1]['city'] . "<br>";
    echo $multiarrey[2]['name'] . "-" . $multiarrey[2]['age'] . "-" . $multiarrey[2]['city'] . "<br>";
?>
