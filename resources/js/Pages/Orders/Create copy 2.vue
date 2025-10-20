<template>
  <Layout :title="$t('Create Order')">
    <div>
      <div>
        <h1 class="mb-6 mt-2 font-bold text-lg md:text-2xl">
          <Link class="text-gray-600 hover:text-gray-800 inline-flex items-center" :href="route('orders')">
          <Icons name="back" class="flex-shrink-0 w-3 h-3 md:w-5 md:h-5 fill-current ltr:mr-2 rtl:ml-2 rtl:rotate" />
          {{ $tc('Order', 2) }}
          </Link>
          <span class="text-gray-400 font-medium mx-1">/</span>{{ $t('Create') }}
        </h1>
        <div class="bg-white rounded shadow overflow-hidden">
          <!-- Step Indicator -->
          <div class="flex border-b">
            <div v-for="(step, index) in steps" :key="index" @click="goToStep(index)" :class="{
              'border-blue-500 text-blue-600': currentStep === index,
              'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': currentStep !== index,
              'cursor-pointer': isStepCompleted(index)
            }" class="flex-1 py-4 px-1 text-center border-b-2 font-medium text-sm">
              <div class="flex items-center justify-center">
                <span class="mr-2">{{ index + 1 }}</span>
                {{ step.title }}
                <Icons v-if="isStepCompleted(index)" name="check" class="ml-2 w-4 h-4 fill-current text-green-500" />
              </div>
            </div>
          </div>

          <form @submit.prevent="submit" autocomplete="off">
            <!-- Step 1: Customer & Basic Info -->
          <!-- Step 1: Customer & Basic Info -->
<div v-show="currentStep === 0" class="p-8">
  <div class="space-y-8">
    <!-- Breadcrumb Navigation -->
    <div class="flex items-center gap-3 bg-white p-4 shadow mb-8">
      <span class="text-sm md:text-base text-gray-500">{{ $tc('Order', 2) }}</span>
      <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
      </svg>
      <h1 class="text-sm md:text-base text-gray-900 font-medium">{{ $t('Create') }}</h1>
    </div>

    <div class="flex justify-between gap-4 mb-6">
      <h1 class="text-2xl md:text-4xl font-bold">{{ $t('Create Order') }}</h1>
      <button type="button" class="bg-[#444444] text-white text-sm px-5 py-4 whitespace-nowrap flex items-center gap-2 hover:bg-gray-700 transition-colors">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M13.3337 17.5V15.8333C13.3337 14.9493 12.9825 14.1014 12.3573 13.4763C11.7322 12.8512 10.8844 12.5 10.0003 12.5H5.00033C4.11627 12.5 3.26842 12.8512 2.6433 13.4763C2.01818 14.1014 1.66699 14.9493 1.66699 15.8333V17.5M13.3337 2.60667C14.0485 2.79197 14.6815 3.20939 15.1334 3.79339C15.5853 4.37738 15.8305 5.09491 15.8305 5.83333C15.8305 6.57176 15.5853 7.28928 15.1334 7.87328C14.6815 8.45728 14.0485 8.87469 13.3337 9.06M18.3337 17.5V15.8333C18.3331 15.0948 18.0873 14.3773 17.6348 13.7936C17.1823 13.2099 16.5488 12.793 15.8337 12.6083M10.8337 5.83333C10.8337 7.67428 9.34127 9.16667 7.50033 9.16667C5.65938 9.16667 4.16699 7.67428 4.16699 5.83333C4.16699 3.99238 5.65938 2.5 7.50033 2.5C9.34127 2.5 10.8337 3.99238 10.8337 5.83333Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        {{ $t('Add Measurements') }}
      </button>
    </div>

    <!-- Customer & Sales Executive Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <!-- Customer Search -->
      <div>
        <div class="flex items-center justify-between mb-2">
          <label class="text-md text-gray-900 font-medium">{{ $tc('Customer') }}</label>
          <button type="button" @click="addCustomer" class="text-xs underline">
            {{ $t("Don't find any customer?") }} <span class="font-semibold">{{ $t('Add New') }}</span>
          </button>
        </div>
          <v-select transition="" v-model="customer" :clearable="false" :options="customers"
                  input-id="customer_id" @input="customerChanged" @search="searchCustomers"
                  @option:selected="customerChanged" :dir="$page.props.user.account.direction"
                  :placeholder="$t('search_x', { x: $tc('Customer') })"
                  :class="{ error: $page.props.errors?.customer_id && $page.props.errors?.customer_id.length }"></v-select>
        <div v-if="$page.props.errors?.customer_id" class="form-error mt-2">{{ $page.props.errors?.customer_id }}</div>
      </div>

      <!-- Sales Executive / Assigned To -->
      <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Sales Executive') }}</label>
        <div class="relative">
          <!-- <v-select 
            :value="staff" 
            :clearable="false" 
            @input="staffChanged" 
            @search="searchStaff"
            input-id="assigned_to" 
            :options="staff_members" 
            @option:selected="staffChanged"
            :dir="$page.props.user.account.direction" 
            :placeholder="$t('search_x', { x: $t('Staff') })"
            :class="{ 'error': $page.props.errors?.assigned_to && $page.props.errors?.assigned_to.length }"
            class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 appearance-none text-sm text-gray-500"
          ></v-select> -->

              <v-select transition="" :value="staff" :clearable="false" @input="staffChanged" @search="searchStaff"
                  input-id="assigned_to" :options="staff_members" @option:selected="staffChanged"
                  :dir="$page.props.user.account.direction" 
                   placeholder="Choose here"                  
                  :class="{ error: $page.props.errors?.assigned_to && $page.props.errors?.assigned_to.length }"></v-select>
          <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg>
        </div>
        <div v-if="$page.props.errors?.assigned_to" class="form-error mt-2">{{ $page.props.errors?.assigned_to }}</div>
      </div>

        <!-- <div v-if="$page.props.user.owner" class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2">
                <label class="form-label" for="assigned_to">{{ $t('Assign to') }}</label>
                <v-select transition="" :value="staff" :clearable="false" @input="staffChanged" @search="searchStaff"
                  input-id="assigned_to" :options="staff_members" @option:selected="staffChanged"
                  :dir="$page.props.user.account.direction" :placeholder="$t('search_x', { x: $t('Staff') })"
                  :class="{ error: $page.props.errors?.assigned_to && $page.props.errors?.assigned_to.length }"></v-select>
                <div v-if="$page.props.errors?.assigned_to" class="form-error">{{ $page.props.errors?.assigned_to }}
                </div>
              </div> -->
    </div>

    <!-- Date Fields Row 1 -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <!-- Order Date -->
      <!-- <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Order Date') }}</label>
        <div class="relative">
          <text-input 
            type="date" 
            pattern="\d{4}-\d{2}-\d{2}" 
            v-model="form.order_date" 
            :errors="$page.props.errors?.order_date"
            class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
            placeholder="Choose date"
          />
          <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>
      </div> -->
  <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Order Date</label>
            <div class="relative">
              <input 
                v-model="form.order_date"
                type="date" 
                :errors="$page.props.errors?.order_date"
                placeholder="Choose date"
                class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
              />
              <!-- <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg> -->
            </div>
          </div>
      <!-- Size Date -->
      <!-- <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Size Date') }}</label>
        <div class="relative">
          <text-input 
            type="date" 
            pattern="\d{4}-\d{2}-\d{2}" 
            v-model="form.size_date" 
            :errors="$page.props.errors?.size_date"
            class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
            placeholder="Choose date"
          />
          <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>
      </div> -->

           <div>
            <label class="block text-nd text-gray-900 mb-2 font-medium">{{ $t('Size Date') }}</label>
            <div class="relative">
              <input 
                v-model="form.size_date"
                type="date" 
                 :errors="$page.props.errors?.size_date"
                placeholder="Choose date"
                class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
              />
              <!-- <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg> -->
            </div>
          </div>
    </div>

    <!-- Tax Invoice & Prova Date Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <!-- Tax Invoice -->
      <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Tax Invoice') }}</label>
        <div class="flex items-center gap-6 mb-3">
          <label class="flex items-center gap-2 cursor-pointer">
            <input 
              v-model="form.tax_invoice_type" 
              type="radio" 
              value="with-service"
              class="w-4 h-4 text-gray-800 border-gray-300 focus:ring-0"
            />
            <span class="text-md text-gray-900 font-medium">{{ $t('With Service') }}</span>
          </label>
          <label class="flex items-center gap-2 cursor-pointer">
            <input 
              v-model="form.tax_invoice_type" 
              type="radio" 
              value="no-service"
              class="w-4 h-4 text-gray-800 border-gray-300 focus:ring-0"
            />
            <span class="text-md text-gray-900 font-medium">{{ $t('No Service') }}</span>
          </label>
        </div>
        <div class="flex items-center gap-3">
          <div class="flex-1 px-4 py-2.5 border border-gray-300 text-sm text-gray-400">
            {{ form.tax_invoice ? form.tax_invoice.name : $t('Upload here') }}
          </div>
          <input 
            type="file" 
            ref="taxInvoiceFileInput" 
            @change="handleTaxInvoiceUpload" 
            accept="image/*" 
            class="hidden"
          />
          <button 
            type="button" 
            @click="$refs.taxInvoiceFileInput.click()"
            class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
            </svg>
            {{ $t('Upload') }}
          </button>
        </div>
        <div v-if="$page.props.errors?.tax_invoice" class="form-error mt-2">{{ $page.props.errors?.tax_invoice }}</div>
      </div>

      <!-- Prova Date -->
      <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Prova Date') }}</label>
         <div class="relative">
              <input 
                type="date" 
                v-model="form.prova_date" 
            :errors="$page.props.errors?.prova_date"
                            placeholder="Choose date"
                class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
              />
              <!-- <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg> -->
            </div>
      </div>

        
    </div>

    <!-- Collection Date & Dress Option Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <!-- Delivery Date -->
      <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Delivery Date') }}</label>
    

         <div class="relative">
              <input 
                type="date" 
                 v-model="form.delivery_date" 
            :errors="$page.props.errors?.delivery_date"
                            placeholder="Choose date"
                class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
              />
              <!-- <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg> -->
            </div>
      </div>

      <!-- Status -->
      <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Status') }}</label>
         <v-select transition="" input-id="status" :clearable="false" v-model="form.status"
                  :dir="$page.props.user.account.direction" :placeholder="$t('select_x', { x: $t('Status') })"
                  :class="{ error: $page.props.errors?.status && $page.props.errors?.status.length }"
                  :options="[$t('Received'), $t('Preparing'), $t('Ready'), $t('Completed')]"></v-select>
                <div v-if="$page.props.errors?.status" class="form-error">{{ $page.props.errors?.status }}</div>
        <!-- <div class="relative"> -->
          <!-- <v-select 
            transition="" 
            input-id="status" 
            :clearable="false" 
            v-model="form.status"
            :dir="$page.props.user.account.direction" 
            :placeholder="$t('select_x', { x: $t('Status') })"
            :class="{ 'error': $page.props.errors?.status && $page.props.errors?.status.length }"
            :options="[$t('Received'), $t('Preparing'), $t('Ready'), $t('Completed')]"
            class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 appearance-none text-sm text-gray-500"
          ></v-select> -->
          <!-- <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg> -->
        <!-- </div> -->
        <div v-if="$page.props.errors?.status" class="form-error mt-2">{{ $page.props.errors?.status }}</div>
      </div>
    </div>

    <!-- Dress Order Dates Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <!-- Dress Order Before Date -->
      <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Dress Order Before Date') }}</label>
        <div class="relative">
          <input 
            type="date" 
            v-model="form.dress_order_before_date" 
            :errors="$page.props.errors?.dress_order_before_date"
            class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
            placeholder="Choose date"
          />
          <!-- <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg> -->


        </div>

        
      </div>

      <!-- Dress Order After Date -->
      <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Dress Order After Date') }}</label>
        <div class="relative">
          <input 
            type="date" 
            pattern="\d{4}-\d{2}-\d{2}" 
            v-model="form.dress_order_after_date" 
            :errors="$page.props.errors?.dress_order_after_date"
            class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
            placeholder="Choose date"
          />
          <!-- <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg> -->
        </div>
      </div>
    </div>

    <!-- Order Photo Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <!-- Dress Selection -->
      <div>
        <div class="flex items-center justify-between mb-2">
          <label class="text-md text-gray-900 font-medium">{{ $tc('Trial Dresses') }}</label>
          <button type="button" @click="addDress" class="text-xs underline">
            {{ $t("Don't find any dress?") }} <span class="font-semibold">{{ $t('Add New') }}</span>
          </button>
        </div>
        
        <!-- Trial Dresses -->
        <v-select 
          multiple
          v-model="form.trial_dresses"
          :options="dresses"
          :reduce="dress => dress.id"
          label="code"
          :dir="$page.props.user.account.direction"
          :placeholder="$t('select_x', { x: $tc('Trial Dresses') })"
          :disabled="!form.customer_id"
          :filterable="false"
          class="mb-4"
        >
          <template v-slot:option="option">
            <div class="flex items-center">
              <span class="font-bold">{{ option.code }}</span>
              <span class="ml-2 text-gray-600">({{ option.name }})</span>
            </div>
          </template>
        </v-select>

        <!-- Final Dress -->
        <label class="block text-md text-gray-900 mb-2 font-medium">{{ $tc('Final Dress') }}</label>
        <v-select 
          v-model="form.final_dress"
          :options="availableFinalDresses"
          :reduce="dress => dress.id"
          label="code"
          :dir="$page.props.user.account.direction"
          :placeholder="$t('select_x', { x: $tc('Final Dress') })"
          :disabled="!form.trial_dresses.length"
          :filterable="false"
        >
          <template v-slot:option="option">
            <div class="flex items-center">
              <span class="font-bold">{{ option.code }}</span>
              <span class="ml-2 text-gray-600">({{ option.name }})</span>
            </div>
          </template>
        </v-select>
        
        <div class="text-xs text-gray-500 mt-1">
          {{ $t('Select one dress from the trial dresses for final order') }}
        </div>
      </div>

      <!-- Order Photo -->
      <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Order Photo') }}</label>
        <div class="flex items-center gap-3 mb-6 border border-gray-300 px-4 py-2">
          <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
            {{ form.order_photo?.image ? $t('Image selected') : $t('Upload Here') }}
          </div>
          <button 
            type="button" 
            @click="openCamera('order_photo')"
            class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            {{ $t('Capture') }}
          </button>
          <button 
            type="button" 
            @click="openFileInput('order_photo')"
            class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
          >
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
            </svg>
            {{ $t('Upload') }}
          </button>
          <input type="file" ref="order_photoFileInput" @change="handleFileUpload($event, 'order_photo')" accept="image/*" class="hidden">
        </div>

        <!-- Preview -->
        <div v-if="form.order_photo && form.order_photo.image" class="mt-4">
          <img :src="form.order_photo.image" class="h-32 w-full object-cover rounded-md border" />
          <button type="button" @click="removeImage('order_photo')" class="text-red-500 text-sm mt-2 hover:underline">
            {{ $t('Remove Image') }}
          </button>
        </div>
      </div>
    </div>

    <!-- Reference & Priority Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
      <!-- Reference -->
      <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Reference') }}</label>
        <text-input 
          v-model="form.reference" 
          :errors="$page.props.errors?.reference"
          placeholder="Enter reference"
        />
      </div>

      <!-- Priority -->
      <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Priority') }}</label>
        <div class="relative">
         <v-select transition="" :clearable="false" :filterable="false" input-id="priority" :options="priorities"
                  v-model="form.priority" :dir="$page.props.user.account.direction"
                  :placeholder="$t('select_x', { x: $t('Priority') })"></v-select>
          <!-- <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
          </svg> -->
        </div>
        <div v-if="$page.props.errors?.priority" class="form-error mt-2">{{ $page.props.errors?.priority }}</div>
      </div>
    </div>
  </div>
