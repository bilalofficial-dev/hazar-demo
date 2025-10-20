<template>
  <Layout :title="$t('edit_x', { x: $tc('Order') })">
    <div>
      <div>
        <!-- Breadcrumb Navigation -->
        <div class="flex items-center gap-3 bg-white p-4 shadow mb-8">
          <span class="text-sm md:text-base text-gray-500">{{ $tc('Order', 2) }}</span>
          <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
          </svg>
          <h1 class="text-sm md:text-base text-gray-900 font-medium">{{ $t('Edit Order') }}</h1>
        </div>

        <div class="flex justify-between gap-4 mb-6">
          <h1 class="text-2xl md:text-4xl font-bold">{{ $t('Edit Order') }}</h1>
          <button type="button" class="bg-[#444444] text-white text-sm px-5 py-4 whitespace-nowrap flex items-center gap-2 hover:bg-gray-700 transition-colors">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M13.3337 17.5V15.8333C13.3337 14.9493 12.9825 14.1014 12.3573 13.4763C11.7322 12.8512 10.8844 12.5 10.0003 12.5H5.00033C4.11627 12.5 3.26842 12.8512 2.6433 13.4763C2.01818 14.1014 1.66699 14.9493 1.66699 15.8333V17.5M13.3337 2.60667C14.0485 2.79197 14.6815 3.20939 15.1334 3.79339C15.5853 4.37738 15.8305 5.09491 15.8305 5.83333C15.8305 6.57176 15.5853 7.28928 15.1334 7.87328C14.6815 8.45728 14.0485 8.87469 13.3337 9.06M18.3337 17.5V15.8333C18.3331 15.0948 18.0873 14.3773 17.6348 13.7936C17.1823 13.2099 16.5488 12.793 15.8337 12.6083M10.8337 5.83333C10.8337 7.67428 9.34127 9.16667 7.50033 9.16667C5.65938 9.16667 4.16699 7.67428 4.16699 5.83333C4.16699 3.99238 5.65938 2.5 7.50033 2.5C9.34127 2.5 10.8337 3.99238 10.8337 5.83333Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            {{ $t('Add Measurements') }}
          </button>
        </div>

        <div class="bg-white rounded shadow overflow-hidden">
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

                <label class="block text-md text-gray-900 mb-2 font-medium">Signature</label>
                <div class="border border-gray-300 h-48 bg-white">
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
              <loading-button :loading="sending" class="bg-[#444444] text-white px-12 py-3 text-base hover:bg-gray-700 transition-colors">
                {{ $t('Update Order') }}
              </loading-button>
            </div>
          </form>
        </div>
      </div>

      <!-- Camera Modal -->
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
      <Modal :show="addC" max-width="2xl" :closeable="true" @close="() => (addC = false)">
        <CustomerForm :modal="addC" :action="updateCustomer" @close="() => (addC = false)" />
      </Modal>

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
import TextInput from '@/Shared/TextInput.vue';
import CustomerForm from '@/Pages/Customers/Form.vue';
import LoadingButton from '@/Shared/LoadingButton.vue';
import DressForm from '@/Pages/Dresses/Form.vue';

