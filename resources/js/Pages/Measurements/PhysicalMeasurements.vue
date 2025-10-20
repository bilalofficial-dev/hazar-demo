<template>
    <Layout>
    <div class="min-h-screen text-gray-800 font-sans">
  <div>
    <div class="flex items-center gap-3 bg-white p-4 shadow mb-8">
      <span class="text-sm md:text-base text-gray-500">
        <Link class="text-gray-600 hover:text-gray-800 inline-flex items-center" :href="route('measurements')">
        {{ $tc('Measurement', 2) }}
        </Link>
      </span>
      <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
      </svg>
      <h1 class="text-sm md:text-base text-gray-900 font-medium"> {{ $t('Create') }}</h1>
    </div>
    <div class="flex justify-between gap-4">
      <h1 class="text-4xl">Create Measurement</h1>
    </div>
        <form @submit.prevent="submit">

    <div class="bg-white grid grid-cols-2 gap-8 p-8 mt-6 mb-8 border border-[#dcdcdc]">
      <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">Size Date</label>
        <div class="relative">
          <input v-model="form.sizeDate" type="date" placeholder="Choose date"
            class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500" />
          <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
          </svg>
        </div>
      </div>
      <div>
        <label class="block text-md text-gray-900 mb-2 font-medium">Calico No</label>
        <div class="relative">
          <input v-model="form.celioNo" type="text" placeholder="Enter Here"
            class="w-full px-4 py-2.5 border border-gray-300 focus:outline-none focus:border-gray-400 text-sm text-gray-500" />
        </div>

      </div>
    </div>
    <div class="bg-white 8 p-8 mt-6 mb-8 border border-[#dcdcdc]">
      <h2 class="text-[24px] font-medium mb-6">Measurement Form</h2>
      <hr class="mb-10 border-t border-gray-300" />
      <div class="grid grid-cols-12 gap-8">
        <div class="col-span-4">
          <!-- Loop Through Accordion Items -->
          <div v-for="(item, i) in leftItems" :key="i" class="border-b border-[#dcdcdc] mb-3 rounded overflow-hidden">
            <!-- Accordion Header -->
            <button type="button"
              class="w-full flex items-center justify-between pl-0 px-4 py-3 text-[14px] bg-white hover:bg-[#fafafa] transition"
              @click="toggleSection('leftItems',i)">
              <div class="flex items-center gap-2">
                <span class="h-5 w-5 grid place-items-center">
                  <!-- Gray (empty) -->
                  <svg v-if="!hasData(item)" width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M12 21C13.1819 21 14.3522 20.7672 15.4442 20.3149C16.5361 19.8626 17.5282 19.1997 18.364 18.364C19.1997 17.5282 19.8626 16.5361 20.3149 15.4442C20.7672 14.3522 21 13.1819 21 12C21 10.8181 20.7672 9.64778 20.3149 8.55585C19.8626 7.46392 19.1997 6.47177 18.364 5.63604C17.5282 4.80031 16.5361 4.13738 15.4442 3.68508C14.3522 3.23279 13.1819 3 12 3C9.61305 3 7.32387 3.94821 5.63604 5.63604C3.94821 7.32387 3 9.61305 3 12C3 14.3869 3.94821 16.6761 5.63604 18.364C7.32387 20.0518 9.61305 21 12 21ZM11.768 15.64L16.768 9.64L15.232 8.36L10.932 13.519L8.707 11.293L7.293 12.707L10.293 15.707L11.067 16.481L11.768 15.64Z"
                      fill="#E6E6E6" />
                  </svg>

                  <!-- Green (has data) -->
                  <svg v-else width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M12 21C13.1819 21 14.3522 20.7672 15.4442 20.3149C16.5361 19.8626 17.5282 19.1997 18.364 18.364C19.1997 17.5282 19.8626 16.5361 20.3149 15.4442C20.7672 14.3522 21 13.1819 21 12C21 10.8181 20.7672 9.64778 20.3149 8.55585C19.8626 7.46392 19.1997 6.47177 18.364 5.63604C17.5282 4.80031 16.5361 4.13738 15.4442 3.68508C14.3522 3.23279 13.1819 3 12 3C9.61305 3 7.32387 3.94821 5.63604 5.63604C3.94821 7.32387 3 9.61305 3 12C3 14.3869 3.94821 16.6761 5.63604 18.364C7.32387 20.0518 9.61305 21 12 21ZM11.768 15.64L16.768 9.64L15.232 8.36L10.932 13.519L8.707 11.293L7.293 12.707L10.293 15.707L11.067 16.481L11.768 15.64Z"
                      fill="#438C07" />
                  </svg>
                </span>
                <span>{{ item.label }}</span>
              </div>
              <ChevronDown :class="[
                'h-4 w-4 transition-transform duration-300',
                item.open ? 'rotate-180' : ''
              ]" />
            </button>

            <!-- Accordion Body -->
            <div v-show="item.open" class="border-t border-[#e6e6e6] p-4 space-y-3 bg-white">
              <!-- CM / IN Inputs -->
              <div class="flex gap-2 w-full">
                <!-- CM Input -->
                <div class="flex flex-1 items-center border border-[#d9d9d9] bg-[#e6e6e6]">
                  <input v-model.number="item.cm" @input="convertToInches(i)" type="number"
                    class="flex-1 h-8 px-2 text-[13px] outline-none border-0" placeholder="Enter cm" />
                  <span class="px-2 text-[13px] border-l min-w-[35px] text-center border-[#d9d9d9]">CM</span>
                </div>

                <!-- IN Input -->
                <div class="flex flex-1 items-center border border-[#d9d9d9] bg-[#e6e6e6]">
                  <input v-model.number="item.inches" @input="convertToCm(i)" type="number"
                    class="flex-1 h-8 px-2 text-[13px] outline-none border-0" placeholder="Enter in" />
                  <span class="px-2 text-[13px] min-w-[35px] text-center border-l border-[#d9d9d9]">IN</span>
                </div>
              </div>

              <!-- File / Capture / Upload -->
              <!-- <div class="grid grid-cols-[1fr_auto_auto] gap-2">
                <label class="flex items-center border border-[#d9d9d9] h-8 px-2 text-[13px] cursor-pointer">
                  <input type="file" class="hidden" />
                  <span>Choose File</span>
                </label>

                <button type="button" class="flex items-center gap-1 text-white bg-[#444444] h-8 px-3 py-2 text-[13px]">
                  <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M3 3H5.25L6.75 1.5H11.25L12.75 3H15C15.3978 3 15.7794 3.15804 16.0607 3.43934C16.342 3.72064 16.5 4.10218 16.5 4.5V13.5C16.5 13.8978 16.342 14.2794 16.0607 14.5607C15.7794 14.842 15.3978 15 15 15H3C2.60218 15 2.22064 14.842 1.93934 14.5607C1.65804 14.2794 1.5 13.8978 1.5 13.5V4.5C1.5 4.10218 1.65804 3.72064 1.93934 3.43934C2.22064 3.15804 2.60218 3 3 3ZM9 5.25C8.00544 5.25 7.05161 5.64509 6.34835 6.34835C5.64509 7.05161 5.25 8.00544 5.25 9C5.25 9.99456 5.64509 10.9484 6.34835 11.6517C7.05161 12.3549 8.00544 12.75 9 12.75C9.99456 12.75 10.9484 12.3549 11.6517 11.6517C12.3549 10.9484 12.75 9.99456 12.75 9C12.75 8.00544 12.3549 7.05161 11.6517 6.34835C10.9484 5.64509 9.99456 5.25 9 5.25Z"
                      fill="white" />
                  </svg>
                  Capture
                </button>

                <button type="button" class="flex items-center gap-1 text-white bg-[#444444] h-8 px-3 py-2 text-[13px]">
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M2.66659 13.3327C2.29992 13.3327 1.98614 13.2022 1.72525 12.9413C1.46436 12.6805 1.3337 12.3665 1.33325 11.9993V3.99935C1.33325 3.63268 1.46392 3.3189 1.72525 3.05802C1.98659 2.79713 2.30036 2.66646 2.66659 2.66602H6.66659L7.99992 3.99935H13.3333C13.6999 3.99935 14.0139 4.13002 14.2753 4.39135C14.5366 4.65268 14.667 4.96646 14.6666 5.33268V11.9993C14.6666 12.366 14.5361 12.68 14.2753 12.9413C14.0144 13.2027 13.7004 13.3331 13.3333 13.3327H2.66659Z"
                      fill="white" />
                  </svg>
                  Upload
                </button>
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