</div>

            <!-- Step 2: Services -->
            <div v-show="currentStep === 1" class="p-8 ltr:-mr-6 rtl:-ml-6 ltr:ml-0 rtl:mr-0 -mb-8 flex flex-wrap">
              <div class="ltr:pr-6 rtl:pl-6 pb-8 w-full no-drop">
                <v-select label="name" transition="" :value="service" input-id="service" :options="services"
                  @input="addToOrder" @search="searchServices" @option:selected="addToOrder"
                  :dir="$page.props.user.account.direction" :placeholder="$t('Search service to add to order')">
                  <template slot="no-options">
                    <div class="text-left px-4 py-2 text-gray-700 hover:text-gray-200">
                      {{ $t('Type to search services') }}
                    </div>
                  </template>
                </v-select>

                <template v-for="(s, i) in form.services" :key="'se_' + i">
                  <div>
                    <div v-if="$page.props.errors['services.' + i + '.measurement_id']"
                      class="px-4 py-2 rounded mt-4 text-white fill-white bg-red-500">
                      {{ $page.props.errors['services.' + i + '.measurement_id'] }}
                    </div>
                    <div v-if="$page.props.errors['services.' + i + '.price']"
                      class="px-4 py-2 rounded mt-4 text-white fill-white bg-red-500">
                      {{ $page.props.errors['services.' + i + '.price'] }}
                    </div>
                    <div v-if="$page.props.errors['services.' + i + '.qty']"
                      class="px-4 py-2 rounded mt-4 text-white fill-white bg-red-500">
                      {{ $page.props.errors['services.' + i + '.qty'] }}
                    </div>
                  </div>
                </template>
              </div>
              <div
                class="ltr:mr-6 rtl:ml-6 mb-8 w-full border rounded overflow-x-auto lg:overflow-x-hidden pb-4 lg:pb-0">
                <div v-if="!form.customer_id" class="px-4 py-3 bg-orange-200 text-orange-500">
                  {{ $t('Please select the customer first') }}
                </div>
                <div v-if="!form.services.length" class="px-4 py-3 bg-gray-200 text-gray-500"
                  :class="{ 'bg-red-200 text-red-500': $page.props.errors?.services && $page.props.errors?.services.length }">
                  <div v-if="$page.props.errors?.services">{{ $page.props.errors?.services }}</div>
                  <div v-else>{{ $t('Please add at least one service to order by selecting from above dropdown.') }}
                  </div>
                </div>
                <table v-else class="w-full">
                  <thead>
                    <tr>
                      <th class="border-b pl-4 pr-2 py-2 bg-gray-200 text-center">#</th>
                      <th class="border-b pl-2 pr-4 py-2 bg-gray-200 ltr:text-left rtl:text-right">{{ $tc('Service') }}
                      </th>
                      <th class="border-b px-4 py-2 bg-gray-200 w-40">{{ $tc('Measurement') }}</th>
                      <th class="border-b px-4 py-2 bg-gray-200 w-16">{{ $t('Price') }}</th>
                      <th class="border-b px-4 py-2 bg-gray-200 w-12">{{ $t('Qty') }}</th>
                      <th class="border-b px-4 py-2 bg-gray-200">{{ $t('Amount') }}</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(service, si) in form.services" :key="'servicse_' + service.id">
                      <td class="border-b pl-4 pr-2 py-2">
                        <div class="flex flex-col content-center items-center justify-around w-6">
                          <div class="pt-1">{{ si + 1 }}</div>
                          <button type="button" @click="deleteService(si)"
                            class="mt-1 p-1 text-gray-500 hover:text-red-600">
                            <Icons name="trash" class="flex-shrink-0 w-3 h-3 fill-current" />
                          </button>
                        </div>
                      </td>
                      <td class="border-b pl-2 pr-4 py-2 leading-normal">
                        <div style="min-width: 180px">
                          {{ service.name }}
                          <div class="text-sm font-bold">{{ service.code }}</div>
                        </div>
                      </td>
                      <td class="border-b px-4 py-2 no-drop">
                        <div v-if="!getServiceMeasurements(service.service_id).length" class="text-center">
                          <button type="button" @click="addMeasurement(service.service_id)"
                            class="bg-gray-200 hover:bg-gray-400 border rounded px-4 py-2">
                            {{ $t('Add') }}
                          </button>
                        </div>
                        <select-input v-else small v-model="service.measurement_id"
                          :placeholder="$t('select_x', { x: $tc('Measurement') })">
                          <option v-for="(o, i) in getServiceMeasurements(service.service_id)" :key="'mo_' + si + i"
                            :value="o.id">
                            {{ o.name }}
                          </option>
                        </select-input>
                      </td>
                      <td class="border-b px-4 py-2 ltr:text-right rtl:text-left">
                        <text-input small class="w-20" type="number" v-model="service.price" />
                      </td>
                      <td class="border-b px-4 py-2 text-center">
                        <text-input small type="number" v-model="service.qty" class="w-16 text-center" />
                      </td>
                      <td class="border-b px-4 py-2 ltr:text-right rtl:text-left font-bold">
                        {{ $decimals(service.price * service.qty) }}
                      </td>
                    </tr>
                  </tbody>
                  <tfoot>
                    <tr>
                      <th class="border-b px-4 py-2 bg-gray-200 ltr:text-right rtl:text-left" colspan="4">{{ $t('Total')
                        }}</th>
                      <th class="border-b px-4 py-2 bg-gray-200 text-center">
                        {{ $number(totalQuantity) }}
                      </th>
                      <th class="border-b px-4 py-2 bg-gray-200 ltr:text-right rtl:text-left">
                        {{ $number(totalAmount) }}
                      </th>
                    </tr>
                  </tfoot>
                </table>
              </div>

              <!-- Add these checkboxes at the bottom of Step 2 -->
  <div class="ltr:pr-6 rtl:pl-6 pb-8 w-full">
    <div class="flex items-center mb-4">
      <input type="checkbox" id="skipMeasurements" v-model="skipPhysicalMeasurements" 
             class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
      <label for="skipMeasurements" class="ml-2 text-sm text-gray-700">
        {{ $t('Skip physical measurements') }}
      </label>
    </div>
    
    <div class="flex items-center">
      <input type="checkbox" id="skipCustomization" v-model="skipCustomization" 
             class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
      <label for="skipCustomization" class="ml-2 text-sm text-gray-700">
        {{ $t('Skip customization') }}
      </label>
    </div>
  </div>
            </div>
           
