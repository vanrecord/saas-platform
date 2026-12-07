<?php

namespace App\Providers;

use App\Models\Tenant\Doctor;
use App\Models\UserTenant;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Stancl\Tenancy\Events\TenancyBootstrapped;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Schema\Blueprint;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(
            \App\Repositories\PatientRepositoryInterface::class,
            \App\Repositories\PatientRepository::class
        );
        $this->app->bind(
            \App\Repositories\SupplierRepositoryInterface::class,
            \App\Repositories\SupplierRepository::class
        );
        $this->app->bind(
            \App\Repositories\CategoryRepositoryInterface::class,
            \App\Repositories\CategoryRepository::class
        );
        $this->app->bind(
            \App\Repositories\ServiceRepositoryInterface::class,
            \App\Repositories\ServiceRepository::class
        );
        $this->app->bind(
            \App\Repositories\ProductRepositoryInterface::class,
            \App\Repositories\ProductRepository::class
        );
        $this->app->bind(
            \App\Repositories\RoleRepositoryInterface::class,
            \App\Repositories\Tenant\RoleRepository::class
        );
        $this->app->bind(
            \App\Repositories\TenantUserRepositoryInterface::class,
            \App\Repositories\Tenant\UserRepository::class
        );
        $this->app->bind(
            \App\Repositories\DoctorRepositoryInterface::class,
            \App\Repositories\Tenant\DoctorRepository::class
        );
        $this->app->bind(
            \App\Repositories\InvoiceRepositoryInterface::class,
            \App\Repositories\InvoiceRepository::class
        );
        $this->app->bind(
            \App\Repositories\InvoicePrefixRepositoryInterface::class,
            \App\Repositories\InvoicePrefixRepository::class
        );
        $this->app->bind(
            \App\Repositories\PaymentRepositoryInterface::class,
            \App\Repositories\PaymentRepository::class
        );
        $this->app->bind(
            \App\Repositories\PaymentMethodRepositoryInterface::class,
            \App\Repositories\Tenant\PaymentMethodRepository::class
        );
        $this->app->bind(
            \App\Repositories\MedicineRepositoryInterface::class,
            \App\Repositories\MedicineRepository::class
        );
        $this->app->bind(
            \App\Repositories\PrescriptionRepositoryInterface::class,
            \App\Repositories\PrescriptionRepository::class
        );
        $this->app->bind(
            \App\Repositories\EstimateRepositoryInterface::class,
            \App\Repositories\EstimateRepository::class
        );
        $this->app->bind(
            \App\Repositories\TargetRepositoryInterface::class,
            \App\Repositories\TargetRepository::class
        );
        $this->app->bind(
            \App\Repositories\FundTransferRepositoryInterface::class,
            \App\Repositories\FundTransferRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Blueprint::macro('nestedSet', function () {
            /** @var Blueprint $this */
            $this->unsignedBigInteger('parent_id')->nullable()->index();
            $this->integer('left')->nullable()->index();
            $this->integer('right')->nullable()->index();
            $this->integer('depth')->nullable();
        });

        Blueprint::macro('dropNestedSet', function () {
            /** @var Blueprint $this */
            $this->dropColumn(['parent_id', 'left', 'right', 'depth']);
        });

        Model::preventLazyLoading(! app()->isProduction());

        Relation::morphMap([
            'FWTA\\User\\Entities\\User' => UserTenant::class,
            'FWTA\\Hospital\\Entities\\Doctor' => Doctor::class,
        ]);

        Event::listen(TenancyBootstrapped::class, function (TenancyBootstrapped $event) {
            config(['permission.cache.key' => 'spatie.permission.cache.tenant.' . $event->tenancy->tenant->id]);
            app(\Spatie\Permission\PermissionRegistrar::class)->cacheKey = 'spatie.permission.cache.tenant.' . $event->tenancy->tenant->id;
        });
        $this->eHealthApiRouteConfig();
    }

    public function eHealthApiRouteConfig(){
        Http::macro('ehealth', function () {
            return Http::withHeaders(config('ehealth.header'))
                        ->withToken(config('ehealth.token'))
                        ->baseUrl(config('ehealth.ehealth_api_url'));
        });
    }
}
