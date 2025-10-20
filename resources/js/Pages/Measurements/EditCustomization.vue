<template>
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
<h1 class="text-4xl">Edit Measurement Customization</h1>
      </div>
      <!-- Accordion Wrapper -->
    <div class="space-y-6">

      <!-- Accessories -->
      <section class="bg-white border rounded">
        <header
          class="flex items-center justify-between px-5 py-4 cursor-pointer"
          @click="toggle('accessories')"
        >
          <div class="flex items-center space-x-3">
            <button
              class="w-5 h-5 rounded-full border flex items-center justify-center text-sm"
              :class="sections.accessories ? 'bg-black text-white' : 'bg-white text-transparent'"
              aria-hidden="true"
            >
              •
            </button>
            <h2 class="text-lg font-medium">Accessories</h2>
          </div>
          <div class="text-gray-500">
            <svg v-if="sections.accessories" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </header>

        <div v-show="sections.accessories" class="px-6 pb-6">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
            <div class="space-y-3">
              <label class="flex items-center space-x-2">
                <input type="checkbox" v-model="form.accessories.crown" class="form-check" />
                <span class="text-sm">Crown</span>
              </label>
              <label class="flex items-center space-x-2">
                <input type="checkbox" v-model="form.accessories.headpiece" class="form-check" />
                <span class="text-sm">Headpiece / Custom Headpiece</span>
              </label>
              <label class="flex items-center space-x-2">
                <input type="checkbox" v-model="form.accessories.shoes" class="form-check" />
                <span class="text-sm">Shoes</span>
              </label>
              <label class="flex items-center space-x-2">
                <input type="checkbox" v-model="form.accessories.otherAccessories" class="form-check" />
                <span class="text-sm">Other Accessories</span>
              </label>
            </div>

            <div class="md:col-span-2">
              <label class="block text-sm font-medium text-gray-700 mb-2">Other Remarks</label>
              <textarea
                v-model="form.accessories.otherRemarks"
                rows="3"
                class="w-full border rounded p-3 text-sm placeholder-gray-400 resize-none focus:outline-none focus:ring"
                placeholder="Enter remarks"
              ></textarea>
            </div>
          </div>
        </div>
      </section>

      <!-- Bodice (Neckline / Top) -->
      <section class="bg-white border rounded">
        <header
          class="flex items-center justify-between px-5 py-4 cursor-pointer"
          @click="toggle('bodice')"
        >
          <div class="flex items-center space-x-3">
            <button
              class="w-5 h-5 rounded-full border flex items-center justify-center text-sm"
              :class="sections.bodice ? 'bg-black text-white' : 'bg-white text-transparent'"
              aria-hidden="true"
            >
              •
            </button>
            <h2 class="text-lg font-medium">Bodice (Neckline / Top)</h2>
          </div>
          <div class="text-gray-500">
            <svg v-if="sections.bodice" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </header>

        <div v-show="sections.bodice" class="px-6 pb-6 space-y-4">
          <div class="flex items-start justify-between">
            <div class="flex space-x-4">
              <label class="flex items-center space-x-2">
                <input type="checkbox" v-model="form.bodice.noChange" />
                <span class="text-sm">No Change</span>
              </label>
              <label class="flex items-center space-x-2">
                <input type="checkbox" v-model="form.bodice.followOriginalMock" />
                <span class="text-sm">Follow Original Mock</span>
              </label>
              <label class="flex items-center space-x-2">
                <input type="checkbox" v-model="form.bodice.newTop" />
                <span class="text-sm">New Top</span>
              </label>
            </div>

            <div class="w-1/2 md:w-1/3">
              <label class="block text-sm font-medium text-gray-700 mb-1">Other Remarks</label>
              <input
                v-model="form.bodice.otherRemarks"
                type="text"
                class="w-full border rounded p-2 text-sm focus:outline-none"
                placeholder="Enter remarks"
              />
            </div>
          </div>

          <!-- Front Top -->
          <div class="bg-gray-50 border rounded p-4 space-y-3">
            <h3 class="font-medium">Front Top</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
              <div>
                <label class="block text-xs text-gray-600 mb-1">Neckline</label>
                <input v-model="form.bodice.front.topNeckline" type="text"
                       class="w-full border rounded p-2 text-sm" placeholder="Enter here" />
              </div>
              <div>
                <label class="block text-xs text-gray-600 mb-1">Embroidery</label>
                <select v-model="form.bodice.front.embroidery" class="w-full border rounded p-2 text-sm">
                  <option value="">Select</option>
                  <option>No Embroidery</option>
                  <option>Light</option>
                  <option>Heavy</option>
                </select>
              </div>
              <div>
                <label class="block text-xs text-gray-600 mb-1">Other Remarks</label>
                <input v-model="form.bodice.front.otherRemarks" type="text"
                       class="w-full border rounded p-2 text-sm" placeholder="Enter here" />
              </div>
            </div>
          </div>

          <!-- Back Top -->
          <div class="bg-gray-50 border rounded p-4 space-y-3">
            <h3 class="font-medium">Back Top</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
              <div>
                <label class="block text-xs text-gray-600 mb-1">Backline</label>
                <input v-model="form.bodice.back.backline" type="text"
                       class="w-full border rounded p-2 text-sm" placeholder="Enter here" />
              </div>
              <div>
                <label class="block text-xs text-gray-600 mb-1">Back Tulle</label>
                <input v-model="form.bodice.back.backTulle" type="text"
                       class="w-full border rounded p-2 text-sm" placeholder="Enter here" />
              </div>
              <div>
                <label class="block text-xs text-gray-600 mb-1">Other Remarks</label>
                <input v-model="form.bodice.back.otherRemarks" type="text"
                       class="w-full border rounded p-2 text-sm" placeholder="Enter here" />
              </div>
            </div>
          </div>

          <!-- Embroidery -->
          <div class="bg-gray-50 border rounded p-4 space-y-2">
            <h3 class="font-medium">Embroidery</h3>
            <div class="flex items-center space-x-4">
              <label class="flex items-center space-x-2">
                <input type="checkbox" v-model="form.bodice.embroidery.noChange" />
                <span class="text-sm">No Change</span>
              </label>
              <label class="flex items-center space-x-2">
                <input type="checkbox" v-model="form.bodice.embroidery.withChange" />
                <span class="text-sm">With Changes</span>
              </label>
              <input v-model="form.bodice.embroidery.otherNotes" type="text"
                     class="ml-auto w-1/2 border rounded p-2 text-sm" placeholder="Other remarks" />
            </div>
          </div>
        </div>
      </section>

      <!-- Illusion Neckline -->
      <section class="bg-white border rounded">
        <header
          class="flex items-center justify-between px-5 py-4 cursor-pointer"
          @click="toggle('illusion')"
        >
          <div class="flex items-center space-x-3">
            <button
              class="w-5 h-5 rounded-full border flex items-center justify-center text-sm"
              :class="sections.illusion ? 'bg-black text-white' : 'bg-white text-transparent'"
              aria-hidden="true"
            >
              •
            </button>
            <h2 class="text-lg font-medium">Illusion Neckline</h2>
          </div>
          <div class="text-gray-500">
            <svg v-if="sections.illusion" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </header>

        <div v-show="sections.illusion" class="px-6 pb-6 space-y-4">
          <div class="flex flex-col md:flex-row md:items-end gap-4">
            <div class="flex-1">
              <div class="flex items-center gap-4">
                <label class="flex items-center space-x-2">
                  <input type="checkbox" v-model="form.illusion.noChange" />
                  <span class="text-sm">No Change</span>
                </label>
                <label class="flex items-center space-x-2">
                  <input type="checkbox" v-model="form.illusion.followOriginalMock" />
                  <span class="text-sm">Follow Original Mock</span>
                </label>
                <label class="flex items-center space-x-2">
                  <input type="checkbox" v-model="form.illusion.newTop" />
                  <span class="text-sm">New Top</span>
                </label>
              </div>
            </div>

            <div class="w-full md:w-1/3">
              <label class="block text-sm text-gray-700 mb-1">Add Lining</label>
              <select v-model="form.illusion.addLining" class="w-full border rounded p-2 text-sm">
                <option value="">Select</option>
                <option>Yes</option>
                <option>No</option>
              </select>
            </div>
          </div>

          <div class="bg-gray-50 border rounded p-4">
            <h4 class="font-medium mb-2">Embroidery</h4>
            <div class="flex items-center gap-4">
              <label class="flex items-center space-x-2">
                <input type="checkbox" v-model="form.illusion.embroidery.noChange" />
                <span class="text-sm">No Change</span>
              </label>
              <label class="flex items-center space-x-2">
                <input type="checkbox" v-model="form.illusion.embroidery.withChanges" />
                <span class="text-sm">With Changes</span>
              </label>
              <input v-model="form.illusion.embroidery.notes" type="text"
                     placeholder="Additional notes"
                     class="ml-auto w-1/2 border rounded p-2 text-sm" />
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Other Remarks</label>
            <textarea v-model="form.illusion.otherRemarks" rows="3"
                      class="w-full border rounded p-3 text-sm resize-none"></textarea>
          </div>
        </div>
      </section>

      <!-- Sleeves -->
      <section class="bg-white border rounded">
        <header
          class="flex items-center justify-between px-5 py-4 cursor-pointer"
          @click="toggle('sleeves')"
        >
          <div class="flex items-center space-x-3">
            <button
              class="w-5 h-5 rounded-full border flex items-center justify-center text-sm"
              :class="sections.sleeves ? 'bg-black text-white' : 'bg-white text-transparent'"
              aria-hidden="true"
            >
              •
            </button>
            <h2 class="text-lg font-medium">Sleeves</h2>
          </div>
          <div class="text-gray-500">
            <svg v-if="sections.sleeves" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </header>

        <div v-show="sections.sleeves" class="px-6 pb-6 space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-sm text-gray-700 mb-1">Style</label>
              <div class="space-y-2 text-sm">
                <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.sleeves.longSleeve" /><span>Long Sleeve</span></label>
                <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.sleeves.s3Sleeve" /><span>S3 Sleeve</span></label>
                <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.sleeves.collar" /><span>Collar</span></label>
                <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.sleeves.noChange" /><span>No Change</span></label>
              </div>
            </div>

            <div>
              <label class="block text-sm text-gray-700 mb-1">Add Lining</label>
              <select v-model="form.sleeves.addLining" class="w-full border rounded p-2 text-sm">
                <option value="">Select</option>
                <option>Yes</option>
                <option>No</option>
              </select>
            </div>

            <div>
              <label class="block text-sm text-gray-700 mb-1">New Neckline</label>
              <select v-model="form.sleeves.newNeckline" class="w-full border rounded p-2 text-sm">
                <option value="">Select</option>
                <option>V-neck</option>
                <option>Scoop</option>
              </select>
            </div>
          </div>

          <div class="bg-gray-50 border rounded p-4">
            <h4 class="font-medium mb-2">Embroidery</h4>
            <div class="flex items-center gap-4">
              <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.sleeves.embroidery.noChange" /><span>No Change</span></label>
              <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.sleeves.embroidery.withChanges" /><span>With Changes</span></label>
              <input v-model="form.sleeves.embroidery.notes" placeholder="Additional notes"
                     class="ml-auto w-1/2 border rounded p-2 text-sm" />
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Other Remarks</label>
            <textarea v-model="form.sleeves.otherRemarks" rows="3" class="w-full border rounded p-3 text-sm resize-none"></textarea>
          </div>
        </div>
      </section>

      <!-- Off-Shoulder Neckline -->
      <section class="bg-white border rounded">
        <header
          class="flex items-center justify-between px-5 py-4 cursor-pointer"
          @click="toggle('offShoulder')"
        >
          <div class="flex items-center space-x-3">
            <button
              class="w-5 h-5 rounded-full border flex items-center justify-center text-sm"
              :class="sections.offShoulder ? 'bg-black text-white' : 'bg-white text-transparent'"
              aria-hidden="true"
            >
              •
            </button>
            <h2 class="text-lg font-medium">Off-Shoulder Neckline</h2>
          </div>
          <div class="text-gray-500">
            <svg v-if="sections.offShoulder" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </header>

        <div v-show="sections.offShoulder" class="px-6 pb-6 space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <label class="block text-sm text-gray-700 mb-1">Style</label>
              <div class="space-y-2 text-sm">
                <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.offShoulder.undersleeve" /><span>Underbust</span></label>
                <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.offShoulder.offShoulderBand" /><span>Off Shoulder Band</span></label>
                <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.offShoulder.lace" /><span>Lace</span></label>
              </div>
            </div>

            <div>
              <label class="block text-sm text-gray-700 mb-1">New Style</label>
              <select v-model="form.offShoulder.newStyle" class="w-full border rounded p-2 text-sm">
                <option value="">Select</option>
                <option>Keep Original</option>
                <option>Change</option>
              </select>
            </div>

            <div>
              <label class="block text-sm text-gray-700 mb-1">Material</label>
              <select v-model="form.offShoulder.material" class="w-full border rounded p-2 text-sm">
                <option value="">Select</option>
                <option>Tulle</option>
                <option>Lace</option>
              </select>
            </div>
          </div>

          <div class="bg-gray-50 border rounded p-4">
            <h4 class="font-medium mb-2">Embroidery</h4>
            <div class="flex items-center gap-4">
              <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.offShoulder.embroidery.noChange" /><span>No Change</span></label>
              <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.offShoulder.embroidery.withChanges" /><span>With Changes</span></label>
              <input v-model="form.offShoulder.embroidery.notes" placeholder="Additional notes"
                     class="ml-auto w-1/2 border rounded p-2 text-sm" />
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Other Remarks</label>
            <textarea v-model="form.offShoulder.otherRemarks" rows="3" class="w-full border rounded p-3 text-sm resize-none"></textarea>
          </div>
        </div>
      </section>

      <!-- Skirt Customization -->
      <section class="bg-white border rounded">
        <header
          class="flex items-center justify-between px-5 py-4 cursor-pointer"
          @click="toggle('skirt')"
        >
          <div class="flex items-center space-x-3">
            <button
              class="w-5 h-5 rounded-full border flex items-center justify-center text-sm"
              :class="sections.skirt ? 'bg-black text-white' : 'bg-white text-transparent'"
              aria-hidden="true"
            >
              •
            </button>
            <h2 class="text-lg font-medium">Skirt Customization</h2>
          </div>
          <div class="text-gray-500">
            <svg v-if="sections.skirt" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </header>

        <div v-show="sections.skirt" class="px-6 pb-6 space-y-4">
          <div class="bg-gray-50 border rounded p-4">
            <h4 class="font-medium mb-2">Front Skirt</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
              <div>
                <label class="block text-sm text-gray-700 mb-1">Style</label>
                <div class="space-y-2 text-sm">
                  <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.skirt.front.noChange" /><span>No Change</span></label>
                  <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.skirt.front.followMock" /><span>Follow Mock</span></label>
                  <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.skirt.front.new" /><span>New</span></label>
                </div>
              </div>

              <div>
                <label class="block text-sm text-gray-700 mb-1">Embroidery</label>
                <select v-model="form.skirt.front.embroidery" class="w-full border rounded p-2 text-sm">
                  <option value="">Choose here</option>
                  <option>None</option>
                  <option>Light</option>
                </select>
              </div>

              <div>
                <label class="block text-sm text-gray-700 mb-1">Other Remarks</label>
                <input v-model="form.skirt.front.otherRemarks" type="text" class="w-full border rounded p-2 text-sm" placeholder="Enter here" />
              </div>
            </div>
          </div>

          <div class="bg-gray-50 border rounded p-4">
            <h4 class="font-medium mb-2">Back Skirt / Over Skirt</h4>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
              <div>
                <label class="block text-sm text-gray-700 mb-1">Style</label>
                <div class="space-y-2 text-sm">
                  <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.skirt.back.noChange" /><span>No Change</span></label>
                  <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.skirt.back.followMock" /><span>Follow Mock</span></label>
                  <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.skirt.back.new" /><span>New</span></label>
                </div>
              </div>

              <div>
                <label class="block text-sm text-gray-700 mb-1">Embroidery</label>
                <select v-model="form.skirt.back.embroidery" class="w-full border rounded p-2 text-sm">
                  <option value="">Choose here</option>
                  <option>None</option>
                  <option>Light</option>
                </select>
              </div>

              <div>
                <label class="block text-sm text-gray-700 mb-1">Other Remarks</label>
                <input v-model="form.skirt.back.otherRemarks" type="text" class="w-full border rounded p-2 text-sm" placeholder="Enter here" />
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Veil -->
      <section class="bg-white border rounded">
        <header
          class="flex items-center justify-between px-5 py-4 cursor-pointer"
          @click="toggle('veil')"
        >
          <div class="flex items-center space-x-3">
            <button
              class="w-5 h-5 rounded-full border flex items-center justify-center text-sm"
              :class="sections.veil ? 'bg-black text-white' : 'bg-white text-transparent'"
              aria-hidden="true"
            >
              •
            </button>
            <h2 class="text-lg font-medium">Veil</h2>
          </div>
          <div class="text-gray-500">
            <svg v-if="sections.veil" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
          </div>
        </header>

        <div v-show="sections.veil" class="px-6 pb-6 space-y-4">
          <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            <div>
              <label class="block text-sm text-gray-700 mb-1">Style</label>
              <div class="space-y-2 text-sm">
                <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.veil.originalVeil" /><span>Original Veil</span></label>
                <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.veil.otherVeil" /><span>Other Veil</span></label>
                <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.veil.backToOriginalWithChanges" /><span>Back to Original / With changes</span></label>
              </div>
            </div>

            <div>
              <label class="block text-sm text-gray-700 mb-1">New Style</label>
              <select v-model="form.veil.newStyle" class="w-full border rounded p-2 text-sm">
                <option value="">Select</option>
                <option>Keep Original</option>
                <option>Change</option>
              </select>
            </div>

            <div>
              <label class="block text-sm text-gray-700 mb-1">Length</label>
              <input v-model="form.veil.length" type="text" class="w-full border rounded p-2 text-sm" placeholder="Enter here" />
            </div>

            <div>
              <label class="block text-sm text-gray-700 mb-1">Design Changes</label>
              <input v-model="form.veil.designChanges" type="text" class="w-full border rounded p-2 text-sm" placeholder="Enter here" />
            </div>
          </div>

          <div class="bg-gray-50 border rounded p-4">
            <h4 class="font-medium mb-2">Embroidery</h4>
            <div class="flex items-center gap-4">
              <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.veil.embroidery.noChange" /><span>No Change</span></label>
              <label class="flex items-center space-x-2"><input type="checkbox" v-model="form.veil.embroidery.withChanges" /><span>With Changes</span></label>
              <input v-model="form.veil.embroidery.notes" placeholder="Additional notes" class="ml-auto w-1/2 border rounded p-2 text-sm" />
            </div>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Other Remarks</label>
            <textarea v-model="form.veil.otherRemarks" rows="3" class="w-full border rounded p-3 text-sm resize-none"></textarea>
          </div>
        </div>
      </section>
    </div>

    <!-- Footer Buttons -->
    <div class="mt-8 flex justify-end space-x-3">
      <button
        @click="$emit('back')"
        class="px-4 py-2 border rounded text-sm hover:bg-gray-50"
      >
        Back to Previous
      </button>
      <button
        @click="save"
        class="px-4 py-2 bg-black text-white rounded text-sm hover:opacity-95"
      >
        Update Measurement
      </button>
    </div>
  </div>
