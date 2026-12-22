<template>
  <TenantLayout>
    <Head :title="`Invoice #${invoice.invoice_number_formatted || invoice.invoice_number}`" />
    <div class="px-4 py-4 max-w-7xl mx-auto">
      <jet-banner />

      <!-- Breadcrumb -->
      <nav class="flex pt-4 mb-6" aria-label="Breadcrumb">
        <ol class="inline-flex items-center space-x-1 md:space-x-3">
          <li class="inline-flex items-center">
            <Link :href="route('tenant.dashboard')" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white">
              <svg class="mr-2 w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path>
              </svg>
              {{ tm('Home') || 'Home' }}
            </Link>
          </li>
          <li>
            <div class="flex items-center">
              <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
              </svg>
              <Link :href="route('invoices.index')" class="ml-1 text-sm font-medium text-gray-700 hover:text-gray-900 md:ml-2">
                {{ tm('Invoices') || 'Invoices' }}
              </Link>
            </div>
          </li>
          <li>
            <div class="flex items-center">
              <svg class="w-6 h-6 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
              </svg>
              <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">
                #{{ invoice.invoice_number_formatted || invoice.invoice_number }}
              </span>
            </div>
          </li>
        </ol>
      </nav>

      <!-- Invoice Header -->
      <div class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-darker shadow-sm overflow-hidden">
        <div class="p-6 sm:p-7 bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 dark:from-slate-950 dark:via-slate-900 dark:to-slate-950 text-white">
          <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-5">
            <div class="min-w-0">
              <span class="text-[11px] font-bold uppercase tracking-[0.18em] text-slate-400">
                Dental Clinic Invoice
              </span>
              <div class="mt-1 flex flex-wrap items-center gap-3">
                <h1 class="text-2xl sm:text-3xl font-black font-mono tracking-tight">
                  {{ invoice.invoice_number_formatted || invoice.invoice_number }}
                </h1>
                <span
                  :class="[
                    'inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider',
                    statusBadgeClass
                  ]"
                >
                  {{ invoice.status_label || 'Unpaid' }}
                </span>
              </div>
              <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-1 text-xs text-slate-300">
                <span class="inline-flex items-center gap-1.5">
                  <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                  {{ patientName }}
                </span>
                <span class="inline-flex items-center gap-1.5">
                  <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                  {{ formatDate(invoice.date) }}
                </span>
                <span class="inline-flex items-center gap-1.5">
                  <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                  </svg>
                  1$ = {{ invoice.rate || 4050 }} ៛
                </span>
              </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
              <Link
                :href="route('invoices.index')"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-white/20 bg-white/5 hover:bg-white/10 text-white text-xs font-bold transition"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                {{ tm('Back') || 'Back' }}
              </Link>
              <div class="relative" ref="printMenu">
                  <button
                    type="button"
                    @click="printMenuOpen = !printMenuOpen"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg border border-white/20 bg-white/5 hover:bg-white/10 text-white text-xs font-bold transition"
                  >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zM7 9V5a2 2 0 012-2h6a2 2 0 012 2v4" />
                    </svg>
                    <span>{{ tm('Print') || 'Print' }}</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                  </button>
                  <div
                    v-if="printMenuOpen"
                    class="absolute right-0 mt-2 w-56 rounded-lg bg-white text-slate-700 shadow-lg ring-1 ring-black/10 z-30 py-1"
                  >
                    <a
                      :href="route('invoices.print', invoice.id)"
                      target="_blank"
                      @click="printMenuOpen = false"
                      class="flex items-center gap-2 px-4 py-2 text-xs font-bold hover:bg-slate-100"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4H7v4a2 2 0 002 2zM7 9V5a2 2 0 012-2h6a2 2 0 012 2v4" />
                      </svg>
                      <span>{{ tm('Print_Invoice') || 'Print Invoice' }}</span>
                    </a>
                    <button
                      v-if="applicationForms.length && can(['all', 'setting:application-form:view'])"
                      type="button"
                      @click="openFormModal"
                      class="w-full flex items-center gap-2 px-4 py-2 text-xs font-bold text-left hover:bg-slate-100"
                    >
                      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                      </svg>
                      <span>{{ tm('Print_Application_Form') || 'Print Application Form' }}</span>
                    </button>
                  </div>
                </div>
              <Link
                v-if="can(['all', 'accounting:invoice:edit', 'accounting:invoice:create'])"
                :href="route('invoices.edit', invoice.id)"
                class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary hover:bg-primary-dark text-white text-xs font-bold rounded-lg transition shadow-sm"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit Invoice
              </Link>
            </div>
          </div>
        </div>

        <!-- Summary stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 p-5 sm:p-6 border-b border-slate-100 dark:border-slate-700">
          <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/40 p-4">
            <span class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Total</span>
            <p class="mt-1 text-xl font-extrabold font-mono text-slate-900 dark:text-white">{{ formatMoney(totals.total) }}</p>
          </div>
          <div class="rounded-xl border border-emerald-100 dark:border-emerald-900/40 bg-emerald-50/50 dark:bg-emerald-900/10 p-4">
            <span class="text-[11px] font-bold uppercase tracking-wide text-emerald-500">Paid</span>
            <p class="mt-1 text-xl font-extrabold font-mono text-emerald-600 dark:text-emerald-400">{{ formatMoney(totals.paidUsd) }}</p>
          </div>
          <div class="rounded-xl border border-rose-100 dark:border-rose-900/40 bg-rose-50/50 dark:bg-rose-900/10 p-4">
            <span class="text-[11px] font-bold uppercase tracking-wide text-rose-500">Balance</span>
            <p class="mt-1 text-xl font-extrabold font-mono text-rose-600 dark:text-rose-400">{{ formatMoney(totals.balance) }}</p>
          </div>
          <div class="rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/40 p-4">
            <span class="text-[11px] font-bold uppercase tracking-wide text-slate-400">Visits</span>
            <p class="mt-1 text-xl font-extrabold font-mono text-slate-900 dark:text-white">{{ visits.length }}</p>
          </div>
        </div>

        <!-- Patient & Invoice Meta -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-5 px-5 sm:px-6 py-5 text-xs border-b border-slate-100 dark:border-slate-700">
          <div>
            <span class="block text-[11px] font-bold uppercase tracking-wide text-slate-400 mb-1">Patient</span>
            <span class="font-bold text-slate-800 dark:text-white text-sm">
              {{ patientName }}
            </span>
            <span class="block text-slate-500 font-mono mt-0.5">
              ID: #{{ invoice.patient?.id_number || invoice.patient?.id || '-' }}
            </span>
          </div>
          <div>
            <span class="block text-[11px] font-bold uppercase tracking-wide text-slate-400 mb-1">Attending Doctor</span>
            <span class="font-bold text-slate-800 dark:text-white text-sm">
              {{ invoice.doctor_name || 'N/A' }}
            </span>
          </div>
          <div>
            <span class="block text-[11px] font-bold uppercase tracking-wide text-slate-400 mb-1">Daily Date</span>
            <span class="font-mono font-semibold text-slate-800 dark:text-white">
              {{ formatDate(invoice.date) }}
            </span>
          </div>
          <div>
            <span class="block text-[11px] font-bold uppercase tracking-wide text-slate-400 mb-1">Exchange Rate</span>
            <span class="font-mono font-semibold text-slate-800 dark:text-white">
              1$ = {{ invoice.rate || 4050 }} ៛
            </span>
          </div>
        </div>

        <!-- Main content -->
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 p-5 sm:p-6">
          <!-- Invoice items -->
          <div class="lg:col-span-3">
            <div class="flex items-center justify-between mb-3">
              <h2 class="text-sm font-bold text-slate-800 dark:text-white uppercase tracking-wide">
                Invoice Items
              </h2>
              <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[11px] font-bold">
                {{ (invoice.medical_details || []).length }} items
              </span>
            </div>
            <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
              <table class="w-full min-w-[720px] text-left text-xs border-collapse">
                <thead>
                  <tr class="bg-slate-50 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400 font-bold">
                    <th class="py-2.5 px-3">#</th>
                    <th class="py-2.5 px-3">Operate Date</th>
                    <th class="py-2.5 px-3">Service / Product</th>
                    <th class="py-2.5 px-3">Teeth</th>
                    <th class="py-2.5 px-3 text-center">Qty</th>
                    <th class="py-2.5 px-3 text-right">Fee ($)</th>
                    <th class="py-2.5 px-3 text-center">Discount</th>
                    <th class="py-2.5 px-3 text-right">Amount ($)</th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                  <tr
                    v-for="(detail, i) in invoice.medical_details"
                    :key="detail.id"
                    class="hover:bg-slate-50/70 dark:hover:bg-slate-800/30 transition-colors"
                  >
                    <td class="py-2.5 px-3 font-mono text-slate-400">{{ i + 1 }}</td>
                    <td class="py-2.5 px-3 font-mono text-slate-600 dark:text-slate-300 whitespace-nowrap">{{ formatDate(detail.date) }}</td>
                    <td class="py-2.5 px-3 font-semibold text-slate-800 dark:text-white">
                      {{ detail.detailable?.name || detail.item_name || 'Item #' + detail.detailable_id }}
                    </td>
                    <td class="py-2.5 px-3">
                      <div class="flex flex-wrap gap-1">
                        <span
                          v-for="t in detail.treatment_teeth"
                          :key="t.id"
                          class="px-1.5 py-0.5 text-[10px] font-mono font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300 rounded"
                        >
                          {{ t.teeth_number }}
                        </span>
                        <span v-if="!detail.treatment_teeth || !detail.treatment_teeth.length" class="text-slate-400 italic">-</span>
                      </div>
                    </td>
                    <td class="py-2.5 px-3 text-center font-mono text-slate-700 dark:text-slate-300">{{ detail.quantity }}</td>
                    <td class="py-2.5 px-3 text-right font-mono text-slate-700 dark:text-slate-300">${{ (detail.unit_price || 0).toFixed(2) }}</td>
                    <td class="py-2.5 px-3 text-center font-mono text-slate-700 dark:text-slate-300">
                      {{ detail.discount ? `${detail.discount}${detail.discount_as || '%'}` : '-' }}
                    </td>
                    <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-800 dark:text-white">${{ (detail.amount || 0).toFixed(2) }}</td>
                  </tr>
                  <tr v-if="!invoice.medical_details || !invoice.medical_details.length">
                    <td colspan="8" class="py-8 text-center text-xs text-slate-400 italic">
                      No invoice items.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>

          <!-- Financial Summary -->
          <div class="lg:col-span-2">
            <h2 class="text-sm font-bold text-slate-800 dark:text-white uppercase tracking-wide mb-3">
              Financial Summary
            </h2>
            <div class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden divide-y divide-slate-100 dark:divide-slate-700 text-xs shadow-2xs">
              <div v-if="totals.discount > 0" class="flex justify-between px-4 py-2.5 bg-white dark:bg-slate-800">
                <span class="text-slate-600 dark:text-slate-300">Sub-Total($)</span>
                <span class="font-mono font-bold text-slate-800 dark:text-white">${{ totals.subtotal.toFixed(2) }}</span>
              </div>
              <div v-if="totals.discount > 0" class="flex justify-between px-4 py-2.5 bg-white dark:bg-slate-800">
                <span class="text-slate-600 dark:text-slate-300">Discount($)</span>
                <span class="font-mono font-bold text-rose-600 dark:text-rose-400">-${{ totals.discount.toFixed(2) }}</span>
              </div>
              <div class="flex justify-between px-4 py-2.5 bg-white dark:bg-slate-800">
                <span class="text-slate-600 dark:text-slate-300">Total($)</span>
                <span class="font-mono font-bold text-slate-800 dark:text-white">${{ totals.total.toFixed(2) }}</span>
              </div>
              <div class="flex justify-between px-4 py-2.5 bg-white dark:bg-slate-800">
                <span class="text-slate-600 dark:text-slate-300">Paid to date($)</span>
                <span class="font-mono text-slate-800 dark:text-white">${{ totals.paidUsd.toFixed(2) }}</span>
              </div>
              <div class="flex justify-between px-4 py-2.5 bg-white dark:bg-slate-800">
                <span class="text-slate-600 dark:text-slate-300">Paid to date(៛)</span>
                <span class="font-mono text-slate-800 dark:text-white">{{ totals.paidKh.toLocaleString() }} ៛</span>
              </div>
              <div class="flex justify-between px-4 py-2.5 bg-white dark:bg-slate-800">
                <span class="text-slate-600 dark:text-slate-300">Refunded($)</span>
                <span class="font-mono text-slate-800 dark:text-white">${{ totals.refunded.toFixed(2) }}</span>
              </div>
              <div class="flex justify-between px-4 py-3 bg-[#8da5e0] text-white font-bold">
                <span>Balance($)</span>
                <span class="font-mono text-sm">${{ totals.balance.toFixed(2) }}</span>
              </div>
              <div class="flex justify-between px-4 py-2.5 bg-white dark:bg-slate-800">
                <span class="text-slate-600 dark:text-slate-300">Balance(៛)</span>
                <span class="font-mono text-slate-800 dark:text-white">{{ totals.balanceKh.toLocaleString() }} ៛</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Visits linked to this invoice -->
      <div class="mt-6 rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-darker shadow-sm overflow-hidden">
        <div class="flex items-center justify-between gap-3 px-5 sm:px-6 py-4 border-b border-slate-100 dark:border-slate-700">
          <div>
            <h2 class="text-sm font-bold text-slate-800 dark:text-white uppercase tracking-wide">
              Visits
            </h2>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
              Click a visit to open its detail.
            </p>
          </div>
          <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 text-[11px] font-bold">
            {{ visits.length }} {{ visits.length === 1 ? 'visit' : 'visits' }}
          </span>
        </div>

        <div v-if="visits.length" class="divide-y divide-slate-100 dark:divide-slate-700">
          <Link
            v-for="visit in visits"
            :key="visit.id"
            :href="route('tenant.visits.show', visit.id)"
            class="group flex flex-col sm:flex-row sm:items-center gap-4 px-5 sm:px-6 py-4 hover:bg-slate-50 dark:hover:bg-slate-800/40 transition-colors cursor-pointer"
          >
            <div class="flex items-center gap-3 flex-1 min-w-0">
              <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center flex-shrink-0 group-hover:bg-primary group-hover:text-white transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
              </div>
              <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                  <span class="text-sm font-bold text-slate-800 dark:text-white group-hover:text-primary transition-colors">
                    {{ visitLabel(visit) }}
                  </span>
                  <span
                    :class="[
                      'inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wide',
                      visit.status === 'registered'
                        ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300'
                        : 'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-300'
                    ]"
                  >
                    {{ visitStatusLabel(visit.status) }}
                  </span>
                </div>
                <div class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-0.5 text-xs text-slate-500 dark:text-slate-400">
                  <span class="inline-flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ formatDateTime(visit.reception_date) }}
                  </span>
                  <span class="inline-flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    {{ visitDoctorName(visit) }}
                  </span>
                  <span v-if="visit.visit_type" class="inline-flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    {{ capitalize(visit.visit_type) }}
                  </span>
                </div>
                <p
                  v-if="visit.chief_complaint"
                  class="mt-1.5 text-xs text-slate-600 dark:text-slate-300 line-clamp-1"
                >
                  {{ visit.chief_complaint }}
                </p>
              </div>
            </div>

            <span class="inline-flex items-center gap-1.5 self-start sm:self-center px-3 py-1.5 rounded-lg border border-slate-200 dark:border-slate-600 text-slate-600 dark:text-slate-300 text-xs font-bold group-hover:border-primary group-hover:text-primary transition-colors flex-shrink-0">
              View Visit
              <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </span>
          </Link>
        </div>

        <div v-else class="px-6 py-10 text-center">
          <svg class="w-10 h-10 mx-auto text-slate-300 dark:text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
          <p class="mt-3 text-sm font-semibold text-slate-600 dark:text-slate-300">
            No visits linked to this invoice yet.
          </p>
        </div>
      </div>
    </div>
    <!-- Application Form: pick a form, then edit + preview + print in a popup -->
    <ApplicationFormPicker
      v-if="showFormModal"
      :forms="applicationForms"
      :patient-id="invoice.patient?.id || invoice.patient_id"
      :medical-history-id="invoice.id"
      @close="closeFormModal"
    />
    </TenantLayout>
