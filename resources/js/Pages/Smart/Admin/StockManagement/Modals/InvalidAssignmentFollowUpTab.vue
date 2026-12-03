<script setup lang="ts">
/**
 * Invalid Assignment Follow-Up Tab inside DetailAssetModal.
 * Lets Admin either create a Manual Assignment (LT) or reclaim the asset to 'Tersedia'.
 */
import { reactive, ref, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { router, usePage } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { Field, FieldLabel, FieldContent, FieldError } from '@/Components/ui/field';
import LocationCombobox from '@/Components/LocationCombobox.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import RequestInfoSection, {
  type ManualRequestFormState,
} from '@/Pages/Smart/Admin/Requests/ActiveRequests/Modals/ManualRequest/RequestInfoSection.vue';
import HandoverInfoSection from '@/Pages/Smart/Admin/Requests/ActiveRequests/Modals/ManualRequest/HandoverInfoSection.vue';
import { useManualLtOptions } from '@/composables/useManualLtOptions';

const props = defineProps<{
  asset: any;
  pendingOpname: {
    id: number;
    observed_holder_id?: number | null;
    observed_location_id?: number | null;
  } | null;
  locations?: any[];
  users?: { id: number; name: string; employee_name?: string; employee_id?: string }[];
}>();

const emit = defineEmits<{
  (e: 'saved'): void;
  (e: 'submitting', value: boolean): void;
}>();

const { t } = useI18n();
const page = usePage();

const followUpAction = ref<'manual_lt' | 'reclaim'>('manual_lt');
const isSubmitting = ref(false);
const reclaimLocationId = ref<number | string | null>(null);
const reclaimErrors = ref<Record<string, string>>({});
const manualErrors = ref<Record<string, string>>({});

const manualForm = reactive<ManualRequestFormState>({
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
  start_date: new Date().toISOString().slice(0, 10),
  end_date: '',
  handover_method: 'pickup',
  handover_location_id: null,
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
  form: manualForm,
  errors: manualErrors,
  locationsProp: () => props.locations,
  usersProp: () => props.users,
});

const setSubmitting = (val: boolean) => {
  isSubmitting.value = val;
  emit('submitting', val);
};

watch(
  () => [props.asset?.id, props.pendingOpname?.id] as const,
  async () => {
    const defaultLocId = props.pendingOpname?.observed_location_id ?? props.asset?.location_id ?? null;
    reclaimLocationId.value = defaultLocId;
    manualForm.handover_location_id = defaultLocId;
    reclaimErrors.value = {};
    manualErrors.value = {};

    if (followUpAction.value === 'manual_lt') {
      await fetchBaseOptionsIfNeeded();
      if (props.pendingOpname?.observed_holder_id && manualForm.user_id !== props.pendingOpname.observed_holder_id) {
        await handleUserChange(props.pendingOpname.observed_holder_id);
      }
    }
  },
  { immediate: true }
);

watch(followUpAction, async (action) => {
  reclaimErrors.value = {};
  manualErrors.value = {};
  if (action === 'manual_lt') {
    await fetchBaseOptionsIfNeeded();
    if (!manualForm.user_id && props.pendingOpname?.observed_holder_id) {
      await handleUserChange(props.pendingOpname.observed_holder_id);
    }
  }
});

const validateManualLt = (): boolean => {
  const nextErrors: Record<string, string> = {};
  if (!manualForm.user_id) nextErrors.user_id = t('fulfillment.manualRequest.userRequired');
  if (manualForm.utilization === 'corporate' && !manualForm.org_id) {
    nextErrors.org_id = t('fulfillment.manualRequest.departmentRequired');
  }
  if (manualForm.utilization === 'project' && !manualForm.project_id) {
    nextErrors.project_id = t('fulfillment.manualRequest.projectRequired');
  }
  if (!manualForm.approver_id) {
    nextErrors.approver_id =
      manualForm.utilization === 'project'
        ? t('fulfillment.manualRequest.pmRequired')
        : t('fulfillment.manualRequest.dmRequired');
  }
  if (!manualForm.start_date) nextErrors.start_date = t('fulfillment.manualRequest.startDateRequired');
  if (!manualForm.handover_location_id) {
    nextErrors.handover_location_id = t('fulfillment.manualRequest.handoverLocationRequired');
  }
  if (!manualForm.asset_location_id) {
    nextErrors.asset_location_id = t('fulfillment.manualRequest.assetLocationRequired');
  }

  manualErrors.value = nextErrors;
  return Object.keys(nextErrors).length === 0;
};

