<template>
  <div class="min-h-screen text-gray-800 font-sans">

       <!-- <div class="bg-yellow-100 p-4 mb-4">
      <h3 class="font-bold">Debug Info:</h3>
      <p>Measurements data received: {{ measurements ? 'YES' : 'NO' }}</p>
      <p>Measurements count: {{ measurements?.data?.length }}</p>
      <pre>{{ measurements }}</pre>
    </div> -->
    <!-- Orders Section -->
    <section class="">
      <h1 class="text-[32px] font-semibold mb-6">Measurements</h1>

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
      </div>

      <!-- Orders Table -->
      <div class="bg-white shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
          <thead class="bg-gray-50 border-b">
            <tr class="text-md text-gray-700">
              <th class="px-6 py-4 font-semibold">Order ID</th>
              <th class="px-6 py-4 font-semibold">Dress Code</th>
              <th class="px-6 py-4 font-semibold">Customer Details</th>
              <th class="px-6 py-4 font-semibold">Tailor Name</th>
              <th class="px-6 py-4 font-semibold">Sale Manager</th>
              <th class="px-6 py-4 font-semibold">Measurement Status</th>
              <th class="px-6 py-4 font-semibold text-center">Action</th>
            </tr>
          </thead>

          <tbody   class="text-md divide-y divide-gray-100">
            <tr   :key="measurement.id"
            @click="rowClicked(measurement.id)"
            v-for="measurement in measurements.data" class="hover:bg-gray-50">
              <td class="px-6 py-4">
                <div class="mt-2 text-sm text-black-100 font-medium">#{{ measurement.order_id }}</div>
              </td>
              <td class="px-6 py-4">
                <div class="mt-2 text-sm text-black-100 font-medium">{{ measurement.finalDress?.code || '-' }}
