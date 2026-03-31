--TEST--
list return type: returning non-array triggers TypeError
--FILE--
<?php

function listReturnsString(): list {
    return "hello";
}

try {
    listReturnsString();
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

function listReturnsInt(): list {
    return 42;
}

try {
    listReturnsInt();
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

?>
--EXPECT--
listReturnsString(): Return value must be of type list, string returned
listReturnsInt(): Return value must be of type list, int returned
