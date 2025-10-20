<template>
  <div class="w-full ltr:text-left rtl:text-right">
    <div :class="modal ? 'np flex flex-col justify-between items-center px-6 py-4 mb-4 bg-gray-100 border-b rounded-t-md' : ''">
      <div v-if="modal" class="w-full flex items-start justify-between border-b">
        <p class="font-bold flex-1 mb-4">{{ $t('add_x', { x: $tc('Customer') }) }}</p>
        <div class="flex items-center">
          <a class="modal-close cursor-pointer z-50" @click="$emit('close')">
            <svg class="fill-current text-black" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 18 18">
              <path
                d="M14.53 4.53l-1.06-1.06L9 7.94 4.53 3.47 3.47 4.53 7.94 9l-4.47 4.47 1.06 1.06L9 10.06l4.47 4.47 1.06-1.06L10.06 9z"
              ></path>
            </svg>
          </a>
        </div>
      </div>

      <div :class="modal ? 'print bg-white -mx-6 -mb-8 rounded-md' : ''">
        <form @submit.prevent="submit" autocomplete="off">
          <div class="p-8 ltr:-mr-6 rtl:-ml-6 ltr:ml-0 rtl:mr-0 -mb-8 flex flex-wrap">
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
            
            <!-- Customer Type Selection -->
            <div class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2">
              <label class="form-label">{{ $t('Customer Type') }}</label>
              <select-input v-model="form.customer_type" class="w-full" :errors="$page.props.errors?.customer_type || errors?.customer_type">
                <option value="regular">{{ $t('Regular Customer') }}</option>
                <option value="on_call">{{ $t('On-Call Appointment') }}</option>
                <option value="walk_in">{{ $t('Walk-in Customer') }}</option>
              </select-input>
            </div>

            <!-- WhatsApp Number (Common to both types) -->
            <text-input
              :label="$t('WhatsApp Number')"
              v-model="form.whatsapp_number"
              :errors="$page.props.errors?.whatsapp_number || errors?.whatsapp_number"
              class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2"
            />

            <!-- On-Call Appointment Fields -->
            <div v-if="form.customer_type === 'on_call'" class="w-full border-t pt-4 mt-4">
              <h3 class="text-lg font-semibold mb-4">{{ $t('On-Call Appointment Details') }}</h3>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="ltr:pr-6 rtl:pl-6 pb-4">
                  <label class="form-label">{{ $t('Booking Type') }}</label>
                  <select-input v-model="form.on_call_booking_type" class="w-full" 
                    :errors="$page.props.errors?.on_call_booking_type || errors?.on_call_booking_type">
                    <option value="dress">{{ $t('Dress') }}</option>
                    <option value="service">{{ $t('Service') }}</option>
                  </select-input>
                </div>

                <div class="ltr:pr-6 rtl:pl-6 pb-4">
                  <label class="form-label">{{ $t('Event Type') }}</label>
                  <select-input v-model="form.on_call_event_type" class="w-full" 
                    :errors="$page.props.errors?.on_call_event_type || errors?.on_call_event_type">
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
                  class="ltr:pr-6 rtl:pl-6 pb-4"
                />

                <text-input
                  type="datetime-local"
                  :label="$t('Appointment Date & Time')"
                  v-model="form.on_call_appointment_datetime"
                  :errors="$page.props.errors?.on_call_appointment_datetime || errors?.on_call_appointment_datetime"
                  class="ltr:pr-6 rtl:pl-6 pb-4"
                />
              </div>
            </div>

            <!-- Walk-in Customer Fields -->
            <div v-if="form.customer_type === 'walk_in'" class="w-full border-t pt-4 mt-4">
              <h3 class="text-lg font-semibold mb-4">{{ $t('Walk-in Customer Details') }}</h3>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="ltr:pr-6 rtl:pl-6 pb-4">
                  <label class="form-label">{{ $t('Booking Type') }}</label>
                  <select-input v-model="form.walk_in_booking_type" class="w-full" 
                    :errors="$page.props.errors?.walk_in_booking_type || errors?.walk_in_booking_type">
                    <option value="rent_dress">{{ $t('Rent Dress') }}</option>
                    <option value="sale_dress">{{ $t('Sale Dress') }}</option>
                    <option value="service">{{ $t('Service') }}</option>
                  </select-input>
                </div>

                <div class="ltr:pr-6 rtl:pl-6 pb-4">
                  <label class="form-label">{{ $t('Event Type') }}</label>
                  <select-input v-model="form.walk_in_event_type" class="w-full" 
                    :errors="$page.props.errors?.walk_in_event_type || errors?.walk_in_event_type">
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
                  class="ltr:pr-6 rtl:pl-6 pb-4"
                />

                <text-input
                  type="date"
                  :label="$t('Date of Arrival')"
                  v-model="form.walk_in_arrival_date"
                  :errors="$page.props.errors?.walk_in_arrival_date || errors?.walk_in_arrival_date"
                  class="ltr:pr-6 rtl:pl-6 pb-4"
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
          </div>
          <div class="px-8 pb-8 ltr:-mr-6 rtl:-ml-6 ltr:ml-0 rtl:mr-0 -mb-8 flex flex-wrap">
            <text-input
              :label="$t('Description')"
              v-model="form.description"
              :errors="$page.props.errors?.description || errors?.description"
              class="ltr:pr-6 rtl:pl-6 pb-8 w-full"
            />
          </div>
          <div :class="modal ? 'rounded-b-md' : ''" class="px-8 py-4 bg-gray-100 border-t border-gray-200 flex justify-end items-center">
            <loading-button :loading="sending" class="btn-gray" type="submit">{{ $t('create_x', { x: $tc('Customer') }) }}</loading-button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import TextInput from '@/Shared/TextInput.vue';
import SelectInput from '@/Shared/SelectInput.vue';
import LoadingButton from '@/Shared/LoadingButton.vue';

export default {
  remember: 'form',
  props: ['modal', 'action'],
  components: { LoadingButton, TextInput, SelectInput },
  metaInfo() {
    return { title: this.$t('create_x', { x: this.$tc('Customer') }) };
  },
  data() {
    return {
      sending: false,
      form: {
        name: null,
        email: null,
        phone: null,
        whatsapp_number: null,
        customer_type: 'regular',
        address: null,
        description: null,
        opening_balance: null,
        
        // On-Call Appointment fields
        on_call_booking_type: 'dress',
        on_call_event_type: 'wedding',
        on_call_event_date: null,
        on_call_appointment_datetime: null,
        
        // Walk-in Customer fields
        walk_in_booking_type: 'rent_dress',
        walk_in_event_type: 'wedding',
        walk_in_event_date: null,
        walk_in_arrival_date: null,
      },
      errors: {},
    };
  },
  methods: {
    submit() {
      this.sending = true;

      if (this.modal) {
        let data = { ...this.form };
        data.ajax = true;
        this.$axios
          .post(this.route('customers.store'), data)
          .then(res => {
            this.sending = false;
            this.action(res.data);
            this.errors = {};
            this.$emit('close');
          })
          .catch(err => {
            this.sending = false;
            if (err.response.data.errors) {
              this.errors = err.response.data.errors;
            }
          });
      } else {
        this.$inertia.post(this.route('customers.store'), this.form, {
          onFinish: () => (this.sending = false),
        });
      }
    },
  },
};
</script>