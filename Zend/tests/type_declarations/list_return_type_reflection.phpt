--TEST--
list type: reflection shows "list" type name for return and parameter types
--FILE--
<?php

function myFunc(): list { return []; }

$rf = new ReflectionFunction('myFunc');
$rt = $rf->getReturnType();
echo "Return type name: " . $rt->getName() . "\n";
echo "Return type string: " . $rt . "\n";
echo "Allows null: " . ($rt->allowsNull() ? "yes" : "no") . "\n";

function myNullableFunc(): ?list { return null; }

$rf2 = new ReflectionFunction('myNullableFunc');
$rt2 = $rf2->getReturnType();
echo "Nullable return type: " . $rt2 . "\n";
echo "Nullable allows null: " . ($rt2->allowsNull() ? "yes" : "no") . "\n";

function myParamFunc(list $a) {}

$rf3 = new ReflectionFunction('myParamFunc');
$params = $rf3->getParameters();
$pt = $params[0]->getType();
echo "Param type name: " . $pt->getName() . "\n";
echo "Param type string: " . $pt . "\n";

function myUnionFunc(int|list $a): string|list { return $a; }

$rf4 = new ReflectionFunction('myUnionFunc');
$pt4 = $rf4->getParameters()[0]->getType();
echo "Union param type: " . $pt4 . "\n";
$rt4 = $rf4->getReturnType();
echo "Union return type: " . $rt4 . "\n";

?>
--EXPECT--
Return type name: list
Return type string: list
Allows null: no
Nullable return type: ?list
Nullable allows null: yes
Param type name: list
Param type string: list
Union param type: list|int
Union return type: list|string
