--TEST--
list parameter type: basic functionality
--FILE--
<?php

function validList(list $a): list {
    return $a;
}

function emptyList(list $a): list {
    return $a;
}

echo "Valid list:\n";
var_dump(validList([1, 2, 3]));

echo "Empty list:\n";
var_dump(emptyList([]));

echo "Non-list (string keys):\n";
try {
    validList(["a" => 1, "b" => 2]);
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

echo "Non-list (gapped keys):\n";
try {
    validList([0 => "x", 2 => "z"]);
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

echo "Non-list (starts at 1):\n";
try {
    validList([1 => "a", 2 => "b"]);
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

?>
--EXPECTF--
Valid list:
array(3) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
}
Empty list:
array(0) {
}
Non-list (string keys):
validList(): Argument #1 ($a) must be of type list, non-list array given, called in %s on line %d
Non-list (gapped keys):
validList(): Argument #1 ($a) must be of type list, non-list array given, called in %s on line %d
Non-list (starts at 1):
validList(): Argument #1 ($a) must be of type list, non-list array given, called in %s on line %d