</div>
              </td>
              <td class="px-6 py-4">
                <div class="mt-2 text-sm text-black-100 font-medium">{{ measurement.customer?.name || '-' }}<br/>
               {{ measurement.customer?.phone || '-' }}</div>
              </td>
              <td class="px-6 py-4">
                <div class="mt-2 text-sm text-black-100 font-medium">{{measurement.assigned_to?.name || '-' }}</div>
              </td>
              <td class="px-6 py-4">
                <div class="mt-2 text-sm text-black-100 font-medium">{{ measurement.user?.name || '-'}}</div>
              </td>
              <td class="px-6 py-4">
                <svg width="71" height="42" viewBox="0 0 71 42" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect width="71" height="41" transform="translate(0 0.5)" fill="#438C07" fill-opacity="0.1"/>
                  <path d="M20.384 26.628C19.776 26.628 19.2427 26.612 18.784 26.58C18.336 26.548 17.888 26.5107 17.44 26.468V15.332C17.9413 15.2787 18.432 15.2413 18.912 15.22C19.392 15.188 19.9413 15.172 20.56 15.172C21.52 15.172 22.3467 15.3213 23.04 15.62C23.744 15.9187 24.32 16.3293 24.768 16.852C25.2267 17.3747 25.5627 17.9827 25.776 18.676C26 19.3587 26.112 20.0947 26.112 20.884C26.112 21.6627 26 22.3987 25.776 23.092C25.552 23.7853 25.2053 24.3987 24.736 24.932C24.2773 25.4547 23.6853 25.8707 22.96 26.18C22.2453 26.4787 21.3867 26.628 20.384 26.628ZM20.432 25.3C21.392 25.3 22.176 25.1133 22.784 24.74C23.392 24.3667 23.84 23.8493 24.128 23.188C24.416 22.516 24.56 21.748 24.56 20.884C24.56 20.116 24.416 19.396 24.128 18.724C23.84 18.052 23.3973 17.5133 22.8 17.108C22.2027 16.692 21.44 16.484 20.512 16.484C20.2027 16.484 19.92 16.4947 19.664 16.516C19.408 16.5267 19.1733 16.5427 18.96 16.564V25.22C19.184 25.252 19.4187 25.2733 19.664 25.284C19.9093 25.2947 20.1653 25.3 20.432 25.3ZM31.6903 26.692C30.9009 26.692 30.1916 26.5107 29.5623 26.148C28.9329 25.7747 28.4369 25.2627 28.0743 24.612C27.7223 23.9507 27.5463 23.1933 27.5463 22.34C27.5463 21.444 27.7276 20.6707 28.0903 20.02C28.4529 19.3693 28.9489 18.868 29.5783 18.516C30.2076 18.164 30.9116 17.988 31.6903 17.988C32.4689 17.988 33.1676 18.164 33.7863 18.516C34.4156 18.868 34.9116 19.3693 35.2743 20.02C35.6476 20.66 35.8343 21.4227 35.8343 22.308C35.8343 23.1933 35.6529 23.9667 35.2903 24.628C34.9276 25.2787 34.4316 25.7853 33.8023 26.148C33.1836 26.5107 32.4796 26.692 31.6903 26.692ZM31.6903 25.412C32.5329 25.412 33.1889 25.1293 33.6583 24.564C34.1276 23.988 34.3623 23.2467 34.3623 22.34C34.3623 21.7853 34.2449 21.2787 34.0103 20.82C33.7756 20.3507 33.4556 19.9773 33.0503 19.7C32.6556 19.412 32.2023 19.268 31.6903 19.268C30.8476 19.268 30.1916 19.5453 29.7223 20.1C29.2529 20.6547 29.0182 21.3907 29.0182 22.308C29.0182 22.8627 29.1356 23.38 29.3703 23.86C29.6049 24.3293 29.9196 24.708 30.3143 24.996C30.7196 25.2733 31.1783 25.412 31.6903 25.412ZM37.7488 26.5V18.18H39.1408V19.572C39.4394 19.124 39.8181 18.7507 40.2768 18.452C40.7461 18.1427 41.3008 17.988 41.9408 17.988C42.8794 17.988 43.5781 18.2707 44.0368 18.836C44.5061 19.4013 44.7408 20.148 44.7408 21.076V26.5H43.3008V21.236C43.3008 20.6387 43.1568 20.1587 42.8688 19.796C42.5914 19.4333 42.2021 19.252 41.7008 19.252C41.2101 19.252 40.7461 19.428 40.3088 19.78C39.8714 20.1213 39.4981 20.5267 39.1888 20.996V26.5H37.7488ZM50.5455 26.692C49.3508 26.692 48.4015 26.3133 47.6975 25.556C47.0042 24.788 46.6575 23.716 46.6575 22.34C46.6575 21.508 46.8122 20.7667 47.1215 20.116C47.4415 19.4547 47.8842 18.9373 48.4495 18.564C49.0148 18.18 49.6708 17.988 50.4175 17.988C51.2175 17.988 51.8788 18.164 52.4015 18.516C52.9348 18.8573 53.3348 19.3213 53.6015 19.908C53.8682 20.4947 54.0015 21.14 54.0015 21.844C54.0015 22.2173 53.9855 22.58 53.9535 22.932H48.1295C48.2255 23.7107 48.4975 24.3187 48.9455 24.756C49.3935 25.1933 49.9855 25.412 50.7215 25.412C51.2015 25.412 51.6335 25.364 52.0175 25.268C52.4015 25.1613 52.7695 25.028 53.1215 24.868L53.4575 26.1C53.0735 26.2707 52.6415 26.4093 52.1615 26.516C51.6815 26.6333 51.1428 26.692 50.5455 26.692ZM48.1135 21.764H52.6735C52.6735 20.9533 52.4708 20.3293 52.0655 19.892C51.6602 19.4547 51.1002 19.236 50.3855 19.236C49.7668 19.236 49.2548 19.4547 48.8495 19.892C48.4442 20.3187 48.1988 20.9427 48.1135 21.764Z" fill="#438C07"/>
                </svg>
                <!--for pending-->
                <!-- <svg width="92" height="41" viewBox="0 0 92 41" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect width="92" height="41" fill="#C99001" fill-opacity="0.1"/>
                  <path d="M17.44 26V14.832C17.8773 14.7787 18.3573 14.7413 18.88 14.72C19.4133 14.688 19.9627 14.672 20.528 14.672C21.456 14.672 22.2453 14.8213 22.896 15.12C23.5467 15.408 24.0427 15.808 24.384 16.32C24.7253 16.832 24.896 17.4187 24.896 18.08C24.896 18.88 24.6987 19.5573 24.304 20.112C23.9093 20.6667 23.36 21.0933 22.656 21.392C21.952 21.68 21.136 21.824 20.208 21.824C19.76 21.824 19.344 21.808 18.96 21.776V26H17.44ZM20.4 20.56C21.3493 20.56 22.0853 20.3467 22.608 19.92C23.1307 19.4933 23.392 18.9227 23.392 18.208C23.392 17.5147 23.1413 16.9653 22.64 16.56C22.1387 16.1547 21.424 15.952 20.496 15.952C20.208 15.952 19.936 15.9573 19.68 15.968C19.424 15.9787 19.184 15.9947 18.96 16.016V20.48C19.1307 20.5013 19.3387 20.5227 19.584 20.544C19.8293 20.5547 20.1013 20.56 20.4 20.56ZM29.6705 26.192C28.4758 26.192 27.5265 25.8133 26.8225 25.056C26.1292 24.288 25.7825 23.216 25.7825 21.84C25.7825 21.008 25.9372 20.2667 26.2465 19.616C26.5665 18.9547 27.0092 18.4373 27.5745 18.064C28.1398 17.68 28.7958 17.488 29.5425 17.488C30.3425 17.488 31.0038 17.664 31.5265 18.016C32.0598 18.3573 32.4598 18.8213 32.7265 19.408C32.9932 19.9947 33.1265 20.64 33.1265 21.344C33.1265 21.7173 33.1105 22.08 33.0785 22.432H27.2545C27.3505 23.2107 27.6225 23.8187 28.0705 24.256C28.5185 24.6933 29.1105 24.912 29.8465 24.912C30.3265 24.912 30.7585 24.864 31.1425 24.768C31.5265 24.6613 31.8945 24.528 32.2465 24.368L32.5825 25.6C32.1985 25.7707 31.7665 25.9093 31.2865 26.016C30.8065 26.1333 30.2678 26.192 29.6705 26.192ZM27.2385 21.264H31.7985C31.7985 20.4533 31.5958 19.8293 31.1905 19.392C30.7852 18.9547 30.2252 18.736 29.5105 18.736C28.8918 18.736 28.3798 18.9547 27.9745 19.392C27.5692 19.8187 27.3238 20.4427 27.2385 21.264ZM35.0456 26V17.68H36.4376V19.072C36.7363 18.624 37.115 18.2507 37.5736 17.952C38.043 17.6427 38.5976 17.488 39.2376 17.488C40.1763 17.488 40.875 17.7707 41.3336 18.336C41.803 18.9013 42.0376 19.648 42.0376 20.576V26H40.5976V20.736C40.5976 20.1387 40.4536 19.6587 40.1656 19.296C39.8883 18.9333 39.499 18.752 38.9976 18.752C38.507 18.752 38.043 18.928 37.6056 19.28C37.1683 19.6213 36.795 20.0267 36.4856 20.496V26H35.0456ZM47.6664 26.192C46.9837 26.192 46.3597 26.016 45.7944 25.664C45.229 25.312 44.781 24.816 44.4504 24.176C44.1197 23.5253 43.9544 22.7627 43.9544 21.888C43.9544 21.0453 44.1197 20.2933 44.4504 19.632C44.7917 18.9707 45.2397 18.448 45.7944 18.064C46.3597 17.68 46.9784 17.488 47.6504 17.488C48.205 17.488 48.6797 17.6 49.0744 17.824C49.4797 18.048 49.7944 18.2773 50.0184 18.512V14.16H51.4584V23.984C51.4584 24.3893 51.5544 24.656 51.7464 24.784C51.949 24.9013 52.1677 24.96 52.4024 24.96L52.0984 26.08C51.085 26.08 50.4664 25.6747 50.2424 24.864C50.0077 25.1947 49.677 25.4987 49.2504 25.776C48.8344 26.0533 48.3064 26.192 47.6664 26.192ZM47.9864 24.912C48.381 24.912 48.7544 24.8213 49.1064 24.64C49.469 24.448 49.773 24.2027 50.0184 23.904V19.776C49.8157 19.52 49.533 19.2853 49.1704 19.072C48.8077 18.848 48.4077 18.736 47.9704 18.736C47.4584 18.736 47.0104 18.8747 46.6264 19.152C46.2424 19.4293 45.9437 19.8027 45.7304 20.272C45.5277 20.7307 45.4264 21.2533 45.4264 21.84C45.4264 22.4267 45.5384 22.9547 45.7624 23.424C45.9864 23.8827 46.2904 24.2453 46.6744 24.512C47.069 24.7787 47.5064 24.912 47.9864 24.912ZM54.3269 26V17.68H55.7669V26H54.3269ZM55.0469 16.256C54.7695 16.256 54.5295 16.1547 54.3269 15.952C54.1349 15.7493 54.0389 15.5147 54.0389 15.248C54.0389 14.9387 54.1295 14.6933 54.3109 14.512C54.4922 14.3307 54.7375 14.24 55.0469 14.24C55.3242 14.24 55.5589 14.3413 55.7509 14.544C55.9535 14.736 56.0549 14.9707 56.0549 15.248C56.0549 15.5467 55.9642 15.792 55.7829 15.984C55.6015 16.1653 55.3562 16.256 55.0469 16.256ZM58.3269 26V17.68H59.7189V19.072C60.0175 18.624 60.3962 18.2507 60.8549 17.952C61.3242 17.6427 61.8789 17.488 62.5189 17.488C63.4575 17.488 64.1562 17.7707 64.6149 18.336C65.0842 18.9013 65.3189 19.648 65.3189 20.576V26H63.8789V20.736C63.8789 20.1387 63.7349 19.6587 63.4469 19.296C63.1695 18.9333 62.7802 18.752 62.2789 18.752C61.7882 18.752 61.3242 18.928 60.8869 19.28C60.4495 19.6213 60.0762 20.0267 59.7669 20.496V26H58.3269ZM70.8516 29.712C70.361 29.712 69.881 29.6533 69.4116 29.536C68.953 29.4187 68.5423 29.2427 68.1796 29.008L68.7076 27.76C68.9636 27.9627 69.2623 28.128 69.6036 28.256C69.945 28.3947 70.361 28.464 70.8516 28.464C71.609 28.464 72.201 28.2613 72.6276 27.856C73.065 27.4613 73.2836 26.8267 73.2836 25.952V24.928C73.0703 25.184 72.761 25.4293 72.3556 25.664C71.961 25.888 71.4863 26 70.9316 26C70.3023 26 69.705 25.84 69.1396 25.52C68.5743 25.1893 68.1156 24.7093 67.7636 24.08C67.4116 23.4507 67.2356 22.6933 67.2356 21.808C67.2356 20.976 67.4063 20.2347 67.7476 19.584C68.0996 18.9333 68.569 18.4213 69.1556 18.048C69.7423 17.6747 70.3876 17.488 71.0916 17.488C71.561 17.488 71.9876 17.568 72.3716 17.728C72.7556 17.888 73.0863 18.0853 73.3636 18.32V17.68H74.6756V25.808C74.6756 26.7253 74.5156 27.472 74.1956 28.048C73.8756 28.624 73.4276 29.0453 72.8516 29.312C72.2863 29.5787 71.6196 29.712 70.8516 29.712ZM71.2516 24.72C71.6783 24.72 72.0623 24.624 72.4036 24.432C72.745 24.24 73.0223 24.016 73.2356 23.76V19.408C73.001 19.2373 72.7183 19.0827 72.3876 18.944C72.057 18.8053 71.673 18.736 71.2356 18.736C70.7983 18.736 70.3876 18.8533 70.0036 19.088C69.6196 19.3227 69.305 19.664 69.0596 20.112C68.825 20.5493 68.7076 21.088 68.7076 21.728C68.7076 22.336 68.825 22.864 69.0596 23.312C69.305 23.76 69.6196 24.1067 70.0036 24.352C70.3876 24.5973 70.8036 24.72 71.2516 24.72Z" fill="#C99001"/>
                </svg> -->

              </td>
              <td class="px-6 py-4 text-center">
