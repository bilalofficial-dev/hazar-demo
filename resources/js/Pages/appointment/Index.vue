<template>
  <Layout>
    <div class="min-h-screen text-gray-800 font-sans">
      <!-- Appointment Section -->
      <section>
        <h1 class="text-[32px] font-semibold mb-6">Appointments</h1>

        <!-- Filter + Search + Button -->
        <div class="flex items-center justify-between rounded-md mb-6">
          <div class="flex items-center gap-2">
            <div class="flex items-center">
              <select
                v-model="filters.status"
                class="bg-white border border-gray-300 text-[#444444] text-sm px-4 py-4 focus:outline-none focus:ring-1 focus:ring-[#444444]"
              >
                <option value="">Filter</option>
                <option value="pending">Pending</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
              </select>

              <input
                v-model="filters.search"
                type="text"
                placeholder="Search here"
                class="border border-gray-300 text-sm px-3 py-4 w-64 focus:outline-none focus:ring-1 focus:ring-gray-400"
              />
            </div>
            <button
              @click="applyFilters"
              class="bg-[#444444] text-white text-sm px-5 py-4"
            >
              Search
            </button>
          </div>

          <Link
            :href="route('appointments.create')"
            class="flex bg-[#444444] text-white text-sm px-5 py-4 items-center gap-2"
          >
            <svg
              width="20"
              height="20"
              viewBox="0 0 20 20"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M13.3332 17.5V15.8333C13.3332 14.9493 12.982 14.1014 12.3569 13.4763C11.7317 12.8512 10.8839 12.5 9.99984 12.5H4.99984C4.11578 12.5 3.26794 12.8512 2.64281 13.4763C2.01769 14.1014 1.6665 14.9493 1.6665 15.8333V17.5M13.3332 2.60667C14.048 2.79197 14.681 3.20939 15.1329 3.79339C15.5848 4.37738 15.83 5.09491 15.83 5.83333C15.83 6.57176 15.5848 7.28928 15.1329 7.87328C14.681 8.45728 14.048 8.87469 13.3332 9.06M18.3332 17.5V15.8333C18.3326 15.0948 18.0868 14.3773 17.6343 13.7936C17.1818 13.2099 16.5483 12.793 15.8332 12.6083M10.8332 5.83333C10.8332 7.67428 9.34079 9.16667 7.49984 9.16667C5.65889 9.16667 4.1665 7.67428 4.1665 5.83333C4.1665 3.99238 5.65889 2.5 7.49984 2.5C9.34079 2.5 10.8332 3.99238 10.8332 5.83333Z"
                stroke="white"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
            Add Appointment
          </Link>
        </div>

        <!-- Appointment Table -->
        <div class="bg-white shadow-sm overflow-hidden">
          <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b">
              <tr class="text-md text-gray-700">
                <th class="px-6 py-4 font-semibold">Customer Details</th>
                <th class="px-6 py-4 font-semibold">Booking Type</th>
                <th class="px-6 py-4 font-semibold">Event</th>
                <th class="px-6 py-4 font-semibold">Appointment Type</th>
                <th class="px-6 py-4 font-semibold">Event Date</th>
                <th class="px-6 py-4 font-semibold text-center">Action</th>
              </tr>
            </thead>

            <tbody class="text-sm divide-y divide-gray-100">
              <tr
                v-for="appointment in appointments"
                :key="appointment.id"
                class="hover:bg-gray-50"
              >
                <td class="px-6 py-4">
                  <div class="font-medium text-gray-900">
                    {{ appointment.customer?.name || 'N/A' }}
                  </div>
                  <div class="text-xs text-gray-600">
                    {{ appointment.whatsapp_number }}
                  </div>
                </td>

                <td class="px-6 py-4 capitalize">
                  {{ appointment.booking_type }}
                </td>

                <td class="px-6 py-4 capitalize">
                  {{ appointment.event_type }}
                </td>

                <td class="px-6 py-4 capitalize">
                  {{ appointment.appointment_type }}
                </td>

                <td class="px-6 py-4">
                  {{ formatDate(appointment.event_date) }}
                </td>

                <td class="px-6 py-4 text-center">
                  <Link
                    :href="route('appointments.edit', appointment.id)"
                    class="bg-[#444444] hover:bg-[#222] text-white text-xs px-3 py-2 rounded-md"
                  >
                    Edit
                  </Link>
                </td>
              </tr>

              <tr v-if="!appointments.length">
                <td colspan="6" class="text-center py-6 text-gray-500">
                  No appointments found.
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>
    </div>
  </Layout>
</template>

<script>
import { Link } from '@inertiajs/inertia-vue3';
import Layout from '@/Shared/Layout.vue'

export default {
  components: { Layout, Link },
  props: {
    appointments: Array,
  },
  data() {
    return {
      filters: {
        status: '',
        search: '',
      },
    }
  },
  methods: {
    formatDate(date) {
      if (!date) return '—'
      return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
      })
    },
    applyFilters() {
      // You can later make it dynamic via Inertia visit with filters
      console.log('Filters applied:', this.filters)
    },
  },
}
</script>
