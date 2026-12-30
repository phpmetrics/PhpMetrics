<?php
class A {

    public function one()
    {
        $this->two();

        return 1;
    }

    public function two()
    {
        (new B)->bar();
    }

    public function three()
    {

    }
}

class B {

    public function bar()
    {

    }
}