<!-- Step 3: Physical Measurements -->
<!-- Step 2: Physical Measurements -->
<!-- Step 2: Physical Measurements -->
<div v-show="currentStep === 2" class="p-8 w-full">
  <div class="bg-white rounded-lg shadow p-6">
    <!-- Skip Measurements Option -->
    <div class="mb-6 p-4 bg-gray-50 rounded-lg border">
      <div class="flex items-center">
        <input type="checkbox" id="skipPhysicalMeasurements" v-model="skipPhysicalMeasurements" 
               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-5 w-5">
        <label for="skipPhysicalMeasurements" class="ml-3 text-lg font-medium text-gray-700">
          {{ $t('Skip physical measurements') }}
        </label>
      </div>
      <p class="text-sm text-gray-500 mt-2 ml-8">
        {{ $t('Check this if you want to skip physical measurements and proceed to the next step') }}
      </p>
    </div>

    <div v-if="!skipPhysicalMeasurements" class="grid grid-cols-1 md:grid-cols-2 gap-8">
      
      <!-- Column 1 -->
      <div class="space-y-6">
        
        <!-- Neck -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Neck') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.neck.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('neck')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('neck')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="neckFileInput" @change="handleFileUpload($event, 'neck')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.neck.image" class="mt-4">
            <img :src="form.physicalMeasurements.neck.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('neck')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.neck.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.neck.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- Shoulder -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Shoulder') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.shoulder.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('shoulder')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('shoulder')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="shoulderFileInput" @change="handleFileUpload($event, 'shoulder')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.shoulder.image" class="mt-4">
            <img :src="form.physicalMeasurements.shoulder.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('shoulder')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.shoulder.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.shoulder.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- X-Back -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('X-Back') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.xBack.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('xBack')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('xBack')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="xBackFileInput" @change="handleFileUpload($event, 'xBack')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.xBack.image" class="mt-4">
            <img :src="form.physicalMeasurements.xBack.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('xBack')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.xBack.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.xBack.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- X-Front -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('X-Front') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.xFront.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('xFront')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('xFront')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="xFrontFileInput" @change="handleFileUpload($event, 'xFront')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.xFront.image" class="mt-4">
            <img :src="form.physicalMeasurements.xFront.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('xFront')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.xFront.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.xFront.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- Sleeve -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Sleeve') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.sleeve.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('sleeve')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('sleeve')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="sleeveFileInput" @change="handleFileUpload($event, 'sleeve')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.sleeve.image" class="mt-4">
            <img :src="form.physicalMeasurements.sleeve.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('sleeve')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.sleeve.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.sleeve.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- Armhole -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Armhole') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.armhole.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('armhole')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('armhole')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="armholeFileInput" @change="handleFileUpload($event, 'armhole')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.armhole.image" class="mt-4">
            <img :src="form.physicalMeasurements.armhole.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('armhole')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.armhole.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.armhole.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- Round Arm -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Round Arm') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.roundArm.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('roundArm')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('roundArm')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="roundArmFileInput" @change="handleFileUpload($event, 'roundArm')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.roundArm.image" class="mt-4">
            <img :src="form.physicalMeasurements.roundArm.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('roundArm')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.roundArm.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.roundArm.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- Cuff -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Cuff') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.cuff.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('cuff')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('cuff')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="cuffFileInput" @change="handleFileUpload($event, 'cuff')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.cuff.image" class="mt-4">
            <img :src="form.physicalMeasurements.cuff.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('cuff')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.cuff.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.cuff.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

      </div>

      <!-- Column 2 -->
      <div class="space-y-6">
        
        <!-- Bust -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Bust') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.bust.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('bust')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('bust')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="bustFileInput" @change="handleFileUpload($event, 'bust')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.bust.image" class="mt-4">
            <img :src="form.physicalMeasurements.bust.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('bust')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.bust.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.bust.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- PP Down -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('PP Down') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.ppDown.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('ppDown')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('ppDown')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="ppDownFileInput" @change="handleFileUpload($event, 'ppDown')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.ppDown.image" class="mt-4">
            <img :src="form.physicalMeasurements.ppDown.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('ppDown')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.ppDown.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.ppDown.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- Underbust -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Underbust') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.underbust.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('underbust')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('underbust')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="underbustFileInput" @change="handleFileUpload($event, 'underbust')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.underbust.image" class="mt-4">
            <img :src="form.physicalMeasurements.underbust.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('underbust')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.underbust.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.underbust.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- Front Figure -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Front Figure') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.frontFigure.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('frontFigure')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('frontFigure')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="frontFigureFileInput" @change="handleFileUpload($event, 'frontFigure')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.frontFigure.image" class="mt-4">
            <img :src="form.physicalMeasurements.frontFigure.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('frontFigure')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.frontFigure.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.frontFigure.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- Back Figure -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Back Figure') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.backFigure.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('backFigure')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('backFigure')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="backFigureFileInput" @change="handleFileUpload($event, 'backFigure')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.backFigure.image" class="mt-4">
            <img :src="form.physicalMeasurements.backFigure.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('backFigure')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.backFigure.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.backFigure.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- Neckline FB -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Neckline FB') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.necklineFB.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('necklineFB')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('necklineFB')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="necklineFBFileInput" @change="handleFileUpload($event, 'necklineFB')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.necklineFB.image" class="mt-4">
            <img :src="form.physicalMeasurements.necklineFB.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('necklineFB')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.necklineFB.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.necklineFB.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- Waist -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Waist') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.waist.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('waist')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('waist')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="waistFileInput" @change="handleFileUpload($event, 'waist')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.waist.image" class="mt-4">
            <img :src="form.physicalMeasurements.waist.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('waist')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.waist.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.waist.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

        <!-- Hip -->
        <div>
          <label class="block text-md text-gray-900 mb-2 font-medium">{{ $t('Hip') }}</label>
          <div class="flex items-center gap-3 mb-3 border border-gray-300 px-4 py-2">
            <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
              {{ form.physicalMeasurements.hip.image ? $t('Image selected') : $t('Upload Here') }}
            </div>
            <button 
              type="button" 
              @click="openCamera('hip')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
              </svg>
              {{ $t('Capture') }}
            </button>
            <button 
              type="button" 
              @click="openFileInput('hip')"
              class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
              </svg>
              {{ $t('Upload') }}
            </button>
            <input type="file" ref="hipFileInput" @change="handleFileUpload($event, 'hip')" accept="image/*" class="hidden">
          </div>
          <div v-if="form.physicalMeasurements.hip.image" class="mt-4">
            <img :src="form.physicalMeasurements.hip.image" class="h-32 w-full object-cover rounded-md border" />
            <button type="button" @click="removeImage('hip')" class="text-red-500 text-sm mt-2 hover:underline">
              {{ $t('Remove Image') }}
            </button>
          </div>
          <text-input v-model="form.physicalMeasurements.hip.value" :placeholder="$t('Measurement value')" class="mt-3 w-full" />
          <text-input v-model="form.physicalMeasurements.hip.notes" :placeholder="$t('Additional notes')" class="mt-2 w-full" />
        </div>

      </div>
    </div>

    <!-- Skip Measurements Message -->
    <div v-else class="text-center py-8 bg-gray-50 rounded-lg border">
      <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <h3 class="text-lg font-medium text-gray-700 mb-2">{{ $t('Physical Measurements Skipped') }}</h3>
      <p class="text-gray-500">{{ $t('You have chosen to skip physical measurements. You can proceed to the next step.') }}</p>
    </div>
  </div>
