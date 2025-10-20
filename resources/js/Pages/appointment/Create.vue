<template>
    <Layout :title="$t('Create Appointment')">

  <div>
    <div class="min-h-screen">
      <!-- Top Navigation Bar -->
      <div class="border-b border-gray-200 bg-white">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">
          <div class="flex h-16 items-center justify-between">
            <div class="flex items-center gap-6">
              <button class="flex items-center gap-2 text-gray-700 hover:text-gray-900 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span class="text-base font-normal">New Order</span>
              </button>
              <button class="flex items-center gap-2 text-gray-700 hover:text-gray-900 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                <span class="text-base font-normal">New Appointment</span>
              </button>
            </div>

            <div class="flex items-center">
              <button class="flex items-center gap-2 text-gray-900 hover:text-gray-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="text-base font-normal">Shop Owner</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Breadcrumb -->
      <div class="border-b border-gray-200 bg-white">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">
          <div class="flex items-center gap-3 py-6">
            <span class="text-sm text-gray-400">Appointment Management</span>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-sm text-gray-900">Create Appointment Management</span>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="">
        <h1 class="text-4xl sm:text-5xl font-serif mt-10 mb-8 sm:mb-10">Create/Appointment Management</h1>

        <!-- Appointment Form -->
        <form @submit.prevent="submit" autocomplete="off" class="space-y-8 bg-white p-8 rounded-md shadow">
          <!-- Customer Name & WhatsApp Number -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
            <div>
             <label class="block text-md font-medium text-gray-900 mb-2">Customer </label>
              <!--  <input
                v-model="formData.customerName"
                type="text"
                placeholder="Enter here"
                class="w-full px-4 py-3 border border-gray-300 rounded-md text-base placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all"
              /> -->
              <v-select transition="" v-model="customer" :clearable="false" :options="customers"
                  input-id="customer_id" @input="customerChanged" @search="searchCustomers"
                  @option:selected="customerChanged" :dir="$page.props.user.account.direction"
                  :placeholder="$t('search_x', { x: $tc('Customer') })"
                  :class="{ error: $page.props.errors?.customer_id && $page.props.errors?.customer_id.length }"></v-select>
                <div v-if="$page.props.errors?.customer_id" class="form-error">{{ $page.props.errors?.customer_id }}
                </div>
            </div>
            <div>
              <label class="block text-md font-medium text-gray-900 mb-2">WhatsApp Number</label>
              <input
                v-model="form.whatsappNumber"
                type="tel"
                placeholder="Enter here"
                class="w-full px-4 py-3 border border-gray-300 rounded-md text-base placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all"
              />
            </div>
          </div>

          <!-- Booking Type & Appointment Type -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
            <div>
              <label class="block text-md font-medium text-gray-900 mb-2">Booking Type</label>
              <div class="relative">
                <select
                  v-model="form.bookingType"
                  class="w-full px-4 py-3 border border-gray-300 rounded-md text-base text-gray-900 appearance-none focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all cursor-pointer"
                >
                  <option value="" disabled>Choose here</option>
                  <option value="online">Online Booking</option>
                  <option value="walk-in">Walk-in</option>
                  <option value="phone">Phone Booking</option>
                </select>
                <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-900 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>
            <div>
              <label class="block text-md font-medium text-gray-900 mb-2">Appointment Type</label>
              <div class="relative">
                <select
                  v-model="form.appointmentType"
                  class="w-full px-4 py-3 border border-gray-300 rounded-md text-base text-gray-900 appearance-none focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all cursor-pointer"
                >
                  <option value="" disabled>Choose here</option>
                  <option value="consultation">Consultation</option>
                  <option value="fitting">Fitting</option>
                  <option value="measurement">Measurement</option>
                  <option value="prova">Prova</option>
                                    <option value="trial">Trial</option>

                </select>
                <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-900 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>
          </div>

          <!-- Event Type & Event Date -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
            <div>
              <label class="block text-md font-medium text-gray-900 mb-2">Event Type</label>
              <div class="relative">
                <select
                  v-model="form.eventType"
                  class="w-full px-4 py-3 border border-gray-300 rounded-md text-base text-gray-900 appearance-none focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all cursor-pointer"
                >
                  <option value="" disabled>Choose here</option>
                  <option value="wedding">Wedding</option>
                  <option value="birthday">Birthday</option>
                  <option value="event">Event</option>
                  <option value="other">Other</option>
                </select>
                <svg class="absolute right-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-900 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </div>
            </div>


            <div>
              <label class="block text-md font-medium text-gray-900 mb-2">Event Date</label>
              <input
                v-model="form.eventDate"
                type="date"
                class="w-full px-4 py-3 border border-gray-300 rounded-md text-base placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all"
              />
            </div>
          </div>
            <div v-if="form.appointmentType === 'prova'" class="mt-6">
  <label class="block text-md font-medium text-gray-900 mb-2">Select Order</label>
  <select
    v-model="form.order_id"
    class="w-full px-4 py-3 border border-gray-300 rounded-md text-base text-gray-900 appearance-none focus:outline-none focus:ring-2 focus:ring-gray-900 focus:border-transparent transition-all cursor-pointer"
  >
    <option value="" disabled>Choose an order</option>
    <option v-for="order in orders" :key="order.id" :value="order.id">
      {{ order.reference }} - {{ order.customer_name }}
    </option>
  </select>
</div>
          <!-- Submit Button -->
          <div class=" mt-12">
              <div class="flex justify-end">
                <button
                  type="submit"
                  class="px-8 py-4 bg-[#444444] text-white text-base font-normal hover:bg-gray-900 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900"
                >
                  Create Appointment
                </button>
              </div>
           </div>
        </form>
      </div>
    </div>
  </div>
  </Layout>
</template>

<script>
import Layout from '@/Shared/Layout.vue'
import TextInput from '@/Shared/TextInput.vue';
import SelectInput from '@/Shared/SelectInput.vue';
import LoadingButton from '@/Shared/LoadingButton.vue';
export default {

  components: { TextInput, SelectInput, LoadingButton,Layout },
  props: {
    icustomers: Array,
    appointment:Object,
  },

  watch: {
  'form.appointmentType'(newVal) {
    if (newVal === 'prova') {
      this.loadOrders();
    } else {
      this.orders = [];
      this.form.order_id = '';
    }
  },
},

  data() {
    return {
      customers: [],      // make reactive
      customer: null,     // currently selected customer
         orders: [], 
sending: false,
      form: {
        customer_id: '',
        whatsappNumber: '',
        bookingType: '',
        appointmentType: '',
        eventType: '',
        eventDate: '',
      order_id: '',
      },
            errors: {},

    }
  },
  mounted() {
    console.log('Customers:', this.icustomers);

    this.customers = this.icustomers || []
  },
  methods: {
      async loadOrders() {
    try {
      const response = await axios.get(this.route('orders.list')); // route we’ll create next
      this.orders = response.data;
    } catch (e) {
      console.error(e);
    }
  },
       submit() {
      this.sending = true;
      this.$inertia.post(this.route('appointments.store'), this.form, {
        onError: (errors) => (this.errors = errors),
        onFinish: () => (this.sending = false),
      });
    },
    customerChanged(c) {
      this.customer = c || null
      this.form.customer_id = c ? c.value : null
    },
    searchCustomers(search, loading) {
      if (search) {
        loading(true)
        this.searchingCustomers(loading, search, this)
      }
    },
    createAppointment() {
      this.form.post(route('appointments.store'))
    },
  },
}

</script>
