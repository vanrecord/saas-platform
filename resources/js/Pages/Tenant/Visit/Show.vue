<template>
  <TenantLayout>
    <Head :title="`Visit ${reception.reception_number || reception.id}`" />

    <div class="px-4 py-4">
      <jet-banner />

      <!-- Breadcrumb -->
      <nav class="flex pt-4 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li class="inline-flex items-center">
            <Link :href="route('tenant.dashboard')" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
              <svg class="mr-2 w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
              </svg>
              {{ tm('Home') || 'Home' }}
            </Link>
          </li>
          <li>
            <div class="flex items-center">
              <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
              </svg>
              <Link :href="route('tenant.visits.index')" class="ml-1 text-sm font-medium text-gray-700 hover:text-gray-900 md:ml-2 dark:text-gray-400 dark:hover:text-white">
                {{ tm('Visit') || 'Visit' }}
              </Link>
            </div>
          </li>
          <li>
            <div class="flex items-center">
              <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
              </svg>
              <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2 dark:text-gray-300">
                {{ reception.reception_number || ('Visit #' + reception.id) }}
              </span>
            </div>
          </li>
        </ol>
      </nav>

      <!-- Patient Information -->
      <section class="bg-white dark:bg-darker rounded-xl shadow-xs border border-slate-200 dark:border-slate-700 overflow-hidden mb-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 px-5 py-4 border-b border-slate-100 dark:border-slate-700 bg-slate-50/70 dark:bg-dark/60">
          <div class="flex items-center gap-3 min-w-0">
            <div class="w-11 h-11 rounded-full bg-[#0D63D6] text-white flex items-center justify-center font-bold text-sm flex-shrink-0 shadow-xs">
              {{ patientInitials }}
            </div>
            <div class="min-w-0">
              <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 dark:text-white truncate">
                {{ patientInfo.name || '-' }}
              </h1>
              <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                {{ patientSummary }}
              </p>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-2 text-[11px]">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-blue-50 text-[#0D63D6] border border-blue-200 font-bold">
              {{ reception.reception_number || ('Visit #' + reception.id) }}
            </span>
            <span
              v-if="doctorName && doctorName !== '-'"
              class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-700 border border-slate-200 font-semibold"
              :title="doctorName"
            >
              <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
              {{ doctorName }}
            </span>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200 font-semibold">
              {{ formatDate(reception.reception_date) }}
            </span>
            <span v-if="reception.visit_type" class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 font-semibold">
              {{ reception.visit_type }}
            </span>
          </div>
        </div>
      </section>

      <!-- Tabs -->
      <section class="bg-white dark:bg-darker rounded-xl shadow-xs border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="border-b border-gray-200 dark:border-gray-700 bg-gray-50/70 dark:bg-dark/60 px-4 sm:px-6">
          <nav v-if="hasTabAccess" class="-mb-px flex space-x-4 sm:space-x-8 overflow-x-auto" role="tablist" aria-label="Visit tabs">
            <template v-for="tab in visitTabs" :key="tab.key">
              <Link
                v-if="tabPermissions[tab.key]"
                :href="route(tab.routeName, reception.id)"
                role="tab"
                :aria-selected="currentTab === tab.key"
                :class="[
                  currentTab === tab.key
                    ? 'border-primary text-primary font-bold'
                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-200',
                  'whitespace-nowrap py-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2 cursor-pointer'
                ]"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="tab.icon" />
                </svg>
                <span>{{ tab.label }}</span>
              </Link>
            </template>
          </nav>
        </div>

        <div v-if="!hasTabAccess" class="p-6 text-center">
          <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
            You do not have permission to view any tabs for this visit.
          </p>
          <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
            Ask an administrator to grant one of the Visit tab permissions to your role.
          </p>
        </div>

        <!-- Overview tab -->
        <div v-if="tabPermissions['overview']" v-show="currentTab === 'overview'" class="p-4 sm:p-6" role="tabpanel">
          <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 space-y-5">
              <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-darker p-5">
                <h3 class="text-base font-bold text-slate-800 dark:text-white">
                  {{ tm('Visit_Summary') || 'Visit Summary' }}
                </h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4 text-xs">
                  <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Visit No.</dt>
                    <dd class="mt-0.5 text-sm font-bold text-slate-800 dark:text-slate-100">{{ reception.reception_number || ('Visit #' + reception.id) }}</dd>
                  </div>
                  <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Visit Date</dt>
                    <dd class="mt-0.5 text-sm font-bold text-slate-800 dark:text-slate-100">{{ formatDate(reception.reception_date) }}</dd>
                  </div>
                  <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Visit Type</dt>
                    <dd class="mt-0.5 text-sm font-bold text-slate-800 dark:text-slate-100">{{ reception.visit_type || '-' }}</dd>
                  </div>
                  <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Status</dt>
                    <dd class="mt-0.5">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800">
                        {{ reception.status || 'registered' }}
                      </span>
                    </dd>
                  </div>
                  <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Doctor</dt>
                    <dd class="mt-0.5 text-sm font-bold text-slate-800 dark:text-slate-100">{{ doctorName }}</dd>
                  </div>
                  <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Registered By</dt>
                    <dd class="mt-0.5 text-sm font-bold text-slate-800 dark:text-slate-100">{{ reception.creator?.name || '-' }}</dd>
                  </div>
                </dl>
              </div>

              <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-darker p-5">
                <h3 class="text-base font-bold text-slate-800 dark:text-white">
                  {{ tm('Clinical_Notes') || 'Clinical Notes' }}
                </h3>
                <div class="mt-4 space-y-4 text-xs">
                  <div>
                    <span class="block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Chief Complaint</span>
                    <p class="mt-1 text-sm text-slate-700 dark:text-slate-300 whitespace-pre-line">{{ reception.chief_complaint || '-' }}</p>
                  </div>
                  <div>
                    <span class="block text-[11px] font-semibold uppercase tracking-wide text-slate-400">Notes</span>
                    <p class="mt-1 text-sm text-slate-700 dark:text-slate-300 whitespace-pre-line">{{ reception.notes || '-' }}</p>
                  </div>
                </div>
              </div>
            </div>

            <div class="space-y-5">
              <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-darker p-5">
                <h3 class="text-base font-bold text-slate-800 dark:text-white">
                  {{ tm('Patient_Information') || 'Patient Information' }}
                </h3>
                <dl class="mt-4 space-y-3 text-xs">
                  <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Name</dt>
                    <dd class="mt-0.5 text-sm font-bold text-slate-800 dark:text-slate-100">{{ patientInfo.name || '-' }}</dd>
                  </div>
                  <div class="grid grid-cols-2 gap-3">
                    <div>
                      <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Gender</dt>
                      <dd class="mt-0.5 text-sm font-semibold text-slate-700 dark:text-slate-300">{{ formatGender(patientInfo.gender) }}</dd>
                    </div>
                    <div>
                      <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Age</dt>
                      <dd class="mt-0.5 text-sm font-semibold text-slate-700 dark:text-slate-300">{{ patientInfo.age || '-' }}</dd>
                    </div>
                  </div>
                  <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Patient Code</dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-700 dark:text-slate-300">{{ patientInfo.patient_code || '-' }}</dd>
                  </div>
                  <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Phone</dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-700 dark:text-slate-300">{{ patientInfo.phone || '-' }}</dd>
                  </div>
                </dl>
              </div>

              <div v-if="invoice" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-darker p-5">
                <h3 class="text-base font-bold text-slate-800 dark:text-white">
                  {{ tm('Invoice') || 'Invoice' }}
                </h3>
                <dl class="mt-4 space-y-3 text-xs">
                  <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Invoice No.</dt>
                    <dd class="mt-0.5 text-sm font-bold text-[#0D63D6]">{{ invoice.invoice_number_formatted || invoice.invoice_number || ('#' + invoice.id) }}</dd>
                  </div>
                  <div class="grid grid-cols-2 gap-3">
                    <div>
                      <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Total</dt>
                      <dd class="mt-0.5 text-sm font-bold text-slate-800 dark:text-slate-100">{{ formatMoney(invoice.total) }}</dd>
                    </div>
                    <div>
                      <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Balance</dt>
                      <dd class="mt-0.5 text-sm font-bold text-red-600 dark:text-red-400">{{ formatMoney(invoice.balance) }}</dd>
                    </div>
                  </div>
                  <div>
                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-slate-400">Status</dt>
                    <dd class="mt-0.5 text-sm font-semibold text-slate-700 dark:text-slate-300">{{ invoice.status_label || '-' }}</dd>
                  </div>
                </dl>
                <Link
                  v-if="tabPermissions['billing']"
                  :href="route('tenant.visits.billing', reception.id)"
                  class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-[#0D63D6] hover:underline"
                >
                  {{ tm('View_Billing') || 'View Billing' }}
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                  </svg>
                </Link>
              </div>
            </div>
          </div>
        </div>

        <!-- Intake Form tab -->
        <div v-if="tabPermissions['intake-form']" v-show="currentTab === 'intake-form'" class="p-4 sm:p-6" role="tabpanel">
          <VisitIntakeForm
            v-if="currentTab === 'intake-form'"
            :reception="reception"
            :intake-form="intakeForm"
            @saved="onIntakeFormSaved"
          />
        </div>

        <!-- Assessment tab -->
        <div v-if="tabPermissions['assessment']" v-show="currentTab === 'assessment'" class="p-4 sm:p-6" role="tabpanel">
          <VisitAssessmentForm
            v-if="currentTab === 'assessment'"
            :reception="reception"
            :intake-form="intakeForm"
            @saved="onAssessmentSaved"
          />
        </div>

        <!-- Service/Product tab (invoice form) -->
        <div v-if="tabPermissions['service-product']" v-show="currentTab === 'service-product'" class="p-4 sm:p-6" role="tabpanel">
          <!-- Existing invoice: reuse the existing Edit Invoice form -->
          <VisitInvoiceForm
            v-if="invoice && canEditInvoice"
            :invoice="invoice"
            :reception-id="reception.id"
            :view-all-services-url="route('tenant.visits.all-services', reception.id)"
            :initial-doctor-id="reception.doctor_id || ''"
            :lock-patient="true"
            :patients="patients"
            :doctors="doctors"
            :assistants="assistants"
            :requesters="requesters"
            :current-user-id="currentUserId"
            :services="services"
            :products="products"
            :conditions="conditions"
            :medicines="medicines"
          />

          <!-- No invoice yet: reuse the existing Create Invoice form -->
          <VisitInvoiceForm
            v-else-if="!invoice && canCreateInvoice"
            :initial-patient="patientInfo"
            :reception-id="reception.id"
            :initial-visit-type="reception.visit_type || 'initial'"
            :initial-doctor-id="reception.doctor_id"
            :initial-employee-id="reception.employee_id || ''"
            :initial-chief-complaint="reception.chief_complaint || ''"
            :lock-patient="true"
            :suggested-invoice-number="suggestedInvoiceNumber"
            :default-prefix="defaultPrefix"
            :exchange-rate="exchangeRate"
            :patients="patients"
            :doctors="doctors"
            :assistants="assistants"
            :requesters="requesters"
            :current-user-id="currentUserId"
            :services="services"
            :products="products"
            :conditions="conditions"
            :medicines="medicines"
          />

          <div v-else-if="invoice" class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/40 p-6 text-center">
            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
              You do not have permission to edit this invoice.
            </p>
            <div v-if="canViewInvoice" class="mt-3 flex items-center justify-center gap-3">
              <Link :href="route('invoices.show', invoice.id)" class="px-3 py-1.5 rounded-lg bg-primary text-white text-xs font-bold">
                View Invoice
              </Link>
              <a :href="route('invoices.print', invoice.id)" target="_blank" class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-700 text-xs font-bold">
                Print Invoice
              </a>
            </div>
          </div>

          <div v-else class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/40 p-6 text-center">
            <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">
              You do not have permission to create an invoice for this visit.
            </p>
          </div>
        </div>

        <!-- Prescription tab -->
        <div v-if="tabPermissions['prescription']" v-show="currentTab === 'prescription'" class="p-4 sm:p-6" role="tabpanel">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-800 dark:text-white">
              {{ tm('Prescription') || 'Prescription' }}
            </h3>
            <button
              v-if="can(['all', 'prescription:create'])"
              type="button"
              @click="openPrescriptionModal"
              class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-[#00c0ef] hover:bg-[#00acd6] text-white text-xs font-bold rounded shadow-xs transition cursor-pointer"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
              </svg>
              <span>{{ tm('Add_Prescription') || '+ Add Prescription' }}</span>
            </button>
          </div>

          <Table v-if="currentTab === 'prescription' && prescriptions" :resource="prescriptions">
            <!-- 1. Action Column (Print, Edit, Delete) -->
            <template #cell(actions)="{ item: prescription }">
              <div class="flex items-center gap-1.5">
                <!-- Print Action -->
                <Link
                  :href="route('prescriptions.print', prescription.id)"
                  class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-slate-700 hover:text-blue-600 bg-slate-100 hover:bg-blue-50 dark:bg-slate-800 dark:text-slate-300 dark:hover:text-blue-400 rounded transition"
                  title="Print Prescription"
                >
                  <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zM7 9V5a2 2 0 012-2h6a2 2 0 012 2v4" />
                  </svg>
                  <span>{{ tm('Print') || 'Print' }}</span>
                </Link>

                <!-- Edit Action -->
                <button
                  v-if="can(['all', 'prescription:edit'])"
                  type="button"
                  @click="openEditPrescriptionModal(prescription)"
                  class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-indigo-700 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/40 dark:text-indigo-300 rounded transition cursor-pointer"
                  title="Edit Prescription"
                >
                  <PencilAltIcon class="w-3.5 h-3.5 text-indigo-600 dark:text-indigo-400" />
                  <span>{{ tm('Edit') || 'Edit' }}</span>
                </button>

                <!-- Delete Action -->
                <button
                  v-if="can(['all', 'prescription:delete'])"
                  type="button"
                  @click="destroy(route('prescriptions.destroy', prescription.id))"
                  class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-red-700 hover:text-red-900 bg-red-50 hover:bg-red-100 dark:bg-red-950/40 dark:text-red-300 rounded transition cursor-pointer"
                  title="Delete Prescription"
                >
                  <TrashIcon class="w-3.5 h-3.5 text-red-600 dark:text-red-400" />
                  <span>{{ tm('Delete') || 'Delete' }}</span>
                </button>
              </div>
            </template>

            <!-- 2. ID Column -->
            <template #cell(id)="{ item: prescription }">
              <span class="font-mono text-xs font-bold text-slate-800 dark:text-slate-200">
                #{{ prescription.id }}
              </span>
            </template>

            <!-- 3. Patient Column -->
            <template #cell(patient)="{ item: prescription }">
              <div class="flex flex-col">
                <span class="font-semibold text-slate-900 dark:text-slate-100 text-xs">
                  {{ prescription.patient ? `${prescription.patient.firstname || ''} ${prescription.patient.lastname || ''}`.trim() : '-' }}
                </span>
                <span v-if="prescription.patient && prescription.patient.id_number" class="text-[11px] font-mono text-slate-500 dark:text-slate-400">
                  ID: {{ prescription.patient.id_number }}
                </span>
              </div>
            </template>

            <!-- 4. Prescription Column (Information / Medicine Summary) -->
            <template #cell(prescription)="{ item: prescription }">
              <span class="text-xs text-slate-700 dark:text-slate-300 line-clamp-2 max-w-md font-khmer">
                {{ prescription.summary || prescription.prescription || '-' }}
              </span>
            </template>

            <!-- 5. Date Column -->
            <template #cell(created_at)="{ item: prescription }">
              <span class="text-xs text-slate-600 dark:text-slate-400 whitespace-nowrap">
                {{ prescription.created_at ? new Date(prescription.created_at).toLocaleDateString() : '-' }}
              </span>
            </template>
          </Table>
        </div>

        <!-- Treatment Procedure tab: tab only for now -->
        <div v-if="tabPermissions['treatment-procedure']" v-show="currentTab === 'treatment-procedure'" class="p-6" role="tabpanel">
          <div class="rounded-xl border border-dashed border-slate-300 dark:border-slate-600 bg-slate-50/60 dark:bg-slate-800/30 p-10 text-center">
            <svg class="w-10 h-10 mx-auto text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.077 10.1c-.783-.57-.38-1.81.588-1.81h4.915a1 1 0 00.95-.69l1.519-4.674z" />
            </svg>
            <h3 class="mt-3 text-sm font-bold text-slate-700 dark:text-slate-200">
              {{ tm('Treatment_Procedure') || 'Treatment Procedure' }}
            </h3>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
              This tab is reserved for the future treatment procedure workflow.
            </p>
          </div>
        </div>

        <!-- Billing tab -->
        <div v-if="tabPermissions['billing']" v-show="currentTab === 'billing'" class="p-4 sm:p-6" role="tabpanel">
          <template v-if="invoice">
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-5">
              <!-- Invoice items -->
              <div class="lg:col-span-3 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-darker p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                  <h3 class="text-lg font-bold text-slate-900 dark:text-white">Invoice items</h3>
                  <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-semibold">
                    {{ invoice.invoice_number_formatted || invoice.invoice_number || ('#' + invoice.id) }}
                  </span>
                </div>

                <div class="overflow-x-auto">
                  <table class="w-full text-left text-sm">
                    <thead>
                      <tr class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 text-xs font-semibold">
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Description</th>
                        <th class="py-3 px-4">Tooth</th>
                        <th class="py-3 px-4 text-center">Qty</th>
                        <th class="py-3 px-4 text-right">Amount</th>
                      </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                      <tr v-for="(item, index) in billingItems" :key="item.id || index">
                        <td class="py-4 px-4 text-slate-600 dark:text-slate-300 whitespace-nowrap font-mono">{{ formatDateOnly(item.date) }}</td>
                        <td class="py-4 px-4 text-slate-800 dark:text-slate-200">{{ item.description }}</td>
                        <td class="py-4 px-4 text-slate-700 dark:text-slate-300">{{ item.tooth }}</td>
                        <td class="py-4 px-4 text-center text-slate-700 dark:text-slate-300">{{ item.qty }}</td>
                        <td class="py-4 px-4 text-right font-semibold text-slate-800 dark:text-slate-200">{{ formatMoney(item.amount) }}</td>
                      </tr>
                      <tr v-if="!billingItems.length">
                        <td colspan="5" class="py-10 text-center text-xs text-slate-400 italic">No invoice items.</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- Invoice summary -->
              <div class="lg:col-span-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-darker p-6 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                  <h3 class="text-lg font-bold text-slate-900 dark:text-white">Invoice summary</h3>
                  <span
                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold"
                    :class="invoice.status === 3 || invoice.status_label === 'Paid'
                      ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300'
                      : invoice.status === 1 || invoice.status_label === 'Partial'
                      ? 'bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-300'
                      : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'"
                  >
                    {{ invoice.status_label || 'Unpaid' }}
                  </span>
                </div>

                <div class="space-y-3 text-sm">
                  <div class="flex items-center justify-between">
                    <span class="text-slate-600 dark:text-slate-300">Subtotal</span>
                    <span class="font-semibold text-slate-800 dark:text-slate-100">{{ formatMoney(billingSummary.subtotal) }}</span>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="text-slate-600 dark:text-slate-300">Discount</span>
                    <span class="font-semibold text-slate-800 dark:text-slate-100">{{ formatMoney(billingSummary.discount) }}</span>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="text-slate-600 dark:text-slate-300">Paid</span>
                    <span class="font-semibold text-slate-800 dark:text-slate-100">{{ formatMoney(billingSummary.paid) }}</span>
                  </div>
                  <div class="flex items-center justify-between pt-3 border-t border-slate-200 dark:border-slate-700">
                    <span class="font-bold text-slate-900 dark:text-white">Balance</span>
                    <span class="font-bold text-slate-900 dark:text-white">{{ formatMoney(billingSummary.balance) }}</span>
                  </div>
                </div>

                <div v-if="canPayInvoice" class="mt-6 space-y-4">
                  <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">
                      Payment method
                    </label>
                    <select
                      v-model="selectedPaymentMethodId"
                      class="w-full h-11 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600 transition"
                    >
                      <option value="" disabled>{{ billingLoading ? 'Loading...' : 'Select payment method' }}</option>
                      <option v-for="method in paymentMethods" :key="method.id" :value="method.id">
                        {{ method.name }}
                      </option>
                    </select>
                  </div>

                  <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-300 mb-1.5">
                      Payment amount ($)
                    </label>
                    <input
                      v-model="paymentAmount"
                      type="number"
                      min="0"
                      step="0.01"
                      placeholder="Enter amount"
                      class="w-full h-11 px-3 text-sm rounded-lg border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 text-slate-800 dark:text-slate-100 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-600 focus:border-teal-600 transition"
                    />
                  </div>

                  <p v-if="paymentError" class="text-xs font-medium text-red-600 dark:text-red-400">
                    {{ paymentError }}
                  </p>

                  <button
                    type="button"
                    :disabled="paymentSubmitting || billingLoading"
                    @click="submitBillingPayment"
                    class="w-full h-11 rounded-lg bg-[#0f7d8c] hover:bg-[#0c6672] active:bg-[#0a5660] text-white text-sm font-bold shadow-sm transition disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                  >
                    {{ paymentSubmitting ? 'Recording...' : 'Record payment' }}
                  </button>
                </div>
              </div>
            </div>

            <div v-if="canViewInvoice" class="flex items-center justify-end gap-3 mt-5">
              <Link
                :href="route('invoices.show', invoice.id)"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition"
              >
                {{ tm('View_Invoice') || 'View Invoice' }}
              </Link>
              <a
                :href="route('invoices.print', invoice.id)"
                target="_blank"
                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-200 text-xs font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition"
              >
                {{ tm('Print') || 'Print' }}
              </a>
            </div>
          </template>

          <div v-else class="rounded-xl border border-dashed border-slate-300 dark:border-slate-600 bg-slate-50/60 dark:bg-slate-800/30 p-10 text-center">
            <svg class="w-10 h-10 mx-auto text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
            </svg>
            <h3 class="mt-3 text-sm font-bold text-slate-700 dark:text-slate-200">
              {{ tm('Billing') || 'Billing' }}
            </h3>
            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
              No invoice is linked to this visit yet.
            </p>
            <Link
              v-if="tabPermissions['service-product']"
              :href="route('tenant.visits.service-product', reception.id)"
              class="mt-4 inline-flex items-center px-3.5 py-1.5 rounded-lg bg-primary text-white text-xs font-bold"
            >
              {{ tm('Go_to_Service_Product') || 'Go to Service/Product' }}
            </Link>
          </div>
        </div>

        <!-- Appointment tab -->
        <div v-if="tabPermissions['appointment']" v-show="currentTab === 'appointment'" class="p-4 sm:p-6" role="tabpanel">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-slate-800 dark:text-white">
              {{ tm('Appointment') || 'Appointment' }}
            </h3>
            <button
              v-if="can(['all', 'appointment:create']) && !visitAppointmentExists"
              type="button"
              @click="openCreateAppointmentModal"
              class="inline-flex items-center px-4 py-2 bg-primary hover:bg-primary-dark border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest focus:outline-none focus:ring focus:ring-primary shadow-sm transition cursor-pointer"
            >
              + {{ tm('Create_Appointment') || 'Create Appointment' }}
            </button>
          </div>

          <Table v-if="currentTab === 'appointment' && appointments" :resource="appointments">
            <template #cell(actions)="{ item: appointment }">
              <div class="flex items-center gap-1.5">
                <button
                  v-if="can(['all', 'appointment:edit'])"
                  type="button"
                  @click="openEditAppointmentModal(appointment)"
                  class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-indigo-700 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-950/40 dark:text-indigo-300 rounded transition cursor-pointer"
                  title="Edit Appointment"
                >
                  <PencilAltIcon class="w-3.5 h-3.5 text-indigo-600 dark:text-indigo-400" />
                  <span>{{ tm('Edit') || 'Edit' }}</span>
                </button>

                <button
                  v-if="can(['all', 'appointment:delete'])"
                  type="button"
                  @click="destroy(route('tenant.visits.appointments.destroy', [reception.id, appointment.id]))"
                  class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold text-red-700 hover:text-red-900 bg-red-50 hover:bg-red-100 dark:bg-red-950/40 dark:text-red-300 rounded transition cursor-pointer"
                  title="Delete Appointment"
                >
                  <TrashIcon class="w-3.5 h-3.5 text-red-600 dark:text-red-400" />
                  <span>{{ tm('Delete') || 'Delete' }}</span>
                </button>
              </div>
            </template>

            <template #cell(doctor)="{ item: appointment }">
              <span class="text-xs font-medium text-slate-800 dark:text-slate-200">
                {{ appointment.doctor_name || appointment.doctor?.full_name || '-' }}
              </span>
            </template>

            <template #cell(status)="{ item: appointment }">
              <span
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border"
                :class="appointmentStatusBadgeClass(appointment.status_color)"
              >
                {{ appointment.status_label || '-' }}
              </span>
            </template>

            <template #cell(title)="{ item: appointment }">
              <span class="text-xs font-semibold text-slate-800 dark:text-slate-200">
                {{ appointment.title || '-' }}
              </span>
            </template>

            <template #cell(start)="{ item: appointment }">
              <span class="text-xs text-slate-600 dark:text-slate-300 font-mono">
                {{ formatAppointmentDate(appointment.start) }}
              </span>
            </template>

            <template #cell(duration)="{ item: appointment }">
              <span class="text-xs text-slate-700 dark:text-slate-300 font-mono">
                {{ appointment.duration !== null && appointment.duration !== undefined ? `${appointment.duration} min` : '-' }}
              </span>
            </template>

            <template #cell(description)="{ item: appointment }">
              <span class="text-xs text-slate-600 dark:text-slate-400">
                {{ appointment.description || '-' }}
              </span>
            </template>
          </Table>
        </div>
      </section>
    </div>

    <PaymentModal
      v-if="invoice"
      :show="showPaymentModal"
      :invoice-id="invoice.id"
      @close="showPaymentModal = false"
      @payment-saved="onPaymentSaved"
    />

    <AppointmentModal
      :show="showAppointmentModal"
      :reception-id="reception.id"
      :appointment="selectedAppointment"
      :doctors="doctors"
      :statuses="appointmentStatuses"
      :default-doctor-id="reception.doctor_id || ''"
      @close="closeAppointmentModal"
    />

    <PrescriptionModal
      :show="showPrescriptionModal"
      :prescription="selectedPrescription"
      :medicines="availableMedicines"
      :fixed-patient="patientInfo"
      :fixed-medical-history-id="invoice?.id || null"
      :fixed-reception-id="reception.id"
      :hide-medical-history="true"
      :hide-patient-search="true"
      @close="closePrescriptionModal"
      @saved="onPrescriptionSaved"
    />
  </TenantLayout>
</template>

<script>
import TenantLayout from '@/Layouts/TenantLayout.vue'
import { Head, Link } from '@inertiajs/inertia-vue3'
import JetBanner from '@/Jetstream/Banner.vue'
import VisitInvoiceForm from '@/Components/Tenant/VisitInvoiceForm.vue'
import VisitIntakeForm from '@/Components/Tenant/VisitIntakeForm.vue'
import VisitAssessmentForm from '@/Components/Tenant/VisitAssessmentForm.vue'
import PaymentModal from '@/Components/Tenant/PaymentModal.vue'
import AppointmentModal from '@/Components/Tenant/AppointmentModal.vue'
import PrescriptionModal from '@/Components/Tenant/PrescriptionModal.vue'
import { Table } from '@/Components/Datatables'
import Destory from '@/Libs/Action/Delete.vue'
import { PencilAltIcon, TrashIcon } from '@heroicons/vue/solid'
import { useI18n } from 'vue-i18n'
import { lang } from '@/Lang'
import axios from 'axios'

export default {
  mixins: [Destory],
  components: {
    TenantLayout,
    Head,
    Link,
    JetBanner,
    VisitInvoiceForm,
    VisitIntakeForm,
    VisitAssessmentForm,
    PaymentModal,
    AppointmentModal,
    PrescriptionModal,
    Table,
    PencilAltIcon,
    TrashIcon,
  },
  props: {
    activeTab: {
      type: String,
      default: 'service-product',
    },
    tabPermissions: {
      type: Object,
      default: () => ({
        overview: false,
        'intake-form': false,
        assessment: false,
        'service-product': false,
        'treatment-procedure': false,
        prescription: false,
        billing: false,
        appointment: false,
      }),
    },
    intakeForm: {
      type: Object,
      default: null,
    },
    reception: {
      type: Object,
      required: true,
    },
    patientInfo: {
      type: Object,
      required: true,
    },
    invoice: {
      type: Object,
      default: null,
    },
    invoiceExists: {
      type: Boolean,
      default: false,
    },
    canViewInvoice: {
      type: Boolean,
      default: false,
    },
    canEditInvoice: {
      type: Boolean,
      default: false,
    },
    canCreateInvoice: {
      type: Boolean,
      default: false,
    },
    canPayInvoice: {
      type: Boolean,
      default: false,
    },
    suggestedInvoiceNumber: {
      type: String,
      default: '',
    },
    defaultPrefix: {
      type: Object,
      default: null,
    },
    exchangeRate: {
      type: Number,
      default: 4050,
    },
    patients: {
      type: Array,
      default: () => [],
    },
    doctors: {
      type: Array,
      default: () => [],
    },
    assistants: {
      type: Array,
      default: () => [],
    },
    requesters: {
      type: Array,
      default: () => [],
    },
    currentUserId: {
      type: [Number, String],
      default: null,
    },
    services: {
      type: Array,
      default: () => [],
    },
    products: {
      type: Array,
      default: () => [],
    },
    conditions: {
      type: Array,
      default: () => [],
    },
    medicines: {
      type: Array,
      default: () => [],
    },
    prescriptions: {
      type: Object,
      default: null,
    },
    appointments: {
      type: Object,
      default: null,
    },
    visitAppointmentExists: {
      type: Boolean,
      default: false,
    },
    appointmentStatuses: {
      type: Object,
      default: () => ({
        0: 'Requested',
        1: 'Scheduled',
        2: 'Completed',
        3: 'Canceled',
      }),
    },
    appointmentStatusConf: {
      type: Object,
      default: () => ({}),
    },
  },
  setup() {
    const { tm } = useI18n({
      inheritLocale: true,
      messages: lang,
    })
    return { tm }
  },
  data() {
    return {
      showPaymentModal: false,
      showAppointmentModal: false,
      selectedAppointment: null,
      showPrescriptionModal: false,
      selectedPrescription: null,
      localMedicines: [],
      paymentMethods: [],
      selectedPaymentMethodId: '',
      paymentAmount: '',
      paymentSubmitting: false,
      paymentError: '',
      billingLoading: false,
    }
  },
  computed: {
    visitTabs() {
      return [
        {
          key: 'overview',
          label: this.tm('Overview') || 'Overview',
          routeName: 'tenant.visits.overview',
          icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
        },
        {
          key: 'intake-form',
          label: this.tm('Intake_Form') || 'Intake Form',
          routeName: 'tenant.visits.intake-form',
          icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
        },
        {
          key: 'assessment',
          label: this.tm('Assessment') || 'Assessment',
          routeName: 'tenant.visits.assessment',
          icon: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
        },
        {
          key: 'service-product',
          label: `${this.tm('Service')}/${this.tm('Product')}`,
          routeName: 'tenant.visits.service-product',
          icon: 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
        },
        {
          key: 'treatment-procedure',
          label: this.tm('Treatment_Procedure') || 'Treatment Procedure',
          routeName: 'tenant.visits.treatment-procedure',
          icon: 'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.077 10.1c-.783-.57-.38-1.81.588-1.81h4.915a1 1 0 00.95-.69l1.519-4.674z',
        },
        {
          key: 'prescription',
          label: this.tm('Prescription') || 'Prescription',
          routeName: 'tenant.visits.prescription',
          icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
        },
        {
          key: 'billing',
          label: this.tm('Billing') || 'Billing',
          routeName: 'tenant.visits.billing',
          icon: 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z',
        },
        {
          key: 'appointment',
          label: this.tm('Appointment') || 'Appointment',
          routeName: 'tenant.visits.appointment',
          icon: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
        },
      ]
    },
    currentTab() {
      const validTabs = this.visitTabs.map((tab) => tab.key)
      if (validTabs.includes(this.activeTab)) {
        return this.activeTab
      }
      const firstAllowed = this.visitTabs.find((tab) => this.tabPermissions[tab.key])
      return firstAllowed?.key || 'overview'
    },
    doctorName() {
      return this.reception.doctor?.full_name
        || this.reception.doctor?.user?.profile?.full_name
        || this.reception.doctor?.user?.name
        || '-'
    },
    // Tabs the signed-in user is allowed to see. The server resolves these
    // from the Visit menu permissions so the UI and access checks stay in sync.
    hasTabAccess() {
      return Object.values(this.tabPermissions).some(Boolean)
    },
    availableMedicines() {
      if (this.medicines && this.medicines.length > 0) {
        return this.medicines
      }
      return this.localMedicines
    },
    patientInitials() {
      const first = (this.patientInfo.firstname || '').charAt(0)
      const last = (this.patientInfo.lastname || '').charAt(0)
      if (first || last) return `${first}${last}`.toUpperCase()
      const parts = String(this.patientInfo.name || '').trim().split(/\s+/)
      return parts.length > 1
        ? `${parts[0][0]}${parts[1][0]}`.toUpperCase()
        : (parts[0]?.[0] || 'P').toUpperCase()
    },
    patientSummary() {
      const parts = []
      const gender = this.formatGender(this.patientInfo.gender)
      if (gender && gender !== '-') parts.push(gender)
      if (this.patientInfo.age !== null && this.patientInfo.age !== undefined && this.patientInfo.age !== '') {
        parts.push(`${this.patientInfo.age} yrs`)
      }
      if (this.patientInfo.phone) parts.push(this.patientInfo.phone)
      return parts.length ? parts.join(' · ') : '-'
    },
    billingItems() {
      const details = this.invoice?.medical_details || []
      return details.map((detail) => {
        const teeth = (detail.treatment_teeth || [])
          .map((t) => t.teeth_number)
          .filter((t) => t !== null && t !== undefined && t !== '')
        return {
          id: detail.id,
          date: detail.date,
          description: detail.detailable?.name || detail.item_name || `Item #${detail.detailable_id}`,
          tooth: teeth.length ? teeth.join(', ') : '—',
          qty: Number(detail.quantity) || 1,
          amount: Number(detail.amount) || 0,
        }
      })
    },
    billingSummary() {
      const subtotal = Number(this.invoice?.subtotal) || 0
      const total = Number(this.invoice?.total) || 0
      const paid = Number(this.invoice?.paid_usd) || 0
      const discount = Math.max(0, subtotal - total)
      const balance = Number(this.invoice?.balance) || 0
      return { subtotal, discount, total, paid, balance }
    },
  },
  watch: {
    currentTab(val) {
      if (val === 'billing' && this.invoice && this.canPayInvoice) {
        this.loadBillingPaymentInfo()
      }
    },
  },
  mounted() {
    if (this.currentTab === 'billing' && this.invoice && this.canPayInvoice) {
      this.loadBillingPaymentInfo()
    }
  },
  methods: {
    formatGender(gender) {
      if (!gender) return '-'
      const g = String(gender).toLowerCase()
      if (g === 'm' || g === 'male') return 'Male'
      if (g === 'f' || g === 'female') return 'Female'
      return gender
    },
    formatDate(value) {
      if (!value) return '-'
      const date = new Date(value)
      if (Number.isNaN(date.getTime())) return value
      const yyyy = date.getFullYear()
      const mm = String(date.getMonth() + 1).padStart(2, '0')
      const dd = String(date.getDate()).padStart(2, '0')
      const hh = String(date.getHours()).padStart(2, '0')
      const min = String(date.getMinutes()).padStart(2, '0')
      return `${yyyy}-${mm}-${dd} ${hh}:${min}`
    },
    formatDateOnly(value) {
      if (!value) return '-'
      const match = String(value).match(/^(\d{4}-\d{2}-\d{2})/)
      if (match) return match[1]
      const date = new Date(value)
      if (Number.isNaN(date.getTime())) return value
      const yyyy = date.getFullYear()
      const mm = String(date.getMonth() + 1).padStart(2, '0')
      const dd = String(date.getDate()).padStart(2, '0')
      return `${yyyy}-${mm}-${dd}`
    },
    formatMoney(value) {
      const amount = Number(value)
      if (!Number.isFinite(amount)) return '$0.00'
      return `$${amount.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`
    },
    onIntakeFormSaved() {
      if (this.$toast?.success) {
        this.$toast.success('Intake form saved successfully.')
      }
    },
    onAssessmentSaved() {
      if (this.$toast?.success) {
        this.$toast.success('Assessment saved successfully.')
      }
    },
    onPaymentSaved(updatedInvoice) {
      if (updatedInvoice && this.invoice && updatedInvoice.id === this.invoice.id) {
        this.invoice.paid_usd = updatedInvoice.paid_usd
        this.invoice.paid_kh = updatedInvoice.paid_kh
        this.invoice.balance = updatedInvoice.balance
        this.invoice.status = updatedInvoice.status
        this.invoice.status_label = updatedInvoice.status_label
      }
      if (this.$toast?.success) {
        this.$toast.success('Payment recorded successfully.')
      }
    },
    async loadBillingPaymentInfo() {
      if (!this.invoice || !this.canPayInvoice) return
      this.billingLoading = true
      this.paymentError = ''
      try {
        const res = await axios.get(route('tenant.invoices.payment-history', this.invoice.id))
        const data = res.data || {}
        this.paymentMethods = data.payment_methods || []
        const defaultId = data.default_method_id
          || this.paymentMethods.find((m) => m.is_default_payment)?.id
          || this.paymentMethods[0]?.id
          || ''
        this.selectedPaymentMethodId = defaultId
      } catch (e) {
        this.paymentError = 'Failed to load payment methods.'
      } finally {
        this.billingLoading = false
      }
    },
    async submitBillingPayment() {
      this.paymentError = ''
      const amount = Number(this.paymentAmount)
      if (!this.invoice) return
      if (!Number.isFinite(amount) || amount <= 0) {
        this.paymentError = 'Please enter a payment amount.'
        return
      }
      if (!this.selectedPaymentMethodId) {
        this.paymentError = 'Please select a payment method.'
        return
      }
      this.paymentSubmitting = true
      try {
        const now = new Date()
        const today = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`
        const res = await axios.post(route('tenant.invoices.payments.store', this.invoice.id), {
          payment_method_id: Number(this.selectedPaymentMethodId),
          payment_type: 'cash',
          amount,
          date: today,
        })
        this.onPaymentSaved(res.data?.invoice)
        this.paymentAmount = ''
      } catch (e) {
        this.paymentError = e.response?.data?.message
          || (e.response?.data?.errors ? Object.values(e.response.data.errors).flat().join(' ') : '')
          || 'Failed to record payment.'
      } finally {
        this.paymentSubmitting = false
      }
    },
    openCreateAppointmentModal() {
      this.selectedAppointment = null
      this.showAppointmentModal = true
    },
    openEditAppointmentModal(appointment) {
      this.selectedAppointment = appointment
      this.showAppointmentModal = true
    },
    closeAppointmentModal() {
      this.showAppointmentModal = false
      this.selectedAppointment = null
    },
    appointmentStatusBadgeClass(color) {
      switch (color) {
        case 'warning':
          return 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-800'
        case 'success':
          return 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-800'
        case 'danger':
          return 'bg-red-50 text-red-700 border-red-200 dark:bg-red-900/30 dark:text-red-300 dark:border-red-800'
        default:
          return 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700'
      }
    },
    formatAppointmentDate(value) {
      if (!value) return '-'
      const str = String(value)
      if (str.includes('T')) return str.split('T')[0]
      if (str.includes(' ')) return str.split(' ')[0]
      return str
    },
    async ensureMedicinesLoaded() {
      if (!this.availableMedicines || this.availableMedicines.length === 0) {
        try {
          const res = await axios.get('/api/medicines')
          this.localMedicines = res.data || []
        } catch (e) {
          // silent fallback
        }
      }
    },
    async openPrescriptionModal() {
      this.selectedPrescription = null
      await this.ensureMedicinesLoaded()
      this.showPrescriptionModal = true
    },
    async openEditPrescriptionModal(prescription) {
      this.selectedPrescription = { ...prescription }
      await this.ensureMedicinesLoaded()
      this.showPrescriptionModal = true
    },
    closePrescriptionModal() {
      this.showPrescriptionModal = false
      this.selectedPrescription = null
    },
    onPrescriptionSaved() {
      this.closePrescriptionModal()
      this.$inertia.reload({ preserveScroll: true })
    },
  },
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&display=swap');

.font-khmer {
  font-family: 'Battambang', system-ui, sans-serif;
}
</style>