</div>
            <!-- Step 4: Measurements & Customizations -->
            <div v-show="currentStep === 3" class="p-8 w-full flex flex-col space-y-6">

              <!-- Accessories Section -->
              <div class="border rounded-lg p-4 bg-gray-50 w-full">
                <div class="flex items-center mb-4">
                  <input type="checkbox" v-model="form.measurementSections.accessories.enabled"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-5 w-5">
                  <span class="ml-3 text-lg font-medium">{{ $t('Accessories') }}</span>
                </div>

                <div v-if="form.measurementSections.accessories.enabled" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div v-for="(item, name) in form.accessories" :key="'acc_' + name" class="flex items-start space-x-4">
                    <div class="flex items-center h-5 mt-1">
                      <input type="checkbox" v-model="item.selected"
                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                    </div>
                    <div class="flex-1">
                      <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t(name) }}</label>
                      <text-input v-if="item.selected" v-model="item.details" class="w-full"
                        :placeholder="$t('Details')" small />
                    </div>
                  </div>
                </div>
              </div>

              <!-- Bodice/Neckline Section -->
              <div class="border rounded-lg p-4 bg-gray-50 w-full">
                <div class="flex items-center mb-4">
                  <input type="checkbox" v-model="form.measurementSections.bodice.enabled"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-5 w-5">
                  <span class="ml-3 text-lg font-medium">{{ $t('Bodice/Neckline') }}</span>
                </div>

                <div v-if="form.measurementSections.bodice.enabled" class="space-y-6">
                  <!-- First Row Options -->
                  <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.neckline.noChanges"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('No changes') }}</label>
                        <text-input v-if="form.neckline.noChanges" v-model="form.neckline.noChangesDetails"
                          class="w-full" :placeholder="$t('Details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.neckline.followCalico"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Follow calico mark')
                          }}</label>
                        <text-input v-if="form.neckline.followCalico" v-model="form.neckline.followCalicoDetails"
                          class="w-full" :placeholder="$t('Details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.neckline.newDesign"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('New design') }}</label>
                        <text-input v-if="form.neckline.newDesign" v-model="form.neckline.newDesignDetails"
                          class="w-full" :placeholder="$t('Design details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.neckline.backToOriginal"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Back to original') }}</label>
                        <text-input v-if="form.neckline.backToOriginal" v-model="form.neckline.backToOriginalDetails"
                          class="w-full" :placeholder="$t('Details')" small />
                      </div>
                    </div>
                  </div>

                  <!-- Front Top Section -->
                  <div class="space-y-4">
                    <h5 class="font-medium text-gray-700">{{ $t('Front Top') }}</h5>

                    <!-- Neckline Options -->
                    <h6 class="text-sm font-medium text-gray-700">{{ $t('Neckline') }}</h6>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.frontNoChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('No changes') }}</label>
                          <text-input v-if="form.neckline.frontNoChanges" v-model="form.neckline.frontNoChangesDetails"
                            class="w-full" :placeholder="$t('Details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.frontFollowCalico"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Follow calico') }}</label>
                          <text-input v-if="form.neckline.frontFollowCalico"
                            v-model="form.neckline.frontFollowCalicoDetails" class="w-full" :placeholder="$t('Details')"
                            small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.frontWithChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('With changes') }}</label>
                          <text-input v-if="form.neckline.frontWithChanges" v-model="form.neckline.frontChangesDetails"
                            class="w-full" :placeholder="$t('Change details')" small />
                        </div>
                      </div>
                    </div>

                    <!-- Embroidery Options -->
                    <h6 class="text-sm font-medium text-gray-700">{{ $t('Embroidery') }}</h6>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.frontEmbroideryNoChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('No changes') }}</label>
                          <text-input v-if="form.neckline.frontEmbroideryNoChanges"
                            v-model="form.neckline.frontEmbroideryNoChangesDetails" class="w-full"
                            :placeholder="$t('Details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.frontEmbroideryWithChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('With changes') }}</label>
                          <text-input v-if="form.neckline.frontEmbroideryWithChanges"
                            v-model="form.neckline.frontEmbroideryDetails" class="w-full"
                            :placeholder="$t('Embroidery details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.frontRemarksEnabled"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Remarks') }}</label>
                          <textarea-input v-if="form.neckline.frontRemarksEnabled" v-model="form.neckline.frontRemarks"
                            class="w-full" :placeholder="$t('Additional remarks')" small />
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Back Top Section -->
                  <div class="space-y-4">
                    <h5 class="font-medium text-gray-700">{{ $t('Back Top') }}</h5>

                    <!-- Neckline Options -->
                    <h6 class="text-sm font-medium text-gray-700">{{ $t('Neckline') }}</h6>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.backNoChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('No changes') }}</label>
                          <text-input v-if="form.neckline.backNoChanges" v-model="form.neckline.backNoChangesDetails"
                            class="w-full" :placeholder="$t('Details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.backFollowCalico"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Follow calico') }}</label>
                          <text-input v-if="form.neckline.backFollowCalico"
                            v-model="form.neckline.backFollowCalicoDetails" class="w-full" :placeholder="$t('Details')"
                            small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.backWithChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('With changes') }}</label>
                          <text-input v-if="form.neckline.backWithChanges" v-model="form.neckline.backChangesDetails"
                            class="w-full" :placeholder="$t('Change details')" small />
                        </div>
                      </div>
                    </div>

                    <!-- Back Tuckle Options -->
                    <h6 class="text-sm font-medium text-gray-700">{{ $t('Back Tuckle') }}</h6>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.tuckleNoChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('No changes') }}</label>
                          <text-input v-if="form.neckline.tuckleNoChanges"
                            v-model="form.neckline.tuckleNoChangesDetails" class="w-full" :placeholder="$t('Details')"
                            small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.tuckleFollowCalico"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Follow calico') }}</label>
                          <text-input v-if="form.neckline.tuckleFollowCalico"
                            v-model="form.neckline.tuckleFollowCalicoDetails" class="w-full"
                            :placeholder="$t('Details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.tuckleWithChangesFull"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Full material') }}</label>
                          <text-input v-if="form.neckline.tuckleWithChangesFull"
                            v-model="form.neckline.tuckleFullDetails" class="w-full"
                            :placeholder="$t('Material details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.tuckleAddLining"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Add lining') }}</label>
                          <text-input v-if="form.neckline.tuckleAddLining" v-model="form.neckline.tuckleLiningDetails"
                            class="w-full" :placeholder="$t('Lining details')" small />
                        </div>
                      </div>
                    </div>

                    <!-- Embroidery Options -->
                    <h6 class="text-sm font-medium text-gray-700">{{ $t('Embroidery') }}</h6>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.backEmbroideryNoChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('No changes') }}</label>
                          <text-input v-if="form.neckline.backEmbroideryNoChanges"
                            v-model="form.neckline.backEmbroideryNoChangesDetails" class="w-full"
                            :placeholder="$t('Details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.backEmbroideryWithChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('With changes') }}</label>
                          <text-input v-if="form.neckline.backEmbroideryWithChanges"
                            v-model="form.neckline.backEmbroideryDetails" class="w-full"
                            :placeholder="$t('Embroidery details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.backRemarksEnabled"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Remarks') }}</label>
                          <textarea-input v-if="form.neckline.backRemarksEnabled" v-model="form.neckline.backRemarks"
                            class="w-full" :placeholder="$t('Additional remarks')" small />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Illusion Neckline Section -->
              <div class="border rounded-lg p-4 bg-gray-50 w-full">
                <div class="flex items-center mb-4">
                  <input type="checkbox" v-model="form.measurementSections.illusion.enabled"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-5 w-5">
                  <span class="ml-3 text-lg font-medium">{{ $t('Illusion Neckline') }}</span>
                </div>

                <div v-if="form.measurementSections.illusion.enabled" class="space-y-6">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.illusionNeckline.fabricToneEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Fabric Tone') }}</label>
                        <text-input v-if="form.illusionNeckline.fabricToneEnabled"
                          v-model="form.illusionNeckline.fabricTone" class="w-full"
                          :placeholder="$t('Fabric tone details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.illusionNeckline.liningEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Lining') }}</label>
                        <text-input v-if="form.illusionNeckline.liningEnabled" v-model="form.illusionNeckline.lining"
                          class="w-full" :placeholder="$t('Lining details')" small />
                      </div>
                    </div>
                  </div>

                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.illusionNeckline.embroidery"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Embroidery') }}</label>
                        <text-input v-if="form.illusionNeckline.embroidery"
                          v-model="form.illusionNeckline.embroideryDetails" class="w-full"
                          :placeholder="$t('Embroidery details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.illusionNeckline.remarksEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Remarks') }}</label>
                        <textarea-input v-if="form.illusionNeckline.remarksEnabled"
                          v-model="form.illusionNeckline.remarks" class="w-full" :placeholder="$t('Additional remarks')"
                          small />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Sleeves Section -->
              <div class="border rounded-lg p-4 bg-gray-50 w-full">
                <div class="flex items-center mb-4">
                  <input type="checkbox" v-model="form.measurementSections.sleeves.enabled"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-5 w-5">
                  <span class="ml-3 text-lg font-medium">{{ $t('Sleeves') }}</span>
                </div>

                <div v-if="form.measurementSections.sleeves.enabled" class="space-y-6">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.sleeves.typeEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Type') }}</label>
                        <select-input v-if="form.sleeves.typeEnabled" v-model="form.sleeves.type" class="w-full" small>
                          <option value="">{{ $t('Select sleeve type') }}</option>
                          <option v-for="type in sleeveTypes" :key="type.value" :value="type.value">
                            {{ type.label }}
                          </option>
                        </select-input>
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.sleeves.lengthEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Length') }}</label>
                        <select-input v-if="form.sleeves.lengthEnabled" v-model="form.sleeves.length" class="w-full"
                          small>
                          <option value="">{{ $t('Select sleeve length') }}</option>
                          <option v-for="length in sleeveLengths" :key="length.value" :value="length.value">
                            {{ length.label }}
                          </option>
                        </select-input>
                      </div>
                    </div>
                  </div>

                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.sleeves.materialToneEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Material Tone') }}</label>
                        <text-input v-if="form.sleeves.materialToneEnabled" v-model="form.sleeves.materialTone"
                          class="w-full" :placeholder="$t('Material tone details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.sleeves.embroidery"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Embroidery') }}</label>
                        <text-input v-if="form.sleeves.embroidery" v-model="form.sleeves.embroideryDetails"
                          class="w-full" :placeholder="$t('Embroidery details')" small />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Off-Shoulder Section -->
              <div class="border rounded-lg p-4 bg-gray-50 w-full">
                <div class="flex items-center mb-4">
                  <input type="checkbox" v-model="form.measurementSections.offShoulder.enabled"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-5 w-5">
                  <span class="ml-3 text-lg font-medium">{{ $t('Off-Shoulder') }}</span>
                </div>

                <div v-if="form.measurementSections.offShoulder.enabled" class="space-y-6">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.offShoulder.materialEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Material') }}</label>
                        <select-input v-if="form.offShoulder.materialEnabled" v-model="form.offShoulder.material"
                          class="w-full" small>
                          <option value="">{{ $t('Select material') }}</option>
                          <option v-for="material in materials" :key="material.value" :value="material.value">
                            {{ material.label }}
                          </option>
                        </select-input>
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.offShoulder.styleEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Style') }}</label>
                        <select-input v-if="form.offShoulder.styleEnabled" v-model="form.offShoulder.style"
                          class="w-full" small>
                          <option value="">{{ $t('Select style') }}</option>
                          <option v-for="style in offShoulderStyles" :key="style.value" :value="style.value">
                            {{ style.label }}
                          </option>
                        </select-input>
                      </div>
                    </div>
                  </div>

                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.offShoulder.embroidery"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Embroidery') }}</label>
                        <text-input v-if="form.offShoulder.embroidery" v-model="form.offShoulder.embroideryDetails"
                          class="w-full" :placeholder="$t('Embroidery details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.offShoulder.remarksEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Remarks') }}</label>
                        <textarea-input v-if="form.offShoulder.remarksEnabled" v-model="form.offShoulder.remarks"
                          class="w-full" :placeholder="$t('Additional remarks')" small />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- Step 4: Taxes & Discounts -->
            <div v-show="currentStep === 4" class="p-8 ltr:-mr-6 rtl:-ml-6 ltr:ml-0 rtl:mr-0 -mb-8 flex flex-wrap">
              <div class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2">
                <label class="form-label" for="taxes">{{ $tc('Tax', 2) }}</label>
                <v-select multiple transition="" input-id="taxes" :options="taxes" v-model="form.taxes"
                  :dir="$page.props.user.account.direction" :placeholder="$t('add_x', { x: $tc('Tax', 2) })"></v-select>
                <div v-if="$page.props.errors?.taxes" class="form-error">{{ $page.props.errors?.taxes }}</div>
              </div>

              <text-input v-model="form.discount" :errors="$page.props.errors?.discount"
                pattern="[0-9]+(\.[0-9]{1,2})?%?" :label="$t('Discount (number or % only)')"
                class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2" />

              <div class="ltr:pr-6 rtl:pl-6 pb-8 w-full border rounded p-4">
                <h3 class="font-bold mb-4">{{ $t('Order Summary') }}</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <h4 class="font-semibold">{{ $t('Customer') }}</h4>
                    <p>{{ customer ? customer.label : 'Not selected' }}</p>
                  </div>
                  <div>
                    <h4 class="font-semibold">{{ $t('Delivery Date') }}</h4>
                    <p>{{ form.delivery_date || 'Not set' }}</p>
                  </div>
                  <div>
                    <h4 class="font-semibold">{{ $t('Services') }}</h4>
                    <ul class="list-disc pl-5">
                      <li v-for="(service, index) in form.services" :key="index">
                        {{ service.name }} ({{ service.qty }} × {{ $number(service.price) }})
                      </li>
                    </ul>
                  </div>
                  <div>
                    <h4 class="font-semibold">{{ $t('Financial Summary') }}</h4>
                    <div class="space-y-1">
                      <div class="flex justify-between">
                        <span>{{ $t('Subtotal') }}:</span>
                        <span>{{ $number(totalAmount) }}</span>
                      </div>
                      <div v-if="form.discount" class="flex justify-between">
                        <span>{{ $t('Discount') }}:</span>
                        <span>-{{ $number(discountAmount) }}</span>
                      </div>
                      <div v-for="(tax, index) in nonCompoundTaxes" :key="'tax-nc-' + index" class="flex justify-between">
                        <span>{{ tax.label }}:</span>
                        <span>{{ $number(calculateTax(tax, false)) }}</span>
                      </div>
                      <div v-for="(tax, index) in compoundTaxes" :key="'tax-c-' + index" class="flex justify-between">
                        <span>{{ tax.label }}:</span>
                        <span>{{ $number(calculateTax(tax, true)) }}</span>
                      </div>
                      <div class="flex justify-between font-bold border-t pt-1 mt-1">
                        <span>{{ $t('Total') }}:</span>
                        <span>{{ $number(totalAmount - discountAmount + taxAmount) }}</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Step 4: Final Details -->
            <div v-show="currentStep === 5" class="p-8 ltr:-mr-6 rtl:-ml-6 ltr:ml-0 rtl:mr-0 -mb-8 flex flex-wrap">
              <file-input type="file" accept="image/*" :label="$t('Photo')" v-model="form.photo"
                class="ltr:pr-6 rtl:pl-6 pb-8 w-full" :errors="$page.props.errors?.photo" />

              <textarea-input v-model="form.note" :errors="$page.props.errors?.note" :label="$t('Comment / Note')"
                class="ltr:pr-6 rtl:pl-6 pb-8 w-full" />

              <div class="ltr:pr-6 rtl:pl-6 pb-8 w-full">
                <h3 class="font-bold mb-4">{{ $t('Final Review') }}</h3>
                <div class="bg-gray-50 p-4 rounded-lg">
                  <div class="mb-4">
                    <h4 class="font-semibold text-lg mb-2">{{ $t('Order Details') }}</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <div>
                        <p><span class="font-medium">{{ $t('Customer') }}:</span> {{ customer ? customer.label : '—' }}
                        </p>
                        <p><span class="font-medium">{{ $t('Reference') }}:</span> {{ form.reference || '—' }}</p>
                        <p><span class="font-medium">{{ $t('Status') }}:</span> {{ form.status }}</p>
                      </div>
                      <div>
                        <p><span class="font-medium">{{ $t('Delivery Date') }}:</span> {{ form.delivery_date || '—' }}
                        </p>
                        <p><span class="font-medium">{{ $t('Priority') }}:</span> {{ form.priority ? form.priority.label
                          : '—' }}
                        </p>
                        <p><span class="font-medium">{{ $t('Assigned To') }}:</span> {{ staff ? staff.label : '—' }}</p>
                      </div>
                    </div>
                  </div>

                  <div class="mb-4">
                    <h4 class="font-semibold text-lg mb-2">{{ $t('Services') }}</h4>
                    <table class="w-full border-collapse">
                      <thead>
                        <tr class="bg-gray-100">
                          <th class="p-2 text-left">{{ $t('Service') }}</th>
                          <th class="p-2 text-center">{{ $t('Qty') }}</th>
                          <th class="p-2 text-right">{{ $t('Price') }}</th>
                          <th class="p-2 text-right">{{ $t('Amount') }}</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-for="(service, index) in form.services" :key="index" class="border-b">
                          <td class="p-2">{{ service.name }} ({{ service.code }})</td>
                          <td class="p-2 text-center">{{ service.qty }}</td>
                          <td class="p-2 text-right">{{ $number(service.price) }}</td>
                          <td class="p-2 text-right">{{ $number(service.price * service.qty) }}</td>
                        </tr>
                      </tbody>
                      <tfoot class="bg-gray-50">
                        <tr>
                          <td colspan="3" class="p-2 text-right font-semibold">{{ $t('Subtotal') }}:</td>
                          <td class="p-2 text-right font-semibold">{{ $number(totalAmount) }}</td>
                        </tr>
                        <tr v-if="form.discount">
                          <td colspan="3" class="p-2 text-right font-semibold">{{ $t('Discount') }}:</td>
                          <td class="p-2 text-right font-semibold">-{{ $number(discountAmount) }}</td>
                        </tr>
                        <tr v-for="(tax, index) in form.taxes" :key="'tax-' + index">
                          <td colspan="3" class="p-2 text-right">{{ tax.label }} ({{ tax.rate }}%):</td>
                          <td class="p-2 text-right">{{ $number(calculateTax(tax, tax.compound)) }}</td>
                        </tr>
                        <tr class="border-t">
                          <td colspan="3" class="p-2 text-right font-bold">{{ $t('Total') }}:</td>
                          <td class="p-2 text-right font-bold">{{ $number(totalAmount - discountAmount + taxAmount) }}
                          </td>
                        </tr>
                      </tfoot>
                    </table>
                  </div>

                  <div v-if="form.note">
                    <h4 class="font-semibold text-lg mb-2">{{ $t('Notes') }}</h4>
                    <p class="whitespace-pre-line">{{ form.note }}</p>
                  </div>
                </div>
              </div>
              <div class="ltr:pr-6 rtl:pl-6 pb-8 w-full border-t pt-6">
                <h3 class="font-bold mb-4">{{ $t('Customer Acknowledgment') }}</h3>

                <div class="bg-gray-50 p-4 rounded-lg">
                  <!-- Terms and Conditions -->
                  <div class="mb-4">
                    <p class="text-sm mb-4">{{ $t('By signing below, I acknowledge that I have reviewed all the order details and measurements, and I confirm they are correct.I understand that any changes after approval may occur  additional charges.') }}</p>

                    <div class="flex items-start">
                      <input type="checkbox" id="acknowledged" v-model="form.acknowledged"
                        class="mt-1 rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      <label for="acknowledged" class="ml-2 block text-sm text-gray-700">
                        {{ $t('I acknowledge and agree to the terms above') }}
                      </label>
                    </div>
                    <div v-if="$page.props.errors?.acknowledged" class="form-error mt-2">
                      {{ $page.props.errors?.acknowledged }}
                    </div>
                  </div>

                  <!-- Signature Section -->
                  <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $t('Signature') }}</label>

                    <!-- Signature Pad -->
                    <SignaturePad v-if="form.acknowledged" v-model="form.signature"
                      @signature-updated="(sig) => form.signature = sig" class="border rounded bg-white p-2" />
                    <div v-else class="bg-gray-100 p-8 text-center text-gray-500 rounded">
                      {{ $t('Please acknowledge the terms above to enable signature') }}
                    </div>

                    <div v-if="$page.props.errors?.signature" class="form-error mt-2">
                      {{ $page.props.errors?.signature }}
                    </div>
                  </div>

                  <!-- Signed By -->
                  <div class="mb-4">
                    <text-input v-model="form.signed_by" :label="$t('Name of Person Signing')"
                      :errors="$page.props.errors?.signed_by" :disabled="!form.acknowledged" class="w-full md:w-1/2" />
                  </div>

                  <!-- Signature Preview -->
                  <div v-if="form.signature" class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $t('Signature Preview') }}</label>
                    <img :src="form.signature" class="border rounded max-w-xs" />
                  </div>
                </div>
              </div>

            </div>

            <!-- Navigation Buttons -->
            <div class="px-8 py-4 bg-gray-100 border-t border-gray-200 flex justify-between items-center">
              <button v-if="currentStep > 0" type="button" @click="prevStep" class="btn-gray">
                {{ $t('Previous') }}
              </button>
              <div v-else></div>

              <button v-if="currentStep < steps.length - 1" type="button" @click="nextStep" class="btn-gray"
                :disabled="!canProceedToNextStep">
                {{ $t('Next') }}
              </button>

              <loading-button v-if="currentStep === steps.length - 1" :loading="sending" class="btn-gray" type="submit">
                {{ $t('create_x', { x: $tc('Order') }) }}
              </loading-button>
            </div>
          </form>
        </div>
      </div>
