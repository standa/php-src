--TEST--
list parameter type: class methods, closures, and variadic
--FILE--
<?php

class Foo {
    public function takeList(list $a): list {
        return $a;
    }

    public static function staticTakeList(list $a): list {
        return $a;
    }
}

$foo = new Foo();

echo "Method (valid):\n";
var_dump($foo->takeList([1, 2, 3]));

echo "Method (invalid):\n";
try {
    $foo->takeList(["key" => "value"]);
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

echo "Static method (invalid):\n";
try {
    Foo::staticTakeList([5 => "wrong"]);
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

echo "Closure (invalid):\n";
$fn = function(list $a): list { return $a; };
try {
    $fn([3 => "x"]);
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

echo "Arrow function (invalid):\n";
$fn = fn(list $a) => $a;
try {
    $fn(["a" => 1]);
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

echo "Variadic (second arg invalid):\n";
function variadicList(list ...$args): void {
    /* unreachable */
}
try {
    variadicList([1, 2], ["a" => 3]);
} catch (TypeError $e) {
    echo $e->getMessage() . "\n";
}

echo "Default value (using default):\n";
function withDefault(list $a = [1, 2, 3]): list {
    return $a;
}
var_dump(withDefault());

echo "Default value (non-list passed):\n";
try {
    withDefault([2 => 1]);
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
Foo::takeList(): Argument #1 ($a) must be of type list, non-list array given, called in %s on line %d
Static method (invalid):
Foo::staticTakeList(): Argument #1 ($a) must be of type list, non-list array given, called in %s on line %d
Closure (invalid):
{closure:%s:%d}(): Argument #1 ($a) must be of type list, non-list array given, called in %s on line %d
Arrow function (invalid):
{closure:%s:%d}(): Argument #1 ($a) must be of type list, non-list array given, called in %s on line %d
Variadic (second arg invalid):
variadicList(): Argument #2 must be of type list, non-list array given, called in %s on line %d
Default value (using default):
array(3) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
}
Default value (non-list passed):
withDefault(): Argument #1 ($a) must be of type list, non-list array given, called in %s on line %d
