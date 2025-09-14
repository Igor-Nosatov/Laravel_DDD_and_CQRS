<?php

namespace App\Providers;

use App\Application\User\Services\TokenServiceInterface;
use App\Domain\User\Repositories\UserRepositoryInterface;
use App\Infrastructure\UserContext\Services\LaravelTokenService;
use App\Infrastructure\UserContext\Repositories\EloquentUserRepository;
use Illuminate\Support\ServiceProvider;
use App\Infrastructure\Eventing\LaravelEventDispatcherAdapter;
use Psr\EventDispatcher\EventDispatcherInterface;
use Illuminate\Contracts\Events\Dispatcher as LaravelDispatcher;

class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Repository bindings
        $this->app->bind(UserRepositoryInterface::class, EloquentUserRepository::class);

        // Service bindings
        $this->app->bind(TokenServiceInterface::class, LaravelTokenService::class);

        $this->app->bind(EventDispatcherInterface::class, function ($app) {
            return new LaravelEventDispatcherAdapter($app->make(LaravelDispatcher::class));
        });

        // Command handlers
        $this->app->singleton(\App\Application\User\Handlers\RegisterUserHandler::class);
        $this->app->singleton(\App\Application\User\Handlers\LoginUserHandler::class);
        $this->app->singleton(\App\Application\User\Handlers\UpdateUserHandler::class);
        $this->app->singleton(\App\Application\User\Handlers\DeleteUserHandler::class);
        $this->app->singleton(\App\Application\User\Handlers\GetUserByIdHandler::class);
        $this->app->singleton(\App\Application\User\Handlers\GetUserByEmailHandler::class);
    }
}