<Modal :show="cameraActive" max-width="md" :closeable="true" @close="closeCamera">
  <div class="p-4">
    <h3 class="text-lg font-medium mb-4">{{ $t('Capture Image') }}</h3>
    <video ref="cameraVideo" autoplay playsinline class="w-full rounded"></video>
    <div class="flex justify-center mt-4 space-x-2">
      <button type="button" @click="captureImage" 
              class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
        {{ $t('Take Picture') }}
      </button>
      <button type="button" @click="closeCamera" 
              class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
        {{ $t('Cancel') }}
      </button>
    </div>
  </div>
</Modal>
      <!-- Modals -->
      <Modal :show="addMM" max-width="2xl" :closeable="true" @close="() => (addMM = false)">
        <MeasurementForm :modal="addMM" :ddData="ddData" :iservices="services" @close="() => (addMM = false)"
          :action="updateCustomerMeasurement" />
      </Modal>

      <Modal :show="addC" max-width="2xl" :closeable="true" @close="() => (addC = false)">
        <CustomerForm :modal="addC" :action="updateCustomer" @close="() => (addC = false)" />
      </Modal>
      <!-- Add this with your other modals -->
<Modal :show="addDressModal" max-width="2xl" :closeable="true" @close="() => (addDressModal = false)">
  <DressForm 
    :modal="addDressModal" 
    :customer-id="form.customer_id"
    @close="() => (addDressModal = false)"
    @created="dressCreated"
  />
</Modal>
    </div>
  </Layout>

