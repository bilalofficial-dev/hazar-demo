<template>
  <Layout>
    <div class="min-h-screen text-gray-800 font-sans">
      <!-- Breadcrumb -->
      <div class="flex items-center gap-3 bg-white p-4 shadow mb-8">
        <Link
          class="text-gray-600 hover:text-gray-800 inline-flex items-center"
          :href="route('measurements')"
        >
          Measurements
        </Link>
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
        </svg>
        <h1 class="text-sm md:text-base text-gray-900 font-medium">Edit Physical Measurement</h1>
      </div>

      <!-- Form -->
      <form @submit.prevent="updatePhysical">
        <div class="flex justify-between gap-4 mb-6">
          <h1 class="text-3xl font-semibold">Edit Physical Measurement</h1>
        </div>

        <!-- Size Date / Calico No / Shoulder Detail -->
        <div class="bg-white grid grid-cols-3 gap-8 p-8 mt-6 mb-8 border border-[#dcdcdc]">
          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Size Date</label>
            <input v-model="form.sizeDate" type="date" class="input" />
          </div>
          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Calico No</label>
            <input v-model="form.celioNo" type="text" placeholder="Enter Calico No" class="input" />
          </div>
          <div>
            <label class="block text-md text-gray-900 mb-2 font-medium">Shoulder Detail</label>
            <select v-model="form.shoulderDetail" class="input">
              <option value="on">On</option>
              <option value="off">Off</option>
              <option value="edge">Edge</option>
            </select>
          </div>
        </div>

        <!-- Measurement Sections -->
        <div class="bg-white p-8 mt-6 mb-8 border border-[#dcdcdc]">
          <h2 class="text-[24px] font-medium mb-6">Measurement Form</h2>
          <hr class="mb-10 border-t border-gray-300" />

          <div class="grid grid-cols-12 gap-8">
            <!-- LEFT SIDE -->
            <div class="col-span-6">
              <h3 class="font-semibold mb-4 text-gray-700">Left Side</h3>
              <div
                v-for="(item, i) in leftItems"
                :key="'left-' + i"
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

                  <!-- <div class="flex gap-2 mt-2">
                    <button type="button" @click="openCamera(item)" class="btn-dark">📸 Capture</button>
                    <label class="btn-dark cursor-pointer">
                      ⬆️ Upload
                      <input type="file" accept="image/*" class="hidden" @change="uploadImage($event, item)" />
                    </label>
                  </div> -->
<div class="flex gap-2 mt-2">
  <button
    type="button"
    @click="openCamera(item)"
    class="flex items-center gap-1 text-white bg-[#444444] h-8 px-3 py-2 text-[13px]"
  >
    📸 Capture
  </button>

  <label
    class="flex items-center gap-1 text-white bg-[#444444] h-8 px-3 py-2 text-[13px] cursor-pointer"
  >
    ⬆️ Upload
    <input type="file" accept="image/*" class="hidden" @change="uploadImage($event, item)" />
  </label>
</div>
                  <div v-if="item.image" class="mt-2">
                    <img :src="formatImageUrl(item.image)" class="w-24 h-24 object-cover border rounded" />
                  </div>

                  <textarea v-model="item.notes" rows="3" placeholder="Notes here" class="input"></textarea>
                </div>
              </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="col-span-6">
              <h3 class="font-semibold mb-4 text-gray-700">Right Side</h3>
              <div
                v-for="(item, i) in rightItems"
                :key="'right-' + i"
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

                  <!-- <div class="flex gap-2 mt-2">
                    <button type="button" @click="openCamera(item)" class="btn-dark">📸 Capture</button>
                    <label class="btn-dark cursor-pointer">
                      ⬆️ Upload
                      <input type="file" accept="image/*" class="hidden" @change="uploadImage($event, item)" />
                    </label>
                  </div> -->
