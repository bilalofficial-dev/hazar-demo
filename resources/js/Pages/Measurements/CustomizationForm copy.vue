<template>
     <Layout>  <!-- Add this wrapper -->

  <div class="min-h-screen text-gray-800 font-sans">
  <div class="bg-white rounded-lg shadow p-6">
    <!-- Header with Edit Customize Button -->
    <div class="flex justify-between items-center mb-6">
      <h2 class="text-2xl font-bold text-gray-800">{{ $t('Customizations') }}</h2>
      <button 
        type="button" 
        @click="$emit('edit-customization')"
        class="bg-[#444444] text-white text-sm px-5 py-3 rounded hover:bg-gray-700 transition-colors flex items-center gap-2"
      >
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
        </svg>
        {{ $t('Edit Customize') }}
      </button>
    </div>

    <!-- Skip Customization Option -->
    <div class="mb-6 p-4 bg-gray-50 rounded-lg border">
      <div class="flex items-center">
        <input type="checkbox" id="skipCustomization" v-model="skipCustomizationLocal" 
               class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-5 w-5">
        <label for="skipCustomization" class="ml-3 text-lg font-medium text-gray-700">
          {{ $t('Skip customization') }}
        </label>
      </div>
      <p class="text-sm text-gray-500 mt-2 ml-8">
        {{ $t('Check this if you want to skip customization') }}
      </p>
    </div>

    <!-- Customization Content -->
    <div v-if="!skipCustomizationLocal" class="space-y-6">
      
       <!-- Accessories Section -->
              <div class="border rounded-lg p-4 bg-gray-50 w-full">
                <div class="flex items-center mb-4">
                  <input type="checkbox" v-model="form.measurementSections.accessories.enabled"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-5 w-5">
                  <span class="ml-3 text-lg font-medium">{{ $t('Accessories') }}</span>
                </div>

                <div v-if="form.measurementSections.accessories.enabled" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                  <div v-for="(item, name) in form.accessories" :key="'acc_' + name" class="flex items-start space-x-4">
                    <div class="flex items-center h-5 mt-1">
                      <input type="checkbox" v-model="item.selected"
                        class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                    </div>
                    <div class="flex-1">
                      <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t(name) }}</label>
                      <text-input v-if="item.selected" v-model="item.details" class="w-full"
                        :placeholder="$t('Details')" small />
                    </div>
                  </div>
                </div>
              </div>

              <!-- Bodice/Neckline Section -->
              <div class="border rounded-lg p-4 bg-gray-50 w-full">
                <div class="flex items-center mb-4">
                  <input type="checkbox" v-model="form.measurementSections.bodice.enabled"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-5 w-5">
                  <span class="ml-3 text-lg font-medium">{{ $t('Bodice/Neckline') }}</span>
                </div>

                <div v-if="form.measurementSections.bodice.enabled" class="space-y-6">
                  <!-- First Row Options -->
                  <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.neckline.noChanges"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('No changes') }}</label>
                        <text-input v-if="form.neckline.noChanges" v-model="form.neckline.noChangesDetails"
                          class="w-full" :placeholder="$t('Details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.neckline.followCalico"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Follow calico mark')
                          }}</label>
                        <text-input v-if="form.neckline.followCalico" v-model="form.neckline.followCalicoDetails"
                          class="w-full" :placeholder="$t('Details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.neckline.newDesign"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('New design') }}</label>
                        <text-input v-if="form.neckline.newDesign" v-model="form.neckline.newDesignDetails"
                          class="w-full" :placeholder="$t('Design details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.neckline.backToOriginal"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Back to original') }}</label>
                        <text-input v-if="form.neckline.backToOriginal" v-model="form.neckline.backToOriginalDetails"
                          class="w-full" :placeholder="$t('Details')" small />
                      </div>
                    </div>
                  </div>

                  <!-- Front Top Section -->
                  <div class="space-y-4">
                    <h5 class="font-medium text-gray-700">{{ $t('Front Top') }}</h5>

                    <!-- Neckline Options -->
                    <h6 class="text-sm font-medium text-gray-700">{{ $t('Neckline') }}</h6>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.frontNoChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('No changes') }}</label>
                          <text-input v-if="form.neckline.frontNoChanges" v-model="form.neckline.frontNoChangesDetails"
                            class="w-full" :placeholder="$t('Details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.frontFollowCalico"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Follow calico') }}</label>
                          <text-input v-if="form.neckline.frontFollowCalico"
                            v-model="form.neckline.frontFollowCalicoDetails" class="w-full" :placeholder="$t('Details')"
                            small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.frontWithChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('With changes') }}</label>
                          <text-input v-if="form.neckline.frontWithChanges" v-model="form.neckline.frontChangesDetails"
                            class="w-full" :placeholder="$t('Change details')" small />
                        </div>
                      </div>
                    </div>

                    <!-- Embroidery Options -->
                    <h6 class="text-sm font-medium text-gray-700">{{ $t('Embroidery') }}</h6>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.frontEmbroideryNoChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('No changes') }}</label>
                          <text-input v-if="form.neckline.frontEmbroideryNoChanges"
                            v-model="form.neckline.frontEmbroideryNoChangesDetails" class="w-full"
                            :placeholder="$t('Details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.frontEmbroideryWithChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('With changes') }}</label>
                          <text-input v-if="form.neckline.frontEmbroideryWithChanges"
                            v-model="form.neckline.frontEmbroideryDetails" class="w-full"
                            :placeholder="$t('Embroidery details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.frontRemarksEnabled"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Remarks') }}</label>
                          <textarea-input v-if="form.neckline.frontRemarksEnabled" v-model="form.neckline.frontRemarks"
                            class="w-full" :placeholder="$t('Additional remarks')" small />
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Back Top Section -->
                  <div class="space-y-4">
                    <h5 class="font-medium text-gray-700">{{ $t('Back Top') }}</h5>

                    <!-- Neckline Options -->
                    <h6 class="text-sm font-medium text-gray-700">{{ $t('Neckline') }}</h6>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.backNoChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('No changes') }}</label>
                          <text-input v-if="form.neckline.backNoChanges" v-model="form.neckline.backNoChangesDetails"
                            class="w-full" :placeholder="$t('Details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.backFollowCalico"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Follow calico') }}</label>
                          <text-input v-if="form.neckline.backFollowCalico"
                            v-model="form.neckline.backFollowCalicoDetails" class="w-full" :placeholder="$t('Details')"
                            small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.backWithChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('With changes') }}</label>
                          <text-input v-if="form.neckline.backWithChanges" v-model="form.neckline.backChangesDetails"
                            class="w-full" :placeholder="$t('Change details')" small />
                        </div>
                      </div>
                    </div>

                    <!-- Back Tuckle Options -->
                    <h6 class="text-sm font-medium text-gray-700">{{ $t('Back Tuckle') }}</h6>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.tuckleNoChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('No changes') }}</label>
                          <text-input v-if="form.neckline.tuckleNoChanges"
                            v-model="form.neckline.tuckleNoChangesDetails" class="w-full" :placeholder="$t('Details')"
                            small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.tuckleFollowCalico"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Follow calico') }}</label>
                          <text-input v-if="form.neckline.tuckleFollowCalico"
                            v-model="form.neckline.tuckleFollowCalicoDetails" class="w-full"
                            :placeholder="$t('Details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.tuckleWithChangesFull"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Full material') }}</label>
                          <text-input v-if="form.neckline.tuckleWithChangesFull"
                            v-model="form.neckline.tuckleFullDetails" class="w-full"
                            :placeholder="$t('Material details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.tuckleAddLining"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Add lining') }}</label>
                          <text-input v-if="form.neckline.tuckleAddLining" v-model="form.neckline.tuckleLiningDetails"
                            class="w-full" :placeholder="$t('Lining details')" small />
                        </div>
                      </div>
                    </div>

                    <!-- Embroidery Options -->
                    <h6 class="text-sm font-medium text-gray-700">{{ $t('Embroidery') }}</h6>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.backEmbroideryNoChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('No changes') }}</label>
                          <text-input v-if="form.neckline.backEmbroideryNoChanges"
                            v-model="form.neckline.backEmbroideryNoChangesDetails" class="w-full"
                            :placeholder="$t('Details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.backEmbroideryWithChanges"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('With changes') }}</label>
                          <text-input v-if="form.neckline.backEmbroideryWithChanges"
                            v-model="form.neckline.backEmbroideryDetails" class="w-full"
                            :placeholder="$t('Embroidery details')" small />
                        </div>
                      </div>

                      <div class="flex items-start space-x-4">
                        <div class="flex items-center h-5 mt-1">
                          <input type="checkbox" v-model="form.neckline.backRemarksEnabled"
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                        </div>
                        <div class="flex-1">
                          <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Remarks') }}</label>
                          <textarea-input v-if="form.neckline.backRemarksEnabled" v-model="form.neckline.backRemarks"
                            class="w-full" :placeholder="$t('Additional remarks')" small />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Illusion Neckline Section -->
              <div class="border rounded-lg p-4 bg-gray-50 w-full">
                <div class="flex items-center mb-4">
                  <input type="checkbox" v-model="form.measurementSections.illusion.enabled"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-5 w-5">
                  <span class="ml-3 text-lg font-medium">{{ $t('Illusion Neckline') }}</span>
                </div>

                <div v-if="form.measurementSections.illusion.enabled" class="space-y-6">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.illusionNeckline.fabricToneEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Fabric Tone') }}</label>
                        <text-input v-if="form.illusionNeckline.fabricToneEnabled"
                          v-model="form.illusionNeckline.fabricTone" class="w-full"
                          :placeholder="$t('Fabric tone details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.illusionNeckline.liningEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Lining') }}</label>
                        <text-input v-if="form.illusionNeckline.liningEnabled" v-model="form.illusionNeckline.lining"
                          class="w-full" :placeholder="$t('Lining details')" small />
                      </div>
                    </div>
                  </div>

                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.illusionNeckline.embroidery"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Embroidery') }}</label>
                        <text-input v-if="form.illusionNeckline.embroidery"
                          v-model="form.illusionNeckline.embroideryDetails" class="w-full"
                          :placeholder="$t('Embroidery details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.illusionNeckline.remarksEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Remarks') }}</label>
                        <textarea-input v-if="form.illusionNeckline.remarksEnabled"
                          v-model="form.illusionNeckline.remarks" class="w-full" :placeholder="$t('Additional remarks')"
                          small />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Sleeves Section -->
              <div class="border rounded-lg p-4 bg-gray-50 w-full">
                <div class="flex items-center mb-4">
                  <input type="checkbox" v-model="form.measurementSections.sleeves.enabled"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-5 w-5">
                  <span class="ml-3 text-lg font-medium">{{ $t('Sleeves') }}</span>
                </div>

                <div v-if="form.measurementSections.sleeves.enabled" class="space-y-6">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.sleeves.typeEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Type') }}</label>
                        <select-input v-if="form.sleeves.typeEnabled" v-model="form.sleeves.type" class="w-full" small>
                          <option value="">{{ $t('Select sleeve type') }}</option>
                          <option v-for="type in sleeveTypes" :key="type.value" :value="type.value">
                            {{ type.label }}
                          </option>
                        </select-input>
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.sleeves.lengthEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Length') }}</label>
                        <select-input v-if="form.sleeves.lengthEnabled" v-model="form.sleeves.length" class="w-full"
                          small>
                          <option value="">{{ $t('Select sleeve length') }}</option>
                          <option v-for="length in sleeveLengths" :key="length.value" :value="length.value">
                            {{ length.label }}
                          </option>
                        </select-input>
                      </div>
                    </div>
                  </div>

                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.sleeves.materialToneEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Material Tone') }}</label>
                        <text-input v-if="form.sleeves.materialToneEnabled" v-model="form.sleeves.materialTone"
                          class="w-full" :placeholder="$t('Material tone details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.sleeves.embroidery"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Embroidery') }}</label>
                        <text-input v-if="form.sleeves.embroidery" v-model="form.sleeves.embroideryDetails"
                          class="w-full" :placeholder="$t('Embroidery details')" small />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Off-Shoulder Section -->
              <div class="border rounded-lg p-4 bg-gray-50 w-full">
                <div class="flex items-center mb-4">
                  <input type="checkbox" v-model="form.measurementSections.offShoulder.enabled"
                    class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-5 w-5">
                  <span class="ml-3 text-lg font-medium">{{ $t('Off-Shoulder') }}</span>
                </div>

                <div v-if="form.measurementSections.offShoulder.enabled" class="space-y-6">
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.offShoulder.materialEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Material') }}</label>
                        <select-input v-if="form.offShoulder.materialEnabled" v-model="form.offShoulder.material"
                          class="w-full" small>
                          <option value="">{{ $t('Select material') }}</option>
                          <option v-for="material in materials" :key="material.value" :value="material.value">
                            {{ material.label }}
                          </option>
                        </select-input>
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.offShoulder.styleEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Style') }}</label>
                        <select-input v-if="form.offShoulder.styleEnabled" v-model="form.offShoulder.style"
                          class="w-full" small>
                          <option value="">{{ $t('Select style') }}</option>
                          <option v-for="style in offShoulderStyles" :key="style.value" :value="style.value">
                            {{ style.label }}
                          </option>
                        </select-input>
                      </div>
                    </div>
                  </div>

                  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.offShoulder.embroidery"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Embroidery') }}</label>
                        <text-input v-if="form.offShoulder.embroidery" v-model="form.offShoulder.embroideryDetails"
                          class="w-full" :placeholder="$t('Embroidery details')" small />
                      </div>
                    </div>

                    <div class="flex items-start space-x-4">
                      <div class="flex items-center h-5 mt-1">
                        <input type="checkbox" v-model="form.offShoulder.remarksEnabled"
                          class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50 h-4 w-4">
                      </div>
                      <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ $t('Remarks') }}</label>
                        <textarea-input v-if="form.offShoulder.remarksEnabled" v-model="form.offShoulder.remarks"
                          class="w-full" :placeholder="$t('Additional remarks')" small />
                      </div>
                    </div>
                  </div>
                </div>
              </div>

    </div>

    <!-- Skip Customization Message -->
    <div v-else class="text-center py-8 bg-gray-50 rounded-lg border">
      <svg class="w-16 h-16 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
      </svg>
      <h3 class="text-lg font-medium text-gray-700 mb-2">{{ $t('Customizations Skipped') }}</h3>
      <p class="text-gray-500">{{ $t('You have chosen to skip customizations.') }}</p>
    </div>
  </div>
