<script setup lang="ts">
/**
 * Invalid Assignment Follow-Up Tab inside DetailAssetModal.
 * Lets Admin either create a Manual Assignment (LT) or reclaim the asset to 'Tersedia'.
 */
import { computed, reactive, ref, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { router, usePage } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';
import { Field, FieldLabel, FieldContent, FieldError } from '@/Components/ui/field';
import LocationCombobox from '@/Components/LocationCombobox.vue';
import StatusBadge from '@/Components/StatusBadge.vue';
import RequestInfoSection, {
  type ManualRequestFormState,
  type OptionItem,
} from '@/Pages/Smart/Admin/Requests/ActiveRequests/Modals/ManualRequest/RequestInfoSection.vue';
import HandoverInfoSection from '@/Pages/Smart/Admin/Requests/ActiveRequests/Modals/ManualRequest/HandoverInfoSection.vue';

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

// Manual LT Request state (lazy-fetched only when manual_lt is active)
const fetchedEmployees = ref<OptionItem[]>([]);
const fetchedLocations = ref<any[]>([]);
const departments = ref<OptionItem[]>([]);
const projects = ref<OptionItem[]>([]);
const approverCandidates = ref<OptionItem[]>([]);
const loadingUserOptions = ref(false);
const loadingApproverOptions = ref(false);
const manualOptionsLoaded = ref(false);
const cachedCorporateApprover = ref<{ auto_approver_id: number | null; approver_candidates: OptionItem[] }>({
  auto_approver_id: null,
  approver_candidates: [],
});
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

const effectiveLocations = computed(() =>
  Array.isArray(props.locations) && props.locations.length > 0 ? props.locations : fetchedLocations.value
);

const effectiveEmployees = computed<OptionItem[]>(() => {
  if (Array.isArray(props.users) && props.users.length > 0) {
    return props.users.map((u) => ({
      id: u.id,
      name: u.name,
      employee_id: u.employee_id,
    }));
  }
  return fetchedEmployees.value;
});

const setSubmitting = (val: boolean) => {
  isSubmitting.value = val;
  emit('submitting', val);
};

const fetchBaseOptionsIfNeeded = async () => {
  if (manualOptionsLoaded.value) return;
  if (effectiveEmployees.value.length > 0 && effectiveLocations.value.length > 0) {
    manualOptionsLoaded.value = true;
    return;
  }
  try {
    const res = await fetch('/smart/requests/manual-options', {
      headers: { Accept: 'application/json' },
    });
    if (res.ok) {
      const data = await res.json();
      if (Array.isArray(data.employees)) fetchedEmployees.value = data.employees;
      if (Array.isArray(data.locations)) fetchedLocations.value = data.locations;
      manualOptionsLoaded.value = true;
    }
  } catch (err) {
    console.error('Failed to fetch manual request options:', err);
  }
};

const fetchApproversByParam = async (queryParam: string) => {
  loadingApproverOptions.value = true;
  try {
    const res = await fetch(`/smart/requests/manual-options?${queryParam}`, {
      headers: { Accept: 'application/json' },
    });
    if (res.ok) {
      const data = await res.json();
      approverCandidates.value = data.approver_candidates || [];
      manualForm.approver_id = data.auto_approver_id ?? null;
    }
  } catch (err) {
    console.error('Failed to fetch approvers:', err);
  } finally {
    loadingApproverOptions.value = false;
  }
};

const handleUserChange = async (userId: number | null) => {
  manualForm.user_id = userId;
  manualForm.org_id = null;
  manualForm.project_id = null;
  manualForm.approver_id = null;
  manualForm.asset_location_id = null;
  departments.value = [];
  projects.value = [];
  approverCandidates.value = [];
  cachedCorporateApprover.value = { auto_approver_id: null, approver_candidates: [] };
  delete manualErrors.value.user_id;
  delete manualErrors.value.asset_location_id;

  if (!userId) return;

  loadingUserOptions.value = true;
  try {
    const res = await fetch(`/smart/requests/manual-options?user_id=${userId}`, {
      headers: { Accept: 'application/json' },
    });
    if (res.ok) {
      const data = await res.json();
      departments.value = data.departments || [];
      projects.value = data.projects || [];
      manualForm.asset_location_id = data.default_asset_location_id ?? null;
      cachedCorporateApprover.value = {
        auto_approver_id: data.auto_approver_id ?? null,
        approver_candidates: data.approver_candidates || [],
      };

      if (manualForm.utilization === 'corporate' && departments.value.length === 1) {
        manualForm.org_id = departments.value[0].id;
        delete manualErrors.value.org_id;
        approverCandidates.value = cachedCorporateApprover.value.approver_candidates;
        manualForm.approver_id = cachedCorporateApprover.value.auto_approver_id;
      } else if (manualForm.utilization === 'project' && projects.value.length === 1) {
        manualForm.project_id = projects.value[0].id;
        delete manualErrors.value.project_id;
        await fetchApproversByParam(`project_id=${projects.value[0].id}`);
      }
    }
  } catch (err) {
    console.error('Failed to fetch user options:', err);
  } finally {
    loadingUserOptions.value = false;
  }
};

const handleUtilizationChange = (newUtil: 'corporate' | 'project') => {
  if (manualForm.utilization === newUtil) return;
  manualForm.utilization = newUtil;
  manualForm.org_id = null;
  manualForm.project_id = null;
  manualForm.approver_id = null;
  approverCandidates.value = [];
  delete manualErrors.value.org_id;
  delete manualErrors.value.project_id;
  delete manualErrors.value.approver_id;

  if (newUtil === 'corporate' && departments.value.length === 1) {
    manualForm.org_id = departments.value[0].id;
    approverCandidates.value = cachedCorporateApprover.value.approver_candidates;
    manualForm.approver_id = cachedCorporateApprover.value.auto_approver_id;
  } else if (newUtil === 'project' && projects.value.length === 1) {
    manualForm.project_id = projects.value[0].id;
    void fetchApproversByParam(`project_id=${projects.value[0].id}`);
  }
};

const handleDepartmentChange = (orgId: number | null) => {
  manualForm.org_id = orgId;
  manualForm.approver_id = null;
  approverCandidates.value = [];
  delete manualErrors.value.org_id;
  delete manualErrors.value.approver_id;
  if (!orgId) return;

  if (
    departments.value.length === 1 &&
    departments.value[0].id === orgId &&
    cachedCorporateApprover.value.approver_candidates.length > 0
  ) {
    approverCandidates.value = cachedCorporateApprover.value.approver_candidates;
    manualForm.approver_id = cachedCorporateApprover.value.auto_approver_id;
    return;
  }
  void fetchApproversByParam(`org_id=${orgId}`);
};

const handleProjectChange = (projectId: number | null) => {
  manualForm.project_id = projectId;
  manualForm.approver_id = null;
  approverCandidates.value = [];
  delete manualErrors.value.project_id;
  delete manualErrors.value.approver_id;
  if (projectId) void fetchApproversByParam(`project_id=${projectId}`);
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
  if (!manualForm.form_file) nextErrors.form_file = t('fulfillment.manualRequest.formFileRequired');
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
    form_file: manualForm.form_file,
    handover_method: manualForm.handover_method,
    handover_location_id: manualForm.handover_location_id,
    asset_location_id: manualForm.asset_location_id,
    start_date: manualForm.start_date,
    opname_id: props.pendingOpname.id,
    items: [{ asset_id: props.asset.id, reasoning: null }],
  };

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
            <StatusBadge status="Di-assign (LT)" />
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
            <StatusBadge status="Tersedia" />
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
