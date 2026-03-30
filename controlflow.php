<?php
$score = 0;
if ($score >= 90)
{echo "A";}
elseif ($score >= 80)
{echo "B";}
else echo "C";
$grade = match($score) {
100 => "perfect",
90, 95 => "excellent",
default => "good",
};
$colors = ["red", "green"];
foreach ($colors as
$i => $color) {
echo "{$i}: {$color}";
}
?>