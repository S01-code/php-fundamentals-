<?php
// Basic
function greet($name) {
return "Hello, {$name}!";
}

// Default params
function greet($name = "World") { ...

Default params
Use = to define fallbacks when no
argument is passed.

Type hints
int, float, string, bool, array on

function greet($name = "World") { ...
}

// Type hints (PHP 7+)
function add(int $a, int $b): int {
return $a + $b;
}

// Arrow function (PHP 7.4+)
$double = fn($x) => $x * 2;
?>