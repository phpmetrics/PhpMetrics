<?php
class A {

    // fan-out: 1, input/output: 2
    public function foo($a)
    {
        return $this->bar($a);
    }

    // fan-out: 0, input/output: 2
    public function bar($b)
    {
        return $b;
    }

    // fan-out: 3, input/output: 0
    public function baz()
    {
        $this->foo(1);
        $this->bar(2);
        B::run();
    }
}
