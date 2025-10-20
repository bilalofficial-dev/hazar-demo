<template>
  <div>
    <h1 class="mb-6 mt-2 font-bold text-lg md:text-2xl">
      <Link class="text-gray-600 hover:text-gray-800 inline-flex items-center" :href="route('customers')">
        <Icons name="back" class="flex-shrink-0 w-3 h-3 md:w-5 md:h-5 fill-current ltr:mr-2 rtl:ml-2 rtl:rotate" /> {{ $tc('Customer', 2) }}
      </Link>
      <span class="text-gray-400 font-medium mx-2">/</span>
      {{ form.name }}
    </h1>
    <trashed-message v-if="customer.deleted_at" class="mb-6" @restore="() => (restore = true)">
      <span>{{ $t('already_deleted_x', { x: $tc('Customer') }) }}</span>
    </trashed-message>
     <div class="bg-white rounded shadow overflow-hidden max-w-4xl">
      <form @submit.prevent="submit" autocomplete="off">
        <div class="p-8 ltr:-mr-6 rtl:-ml-6 flex flex-wrap">
          <!-- Basic Fields -->
          <text-input
            :label="$t('Name')"
            v-model="form.name"
            :errors="$page.props.errors?.name || errors?.name"
            class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2"
          />
          <text-input
            :label="$t('Phone')"
            v-model="form.phone"
            :errors="$page.props.errors?.phone || errors?.phone"
            class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2"
          />
          <text-input
            :label="$t('Email')"
            v-model="form.email"
            :errors="$page.props.errors?.email || errors?.email"
            class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2"
          />

          <!-- Customer Type -->
         <div class="w-full lg:w-1/2 pb-8">
  <label class="form-label">{{ $t('Customer Type') }}</label>
  <select-input
    v-model="form.customer_type"
    class="w-full"
    :errors="errors.customer_type"
    :value="form.customer_type" 
  >
    <option value="regular">{{ $t('Regular Customer') }}</option>
    <option value="on_call">{{ $t('On-Call Appointment') }}</option>
    <option value="walk_in">{{ $t('Walk-in Customer') }}</option>
  </select-input>
</div>


          <!-- WhatsApp -->
          <text-input
            :label="$t('WhatsApp Number')"
            v-model="form.whatsapp_number"
            :errors="$page.props.errors?.whatsapp_number || errors?.whatsapp_number"
            class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2"
          />

          <!-- On-Call Appointment Fields -->
          <div
            v-if="form.customer_type === 'on_call'"
            class="w-full border-t pt-4 mt-4"
          >
            <h3 class="text-lg font-semibold mb-4">
              {{ $t('On-Call Appointment Details') }}
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="form-label">{{ $t('Booking Type') }}</label>
                <select-input
                  v-model="form.on_call_booking_type"
                  class="w-full"
                  :errors="$page.props.errors?.on_call_booking_type || errors?.on_call_booking_type"
                >
                  <option value="dress">{{ $t('Dress') }}</option>
                  <option value="service">{{ $t('Service') }}</option>
                </select-input>
              </div>

              <div>
                <label class="form-label">{{ $t('Event Type') }}</label>
                <select-input
                  v-model="form.on_call_event_type"
                  class="w-full"
                  :errors="$page.props.errors?.on_call_event_type || errors?.on_call_event_type"
                >
                  <option value="wedding">{{ $t('Wedding') }}</option>
                  <option value="birthday">{{ $t('Birthday') }}</option>
                  <option value="anniversary">{{ $t('Anniversary') }}</option>
                  <option value="other">{{ $t('Other') }}</option>
                </select-input>
              </div>

              <text-input
                type="date"
                :label="$t('Event Date')"
                v-model="form.on_call_event_date"
                :errors="$page.props.errors?.on_call_event_date || errors?.on_call_event_date"
              />

              <text-input
                type="datetime-local"
                :label="$t('Appointment Date & Time')"
                v-model="form.on_call_appointment_datetime"
                :errors="$page.props.errors?.on_call_appointment_datetime || errors?.on_call_appointment_datetime"
              />
            </div>
          </div>

          <!-- Walk-in Fields -->
          <div
            v-if="form.customer_type === 'walk_in'"
            class="w-full border-t pt-4 mt-4"
          >
            <h3 class="text-lg font-semibold mb-4">
              {{ $t('Walk-in Customer Details') }}
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="form-label">{{ $t('Booking Type') }}</label>
                <select-input
                  v-model="form.walk_in_booking_type"
                  class="w-full"
                  :errors="$page.props.errors?.walk_in_booking_type || errors?.walk_in_booking_type"
                >
                  <option value="rent_dress">{{ $t('Rent Dress') }}</option>
                  <option value="sale_dress">{{ $t('Sale Dress') }}</option>
                  <option value="service">{{ $t('Service') }}</option>
                </select-input>
              </div>

              <div>
                <label class="form-label">{{ $t('Event Type') }}</label>
                <select-input
                  v-model="form.walk_in_event_type"
                  class="w-full"
                  :errors="$page.props.errors?.walk_in_event_type || errors?.walk_in_event_type"
                >
                  <option value="wedding">{{ $t('Wedding') }}</option>
                  <option value="birthday">{{ $t('Birthday') }}</option>
                  <option value="anniversary">{{ $t('Anniversary') }}</option>
                  <option value="other">{{ $t('Other') }}</option>
                </select-input>
              </div>

              <text-input
                type="date"
                :label="$t('Event Date')"
                v-model="form.walk_in_event_date"
                :errors="$page.props.errors?.walk_in_event_date || errors?.walk_in_event_date"
              />

              <text-input
                type="date"
                :label="$t('Date of Arrival')"
                v-model="form.walk_in_arrival_date"
                :errors="$page.props.errors?.walk_in_arrival_date || errors?.walk_in_arrival_date"
              />
            </div>
          </div>

          <!-- Common Fields -->
          <text-input
            type="number"
            :label="$t('Opening Balance')"
            v-model="form.opening_balance"
            :errors="$page.props.errors?.opening_balance || errors?.opening_balance"
            class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2"
          />
          <text-input
            v-model="form.address"
            :label="$t('Address')"
            :errors="$page.props.errors?.address || errors?.address"
            class="ltr:pr-6 rtl:pl-6 pb-8 w-full"
          />
          <text-input
            :label="$t('Description')"
            v-model="form.description"
            :errors="$page.props.errors?.description || errors?.description"
            class="ltr:pr-6 rtl:pl-6 pb-8 w-full"
          />
        </div>

        <!-- Footer -->
        <div
          class="px-8 py-4 bg-gray-100 border-t border-gray-200 flex justify-end items-center"
        >
          <loading-button :loading="sending" class="btn-gray" type="submit">
            {{ $t('create_x', { x: $tc('Customer') }) }}
          </loading-button>
        </div>
      </form>
    </div>
  
  </div>
