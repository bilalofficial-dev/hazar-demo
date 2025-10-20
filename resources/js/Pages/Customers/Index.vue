<template>
  <div class="min-h-screen text-gray-800 font-sans">
    <!-- Orders Section -->
    <section class="">
      <h1 class="text-[32px] font-semibold mb-6">Customers</h1>

      <!-- Filter + Search + Button -->
      <div class="flex items-center justify-between rounded-md mb-6">
        <div class="flex items-center gap-2">
          <div class="flex items-center">
              <select
                  class="bg-white border border-gray-300 text-[#444444] text-md px-4 py-4 focus:outline-none focus:ring-1 focus:ring-[#444444]"
                >
                  <option value="">Filter</option>
                  <option value="pending">Pending</option>
                  <option value="completed">Completed</option>
                  <option value="cancelled">Cancelled</option>
                </select>
          <input
            type="text"
            placeholder="Search here"
            class="border border-gray-300 text-md px-3 py-4 w-64 focus:outline-none focus:ring-1 focus:ring-gray-400"
          />
          </div>
          <button class="bg-[#444444] text-white text-md px-5 py-4">
            Search
          </button>
        </div>
      <Link
  :href="route('customers.create')"
  class="bg-[#444444] text-white text-sm px-5 py-4 whitespace-nowrap flex items-center gap-2 hover:bg-gray-700 transition-colors rounded"
>
  <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
    <path
      d="M13.3337 17.5V15.8333C13.3337 14.9493 12.9825 14.1014 12.3573 13.4763C11.7322 12.8512 10.8844 12.5 10.0003 12.5H5.00033C4.11627 12.5 3.26842 12.8512 2.6433 13.4763C2.01818 14.1014 1.66699 14.9493 1.66699 15.8333V17.5M13.3337 2.60667C14.0485 2.79197 14.6815 3.20939 15.1334 3.79339C15.5853 4.37738 15.8305 5.09491 15.8305 5.83333C15.8305 6.57176 15.5853 7.28928 15.1334 7.87328C14.6815 8.45728 14.0485 8.87469 13.3337 9.06M18.3337 17.5V15.8333C18.3331 15.0948 18.0873 14.3773 17.6348 13.7936C17.1823 13.2099 16.5488 12.793 15.8337 12.6083M10.8337 5.83333C10.8337 7.67428 9.34127 9.16667 7.50033 9.16667C5.65938 9.16667 4.16699 7.67428 4.16699 5.83333C4.16699 3.99238 5.65938 2.5 7.50033 2.5C9.34127 2.5 10.8337 3.99238 10.8337 5.83333Z"
      stroke="white"
      stroke-linecap="round"
      stroke-linejoin="round"
    />
  </svg>
  Add Customer