</template>
<script>
import debounce from 'lodash/debounce';
import SignaturePad from '@/Shared/SignaturePad.vue';
import Layout from '@/Shared/Layout.vue';
import Modal from '@/Jetstream/Modal.vue';
import FileInput from '@/Shared/FileInput.vue';
import TextInput from '@/Shared/TextInput.vue';
import SelectInput from '@/Shared/SelectInput.vue';
import CustomerForm from '@/Pages/Customers/Form.vue';
import TextareaInput from '@/Shared/TextareaInput.vue';
import LoadingButton from '@/Shared/LoadingButton.vue';
import TrashedMessage from '@/Shared/TrashedMessage.vue';
import MeasurementForm from '@/Pages/Measurements/Form.vue';
import DressForm from '@/Pages/Dresses/Form.vue';

export default {
  components: {
    Modal,
    Layout,
    FileInput,
    TextInput,
    SelectInput,
    CustomerForm,
    TextareaInput,
    LoadingButton,
    TrashedMessage,
    MeasurementForm,
    SignaturePad,
    DressForm,
  },
  props: {
    members: Array,
    taxes: Array,
    icustomers: Array,
    iservices: Array
  },
  data() {
    return {
        cameraActive: false,
    activeMeasurement: null,
    mediaStream: null,
  skipPhysicalMeasurements: false,
    skipCustomization: false,
      currentStep: 0,
      steps: [
        { title: this.$t('Customer & Info'), completed: false },
        { title: this.$t('Services'), completed: false },
        { title: this.$t('Measurements'), completed: false },
        { title: this.$t('Customization'), completed: false },
        { title: this.$t('Taxes & Discounts'), completed: false },
        { title: this.$t('Review & Submit'), completed: false }
      ],
      addC: false,
      addMM: false,
      ddData: null,
      sending: false,
      form: {
        reference: null,
        customer_id: null,
        assigned_to: null,
        delivery_date: null,
        priority: null,
        note: null,
        services: [],
        customer: null,
        taxes: [],
        discount: null,
        discount_amount: null,
        status: this.$t('Received'),
        photo: null,
   tax_invoice: null,
   tax_invoice_type: 'with-service', // default value

  
  // Order Photo - Data URL for capture/upload
 order_photo: { image: null },
         acknowledged: false,
        signature: null,
        signed_by: null,
  trial_dresses: [], // Array of dress IDs for multiple selection
        final_dress: null, // Single dress ID selected from trial dresses
        // New physical measurements
        physicalMeasurements: {
          neck: {  value: '', image: null, notes: '' },
          shoulder: {  value: '', image: null, notes: '' },
          xBack: {  value: '', image: null, notes: '' },
          xFront: {  value: '', image: null, notes: '' },
          sleeve: {  value: '', image: null, notes: '' },
          armhole: {  value: '', image: null, notes: '' },
          roundArm: {  value: '', image: null, notes: '' },
          cuff: {  value: '', image: null, notes: '' },
          bust: {  value: '', image: null, notes: '' },
          ppDown: {  value: '', image: null, notes: '' },
          underbust: {  value: '', image: null, notes: '' },
          frontFigure: {  value: '', image: null, notes: '' },
          backFigure: {  value: '', image: null, notes: '' },
          necklineFB: {  value: '', image: null, notes: '' },
          waist: {  value: '', image: null, notes: '' },
          hip: {  value: '', image: null, notes: '' },
          skirtLength: {  value: '', image: null, notes: '' }
        },
        measurementSections: {
          accessories: { enabled: false },
          bodice: { enabled: false },
          illusion: { enabled: false },
          sleeves: { enabled: false },
          offShoulder: { enabled: false }
        },
        accessories: {
          Crown: { selected: false, details: '' },
          Veil: { selected: false, details: '' },
          Headpiece: { selected: false, details: '' },
          Bra: { selected: false, details: '' },
          Sides: { selected: false, details: '' },
          Others: { selected: false, details: '' }
        },
        neckline: {
          // Front options
          frontNoChanges: false,
          frontNoChangesDetails: '',
          frontFollowCalico: false,
          frontFollowCalicoDetails: '',
          frontWithChanges: false,
          frontChangesDetails: '',
          frontEmbroideryNoChanges: false,
          frontEmbroideryNoChangesDetails: '',
          frontEmbroideryWithChanges: false,
          frontEmbroideryDetails: '',
          frontRemarksEnabled: false,
          frontRemarks: '',
          // Back options
          backNoChanges: false,
          backNoChangesDetails: '',
          backFollowCalico: false,
          backFollowCalicoDetails: '',
          backWithChanges: false,
          backChangesDetails: '',
          // Tuckle options
          tuckleNoChanges: false,
          tuckleNoChangesDetails: '',
          tuckleFollowCalico: false,
          tuckleFollowCalicoDetails: '',
          tuckleWithChangesFull: false,
          tuckleFullDetails: '',
          tuckleAddLining: false,
          tuckleLiningDetails: '',
          // Back embroidery
          backEmbroideryNoChanges: false,
          backEmbroideryNoChangesDetails: '',
          backEmbroideryWithChanges: false,
          backEmbroideryDetails: '',
          backRemarksEnabled: false,
          backRemarks: ''
        },
        illusionNeckline: {
          fabricTone: '',
          lining: '',
          fabricToneEnabled: false,
          liningEnabled: false,
          embroidery: false,
          embroideryDetails: '',
          remarks: '',
          remarksEnabled: false
        },
        sleeves: {
          type: '',
          length: '',
          typeEnabled: false,
          lengthEnabled: false,
          materialTone: '',
          materialToneEnabled: false,
          embroidery: false,
          embroideryDetails: ''
        },
        offShoulder: {
          material: '',
          style: '',
          materialEnabled: false,
          styleEnabled: false,
          embroidery: false,
          embroideryDetails: '',
          remarks: '',
          remarksEnabled: false
        },
        measurement_image: '/images/measurement.png' // Static image path
      },


      tax: null,
      services: [],
      service: null,
      customers: [],
      priority: null,
      staff_members: [],
      customer: null,
      staff: null,
      priorities: [
        { label: this.$t('Normal'), value: 1 },
        { label: this.$t('High'), value: 2 },
        { label: this.$t('Urgent'), value: 3 },
      ],
      necklineOptions: [
        { value: 'sweetheart', label: 'Sweetheart' },
        { value: 'v-neck', label: 'V-Neck' },
        // ... other options
      ],
      sleeveTypes: [
        { value: 'cap', label: 'Cap Sleeves' },
        { value: 'short', label: 'Short Sleeves' },
        // ... other options
      ],
      sleeveLengths: [
        { value: 'short', label: 'Short' },
        { value: '3/4', label: '3/4 Length' },
        // ... other options
      ],
      materials: [
        { value: 'lace', label: 'Lace' },
        { value: 'chiffon', label: 'Chiffon' },
        // ... other options
      ],
      offShoulderStyles: [
        { value: 'classic', label: 'Classic' },
        { value: 'ruffled', label: 'Ruffled' },
        // ... other options
      ],
          dresses: [],
    dress: null,
    addDressModal: false,
    newDress: {
      code: '',
      name: '',
      description: '',
      color: '',
      fabric: '',
      style: ''
    }
    };
    
  },
  computed: {
      // Available dresses for final selection (filtered from trial dresses)
    availableFinalDresses() {
      if (!this.form.trial_dresses.length) return [];
      
      return this.dresses.filter(dress => 
        this.form.trial_dresses.includes(dress.id)
      );
    },
    anyMeasurementSectionEnabled() {
      return Object.values(this.form.measurementSections).some(section => section.enabled);
    },
    discountAmount() {
      if (!this.form.discount) {
        return 0;
      }
      if (this.form.discount.indexOf('%') !== -1) {
        const discount = this.form.discount.split('%');
        return parseFloat(this.totalAmount * (parseFloat(discount) / 100), 4);
      }
      return parseFloat(this.form.discount);
    },
    compoundTaxes() {
      return this.form.taxes.filter(t => t.compound);
    },
    nonCompoundTaxes() {
      return this.form.taxes.filter(t => !t.compound);
    },
    nonCompoundTaxesAmount() {
      return this.nonCompoundTaxes.reduce((a, t) => a + this.calculateTax(t, false), 0);
    },
    taxAmount() {
      return this.nonCompoundTaxesAmount + this.compoundTaxes.reduce((a, t) => a + this.calculateTax(t, true), 0);
    },
    totalAmount() {
      return this.form.services.reduce((a, s) => parseFloat(s.price) * parseFloat(s.qty) + a, 0);
    },
    totalQuantity() {
      return this.form.services.reduce((a, s) => parseFloat(s.qty) + a, 0);
    },
    canProceedToNextStep() {
      switch (this.currentStep) {
        case 0: // Customer & Basic Info
          return !!this.form.customer_id && !!this.form.delivery_date;
        case 1: // Services
          return this.form.services.length > 0;
        case 2: // Measurements
          // return Object.values(this.form.physicalMeasurements).some(m => m.enabled);
          return true;
        case 3: // Customization
          return true; // No required fields
        case 4: // Taxes & Discounts
          return true; // No required fields
        default:
          return true;
      }
    },
    isStepCompleted() {
      return (index) => {
        if (index === 2 && this.skipPhysicalMeasurements) return true;
        if (index === 3 && this.skipCustomization) return true;
        if (index === 0) return !!this.form.customer_id;
        if (index === 1) return this.form.services.length > 0;
        if (index === 2) return Object.values(this.form.physicalMeasurements).some(m => m.enabled);
        return this.steps[index].completed;
      };
    }
  },
  watch: {
   
    currentStep(newVal, oldVal) {
      if (newVal > oldVal) {
        this.steps[oldVal].completed = true;
      }
    },
  // },
  
    
    // Reset dress selections when customer changes
     // Reset final dress when trial dresses change
    'form.trial_dresses': {
      handler(newTrialDresses) {
        // If final dress is no longer in trial dresses, clear it
        if (this.form.final_dress && !newTrialDresses.includes(this.form.final_dress)) {
          this.form.final_dress = null;
        }
        
        // If only one dress is selected in trial, auto-select it as final
        if (newTrialDresses.length === 1 && !this.form.final_dress) {
          this.form.final_dress = newTrialDresses[0];
        }
      },
      deep: true
    },
    
    // Reset dress selections when customer changes
    'form.customer_id': {
      handler(newCustomerId) {
        if (!newCustomerId) {
          this.form.trial_dresses = [];
          this.form.final_dress = null;
          this.dresses = [];
        } else {
          // Load customer's dresses when customer is selected
          this.loadCustomerDresses();
        }
      }
    }
  },
  
  mounted() {
    this.services = this.iservices;
    this.customers = this.icustomers;
    this.staff_members = this.members;
//  if (this.form.customer_id) {
//     this.searchDresses('', () => {});
//   }
    if (this.$page.props.user.account.default_tax) {
      this.tax = this.taxes.find(t => t.value == this.$page.props.user.account.default_tax);
      this.form.taxes = [{ ...this.tax }];
    }

    if (!this.$page.props.user.owner) {
      this.form.assigned_to = this.$page.props.user.id;
    }
  },
  methods: {

      handleTaxInvoiceUpload(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    if (!file.type.match('image.*')) {
      alert(this.$t('Please select an image file.'));
      return;
    }
    
    this.form.tax_invoice = file;
  },
    openCamera(measurement) {
    this.activeMeasurement = measurement;
    this.cameraActive = true;
    
    // Initialize camera after modal is shown
    this.$nextTick(() => {
      this.initializeCamera();
    });
  },
  
  // Initialize camera access
  async initializeCamera() {
    try {
      this.mediaStream = await navigator.mediaDevices.getUserMedia({ 
        video: { facingMode: 'environment' } 
      });
      if (this.$refs.cameraVideo) {
        this.$refs.cameraVideo.srcObject = this.mediaStream;
      }
    } catch (error) {
      console.error('Error accessing camera:', error);
      alert(this.$t('Unable to access camera. Please check permissions.'));
      this.closeCamera();
    }
  },
  
  // Capture image from camera
  // captureImage() {
  //   if (!this.$refs.cameraVideo) return;
    
  //   const video = this.$refs.cameraVideo;
  //   const canvas = document.createElement('canvas');
  //   canvas.width = video.videoWidth;
  //   canvas.height = video.videoHeight;
  //   const ctx = canvas.getContext('2d');
  //   ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    
  //   // Convert to data URL
  //   const imageData = canvas.toDataURL('image/jpeg');
    
  //   // Set the image to the active measurement
  //   if (this.activeMeasurement) {
  //     this.form.physicalMeasurements[this.activeMeasurement].image = imageData;
  //        if (!this.form.order_photo) {
  //     this.form.order_photo = { image: null };
  //   }
  //   this.form.order_photo.image = imageData;

  //   }
    
  //   this.closeCamera();
  // },
  

  captureImage() {
  if (!this.$refs.cameraVideo) return;
  
  const video = this.$refs.cameraVideo;
  const canvas = document.createElement('canvas');
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  const ctx = canvas.getContext('2d');
  ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
  
  // Convert to data URL
  const imageData = canvas.toDataURL('image/jpeg');
  
  // Set the image to the active measurement - FIXED VERSION
  if (this.activeMeasurement) {
    if (this.activeMeasurement === 'order_photo') {
      // Handle order_photo capture
      if (!this.form.order_photo) {
        this.form.order_photo = { image: null };
      }
      this.form.order_photo.image = imageData;
    } else {
      // Handle physical measurements (neck, shoulder, etc.)
      if (this.form.physicalMeasurements[this.activeMeasurement]) {
        this.form.physicalMeasurements[this.activeMeasurement].image = imageData;
      }
    }
  }
  
  this.closeCamera();
},
  // Close camera and clean up
  closeCamera() {
    if (this.mediaStream) {
      this.mediaStream.getTracks().forEach(track => track.stop());
      this.mediaStream = null;
    }
    this.cameraActive = false;
    this.activeMeasurement = null;
  },
  
  // Open file input for a specific measurement
  // openFileInput(measurement) {
  //   this.activeMeasurement = measurement;
  //   this.$refs[`${measurement}FileInput`].click();
  // },
  openFileInput(measurement) {
  this.activeMeasurement = measurement;
  
  // For order_photo, use the specific ref name
  const refName = measurement === 'order_photo' ? 'order_photoFileInput' : `${measurement}FileInput`;
  
  if (this.$refs[refName]) {
    this.$refs[refName].click();
  } else {
    console.error('File input ref not found:', refName, 'Available refs:', Object.keys(this.$refs));
  }
},
  // Handle file upload
  // handleFileUpload(event, measurement) {
  //   const file = event.target.files[0];
  //   if (!file) return;
    
  //   if (!file.type.match('image.*')) {
  //     alert(this.$t('Please select an image file.'));
  //     return;
  //   }
    
  //   const reader = new FileReader();
  //   reader.onload = (e) => {
  //     this.form.physicalMeasurements[measurement].image = e.target.result;
  //   };
  //   reader.readAsDataURL(file);
    
  //   // Reset the file input
  //   event.target.value = '';
  // },
  // Handle file upload
handleFileUpload(event, measurement) {
  const file = event.target.files[0];
  if (!file) return;
  
  if (!file.type.match('image.*')) {
    alert(this.$t('Please select an image file.'));
    return;
  }
  
  const reader = new FileReader();
  reader.onload = (e) => {
    console.log('File upload for:', measurement, 'Data:', e.target.result);
    
    if (measurement === 'order_photo') {
      // Ensure order_photo exists and set the image
      if (!this.form.order_photo) {
        this.form.order_photo = { image: null };
      }
      this.form.order_photo.image = e.target.result;
      console.log('Order photo updated:', this.form.order_photo);
    } else {
      // Handle physical measurements
      if (this.form.physicalMeasurements && this.form.physicalMeasurements[measurement]) {
        this.form.physicalMeasurements[measurement].image = e.target.result;
      }
    }
  };
  reader.readAsDataURL(file);
  
  // Reset the file input
  event.target.value = '';
},
  // Remove image from a measurement
  // removeImage(measurement) {
  //   this.form.physicalMeasurements[measurement].image = null;
  // },
  removeImage(measurement) {
  if (measurement === 'order_photo') {
    // Handle order_photo removal
    if (this.form.order_photo) {
      this.form.order_photo.image = null;
    }
  } else {
    // Handle physical measurements removal
    if (this.form.physicalMeasurements[measurement]) {
      this.form.physicalMeasurements[measurement].image = null;
    }
  }
},
     dataURLtoBlob(dataURL) {
    try {
      const arr = dataURL.split(',');
      const mime = arr[0].match(/:(.*?);/)[1];
      const bstr = atob(arr[1]);
      let n = bstr.length;
      const u8arr = new Uint8Array(n);
      
      while (n--) {
        u8arr[n] = bstr.charCodeAt(n);
      }
      
      return new Blob([u8arr], { type: mime });
    } catch (error) {
      console.error('Error converting data URL to blob:', error);
      return null;
    }
  },
//       addDress() {
//     if (!this.form.customer_id) {
//       this.$page.props.flash.error = this.$t('Please select a customer first');
//       return;
//     }
//     this.addDressModal = true;
//   },
  
//   createDress() {
//     this.$inertia.post(route('dresses.store'), {
//       ...this.newDress,
//       customer_id: this.form.customer_id
//     }, {
//       onSuccess: () => {
//         this.addDressModal = false;
//         this.searchDresses('', () => {});
//         this.newDress = {
//           code: '',
//           name: '',
//           description: '',
//           color: '',
//           fabric: '',
//           style: ''
//         };
//       }
//     });
//   },
  
//   dressChanged(dressId) {
//       if (!dressId) return;

//     this.form.dress_id = dressId;
//     // Optionally load dress measurements if needed
//     if (dressId) {
//       const dress = this.dresses.find(d => d.id === dressId);
//       if (dress && dress.measurements) {
//         // Apply dress measurements to form if needed
//       }
//     }
//   },
//   dressCreated(dress) {
//   // Add the new dress to the dresses list
//   this.dresses = [{ 
//     id: dress.id, 
//     code: dress.code, 
//     name: dress.name 
//   }, ...this.dresses];
  
//   // Select the newly created dress
//   this.dress = dress.id;
//   this.form.dress_id = dress.id;
  
//   this.addDressModal = false;
// },
//   searchDresses(search, loading) {
//     if (search) {
//       loading(true);
//       this.searchingDresses(loading, search, this);
//     } else if (this.form.customer_id) {
//       // Load customer's dresses when no search term
//       loading(true);
//       fetch(this.route('ajax.dresses') + `?customer_id=${this.form.customer_id}`).then(res => {
//         res.json().then(data => {
//           this.dresses = data;
//           loading(false);
//         });
//       });
//     }
//   },
    addDress() {
      if (!this.form.customer_id) {
        this.$page.props.flash.error = this.$t('Please select a customer first');
        return;
      }
      this.addDressModal = true;
    },
    
    dressCreated(dress) {
      // Add the new dress to the dresses list
      this.dresses = [{ 
        id: dress.id, 
        code: dress.code, 
        name: dress.name 
      }, ...this.dresses];
      
      // Automatically add new dress to trial dresses
      this.form.trial_dresses = [...this.form.trial_dresses, dress.id];
       // If this is the first dress, auto-select it as final
      if (this.form.trial_dresses.length === 1) {
        this.form.final_dress = dress.id;
      }
      this.addDressModal = false;
    },
    
    searchDresses(search, loading) {
      if (!this.form.customer_id) {
        this.dresses = [];
        if (loading) loading(false);
        return;
      }
      
      if (search) {
        loading(true);
        this.searchingDresses(loading, search, this);
      } else {
        // Load all customer's dresses when no search term
        loading(true);
        fetch(this.route('ajax.dresses') + `?customer_id=${this.form.customer_id}`).then(res => {
          res.json().then(data => {
            this.dresses = data;
            loading(false);
          });
        });
      }
    },
        loadCustomerDresses() {
      if (!this.form.customer_id) return;
      
      fetch(this.route('ajax.dresses') + `?customer_id=${this.form.customer_id}`)
        .then(res => res.json())
        .then(data => {
          this.dresses = data;
        })
        .catch(error => {
          console.error('Error loading dresses:', error);
          this.dresses = [];
        });
    },
    searchingDresses: debounce((loading, search, vm) => {
      const url = vm.route('ajax.dresses') + 
        `?search=${escape(search)}` + 
        (vm.form.customer_id ? `&customer_id=${vm.form.customer_id}` : '');
      
      fetch(url).then(res => {
        res.json().then(data => {
          vm.dresses = data;
          loading(false);
        });
      });
    }, 350),
  // searchingDresses: debounce((loading, search, vm) => {
  //   const url = vm.route('ajax.dresses') + 
  //     `?search=${escape(search)}` + 
  //     (vm.form.customer_id ? `&customer_id=${vm.form.customer_id}` : '');
    
  //   fetch(url).then(res => {
  //     res.json().then(data => {
  //       vm.dresses = data;
  //       loading(false);
  //     });
  //   });
  // }, 350),
   searchDresses(search, loading) {
      // This method is kept for v-select compatibility but does nothing
      // since we're loading all dresses at once
      if (loading) {
        loading(false);
      }
    },
    nextStep() {
      if (this.canProceedToNextStep) {
        // this.currentStep++;
           if (this.currentStep === 1) { // After services step
        if (this.skipPhysicalMeasurements && this.skipCustomization) {
          // Skip both measurements and customization
          this.currentStep = 4; // Go directly to Taxes & Discounts
        } else if (this.skipPhysicalMeasurements) {
          // Skip measurements only
          this.currentStep = 3; // Go to Customization
        } else if (this.skipCustomization) {
          // Skip customization only
          this.currentStep = 4; // Go to Taxes & Discounts after measurements
        } else {
          // Don't skip anything
          this.currentStep++;
        }
      } else {
        // Normal step progression
        this.currentStep++;
      }
      } else {
        this.showStepError();
      }
    },
    prevStep() {
      this.currentStep--;
    },
    goToStep(index) {
      if (this.isStepCompleted(index) || index < this.currentStep) {
        this.currentStep = index;
      }
    },
    showStepError() {
      switch (this.currentStep) {
        case 0:
          if (!this.form.customer_id) {
            this.$page.props.errors.customer_id = this.$t('Customer is required');
          }
          if (!this.form.delivery_date) {
            this.$page.props.errors.delivery_date = this.$t('Delivery date is required');
          }
          break;
        case 1:
          if (this.form.services.length === 0) {
            this.$page.props.errors.services = this.$t('At least one service is required');
          }
          break;
        case 2:
          if (!Object.values(this.form.physicalMeasurements).some(m => m.enabled)) {
            this.$page.props.errors.physicalMeasurements = this.$t('At least one measurement is required');
          }
          break;
      }
    },
    addCustomer() {
      this.addC = true;
    },
    updateCustomer(c) {
      const customer = { id: c.id, value: c.id, label: c.name, measurements: [] };
      this.customerChanged(customer);
      this.customers = [customer, ...this.customers];
      this.addC = false;
    },
    addToOrder(s) {
      const measurements = this.getServiceMeasurements(s.id);
      this.form.services.push({
        ...s,
        service_id: s.id,
        qty: 1,
        price: s.price || 0,
        measurement_id: measurements && measurements.length ? measurements[0].id : null,
      });
      this.service = null;
    },
    calculateTax(tax, compound = false) {
      if (compound) {
        return (this.totalAmount - this.discountAmount + this.nonCompoundTaxesAmount) * (parseFloat(tax.rate) / 100);
      }
      return (this.totalAmount - this.discountAmount) * (parseFloat(tax.rate) / 100);
    },
    updateCustomerMeasurement(m) {
      this.form.customer = {
        ...this.form.customer,
        measurements: [...this.form.customer.measurements, m]
      };

      const services = this.form.services.map(s => {
        if (s.service_id == m.service_id) {
          s.measurement_id = m.id;
        }
        return s;
      });

      this.$nextTick(() => {
        this.form.services = [...services];
        this.addMM = false;
      });
    },
    addMeasurement(sid) {
      const service = this.services.find(os => os.id == sid);
      if (service && this.customer) {
        const serviceData = {
          label: service.name,
          value: service.id,
          measurement_fields: service.measurement_fields
        };
        const name = `${this.customer.label}'s ${service.label}`;
        this.ddData = { name, service: serviceData, customer: this.customer };
        this.addMM = true;
      } else {
        this.$page.props.flash.error = this.$t('Please select the customer first');
      }
    },
    getServiceMeasurements(sid) {
      if (this.form.customer) {
        return this.form.customer.measurements.filter(m => m.service_id == sid);
      }
      return [];
    },
    deleteService(si) {
      this.form.services.splice(si, 1);
    },
    staffChanged(s) {
      this.staff = s ? s : null;
      this.form.assigned_to = s ? s.value : null;
    },
    priorityChanged(p) {
      this.priority = p ? p : null;
      this.form.priority = p ? p.value : null;
    },
    customerChanged(c) {
      this.customer = c ? c : null;
      this.form.customer = c ? c : null;
      this.form.customer_id = c ? c.value : null;

      // Reset measurements when customer changes
      this.form.services = this.form.services.map(s => {
        s.measurement_id = null;
        return s;
      });
    },
    searchCustomers(search, loading) {
      if (search) {
        loading(true);
        this.searchingCustomers(loading, search, this);
      }
    },
    searchingCustomers: debounce((loading, search, vm) => {
      fetch(vm.route('ajax.customers') + '?measurements=1&search=' + escape(search)).then(res => {
        res.json().then(data => (vm.customers = data));
        loading(false);
      });
    }, 350),
    searchServices(search, loading) {
      if (search) {
        loading(true);
        this.searchingServices(loading, search, this);
      }
    },
    searchingServices: debounce((loading, search, vm) => {
      fetch(vm.route('ajax.services') + '?full=1&search=' + escape(search)).then(res => {
        res.json().then(data => (vm.services = data));
        loading(false);
      });
    }, 350),
    searchStaff(search, loading) {
      if (search) {
        loading(true);
        this.searchingStaff(loading, search, this);
      }
    },
    searchingStaff: debounce((loading, search, vm) => {
      fetch(vm.route('ajax.staff') + '?search=' + escape(search)).then(res => {
        res.json().then(data => (vm.staff_members = data));
        loading(false);
      });
    }, 350),
    submit() {
         // Add dress validation
      if (this.form.trial_dresses.length === 0) {
        this.$page.props.errors.trial_dresses = this.$t('At least one trial dress is required');
        this.sending = false;
        return;
      }

      if (!this.form.final_dress) {
        this.$page.props.errors.final_dress = this.$t('Final dress selection is required');
        this.sending = false;
        return;
      }
      if (!this.form.acknowledged) {
        this.$page.props.errors.acknowledged = this.$t('You must acknowledge the terms to submit the order');
        this.sending = false;
        return;
      }

      if (!this.form.signature) {
        this.$page.props.errors.signature = this.$t('Signature is required');
        this.sending = false;
        return;
      }

      if (!this.form.signed_by) {
        this.$page.props.errors.signed_by = this.$t('Name is required for signature');
        this.sending = false;
        return;
      }
      this.sending = true;
      const data = new FormData();
      // Add dress data to form
      data.append('trial_dresses', JSON.stringify(this.form.trial_dresses));
      data.append('final_dress', this.form.final_dress);
      // Helper function to properly format values
      const formatValue = (value) => {
        if (typeof value === 'boolean') return value ? '1' : '0';
        if (value === null || value === undefined) return '';
        return value;
      };
     if (this.form.signature) {
  // Convert data URL to blob
  const blob = this.dataURLtoBlob(this.form.signature);
  data.append('signature', blob, 'signature.png');
}

// Signed by
data.append('signed_by', this.form.signed_by || '');
      // Add basic form fields
      const basicFields = [
        'reference', 'customer_id', 'assigned_to', 'delivery_date',
        'status', 'note', 'discount', 'photo', 'measurement_image'
      ];

      basicFields.forEach(key => {
        data.append(key, formatValue(this.form[key]));
      });
  const dateFields = [
    'order_date', 'size_date', 'prova_date', 
    'dress_order_before_date', 'dress_order_after_date', 
    'delivery_date'
  ];
  
  dateFields.forEach(key => {
    if (this.form[key]) {
      data.append(key, this.form[key]);
    }
  });
    if (this.form.order_photo && this.form.order_photo.image) {
    if (this.form.order_photo.image instanceof File) {
      // It's a file upload
      data.append('order_photo', this.form.order_photo.image);
    } else if (typeof this.form.order_photo.image === 'string' && this.form.order_photo.image.startsWith('data:image')) {
      // It's a base64 image from camera capture
      const blob = this.dataURLtoBlob(this.form.order_photo.image);
      data.append('order_photo', blob, 'order_photo.png');
    }
  }

  // Add tax_invoice
  if (this.form.tax_invoice instanceof File) {
    data.append('tax_invoice', this.form.tax_invoice);
  }
      // Handle priority separately
      data.append('priority', this.form.priority ? this.form.priority.value : '');

      // Add services
      this.form.services.forEach((service, index) => {
        Object.entries(service).forEach(([key, value]) => {
          if (key !== 'measurement_id' || value) { // Only include measurement_id if it has a value
            data.append(`services[${index}][${key}]`, formatValue(value));
          }
        });
      });

      // Add taxes
      this.form.taxes.forEach((tax, index) => {
        Object.entries(tax).forEach(([key, value]) => {
          data.append(`taxes[${index}][${key}]`, formatValue(value));
        });
      });
      // Add physical measurements
      Object.entries(this.form.physicalMeasurements).forEach(([name, measurement]) => {
        if (measurement.enabled) {
          data.append(`physicalMeasurements[${name}][value]`, measurement.value);
          data.append(`physicalMeasurements[${name}][notes]`, measurement.notes);
          if (measurement.image) {
            data.append(`physicalMeasurements[${name}][image]`, measurement.image);
          }
        }
      });

      // Add measurement sections enabled status
      Object.entries(this.form.measurementSections).forEach(([section, config]) => {
        data.append(`measurementSections[${section}][enabled]`, formatValue(config.enabled));
      });

      // Process accessories - ensure proper boolean values
      Object.entries(this.form.accessories).forEach(([name, accessory]) => {
        data.append(`accessories[${name}][selected]`, formatValue(accessory.selected));
        if (accessory.details) {
          data.append(`accessories[${name}][details]`, accessory.details);
        }
      });

      // Process all measurement sections
      const measurementSections = {
        neckline: this.form.neckline,
        illusionNeckline: this.form.illusionNeckline,
        sleeves: this.form.sleeves,
        offShoulder: this.form.offShoulder
      };

      Object.entries(measurementSections).forEach(([section, values]) => {
        Object.entries(values).forEach(([key, value]) => {
          // Skip empty details fields
          if (key.endsWith('Details') && !value) return;
          // Skip empty remarks
          if (key === 'remarks' && !value) return;

          data.append(`${section}[${key}]`, formatValue(value));
        });
      });

 
// Handle nested objects properly
const serializeNested = (prefix, obj) => {
  Object.entries(obj).forEach(([key, value]) => {
    if (value !== null && value !== undefined) {
      const fullKey = `${prefix}[${key}]`;
      if (typeof value === 'object' && !(value instanceof File)) {
        serializeNested(fullKey, value);
      } else {
        data.append(fullKey, value);
      }
    }
  });
};

// Serialize physical measurements
serializeNested('physicalMeasurements', this.form.physicalMeasurements);

// Handle file uploads separately
Object.entries(this.form.physicalMeasurements).forEach(([name, measurement]) => {
  if (measurement.image instanceof File) {
    data.append(`physicalMeasurements[${name}][image]`, measurement.image);
  }
});
      this.$inertia.post(this.route('orders.store'), data, {
        onFinish: () => {
          this.sending = false;
        },
        onError: (errors) => {
          console.error('Submission error:', errors);
        },
      });
    },
  },
  dataURLtoBlob(dataURL) {
    const arr = dataURL.split(',');
    const mime = arr[0].match(/:(.*?);/)[1];
    const bstr = atob(arr[1]);
    let n = bstr.length;
    const u8arr = new Uint8Array(n);

    while (n--) {
      u8arr[n] = bstr.charCodeAt(n);
    }

    return new Blob([u8arr], { type: mime });
  }
};
</script>