<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\ShortUrlRepositoryInterface;
use App\Repositories\Eloquent\ShortUrlRepository;
use App\Models\ShortUrl;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(ShortUrlRepositoryInterface::class, function ($app) {
            return new ShortUrlRepository(new ShortUrl());
        });
    }

    public function boot()
    {
        //
    }
}
