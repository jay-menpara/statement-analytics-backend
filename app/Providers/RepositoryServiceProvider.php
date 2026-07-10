<?php

namespace App\Providers;

use App\Interfaces\AuthRepositoryInterface;
use App\Interfaces\BankRepositoryInterface;
use App\Interfaces\StatementRepositoryInterface;
use App\Interfaces\TransactionRepositoryInterface;
use App\Repositories\AuthRepository;
use App\Repositories\BankRepository;
use App\Repositories\StatementRepository;
use App\Repositories\TransactionRepository;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register interface → implementation bindings.
     */
    public function register(): void
    {
        $this->app->bind(AuthRepositoryInterface::class,        AuthRepository::class);
        $this->app->bind(BankRepositoryInterface::class,        BankRepository::class);
        $this->app->bind(StatementRepositoryInterface::class,   StatementRepository::class);
        $this->app->bind(TransactionRepositoryInterface::class, TransactionRepository::class);
    }

    public function boot(): void
    {
        //
    }
}