<div class="flex gap-4 justify-center mb-4">
  <!-- Physical Measurement -->
  <div>
    <Link 
      :href="Number(measurement.is_measurement) === 0 
        ? route('measurements.physical', measurement.id) 
        : route('measurements.physical.edit', measurement.id)"
      @click.stop
      class="bg-[#444444] text-white text-sm px-5 py-4 inline-block hover:bg-gray-700 transition-colors"
    >
      {{ Number(measurement.is_measurement) === 0 ? 'Add Measurement' : 'Edit Measurement' }}
    </Link>
    <div class="mt-2 text-sm text-black-100 font-medium">
      Last : {{ formatDate(measurement.created_at) }}
    </div>
  </div>

  <!-- Customization -->
  <div>
    <Link 
      :href="Number(measurement.is_customization) === 0 
        ? route('measurements.customization', measurement.id) 
        : route('measurements.customization.edit', measurement.id)"
      @click.stop
      class="bg-[#444444] text-white text-sm px-5 py-4 inline-block hover:bg-gray-700 transition-colors"
    >
      {{ Number(measurement.is_customization) === 0 ? 'Add Customize' : 'Edit Customize' }}
    </Link>
    <div class="mt-2 text-sm text-black-100 font-medium">
      Last : {{ formatDate(measurement.created_at) }}
    </div>
  </div>