const submitReclaim = () => {
  if (!props.pendingOpname?.id) {
    toast.error(t('inventory.opname.opnameNotFound'));
    return;
  }
  if (!reclaimLocationId.value) {
    reclaimErrors.value = { location_id: t('inventory.opname.locationRequired') };
    toast.error(t('common.modals.formInvalid'));
    return;
  }

  setSubmitting(true);
  router.patch(
    route('smart.opname.update', props.pendingOpname.id),
    {
      action: 'reclaim',
      location_id: reclaimLocationId.value,
    },
    {
      preserveScroll: true,
      onFinish: () => setSubmitting(false),
      onSuccess: () => {
        if ((page.props as any).flash) {
          (page.props as any).flash.success = null;
        }
        toast.success(t('inventory.opname.followUpSaved'));
        emit('saved');
      },
      onError: (errors: Record<string, string>) => {
        reclaimErrors.value = { ...reclaimErrors.value, ...errors };
        const firstError = Object.values(errors)[0];
        if (firstError) toast.error(firstError);
      },
    }
  );
};

const submitManualLt = () => {
  if (!props.pendingOpname?.id || !props.asset?.id) {
    toast.error(t('inventory.opname.opnameNotFound'));
    return;
  }
  if (!validateManualLt()) {
    toast.error(t('common.modals.formInvalid'));
    return;
  }

  const payload: Record<string, any> = {
    request_type: 'lt',
    user_id: manualForm.user_id,
    approver_id: manualForm.approver_id,
    utilization: manualForm.utilization,
    org_id: manualForm.utilization === 'corporate' ? manualForm.org_id : null,
    project_id: manualForm.utilization === 'project' ? manualForm.project_id : null,
    reasoning: manualForm.reasoning.trim() || null,
    handover_method: manualForm.handover_method,
    handover_location_id: manualForm.handover_location_id,
    asset_location_id: manualForm.asset_location_id,
    start_date: manualForm.start_date,
    opname_id: props.pendingOpname.id,
    items: [{ asset_id: props.asset.id, reasoning: null }],
  };

  if (manualForm.form_file) {
    payload.form_file = manualForm.form_file;
  }

  if (manualForm.handover_proof) {
    payload.handover_proof = manualForm.handover_proof;
  }

  setSubmitting(true);
  router.post('/smart/requests/manual', payload, {
    forceFormData: true,
    preserveScroll: true,
    onFinish: () => setSubmitting(false),
    onSuccess: () => {
      if ((page.props as any).flash) {
        (page.props as any).flash.success = null;
      }
      toast.success(t('inventory.opname.followUpSaved'));
      emit('saved');
    },
    onError: (backendErrors: Record<string, string>) => {
      manualErrors.value = { ...manualErrors.value, ...backendErrors };
      const firstKey = Object.keys(backendErrors)[0];
      toast.error(backendErrors[firstKey] || t('fulfillment.manualRequest.submitFailed'));
    },
  });
};

const submitForm = async () => {
  if (isSubmitting.value) return;
  if (followUpAction.value === 'reclaim') {
    submitReclaim();
  } else {
    submitManualLt();
  }
};

defineExpose({ submitForm });
</script>

