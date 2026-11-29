<?php

// Remaining PHP 8.6 syntax: default value on a readonly property and
// #[\Override] on a class constant.

interface Baz
{
    const VERSION = '1.0';
}

class Foo implements Baz
{
    #[\Override]
    const VERSION = '2.0';

    public readonly int $timeout = 30;
}