</div>
</Layout>
</template>
<script>
import debounce from 'lodash/debounce';
import SignaturePad from '@/Shared/SignaturePad.vue';
import Layout from '@/Shared/Layout.vue';
import Modal from '@/Jetstream/Modal.vue';
import FileInput from '@/Shared/FileInput.vue';
import TextInput from '@/Shared/TextInput.vue';
import SelectInput from '@/Shared/SelectInput.vue';
import CustomerForm from '@/Pages/Customers/Form.vue';
import TextareaInput from '@/Shared/TextareaInput.vue';
import LoadingButton from '@/Shared/LoadingButton.vue';
import TrashedMessage from '@/Shared/TrashedMessage.vue';
import MeasurementForm from '@/Pages/Measurements/Form.vue';
import DressForm from '@/Pages/Dresses/Form.vue';

export default {
  components: {
    Modal,
    Layout,
    FileInput,
    TextInput,
    SelectInput,
    CustomerForm,
    TextareaInput,
    LoadingButton,
    TrashedMessage,
    MeasurementForm,
    SignaturePad,
    DressForm,
  },
  props: {
    members: Array,
    taxes: Array,
    icustomers: Array,
    iservices: Array
  },
  data() {
    return {
        cameraActive: false,
    activeMeasurement: null,
    mediaStream: null,
  skipPhysicalMeasurements: false,
    skipCustomization: false,
      currentStep: 0,
      steps: [
        { title: this.$t('Customer & Info'), completed: false },
        { title: this.$t('Services'), completed: false },
        { title: this.$t('Measurements'), completed: false },
        { title: this.$t('Customization'), completed: false },
        { title: this.$t('Taxes & Discounts'), completed: false },
        { title: this.$t('Review & Submit'), completed: false }
      ],
      addC: false,
      addMM: false,
      ddData: null,
      sending: false,
      form: {
        reference: null,
        customer_id: null,
        assigned_to: null,
        delivery_date: null,
        priority: null,
        note: null,
        services: [],
        customer: null,
        taxes: [],
        discount: null,
        discount_amount: null,
        status: this.$t('Received'),
        photo: null,
   tax_invoice: null,
   tax_invoice_type: 'with-service', // default value

  
  // Order Photo - Data URL for capture/upload
 order_photo: { image: null },
         acknowledged: false,
        signature: null,
        signed_by: null,
  trial_dresses: [], // Array of dress IDs for multiple selection
        final_dress: null, // Single dress ID selected from trial dresses
        // New physical measurements
        physicalMeasurements: {
          neck: {  value: '', image: null, notes: '' },
          shoulder: {  value: '', image: null, notes: '' },
          xBack: {  value: '', image: null, notes: '' },
          xFront: {  value: '', image: null, notes: '' },
          sleeve: {  value: '', image: null, notes: '' },
          armhole: {  value: '', image: null, notes: '' },
          roundArm: {  value: '', image: null, notes: '' },
          cuff: {  value: '', image: null, notes: '' },
          bust: {  value: '', image: null, notes: '' },
          ppDown: {  value: '', image: null, notes: '' },
          underbust: {  value: '', image: null, notes: '' },
          frontFigure: {  value: '', image: null, notes: '' },
          backFigure: {  value: '', image: null, notes: '' },
          necklineFB: {  value: '', image: null, notes: '' },
          waist: {  value: '', image: null, notes: '' },
          hip: {  value: '', image: null, notes: '' },
          skirtLength: {  value: '', image: null, notes: '' }
        },
        measurementSections: {
          accessories: { enabled: false },
          bodice: { enabled: false },
          illusion: { enabled: false },
          sleeves: { enabled: false },
          offShoulder: { enabled: false }
        },
        accessories: {
          Crown: { selected: false, details: '' },
          Veil: { selected: false, details: '' },
          Headpiece: { selected: false, details: '' },
          Bra: { selected: false, details: '' },
          Sides: { selected: false, details: '' },
          Others: { selected: false, details: '' }
        },
        neckline: {
          // Front options
          frontNoChanges: false,
          frontNoChangesDetails: '',
          frontFollowCalico: false,
          frontFollowCalicoDetails: '',
          frontWithChanges: false,
          frontChangesDetails: '',
          frontEmbroideryNoChanges: false,
          frontEmbroideryNoChangesDetails: '',
          frontEmbroideryWithChanges: false,
          frontEmbroideryDetails: '',
          frontRemarksEnabled: false,
          frontRemarks: '',
          // Back options
          backNoChanges: false,
          backNoChangesDetails: '',
          backFollowCalico: false,
          backFollowCalicoDetails: '',
          backWithChanges: false,
          backChangesDetails: '',
          // Tuckle options
          tuckleNoChanges: false,
          tuckleNoChangesDetails: '',
          tuckleFollowCalico: false,
          tuckleFollowCalicoDetails: '',
          tuckleWithChangesFull: false,
          tuckleFullDetails: '',
          tuckleAddLining: false,
          tuckleLiningDetails: '',
          // Back embroidery
          backEmbroideryNoChanges: false,
          backEmbroideryNoChangesDetails: '',
          backEmbroideryWithChanges: false,
          backEmbroideryDetails: '',
          backRemarksEnabled: false,
          backRemarks: ''
        },
        illusionNeckline: {
          fabricTone: '',
          lining: '',
          fabricToneEnabled: false,
          liningEnabled: false,
          embroidery: false,
          embroideryDetails: '',
          remarks: '',
          remarksEnabled: false
        },
        sleeves: {
          type: '',
          length: '',
          typeEnabled: false,
          lengthEnabled: false,
          materialTone: '',
          materialToneEnabled: false,
          embroidery: false,
          embroideryDetails: ''
        },
        offShoulder: {
          material: '',
          style: '',
          materialEnabled: false,
          styleEnabled: false,
          embroidery: false,
          embroideryDetails: '',
          remarks: '',
          remarksEnabled: false
        },
        measurement_image: '/images/measurement.png' // Static image path
      },


      tax: null,
      services: [],
      service: null,
      customers: [],
      priority: null,
      staff_members: [],
      customer: null,
      staff: null,
      priorities: [
        { label: this.$t('Normal'), value: 1 },
        { label: this.$t('High'), value: 2 },
        { label: this.$t('Urgent'), value: 3 },
      ],
      necklineOptions: [
        { value: 'sweetheart', label: 'Sweetheart' },
        { value: 'v-neck', label: 'V-Neck' },
        // ... other options
      ],
      sleeveTypes: [
        { value: 'cap', label: 'Cap Sleeves' },
        { value: 'short', label: 'Short Sleeves' },
        // ... other options
      ],
      sleeveLengths: [
        { value: 'short', label: 'Short' },
        { value: '3/4', label: '3/4 Length' },
        // ... other options
      ],
      materials: [
        { value: 'lace', label: 'Lace' },
        { value: 'chiffon', label: 'Chiffon' },
        // ... other options
      ],
      offShoulderStyles: [
        { value: 'classic', label: 'Classic' },
        { value: 'ruffled', label: 'Ruffled' },
        // ... other options
      ],
          dresses: [],
    dress: null,
    addDressModal: false,
    newDress: {
      code: '',
      name: '',
      description: '',
      color: '',
      fabric: '',
      style: ''
    }
    };
    
  },
  computed: {
      // Available dresses for final selection (filtered from trial dresses)
    availableFinalDresses() {
      if (!this.form.trial_dresses.length) return [];
      
      return this.dresses.filter(dress => 
        this.form.trial_dresses.includes(dress.id)
      );
    },
    anyMeasurementSectionEnabled() {
      return Object.values(this.form.measurementSections).some(section => section.enabled);
    },
    discountAmount() {
      if (!this.form.discount) {
        return 0;
      }
      if (this.form.discount.indexOf('%') !== -1) {
        const discount = this.form.discount.split('%');
        return parseFloat(this.totalAmount * (parseFloat(discount) / 100), 4);
      }
      return parseFloat(this.form.discount);
    },
    compoundTaxes() {
      return this.form.taxes.filter(t => t.compound);
    },
    nonCompoundTaxes() {
      return this.form.taxes.filter(t => !t.compound);
    },
    nonCompoundTaxesAmount() {
      return this.nonCompoundTaxes.reduce((a, t) => a + this.calculateTax(t, false), 0);
    },
    taxAmount() {
      return this.nonCompoundTaxesAmount + this.compoundTaxes.reduce((a, t) => a + this.calculateTax(t, true), 0);
    },
    totalAmount() {
      return this.form.services.reduce((a, s) => parseFloat(s.price) * parseFloat(s.qty) + a, 0);
    },
    totalQuantity() {
      return this.form.services.reduce((a, s) => parseFloat(s.qty) + a, 0);
    },
    canProceedToNextStep() {
      switch (this.currentStep) {
        case 0: // Customer & Basic Info
          return !!this.form.customer_id && !!this.form.delivery_date;
        case 1: // Services
          return this.form.services.length > 0;
        case 2: // Measurements
          // return Object.values(this.form.physicalMeasurements).some(m => m.enabled);
          return true;
        case 3: // Customization
          return true; // No required fields
        case 4: // Taxes & Discounts
          return true; // No required fields
        default:
          return true;
      }
    },
    isStepCompleted() {
      return (index) => {
        if (index === 2 && this.skipPhysicalMeasurements) return true;
        if (index === 3 && this.skipCustomization) return true;
        if (index === 0) return !!this.form.customer_id;
        if (index === 1) return this.form.services.length > 0;
        if (index === 2) return Object.values(this.form.physicalMeasurements).some(m => m.enabled);
        return this.steps[index].completed;
      };
    }
  },
  watch: {
   
    currentStep(newVal, oldVal) {
      if (newVal > oldVal) {
        this.steps[oldVal].completed = true;
      }
    },
  // },
  
    
    // Reset dress selections when customer changes
     // Reset final dress when trial dresses change
    'form.trial_dresses': {
      handler(newTrialDresses) {
        // If final dress is no longer in trial dresses, clear it
        if (this.form.final_dress && !newTrialDresses.includes(this.form.final_dress)) {
          this.form.final_dress = null;
        }
        
        // If only one dress is selected in trial, auto-select it as final
        if (newTrialDresses.length === 1 && !this.form.final_dress) {
          this.form.final_dress = newTrialDresses[0];
        }
      },
      deep: true
    },
    
    // Reset dress selections when customer changes
    'form.customer_id': {
      handler(newCustomerId) {
        if (!newCustomerId) {
          this.form.trial_dresses = [];
          this.form.final_dress = null;
          this.dresses = [];
        } else {
          // Load customer's dresses when customer is selected
          this.loadCustomerDresses();
        }
      }
    }
  },
  
  mounted() {
    this.services = this.iservices;
    this.customers = this.icustomers;
    this.staff_members = this.members;
//  if (this.form.customer_id) {
//     this.searchDresses('', () => {});
//   }
    if (this.$page.props.user.account.default_tax) {
      this.tax = this.taxes.find(t => t.value == this.$page.props.user.account.default_tax);
      this.form.taxes = [{ ...this.tax }];
    }

    if (!this.$page.props.user.owner) {
      this.form.assigned_to = this.$page.props.user.id;
    }
  },
  methods: {

      handleTaxInvoiceUpload(event) {
    const file = event.target.files[0];
    if (!file) return;
    
    if (!file.type.match('image.*')) {
      alert(this.$t('Please select an image file.'));
      return;
    }
    
    this.form.tax_invoice = file;
  },
    openCamera(measurement) {
    this.activeMeasurement = measurement;
    this.cameraActive = true;
    
    // Initialize camera after modal is shown
    this.$nextTick(() => {
      this.initializeCamera();
    });
  },
  
  // Initialize camera access
  async initializeCamera() {
    try {
      this.mediaStream = await navigator.mediaDevices.getUserMedia({ 
        video: { facingMode: 'environment' } 
      });
      if (this.$refs.cameraVideo) {
        this.$refs.cameraVideo.srcObject = this.mediaStream;
      }
    } catch (error) {
      console.error('Error accessing camera:', error);
      alert(this.$t('Unable to access camera. Please check permissions.'));
      this.closeCamera();
    }
  },
  
  // Capture image from camera
  // captureImage() {
  //   if (!this.$refs.cameraVideo) return;
    
  //   const video = this.$refs.cameraVideo;
  //   const canvas = document.createElement('canvas');
  //   canvas.width = video.videoWidth;
  //   canvas.height = video.videoHeight;
  //   const ctx = canvas.getContext('2d');
  //   ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    
  //   // Convert to data URL
  //   const imageData = canvas.toDataURL('image/jpeg');
    
  //   // Set the image to the active measurement
  //   if (this.activeMeasurement) {
  //     this.form.physicalMeasurements[this.activeMeasurement].image = imageData;
  //        if (!this.form.order_photo) {
  //     this.form.order_photo = { image: null };
  //   }
  //   this.form.order_photo.image = imageData;

  //   }
    
  //   this.closeCamera();
  // },
  

  captureImage() {
  if (!this.$refs.cameraVideo) return;
  
  const video = this.$refs.cameraVideo;
  const canvas = document.createElement('canvas');
  canvas.width = video.videoWidth;
  canvas.height = video.videoHeight;
  const ctx = canvas.getContext('2d');
  ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
  
  // Convert to data URL
  const imageData = canvas.toDataURL('image/jpeg');
  
  // Set the image to the active measurement - FIXED VERSION
  if (this.activeMeasurement) {
    if (this.activeMeasurement === 'order_photo') {
      // Handle order_photo capture
      if (!this.form.order_photo) {
        this.form.order_photo = { image: null };
      }
      this.form.order_photo.image = imageData;
    } else {
      // Handle physical measurements (neck, shoulder, etc.)
      if (this.form.physicalMeasurements[this.activeMeasurement]) {
        this.form.physicalMeasurements[this.activeMeasurement].image = imageData;
      }
    }
  }
  
  this.closeCamera();
},
  // Close camera and clean up
  closeCamera() {
    if (this.mediaStream) {
      this.mediaStream.getTracks().forEach(track => track.stop());
      this.mediaStream = null;
    }
    this.cameraActive = false;
    this.activeMeasurement = null;
  },
  
  // Open file input for a specific measurement
  // openFileInput(measurement) {
  //   this.activeMeasurement = measurement;
  //   this.$refs[`${measurement}FileInput`].click();
  // },
  openFileInput(measurement) {
  this.activeMeasurement = measurement;
  
  // For order_photo, use the specific ref name
  const refName = measurement === 'order_photo' ? 'order_photoFileInput' : `${measurement}FileInput`;
  
  if (this.$refs[refName]) {
    this.$refs[refName].click();
  } else {
    console.error('File input ref not found:', refName, 'Available refs:', Object.keys(this.$refs));
  }
},
  // Handle file upload
  // handleFileUpload(event, measurement) {
  //   const file = event.target.files[0];
  //   if (!file) return;
    
  //   if (!file.type.match('image.*')) {
  //     alert(this.$t('Please select an image file.'));
  //     return;
  //   }
    
  //   const reader = new FileReader();
  //   reader.onload = (e) => {
  //     this.form.physicalMeasurements[measurement].image = e.target.result;
  //   };
  //   reader.readAsDataURL(file);
    
  //   // Reset the file input
  //   event.target.value = '';
  // },
  // Handle file upload
handleFileUpload(event, measurement) {
  const file = event.target.files[0];
  if (!file) return;
  
  if (!file.type.match('image.*')) {
    alert(this.$t('Please select an image file.'));
    return;
  }
  
  const reader = new FileReader();
  reader.onload = (e) => {
    console.log('File upload for:', measurement, 'Data:', e.target.result);
    
    if (measurement === 'order_photo') {
      // Ensure order_photo exists and set the image
      if (!this.form.order_photo) {
        this.form.order_photo = { image: null };
      }
      this.form.order_photo.image = e.target.result;
      console.log('Order photo updated:', this.form.order_photo);
    } else {
      // Handle physical measurements
      if (this.form.physicalMeasurements && this.form.physicalMeasurements[measurement]) {
        this.form.physicalMeasurements[measurement].image = e.target.result;
      }
    }
  };
  reader.readAsDataURL(file);
  
  // Reset the file input
  event.target.value = '';
},
  // Remove image from a measurement
  // removeImage(measurement) {
  //   this.form.physicalMeasurements[measurement].image = null;
  // },
  removeImage(measurement) {
  if (measurement === 'order_photo') {
    // Handle order_photo removal
    if (this.form.order_photo) {
      this.form.order_photo.image = null;
    }
  } else {
    // Handle physical measurements removal
    if (this.form.physicalMeasurements[measurement]) {
      this.form.physicalMeasurements[measurement].image = null;
    }
  }
},
     dataURLtoBlob(dataURL) {
    try {
      const arr = dataURL.split(',');
      const mime = arr[0].match(/:(.*?);/)[1];
      const bstr = atob(arr[1]);
      let n = bstr.length;
      const u8arr = new Uint8Array(n);
      
      while (n--) {
        u8arr[n] = bstr.charCodeAt(n);
      }
      
      return new Blob([u8arr], { type: mime });
    } catch (error) {
      console.error('Error converting data URL to blob:', error);
      return null;
    }
  },
//       addDress() {
//     if (!this.form.customer_id) {
//       this.$page.props.flash.error = this.$t('Please select a customer first');
//       return;
//     }
//     this.addDressModal = true;
//   },
  
//   createDress() {
//     this.$inertia.post(route('dresses.store'), {
//       ...this.newDress,
//       customer_id: this.form.customer_id
//     }, {
//       onSuccess: () => {
//         this.addDressModal = false;
//         this.searchDresses('', () => {});
//         this.newDress = {
//           code: '',
//           name: '',
//           description: '',
//           color: '',
//           fabric: '',
//           style: ''
//         };
//       }
//     });
//   },
  
//   dressChanged(dressId) {
//       if (!dressId) return;

//     this.form.dress_id = dressId;
//     // Optionally load dress measurements if needed
//     if (dressId) {
//       const dress = this.dresses.find(d => d.id === dressId);
//       if (dress && dress.measurements) {
//         // Apply dress measurements to form if needed
//       }
//     }
//   },
//   dressCreated(dress) {
//   // Add the new dress to the dresses list
//   this.dresses = [{ 
//     id: dress.id, 
//     code: dress.code, 
//     name: dress.name 
//   }, ...this.dresses];
  
//   // Select the newly created dress
//   this.dress = dress.id;
//   this.form.dress_id = dress.id;
  
//   this.addDressModal = false;
// },
//   searchDresses(search, loading) {
//     if (search) {
//       loading(true);
//       this.searchingDresses(loading, search, this);
//     } else if (this.form.customer_id) {
//       // Load customer's dresses when no search term
//       loading(true);
//       fetch(this.route('ajax.dresses') + `?customer_id=${this.form.customer_id}`).then(res => {
//         res.json().then(data => {
//           this.dresses = data;
//           loading(false);
//         });
//       });
//     }
//   },
    addDress() {
      if (!this.form.customer_id) {
        this.$page.props.flash.error = this.$t('Please select a customer first');
        return;
      }
      this.addDressModal = true;
    },
    
    dressCreated(dress) {
      // Add the new dress to the dresses list
      this.dresses = [{ 
        id: dress.id, 
        code: dress.code, 
        name: dress.name 
      }, ...this.dresses];
      
      // Automatically add new dress to trial dresses
      this.form.trial_dresses = [...this.form.trial_dresses, dress.id];
       // If this is the first dress, auto-select it as final
      if (this.form.trial_dresses.length === 1) {
        this.form.final_dress = dress.id;
      }
      this.addDressModal = false;
    },
    
    searchDresses(search, loading) {
      if (!this.form.customer_id) {
        this.dresses = [];
        if (loading) loading(false);
        return;
      }
      
      if (search) {
        loading(true);
        this.searchingDresses(loading, search, this);
      } else {
        // Load all customer's dresses when no search term
        loading(true);
        fetch(this.route('ajax.dresses') + `?customer_id=${this.form.customer_id}`).then(res => {
          res.json().then(data => {
            this.dresses = data;
            loading(false);
          });
        });
      }
    },
        loadCustomerDresses() {
      if (!this.form.customer_id) return;
      
      fetch(this.route('ajax.dresses') + `?customer_id=${this.form.customer_id}`)
        .then(res => res.json())
        .then(data => {
          this.dresses = data;
        })
        .catch(error => {
          console.error('Error loading dresses:', error);
          this.dresses = [];
        });
    },
    searchingDresses: debounce((loading, search, vm) => {
      const url = vm.route('ajax.dresses') + 
        `?search=${escape(search)}` + 
        (vm.form.customer_id ? `&customer_id=${vm.form.customer_id}` : '');
      
      fetch(url).then(res => {
        res.json().then(data => {
          vm.dresses = data;
          loading(false);
        });
      });
    }, 350),
  // searchingDresses: debounce((loading, search, vm) => {
  //   const url = vm.route('ajax.dresses') + 
  //     `?search=${escape(search)}` + 
  //     (vm.form.customer_id ? `&customer_id=${vm.form.customer_id}` : '');
    
  //   fetch(url).then(res => {
  //     res.json().then(data => {
  //       vm.dresses = data;
  //       loading(false);
  //     });
  //   });
  // }, 350),
   searchDresses(search, loading) {
      // This method is kept for v-select compatibility but does nothing
      // since we're loading all dresses at once
      if (loading) {
        loading(false);
      }
    },
    nextStep() {
      if (this.canProceedToNextStep) {
        // this.currentStep++;
           if (this.currentStep === 1) { // After services step
        if (this.skipPhysicalMeasurements && this.skipCustomization) {
          // Skip both measurements and customization
          this.currentStep = 4; // Go directly to Taxes & Discounts
        } else if (this.skipPhysicalMeasurements) {
          // Skip measurements only
          this.currentStep = 3; // Go to Customization
        } else if (this.skipCustomization) {
          // Skip customization only
          this.currentStep = 4; // Go to Taxes & Discounts after measurements
        } else {
          // Don't skip anything
          this.currentStep++;
        }
      } else {
        // Normal step progression
        this.currentStep++;
      }
      } else {
        this.showStepError();
      }
    },
    prevStep() {
      this.currentStep--;
    },
    goToStep(index) {
      if (this.isStepCompleted(index) || index < this.currentStep) {
        this.currentStep = index;
      }
    },
    showStepError() {
      switch (this.currentStep) {
        case 0:
          if (!this.form.customer_id) {
            this.$page.props.errors.customer_id = this.$t('Customer is required');
          }
          if (!this.form.delivery_date) {
            this.$page.props.errors.delivery_date = this.$t('Delivery date is required');
          }
          break;
        case 1:
          if (this.form.services.length === 0) {
            this.$page.props.errors.services = this.$t('At least one service is required');
          }
          break;
        case 2:
          if (!Object.values(this.form.physicalMeasurements).some(m => m.enabled)) {
            this.$page.props.errors.physicalMeasurements = this.$t('At least one measurement is required');
          }
          break;
      }
    },
    addCustomer() {
      this.addC = true;
    },
    updateCustomer(c) {
      const customer = { id: c.id, value: c.id, label: c.name, measurements: [] };
      this.customerChanged(customer);
      this.customers = [customer, ...this.customers];
      this.addC = false;
    },
    addToOrder(s) {
      const measurements = this.getServiceMeasurements(s.id);
      this.form.services.push({
        ...s,
        service_id: s.id,
        qty: 1,
        price: s.price || 0,
        measurement_id: measurements && measurements.length ? measurements[0].id : null,
      });
      this.service = null;
    },
    calculateTax(tax, compound = false) {
      if (compound) {
        return (this.totalAmount - this.discountAmount + this.nonCompoundTaxesAmount) * (parseFloat(tax.rate) / 100);
      }
      return (this.totalAmount - this.discountAmount) * (parseFloat(tax.rate) / 100);
    },
    updateCustomerMeasurement(m) {
      this.form.customer = {
        ...this.form.customer,
        measurements: [...this.form.customer.measurements, m]
      };

      const services = this.form.services.map(s => {
        if (s.service_id == m.service_id) {
          s.measurement_id = m.id;
        }
        return s;
      });

      this.$nextTick(() => {
        this.form.services = [...services];
        this.addMM = false;
      });
    },
    addMeasurement(sid) {
      const service = this.services.find(os => os.id == sid);
      if (service && this.customer) {
        const serviceData = {
          label: service.name,
          value: service.id,
          measurement_fields: service.measurement_fields
        };
        const name = `${this.customer.label}'s ${service.label}`;
        this.ddData = { name, service: serviceData, customer: this.customer };
        this.addMM = true;
      } else {
        this.$page.props.flash.error = this.$t('Please select the customer first');
      }
    },
    getServiceMeasurements(sid) {
      if (this.form.customer) {
        return this.form.customer.measurements.filter(m => m.service_id == sid);
      }
      return [];
    },
    deleteService(si) {
      this.form.services.splice(si, 1);
    },
    staffChanged(s) {
      this.staff = s ? s : null;
      this.form.assigned_to = s ? s.value : null;
    },
    priorityChanged(p) {
      this.priority = p ? p : null;
      this.form.priority = p ? p.value : null;
    },
    customerChanged(c) {
      this.customer = c ? c : null;
      this.form.customer = c ? c : null;
      this.form.customer_id = c ? c.value : null;

      // Reset measurements when customer changes
      this.form.services = this.form.services.map(s => {
        s.measurement_id = null;
        return s;
      });
    },
    searchCustomers(search, loading) {
      if (search) {
        loading(true);
        this.searchingCustomers(loading, search, this);
      }
    },
    searchingCustomers: debounce((loading, search, vm) => {
      fetch(vm.route('ajax.customers') + '?measurements=1&search=' + escape(search)).then(res => {
        res.json().then(data => (vm.customers = data));
        loading(false);
      });
    }, 350),
    searchServices(search, loading) {
      if (search) {
        loading(true);
        this.searchingServices(loading, search, this);
      }
    },
    searchingServices: debounce((loading, search, vm) => {
      fetch(vm.route('ajax.services') + '?full=1&search=' + escape(search)).then(res => {
        res.json().then(data => (vm.services = data));
        loading(false);
      });
    }, 350),
    searchStaff(search, loading) {
      if (search) {
        loading(true);
        this.searchingStaff(loading, search, this);
      }
    },
    searchingStaff: debounce((loading, search, vm) => {
      fetch(vm.route('ajax.staff') + '?search=' + escape(search)).then(res => {
        res.json().then(data => (vm.staff_members = data));
        loading(false);
      });
    }, 350),
    submit() {
         // Add dress validation
      if (this.form.trial_dresses.length === 0) {
        this.$page.props.errors.trial_dresses = this.$t('At least one trial dress is required');
        this.sending = false;
        return;
      }

      if (!this.form.final_dress) {
        this.$page.props.errors.final_dress = this.$t('Final dress selection is required');
        this.sending = false;
        return;
      }
      if (!this.form.acknowledged) {
        this.$page.props.errors.acknowledged = this.$t('You must acknowledge the terms to submit the order');
        this.sending = false;
        return;
      }

      if (!this.form.signature) {
        this.$page.props.errors.signature = this.$t('Signature is required');
        this.sending = false;
        return;
      }

      if (!this.form.signed_by) {
        this.$page.props.errors.signed_by = this.$t('Name is required for signature');
        this.sending = false;
        return;
      }
      this.sending = true;
      const data = new FormData();
      // Add dress data to form
      data.append('trial_dresses', JSON.stringify(this.form.trial_dresses));
      data.append('final_dress', this.form.final_dress);
      // Helper function to properly format values
      const formatValue = (value) => {
        if (typeof value === 'boolean') return value ? '1' : '0';
        if (value === null || value === undefined) return '';
        return value;
      };
     if (this.form.signature) {
  // Convert data URL to blob
  const blob = this.dataURLtoBlob(this.form.signature);
  data.append('signature', blob, 'signature.png');
}

// Signed by
data.append('signed_by', this.form.signed_by || '');
      // Add basic form fields
      const basicFields = [
        'reference', 'customer_id', 'assigned_to', 'delivery_date',
        'status', 'note', 'discount', 'photo', 'measurement_image'
      ];

      basicFields.forEach(key => {
        data.append(key, formatValue(this.form[key]));
      });
  const dateFields = [
    'order_date', 'size_date', 'prova_date', 
    'dress_order_before_date', 'dress_order_after_date', 
    'delivery_date'
  ];
  
  dateFields.forEach(key => {
    if (this.form[key]) {
      data.append(key, this.form[key]);
    }
  });
    if (this.form.order_photo && this.form.order_photo.image) {
    if (this.form.order_photo.image instanceof File) {
      // It's a file upload
      data.append('order_photo', this.form.order_photo.image);
    } else if (typeof this.form.order_photo.image === 'string' && this.form.order_photo.image.startsWith('data:image')) {
      // It's a base64 image from camera capture
      const blob = this.dataURLtoBlob(this.form.order_photo.image);
      data.append('order_photo', blob, 'order_photo.png');
    }
  }

  // Add tax_invoice
  if (this.form.tax_invoice instanceof File) {
    data.append('tax_invoice', this.form.tax_invoice);
  }
      // Handle priority separately
      data.append('priority', this.form.priority ? this.form.priority.value : '');

      // Add services
      this.form.services.forEach((service, index) => {
        Object.entries(service).forEach(([key, value]) => {
          if (key !== 'measurement_id' || value) { // Only include measurement_id if it has a value
            data.append(`services[${index}][${key}]`, formatValue(value));
          }
        });
      });

      // Add taxes
      this.form.taxes.forEach((tax, index) => {
        Object.entries(tax).forEach(([key, value]) => {
          data.append(`taxes[${index}][${key}]`, formatValue(value));
        });
      });
      // Add physical measurements
      Object.entries(this.form.physicalMeasurements).forEach(([name, measurement]) => {
        if (measurement.enabled) {
          data.append(`physicalMeasurements[${name}][value]`, measurement.value);
          data.append(`physicalMeasurements[${name}][notes]`, measurement.notes);
          if (measurement.image) {
            data.append(`physicalMeasurements[${name}][image]`, measurement.image);
          }
        }
      });

      // Add measurement sections enabled status
      Object.entries(this.form.measurementSections).forEach(([section, config]) => {
        data.append(`measurementSections[${section}][enabled]`, formatValue(config.enabled));
      });

      // Process accessories - ensure proper boolean values
      Object.entries(this.form.accessories).forEach(([name, accessory]) => {
        data.append(`accessories[${name}][selected]`, formatValue(accessory.selected));
        if (accessory.details) {
          data.append(`accessories[${name}][details]`, accessory.details);
        }
      });

      // Process all measurement sections
      const measurementSections = {
        neckline: this.form.neckline,
        illusionNeckline: this.form.illusionNeckline,
        sleeves: this.form.sleeves,
        offShoulder: this.form.offShoulder
      };

      Object.entries(measurementSections).forEach(([section, values]) => {
        Object.entries(values).forEach(([key, value]) => {
          // Skip empty details fields
          if (key.endsWith('Details') && !value) return;
          // Skip empty remarks
          if (key === 'remarks' && !value) return;

          data.append(`${section}[${key}]`, formatValue(value));
        });
      });

 
// Handle nested objects properly
const serializeNested = (prefix, obj) => {
  Object.entries(obj).forEach(([key, value]) => {
    if (value !== null && value !== undefined) {
      const fullKey = `${prefix}[${key}]`;
      if (typeof value === 'object' && !(value instanceof File)) {
        serializeNested(fullKey, value);
      } else {
        data.append(fullKey, value);
      }
    }
  });
};

// Serialize physical measurements
serializeNested('physicalMeasurements', this.form.physicalMeasurements);

// Handle file uploads separately
Object.entries(this.form.physicalMeasurements).forEach(([name, measurement]) => {
  if (measurement.image instanceof File) {
    data.append(`physicalMeasurements[${name}][image]`, measurement.image);
  }
});
      this.$inertia.post(this.route('orders.store'), data, {
        onFinish: () => {
          this.sending = false;
        },
        onError: (errors) => {
          console.error('Submission error:', errors);
        },
      });
    },
  },
  dataURLtoBlob(dataURL) {
    const arr = dataURL.split(',');
    const mime = arr[0].match(/:(.*?);/)[1];
    const bstr = atob(arr[1]);
    let n = bstr.length;
    const u8arr = new Uint8Array(n);

    while (n--) {
      u8arr[n] = bstr.charCodeAt(n);
    }

    return new Blob([u8arr], { type: mime });
  }
};
</script>