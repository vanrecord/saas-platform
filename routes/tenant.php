<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use App\Http\Controllers\Tenant\Auth\AuthenticatedSessionController as TenantAuthController;
use App\Http\Controllers\Tenant\TenantDashboardController;
use App\Http\Controllers\Tenant\ReceptionController;
use App\Http\Controllers\Tenant\AppointmentController;
use App\Http\Controllers\Tenant\IntakeFormController;
use App\Http\Controllers\Tenant\DentalViewController;
use App\Http\Controllers\Tenant\DentalConditionController;
use App\Http\Controllers\Tenant\PatientController;
use App\Http\Controllers\Tenant\SupplierController;
use App\Http\Controllers\Tenant\ServiceController;
use App\Http\Controllers\Tenant\ProductController;
use App\Http\Controllers\Tenant\RoleController;
use App\Http\Controllers\Tenant\DoctorController;
use App\Http\Controllers\Tenant\UserController;
use App\Http\Controllers\Tenant\QuoteController;
use App\Http\Controllers\Tenant\InvoiceController;
use App\Http\Controllers\Tenant\InvoicePrefixController;
use App\Http\Controllers\Tenant\GeneralSettingController;
use App\Http\Controllers\Tenant\CurrencySettingController;
use App\Http\Controllers\Tenant\ApplicationFormController;
use App\Http\Controllers\Tenant\MedicineController;
use App\Http\Controllers\Tenant\PrescriptionController;
use App\Http\Controllers\Tenant\CashDepositController;
use App\Http\Controllers\Tenant\ClinicTargetController;
use App\Http\Controllers\Tenant\DoctorTargetController;
use App\Http\Controllers\Tenant\PaymentController;
use App\Http\Controllers\Tenant\PaymentMethodController;
use App\Http\Controllers\Tenant\ServiceCategoryController;
use App\Http\Controllers\Tenant\ProductCategoryController;
use App\Http\Controllers\Tenant\Api\ToothFindingController as ApiToothFindingController;
use App\Http\Controllers\Tenant\Api\DentalConditionController as ApiDentalConditionController;
use App\Http\Controllers\Tenant\Api\PatientController as ApiPatientController;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Scoped strictly to tenant domains.
| Tenancy identification is enforced via InitializeTenancyByDomain.
| Central domains are blocked via PreventAccessFromCentralDomains.
|
*/

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
    \App\Http\Middleware\CheckTenantMaintenanceMode::class,
    \App\Http\Middleware\SetTenantAuthGuard::class,
])->group(function () {

    Route::middleware([
        'auth:tenant,sanctum,web',
    ])->group(function () {
        // Tenant Dashboard
        Route::get('/dashboard', [TenantDashboardController::class, 'index'])->name('tenant.dashboard');

        // Logs
        Route::get('/logs', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index'])->name('tenant.logs');

        // Patient Visit Registration (Main Reference UI)
        Route::get('/visits', [ReceptionController::class, 'index'])->name('tenant.visits.index');
        Route::get('/visits/{reception}', [ReceptionController::class, 'show'])->name('tenant.visits.show');
        Route::get('/visits/{reception}/overview', [ReceptionController::class, 'overview'])->name('tenant.visits.overview');
        Route::get('/visits/{reception}/intake-form', [ReceptionController::class, 'intakeForm'])->name('tenant.visits.intake-form');
        Route::get('/visits/{reception}/assessment', [ReceptionController::class, 'assessment'])->name('tenant.visits.assessment');
        Route::get('/visits/{reception}/service-product', [ReceptionController::class, 'serviceProduct'])->name('tenant.visits.service-product');
        Route::get('/visits/{reception}/all-services', [ReceptionController::class, 'allServices'])->name('tenant.visits.all-services');
        Route::get('/visits/{reception}/prescription', [ReceptionController::class, 'prescription'])->name('tenant.visits.prescription');
        Route::get('/visits/{reception}/treatment-procedure', [ReceptionController::class, 'treatmentProcedure'])->name('tenant.visits.treatment-procedure');
        Route::get('/visits/{reception}/billing', [ReceptionController::class, 'billing'])->name('tenant.visits.billing');
        Route::get('/visits/{reception}/appointment', [ReceptionController::class, 'appointment'])->name('tenant.visits.appointment');
        Route::post('/visits/{reception}/appointments', [AppointmentController::class, 'store'])->name('tenant.visits.appointments.store');
        Route::put('/visits/{reception}/appointments/{appointment}', [AppointmentController::class, 'update'])->name('tenant.visits.appointments.update');
        Route::delete('/visits/{reception}/appointments/{appointment}', [AppointmentController::class, 'destroy'])->name('tenant.visits.appointments.destroy');
        Route::get('/register', [ReceptionController::class, 'create'])->name('tenant.visit.create');
        Route::post('/register', [ReceptionController::class, 'store'])->name('tenant.visit.store');

        // Medical Intake Form (linked to the reception created during registration)
        Route::get('/receptions/{reception}/intake-form', [IntakeFormController::class, 'edit'])->name('tenant.intake-forms.edit');
        Route::put('/receptions/{reception}/intake-form', [IntakeFormController::class, 'update'])->name('tenant.intake-forms.update');
        Route::post('/receptions/{reception}/intake-form', [IntakeFormController::class, 'update'])->name('tenant.intake-forms.update-post');

        // Interactive Odontogram
        Route::get('/dental', [DentalViewController::class, 'index'])->name('dental.index');
        Route::get('/dental/{dentalChart}', [DentalViewController::class, 'show'])->name('dental.show');

        // Dental Diagnostic Conditions
        Route::resource('dental-conditions', DentalConditionController::class);

        // Patients Directory
        Route::resource('patients', PatientController::class);
        Route::post('patients/{patient}', [PatientController::class, 'update'])->name('patients.update-post');

        // Hospital Suppliers
        Route::resource('suppliers', SupplierController::class);

        // Hospital Services
        Route::resource('services', ServiceController::class);

        // Hospital Service Categories
        Route::resource('service-categories', ServiceCategoryController::class);

        // Hospital Product Categories
        Route::resource('product-categories', ProductCategoryController::class);

        // Hospital Products
        Route::resource('products', ProductController::class);

        // Roles & Permissions
        Route::resource('roles', RoleController::class);

        // Tenant Doctors
        Route::resource('doctors', DoctorController::class);
        Route::post('doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update-post');

        // Tenant Users
        Route::resource('users', UserController::class);
        Route::post('users/{user}', [UserController::class, 'update'])->name('users.update-post');

        // Quote Management
        Route::resource('quotes', QuoteController::class);
        Route::get('/quotes/{quote}/print', [QuoteController::class, 'print'])->name('quotes.print');
        Route::post('/quotes/{quote}/items/approve-selected', [QuoteController::class, 'approveSelectedItems'])->name('quotes.items.approve-selected');
        Route::post('/quotes/{quote}/items/reject-selected', [QuoteController::class, 'rejectSelectedItems'])->name('quotes.items.reject-selected');
        Route::post('/quotes/{quote}/items/{item}/approve', [QuoteController::class, 'approveItem'])->name('quotes.items.approve');
        Route::post('/quotes/{quote}/items/{item}/reject', [QuoteController::class, 'rejectItem'])->name('quotes.items.reject');
        Route::post('/quotes/{quote}/items', [QuoteController::class, 'addItem'])->name('quotes.items.add');

        // Invoice & Billing
        Route::resource('invoices', InvoiceController::class);
        Route::get('/tenant/invoices', [InvoiceController::class, 'index'])->name('tenant.invoices.index');
        Route::get('/invoices/{invoice}/print', [InvoiceController::class, 'print'])->name('invoices.print');
        Route::get('/invoices/{invoice}/payment-history', [InvoiceController::class, 'paymentHistory'])->name('tenant.invoices.payment-history');
        Route::post('/invoices/{invoice}/payments', [InvoiceController::class, 'storePayment'])->name('tenant.invoices.payments.store');
        Route::get('/invoices/{invoice}/statement', [InvoiceController::class, 'statement'])->name('tenant.invoices.statement');
        // Payments
        Route::get('/payments', [PaymentController::class, 'index'])->name('tenant.payments.index');
        Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('tenant.payments.destroy');
        Route::get('/payments/{payment}/print', [PaymentController::class, 'printReceipt'])->name('tenant.payments.print');
        Route::get('/api/payments/patients-search', [PaymentController::class, 'searchPatients'])->name('tenant.payments.patients-search');
        Route::get('/api/invoices/patients-search', [InvoiceController::class, 'searchPatients'])->name('tenant.invoices.patients-search');
        Route::get('/api/quotes/patients-search', [\App\Http\Controllers\Tenant\QuoteController::class, 'searchPatients'])->name('tenant.quotes.patients-search');

        // Other Income (Transaction)
        Route::resource('other-income', \App\Http\Controllers\Tenant\OtherIncomeController::class)->only(['index', 'store', 'update', 'destroy']);

        // Salary (H.R Payroll)
        Route::resource('salaries', \App\Http\Controllers\Tenant\SalaryController::class)->only(['index', 'store', 'update', 'destroy']);

        // Bonus (H.R Payroll)
        Route::resource('bonuses', \App\Http\Controllers\Tenant\BonusController::class)->only(['index', 'store', 'update', 'destroy']);

        // Payroll (H.R Payroll)
        Route::resource('payrolls', \App\Http\Controllers\Tenant\PayrollController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('/payrolls/{payroll}/print', [\App\Http\Controllers\Tenant\PayrollController::class, 'print'])->name('payrolls.print');

        // Payroll Report (H.R Payroll)
        Route::get('/payroll-report', [\App\Http\Controllers\Tenant\PayrollReportController::class, 'index'])->name('payroll-report.index');
        Route::get('/payroll-report/print', [\App\Http\Controllers\Tenant\PayrollReportController::class, 'print'])->name('payroll-report.print');
        Route::get('/payroll-report/export', [\App\Http\Controllers\Tenant\PayrollReportController::class, 'export'])->name('payroll-report.export');

        // Deduction (H.R Payroll)
        Route::resource('deductions', \App\Http\Controllers\Tenant\DeductionController::class)->only(['index', 'store', 'update', 'destroy']);

        // Deduction Type (H.R Payroll)
        Route::resource('deduction-types', \App\Http\Controllers\Tenant\DeductionTypeController::class)->only(['index', 'store', 'update', 'destroy']);

        // Commission (H.R Payroll)
        Route::resource('commissions', \App\Http\Controllers\Tenant\CommissionController::class)->only(['index', 'store', 'update', 'destroy']);

        // Overtime (H.R Payroll)
        Route::resource('overtimes', \App\Http\Controllers\Tenant\OvertimeController::class)->only(['index', 'store', 'update', 'destroy']);

        // Expense (Transaction)
        Route::resource('expenses', \App\Http\Controllers\Tenant\ExpenseController::class)->only(['index', 'store', 'update', 'destroy']);

        // Depreciation (Transaction)
        Route::resource('depreciations', \App\Http\Controllers\Tenant\DepreciationController::class)->only(['index', 'store', 'update', 'destroy']);

        // Cash Deposits (Accounting)
        Route::prefix('cash-deposits')->name('cash-deposits.')->group(function () {
            Route::get('/', [CashDepositController::class, 'index'])->name('index');
            Route::post('/', [CashDepositController::class, 'store'])->name('store');
            Route::get('/patient-search', [CashDepositController::class, 'patientSearch'])->name('patient-search');
            Route::get('/patient-details/{patient_id}', [CashDepositController::class, 'patientDetails'])->name('patient-details');
            Route::get('/credit-balance', [CashDepositController::class, 'getCreditBalance'])->name('credit-balance');
            Route::get('/{fundTransfer}', [CashDepositController::class, 'show'])->name('show');
            Route::put('/{fundTransfer}', [CashDepositController::class, 'update'])->name('update');
            Route::delete('/{fundTransfer}', [CashDepositController::class, 'destroy'])->name('destroy');
            Route::post('/{fundTransfer}/verify', [CashDepositController::class, 'verify'])->name('verify');
            Route::get('/{fundTransfer}/print', [CashDepositController::class, 'print'])->name('print');
        });

        // Legacy Cash Deposit Route Aliases
        Route::post('/cash-deposit/store', [CashDepositController::class, 'store'])->name('cash-deposit.store');
        Route::get('/cash-deposit/{patient_id}', [CashDepositController::class, 'patientDetails'])->name('cash-deposit.show');

        // General Settings
        Route::get('settings/general', [GeneralSettingController::class, 'index'])->name('settings.general.index');
        Route::post('settings/general', [GeneralSettingController::class, 'updateClinicInfo'])->name('settings.general.update-clinic');
        Route::post('settings/general/doctor-except', [GeneralSettingController::class, 'updateDoctorExcept'])->name('settings.general.update-doctor-except');

        // Currency Settings
        Route::get('settings/currency', [CurrencySettingController::class, 'index'])->name('settings.currency.index');
        Route::post('settings/currency', [CurrencySettingController::class, 'update'])->name('settings.currency.update');

        // Appointment Settings
        Route::get('settings/appointment-settings', [\App\Http\Controllers\Tenant\AppointmentSettingController::class, 'index'])->name('settings.appointment-settings.index');
        Route::post('settings/appointment-settings', [\App\Http\Controllers\Tenant\AppointmentSettingController::class, 'update'])->name('settings.appointment-settings.update');

        // Invoice Prefix Settings
        Route::resource('settings/invoice-prefixes', InvoicePrefixController::class)->names('settings.invoice-prefixes');

        // Payment Method Settings
        Route::resource('settings/payment-methods', PaymentMethodController::class)->names('settings.payment-methods');
        Route::post('settings/payment-methods/{payment_method}', [PaymentMethodController::class, 'update'])->name('settings.payment-methods.update-post');

        // Print Settings
        Route::get('settings/print-settings', [\App\Http\Controllers\Tenant\PrintSettingController::class, 'index'])->name('settings.print-settings.index');
        Route::post('settings/print-settings', [\App\Http\Controllers\Tenant\PrintSettingController::class, 'update'])->name('settings.print-settings.update');

        // Payment Settings
        Route::get('settings/payment-settings', [\App\Http\Controllers\Tenant\PaymentSettingController::class, 'index'])->name('settings.payment-settings.index');
        Route::post('settings/payment-settings', [\App\Http\Controllers\Tenant\PaymentSettingController::class, 'update'])->name('settings.payment-settings.update');

        // Expense Category Settings
        Route::resource('settings/expense-categories', \App\Http\Controllers\Tenant\ExpenseCategoryController::class)->except(['show', 'create', 'edit'])->names('settings.expense-categories');

        // Income Category Settings
        Route::resource('settings/income-categories', \App\Http\Controllers\Tenant\IncomeCategoryController::class)->except(['show', 'create', 'edit'])->names('settings.income-categories');

        // Value List Settings
        Route::resource('settings/value-lists', \App\Http\Controllers\Tenant\ValueListController::class)->except(['show', 'create', 'edit'])->names('settings.value-lists');

        // Disease Settings
        Route::resource('settings/diseases', \App\Http\Controllers\Tenant\DiseaseController::class)->except(['show', 'create', 'edit'])->names('settings.diseases');

        // Application Form Settings
        Route::get('settings/application-forms', [ApplicationFormController::class, 'index'])->name('settings.application-forms.index');
        Route::get('settings/application-forms/print/{formType}', [ApplicationFormController::class, 'print'])->name('settings.application-forms.print');
        Route::get('settings/application-forms/data/{formType}', [ApplicationFormController::class, 'data'])->name('settings.application-forms.data');
        Route::post('settings/application-forms/save/{formType}', [ApplicationFormController::class, 'store'])->name('settings.application-forms.save');

        // Medicine Settings / Management
        Route::resource('medicines', MedicineController::class)->except(['show']);

        // Prescription Management
        Route::get('/prescriptions/{prescription}/print', [PrescriptionController::class, 'print'])->name('prescriptions.print');
        Route::get('/prescriptions/patient-histories/{patient}', [PrescriptionController::class, 'patientHistories'])->name('prescriptions.patient-histories');
        Route::resource('prescriptions', PrescriptionController::class);

        // Appointment Management
        Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::post('/appointments', [AppointmentController::class, 'storeStandalone'])->name('appointments.store');
        Route::put('/appointments/{appointment}', [AppointmentController::class, 'updateStandalone'])->name('appointments.update');
        Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroyStandalone'])->name('appointments.destroy');

        // Target Management — Clinic and Doctor
        Route::prefix('targets')->name('targets.')->group(function () {
            Route::resource('clinic', ClinicTargetController::class)->names('clinic');
            Route::resource('doctor', DoctorTargetController::class)->names('doctor');
        });

        // API Endpoints for Frontend Interactive Chart & AJAX
        Route::prefix('api')->name('api.')->group(function () {
            Route::get('medicines', function () {
                return response()->json(\App\Models\Tenant\Medicine::orderBy('name')->get(['id', 'name']));
            })->name('medicines.list');
            Route::get('patients/search', [ReceptionController::class, 'searchPatients'])->name('patients.search');
            Route::post('patients/quick-create', [ReceptionController::class, 'quickCreatePatient'])->name('patients.quick-create');
            Route::get('patients/{patient}/invoices', [ReceptionController::class, 'getPatientInvoices'])->name('patients.invoices');
            Route::get('address/provinces', [SupplierController::class, 'getProvinces'])->name('address.provinces');
            Route::get('address/districts/{provinceId}', [SupplierController::class, 'getDistricts'])->name('address.districts');
            Route::get('address/communes/{districtId}', [SupplierController::class, 'getCommunes'])->name('address.communes');
            Route::get('address/villages/{communeId}', [SupplierController::class, 'getVillages'])->name('address.villages');
            Route::apiResource('patients', ApiPatientController::class);
            Route::apiResource('tooth-findings', ApiToothFindingController::class);
            Route::apiResource('dental-conditions', ApiDentalConditionController::class);
        });
    });
});
