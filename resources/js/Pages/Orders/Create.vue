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
          <!-- <div class="flex border-b">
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
          </div> -->

           <form @submit.prevent="submit" class="space-y-8 bg-white p-8 rounded shadow mx-auto mt-8">
        <div class="grid grid-cols-2 gap-8">
          <div>
            <div class="flex items-center justify-between mb-2">
              <label class="text-md text-gray-900 font-medium">Search Customer</label>
              <button type="button" class="text-xs underline"   @click="addCustomer">Do'nt Find any customer ? <span class="font-semibold">Add New</span></button>
            </div>
          <v-select transition="" v-model="customer" :clearable="false" :options="customers"
                  input-id="customer_id" @input="customerChanged" @search="searchCustomers"
                  @option:selected="customerChanged" :dir="$page.props.user.account.direction"
                  :placeholder="$t('search_x', { x: $tc('Customer') })"
                  :class="{ error: $page.props.errors?.customer_id && $page.props.errors?.customer_id.length }"></v-select>
        <div v-if="$page.props.errors?.customer_id" class="form-error mt-2">{{ $page.props.errors?.customer_id }}</div>
          </div>

          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Sales Executive</label>
            <div class="relative">
              <v-select transition="" :value="staff" :clearable="false" @input="staffChanged" @search="searchStaff"
                  input-id="assigned_to" :options="staff_members" @option:selected="staffChanged"
                  :dir="$page.props.user.account.direction" 
                   placeholder="Choose here"                  
                  :class="{ error: $page.props.errors?.assigned_to && $page.props.errors?.assigned_to.length }"></v-select>
            </div>
                    <div v-if="$page.props.errors?.assigned_to" class="form-error mt-2">{{ $page.props.errors?.assigned_to }}</div>

          </div>
        </div>

        <div class="grid grid-cols-2 gap-8">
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
            </div>
          </div>

          <div>
            <label class="block text-nd text-gray-900 mb-2 font-medium">Size Date</label>
            <div class="relative">
                <input 
                v-model="form.size_date"
                type="date" 
                 :errors="$page.props.errors?.size_date"
                placeholder="Choose date"
                class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
              />
            </div>
          </div>
        </div>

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

        <div class="grid grid-cols-2 gap-8">
          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Collection Date</label>
            <div class="relative">
             <input 
                type="date" 
                 v-model="form.delivery_date" 
            :errors="$page.props.errors?.delivery_date"
                            placeholder="Choose date"
                class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
              />
            </div>
          </div>

          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Dress Option</label>
            <div class="relative">
              <!-- <select 
                v-model="form.dressOption"
                class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 appearance-none text-sm text-gray-500"
              >
                <option value="">Choose dress</option>
                <option value="dress1">Dress 1</option>
                <option value="dress2">Dress 2</option>
              </select>
              <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg> -->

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
            </div>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-8">
          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Dress Order Before</label>
            <div class="relative">
          <input 
            type="date" 
            v-model="form.dress_order_before_date" 
            :errors="$page.props.errors?.dress_order_before_date"
            class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
            placeholder="Choose date"
          />
            </div>
          </div>

          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Dress Order After</label>
            <div class="relative">
               <input 
            type="date" 
            pattern="\d{4}-\d{2}-\d{2}" 
            v-model="form.dress_order_after_date" 
            :errors="$page.props.errors?.dress_order_after_date"
            class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
            placeholder="Choose date"
          />
            </div>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-8">
          <div>
            <div class="flex items-center justify-between mb-2">
              <label class="text-md text-gray-900 font-medium">Dress Code</label>
              <button type="button" class="text-xs underline"   @click="addDress">Do'nt Find any dress ? <span class="font-semibold">Add New</span></button>
            </div>
            <div class="relative mb-4">
             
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

            <div class="space-y-3">
              <div v-for="(item, index) in dressItems" :key="index" class="flex items-center justify-between">
                <span class="text-sm text-gray-900">{{ item.code }}</span>
                <div class="flex items-center gap-3">
                  <span class="text-sm text-gray-900">{{ item.status }}</span>
                  <button 
                    type="button"
                    @click="toggleDressStatus(index)"
                    :class="[
                      'relative inline-flex h-6 w-11 items-center rounded-full transition-colors',
                      item.active ? 'bg-gray-800' : 'bg-gray-300'
                    ]"
                  >
                    <span 
                      :class="[
                        'inline-block h-4 w-4 transform rounded-full bg-white transition-transform',
                        item.active ? 'translate-x-6' : 'translate-x-1'
                      ]"
                    />
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Notes</label>
            <textarea 
              v-model="form.description"
              rows="8"
              class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 resize-none text-sm"
            ></textarea>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-8">
          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Upload Image</label>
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
            <!-- <div class="flex items-center gap-3 mb-6 border border-gray-300 px-4 py-2">
              <div class="flex-1 px-4 py-2.5 text-sm text-gray-400">
                Upload Here
              </div>
              <button type="button" class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Capture
              </button>
              <button type="button" class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 text-sm hover:bg-gray-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                </svg>
                Upload
              </button>
            </div> -->

            <label class="block text-md text-gray-900 mb-2 font-medium">Signature</label>
            <div class="border border-gray-300 h-48 bg-white">
              <!-- <canvas 
                ref="signatureCanvas"
                @mousedown="startDrawing"
                @mousemove="draw"
                @mouseup="stopDrawing"
                @mouseleave="stopDrawing"
                class="w-full h-full cursor-crosshair"
              ></canvas> -->

                <SignaturePad v-if="form.acknowledged" v-model="form.signature"
                      @signature-updated="(sig) => form.signature = sig" class="border rounded bg-white p-2" />
                    <div v-else class="bg-gray-100 p-8 text-center text-gray-500 rounded">
                      {{ $t('Please acknowledge the terms above to enable signature') }}
                    </div>

                    <div v-if="$page.props.errors?.signature" class="form-error mt-2">
                      {{ $page.props.errors?.signature }}
                    </div>
            </div>

            
          </div>
   <!-- Signature Preview -->
                  <!-- <div v-if="form.signature" class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">{{ $t('Signature Preview') }}</label>
                    <img :src="form.signature" class="border rounded max-w-xs" />
                  </div> -->
          <div>
            <div class="bg-gray-50 p-4 border border-gray-200 h-80 overflow-y-auto">
            <label class="block text-lg text-gray-900 mb-2 font-medium">Term and Condition</label>
              <p class="text-md text-gray-600 leading-relaxed mb-3">
                Accept Terms & Conditions / Company Policy Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequatAccept Terms & Conditions / Company Policy
              </p>
              <p class="text-md text-gray-600 leading-relaxed mb-3">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
              </p>
              <p class="text-md text-gray-600 leading-relaxed">
                Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip
              </p>
            </div>
            <label class="flex items-center gap-2 mt-4 cursor-pointer">
              <input 
                v-model="form.acknowledged" 
                type="checkbox" id="acknowledged"
                class="w-4 h-4 text-gray-800 border-gray-300 rounded focus:ring-0"
              />
              <span class="text-sm text-gray-900">Agree and Accept</span>
            </label>
          </div>
        </div>

        <div class="flex justify-end pt-4">
          <button 
            type="submit"
            class="bg-[#444444] text-white px-12 py-3 text-base hover:bg-gray-700 transition-colors"
          >
            Save
          </button>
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
  // skipPhysicalMeasurements: false,
  //   skipCustomization: false,
  //     currentStep: 0,
  //     steps: [
  //       { title: this.$t('Customer & Info'), completed: false },
  //       { title: this.$t('Services'), completed: false },
  //       { title: this.$t('Measurements'), completed: false },
  //       { title: this.$t('Customization'), completed: false },
  //       { title: this.$t('Taxes & Discounts'), completed: false },
  //       { title: this.$t('Review & Submit'), completed: false }
  //     ],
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
    // canProceedToNextStep() {
    //   switch (this.currentStep) {
    //     case 0: // Customer & Basic Info
    //       return !!this.form.customer_id && !!this.form.delivery_date;
    //     case 1: // Services
    //       return this.form.services.length > 0;
    //     case 2: // Measurements
    //       // return Object.values(this.form.physicalMeasurements).some(m => m.enabled);
    //       return true;
    //     case 3: // Customization
    //       return true; // No required fields
    //     case 4: // Taxes & Discounts
    //       return true; // No required fields
    //     default:
    //       return true;
    //   }
    // },
    // isStepCompleted() {
    //   return (index) => {
    //     if (index === 2 && this.skipPhysicalMeasurements) return true;
    //     if (index === 3 && this.skipCustomization) return true;
    //     if (index === 0) return !!this.form.customer_id;
    //     if (index === 1) return this.form.services.length > 0;
    //     if (index === 2) return Object.values(this.form.physicalMeasurements).some(m => m.enabled);
    //     return this.steps[index].completed;
    //   };
    // }
  },
  watch: {
   
    // currentStep(newVal, oldVal) {
    //   if (newVal > oldVal) {
    //     this.steps[oldVal].completed = true;
    //   }
    // },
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
    // nextStep() {
    //   if (this.canProceedToNextStep) {
    //     // this.currentStep++;
    //        if (this.currentStep === 1) { // After services step
    //     if (this.skipPhysicalMeasurements && this.skipCustomization) {
    //       // Skip both measurements and customization
    //       this.currentStep = 4; // Go directly to Taxes & Discounts
    //     } else if (this.skipPhysicalMeasurements) {
    //       // Skip measurements only
    //       this.currentStep = 3; // Go to Customization
    //     } else if (this.skipCustomization) {
    //       // Skip customization only
    //       this.currentStep = 4; // Go to Taxes & Discounts after measurements
    //     } else {
    //       // Don't skip anything
    //       this.currentStep++;
    //     }
    //   } else {
    //     // Normal step progression
    //     this.currentStep++;
    //   }
    //   } else {
    //     this.showStepError();
    //   }
    // },
    // prevStep() {
    //   this.currentStep--;
    // },
    // goToStep(index) {
    //   if (this.isStepCompleted(index) || index < this.currentStep) {
    //     this.currentStep = index;
    //   }
    // },
    // showStepError() {
    //   switch (this.currentStep) {
    //     case 0:
    //       if (!this.form.customer_id) {
    //         this.$page.props.errors.customer_id = this.$t('Customer is required');
    //       }
    //       if (!this.form.delivery_date) {
    //         this.$page.props.errors.delivery_date = this.$t('Delivery date is required');
    //       }
    //       break;
    //     case 1:
    //       if (this.form.services.length === 0) {
    //         this.$page.props.errors.services = this.$t('At least one service is required');
    //       }
    //       break;
    //     case 2:
    //       if (!Object.values(this.form.physicalMeasurements).some(m => m.enabled)) {
    //         this.$page.props.errors.physicalMeasurements = this.$t('At least one measurement is required');
    //       }
    //       break;
    //   }
    // },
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
    // addMeasurement(sid) {
    //   const service = this.services.find(os => os.id == sid);
    //   if (service && this.customer) {
    //     const serviceData = {
    //       label: service.name,
    //       value: service.id,
    //       measurement_fields: service.measurement_fields
    //     };
    //     const name = `${this.customer.label}'s ${service.label}`;
    //     this.ddData = { name, service: serviceData, customer: this.customer };
    //     this.addMM = true;
    //   } else {
    //     this.$page.props.flash.error = this.$t('Please select the customer first');
    //   }
    // },
    // getServiceMeasurements(sid) {
    //   if (this.form.customer) {
    //     return this.form.customer.measurements.filter(m => m.service_id == sid);
    //   }
    //   return [];
    // },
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

      // if (!this.form.signed_by) {
      //   this.$page.props.errors.signed_by = this.$t('Name is required for signature');
      //   this.sending = false;
      //   return;
      // }
      this.sending = true;
      const data = new FormData();
      // Add dress data to form
      data.append('trial_dresses', JSON.stringify(this.form.trial_dresses));
      data.append('final_dress', this.form.final_dress);
      data.append('description', this.form.description);

      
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