</template>

<script>
import Layout from '@/Shared/Layout.vue';
import TextInput from '@/Shared/TextInput.vue';
import DeleteMixin from '@/Misc/DeleteMixin';
import SelectInput from '@/Shared/SelectInput.vue';
import LoadingButton from '@/Shared/LoadingButton.vue';
import TrashedMessage from '@/Shared/TrashedMessage.vue';
import DeleteRestoreComponent from '@/Shared/DeleteRestoreComponent.vue';

export default {
  layout: Layout,
  remember: 'form',
  props: { customer: Object },
  mixins: [DeleteMixin('customer')],
  components: { TextInput, SelectInput, LoadingButton, TrashedMessage, DeleteRestoreComponent },
  metaInfo() {
    return {
      title: this.$t('edit_x', { x: this.form.name }),
    };
  },
  data() {
     const customer = this.customer || {}; // fallback if undefined

  return {
    restore: false,
    sending: false,
    form: {
      name: customer.name || '',
      email: customer.email || '',
      phone: customer.phone || '',
      whatsapp_number: customer.whatsapp_number || '',
      customer_type: customer.customer_type || 'regular',
      address: customer.address || '',
      description: customer.description || '',
      opening_balance: customer.opening_balance || '',
      on_call_booking_type: customer.on_call_booking_type || 'dress',
      on_call_event_type: customer.on_call_event_type || 'wedding',
      on_call_event_date: customer.on_call_event_date || null,
      on_call_appointment_datetime: customer.on_call_appointment_datetime || null,
      walk_in_booking_type: customer.walk_in_booking_type || 'rent_dress',
      walk_in_event_type: customer.walk_in_event_type || 'wedding',
      walk_in_event_date: customer.walk_in_event_date || null,
      walk_in_arrival_date: customer.walk_in_arrival_date || null,
    },
    errors: {},
  };
    // return {
    //   restore: false,
    //   sending: false,
    //   form: {
    //     name: this.customer.name,
    //     email: this.customer.email,
    //     phone: this.customer.phone,
    //        whatsapp_number: this.customer?.whatsapp_number || '',
    //   customer_type: this.customer.customer_type || 'regular',
    //   address: this.customer?.address || '',
    //   description: this.customer?.description || '',
    //   opening_balance: this.customer?.opening_balance || '',
    //   on_call_booking_type: this.customer?.on_call_booking_type || 'dress',
    //   on_call_event_type: this.customer?.on_call_event_type || 'wedding',
    //   on_call_event_date: this.customer?.on_call_event_date || null,
    //   on_call_appointment_datetime: this.customer?.on_call_appointment_datetime || null,
    //   walk_in_booking_type: this.customer?.walk_in_booking_type || 'rent_dress',
    //   walk_in_event_type: this.customer?.walk_in_event_type || 'wedding',
    //   walk_in_event_date: this.customer?.walk_in_event_date || null,
    //   walk_in_arrival_date: this.customer?.walk_in_arrival_date || null,
      
    //   },

      
    // };
  },
  methods: {
    rowClicked(n) {
      this.$inertia.visit(this.route('measurements.edit', n));
    },
    submit() {
      this.sending = true;
      this.$inertia.put(this.route('customers.update', this.customer.id), this.form, {
        onFinish: () => (this.sending = false),
      });
    },
    displayExtra(attr) {
      let extra = '';
      if (Array.isArray(attr)) {
        attr.map((a, i) => {
          for (let [key, value] of Object.entries(a)) {
            if (value.includes('{') && value.includes('}') && value.includes(':')) {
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
      return extra;
    },
  },
};
</script>
