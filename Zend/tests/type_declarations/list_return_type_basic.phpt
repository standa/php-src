--TEST--
list return type: basic functionality
--FILE--
<?php

function validList(): list {
    return [1, 2, 3];
}

function emptyList(): list {
    return [];
}

function nonListStringKeys(): list {
    return ["a" => 1, "b" => 2];
}

function nonListGappedKeys(): list {
    return [0 => "x", 2 => "z"];
}

function nonListStartsAtOne(): list {
    return [1 => "a", 2 => "b"];
}

echo "Valid list:\n";
var_dump(validList());

echo "Empty list:\n";
var_dump(emptyList());

echo "Non-list (string keys):\n";
try {
    nonListStringKeys();
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

echo "Non-list (gapped keys):\n";
try {
    nonListGappedKeys();
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

echo "Non-list (starts at 1):\n";
try {
    nonListStartsAtOne();
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

?>
--EXPECT--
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
nonListStringKeys(): Return value must be of type list, non-list array returned
Non-list (gapped keys):
nonListGappedKeys(): Return value must be of type list, non-list array returned
Non-list (starts at 1):
nonListStartsAtOne(): Return value must be of type list, non-list array returned