<!-- Show preview -->
<div v-if="item.image" class="mt-2">
  <img :src="item.image" alt="preview" class="w-24 h-24 object-cover rounded-lg border" />
</div>


              <!-- Notes -->
              <textarea v-model="item.notes" rows="3"
                class="w-full border border-[#d9d9d9] p-2 text-[13px] outline-none" placeholder="Notes here"></textarea>
            </div>
          </div>
        </div>
        <div class="col-span-8">
          <div class="grid grid-cols-12 gap-8">
            <div class="col-span-12 flex justify-center">
              <!-- <img
        src="/public/images/front-back.png"
        alt="Front figure"
        class="w-full object-contain mb-4"
      /> -->
             

            </div>
            <div class="col-span-3 flex justify-center items-start">
              <!-- <img
        src="/public/images/front-back.png"
        alt="Front figure"
        class="w-full object-contain mb-4"
      /> -->
            

            </div>

            <div class="col-span-9">
              <div class="space-y-6">
                <div>
                  <h3 class="text-[18px] font-medium mb-2">Shoulder Details</h3>
                  <div class="flex items-center gap-6 text-[14px]">
                    <label class="inline-flex items-center gap-2">
                      <input type="radio" value="on" v-model="shoulderDetail" />
                      <span>On</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                      <input type="radio" value="off" v-model="shoulderDetail" />
                      <span>Off</span>
                    </label>
                    <label class="inline-flex items-center gap-2">
                      <input type="radio" value="edge" v-model="shoulderDetail" />
                      <span>Edge</span>
                    </label>
                  </div>
                </div>

                <div>
                  <h3 class="text-[18px] font-medium mb-2">Measurement Form</h3>
                  <!-- Loop Through Accordion Items -->
                  <div v-for="(item, i) in rightItems" :key="i"
                    class="border-b border-[#dcdcdc] mb-3 rounded overflow-hidden">
                    <!-- Accordion Header -->
                    <button type="button"
                      class="w-full flex items-center justify-between pl-0 px-4 py-3 text-[14px] bg-white hover:bg-[#fafafa] transition"
                      @click="toggleSection('rightItems',i)">
                      <div class="flex items-center gap-2">
                        <span class="h-5 w-5 grid place-items-center">
                          <!-- Gray (empty) -->
                          <svg v-if="!hasData(item)" width="24" height="24" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M12 21C13.1819 21 14.3522 20.7672 15.4442 20.3149C16.5361 19.8626 17.5282 19.1997 18.364 18.364C19.1997 17.5282 19.8626 16.5361 20.3149 15.4442C20.7672 14.3522 21 13.1819 21 12C21 10.8181 20.7672 9.64778 20.3149 8.55585C19.8626 7.46392 19.1997 6.47177 18.364 5.63604C17.5282 4.80031 16.5361 4.13738 15.4442 3.68508C14.3522 3.23279 13.1819 3 12 3C9.61305 3 7.32387 3.94821 5.63604 5.63604C3.94821 7.32387 3 9.61305 3 12C3 14.3869 3.94821 16.6761 5.63604 18.364C7.32387 20.0518 9.61305 21 12 21ZM11.768 15.64L16.768 9.64L15.232 8.36L10.932 13.519L8.707 11.293L7.293 12.707L10.293 15.707L11.067 16.481L11.768 15.64Z"
                              fill="#E6E6E6" />
                          </svg>

                          <!-- Green (has data) -->
                          <svg v-else width="24" height="24" viewBox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd"
                              d="M12 21C13.1819 21 14.3522 20.7672 15.4442 20.3149C16.5361 19.8626 17.5282 19.1997 18.364 18.364C19.1997 17.5282 19.8626 16.5361 20.3149 15.4442C20.7672 14.3522 21 13.1819 21 12C21 10.8181 20.7672 9.64778 20.3149 8.55585C19.8626 7.46392 19.1997 6.47177 18.364 5.63604C17.5282 4.80031 16.5361 4.13738 15.4442 3.68508C14.3522 3.23279 13.1819 3 12 3C9.61305 3 7.32387 3.94821 5.63604 5.63604C3.94821 7.32387 3 9.61305 3 12C3 14.3869 3.94821 16.6761 5.63604 18.364C7.32387 20.0518 9.61305 21 12 21ZM11.768 15.64L16.768 9.64L15.232 8.36L10.932 13.519L8.707 11.293L7.293 12.707L10.293 15.707L11.067 16.481L11.768 15.64Z"
                              fill="#438C07" />
                          </svg>
                        </span>
                        <span>{{ item.label }}</span>
                      </div>
                      <ChevronDown :class="[
                        'h-4 w-4 transition-transform duration-300',
                        item.open ? 'rotate-180' : ''
                      ]" />
                    </button>

                    <!-- Accordion Body -->
                    <div v-show="item.open" class="border-t border-[#e6e6e6] p-4 space-y-3 bg-white">
                      <!-- CM / IN Inputs -->
                      <div class="flex gap-2 w-full">
                        <!-- CM Input -->
                        <div class="flex flex-1 items-center border border-[#d9d9d9] bg-[#e6e6e6]">
                          <input v-model.number="item.cm" @input="convertToInches(i)" type="number"
                            class="flex-1 h-8 px-2 text-[13px] outline-none border-0" placeholder="Enter cm" />
                          <span class="px-2 text-[13px] border-l min-w-[35px] text-center border-[#d9d9d9]">CM</span>
                        </div>

                        <!-- IN Input -->
                        <div class="flex flex-1 items-center border border-[#d9d9d9] bg-[#e6e6e6]">
                          <input v-model.number="item.inches" @input="convertToCm(i)" type="number"
                            class="flex-1 h-8 px-2 text-[13px] outline-none border-0" placeholder="Enter in" />
                          <span class="px-2 text-[13px] min-w-[35px] text-center border-l border-[#d9d9d9]">IN</span>
                        </div>
                      </div>

                      <!-- File / Capture / Upload -->
                      <!-- <div class="grid grid-cols-[1fr_auto_auto] gap-2">
                        <label class="flex items-center border border-[#d9d9d9] h-8 px-2 text-[13px] cursor-pointer">
                          <input type="file" class="hidden" />
                          <span>Choose File</span>
                        </label>

                        <button type="button" class="flex items-center gap-1 text-white bg-[#444444] h-8 px-3 py-2 text-[13px]">
                          <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                              d="M3 3H5.25L6.75 1.5H11.25L12.75 3H15C15.3978 3 15.7794 3.15804 16.0607 3.43934C16.342 3.72064 16.5 4.10218 16.5 4.5V13.5C16.5 13.8978 16.342 14.2794 16.0607 14.5607C15.7794 14.842 15.3978 15 15 15H3C2.60218 15 2.22064 14.842 1.93934 14.5607C1.65804 14.2794 1.5 13.8978 1.5 13.5V4.5C1.5 4.10218 1.65804 3.72064 1.93934 3.43934C2.22064 3.15804 2.60218 3 3 3ZM9 5.25C8.00544 5.25 7.05161 5.64509 6.34835 6.34835C5.64509 7.05161 5.25 8.00544 5.25 9C5.25 9.99456 5.64509 10.9484 6.34835 11.6517C7.05161 12.3549 8.00544 12.75 9 12.75C9.99456 12.75 10.9484 12.3549 11.6517 11.6517C12.3549 10.9484 12.75 9.99456 12.75 9C12.75 8.00544 12.3549 7.05161 11.6517 6.34835C10.9484 5.64509 9.99456 5.25 9 5.25Z"
                              fill="white" />
                          </svg>
                          Capture
                        </button>

                        <button type="button" class="flex items-center gap-1 text-white bg-[#444444] h-8 px-3 py-2 text-[13px]">
                          <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                              d="M2.66659 13.3327C2.29992 13.3327 1.98614 13.2022 1.72525 12.9413C1.46436 12.6805 1.3337 12.3665 1.33325 11.9993V3.99935C1.33325 3.63268 1.46392 3.3189 1.72525 3.05802C1.98659 2.79713 2.30036 2.66646 2.66659 2.66602H6.66659L7.99992 3.99935H13.3333C13.6999 3.99935 14.0139 4.13002 14.2753 4.39135C14.5366 4.65268 14.667 4.96646 14.6666 5.33268V11.9993C14.6666 12.366 14.5361 12.68 14.2753 12.9413C14.0144 13.2027 13.7004 13.3331 13.3333 13.3327H2.66659Z"
                              fill="white" />
                          </svg>
                          Upload
                          
                        </button>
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

