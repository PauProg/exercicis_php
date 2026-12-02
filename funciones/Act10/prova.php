<?php
require_once 'Client.php';

echo '<pre>';

$ampeter = new Client('Andrés', 'López Ruitorta', 'ampeterby7@gmail.com', '672537162', 'Andorra');
$pau = new Client('Pau', 'Medina Vázquez', 'paumedvazquez@gmail.com', '653853861', 'Polinyà');
var_dump($ampeter, $pau);

echo $ampeter->getName() . ' / ' . $ampeter->getEmail() . PHP_EOL;
echo $ampeter->fullName() . PHP_EOL;
echo $ampeter->initials() . PHP_EOL;
var_dump($pau->hasPhone());
print_r($ampeter->toArray());

$row = [
    'name' => 'Enric',
    'surnames' => 'Marquès No',
    'email' => 'enmano@jviladoms.cat',
    'phone' => '626187776',
    'city' => 'Sabadell',
];
$enric = Client::fromArray($row);
echo $enric->fullName() . ' (' . $enric->initials() . ')' . PHP_EOL;

echo '</pre>';