<template>
  <div class="space-y-6">
    <!-- Follow-Up Action Decider -->
    <Field>
      <FieldLabel>
        {{ t('inventory.opname.followUpActionLabel') }}<span class="text-rose-500">*</span>
      </FieldLabel>
      <FieldContent>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
          <button
            type="button"
            @click="followUpAction = 'manual_lt'"
            :class="[
              'flex items-center justify-between gap-3 p-3.5 rounded-[14px] border text-left transition-all cursor-pointer',
              followUpAction === 'manual_lt'
                ? 'border-primary bg-primary/5 ring-2 ring-primary/20'
                : 'border-border bg-card hover:bg-muted/40'
            ]"
          >
            <div class="flex items-center gap-2.5">
              <span
                :class="[
                  'w-4 h-4 rounded-full border flex items-center justify-center shrink-0',
                  followUpAction === 'manual_lt' ? 'border-primary' : 'border-muted-foreground/50'
                ]"
              >
                <span v-if="followUpAction === 'manual_lt'" class="w-2 h-2 rounded-full bg-primary" />
              </span>
              <span class="text-sm font-semibold text-foreground">
                {{ t('inventory.opname.followUpManualLtOption') }}
              </span>
            </div>
            <StatusBadge status="di_assign_lt" />
          </button>

          <button
            type="button"
            @click="followUpAction = 'reclaim'"
            :class="[
              'flex items-center justify-between gap-3 p-3.5 rounded-[14px] border text-left transition-all cursor-pointer',
              followUpAction === 'reclaim'
                ? 'border-primary bg-primary/5 ring-2 ring-primary/20'
                : 'border-border bg-card hover:bg-muted/40'
            ]"
          >
            <div class="flex items-center gap-2.5">
              <span
                :class="[
                  'w-4 h-4 rounded-full border flex items-center justify-center shrink-0',
                  followUpAction === 'reclaim' ? 'border-primary' : 'border-muted-foreground/50'
                ]"
              >
                <span v-if="followUpAction === 'reclaim'" class="w-2 h-2 rounded-full bg-primary" />
              </span>
              <span class="text-sm font-semibold text-foreground">
                {{ t('inventory.opname.followUpReclaimOption') }}
              </span>
            </div>
            <StatusBadge status="tersedia" />
          </button>
        </div>
      </FieldContent>
    </Field>

    <!-- Option 1: Create Manual Assignment (LT) -->
    <div v-if="followUpAction === 'manual_lt'" class="space-y-6">
      <RequestInfoSection
        :form="manualForm"
        :errors="manualErrors"
        :employees="effectiveEmployees"
        :departments="departments"
        :projects="projects"
        :approver-candidates="approverCandidates"
        :loading-user-options="loadingUserOptions"
        :loading-approver-options="loadingApproverOptions"
        :lock-request-type="true"
        @change-request-type="() => {}"
        @change-user="handleUserChange"
        @change-utilization="handleUtilizationChange"
        @change-department="handleDepartmentChange"
        @change-project="handleProjectChange"
        @change-approver="(id) => { manualForm.approver_id = id; delete manualErrors.approver_id; }"
        @change-file="(f) => { manualForm.form_file = f; manualForm.form_file_name = f ? f.name : ''; delete manualErrors.form_file; }"
      />

      <HandoverInfoSection
        :form="manualForm"
        :errors="manualErrors"
        :locations="effectiveLocations"
        @change-handover-method="(m) => { manualForm.handover_method = m; delete manualErrors.handover_method; }"
        @change-handover-location="(id) => { manualForm.handover_location_id = id; delete manualErrors.handover_location_id; }"
        @change-asset-location="(id) => { manualForm.asset_location_id = id; delete manualErrors.asset_location_id; }"
        @change-handover-proof="(f) => { manualForm.handover_proof = f; manualForm.handover_proof_name = f ? f.name : ''; delete manualErrors.handover_proof; }"
      />
    </div>

    <!-- Option 2: Reclaim (set to Available) - single column location input -->
    <div v-else class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <Field :data-invalid="!!reclaimErrors.location_id || undefined">
        <FieldLabel>
          {{ t('inventory.opname.followUpLocationLabel') }}<span class="text-rose-500">*</span>
        </FieldLabel>
        <FieldContent>
          <LocationCombobox
            v-model="reclaimLocationId"
            :locations="effectiveLocations"
            :placeholder="t('scanner.selectLocation')"
            @update:model-value="delete reclaimErrors.location_id"
          />
        </FieldContent>
        <FieldError v-if="reclaimErrors.location_id">{{ reclaimErrors.location_id }}</FieldError>
      </Field>
    </div>
  </div>
</template>
