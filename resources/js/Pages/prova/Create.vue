<template>
  <Layout :title="$t('Create Prova')">
    <div>
      <div>
          <div class="min-h-screen">
      <!-- Added breadcrumb navigation -->
      <div class="flex items-center gap-3 bg-white p-4 shadow mb-8">
        <span class="text-sm md:text-base text-gray-500">Prova</span>
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <h1 class="text-sm md:text-base text-gray-900 font-medium">Create Prova</h1>
      </div>
      <div class="flex justify-between gap-4">
        <h1 class="text-4xl">Create Prova</h1>
      </div>

      <form @submit.prevent="submitForm" class="space-y-8 bg-white p-8 rounded shadow mx-auto mt-8">
        <div class="grid grid-cols-2 gap-8">
          <div>
            <div class="flex items-center justify-between mb-2">
              <label class="text-md text-gray-900 font-medium">Select Order</label>
            </div>
            <div class="relative">
              <select 
                v-model="form.order_id"
                class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 appearance-none text-sm text-gray-500"
              >
               <option value="">-- Select Order --</option>
            <option v-for="order in orders" :key="order.id" :value="order.id">
              {{ order.reference }} - {{ order.customer.name }}
            </option>
              </select>
              <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </div>
          </div>

          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Prova No.</label>
            <div class="relative">
              <select 
                v-model="form.prova_no"
                class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 appearance-none text-sm text-gray-500"
              >
                 <option value="">-- Select Prova --</option>
  <option value="First Prova">First Prova</option>
  <option value="Second Prova">Second Prova</option>
  <option value="Third Prova">Third Prova</option>
              </select>
              <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
              </svg>
            </div>
          </div>
        </div>

        <div class="grid grid-cols-2 gap-8">
          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Prova Date</label>
            <div class="relative">
              <input 
                v-model="form.prova_date"
                type="date" 
                placeholder="Choose date"
                class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
              />
              <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
              </svg>
            </div>
          </div>
        </div>
        <div class="flex justify-end pt-4">
          <button 
            type="submit"
            class="bg-[#444444] text-white px-12 py-3 text-base hover:bg-gray-700 transition-colors"
          >
            Add Prova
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
     orders: Array,

  },
  data() {
    return {
       
     
    form: {
        order_id: '',
        prova_no: '',
        prova_date: '',
      },

    };
    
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

  
     generateProvaNo() {
      if (!this.form.order_id) return;
      const order = this.orders.find(o => o.id === this.form.order_id);
      const randomSuffix = Math.floor(Math.random() * 1000);
      this.form.prova_no = `${order.reference}-P${randomSuffix}`;
    },
   async submitForm() {
     try {
    const payload = {
      order_id: this.form.order_id,
      prova_no: this.form.prova_no,
      prova_date: this.form.prova_date,
    };

    console.log('Submitting Prova:', payload);

    const response = await axios.post(
      route('prova.store'), // ✅ Laravel route for storing Prova
      payload
    );

    console.log('Prova saved successfully:', response.data);

    // ✅ If backend sends redirect route, follow it
    if (response.data?.redirect) {
      this.$toast?.success(response.data.message || 'Prova created successfully!');
      window.location.href = response.data.redirect;
    } else {
      this.$toast?.success('Prova created successfully!');
    }

    // ✅ Reset form
    this.form = {
      order_id: '',
      prova_no: '',
      prova_date: '',
    };

  } catch (error) {
    console.error('Error saving Prova:', error.response?.data || error);
    this.$toast?.error('Failed to create Prova');
  }
    },

   
  },
 
};
</script>