</template>

<script>
import TenantLayout from "@/Layouts/TenantLayout.vue";
import { Head, Link } from "@inertiajs/inertia-vue3";
import JetBanner from "@/Jetstream/Banner.vue";
import ApplicationFormPicker from "@/Components/Tenant/ApplicationForm/ApplicationFormPicker.vue";

export default {
  components: {
    ApplicationFormPicker,
    TenantLayout,
    Head,
    Link,
    JetBanner,
  },
  props: {
    invoice: {
      type: Object,
      required: true,
    },
    applicationForms: {
      type: Array,
      default: () => [],
    },
  },
  data() {
    return {
      printMenuOpen: false,
      showFormModal: false,
    };
  },
  mounted() {
    document.addEventListener("click", this.handleOutsideClick);
  },
  beforeUnmount() {
    document.removeEventListener("click", this.handleOutsideClick);
  },
  computed: {
    patientName() {
      if (this.invoice.patient_name) return this.invoice.patient_name;
      const patient = this.invoice.patient || {};
      const name = `${patient.firstname || ""} ${patient.lastname || ""}`.trim();
      return name || "-";
    },
    statusBadgeClass() {
      const status = this.invoice.status;
      const label = this.invoice.status_label;
      if (status === 3 || label === "Paid") return "bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300";
      if (status === 1 || label === "Partial") return "bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300";
      if (status === 4 || label === "Refunded") return "bg-purple-100 text-purple-800 dark:bg-purple-900/40 dark:text-purple-300";
      if (status === 5 || label === "Partially Refunded") return "bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300";
      return "bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300";
    },
    visits() {
      return this.invoice.receptions || [];
    },
    totals() {
      // 1. Calculate subtotal from line items
      let subtotal = 0;
      (this.invoice.medical_details || []).forEach((d) => {
        const qty = Number(d.quantity) || 1;
        const unitPrice = Number(d.unit_price) || 0;
        const gross = qty * unitPrice;
        const disc = Number(d.discount) || 0;
        const discAs = d.discount_as || "%";
        let rowDisc = 0;
        if (discAs === "%") {
          rowDisc = gross * (disc / 100);
        } else {
          rowDisc = disc;
        }
        rowDisc = Math.min(gross, Math.max(0, rowDisc));
        const amount = d.amount !== undefined && d.amount !== null && Number(d.amount) > 0
          ? Number(d.amount)
          : Math.max(0, gross - rowDisc);
        subtotal += amount;
      });

      // 2. Overall discount
      const overallDiscVal = Number(this.invoice.discount_invoice) || 0;
      let overallDiscountAmount = 0;
      if (this.invoice.discount_inv_as === "%") {
        overallDiscountAmount = subtotal * (overallDiscVal / 100);
      } else {
        overallDiscountAmount = overallDiscVal;
      }
      overallDiscountAmount = Math.min(subtotal, Math.max(0, overallDiscountAmount));

      // Total: use invoice.total if > 0, else calculated total
      const total = Number(this.invoice.total) > 0
        ? Number(this.invoice.total)
        : Math.max(0, subtotal - overallDiscountAmount);

      const rate = Number(this.invoice.rate) || 4050;

      // 3. Payments & Refunds
      let paidUsd = Number(this.invoice.paid_usd) || 0;
      let refunded = Number(this.invoice.refunded) || 0;

      if (this.invoice.payments && this.invoice.payments.length > 0) {
        let pUsd = 0;
        let pRef = 0;
        this.invoice.payments.forEach((p) => {
          const amt = Number(p.amount) || 0;
          if (amt > 0) pUsd += amt;
          else if (amt < 0) pRef += Math.abs(amt);
        });
        paidUsd = pUsd;
        refunded = pRef;
      }

      const paidKh = Number(this.invoice.paid_kh) > 0
        ? Number(this.invoice.paid_kh)
        : Math.round(paidUsd * rate);

      // Balance
      const balance = Number(this.invoice.balance) > 0 && Math.abs(Number(this.invoice.balance) - (total - paidUsd + refunded)) < 0.01
        ? Number(this.invoice.balance)
        : Math.max(0, total - paidUsd + refunded);

      const balanceKh = Math.round(balance * rate);

      return {
        subtotal,
        discount: overallDiscountAmount,
        total,
        paidUsd,
        paidKh,
        refunded,
        balance,
        balanceKh,
      };
    },
  },
  methods: {
    handleOutsideClick(e) {
      const el = this.$refs.printMenu;
      if (el && !el.contains(e.target)) this.printMenuOpen = false;
    },
    openFormModal() {
      this.printMenuOpen = false;
      this.showFormModal = true;
    },
    closeFormModal() {
      this.showFormModal = false;
    },
    formatDate(d) {
      if (!d) return "-";
      return new Date(d).toLocaleDateString();
    },
    formatDateTime(d) {
      if (!d) return "-";
      const date = new Date(d);
      if (Number.isNaN(date.getTime())) return d;
      return date.toLocaleString(undefined, {
        year: "numeric",
        month: "short",
        day: "2-digit",
        hour: "2-digit",
        minute: "2-digit",
      });
    },
    formatMoney(value) {
      const amount = Number(value);
      if (!Number.isFinite(amount)) return "$0.00";
      return `$${amount.toLocaleString(undefined, {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
      })}`;
    },
    capitalize(value) {
      if (!value) return "";
      const text = String(value).replace(/_/g, " ");
      return text.charAt(0).toUpperCase() + text.slice(1);
    },
    visitLabel(visit) {
      return visit.reception_number || `Visit #${visit.id}`;
    },
    visitDoctorName(visit) {
      return visit.doctor?.full_name
        || visit.doctor?.user?.profile?.full_name
        || visit.doctor?.user?.name
        || "-";
    },
    visitStatusLabel(status) {
      return this.capitalize(status || "registered");
    },
  },
};
</script>
