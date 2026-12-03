<script setup lang="ts">
/**
 * Mobile-optimized Manual Assignment (LT) tab inside ScanResult.
 * Uses single-column white cards matching ScanAssetDetailTab / ScanEditAssetTab / ScanOpnameTab,
 * with StatusBadge sized identically to Opname and Proof of Handover matching Photo input layout.
 */
import { computed, h, onMounted, reactive, ref, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { router, usePage } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { Camera, ChevronDown, Loader2, ShieldAlert, Trash2 } from 'lucide-vue-next';
import { Button } from '@/Components/ui/button';
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu';
import { Field, FieldLabel, FieldContent, FieldError } from '@/Components/ui/field';
import Combobox from '@/Components/Combobox.vue';
import LocationCombobox from '@/Components/LocationCombobox.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import type { ManualRequestFormState } from '@/Pages/Smart/Admin/Requests/ActiveRequests/Modals/ManualRequest/RequestInfoSection.vue';
import { useManualLtOptions } from '@/composables/useManualLtOptions';
import { compressImageIfNeeded } from '@/utils/imageCompressor';
import { formatItemDisplayName, formatLocation } from '@/lib/utils';

interface Props {
  asset: any;
  locations?: any[];
  users?: { id: number; name: string; employee_id?: string }[];
}

const props = defineProps<Props>();
const emit = defineEmits<{
  (e: 'cancel'): void;
  (e: 'success'): void;
}>();

const { t } = useI18n();
const page = usePage();

const formFileInput = ref<HTMLInputElement | null>(null);
const proofPhotoInput = ref<HTMLInputElement | null>(null);
const proofCameraInput = ref<HTMLInputElement | null>(null);
const proofObjectUrl = ref<string | null>(null);
const formFileObjectUrl = ref<string | null>(null);

const getTodayIsoDate = (): string => {
  const now = new Date();
  return `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
};

const isSoft = computed(() => {
  const catCode = String(props.asset?.barang_category_code || props.asset?.model_category_code || '').toUpperCase();
  const cat = String(props.asset?.barang_category || props.asset?.model_category || '').toLowerCase();
  return catCode === 'SOFT' || cat === 'software' || cat === 'soft';
});

const assignmentIneligibilityReason = computed<string | null>(() => {
  const a = props.asset;
  if (!a || isSoft.value) return t('scanner.assignmentNotAllowed');
  if (a.active_status !== 'aktif' || Boolean(a.approval_status)) {
    return t('scanner.assignmentNotAllowedInactiveOrPending');
  }
  if (String(a.status || '').toLowerCase() !== 'tersedia') {
    return t('scanner.assignmentNotAllowedNotAvailable');
  }
  const bType = String(a.borrowing_type || a.type || '').toLowerCase();
  if (bType !== 'lt') {
    return t('scanner.assignmentNotAllowedNotLt');
  }
  return null;
});

const isAssignmentAllowed = computed(() => assignmentIneligibilityReason.value === null);

const brandAndName = computed(() => {
  const brand = props.asset?.barang_brand || props.asset?.model_brand || '';
  const name = props.asset?.barang_nama || props.asset?.model_name || '';
  return formatItemDisplayName({
    brand: brand && brand !== '-' ? brand : '',
    name: name && name !== '-' ? name : '',
    number: props.asset?.number || '-',
  });
});

const isSubmitting = ref(false);
const errors = ref<Record<string, string>>({});

const form = reactive<ManualRequestFormState>({
  request_type: 'lt',
  user_id: null,
  utilization: 'corporate',
  org_id: null,
  project_id: null,
  approver_id: null,
  form_file: null,
  form_file_name: '',
  reasoning: '',
  date: '',
  start_date: getTodayIsoDate(),
  end_date: '',
  handover_method: 'pickup',
  handover_location_id: props.asset?.location_id ?? null,
  asset_location_id: null,
  handover_proof: null,
  handover_proof_name: '',
});

const {
  effectiveLocations,
  effectiveEmployees,
  departments,
  projects,
  approverCandidates,
  loadingUserOptions,
  loadingApproverOptions,
  fetchBaseOptionsIfNeeded,
  handleUserChange,
  handleUtilizationChange,
  handleDepartmentChange,
  handleProjectChange,
} = useManualLtOptions({
  form,
  errors,
  locationsProp: () => props.locations,
  usersProp: () => props.users,
});

onMounted(() => {
  if (isAssignmentAllowed.value) {
    void fetchBaseOptionsIfNeeded();
  }
});

watch(
  () => props.asset?.id,
  () => {
    form.handover_location_id = props.asset?.location_id ?? null;
    errors.value = {};
  }
);

watch(() => form.start_date, (val) => {
  if (val && errors.value.start_date) delete errors.value.start_date;
});

watch(() => form.reasoning, () => {
  if (errors.value.reasoning) delete errors.value.reasoning;
});

const handleFormFileChange = (e: Event) => {
  const target = e.target as HTMLInputElement;
  const file = target.files?.[0];
  if (!file) return;

  const validTypes = ['application/pdf', 'image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
  if (!validTypes.includes(file.type)) {
    toast.error(t('fulfillment.manualRequest.invalidFileFormat'));
    target.value = '';
    return;
  }
  if (file.size > 2 * 1024 * 1024) {
    toast.error(t('fulfillment.manualRequest.fileTooLarge2Mb'));
    target.value = '';
    return;
  }

  if (formFileObjectUrl.value) URL.revokeObjectURL(formFileObjectUrl.value);
  formFileObjectUrl.value = URL.createObjectURL(file);
  form.form_file = file;
  form.form_file_name = file.name;
  delete errors.value.form_file;
  target.value = '';
};

const clearFormFile = () => {
  if (formFileObjectUrl.value) {
    URL.revokeObjectURL(formFileObjectUrl.value);
    formFileObjectUrl.value = null;
  }
  form.form_file = null;
  form.form_file_name = '';
  if (formFileInput.value) formFileInput.value.value = '';
};

const viewFormFile = () => {
  if (formFileObjectUrl.value) {
    window.open(formFileObjectUrl.value, '_blank');
  }
};

const handleProofUpload = async (e: Event) => {
  const target = e.target as HTMLInputElement;
  const rawFile = target.files?.[0];
  if (!rawFile) return;

  const allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'application/pdf'];
  const isAllowed =
    allowedMimes.includes(rawFile.type) ||
    rawFile.type.startsWith('image/') ||
    rawFile.name.toLowerCase().endsWith('.pdf');

  if (!isAllowed) {
    toast.error(t('fulfillment.invalidProofFormat'));
    target.value = '';
    return;
  }
  if (rawFile.size > 5 * 1024 * 1024) {
    toast.error(t('fulfillment.proofTooLarge'));
    target.value = '';
    return;
  }

  try {
    let finalFile = rawFile;
    if (rawFile.type.startsWith('image/')) {
      finalFile = await compressImageIfNeeded(rawFile, { maxSizeBytes: 2 * 1024 * 1024 });
    }
    if (proofObjectUrl.value) URL.revokeObjectURL(proofObjectUrl.value);
    proofObjectUrl.value = URL.createObjectURL(finalFile);
    form.handover_proof = finalFile;
    form.handover_proof_name = finalFile.name;
    delete errors.value.handover_proof;
  } catch (err) {
    console.error('Failed to process handover proof:', err);
    toast.error(t('scanner.processImageFailed'));
  } finally {
    target.value = '';
  }
};

const clearProofFile = () => {
  if (proofObjectUrl.value) {
    URL.revokeObjectURL(proofObjectUrl.value);
    proofObjectUrl.value = null;
  }
  form.handover_proof = null;
  form.handover_proof_name = '';
  if (proofPhotoInput.value) proofPhotoInput.value.value = '';
  if (proofCameraInput.value) proofCameraInput.value.value = '';
};

const viewProofFile = () => {
  if (proofObjectUrl.value) {
    window.open(proofObjectUrl.value, '_blank');
  }
};

const validateForm = (): boolean => {
  const nextErrors: Record<string, string> = {};

  if (!form.user_id) nextErrors.user_id = t('fulfillment.manualRequest.requesterRequired');
  if (form.utilization === 'corporate' && !form.org_id) {
    nextErrors.org_id = t('fulfillment.manualRequest.departmentRequired');
  }
  if (form.utilization === 'project' && !form.project_id) {
    nextErrors.project_id = t('fulfillment.manualRequest.projectRequired');
  }
  if (!form.approver_id) {
    nextErrors.approver_id =
      form.utilization === 'project'
        ? t('fulfillment.manualRequest.pmRequired')
        : t('fulfillment.manualRequest.dmRequired');
  }
  if (!form.start_date) nextErrors.start_date = t('fulfillment.manualRequest.startDateRequired');
  if (!form.handover_location_id) {
    nextErrors.handover_location_id = t('fulfillment.manualRequest.handoverLocationRequired');
  }
  if (!form.asset_location_id) {
    nextErrors.asset_location_id = t('fulfillment.manualRequest.assetLocationRequired');
  }

  errors.value = nextErrors;
  return Object.keys(nextErrors).length === 0;
};

const handleSubmit = () => {
  if (isSubmitting.value || !isAssignmentAllowed.value || !props.asset?.id) return;
  if (!validateForm()) {
    toast.error(t('common.modals.formInvalid'));
    return;
  }

  const payload: Record<string, any> = {
    request_type: 'lt',
    user_id: form.user_id,
    approver_id: form.approver_id,
    utilization: form.utilization,
    org_id: form.utilization === 'corporate' ? form.org_id : null,
    project_id: form.utilization === 'project' ? form.project_id : null,
    reasoning: form.reasoning.trim() || null,
    handover_method: form.handover_method,
    handover_location_id: form.handover_location_id,
    asset_location_id: form.asset_location_id,
    start_date: form.start_date,
    items: [{ asset_id: props.asset.id, reasoning: null }],
  };

  if (form.form_file) {
    payload.form_file = form.form_file;
  }
  if (form.handover_proof) {
    payload.handover_proof = form.handover_proof;
  }

  isSubmitting.value = true;
  router.post('/smart/requests/manual', payload, {
    forceFormData: true,
    preserveScroll: true,
    onFinish: () => {
      isSubmitting.value = false;
    },
    onSuccess: (respPage: any) => {
      if ((page.props as any).flash) {
        (page.props as any).flash.success = null;
      }
      const createdRequest = respPage?.props?.flash?.created_request;
      if (createdRequest?.target_url || createdRequest?.number) {
        const targetUrl = createdRequest.target_url || `/smart/requests/${createdRequest.number}`;
        toast.success(
          h('span', [
            t('fulfillment.manualRequest.submitSuccess'),
            h(
              'a',
              {
                href: targetUrl,
                class: 'underline font-semibold text-primary hover:text-primary/80 transition-colors cursor-pointer',
                onClick: (e: MouseEvent) => {
                  e.preventDefault();
                  router.visit(targetUrl);
                },
              },
              t('fulfillment.manualRequest.seeHere')
            ),
          ])
        );
      } else {
        toast.success(t('fulfillment.manualRequest.submitSuccess'));
      }
      emit('success');
    },
    onError: (backendErrors: Record<string, string>) => {
      errors.value = { ...errors.value, ...backendErrors };
      const firstKey = Object.keys(backendErrors)[0];
      toast.error(backendErrors[firstKey] || t('fulfillment.manualRequest.submitFailed'));
    },
  });
};

defineExpose({ handleUserChange });
</script>

<template>
  <div class="space-y-4 pb-8">
    <!-- Card 1: Scanned Asset Summary (White Card, Opname-sized StatusBadge) -->
    <div class="bg-card rounded-2xl border border-border overflow-hidden shadow-sm">
      <div class="px-4 py-3 border-b border-border bg-muted/20 flex items-center justify-between">
        <h3 class="text-xs font-bold text-foreground uppercase tracking-wider">
          {{ t('scanner.assignmentLockedAsset') }}
        </h3>
      </div>

      <div class="p-4 space-y-3.5 text-sm">
        <!-- Status (Matches Opname StatusBadge row) -->
        <div class="flex justify-between items-start gap-4">
          <span class="text-muted-foreground font-medium shrink-0">{{ t('scanner.status') }}</span>
          <StatusBadge
            :active-status="asset?.active_status"
            :status="asset?.status"
            :proposed-status="asset?.proposed_status"
            :approval-status="asset?.approval_status"
          />
        </div>

        <!-- Asset Number -->
        <div class="flex justify-between items-start gap-4">
          <span class="text-muted-foreground font-medium shrink-0">{{ t('scanner.assetNumber') }}</span>
          <span class="font-mono font-semibold text-foreground text-right">{{ asset?.number }}</span>
        </div>

        <!-- Brand & Name (+ Spec) -->
        <div class="flex justify-between items-start gap-4">
          <span class="text-muted-foreground font-medium shrink-0">{{ t('scanner.itemName') }}</span>
          <div class="text-right">
            <div class="font-semibold text-foreground">{{ brandAndName }}</div>
            <p v-if="asset?.specification && asset.specification !== '-'" class="text-xs text-muted-foreground mt-0.5 break-words">
              {{ asset.specification }}
            </p>
          </div>
        </div>

        <!-- Current Location -->
        <div class="flex justify-between items-start gap-4">
          <span class="text-muted-foreground font-medium shrink-0">{{ t('scanner.location') }}</span>
          <span class="text-foreground font-semibold text-right">
            {{ formatLocation(asset?.location, asset?.floor, asset?.room) }}
          </span>
        </div>

        <!-- Borrowing Type -->
        <div v-if="asset?.borrowing_type" class="flex justify-between items-start gap-4">
          <span class="text-muted-foreground font-medium shrink-0">{{ t('scanner.borrowingType') }}</span>
          <span class="text-foreground font-semibold text-right uppercase">
            {{ String(asset.borrowing_type).toUpperCase() }}
          </span>
        </div>
      </div>
    </div>

    <!-- Ineligible Asset Notice -->
    <div
      v-if="!isAssignmentAllowed"
      class="bg-card border border-border rounded-2xl p-4 text-sm text-muted-foreground flex items-start gap-2.5 shadow-sm"
    >
      <ShieldAlert class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" />
      <p>{{ assignmentIneligibilityReason }}</p>
    </div>

    <!-- Single-Column Mobile Assignment (LT) Form -->
    <form v-else @submit.prevent="handleSubmit" class="space-y-4">
      <!-- Card 2: Request / Assignment Information -->
      <div class="bg-card rounded-2xl border border-border overflow-hidden shadow-sm">
        <div class="px-4 py-3 border-b border-border bg-muted/20 flex items-center justify-between">
          <h3 class="text-xs font-bold text-foreground uppercase tracking-wider">
            {{ t('fulfillment.manualRequest.sectionRequestInfo') }}
          </h3>
        </div>

        <div class="p-4 space-y-3.5">
          <!-- 1. Requestor / Borrower Name -->
          <Field :data-invalid="!!errors.user_id || undefined">
            <FieldLabel>
              <span>{{ t('fulfillment.manualRequest.requesterName') }}<span class="text-rose-500">*</span></span>
            </FieldLabel>
            <FieldContent>
              <Combobox
                :model-value="form.user_id"
                :options="effectiveEmployees"
                :placeholder="t('fulfillment.manualRequest.selectRequester')"
                :search-placeholder="t('fulfillment.manualRequest.searchEmployee')"
                :default-label="t('fulfillment.manualRequest.selectRequester')"
                :error="!!errors.user_id"
                width-class="w-full"
                bg-class="bg-background h-10"
                :limit="50"
                @update:model-value="(val) => handleUserChange(val ? Number(val) : null)"
              />
            </FieldContent>
            <FieldError v-if="errors.user_id">{{ errors.user_id }}</FieldError>
          </Field>

          <!-- 2. Utilization -->
          <Field :data-invalid="!!errors.utilization || undefined">
            <FieldLabel>
              <span>{{ t('fulfillment.manualRequest.utilization') }}<span class="text-rose-500">*</span></span>
            </FieldLabel>
            <FieldContent>
              <DropdownMenu>
                <DropdownMenuTrigger as-child>
                  <Button
                    type="button"
                    variant="outline"
                    class="w-full justify-between rounded-xl font-normal h-10 px-4 bg-background"
                    :class="[errors.utilization ? 'border-destructive' : '']"
                  >
                    {{ form.utilization === 'project' ? t('fulfillment.manualRequest.utilizationProject') : t('fulfillment.manualRequest.utilizationCorporate') }}
                    <ChevronDown class="w-4 h-4 opacity-50" />
                  </Button>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="start" class="w-(--reka-dropdown-menu-trigger-width) min-w-(--reka-dropdown-menu-trigger-width) rounded-xl z-[1001]">
                  <DropdownMenuItem @select="handleUtilizationChange('corporate')">
                    {{ t('fulfillment.manualRequest.utilizationCorporate') }}
                  </DropdownMenuItem>
                  <DropdownMenuItem @select="handleUtilizationChange('project')">
                    {{ t('fulfillment.manualRequest.utilizationProject') }}
                  </DropdownMenuItem>
                </DropdownMenuContent>
              </DropdownMenu>
            </FieldContent>
            <FieldError v-if="errors.utilization">{{ errors.utilization }}</FieldError>
          </Field>

          <!-- 3. Department (Corporate) or Project (Project) -->
          <Field v-if="form.utilization === 'corporate'" :data-invalid="!!errors.org_id || undefined">
            <FieldLabel>
              <span>{{ t('fulfillment.manualRequest.department') }}<span class="text-rose-500">*</span></span>
            </FieldLabel>
            <FieldContent>
              <Combobox
                :model-value="form.org_id"
                :options="departments"
                :placeholder="t('fulfillment.manualRequest.selectDepartment')"
                :default-label="t('fulfillment.manualRequest.selectDepartment')"
                :disabled="!form.user_id || loadingUserOptions"
                :error="!!errors.org_id"
                width-class="w-full"
                bg-class="bg-background h-10"
                @update:model-value="(val) => handleDepartmentChange(val ? Number(val) : null)"
              />
            </FieldContent>
            <FieldError v-if="errors.org_id">{{ errors.org_id }}</FieldError>
          </Field>

          <Field v-else :data-invalid="!!errors.project_id || undefined">
            <FieldLabel>
              <span>{{ t('fulfillment.manualRequest.project') }}<span class="text-rose-500">*</span></span>
            </FieldLabel>
            <FieldContent>
              <Combobox
                :model-value="form.project_id"
                :options="projects"
                :placeholder="t('fulfillment.manualRequest.selectProject')"
                :default-label="t('fulfillment.manualRequest.selectProject')"
                :disabled="!form.user_id || loadingUserOptions"
                :error="!!errors.project_id"
                width-class="w-full"
                bg-class="bg-background h-10"
                @update:model-value="(val) => handleProjectChange(val ? Number(val) : null)"
              />
            </FieldContent>
            <FieldError v-if="errors.project_id">{{ errors.project_id }}</FieldError>
          </Field>

          <!-- 4. DM / PM -->
          <Field :data-invalid="!!errors.approver_id || undefined">
            <FieldLabel>
              <span>
                {{ form.utilization === 'project' ? t('fulfillment.manualRequest.pm') : t('fulfillment.manualRequest.dm') }}
                <span class="text-rose-500">*</span>
              </span>
            </FieldLabel>
            <FieldContent>
              <Combobox
                :model-value="form.approver_id"
                :options="approverCandidates"
                :placeholder="form.utilization === 'project' ? t('fulfillment.manualRequest.selectPm') : t('fulfillment.manualRequest.selectDm')"
                :search-placeholder="t('fulfillment.manualRequest.searchEmployee')"
                :default-label="form.utilization === 'project' ? t('fulfillment.manualRequest.selectPm') : t('fulfillment.manualRequest.selectDm')"
                :disabled="loadingUserOptions || loadingApproverOptions || (form.utilization === 'corporate' ? !form.org_id : !form.project_id)"
                :error="!!errors.approver_id"
                width-class="w-full"
                bg-class="bg-background h-10"
                :limit="50"
                @update:model-value="(val) => { form.approver_id = val ? Number(val) : null; delete errors.approver_id; }"
              />
            </FieldContent>
            <FieldError v-if="errors.approver_id">{{ errors.approver_id }}</FieldError>
          </Field>

          <!-- 5. Start Date -->
          <Field :data-invalid="!!errors.start_date || undefined">
            <FieldLabel for="scan-assignment-start-date">
              <span>{{ t('fulfillment.manualRequest.startDate') }}<span class="text-rose-500">*</span></span>
            </FieldLabel>
            <FieldContent>
              <input
                id="scan-assignment-start-date"
                v-model="form.start_date"
                type="date"
                class="w-full px-4 py-2 border rounded-xl bg-background focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors h-10 text-sm"
                :class="[errors.start_date ? 'border-destructive' : 'border-input']"
              />
            </FieldContent>
            <FieldError v-if="errors.start_date">{{ errors.start_date }}</FieldError>
          </Field>

          <!-- 6. Notes / Purpose -->
          <Field :data-invalid="!!errors.reasoning || undefined">
            <FieldLabel for="scan-assignment-reasoning">
              <span>{{ t('fulfillment.manualRequest.notesPurpose') }}</span>
            </FieldLabel>
            <FieldContent>
              <textarea
                id="scan-assignment-reasoning"
                v-model="form.reasoning"
                rows="2"
                maxlength="2000"
                :placeholder="t('fulfillment.manualRequest.notesPurposePlaceholder')"
                class="w-full px-4 py-2 text-sm border rounded-xl bg-background focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors resize-none"
                :class="[errors.reasoning ? 'border-destructive' : 'border-input']"
              />
            </FieldContent>
            <FieldError v-if="errors.reasoning">{{ errors.reasoning }}</FieldError>
          </Field>

          <!-- 7. Upload Physical Form (Optional for LT) -->
          <Field :data-invalid="!!errors.form_file || undefined">
            <FieldLabel>{{ t('fulfillment.manualRequest.uploadForm') }}</FieldLabel>
            <FieldContent>
              <div class="space-y-2">
                <div class="flex items-center gap-2">
                  <div
                    class="flex-1 min-w-0 px-4 py-2 text-sm border rounded-xl bg-muted/10 truncate flex items-center h-10"
                    :class="[
                      form.form_file ? 'cursor-pointer hover:bg-muted/20 hover:text-primary transition-colors text-foreground font-medium underline decoration-dotted' : 'text-muted-foreground cursor-default',
                      errors.form_file ? 'border-destructive' : 'border-input'
                    ]"
                    @click="form.form_file && viewFormFile()"
                  >
                    {{ form.form_file_name || t('fulfillment.manualRequest.noFileSelected') }}
                  </div>
                  <Button
                    type="button"
                    variant="destructive"
                    size="icon"
                    class="w-10 h-10 rounded-xl shrink-0 cursor-pointer"
                    :disabled="!form.form_file"
                    @click="clearFormFile"
                  >
                    <Trash2 class="w-4 h-4" />
                  </Button>
                </div>
                <input
                  ref="formFileInput"
                  type="file"
                  class="hidden"
                  accept=".pdf,.jpg,.jpeg,.png,.webp"
                  @change="handleFormFileChange"
                />
                <Button type="button" size="lg" class="w-full rounded-xl h-10 cursor-pointer font-semibold" @click="formFileInput?.click()">
                  {{ t('fulfillment.manualRequest.chooseFile') }}
                </Button>
                <p class="text-[10px] text-muted-foreground ml-1">{{ t('fulfillment.manualRequest.maxFileSize2Mb') }}</p>
              </div>
            </FieldContent>
            <FieldError v-if="errors.form_file">{{ errors.form_file }}</FieldError>
          </Field>
        </div>
      </div>

      <!-- Card 3: Handover Information -->
      <div class="bg-card rounded-2xl border border-border overflow-hidden shadow-sm">
        <div class="px-4 py-3 border-b border-border bg-muted/20 flex items-center justify-between">
          <h3 class="text-xs font-bold text-foreground uppercase tracking-wider">
            {{ t('fulfillment.manualRequest.handoverSectionLabel').replace(/:$/, '') }}
          </h3>
        </div>

        <div class="p-4 space-y-3.5">
          <!-- 1. Handover Method -->
          <Field :data-invalid="!!errors.handover_method || undefined">
            <FieldLabel>
              <span>{{ t('fulfillment.manualRequest.handoverMethod') }}<span class="text-rose-500">*</span></span>
            </FieldLabel>
            <FieldContent>
              <DropdownMenu>
                <DropdownMenuTrigger as-child>
                  <Button
                    type="button"
                    variant="outline"
                    class="w-full justify-between rounded-xl font-normal h-10 px-4 bg-background"
                    :class="[errors.handover_method ? 'border-destructive' : '']"
                  >
                    {{ form.handover_method === 'delivery' ? t('fulfillment.manualRequest.methodDelivery') : t('fulfillment.manualRequest.methodPickup') }}
                    <ChevronDown class="w-4 h-4 opacity-50" />
                  </Button>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="start" class="w-(--reka-dropdown-menu-trigger-width) min-w-(--reka-dropdown-menu-trigger-width) rounded-xl z-[1001]">
                  <DropdownMenuItem @select="form.handover_method = 'pickup'; delete errors.handover_method">
                    {{ t('fulfillment.manualRequest.methodPickup') }}
                  </DropdownMenuItem>
                  <DropdownMenuItem @select="form.handover_method = 'delivery'; delete errors.handover_method">
                    {{ t('fulfillment.manualRequest.methodDelivery') }}
                  </DropdownMenuItem>
                </DropdownMenuContent>
              </DropdownMenu>
            </FieldContent>
            <FieldError v-if="errors.handover_method">{{ errors.handover_method }}</FieldError>
          </Field>

          <!-- 2. Handover Location -->
          <Field :data-invalid="!!errors.handover_location_id || undefined">
            <FieldLabel>
              <span>{{ t('fulfillment.manualRequest.handoverLocation') }}<span class="text-rose-500">*</span></span>
            </FieldLabel>
            <FieldContent>
              <LocationCombobox
                :model-value="form.handover_location_id"
                :locations="effectiveLocations"
                :placeholder="t('fulfillment.manualRequest.selectHandoverLocation')"
                :search-placeholder="t('admin.searchLocationPlaceholder', 'Cari lokasi...')"
                :error="Boolean(errors.handover_location_id)"
                :active-only="true"
                wrap-label
                @update:model-value="(val) => { form.handover_location_id = val; delete errors.handover_location_id; }"
              />
            </FieldContent>
            <FieldError v-if="errors.handover_location_id">{{ errors.handover_location_id }}</FieldError>
          </Field>

          <!-- 3. Asset Location during Assignment (LT) -->
          <Field :data-invalid="!!errors.asset_location_id || undefined">
            <FieldLabel>
              <span>{{ t('fulfillment.manualRequest.assetLocationDuring', { type: t('fulfillment.manualRequest.typeLt') }) }}<span class="text-rose-500">*</span></span>
            </FieldLabel>
            <FieldContent>
              <LocationCombobox
                :model-value="form.asset_location_id"
                :locations="effectiveLocations"
                :placeholder="t('fulfillment.manualRequest.selectAssetLocation')"
                :search-placeholder="t('admin.searchLocationPlaceholder', 'Cari lokasi...')"
                :error="Boolean(errors.asset_location_id)"
                :active-only="true"
                wrap-label
                @update:model-value="(val) => { form.asset_location_id = val; delete errors.asset_location_id; }"
              />
            </FieldContent>
            <FieldError v-if="errors.asset_location_id">{{ errors.asset_location_id }}</FieldError>
          </Field>

          <!-- 4. Proof of Handover (Matches Photo input layout in ScanEditAssetTab) -->
          <Field :data-invalid="!!errors.handover_proof || undefined">
            <FieldLabel>{{ t('fulfillment.manualRequest.handoverProof') }}</FieldLabel>
            <FieldContent>
              <div class="space-y-2">
                <div class="flex items-center gap-2">
                  <div
                    class="flex-1 min-w-0 px-4 py-2 text-sm border rounded-xl bg-muted/10 truncate flex items-center h-10"
                    :class="[
                      form.handover_proof ? 'cursor-pointer hover:bg-muted/20 hover:text-primary transition-colors text-foreground font-medium underline decoration-dotted' : 'text-muted-foreground cursor-default',
                      errors.handover_proof ? 'border-destructive' : 'border-input'
                    ]"
                    @click="form.handover_proof && viewProofFile()"
                  >
                    {{ form.handover_proof_name || t('fulfillment.manualRequest.noFileSelected') }}
                  </div>
                  <Button
                    type="button"
                    variant="destructive"
                    size="icon"
                    class="w-10 h-10 rounded-xl shrink-0 cursor-pointer"
                    :disabled="!form.handover_proof"
                    @click="clearProofFile"
                  >
                    <Trash2 class="w-4 h-4" />
                  </Button>
                </div>
                <div class="flex gap-2 w-full">
                  <input
                    ref="proofCameraInput"
                    id="scan-assignment-proof-camera"
                    type="file"
                    class="hidden"
                    accept="image/*"
                    capture="environment"
                    @change="handleProofUpload"
                  />
                  <input
                    ref="proofPhotoInput"
                    id="scan-assignment-proof-upload"
                    type="file"
                    class="hidden"
                    accept=".jpg,.jpeg,.png,.webp,.pdf"
                    @change="handleProofUpload"
                  />
                  <Button type="button" @click="proofPhotoInput?.click()" size="lg" class="flex-1 rounded-xl h-10 cursor-pointer font-semibold">
                    {{ t('scanner.upload') }}
                  </Button>
                  <Button
                    type="button"
                    @click="proofCameraInput?.click()"
                    variant="success"
                    size="lg"
                    class="flex-1 rounded-xl h-10 bg-emerald-600 hover:bg-emerald-700 text-white cursor-pointer font-semibold flex items-center justify-center gap-2"
                    :title="t('scanner.takePhoto')"
                  >
                    <Camera class="w-4 h-4" />
                    <span>{{ t('scanner.takePhoto') }}</span>
                  </Button>
                </div>
              </div>
              <p class="text-[10px] text-muted-foreground ml-1 mt-1">{{ t('inventory.maxFileSize2Mb') }}</p>
            </FieldContent>
            <FieldError v-if="errors.handover_proof">{{ errors.handover_proof }}</FieldError>
          </Field>
        </div>
      </div>

      <p class="text-xs text-rose-500 italic font-medium px-1">{{ t('fulfillment.manualRequest.requiredMarker') }}</p>
      <div class="border-t border-border pt-4 flex gap-3">
        <Button
          type="button"
          variant="white"
          size="lg"
          class="flex-1 rounded-xl h-11 text-sm font-semibold cursor-pointer"
          @click="emit('cancel')"
          :disabled="isSubmitting"
        >
          {{ t('common.cancel') }}
        </Button>
        <Button
          type="submit"
          data-testid="scan-assignment-submit-btn"
          variant="primary"
          size="lg"
          class="flex-1 rounded-xl h-11 text-sm font-semibold relative cursor-pointer"
          :disabled="isSubmitting"
        >
          <Loader2 v-if="isSubmitting" class="absolute inset-0 m-auto h-5 w-5 animate-spin" />
          <span :class="{ 'opacity-0': isSubmitting }" class="flex items-center justify-center">
            {{ t('fulfillment.manualRequest.submitButton') }}
          </span>
        </Button>
      </div>
    </form>
  </div>
</template>