</Link>

      </div>

      <!-- Orders Table -->
      <div class="bg-white shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
          <thead class="bg-gray-50 border-b">
            <tr class="text-md text-gray-700">
              <th class="px-6 py-4 font-semibold">Order ID</th>
              <th class="px-6 py-4 font-semibold">Customer Details</th>
              <th class="px-6 py-4 font-semibold">WhatsApp Number</th>
              <th class="px-6 py-4 font-semibold">Booking Type</th>
              <th class="px-6 py-4 font-semibold">Event Type</th>
              <th class="px-6 py-4 font-semibold">Event Date</th>
              <th class="px-6 py-4 font-semibold text-center">Action</th>
            </tr>
          </thead>

          <tbody class="text-md divide-y divide-gray-100">
            <tr  @click="rowClicked(customer.id)" v-for="customer in customers.data" :key="customer.id" class="hover:bg-gray-50">
              <td class="px-6 py-4">
                <div class="mt-2 text-sm text-black-100 font-medium">#{{ customer.id}}</div>
              </td>
              <td class="px-6 py-4">
                 {{ customer.name }}<br/>
                <span class="text-black-500 text-sm">{{ customer.phone }}</span>
              </td>
              <td class="px-6 py-4">
                <span class="text-black-500 text-sm">{{ customer.whatsapp_number }}</span>
              </td>
              <td class="px-6 py-4">
                <span class="bg-[#4444441A] border border-gray-300 rounded-sm px-3 py-2 text-sm">{{ customer.customer_type === 'on_call' ? customer.on_call_booking_type : customer.walk_in_booking_type }}</span>
              </td>
              <td class="px-6 py-4">
                <span class="text-black-500 text-sm">{{ customer.customer_type === 'on_call' ? customer.on_call_event_type : customer.walk_in_event_type }}</span>
              </td>
              <td class="px-6 py-4">
                <span class="text-black-500 text-sm">{{ customer.customer_type === 'on_call' ? customer.on_call_event_date : customer.walk_in_event_date }}</span>
              </td>
              <td class="px-6 py-4 text-center">
                <button
                  @click="toggleDropdown"
                  class="bg-[#444444] hover:bg-[#333333] w-8 h-8 flex items-center justify-center transition mx-auto"
                  :aria-expanded="dropdownVisible"
                  aria-haspopup="true"
                >
                  <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="currentColor"
                    class="w-5 h-5 text-white"
                  >
                    <circle cx="6" cy="12" r="1.5" />
                    <circle cx="12" cy="12" r="1.5" />
                    <circle cx="18" cy="12" r="1.5" />
                  </svg>
                </button>
                  <!-- Dropdown Menu -->
                  <div
                    v-if="dropdownVisible"
                    class="bg-[#333333] text-white py-2 rounded-md absolute mt-2 w-40 shadow-lg"
                  >
                    <a href="#" @click.prevent="action1" class="block px-4 py-2 hover:bg-[#444444]">Action 1</a>
                    <a href="#" @click.prevent="action2" class="block px-4 py-2 hover:bg-[#444444]">Action 2</a>
                    <a href="#" @click.prevent="action3" class="block px-4 py-2 hover:bg-[#444444]">Action 3</a>
                  </div>    
              </td>
            </tr>
          </tbody>
        </table>
      <!-- Pagination -->
      <div class="flex items-center justify-between mt-4 mb-4 px-6 py-4 text-md text-gray-600">
        <div>Show <span class="font-semibold">3</span> from 40</div>
        <div class="flex items-center gap-1">
          <button
              class="p-2.5 h-10 w-10 bg-gray-100 rounded-xs hover:bg-[#444444] transition flex items-center justify-center"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="w-4 h-4"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="1.5"
                  d="M15 19l-7-7 7-7"
                />
              </svg>
            </button>

          <button class="p-2.5 w-10 h-10  rounded-xs bg-[#444444] text-white">1</button>
          <button class="p-2.5 w-10 h-10  rounded-xs">2</button>
          <button class="p-2.5 w-10 h-10  rounded-xs">3</button>
          <span>...</span>
          <button class="p-2.5 w-10 h-10  rounded-xs">8</button>
          <button class="p-2.5 h-10 w-10 bg-gray-100 hover:bg-[#444444] transition flex items-center justify-center rounded-xs">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9 5l7 7-7 7"/>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </section>
  </div>
</template>

<script>
import pickBy from 'lodash/pickBy';
import Layout from '@/Shared/Layout.vue';
import throttle from 'lodash/throttle';
import mapValues from 'lodash/mapValues';
import Modal from '@/Jetstream/Modal.vue';
import SmsDialog from '@/Shared/SmsDialog.vue';
import Pagination from '@/Shared/Pagination.vue';
import PaymentForm from '@/Pages/Payments/Form.vue';
import SearchFilter from '@/Shared/SearchFilter.vue';

export default {
  layout: Layout,
  components: { Pagination, SearchFilter, SmsDialog, Modal, PaymentForm },
  props: { customers: Object, filters: Object },
  metaInfo() {
    return { title: this.$tc('Customer', 2) };
  },
  data() {
    return {
      form: {
        search: this.filters.search,
        trashed: this.filters.trashed,
      },
      viewsms: false,
      view: false,
      order: {},
      customer: {},
    };
  },
  watch: {
    form: {
      handler: throttle(function () {
        let query = pickBy(this.form);
        this.$inertia.replace(this.route('customers', Object.keys(query).length ? query : { remember: 'forget' }));
      }, 250),
      deep: true,
    },
  },
  methods: {
    smsToCustomer(customer) {
      this.order.customer = customer;
      this.viewsms = true;
    },
    journalTransactions(n) {
      this.$inertia.visit(this.route('customers.transactions', n));
    },
    rowClicked(n) {
      this.$inertia.visit(this.route('customers.edit', n));
    },
    reset() {
      this.form = mapValues(this.form, () => null);
    },
    addPayment(customer) {
      this.customer = { value: customer.id, label: customer.name };
      this.view = true;
    },
  },
};
</script>