</div>


                    <!-- For other status case -->
                     
                     <!-- <div class="flex gap-4 justify-center mb-4">
                      <div>
                         <button class="bg-[#444444] text-white text-sm px-5 py-4">
                            Add Measurement
                          </button>
                      </div>
                      <div>
                         <button class="bg-[#444444] text-white text-sm px-5 py-4 disabled:opacity-50" disabled>
                            Edit Customize
                          </button>
                      </div>
                    </div> -->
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
import Pagination from '@/Shared/Pagination.vue';
import SearchFilter from '@/Shared/SearchFilter.vue';
import { Link } from '@inertiajs/inertia-vue3';

export default {
  layout: Layout,
  components: { Pagination, SearchFilter },
  props: { measurements: Object, filters: Object },
  metaInfo() {
    return { title: this.$tc('Measurement', 2) };
  },
  data() {
    return {
      form: {
        search: this.filters.search,
        trashed: this.filters.trashed,
      },
    };
  },
  watch: {
    form: {
      handler: throttle(function () {
        let query = pickBy(this.form);
        this.$inertia.replace(this.route('measurements', Object.keys(query).length ? query : { remember: 'forget' }));
      }, 250),
      deep: true,
    },
  },
  methods: {
        formatDate(dateString) {
      if (!dateString) return 'N/A';
      const date = new Date(dateString);
      return date.toLocaleDateString('en-US', { 
        year: 'numeric', 
        month: 'short', 
        day: 'numeric' 
      });
    },
    rowClicked(n) {
      this.$inertia.visit(this.route('measurements.edit', n));
    },
    reset() {
      this.form = mapValues(this.form, () => null);
    },
    displayExtra(attr) {
      let extra = '';
      if (Array.isArray(attr)) {
        attr.map((a, i) => {
          for (let [key, value] of Object.entries(a)) {
            if (value && value.includes('{') && value.includes('}') && value.includes(':')) {
              extra += `<span class="inline-block"><strong>${key}</strong>: `;
              const cbv = JSON.parse(value);
              for (let [k, v] of Object.entries(cbv)) {
                if (v) {
                  extra += `<span class="inline-block text-green-600 ltr:mr-2 rtl:ml-2">&#10003; ${k},</span> `;
                } else {
                  extra += `<span class="inline-block text-red-500 ltr:mr-2 rtl:ml-2">&#10005; ${k},</span> `;
                }
              }
              extra += `</span>`;
            } else {
              extra += `<span class="inline-block"><strong>${key}</strong>: ${value},</span> `;
            }
          }
        });
      }
      // for (let [key, value] of Object.entries(attr)) {
      //   if (value.includes('{') && value.includes('}') && value.includes(':')) {
      //     extra += `<span class="inline-block"><strong>${key}</strong>: `;
      //     const cbv = JSON.parse(value);
      //     for (let [k, v] of Object.entries(cbv)) {
      //       if (v) {
      //         extra += `<span class="inline-block text-green-600 ltr:mr-2 rtl:ml-2">&#10003; ${k},</span> `;
      //       } else {
      //         extra += `<span class="inline-block text-red-500 ltr:mr-2 rtl:ml-2">&#10005; ${k},</span> `;
      //       }
      //     }
      //     extra += `</span>`;
      //   } else {
      //     extra += `<span class="inline-block"><strong>${key}</strong>: ${value},</span> `;
      //   }
      // }
      return extra;
    },
  },
};
</script>