<div class="flex gap-2 mt-2">
  <button
    type="button"
    @click="openCamera(item)"
    class="flex items-center gap-1 text-white bg-[#444444] h-8 px-3 py-2 text-[13px]"
  >
    📸 Capture
  </button>

  <label
    class="flex items-center gap-1 text-white bg-[#444444] h-8 px-3 py-2 text-[13px] cursor-pointer"
  >
    ⬆️ Upload
    <input type="file" accept="image/*" class="hidden" @change="uploadImage($event, item)" />
  </label>
</div>
                  <div v-if="item.image" class="mt-2">
                    <img :src="formatImageUrl(item.image)" class="w-24 h-24 object-cover border rounded" />
                  </div>

                  <textarea v-model="item.notes" rows="3" placeholder="Notes here" class="input"></textarea>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Additional Info -->
        <div class="bg-white p-8 mt-6 mb-8 border border-[#dcdcdc]">
          <h2 class="text-[24px] font-medium mb-6">Additional Info</h2>
          <hr class="mb-10 border-t border-gray-300" />

          <div class="grid md:grid-cols-3 gap-4 mb-6">
            <div><label>Date Received</label><input v-model="form.dateReceived" type="date" class="input" /></div>
            <div><label>Date Started</label><input v-model="form.dateStarted" type="date" class="input" /></div>
            <div><label>Date Finished</label><input v-model="form.dateFinished" type="date" class="input" /></div>
          </div>

          <div class="grid md:grid-cols-3 gap-4 mb-6">
            <div><label>Tailor</label><input v-model="form.tailor" type="text" class="input" /></div>
            <div><label>Customer Service</label><input v-model="form.customerService" type="text" class="input" /></div>
            <div><label>Designer</label><input v-model="form.designer" type="text" class="input" /></div>
          </div>

          <div>
            <label>Additional Notes</label>
            <textarea v-model="form.additionalNotes" class="input" rows="3"></textarea>
          </div>
        </div>

        <!-- Signatures -->
        <div class="bg-white p-8 mt-6 mb-8 border border-[#dcdcdc]">
          <h2 class="text-[24px] font-medium mb-6">Signatures</h2>
          <hr class="mb-10 border-t border-gray-300" />
          <div class="grid grid-cols-2 gap-6">
            <div>
              <label>Client Signature</label>
              <SignaturePad v-model="form.clientSignature" />
            </div>
            <div>
              <label>Sales Signature</label>
              <SignaturePad v-model="form.salesSignature" />
            </div>
          </div>
        </div>

        <!-- Submit -->
        <div class="flex justify-end bg-[#f3f4f6] mt-6">
          <button type="submit" class="px-5 py-2.5 text-[13px] bg-[#3b3b3b] hover:bg-black text-white">
            Update Measurement
          </button>
        </div>
      </form>

      <!-- Camera Modal -->
      <!-- <div
        v-if="showCameraModal"
        class="fixed inset-0 bg-black bg-opacity-60 flex flex-col items-center justify-center z-50"
      >
        <video ref="video" autoplay class="border bg-black w-[320px] h-[240px]"></video>
        <div class="mt-4 flex gap-3">
          <button @click="takePhoto" class="btn-dark">📸 Capture</button>
          <button @click="closeCamera" class="btn-light">❌ Close</button>
        </div>
        <canvas ref="canvas" class="hidden"></canvas>
      </div> -->
    </div>
  </Layout>
  <div
  v-if="showCameraModal"
  class="fixed inset-0 flex items-center justify-center bg-black/70 z-50"
>
  <div class="bg-white p-4 rounded-2xl w-[400px] flex flex-col items-center">
    <video ref="video" autoplay class="rounded-lg mb-3 w-[320px] h-[240px] bg-black"></video>
    <canvas ref="canvas" class="hidden"></canvas>

    <div class="flex gap-3">
      <button
        type="button"
        class="bg-green-600 text-white px-4 py-2 rounded-lg"
        @click="takePhoto"
      >
        Capture
      </button>
      <button
        type="button"
        class="bg-gray-600 text-white px-4 py-2 rounded-lg"
        @click="closeCamera"
      >
        Cancel
      </button>
    </div>
  </div>
