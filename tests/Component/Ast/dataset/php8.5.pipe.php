<?php

// Foo and Baz do the same thing. The pipe is syntax for a function call, so it
// must not make Foo look heavier than Baz.

class Foo
{
    public function bar($a)
    {
        return $a |> trim(...) |> strtoupper(...);
    }
}

class Baz
{
    public function bar($a)
    {
        return strtoupper(trim($a));
    }
}
