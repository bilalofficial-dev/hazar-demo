<template>
  <Layout>
    <div class="min-h-screen text-gray-800 font-sans">
      <section>
        <h1 class="text-[32px] font-semibold mb-6">Prova</h1>

        <!-- Filters and Add Button -->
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

          <!-- Add Prova -->
          <Link
            :href="route('prova.create')"
            class="bg-[#444444] text-white text-md px-5 py-4 hover:bg-[#333333] transition"
          >
            Add Prova
          </Link>
        </div>

        <!-- ✅ No Data Found -->
        <div
          v-if="!provas?.data || provas.data.length === 0"
          class="bg-white p-12 text-center rounded shadow text-gray-500"
        >
          <p class="text-lg font-medium">No Prova found</p>
          <p class="text-sm mt-2">Start by adding a new Prova entry.</p>
          <Link
            :href="route('prova.create')"
            class="inline-block mt-4 bg-[#444444] text-white text-md px-6 py-3 rounded hover:bg-[#333333] transition"
          >
            + Add Prova
          </Link>
        </div>

        <!-- ✅ Table only if data exists -->
        <div
          v-else
          class="bg-white shadow-sm overflow-hidden relative"
        >
          <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b">
              <tr class="text-md text-gray-700">
                <th class="px-6 py-4 font-semibold">Order ID</th>
                <th class="px-6 py-4 font-semibold">Dress Details</th>
                <th class="px-6 py-4 font-semibold">Customer Details</th>
                <th class="px-6 py-4 font-semibold">Event</th>
                <th class="px-6 py-4 font-semibold">Prova</th>
                <th class="px-6 py-4 font-semibold text-center">Action</th>
              </tr>
            </thead>

            <tbody class="text-md divide-y divide-gray-100">
              <tr
                v-for="prova in provas.data"
                :key="prova.id"
                class="hover:bg-gray-50 relative"
              >
                <td class="px-6 py-4">
                  <div class="mt-2 text-sm text-black-100 font-medium">
                    #{{ prova.order_id }}
                  </div>
                </td>

                <td class="px-6 py-4">
                  <div class="flex items-center gap-4">
                    <img
                  :src="getPublicUrl(prova.order_photo) || 'https://dummyimage.com/92x92/cfcfcf/fff'"
                  alt="Dress"
                  class="shadow-sm w-[92px] h-[92px] object-cover rounded"
                />
                    <div>
                      <div class="mt-2 text-sm text-black-100 font-normal">Dress Code</div>
                      <div class="mt-2 text-md text-black-100 font-medium">
                        {{ prova.dress_code || 'N/A' }}
                      </div>
                    </div>
                  </div>
                </td>

                <td class="px-6 py-4">
                  {{ prova.customer_name || '—' }}<br />
                  <span class="text-black-500 text-sm">{{ prova.customer_phone || '—' }}</span>
                </td>

                <td class="px-6 py-4">
                  {{ prova.event || '—' }}<br />
                  <span class="text-black-500 text-sm">{{ prova.event_date || '—' }}</span>
                </td>

                <td class="px-6 py-4">
                  {{ prova.prova_no }}<br />
                  <span class="text-black-500 text-sm">
                    {{ prova.prova_date || '—' }}
                  </span>
                </td>

                <td class="px-6 py-4 text-center relative">
                  <button
                    @click="toggleDropdown(prova.id)"
                    class="bg-[#444444] hover:bg-[#333333] w-8 h-8 flex items-center justify-center transition mx-auto"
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

                  <!-- Dropdown -->
                  <div
                    v-if="dropdownVisible === prova.id"
                    class="bg-[#333333] text-white py-2 rounded-md absolute right-8 top-12 w-40 shadow-lg z-50"
                  >
                    <Link
                      :href="route('prova.edit', prova.id)"
                      class="block px-4 py-2 hover:bg-[#444444]"
                    >
                      Edit
                    </Link>
                    <a
                      href="#"
                      @click.prevent="deleteProva(prova.id)"
                      class="block px-4 py-2 hover:bg-[#444444]"
                    >
                      Delete
                    </a>
                    <!-- <Link
                      :href="route('prova.show', prova.id)"
                      class="block px-4 py-2 hover:bg-[#444444]"
                    >
                      View
                    </Link> -->
                  </div>
                </td>
              </tr>
            </tbody>
          </table>

          <!-- Pagination -->
<Pagination :meta="provas" :links="provas" class="mt-6" />
        </div>
      </section>
    </div>
  </Layout>
</template>

<script>
import Layout from '@/Shared/Layout.vue';
import Pagination from '@/Shared/Pagination.vue';
import { Link } from '@inertiajs/inertia-vue3';
import { Inertia } from '@inertiajs/inertia';
import pickBy from 'lodash/pickBy';
import throttle from 'lodash/throttle';
import mapValues from 'lodash/mapValues';
import SearchFilter from '@/Shared/SearchFilter.vue';

export default {
  layout: Layout,
  components: { Pagination, Link },
  props: { provas: Object },

  data() {
    return {
      dropdownVisible: null,
    };
  },

  methods: {
    toggleDropdown(id) {
      this.dropdownVisible = this.dropdownVisible === id ? null : id;
    },
    getPublicUrl(path) {
      if (!path) return "";
      if (/^https?:\/\//i.test(path)) return path;
      path = path.replace(/^\/+/, "");
      const baseUrl = import.meta.env.VITE_APP_URL || window.location.origin;
      return `${baseUrl}/${path}`;
    },
    deleteProva(id) {
      if (confirm('Are you sure you want to delete this Prova?')) {
        Inertia.delete(route('prova.destroy', id), {
          onSuccess: () => {
            this.$toast?.success('Prova deleted successfully!');
          },
          onError: () => {
            this.$toast?.error('Failed to delete Prova.');
          },
        });
      }
    },
  },
};
</script>

