--TEST--
list parameter type: nullable list
--FILE--
<?php

function nullableList(?list $a): ?list {
    return $a;
}

echo "Nullable list (null):\n";
var_dump(nullableList(null));

echo "Nullable list (valid):\n";
var_dump(nullableList([1, 2]));

echo "Nullable list (invalid):\n";
try {
    nullableList(["a" => 1]);
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

?>
--EXPECTF--
Nullable list (null):
NULL
Nullable list (valid):
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
Nullable list (invalid):
nullableList(): Argument #1 ($a) must be of type list, non-list array given, called in %s on line %d