</template>

<script>
import Layout from '@/Shared/Layout.vue'
import MForm from '@/Pages/Measurements/Form.vue'
import { Calendar, ChevronDown, CheckCircle2, Image as ImageIcon, Upload } from 'lucide-vue-next'

export default {
  layout: Layout,
  components: { MForm, Calendar, ChevronDown, CheckCircle2, ImageIcon, Upload },
props: {
  id: Number,
  measurement: Object,
  iservices: Array,
  icustomers: Array,
   existingData: Object,
},
mounted() {
  if (this.existingData) {
    // Deep merge existing data into form
    this.form = Object.assign({}, this.form, this.existingData);
  }
},

  data() {
    return {
      sections: {
        accessories: true,
        bodice: false,
        illusion: false,
        sleeves: false,
        offShoulder: false,
        skirt: false,
        veil: false,
      },

      form: {
        accessories: {
          crown: false,
          headpiece: false,
          shoes: false,
          otherAccessories: false,
          otherRemarks: '',
        },

        bodice: {
          noChange: false,
          followOriginalMock: false,
          newTop: false,
          otherRemarks: '',
          front: {
            topNeckline: '',
            embroidery: '',
            otherRemarks: '',
          },
          back: {
            backline: '',
            backTulle: '',
            otherRemarks: '',
          },
          embroidery: {
            noChange: false,
            withChange: false,
            otherNotes: '',
          },
        },

        illusion: {
          noChange: false,
          followOriginalMock: false,
          newTop: false,
          addLining: '',
          embroidery: {
            noChange: false,
            withChanges: false,
            notes: '',
          },
          otherRemarks: '',
        },

        sleeves: {
          longSleeve: false,
          s3Sleeve: false,
          collar: false,
          noChange: false,
          addLining: '',
          newNeckline: '',
          embroidery: {
            noChange: false,
            withChanges: false,
            notes: '',
          },
          otherRemarks: '',
        },

        offShoulder: {
          undersleeve: false,
          offShoulderBand: false,
          lace: false,
          newStyle: '',
          material: '',
          embroidery: {
            noChange: false,
            withChanges: false,
            notes: '',
          },
          otherRemarks: '',
        },

        skirt: {
          front: {
            noChange: false,
            followMock: false,
            new: false,
            embroidery: '',
            otherRemarks: '',
          },
          back: {
            noChange: false,
            followMock: false,
            new: false,
            embroidery: '',
            otherRemarks: '',
          },
        },

        veil: {
          originalVeil: false,
          otherVeil: false,
          backToOriginalWithChanges: false,
          newStyle: '',
          length: '',
          designChanges: '',
          embroidery: {
            noChange: false,
            withChanges: false,
            notes: '',
          },
          otherRemarks: '',
        },
      },
    }
  },

     computed: {
      measurementId() {
            // Now we can get the ID directly from props
            return this.id;
        }
  },
  methods: {
    toggle(name) {
      this.sections[name] = !this.sections[name]
    },

    // save() {
    //   const payload = JSON.parse(JSON.stringify(this.form))
    //   this.$emit('save', payload)
    // },
async save() {
  try {
    const payload = JSON.parse(JSON.stringify(this.form));
    console.log('Submitting with measurement ID:', this.id);

    const response = await axios.post(
      route('measurements.update-customization', { measurement: this.id }),
      payload
    );

    console.log('Saved successfully:', response.data);

    // ✅ If Laravel returned a redirect route, navigate to it
    if (response.data?.redirect) {
      this.$toast?.success(response.data.message || 'Customization saved successfully!');
      window.location.href = response.data.redirect;
    } else {
      this.$toast?.success('Customization saved successfully!');
    }

  } catch (error) {
    console.error('Error saving customization:', error.response?.data || error);
    this.$toast?.error('Failed to save customization');
  }
},



    back() {
      this.$emit('back')
    },
  },
}
</script>
<style scoped>
/* small helper for checkboxes to look consistent */
.form-check {
  width: 18px;
  height: 18px;
  border-radius: 3px;
  border: 1px solid #d1d5db;
}
</style>