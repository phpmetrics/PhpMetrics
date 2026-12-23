<?php

namespace Example;

use Domain\Customer as Client;
use Domain\Order;

class Repository
{
    public function find(Client|int $customer): ?Order
    {
    }

    public function store((Readable&Writable)|null $stream): self
    {
    }
}
