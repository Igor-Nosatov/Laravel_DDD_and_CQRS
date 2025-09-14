<?php

namespace App\Infrastructure\Eventing;

use Psr\EventDispatcher\EventDispatcherInterface;
use Illuminate\Contracts\Events\Dispatcher as LaravelDispatcher;

class LaravelEventDispatcherAdapter implements EventDispatcherInterface
{
    public function __construct(private LaravelDispatcher $dispatcher) {}

    public function dispatch(object $event): object
    {
        $this->dispatcher->dispatch($event);
        return $event;
    }
}
