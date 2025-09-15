<?php
$tab = [];
for ($i = 0; $i < 5; $i++) {
    $tab[] = rand(0, 99);
}
print_r($tab);

echo "Le plus grand nombre est : " . max($tab) . "\n";
echo "Le plus petit nombre est : " . min($tab) . "\n";