<template>
  <Layout :title="$t('Edit Prova')">
    <div>
      <div>
        <div class="min-h-screen">
          <!-- Breadcrumb -->
          <div class="flex items-center gap-3 bg-white p-4 shadow mb-8">
            <span class="text-sm md:text-base text-gray-500">Prova</span>
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <h1 class="text-sm md:text-base text-gray-900 font-medium">Edit Prova</h1>
          </div>

          <div class="flex justify-between gap-4">
            <h1 class="text-4xl">Edit Prova</h1>
          </div>

          <!-- FORM -->
          <form @submit.prevent="updateProva" class="space-y-8 bg-white p-8 rounded shadow mx-auto mt-8">
            <div class="grid grid-cols-2 gap-8">
              <!-- Order -->
              <div>
                <label class="text-md text-gray-900 font-medium mb-2 block">Select Order</label>
                <div class="relative">
                  <select
                    v-model="form.order_id"
                    class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 appearance-none text-sm text-gray-500"
                  >
                    <option value="">-- Select Order --</option>
                    <option v-for="order in orders" :key="order.id" :value="order.id">
                      {{ order.reference }} - {{ order.customer?.name }}
                    </option>
                  </select>
                  <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </div>
              </div>

              <!-- Prova No -->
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

            <!-- Prova Date -->
            <div class="grid grid-cols-2 gap-8">
              <div>
                <label class="block text-md text-gray-900 mb-2 font-medium">Prova Date</label>
                <div class="relative">
                  <input
                    v-model="form.prova_date"
                    type="date"
                    class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500"
                  />
                  <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                </div>
              </div>
            </div>

            <!-- Submit -->
            <div class="flex justify-end pt-4">
              <button
                type="submit"
                class="bg-[#444444] text-white px-12 py-3 text-base hover:bg-gray-700 transition-colors"
              >
                Update Prova
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </Layout>
</template>

<script>
import Layout from '@/Shared/Layout.vue'
import { Inertia } from '@inertiajs/inertia'

export default {
  components: { Layout },
  props: {
    orders: Array,
    prova: Object,
  },
  data() {
    return {
      form: {
        order_id: this.prova?.order_id || '',
        prova_no: this.prova?.prova_no || '',
        prova_date: this.prova?.prova_date || '',
      },
    }
  },
  methods: {
    async updateProva() {
      try {
        await Inertia.put(route('prova.update', this.prova.id), this.form)
        this.$toast?.success('Prova updated successfully!')
      } catch (error) {
        console.error(error)
        this.$toast?.error('Failed to update Prova')
      }
    },
  },
}
</script>
