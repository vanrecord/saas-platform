<template>
  <TenantLayout>
    <Head :title="`Visit ${reception.reception_number || reception.id}`" />

    <div class="px-4 py-4 max-w-7xl mx-auto">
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
                {{ tm('Patient_Information') || 'Patient Information' }}
              </p>
            </div>
          </div>

          <div class="flex flex-wrap items-center gap-2 text-[11px]">
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-blue-50 text-[#0D63D6] border border-blue-200 font-bold">
              {{ reception.reception_number || ('Visit #' + reception.id) }}
            </span>
            <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200 font-semibold">
              {{ formatDate(reception.reception_date) }}
            </span>
            <span v-if="reception.visit_type" class="inline-flex items-center px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 font-semibold">
              {{ reception.visit_type }}
            </span>
          </div>
        </div>
        <!-- Invoice Information: rendered here by VisitInvoiceForm, outside the Invoice tab -->
        <div v-if="showInvoiceForm" id="visit-invoice-info" class="px-5 pb-5"></div>
      </section>

      <!-- Tabs -->
      <section class="bg-white dark:bg-darker rounded-xl shadow-xs border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="border-b border-gray-200 dark:border-gray-700 bg-gray-50/70 dark:bg-dark/60 px-4 sm:px-6">
          <nav class="-mb-px flex space-x-4 sm:space-x-8 overflow-x-auto" role="tablist" aria-label="Visit tabs">
            <Link
              :href="route('tenant.visits.service-product', reception.id)"
              role="tab"
              :aria-selected="currentTab === 'service-product'"
              :class="[
                currentTab === 'service-product'
                  ? 'border-primary text-primary font-bold'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-200',
                'whitespace-nowrap py-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2 cursor-pointer'
              ]"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              <span>{{ tm('Service')  }}/{{ tm('Product')  }}</span>
            </Link>

            <Link
              :href="route('tenant.visits.prescription', reception.id)"
              role="tab"
              :aria-selected="currentTab === 'prescription'"
              :class="[
                currentTab === 'prescription'
                  ? 'border-primary text-primary font-bold'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-200',
                'whitespace-nowrap py-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2 cursor-pointer'
              ]"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
              </svg>
              <span>{{ tm('Prescription') || 'Prescription' }}</span>
            </Link>

            <Link
              :href="route('tenant.visits.treatment-procedure', reception.id)"
              role="tab"
              :aria-selected="currentTab === 'treatment-procedure'"
              :class="[
                currentTab === 'treatment-procedure'
                  ? 'border-primary text-primary font-bold'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-200',
                'whitespace-nowrap py-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2 cursor-pointer'
              ]"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.077 10.1c-.783-.57-.38-1.81.588-1.81h4.915a1 1 0 00.95-.69l1.519-4.674z" />
              </svg>
              <span>{{ tm('Treatment_Procedure') || 'Treatment Procedure' }}</span>
            </Link>

            <Link
              :href="route('tenant.visits.appointment', reception.id)"
              role="tab"
              :aria-selected="currentTab === 'appointment'"
              :class="[
                currentTab === 'appointment'
                  ? 'border-primary text-primary font-bold'
                  : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-200',
                'whitespace-nowrap py-4 px-1 border-b-2 text-sm transition-colors flex items-center gap-2 cursor-pointer'
              ]"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
              <span>{{ tm('Appointment') || 'Appointment' }}</span>
            </Link>
          </nav>
        </div>

        <!-- Invoice tab (active by default) -->
        <div v-show="currentTab === 'service-product'" class="p-4 sm:p-6" role="tabpanel">
          <div v-if="invoice && canPayInvoice" class="flex justify-end mb-3">
            <button
              type="button"
              @click="showPaymentModal = true"
              class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-2xs transition"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
              <span>Pay / Transactions</span>
            </button>
          </div>

          <!-- Existing invoice: reuse the existing Edit Invoice form -->
          <VisitInvoiceForm
            v-if="invoice && canEditInvoice"
            :invoice="invoice"
            :reception-id="reception.id"
            :lock-patient="true"
            info-target="#visit-invoice-info"
            :patients="patients"
            :doctors="doctors"
            :assistants="assistants"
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
            :initial-chief-complaint="reception.chief_complaint || ''"
            :lock-patient="true"
            info-target="#visit-invoice-info"
            :suggested-invoice-number="suggestedInvoiceNumber"
            :default-prefix="defaultPrefix"
            :exchange-rate="exchangeRate"
            :patients="patients"
            :doctors="doctors"
            :assistants="assistants"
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
        <div v-show="currentTab === 'prescription'" class="p-4 sm:p-6" role="tabpanel">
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
        <div v-show="currentTab === 'treatment-procedure'" class="p-6" role="tabpanel">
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

        <!-- Appointment tab -->
        <div v-show="currentTab === 'appointment'" class="p-4 sm:p-6" role="tabpanel">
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
    }
  },
  computed: {
    currentTab() {
      const validTabs = ['service-product', 'prescription', 'treatment-procedure', 'appointment']
      return validTabs.includes(this.activeTab) ? this.activeTab : 'service-product'
    },
    // True when a VisitInvoiceForm will be rendered in the Invoice tab
    // (either the edit or the create variant). The Invoice Information
    // section is teleported into Patient Information, so its target
    // element must exist at the same time.
    showInvoiceForm() {
      return (this.invoice && this.canEditInvoice) || (!this.invoice && this.canCreateInvoice)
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
