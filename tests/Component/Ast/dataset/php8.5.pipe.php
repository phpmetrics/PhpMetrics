<?php

class Foo
{
    public function bar($a)
    {
        return $a |> trim(...) |> strtoupper(...);
    }
}
