<?php

// класс Человек
class Person
{
    public $name;
    public $hp = 100;
    public $shizn = true;

    public function __construct($name)
    {
        $this->name = $name;
    }

    // урон
    public function takeDamage($damage)
    {
        $this->hp -= $damage;
        if ($this->hp <= 0) {
            $this->hp = 0;
            $this->shizn = false;
        }
    }

    public function ydar($om)
    {
        if ($this->shizn) {
            $this->hp += $om;
            if ($this->hp > 100) {
                $this->hp = 100;
            }
        }
    }
}

// Житель
class Jitel extends Person {}

// Воин
class Wardon extends Person
{
    public $damage = 10;

    public function attacks($target)
    {
        if ($this->shizn && $target->shizn) {
            $target->takeDamage($this->damage);
        }
    }
}

// Лекарь
class Laker extends Person
{
    public function hal($patient)
    {
        if ($this->shizn && $patient->shizn) {
            $patient->ydar(5);
        }
    }
}

$villager1 = new Jitel("Петя");           // житель первой деревни
$warrior1 = new Wardon("Степан");         // воин первой деревни
$laker1 = new Laker("Федор");             // лекарь первой деревни

$villager2 = new Jitel("Антон");          // житель второй деревни
$warrior2 = new Wardon("Николай");        // воин второй деревни
$laker2 = new Laker("Елена");             // лекарь второй деревни

while (true) {

    if (rand(0, 1) == 0) {
        // Первая деревня наносит удар
        $warrior1->attacks($villager2);
        echo "Степан нанес удар Антону.\n";
    } else {
        // Вторая деревня наносит удар
        $warrior2->attacks($villager1);
        echo "Николай нанес удар Пете.\n";
    }

    $laker1->hal($villager1);
    echo "Федор оказал помощь Пете.\n";

    $laker2->hal($villager2);
    echo "Елена оказала помощь Антону.\n";

    // Проверка условий победы
    if (!$villager1->shizn && !$warrior1->shizn) {
        echo "Первая деревня разгромлена.\n";
        break;
    }

    if (!$villager2->shizn && !$warrior2->shizn) {
        echo "Вторая деревня разгромлена.\n";
        break;
    }

    sleep(1);
}

?>



































