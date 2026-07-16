<?php

namespace App\Providers;

use App\Models\DataMahasiswa;
use App\Policies\DataMahasiswaPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        DataMahasiswa::class => DataMahasiswaPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
