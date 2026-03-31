--TEST--
list return type: nullable list
--FILE--
<?php

function nullableListNull(): ?list {
    return null;
}

function nullableListValid(): ?list {
    return [1, 2];
}

function nullableListInvalid(): ?list {
    return ["a" => 1];
}

echo "Nullable list (null):\n";
var_dump(nullableListNull());

echo "Nullable list (valid):\n";
var_dump(nullableListValid());

echo "Nullable list (invalid):\n";
try {
    nullableListInvalid();
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

?>
--EXPECT--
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
nullableListInvalid(): Return value must be of type list, non-list array returned
