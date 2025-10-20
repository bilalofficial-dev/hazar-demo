<!-- <template>
  <div class="bg-white rounded-lg shadow-lg overflow-hidden">
    <div class="px-6 py-4 bg-gray-100 border-b">
      <h3 class="text-lg font-medium">{{ $t('Create New Dress') }}</h3>
    </div>
    
    <div class="p-6">
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <text-input v-model="form.code" :label="$t('Dress Code')" required />
        <text-input v-model="form.name" :label="$t('Dress Name')" />
        <text-input v-model="form.color" :label="$t('Color')" />
        <text-input v-model="form.fabric" :label="$t('Fabric')" />
        <text-input v-model="form.style" :label="$t('Style')" class="md:col-span-2" />
        <text-input v-model="form.description" :label="$t('Description')" class="md:col-span-2" />
      </div>
    </div>
      
    <div class="px-6 py-4 bg-gray-100 border-t flex justify-end">
      <button @click="$emit('close')" class="btn-gray mr-2">
        {{ $t('Cancel') }}
      </button>
      <loading-button :loading="sending" @click="submit" class="btn-gray">
        {{ $t('Save Dress') }}
      </loading-button>
    </div>
  </div>
</template> -->


<template>
  <div class="w-full ltr:text-left rtl:text-right">
    <div :class="modal ? 'np flex flex-col justify-between items-center px-6 py-4 mb-4 bg-gray-100 border-b rounded-t-md' : ''">
      <div v-if="modal" class="w-full flex items-start justify-between border-b">
        <p class="font-bold flex-1 mb-4">{{ $t('add_x', { x: $tc('dress') }) }}</p>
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
            
            <!-- Dress Image Upload -->
            <div class="ltr:pr-6 rtl:pl-6 pb-8 w-full">
              <label class="form-label block mb-2">{{ $t('Dress Image') }}</label>
              <div class="flex items-start space-x-6">
                <!-- Image Preview -->
                <div class="flex-shrink-0">
                  <div class="relative">
                    <div v-if="form.image_preview" class="w-32 h-32 border-2 border-gray-300 rounded-lg overflow-hidden">
                      <img :src="form.image_preview" class="w-full h-full object-cover" />
                    </div>
                    <div v-else class="w-32 h-32 bg-gray-200 rounded-lg flex items-center justify-center border-2 border-dashed border-gray-300">
                      <span class="text-gray-400 text-sm">{{ $t('No image') }}</span>
                    </div>
                    <button 
                      v-if="form.image_preview" 
                      type="button" 
                      @click="removeImage"
                      class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600"
                    >
                      ×
                    </button>
                  </div>
                </div>
                
                <!-- Upload Controls -->
                <div class="flex-1">
                  <div class="mb-3">
                    <input 
                      type="file" 
                      ref="fileInput"
                      @change="handleImageUpload"
                      accept="image/*"
                      class="hidden"
                    />
                    <button 
                      type="button" 
                      @click="openFilePicker"
                      class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm"
                    >
                      {{ $t('Choose Image') }}
                    </button>
                    <button 
                      v-if="form.image_preview"
                      type="button" 
                      @click="openFilePicker"
                      class="ml-2 bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded text-sm"
                    >
                      {{ $t('Change Image') }}
                    </button>
                  </div>
                  <p class="text-xs text-gray-500">
                    {{ $t('Supported formats: JPEG, PNG, JPG, GIF. Max size: 2MB') }}
                  </p>
                  <div v-if="errors?.image" class="form-error mt-2">{{ errors.image }}</div>
                </div>
              </div>
            </div>

            <text-input
              :label="$t('Dress Code')"
              v-model="form.code"
              :errors="$page.props.errors?.code || errors?.code"
              class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2"
            />
            <text-input
              :label="$t('Dress Name')"
              v-model="form.name"
              :errors="$page.props.errors?.name || errors?.name"
              class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2"
            />
            <text-input
              :label="$t('Color')"
              v-model="form.color"
              :errors="$page.props.errors?.color || errors?.color"
              class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2"
            />
            
            <text-input
              :label="$t('Fabric')"
              v-model="form.fabric"
              :errors="$page.props.errors?.fabric || errors?.fabric"
              class="ltr:pr-6 rtl:pl-6 pb-8 w-full lg:w-1/2"
            />

            <!-- Common Fields -->
            <text-input
              :label="$t('Style')"
              v-model="form.style"
              :errors="$page.props.errors?.style || errors?.style"
              class="ltr:pr-6 rtl:pl-6 pb-8 w-full"
            />
            
            <text-input
              v-model="form.description"
              :label="$t('Description')"
              :errors="$page.props.errors?.description || errors?.description"
              class="ltr:pr-6 rtl:pl-6 pb-8 w-full"
            />
          </div>
          
          <div :class="modal ? 'rounded-b-md' : ''" class="px-8 py-4 bg-gray-100 border-t border-gray-200 flex justify-end items-center">
            <loading-button :loading="sending" class="btn-gray" type="submit">{{ $t('Save Dress') }}</loading-button>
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
  components: { LoadingButton, TextInput, SelectInput },

  props: {
    modal: Boolean,
    customerId: Number,
    action: {
      type: Function,
      default: null
    }
  },
  
  data() {
    return {
      sending: false,
      errors: {},
      form: {
        code: '',
        name: '',
        description: '',
        color: '',
        fabric: '',
        style: '',
        customer_id: this.customerId,
        image: null,
        image_preview: null
      }
    }
  },

  watch: {
    customerId: {
      handler(newCustomerId) {
        this.form.customer_id = newCustomerId;
      },
      immediate: true
    }
  },

  methods: {
    openFilePicker() {
      this.$refs.fileInput.click();
    },

    handleImageUpload(event) {
      const file = event.target.files[0];
      if (!file) return;

      // Validate file type
      if (!file.type.match('image.*')) {
        this.errors.image = this.$t('Please select a valid image file (JPEG, PNG, JPG, GIF)');
        return;
      }

      // Validate file size (2MB max)
      if (file.size > 2 * 1024 * 1024) {
        this.errors.image = this.$t('Image size should be less than 2MB');
        return;
      }

      // Create preview
      const reader = new FileReader();
      reader.onload = (e) => {
        this.form.image_preview = e.target.result;
      };
      reader.readAsDataURL(file);

      // Set the file for upload
      this.form.image = file;
      this.errors.image = null;
    },

    removeImage() {
      this.form.image = null;
      this.form.image_preview = null;
      this.$refs.fileInput.value = '';
    },

    submit() {
      this.sending = true;
      this.errors = {};

      if (this.modal) {
        // Modal mode - use axios for AJAX submission
        const formData = new FormData();
        
        // Append all form fields
        Object.keys(this.form).forEach(key => {
          if (key !== 'image_preview' && this.form[key] !== null && this.form[key] !== undefined) {
            formData.append(key, this.form[key]);
          }
        });

        // Add ajax flag
        formData.append('ajax', true);

        this.$axios.post(this.route('dresses.store'), formData, {
          headers: {
            'Content-Type': 'multipart/form-data'
          }
        })
        .then(res => {
          this.sending = false;
          if (this.action) {
            this.action(res.data);
          }
          this.errors = {};
          this.$emit('close');
        })
        .catch(err => {
          this.sending = false;
          if (err.response?.data?.errors) {
            this.errors = err.response.data.errors;
          } else {
            this.errors = { general: ['An error occurred while saving the dress'] };
          }
        });
      } else {
        // Non-modal mode - use Inertia
        const formData = new FormData();
        
        // Append all form fields
        Object.keys(this.form).forEach(key => {
          if (key !== 'image_preview' && this.form[key] !== null && this.form[key] !== undefined) {
            formData.append(key, this.form[key]);
          }
        });

        this.$inertia.post(this.route('dresses.store'), formData, {
          onSuccess: () => {
            this.$emit('created');
            this.$emit('close');
          },
          onError: (errors) => {
            this.errors = errors;
          },
          onFinish: () => {
            this.sending = false;
          }
        });
      }
    },
  }
}
</script>