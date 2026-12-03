<script setup lang="ts">
/**
 * Shared Edit Asset Form component supporting single asset updates (inside DetailAssetModal tab)
 * and bulk edits (inside EditAssetModal) with status/condition validation rules.
 */
import { computed } from 'vue';
import { useEditAssetForm, type EditAssetProjectOption } from '@/composables/useEditAssetForm';
import AssetMainSection from './AssetMainSection.vue';
import AssetDocumentsSection from './AssetDocumentsSection.vue';

interface Props {
  active: boolean;
  items: any[];
  lot: any;
  barang: any;
  locations: any[];
  floors?: any[];
  rooms?: any[];
  projects?: EditAssetProjectOption[];
  users?: { id: number; name: string; employee_id?: string }[];
}

const props = defineProps<Props>();
const emit = defineEmits<{
  (e: 'saved'): void;
  (e: 'submitting', value: boolean): void;
}>();

const {
  form,
  errors,
  isSingle,
  selectedItem,
  isVehicle,
  isComp,
  isSoft,
  arrNeedApproval,
  isBorrowedUnit,
  isBorrowingTypeDisabled,
  isKondisiDisabled,
  isDocumentDisabled,
  isBodBocFieldVisible,
  canShowAssignToLocation,
  bodBocDecisionType,
  hasImage,
  isProcessing,
  projectOptions,
  getStatusLabel,
  getConditionLabel,
  getClassificationLabel,
  getBurdenLabel,
  handleAssignToLocationSelect,
  resetModalState,
  handleFileUpload,
  handleDeletePhoto,
  triggerInputById,
  validateAndAssignDoc,
  handleToggleBodBocDecision,
  openFileOrMedia,
  viewImageInNewTab,
  handleSubmit,
} = useEditAssetForm({
  active: computed(() => props.active),
  items: computed(() => props.items),
  lot: computed(() => props.lot),
  barang: computed(() => props.barang),
  projects: computed(() => props.projects || []),
  onSaved: () => emit('saved'),
  onSubmitting: (val) => emit('submitting', val),
});

defineExpose({
  submitForm: handleSubmit,
  handleSubmit,
  resetFormState: resetModalState,
  isProcessing,
  isSingle,
  isVehicle,
  form,
  errors,
  handleAssignToLocationSelect,
  isBodBocFieldVisible,
  bodBocDecisionType,
  handleToggleBodBocDecision,
});
</script>

<template>
  <div class="space-y-6">
    <AssetMainSection
      :form="form"
      :errors="errors"
      :is-single="isSingle"
      :selected-item="selectedItem"
      :is-comp="isComp"
      :is-vehicle="isVehicle"
      :is-soft="isSoft"
      :can-show-assign-to-location="canShowAssignToLocation"
      :is-kondisi-disabled="isKondisiDisabled"
      :is-borrowed-unit="isBorrowedUnit"
      :is-borrowing-type-disabled="isBorrowingTypeDisabled"
      :locations="locations"
      :project-options="projectOptions"
      :users="users || []"
      :has-image="hasImage"
      :get-status-label="getStatusLabel"
      :get-condition-label="getConditionLabel"
      :get-classification-label="getClassificationLabel"
      :get-burden-label="getBurdenLabel"
      :handle-assign-to-location-select="handleAssignToLocationSelect"
      :handle-file-upload="handleFileUpload"
      :handle-delete-photo="handleDeletePhoto"
      :view-image-in-new-tab="viewImageInNewTab"
      :trigger-file-input="() => triggerInputById('edit-asset-photo-upload')"
    />

    <AssetDocumentsSection
      :form="form"
      :errors="errors"
      :is-document-disabled="isDocumentDisabled"
      :is-bod-boc-field-visible="isBodBocFieldVisible"
      :bod-boc-decision-type="bodBocDecisionType"
      :arr-need-approval="arrNeedApproval"
      :trigger-memo-file-input="() => triggerInputById('edit-asset-memo-upload')"
      :trigger-lost-doc-file-input="() => triggerInputById('edit-asset-lost-doc-upload')"
      :trigger-bod-boc-file-input="() => triggerInputById('edit-asset-bod-boc-doc-upload')"
      :trigger-bod-boc-disapproval-file-input="() => triggerInputById('edit-asset-bod-boc-disapproval-doc-upload')"
      :handle-memo-upload="(e: any) => validateAndAssignDoc(e, 'memo_file', 'memo_file_name')"
      :handle-lost-doc-upload="(e: any) => validateAndAssignDoc(e, 'lost_doc_file', 'lost_doc_file_name')"
      :handle-bod-boc-file-upload="(e: any) => validateAndAssignDoc(e, 'bod_boc_approval_file', 'bod_boc_approval_file_name')"
      :handle-bod-boc-disapproval-file-upload="(e: any) => validateAndAssignDoc(e, 'bod_boc_disapproval_file', 'bod_boc_disapproval_file_name')"
      :handle-toggle-bod-boc-decision="handleToggleBodBocDecision"
      :view-memo-in-new-tab="() => openFileOrMedia(form.memo_file, selectedItem?.memo_url)"
      :view-lost-doc-in-new-tab="() => openFileOrMedia(form.lost_doc_file, selectedItem?.lost_doc_url)"
      :view-bod-boc-in-new-tab="() => openFileOrMedia(form.bod_boc_approval_file, selectedItem?.bod_boc_approval_url)"
      :view-bod-boc-disapproval-in-new-tab="() => openFileOrMedia(form.bod_boc_disapproval_file, selectedItem?.bod_boc_disapproval_url)"
    />
  </div>
</template>
