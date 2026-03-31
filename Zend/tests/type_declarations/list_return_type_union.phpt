--TEST--
list return type: union types
--FILE--
<?php

function intOrList(int|list $a): int|list {
    return $a;
}

function stringOrList(): string|list {
    return ["key" => "value"];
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

echo "string|list (non-list return):\n";
try {
    stringOrList();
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
string|list (non-list return):
stringOrList(): Return value must be of type list, non-list array returned