<!-- Show preview -->
<div v-if="item.image" class="mt-2">
  <img :src="item.image" alt="preview" class="w-24 h-24 object-cover rounded-lg border" />
</div>


                      <!-- Notes -->
                      <textarea v-model="item.notes" rows="3"
                        class="w-full border border-[#d9d9d9] p-2 text-[13px] outline-none"
                        placeholder="Notes here"></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="bg-white 8 p-8 mt-6 mb-8 border border-[#dcdcdc]">
      <h2 class="text-[24px] font-medium mb-6">Additional Notes</h2>
      <hr class="mb-10 border-t border-gray-300" />
      <div class="grid grid-cols-12 gap-8">
        <div class="col-span-4">
          <label class="block text-md text-gray-900 mb-2 font-medium">Date Received</label>
            <div class="relative">
              <input class="flex-1 outline-none" placeholder="Enter here" type="date" />
              <svg class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none bg-white" width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.99992 2.16602V5.49935M13.6666 2.16602V5.49935M2.83325 8.83268H17.8333M6.99992 12.166H7.00825M10.3333 12.166H10.3416M13.6666 12.166H13.6749M6.99992 15.4993H7.00825M10.3333 15.4993H10.3416M13.6666 15.4993H13.6749M4.49992 3.83268H16.1666C17.0871 3.83268 17.8333 4.57887 17.8333 5.49935V17.166C17.8333 18.0865 17.0871 18.8327 16.1666 18.8327H4.49992C3.57944 18.8327 2.83325 18.0865 2.83325 17.166V5.49935C2.83325 4.57887 3.57944 3.83268 4.49992 3.83268Z" stroke="#444444" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
          </div>
        </div>
        <div class="col-span-4">
          <label class="block text-md text-gray-900 mb-2 font-medium">Date Started</label>
          <div class="relative">
              <input class="flex-1 outline-none" placeholder="Enter here" type="date" />
              <svg class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none bg-white" width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.99992 2.16602V5.49935M13.6666 2.16602V5.49935M2.83325 8.83268H17.8333M6.99992 12.166H7.00825M10.3333 12.166H10.3416M13.6666 12.166H13.6749M6.99992 15.4993H7.00825M10.3333 15.4993H10.3416M13.6666 15.4993H13.6749M4.49992 3.83268H16.1666C17.0871 3.83268 17.8333 4.57887 17.8333 5.49935V17.166C17.8333 18.0865 17.0871 18.8327 16.1666 18.8327H4.49992C3.57944 18.8327 2.83325 18.0865 2.83325 17.166V5.49935C2.83325 4.57887 3.57944 3.83268 4.49992 3.83268Z" stroke="#444444" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
          </div>
        </div>
        <div class="col-span-4">
          <label class="block text-md text-gray-900 mb-2 font-medium">Date Finished</label>
          <div class="relative">
              <input v-model="form.dateFinished" class="flex-1 outline-none" placeholder="Enter here" type="date" />
              <svg class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none bg-white" width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.99992 2.16602V5.49935M13.6666 2.16602V5.49935M2.83325 8.83268H17.8333M6.99992 12.166H7.00825M10.3333 12.166H10.3416M13.6666 12.166H13.6749M6.99992 15.4993H7.00825M10.3333 15.4993H10.3416M13.6666 15.4993H13.6749M4.49992 3.83268H16.1666C17.0871 3.83268 17.8333 4.57887 17.8333 5.49935V17.166C17.8333 18.0865 17.0871 18.8327 16.1666 18.8327H4.49992C3.57944 18.8327 2.83325 18.0865 2.83325 17.166V5.49935C2.83325 4.57887 3.57944 3.83268 4.49992 3.83268Z" stroke="#444444" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
          </div>
        </div>

        <div class="col-span-6">
          <label class="block text-md text-gray-900 mb-2 font-medium">Tailor</label>
          <input v-model="form.tailor" class="w-full border border-[#d9d9d9] h-9 px-3 text-[13px] outline-none" placeholder="Enter here" />
        </div>
        <div class="col-span-6">
          <label class="block text-md text-gray-900 mb-2 font-medium">Customer Service</label>
          <input v-model="form.customerService" class="w-full border border-[#d9d9d9] h-9 px-3 text-[13px] outline-none" placeholder="Enter here" />
        </div>

        <div class="col-span-6">
          <label class="block text-md text-gray-900 mb-2 font-medium">Designer</label>
          <input  v-model="form.designer" class="w-full border border-[#d9d9d9] h-9 px-3 text-[13px] outline-none" placeholder="Enter here" />
        </div>
        <div class="col-span-6">
          <label class="block text-md text-gray-900 mb-2 font-medium">Additional Notes</label>
          <textarea     v-model="form.additionalNotes"
 rows="3" class="w-full border border-[#d9d9d9] p-2 text-[13px] outline-none"></textarea>
        </div>

        <div class="col-span-6">
          <label class="block text-md text-gray-900 mb-2 font-medium">Client Signature</label>
                <SignaturePad v-model="form.clientSignature"
                      @signature-updated="(sig) => form.clientSignature = sig" class="block border border-gray-300 w-full h-48 bg-white" />
                    <div v-if="$page.props.errors?.clientSignature" class="form-error mt-2">
                      {{ $page.props.errors?.clientSignature }}
                    </div>
           
        </div>
        <div class="col-span-6">
          <label class="block text-md text-gray-900 mb-2 font-medium">Sales Signature</label>
            <SignaturePad v-model="form.salesSignature"
                  @signature-updated="(sig) => form.salesSignature = sig" class="block border border-gray-300 h-48 bg-white" />
                <div v-if="$page.props.errors?.salesSignature" class="form-error mt-2">
                  {{ $page.props.errors?.salesSignature }}
                </div>
        </div>
      </div>
    </div>
    
      <div class="flex justify-end bg-[#f3f4f6] mt-6">
        <button  type="submit" class="px-5 py-2.5 text-[13px] bg-[#3b3b3b] hover:bg-black text-white border border-[#1a1a1a]">
          Save Measurement
        </button>
      </div>
      
    </form>

    <!-- <div class="bg-white rounded shadow overflow-hidden max-w-3xl">
      <m-form :modal="false" :iservices="iservices" :icustomers="icustomers" />
    </div> -->
  </div>
  </div>
  </Layout>
  <!-- 📸 Camera Modal -->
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
import MForm from '@/Pages/Measurements/Form.vue'
import SignaturePad from '@/Shared/SignaturePad.vue';
import { Calendar, ChevronDown, CheckCircle2, Image as ImageIcon, Upload } from 'lucide-vue-next'