export default {
  components: {
    Modal,
    Layout,
    TextInput,
    CustomerForm,
    LoadingButton,
    SignaturePad,
    DressForm,
  },
  props: {
    order: Object,
    members: Array,
    icustomers: Array,
  },
  data() {
    return {
      cameraActive: false,
      activeMeasurement: null,
      mediaStream: null,
      addC: false,
      addDressModal: false,
      sending: false,
      
      form: {
        reference: this.order.reference,
        customer_id: this.order.customer_id,
        assigned_to: this.order.assigned_to,
        order_date: this.order.order_date,
        size_date: this.order.size_date,
        prova_date: this.order.prova_date,
        delivery_date: this.order.delivery_date,
        dress_order_before_date: this.order.dress_order_before_date,
        dress_order_after_date: this.order.dress_order_after_date,
        tax_invoice_type: this.order.tax_invoice_type || 'with-service',
        tax_invoice: this.order.tax_invoice,
        description: this.order.description,
        trial_dresses: this.order.trial_dresses || [],
        final_dress: this.order.final_dress,
        order_photo: { image: this.order.order_photo },
        acknowledged: this.order.acknowledged || false,
        signature: this.order.signature,
      },

      customers: [],
      staff_members: [],
      customer: null,
      staff: null,
      dresses: [],
    };
  },
  computed: {
    availableFinalDresses() {
      if (!this.form.trial_dresses.length) return [];
      return this.dresses.filter(dress => 
        this.form.trial_dresses.includes(dress.id)
      );
    },
  },
  watch: {
    'form.trial_dresses': {
      handler(newTrialDresses) {
        if (this.form.final_dress && !newTrialDresses.includes(this.form.final_dress)) {
          this.form.final_dress = null;
        }
        if (newTrialDresses.length === 1 && !this.form.final_dress) {
          this.form.final_dress = newTrialDresses[0];
        }
      },
      deep: true
    },
    'form.customer_id': {
      handler(newCustomerId) {
        if (!newCustomerId) {
          this.form.trial_dresses = [];
          this.form.final_dress = null;
          this.dresses = [];
        } else {
          this.loadCustomerDresses();
        }
      }
    }
  },
  mounted() {
    this.customers = this.icustomers;
    this.staff_members = this.members;

    // Set initial values from order
    this.customer = { 
      label: this.order.customer?.name, 
      value: this.order.customer_id 
    };
    
    if (this.order.assigned_to) {
      this.staff = { 
        label: this.order.assigned_to?.name, 
        value: this.order.assigned_to 
      };
    }

    // Load dresses if customer exists
    if (this.form.customer_id) {
      this.loadCustomerDresses();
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
      this.$nextTick(() => {
        this.initializeCamera();
      });
    },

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

    captureImage() {
      if (!this.$refs.cameraVideo) return;
      
      const video = this.$refs.cameraVideo;
      const canvas = document.createElement('canvas');
      canvas.width = video.videoWidth;
      canvas.height = video.videoHeight;
      const ctx = canvas.getContext('2d');
      ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
      
      const imageData = canvas.toDataURL('image/jpeg');
      
      if (this.activeMeasurement === 'order_photo') {
        if (!this.form.order_photo) {
          this.form.order_photo = { image: null };
        }
        this.form.order_photo.image = imageData;
      }
      
      this.closeCamera();
    },

    closeCamera() {
      if (this.mediaStream) {
        this.mediaStream.getTracks().forEach(track => track.stop());
        this.mediaStream = null;
      }
      this.cameraActive = false;
      this.activeMeasurement = null;
    },

    openFileInput(measurement) {
      this.activeMeasurement = measurement;
      const refName = measurement === 'order_photo' ? 'order_photoFileInput' : `${measurement}FileInput`;
      if (this.$refs[refName]) {
        this.$refs[refName].click();
      }
    },

    handleFileUpload(event, measurement) {
      const file = event.target.files[0];
      if (!file) return;
      
      if (!file.type.match('image.*')) {
        alert(this.$t('Please select an image file.'));
        return;
      }
      
      const reader = new FileReader();
      reader.onload = (e) => {
        if (measurement === 'order_photo') {
          if (!this.form.order_photo) {
            this.form.order_photo = { image: null };
          }
          this.form.order_photo.image = e.target.result;
        }
      };
      reader.readAsDataURL(file);
      
      event.target.value = '';
    },

    removeImage(measurement) {
      if (measurement === 'order_photo') {
        if (this.form.order_photo) {
          this.form.order_photo.image = null;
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

    addDress() {
      if (!this.form.customer_id) {
        this.$page.props.flash.error = this.$t('Please select a customer first');
        return;
      }
      this.addDressModal = true;
    },
    
    dressCreated(dress) {
      this.dresses = [{ 
        id: dress.id, 
        code: dress.code, 
        name: dress.name 
      }, ...this.dresses];
      
      this.form.trial_dresses = [...this.form.trial_dresses, dress.id];
      if (this.form.trial_dresses.length === 1) {
        this.form.final_dress = dress.id;
      }
      this.addDressModal = false;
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

    addCustomer() {
      this.addC = true;
    },

    updateCustomer(c) {
      const customer = { id: c.id, value: c.id, label: c.name };
      this.customerChanged(customer);
      this.customers = [customer, ...this.customers];
      this.addC = false;
    },

    staffChanged(s) {
      this.staff = s ? s : null;
      this.form.assigned_to = s ? s.value : null;
    },

    customerChanged(c) {
      this.customer = c ? c : null;
      this.form.customer_id = c ? c.value : null;
      if (c) {
        this.loadCustomerDresses();
      }
    },

    searchCustomers(search, loading) {
      if (search) {
        loading(true);
        this.searchingCustomers(loading, search, this);
      }
    },

    searchingCustomers: debounce((loading, search, vm) => {
      fetch(vm.route('ajax.customers') + '?search=' + escape(search)).then(res => {
        res.json().then(data => (vm.customers = data));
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

      this.sending = true;
      const data = new FormData();
      
      // Add form data
      data.append('trial_dresses', JSON.stringify(this.form.trial_dresses));
      data.append('final_dress', this.form.final_dress);
      data.append('description', this.form.description);
      data.append('_method', 'put');

      const fields = [
        'reference', 'customer_id', 'assigned_to', 'order_date',
        'size_date', 'prova_date', 'delivery_date', 
        'dress_order_before_date', 'dress_order_after_date',
        'tax_invoice_type'
      ];

      fields.forEach(key => {
        if (this.form[key]) {
          data.append(key, this.form[key]);
        }
      });

      if (this.form.order_photo && this.form.order_photo.image) {
        if (this.form.order_photo.image instanceof File) {
          data.append('order_photo', this.form.order_photo.image);
        } else if (typeof this.form.order_photo.image === 'string' && this.form.order_photo.image.startsWith('data:image')) {
          const blob = this.dataURLtoBlob(this.form.order_photo.image);
          data.append('order_photo', blob, 'order_photo.png');
        }
      }

      if (this.form.tax_invoice instanceof File) {
        data.append('tax_invoice', this.form.tax_invoice);
      }

      if (this.form.signature) {
        const blob = this.dataURLtoBlob(this.form.signature);
        data.append('signature', blob, 'signature.png');
      }

      data.append('acknowledged', this.form.acknowledged ? '1' : '0');

      this.$inertia.post(this.route('orders.update', this.order.id), data, {
        onFinish: () => {
          this.sending = false;
        },
        onError: (errors) => {
          console.error('Submission error:', errors);
        },
      });
    },
  }
};
</script>