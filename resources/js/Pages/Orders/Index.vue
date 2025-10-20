<template>
  <div class="min-h-screen text-gray-800 font-sans">
    <!-- Orders Section -->
    <section>
      <h1 class="text-[32px] font-semibold mb-6">Orders</h1>

      <!-- Filter + Search + Button -->
      <div class="flex items-center justify-between rounded-md mb-6">
        <div class="flex items-center gap-2">
          <div class="flex items-center">
            <select
              v-model="form.status"
              class="bg-white border border-gray-300 text-[#444444] text-sm px-4 py-4 focus:outline-none focus:ring-1 focus:ring-[#444444]"
            >
              <option value="">Filter</option>
              <option value="pending">Pending</option>
              <option value="completed">Completed</option>
              <option value="cancelled">Cancelled</option>
            </select>

            <input
              v-model="form.search"
              type="text"
              placeholder="Search here"
              class="border border-gray-300 text-sm px-3 py-4 w-64 focus:outline-none focus:ring-1 focus:ring-gray-400"
            />
          </div>
          <button
            @click="updateFilters"
            class="bg-[#444444] text-white text-sm px-5 py-4"
          >
            Search
          </button>
        </div>

        <button
          @click="$inertia.visit(route('orders.new'))"
          class="bg-[#444444] text-white text-sm px-5 py-4"
        >
          Add Order Booking
        </button>
      </div>

      <!-- Orders Table -->
      <div class="bg-white shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
          <thead class="bg-gray-50 border-b">
            <tr class="text-md text-gray-700">
              <th class="px-6 py-4 font-semibold">Dress</th>
              <th class="px-6 py-4 font-semibold">Order</th>
              <th class="px-6 py-4 font-semibold">Location</th>
              <th class="px-6 py-4 font-semibold">Customer</th>
              <th class="px-6 py-4 font-semibold">Order Type</th>
              <th class="px-6 py-4 font-semibold">
                Assign to &amp;<br />Collection date
              </th>
              <th class="px-6 py-4 font-semibold">Status</th>
              <th class="px-6 py-4 font-semibold">
                Event Type &amp;<br />Event Date
              </th>
              <th class="px-6 py-4 font-semibold">Note</th>
              <th class="px-6 py-4 font-semibold text-center">Action</th>
            </tr>
          </thead>

          <tbody class="text-sm divide-y divide-gray-100">
            <tr
              v-for="order in orders.data"
              :key="order.id"
              class="hover:bg-gray-50"
            >
              <!-- Dress -->
              <td class="px-6 py-4">
                <img
                  :src="getPublicUrl(order.order_photo) || 'https://dummyimage.com/92x92/cfcfcf/fff'"
                  alt="Dress"
                  class="shadow-sm w-[92px] h-[92px] object-cover rounded"
                />
                <div class="mt-2 text-xs font-medium text-gray-700">
                  {{ order.finalDress?.code || 'DRESS_' + order.id }}
                </div>
              </td>

              <!-- Order Details -->
              <td class="px-6 py-4">
                <div>{{ $datetime(order.created_at) }}</div>
                <div class="font-semibold text-black-800">
                  Ref: {{ $reference(order.reference) }}
                </div>
                <div v-if="order.user" class="text-gray-500 text-xs">
                  Sales: {{ order.user.name }}
                </div>
              </td>

              <!-- Location -->
              <td class="px-6 py-4">
                {{ order.customer?.address || '-' }}<br />
                <span class="text-gray-500 text-xs">Saudi Arabia</span>
              </td>

              <!-- Customer -->
              <td class="px-6 py-4">
                {{ order.customer?.name || '-' }}<br />
                <span class="text-gray-500 text-xs">{{
                  order.customer?.phone || '-'
                }}</span>
              </td>

              <!-- Order Type -->
              <td class="px-6 py-4">
                <span
                  class="bg-[#4444441A] border border-gray-300 rounded-sm px-3 py-2 text-sm"
                >
                  {{
                    order.customer?.customer_type === 'walk_in'
                      ? order.customer?.walk_in_event_type || 'Rent'
                      : order.customer?.on_call_event_type || 'Rent'
                  }}
                </span>
              </td>

              <!-- Assigned -->
              <td class="px-6 py-4">
                {{ order.assigned_to?.name || '-' }}<br />
                <span class="text-gray-500 text-xs">{{
                  order.delivery_date ? $date(order.delivery_date) : '-'
                }}</span>
              </td>

              <!-- Status -->
              <td class="px-6 py-4">
                {{ order.status || '-' }}<br />
                <span
                  v-if="order.priority"
                  class="inline-block mt-1 bg-[#4444441A] text-gray-700 text-xs px-3 py-2.5 rounded-sm"
                  v-html="PriorityCol(order.priority)"
                ></span>
                <br />
                <span class="text-gray-400 text-xs">{{ order.due }}</span>
              </td>

              <!-- Event -->
              <td class="px-6 py-4">
                {{
                  order.customer?.customer_type === 'walk_in'
                    ? order.customer?.walk_in_event_type || 'Wedding'
                    : order.customer?.on_call_event_type || 'Wedding'
                }}<br />
                <span class="text-gray-500 text-xs">{{
                  order.customer?.customer_type === 'walk_in'
                    ? order.customer?.walk_in_event_date || '2025-08-20'
                    : order.customer?.on_call_event_date || '2025-08-20'
                }}</span>
              </td>

              <!-- Note -->
              <td
                class="px-6 py-4 text-gray-600 text-sm max-w-[160px] whitespace-normal break-words"
              >
                {{ order.description || '-' }}
              </td>

              <!-- Action -->
              <td class="px-6 py-4 text-center">
                <button
                  @click="rowClicked(order.id)"
                  class="bg-[#444444] hover:bg-[#333333] w-8 h-8 flex items-center justify-center transition rounded"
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
              </td>
            </tr>

            <tr v-if="orders.data.length === 0">
              <td colspan="10" class="text-center py-6 text-gray-500">
                No Orders Found
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Pagination -->
        <pagination :links="orders.links" :meta="orders.meta" />
      </div>
    </section>

    <!-- Order Modal -->
    <Modal
      :show="viewModal"
      max-width="2xl"
      :closeable="true"
      @close="() => (viewModal = false)"
    >
      <Show :order="order" @close="() => (viewModal = false)" />
    </Modal>

    <!-- Payment Modal -->
    <Modal
      :show="add_payment"
      max-width="2xl"
      :closeable="true"
      @close="() => (add_payment = false)"
    >
      <PaymentForm
        v-if="payment_request"
        :c="payment_request.customer"
        :oId="payment_request.order.id"
        :amount="payment_request.order.grand_total"
        @close="() => (add_payment = false)"
      />
    </Modal>
  </div>