export default {
  layout: Layout,
  components: { MForm, Calendar, ChevronDown, CheckCircle2, ImageIcon, Upload,SignaturePad },
 props: {
        id: Number, // This will now receive the ID from Inertia
        measurement: Object, // The full measurement object
        existingData: Object, // Existing measurement data if any
        iservices: Array,
        icustomers: Array,
    },
      data() {
    return {
      sending: false,
    showCameraModal: false,
    activeItem: null, // the item currently being captured
    stream: null,

      form: {
        sizeDate: '',
        celioNo: '',
         dateReceived: '',
        dateStarted: '',
        dateFinished: '',
        tailor: '',
        customerService: '',
        designer: '',
        additionalNotes: '',
        clientSignature: '',
        salesSignature: '',
      },
                  errors: {},

      shoulder: {
        cm: '',
        in: '',
      },
      sections: { shoulderOpen: true },
    leftItems: [
      { label: 'Shoulder', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Off Shoulder', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Neck', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Front Chest', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Shoulder To Waist', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Back Chest', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Back Figure', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Bust', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Chest', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Empire', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Bust Point', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Bust Distance', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Waist', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Hips 1', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Hips 2', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Sleeve Length', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Armhole', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Bicep', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Elbow', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Wrist', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Full Length', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Skirt Length', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Train Length', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Over Skirt Train Length', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Knee Circumference (Mermaid)', open: false, cm: null, inches: null, notes: '', image: null },
    ],

    rightItems: [
      { label: 'Bra Details', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Corset Details', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Veil Details', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Lining Details', open: false, cm: null, inches: null, notes: '', image: null },
      { label: 'Petticoat Details', open: false, cm: null, inches: null, notes: '', image: null },
    ],

      shoulderDetail: 'on',
      figures: {
        front: 'https://hebbkx1anhila5yf.public.blob.vercel-storage.com/image-Xgzbsc8ZbVOs44uwn2XEkBi8P1snc6.png',
        back: 'https://hebbkx1anhila5yf.public.blob.vercel-storage.com/image-Xgzbsc8ZbVOs44uwn2XEkBi8P1snc6.png',
        side: 'https://hebbkx1anhila5yf.public.blob.vercel-storage.com/image-Xgzbsc8ZbVOs44uwn2XEkBi8P1snc6.png',
      },
      modal: { open: false, src: '' },
    }
  },

    computed: {
      measurementId() {
            // Now we can get the ID directly from props
            return this.id;
        }
  },
  // mounted() {
  //   // If you need to load existing measurement data
  //   this.loadExistingData();
  // },
  methods: {
      saveClientSignature() {
    const canvas = this.$refs.clientCanvas;
    this.form.clientSignature = canvas.toDataURL('image/png');
  },
  saveSalesSignature() {
    const canvas = this.$refs.salesCanvas;
    this.form.salesSignature = canvas.toDataURL('image/png');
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
     submit() {
      this.sending = true;
      
      // Prepare the complete form data
      const formData = {
        ...this.form,
        shoulderDetail: this.shoulderDetail,
        leftItems: this.leftItems,
        rightItems: this.rightItems,
      };

      // Use the measurement ID if available
      const measurementId = this.measurement?.id;
       console.log('Submitting with measurement ID:', this.measurementId); // Debug log

            if (this.measurementId) {
                this.$inertia.post(this.route('measurements.save-physical', this.measurementId), formData, {
                    onError: (errors) => {
                        this.errors = errors;
                        this.sending = false;
                    },
                    onSuccess: () => {
                        this.sending = false;
                        // Optional: Show success message
                    },
                    onFinish: () => {
                        this.sending = false;
                    }
                });
            }else {
        // Handle case where no measurement ID is available
        this.sending = false;
        alert('Please create a measurement first before saving physical data');
      }
    },
    toggleLeft(i) {
      this.leftItems[i].open = !this.leftItems[i].open
    },
    openModal(src) {
      this.modal.open = true
      this.modal.src = src
    },
    closeModal() {
      this.modal.open = false
      this.modal.src = ''
    },
    // toggleSection(i) {
    //   this.leftItems[i].open = !this.leftItems[i].open
    // },
    toggleSection(itemsType,i) {
      if(itemsType === 'leftItems'){
        this.leftItems[i].open = !this.leftItems[i].open;
      }
      else{
      this.rightItems[i].open = !this.rightItems[i].open;
      }
    },
    hasData(item) {
      return (
        (item.cm && item.cm > 0) ||
        (item.inches && item.inches > 0) ||
        (item.notes && item.notes.trim() !== '')
      )
    },

    convertToInches(i) {
      const item = this.leftItems[i]
      if (item && item.cm) item.inches = +(item.cm / 2.54).toFixed(2)
    },

    convertToCm(i) {
      const item = this.leftItems[i]
      if (item && item.inches) item.cm = +(item.inches * 2.54).toFixed(2)
    }
  },
}
</script>
