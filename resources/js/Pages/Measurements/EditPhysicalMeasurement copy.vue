<template>
  <Layout>
    <div class="min-h-screen text-gray-800 font-sans">
      <!-- Breadcrumb -->
      <div class="flex items-center gap-3 bg-white p-4 shadow mb-8">
        <span class="text-sm md:text-base text-gray-500">
          <Link
            class="text-gray-600 hover:text-gray-800 inline-flex items-center"
            :href="route('measurements')"
          >
            Measurements
          </Link>
        </span>
        <svg
          class="w-4 h-4 text-gray-400"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <h1 class="text-sm md:text-base text-gray-900 font-medium">Edit Physical Measurement</h1>
      </div>

      <!-- Form -->
      <form @submit.prevent="updatePhysical">
        <!-- Title -->
        <div class="flex justify-between gap-4 mb-6">
          <h1 class="text-3xl font-semibold">Edit Physical Measurement</h1>
        </div>

        <!-- SIZE DATE / CALICO NO -->
        <div class="bg-white grid grid-cols-2 gap-8 p-8 mt-6 mb-8 border border-[#dcdcdc]">
          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Size Date</label>
            <input
              v-model="form.sizeDate"
              type="date"
              class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
            />
          </div>
          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Calico No</label>
            <input
              v-model="form.celioNo"
              type="text"
              placeholder="Enter Calico No"
              class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
            />
          </div>
        </div>

        <!-- MEASUREMENTS -->
        <div class="bg-white p-8 mt-6 mb-8 border border-[#dcdcdc]">
          <h2 class="text-[24px] font-medium mb-6">Measurement Form</h2>
          <hr class="mb-10 border-t border-gray-300" />

          <div class="grid grid-cols-12 gap-8">
            <!-- LEFT SIDE -->
            <div class="col-span-6">
              <h3 class="font-semibold mb-4 text-gray-700">Left Side</h3>
              <div
                v-for="(item, i) in leftItems"
                :key="'left-'+i"
                class="border-b border-[#dcdcdc] mb-3 rounded overflow-hidden"
              >
                <button
                  type="button"
                  class="w-full flex items-center justify-between px-4 py-3 text-[14px] bg-white hover:bg-[#fafafa] transition"
                  @click="item.open = !item.open"
                >
                  <span>{{ item.label }}</span>
                  <ChevronDown
                    :class="['h-4 w-4 transition-transform duration-300', item.open ? 'rotate-180' : '']"
                  />
                </button>

                <div v-show="item.open" class="border-t border-[#e6e6e6] p-4 space-y-3 bg-white">
                  <div class="flex gap-2">
                    <div class="flex-1 flex items-center border border-[#d9d9d9] bg-[#e6e6e6]">
                      <input
                        v-model.number="item.cm"
                        @input="item.inches = (item.cm / 2.54).toFixed(2)"
                        type="number"
                        placeholder="CM"
                        class="flex-1 h-8 px-2 text-[13px] outline-none border-0"
                      />
                      <span class="px-2 text-[13px] border-l border-[#d9d9d9]">CM</span>
                    </div>
                    <div class="flex-1 flex items-center border border-[#d9d9d9] bg-[#e6e6e6]">
                      <input
                        v-model.number="item.inches"
                        @input="item.cm = (item.inches * 2.54).toFixed(2)"
                        type="number"
                        placeholder="IN"
                        class="flex-1 h-8 px-2 text-[13px] outline-none border-0"
                      />
                      <span class="px-2 text-[13px] border-l border-[#d9d9d9]">IN</span>
                    </div>
                  </div>

                  <div class="flex gap-2 mt-2">
                    <button
                      type="button"
                      @click="openCamera(item)"
                      class="text-white bg-[#444] h-8 px-3 py-2 text-[13px]"
                    >
                      📸 Capture
                    </button>
                    <label
                      class="text-white bg-[#444] h-8 px-3 py-2 text-[13px] cursor-pointer"
                    >
                      ⬆️ Upload
                      <input
                        type="file"
                        accept="image/*"
                        class="hidden"
                        @change="uploadImage($event, item)"
                      />
                    </label>
                  </div>

                  <div v-if="item.image" class="mt-2">
                    <img :src="item.image" class="w-24 h-24 object-cover border rounded" />
                  </div>

                  <textarea
                    v-model="item.notes"
                    rows="3"
                    placeholder="Notes here"
                    class="w-full border border-[#d9d9d9] p-2 text-[13px] outline-none"
                  ></textarea>
                </div>
              </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="col-span-6">
              <h3 class="font-semibold mb-4 text-gray-700">Right Side</h3>
              <div
                v-for="(item, i) in rightItems"
                :key="'right-'+i"
                class="border-b border-[#dcdcdc] mb-3 rounded overflow-hidden"
              >
                <button
                  type="button"
                  class="w-full flex items-center justify-between px-4 py-3 text-[14px] bg-white hover:bg-[#fafafa] transition"
                  @click="item.open = !item.open"
                >
                  <span>{{ item.label }}</span>
                  <ChevronDown
                    :class="['h-4 w-4 transition-transform duration-300', item.open ? 'rotate-180' : '']"
                  />
                </button>

                <div v-show="item.open" class="border-t border-[#e6e6e6] p-4 space-y-3 bg-white">
                  <div class="flex gap-2">
                    <div class="flex-1 flex items-center border border-[#d9d9d9] bg-[#e6e6e6]">
                      <input
                        v-model.number="item.cm"
                        @input="item.inches = (item.cm / 2.54).toFixed(2)"
                        type="number"
                        placeholder="CM"
                        class="flex-1 h-8 px-2 text-[13px] outline-none border-0"
                      />
                      <span class="px-2 text-[13px] border-l border-[#d9d9d9]">CM</span>
                    </div>
                    <div class="flex-1 flex items-center border border-[#d9d9d9] bg-[#e6e6e6]">
                      <input
                        v-model.number="item.inches"
                        @input="item.cm = (item.inches * 2.54).toFixed(2)"
                        type="number"
                        placeholder="IN"
                        class="flex-1 h-8 px-2 text-[13px] outline-none border-0"
                      />
                      <span class="px-2 text-[13px] border-l border-[#d9d9d9]">IN</span>
                    </div>
                  </div>

                  <div class="flex gap-2 mt-2">
                    <button
                      type="button"
                      @click="openCamera(item)"
                      class="text-white bg-[#444] h-8 px-3 py-2 text-[13px]"
                    >
                      📸 Capture
                    </button>
                    <label
                      class="text-white bg-[#444] h-8 px-3 py-2 text-[13px] cursor-pointer"
                    >
                      ⬆️ Upload
                      <input
                        type="file"
                        accept="image/*"
                        class="hidden"
                        @change="uploadImage($event, item)"
                      />
                    </label>
                  </div>

                  <div v-if="item.image" class="mt-2">
                    <img :src="item.image" class="w-24 h-24 object-cover border rounded" />
                  </div>

                  <textarea
                    v-model="item.notes"
                    rows="3"
                    placeholder="Notes here"
                    class="w-full border border-[#d9d9d9] p-2 text-[13px] outline-none"
                  ></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ADDITIONAL FIELDS -->
        <div class="bg-white p-8 mt-6 mb-8 border border-[#dcdcdc]">
          <h2 class="text-[24px] font-medium mb-6">Additional Notes</h2>
          <hr class="mb-10 border-t border-gray-300" />

          <div class="grid md:grid-cols-3 gap-4 mb-6">
            <div>
              <label>Date Received</label>
              <input v-model="form.dateReceived" type="date" class="input" />
            </div>
            <div>
              <label>Date Started</label>
              <input v-model="form.dateStarted" type="date" class="input" />
            </div>
            <div>
              <label>Date Finished</label>
              <input v-model="form.dateFinished" type="date" class="input" />
            </div>
          </div>

          <div class="grid md:grid-cols-3 gap-4 mb-6">
            <div><label>Tailor</label><input v-model="form.tailor" type="text" class="input" /></div>
            <div>
              <label>Customer Service</label><input v-model="form.customerService" type="text" class="input" />
            </div>
            <div><label>Designer</label><input v-model="form.designer" type="text" class="input" /></div>
          </div>

          <div>
            <label>Additional Notes</label>
            <textarea v-model="form.additionalNotes" class="input" rows="3"></textarea>
          </div>
        </div>

        <!-- SUBMIT -->
        <div class="flex justify-end bg-[#f3f4f6] mt-6">
          <button
            type="submit"
            class="px-5 py-2.5 text-[13px] bg-[#3b3b3b] hover:bg-black text-white border border-[#1a1a1a]"
          >
            Update Measurement
          </button>
        </div>
      </form>
    </div>
  </Layout>
