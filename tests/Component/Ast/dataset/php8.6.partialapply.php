<?php

class Foo
{
    public function bar($items)
    {
        $strip = str_replace(' ', '', ?);

        return array_map($strip, $items);
    }

    public function baz()
    {
        return str_replace(' ', ...);
    }

    public function qux()
    {
        return str_replace(subject: ?, search: ' ', replace: '');
    }
}
