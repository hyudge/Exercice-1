<?php
function plusPetit($tab) {
    return min($tab);
}

function plusGrand($tab) {
    return max($tab);
}

$tab = [];
for ($i = 0; $i < 5; $i++) {
    $tab[] = rand(0, 99);
}
print_r($tab);

echo "Le plus grand nombre est : " . plusGrand($tab) . "\n";
echo "Le plus petit nombre est : " . plusPetit($tab) . "\n";