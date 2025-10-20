<template>
  <Layout :title="'Prova Details'">
    <div class="min-h-screen bg-gray-50 p-6">
      <div class="bg-white p-8 shadow rounded">
        <h1 class="text-2xl font-semibold mb-6">Prova Details</h1>

        <div class="grid grid-cols-2 gap-6">
          <div>
            <h2 class="text-sm text-gray-500">Order Reference</h2>
            <p class="text-lg font-medium">{{ prova.order?.reference || '—' }}</p>
          </div>

          <div>
            <h2 class="text-sm text-gray-500">Customer</h2>
            <p class="text-lg font-medium">{{ prova.order?.customer?.name || '—' }}</p>
            <p class="text-gray-500 text-sm">{{ prova.order?.customer?.phone || '—' }}</p>
          </div>

          <div>
            <h2 class="text-sm text-gray-500">Prova No.</h2>
            <p class="text-lg font-medium">{{ prova.prova_no }}</p>
          </div>

          <div>
            <h2 class="text-sm text-gray-500">Prova Date</h2>
            <p class="text-lg font-medium">{{ prova.prova_date }}</p>
          </div>
        </div>

        <div class="mt-8 flex justify-end">
          <Link
:href="route('prova.edit', { id: prova.id })"
            class="bg-[#444444] text-white px-6 py-3 rounded hover:bg-gray-700"
          >
            Edit Prova
          </Link>
        </div>
      </div>
    </div>
  </Layout>
</template>

<script>
import Layout from '@/Shared/Layout.vue'
import { Link } from '@inertiajs/inertia-vue3'

export default {
  components: { Layout, Link },
  props: { prova: Object },
}
</script>
