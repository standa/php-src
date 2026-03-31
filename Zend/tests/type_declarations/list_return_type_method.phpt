--TEST--
list return type: class methods and closures
--FILE--
<?php

class Foo {
    public function getList(): list {
        return [1, 2, 3];
    }

    public function getNonList(): list {
        return ["key" => "value"];
    }

    public static function staticList(): list {
        return [5 => "wrong"];
    }
}

$foo = new Foo();

echo "Method (valid):\n";
var_dump($foo->getList());

echo "Method (invalid):\n";
try {
    $foo->getNonList();
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

echo "Static method (invalid):\n";
try {
    Foo::staticList();
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

echo "Closure (invalid):\n";
$fn = function(): list { return [3 => "x"]; };
try {
    $fn();
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

?>
--EXPECTF--
Method (valid):
array(3) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
}
Method (invalid):
Foo::getNonList(): Return value must be of type list, non-list array returned
Static method (invalid):
Foo::staticList(): Return value must be of type list, non-list array returned
Closure (invalid):
{closure:%s:%d}(): Return value must be of type list, non-list array returned
