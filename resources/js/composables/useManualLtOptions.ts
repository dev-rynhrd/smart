/**
 * Shared composable managing cascading employee, department, project, and DM/PM option loading
 * for manual LT assignment forms with in-memory caching to avoid redundant network round-trips.
 */
import { computed, ref, type Ref } from 'vue';
import type {
  ManualRequestFormState,
  OptionItem,
} from '@/Pages/Smart/Admin/Requests/ActiveRequests/Modals/ManualRequest/RequestInfoSection.vue';

interface UserOptionsPayload {
  departments: OptionItem[];
  projects: OptionItem[];
  auto_approver_id: number | null;
  approver_candidates: OptionItem[];
  default_asset_location_id: number | null;
}

interface ApproverPayload {
  auto_approver_id: number | null;
  approver_candidates: OptionItem[];
}

export interface UseManualLtOptionsParams {
  form: ManualRequestFormState;
  errors: Ref<Record<string, string>>;
  locationsProp: () => any[] | undefined;
  usersProp: () => { id: number; name: string; employee_id?: string }[] | undefined;
}

export function useManualLtOptions({
  form,
  errors,
  locationsProp,
  usersProp,
}: UseManualLtOptionsParams) {
  const fetchedEmployees = ref<OptionItem[]>([]);
  const fetchedLocations = ref<any[]>([]);
  const departments = ref<OptionItem[]>([]);
  const projects = ref<OptionItem[]>([]);
  const approverCandidates = ref<OptionItem[]>([]);
  const loadingUserOptions = ref(false);
  const loadingApproverOptions = ref(false);
  const manualOptionsLoaded = ref(false);
  const cachedCorporateApprover = ref<ApproverPayload>({
    auto_approver_id: null,
    approver_candidates: [],
  });

  // Per-instance in-memory caches to keep repeated selections at 0ms latency
  const userOptionsCache = new Map<number, UserOptionsPayload>();
  const approverParamCache = new Map<string, ApproverPayload>();

  const effectiveLocations = computed(() => {
    const provided = locationsProp();
    return Array.isArray(provided) && provided.length > 0 ? provided : fetchedLocations.value;
  });

  const effectiveEmployees = computed<OptionItem[]>(() => {
    const provided = usersProp();
    if (Array.isArray(provided) && provided.length > 0) {
      return provided.map((u) => ({
        id: u.id,
        name: u.name,
        employee_id: u.employee_id,
      }));
    }
    return fetchedEmployees.value;
  });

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
    const cached = approverParamCache.get(queryParam);
    if (cached) {
      approverCandidates.value = cached.approver_candidates;
      form.approver_id = cached.auto_approver_id;
      return;
    }

    loadingApproverOptions.value = true;
    try {
      const res = await fetch(`/smart/requests/manual-options?${queryParam}`, {
        headers: { Accept: 'application/json' },
      });
      if (res.ok) {
        const data = await res.json();
        const resolved: ApproverPayload = {
          approver_candidates: data.approver_candidates || [],
          auto_approver_id: data.auto_approver_id ?? null,
        };
        approverParamCache.set(queryParam, resolved);
        approverCandidates.value = resolved.approver_candidates;
        form.approver_id = resolved.auto_approver_id;
      }
    } catch (err) {
      console.error('Failed to fetch approvers:', err);
    } finally {
      loadingApproverOptions.value = false;
    }
  };

  const applyUserOptionsPayload = async (data: UserOptionsPayload) => {
    departments.value = data.departments;
    projects.value = data.projects;
    form.asset_location_id = data.default_asset_location_id;
    cachedCorporateApprover.value = {
      auto_approver_id: data.auto_approver_id,
      approver_candidates: data.approver_candidates,
    };

    if (form.utilization === 'corporate' && departments.value.length === 1) {
      form.org_id = departments.value[0].id;
      delete errors.value.org_id;
      approverCandidates.value = cachedCorporateApprover.value.approver_candidates;
      form.approver_id = cachedCorporateApprover.value.auto_approver_id;
    } else if (form.utilization === 'project' && projects.value.length === 1) {
      form.project_id = projects.value[0].id;
      delete errors.value.project_id;
      await fetchApproversByParam(`project_id=${projects.value[0].id}`);
    }
  };

  const handleUserChange = async (userId: number | null) => {
    form.user_id = userId;
    form.org_id = null;
    form.project_id = null;
    form.approver_id = null;
    form.asset_location_id = null;
    departments.value = [];
    projects.value = [];
    approverCandidates.value = [];
    cachedCorporateApprover.value = { auto_approver_id: null, approver_candidates: [] };
    delete errors.value.user_id;
    delete errors.value.asset_location_id;

    if (!userId) return;

    const cached = userOptionsCache.get(userId);
    if (cached) {
      await applyUserOptionsPayload(cached);
      return;
    }

    loadingUserOptions.value = true;
    try {
      const res = await fetch(`/smart/requests/manual-options?user_id=${userId}`, {
        headers: { Accept: 'application/json' },
      });
      if (res.ok) {
        const raw = await res.json();
        const payload: UserOptionsPayload = {
          departments: raw.departments || [],
          projects: raw.projects || [],
          default_asset_location_id: raw.default_asset_location_id ?? null,
          auto_approver_id: raw.auto_approver_id ?? null,
          approver_candidates: raw.approver_candidates || [],
        };
        userOptionsCache.set(userId, payload);
        await applyUserOptionsPayload(payload);
      }
    } catch (err) {
      console.error('Failed to fetch user options:', err);
    } finally {
      loadingUserOptions.value = false;
    }
  };

  const handleUtilizationChange = (newUtil: 'corporate' | 'project') => {
    if (form.utilization === newUtil) return;
    form.utilization = newUtil;
    form.org_id = null;
    form.project_id = null;
    form.approver_id = null;
    approverCandidates.value = [];
    delete errors.value.org_id;
    delete errors.value.project_id;
    delete errors.value.approver_id;

    if (newUtil === 'corporate' && departments.value.length === 1) {
      form.org_id = departments.value[0].id;
      approverCandidates.value = cachedCorporateApprover.value.approver_candidates;
      form.approver_id = cachedCorporateApprover.value.auto_approver_id;
    } else if (newUtil === 'project' && projects.value.length === 1) {
      form.project_id = projects.value[0].id;
      void fetchApproversByParam(`project_id=${projects.value[0].id}`);
    }
  };

  const handleDepartmentChange = (orgId: number | null) => {
    form.org_id = orgId;
    form.approver_id = null;
    approverCandidates.value = [];
    delete errors.value.org_id;
    delete errors.value.approver_id;
    if (!orgId) return;

    if (
      departments.value.length === 1 &&
      departments.value[0].id === orgId &&
      cachedCorporateApprover.value.approver_candidates.length > 0
    ) {
      approverCandidates.value = cachedCorporateApprover.value.approver_candidates;
      form.approver_id = cachedCorporateApprover.value.auto_approver_id;
      return;
    }
    void fetchApproversByParam(`org_id=${orgId}`);
  };

  const handleProjectChange = (projectId: number | null) => {
    form.project_id = projectId;
    form.approver_id = null;
    approverCandidates.value = [];
    delete errors.value.project_id;
    delete errors.value.approver_id;
    if (projectId) void fetchApproversByParam(`project_id=${projectId}`);
  };

  return {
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
  };
}
