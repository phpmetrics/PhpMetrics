<?php

// Remaining PHP 8.5 syntax: attribute on a non-class constant, cast in a
// constant expression, attribute on a class constant, asymmetric visibility on
// a static property, "final" on a promoted property, clone as a function and
// the "(void)" cast.

#[\Deprecated]
const LEGACY = (int) 0.3;

class Foo
{
    #[\Deprecated]
    public const string NAME = 'x';

    public private(set) static int $counter = 0;

    public function __construct(final private string $label = 'y')
    {
    }

    public function copy(object $o): object
    {
        return clone($o, ['label' => 'z']);
    }

    public function discard(): void
    {
        (void) $this->label;
    }
}
