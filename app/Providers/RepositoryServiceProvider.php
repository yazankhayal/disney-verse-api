<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\CharacterRepository;
use App\Repositories\Contracts\CharacterRepositoryInterface;

class RepositoryServiceProvider
    extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            CharacterRepositoryInterface::class,
            CharacterRepository::class
        );
    }
}