</div>
</template>

<script>
import Layout from '@/Shared/Layout.vue'
import SignaturePad from '@/Shared/SignaturePad.vue'
import { ChevronDown } from 'lucide-vue-next'
import axios from 'axios'

export default {
  props: {
    measurement: Object,
  },
  components: { ChevronDown, Layout, SignaturePad },
  data() {
    const m = this.measurement?.measurement ? JSON.parse(this.measurement.measurement) : {}
    return {
      form: {
        sizeDate: m.basic_info?.size_date || '',
        celioNo: m.basic_info?.calico_no || '',
        shoulderDetail: m.basic_info?.shoulder_detail || 'on',
        dateReceived: m.additional_info?.dates?.received || '',
        dateStarted: m.additional_info?.dates?.started || '',
        dateFinished: m.additional_info?.dates?.finished || '',
        tailor: m.additional_info?.personnel?.tailor || '',
        customerService: m.additional_info?.personnel?.customer_service || '',
        designer: m.additional_info?.personnel?.designer || '',
        additionalNotes: m.additional_info?.notes || '',
        clientSignature: m.signatures?.client || '',
        salesSignature: m.signatures?.sales || '',
      },
      leftItems: m.physical_measurements?.left_side || [],
      rightItems: m.physical_measurements?.right_side || [],
      showCameraModal: false,
      stream: null,
      activeItem: null,
    }
  },
  methods: {

      formatImageUrl(path) {
    if (!path) return ''
    if (path.startsWith('http')) return path
    if (path.startsWith('/storage')) return path
    return '/' + path.replace(/^\/+/, '')  // ensures /storage/... works
  },
    async openCamera(item) {
      this.activeItem = item
      this.showCameraModal = true
      try {
        this.stream = await navigator.mediaDevices.getUserMedia({ video: true })
        this.$refs.video.srcObject = this.stream
      } catch (err) {
        alert('Camera access denied.')
        this.showCameraModal = false
      }
    },

  takePhoto() {
    const video = this.$refs.video;
    const canvas = this.$refs.canvas;
    const context = canvas.getContext("2d");

    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    context.drawImage(video, 0, 0, canvas.width, canvas.height);

    const imageData = canvas.toDataURL("image/png");
    this.activeItem.image = imageData;

    // Stop the stream and close modal
    this.closeCamera();
  },
  closeCamera() {
    if (this.stream) {
      this.stream.getTracks().forEach(track => track.stop());
      this.stream = null;
    }
    this.showCameraModal = false;
    this.activeItem = null;
  },
  uploadImage(event, item) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = e => {
      item.image = e.target.result;
    };
    reader.readAsDataURL(file);
  },
  async updatePhysical() {
  try {
    const payload = {
      ...this.form,
      leftItems: this.leftItems,
      rightItems: this.rightItems,
    };

    const response = await axios.post(
    //   route('measurements.physical.update', { measurement: this.id }),
          route('measurements.physical.update', { measurement: this.measurement.id }),

      payload,
      { headers: { 'X-Requested-With': 'XMLHttpRequest' } }
    );

    console.log('Saved successfully:', response.data);

    if (response.data?.redirect) {
      this.$toast?.success(response.data.message || 'Measurements updated successfully!');
      setTimeout(() => {
        if (this.$router) {
          this.$router.push(response.data.redirect);
        } else {
          window.location.href = response.data.redirect;
        }
      }, 400);
    } else {
      this.$toast?.success('Measurements updated successfully!');
    }
  } catch (e) {
    console.error(e);
    alert('Failed to update measurement.');
  }
}

  },
}
</script>

<style scoped>
.input {
  @apply w-full border border-gray-300 rounded-lg p-2 focus:ring focus:ring-blue-200;
}
.btn-dark {
  @apply text-white bg-[#444] h-8 px-3 py-2 text-[13px];
}
.btn-light {
  @apply text-gray-800 bg-white border border-gray-300 h-8 px-3 py-2 text-[13px];
}
</style>