</template>

<script>
import Layout from '@/Shared/Layout.vue'
import { ChevronDown } from 'lucide-vue-next'
import axios from 'axios'

export default {
  props: {
    measurement: Object,
  },
  components: { ChevronDown, Layout },
  data() {
    const m = this.measurement?.measurement ? JSON.parse(this.measurement.measurement) : {}
    return {
      form: {
        sizeDate: m.basic_info?.size_date || '',
        celioNo: m.basic_info?.calico_no || '',
        dateReceived: m.additional_info?.dates?.received || '',
        dateStarted: m.additional_info?.dates?.started || '',
        dateFinished: m.additional_info?.dates?.finished || '',
        tailor: m.additional_info?.personnel?.tailor || '',
        customerService: m.additional_info?.personnel?.customer_service || '',
        designer: m.additional_info?.personnel?.designer || '',
        additionalNotes: m.additional_info?.notes || '',
      },
      leftItems: m.physical_measurements?.left_side || [],
      rightItems: m.physical_measurements?.right_side || [],
    }
  },
  methods: {
    uploadImage(e, item) {
      const file = e.target.files[0]
      if (!file) return
      const reader = new FileReader()
      reader.onload = (ev) => (item.image = ev.target.result)
      reader.readAsDataURL(file)
    },
    async updatePhysical() {
      try {
        const payload = {
          ...this.form,
          leftItems: this.leftItems,
          rightItems: this.rightItems,
        }
        await axios.post(route('measurements.physical.update', this.measurement.id), payload)
        alert('Measurement updated successfully!')
      } catch (e) {
        console.error(e)
        alert('Failed to update measurement.')
      }
    },
  },
}
</script>

<style scoped>
.input {
  @apply w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200;
}
</style>
