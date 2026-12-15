--TEST--
Replacing a cached thread-safe property with a scalar discards the old value
--FILE--
<?php
use pmmp\thread\ThreadSafe;
use pmmp\thread\ThreadSafeArray;

class SharedState extends ThreadSafe{
	public ?string $message = null;
}

$state = new SharedState();
$state->message = "cached";
$state->message = null;
var_dump($state->message);

$queue = new ThreadSafeArray();
$queue[0] = new SharedState();
$queue[0] = 42;
var_dump($queue[0]);
?>
--EXPECT--
NULL
int(42)
