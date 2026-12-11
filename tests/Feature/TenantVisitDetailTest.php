<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\Tenant\MedicalHistory;
use App\Models\Tenant\Patient;
use App\Models\Tenant\Reception;
use App\Models\UserTenant;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TenantVisitDetailTest extends TestCase
{
    protected Tenant $tenant;
    protected ?UserTenant $user = null;
    protected ?Patient $patient = null;
    protected ?Reception $reception = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::findOrFail('06fbf6a8-25a1-4139-a3d0-fc8b3c4ecd60');

        tenancy()->initialize($this->tenant);

        $this->user = UserTenant::withoutEvents(function () {
            return UserTenant::create([
                'name' => 'Visit Detail Test Admin',
                'email' => 'visit-detail-smoke@example.test',
                'password' => Hash::make('password123'),
                'active' => true,
                'is_super_admin' => true,
            ]);
        });

        $this->patient = Patient::withoutEvents(function () {
            return Patient::create([
                'id_number' => 990001,
                'firstname' => 'Smoke',
                'lastname' => 'Patient',
                'phone' => '010000000',
                'gender' => 'Female',
                'dob' => '1990-01-15',
            ]);
        });

        $this->reception = Reception::create([
            'reception_number' => '990001',
            'patient_id' => $this->patient->id,
            'reception_date' => now(),
            'visit_type' => 'initial',
            'status' => Reception::REGISTERED,
            'created_by' => $this->user->id,
        ]);
    }

    protected function tearDown(): void
    {
        if (tenancy()->initialized) {
            if ($this->reception) {
                MedicalHistory::whereKey($this->reception->invoice_id)->forceDelete();
                $this->reception->forceDelete();
            }
            if ($this->patient) {
                $this->patient->forceDelete();
            }
            if ($this->user) {
                $this->user->forceDelete();
            }
        }

        if (tenancy()->initialized) {
            tenancy()->end();
        }

        parent::tearDown();
    }

    public function test_visit_detail_renders_patient_and_invoice_tab(): void
    {
        $response = $this->actingAs($this->user, 'tenant')
            ->get("http://dental.tenancy-core.test/visits/{$this->reception->id}");

        $response->assertStatus(200)
            ->assertInertia(fn ($page) => $page
                ->component('Tenant/Visit/Show')
                ->where('patientInfo.name', 'Smoke Patient')
                ->where('patientInfo.gender', 'F')
                ->where('patientInfo.age', Carbon::parse('1990-01-15')->age)
                ->where('patientInfo.patient_code', '990001')
                ->where('invoiceExists', false)
                ->where('canCreateInvoice', true));
    }

    public function test_visit_detail_loads_existing_invoice_in_edit_mode(): void
    {
        $invoice = MedicalHistory::create([
            'patient_id' => $this->patient->id,
            'user_id' => $this->user->id,
            'date' => now(),
            'status' => 1,
            'type' => 'invoice',
        ]);

        $this->reception->update(['invoice_id' => $invoice->id]);

        $response = $this->actingAs($this->user, 'tenant')
            ->get("http://dental.tenancy-core.test/visits/{$this->reception->id}");

        $response->assertStatus(200)
            ->assertInertia(fn ($page) => $page
                ->component('Tenant/Visit/Show')
                ->where('invoiceExists', true)
                ->where('canEditInvoice', true)
                ->where('invoice.id', $invoice->id));
    }

    public function test_creating_invoice_from_visit_links_existing_reception_without_duplicate(): void
    {
        $receptionCount = Reception::count();

        $response = $this->actingAs($this->user, 'tenant')
            ->post('http://dental.tenancy-core.test/invoices', [
                'patient_id' => $this->patient->id,
                'reception_id' => $this->reception->id,
                'date' => now()->toDateString(),
                'visit_type' => 'initial',
                'items' => [
                    [
                        'item_type' => 'service',
                        'detailable_id' => 1,
                        'quantity' => 1,
                        'unit_price' => 25,
                        'cost' => 0,
                        'discount' => 0,
                        'discount_as' => '%',
                    ],
                ],
            ]);

        $response->assertRedirect("http://dental.tenancy-core.test/visits/{$this->reception->id}");

        $this->reception->refresh();
        $this->assertNotNull($this->reception->invoice_id);
        $this->assertSame($receptionCount, Reception::count());
        $this->assertDatabaseHas('receptions', [
            'id' => $this->reception->id,
            'invoice_id' => $this->reception->invoice_id,
        ], 'tenant');
        $this->assertSame($this->patient->id, MedicalHistory::find($this->reception->invoice_id)->patient_id);
    }

    public function test_creating_second_invoice_for_visit_is_rejected(): void
    {
        $this->reception->update([
            'invoice_id' => MedicalHistory::create([
                'patient_id' => $this->patient->id,
                'user_id' => $this->user->id,
                'date' => now(),
                'status' => 1,
                'type' => 'invoice',
            ])->id,
        ]);

        $response = $this->actingAs($this->user, 'tenant')
            ->from("http://dental.tenancy-core.test/visits/{$this->reception->id}")
            ->post('http://dental.tenancy-core.test/invoices', [
                'patient_id' => $this->patient->id,
                'reception_id' => $this->reception->id,
                'date' => now()->toDateString(),
                'visit_type' => 'initial',
                'items' => [
                    [
                        'item_type' => 'service',
                        'detailable_id' => 1,
                        'quantity' => 1,
                        'unit_price' => 10,
                        'cost' => 0,
                        'discount' => 0,
                        'discount_as' => '%',
                    ],
                ],
            ]);

        $response->assertSessionHasErrors('reception_id');
    }

    public function test_visit_detail_tab_routes_activate_corresponding_tabs(): void
    {
        $tabs = [
            'service-product',
            'prescription',
            'treatment-procedure',
            'appointment',
        ];

        foreach ($tabs as $tab) {
            $response = $this->actingAs($this->user, 'tenant')
                ->get("http://dental.tenancy-core.test/visits/{$this->reception->id}/{$tab}");

            $response->assertStatus(200)
                ->assertInertia(fn ($page) => $page
                    ->component('Tenant/Visit/Show')
                    ->where('activeTab', $tab)
                    ->where('patientInfo.name', 'Smoke Patient'));
        }
    }
}
