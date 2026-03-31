--TEST--
list parameter type: union types
--FILE--
<?php

function intOrList(int|list $a): int|list {
    return $a;
}

function stringOrList(string|list $a): string|list {
    return $a;
}

echo "int|list (valid list):\n";
var_dump(intOrList([1, 2, 3]));

echo "int|list (valid int):\n";
var_dump(intOrList(42));

echo "int|list (non-list array):\n";
try {
    intOrList([2 => 1, 3 => 2]);
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

echo "string|list (valid string):\n";
var_dump(stringOrList("hello"));

echo "string|list (valid list):\n";
var_dump(stringOrList([1, 2]));

echo "string|list (non-list array):\n";
try {
    stringOrList(["a" => 1]);
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

?>
--EXPECTF--
int|list (valid list):
array(3) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
}
int|list (valid int):
int(42)
int|list (non-list array):
intOrList(): Argument #1 ($a) must be of type list, non-list array given, called in %s on line %d
string|list (valid string):
string(5) "hello"
string|list (valid list):
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
string|list (non-list array):
stringOrList(): Argument #1 ($a) must be of type list, non-list array given, called in %s on line %d