</template>

<script>
import pickBy from "lodash/pickBy";
import throttle from "lodash/throttle";
import mapValues from "lodash/mapValues";
import Layout from "@/Shared/Layout.vue";
import Modal from "@/Jetstream/Modal.vue";
import Show from "@/Pages/Orders/Show.vue";
import Pagination from "@/Shared/Pagination.vue";
import PaymentForm from "@/Pages/Payments/Form.vue";

export default {
  layout: Layout,
  props: { orders: Object, filters: Object },
  components: { Show, Modal, Pagination, PaymentForm },
  data() {
    return {
      order: null,
      viewModal: false,
      add_payment: false,
      payment_request: null,
      form: {
        search: this.filters.search,
        status: this.filters.status,
        trashed: this.filters.trashed,
      },
    };
  },
  watch: {
    form: {
      handler: throttle(function () {
        let query = pickBy(this.form);
        this.$inertia.replace(
          this.route(
            "orders",
            Object.keys(query).length ? query : { remember: "forget" }
          )
        );
      }, 250),
      deep: true,
    },
  },
  methods: {
    getPublicUrl(path) {
      if (!path) return "";
      if (/^https?:\/\//i.test(path)) return path;
      path = path.replace(/^\/+/, "");
      const baseUrl = import.meta.env.VITE_APP_URL || window.location.origin;
      return `${baseUrl}/${path}`;
    },
    updateFilters() {
      let query = pickBy(this.form);
      this.$inertia.replace(
        this.route(
          "orders",
          Object.keys(query).length ? query : { remember: "forget" }
        )
      );
    },
    rowClicked(id) {
      fetch(this.route("orders.ajax", id)).then((res) => {
        res.json().then((data) => {
          this.order = data;
          this.viewModal = true;
        });
      });
    },
    PriorityCol(p) {
      if (p == 1)
        return `<span class='bg-gray-200 rounded text-sm py-1 px-2'>Normal</span>`;
      if (p == 2)
        return `<span class='bg-orange-200 rounded text-sm py-1 px-2'>High</span>`;
      if (p == 3)
        return `<span class='bg-red-200 rounded text-sm py-1 px-2'>Urgent</span>`;
    },
  },
};
</script>
