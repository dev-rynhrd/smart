<script setup lang="ts">
/**
 * Edit Asset Modal component for bulk edits and "Edit Selected" actions, wrapping EditAssetForm.
 */
import { ref, computed } from 'vue';
import { useI18n } from 'vue-i18n';
import { useModalLock } from '@/composables/useModalLock';
import { X, Loader2 } from 'lucide-vue-next';
import { Button } from '@/Components/ui/button';
import EditAssetForm from './EditAsset/EditAssetForm.vue';

interface Props {
  open: boolean;
  /** The asset items to edit (single/bulk) */
  items: any[];
  /** Parent LOT object containing default location details and image_url */
  lot: any;
  /** Parent Barang object to check category */
  barang: any;
  locations: any[];
  floors?: any[];
  rooms?: any[];
  projects?: { id?: number; id_project?: number; no_project: string; project_name: string; client_id?: string }[];
  users?: { id: number; name: string; employee_id?: string }[];
}

const props = defineProps<Props>();
const emit = defineEmits<{
  (e: 'update:open', value: boolean): void;
  (e: 'success'): void;
}>();

const { t } = useI18n();

useModalLock(computed(() => props.open));

const formRef = ref<InstanceType<typeof EditAssetForm> | null>(null);
const isSubmitting = ref(false);

const isSingle = computed(() => {
  if (!props.open) return true;
  return props.items.length === 1;
});

const isVehicle = computed(() => {
  if (!props.open) return false;
  return props.barang?.category_code === 'KEND' ||
    props.barang?.category === 'Kendaraan' ||
    props.barang?.category === 'KEND' ||
    props.lot?.barang_category_code === 'KEND';
});

const closeModal = () => {
  formRef.value?.resetFormState?.();
  emit('update:open', false);
};

const handleSaved = () => {
  emit('update:open', false);
  emit('success');
};

const handleSubmit = () => {
  formRef.value?.submitForm?.();
};

defineExpose({
  form: computed(() => formRef.value?.form),
  errors: computed(() => formRef.value?.errors),
  isBodBocFieldVisible: computed(() => formRef.value?.isBodBocFieldVisible),
  bodBocDecisionType: computed(() => formRef.value?.bodBocDecisionType),
  handleSubmit,
  handleAssignToLocationSelect: (val: boolean | null) => formRef.value?.handleAssignToLocationSelect?.(val),
  handleToggleBodBocDecision: (type: 'approval' | 'disapproval', checked: boolean) => formRef.value?.handleToggleBodBocDecision?.(type, checked),
});
</script>

<template>
  <Teleport to="body">
    <Transition enter-active-class="ease-out duration-200" enter-from-class="opacity-0" enter-to-class="opacity-100" leave-active-class="ease-in duration-150" leave-from-class="opacity-100" leave-to-class="opacity-0">
      <div v-if="open" @click="closeModal" class="fixed inset-0 z-[100] flex items-center justify-center bg-black/40 backdrop-blur-sm p-4 overscroll-contain">
        <Transition enter-active-class="ease-out duration-200" enter-from-class="opacity-0 scale-95" enter-to-class="opacity-100 scale-100" leave-active-class="ease-in duration-150" leave-from-class="opacity-100 scale-100" leave-to-class="opacity-0 scale-95">
          <div v-if="open" class="bg-card w-full max-w-[1100px] rounded-[14px] shadow-2xl overflow-hidden flex flex-col max-h-[90vh]" @click.stop>
            <!-- Header -->
            <div class="flex items-center justify-between pt-3 pb-2 px-4 border-b border-border shrink-0">
              <h3 class="text-lg font-bold text-foreground">
                {{ isSingle ? (isVehicle ? t('inventory.editAssetVehicleDetail') : t('inventory.editAssetDetail')) : t('inventory.editAssetSelected') }}
              </h3>
              <button @click="closeModal" :disabled="isSubmitting" class="p-2 hover:bg-muted rounded-full transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                <X class="w-5 h-5 text-muted-foreground cursor-pointer" />
              </button>
            </div>

            <!-- Body (Scrollable) -->
            <div class="p-6 overflow-y-auto flex-1 space-y-6">
              <EditAssetForm
                ref="formRef"
                :active="open"
                :items="items"
                :lot="lot"
                :barang="barang"
                :locations="locations"
                :floors="floors"
                :rooms="rooms"
                :projects="projects"
                :users="users"
                @saved="handleSaved"
                @submitting="isSubmitting = $event"
              />
            </div>

            <!-- Footer -->
            <div class="py-3 px-4 border-t border-border flex items-center justify-between shrink-0">
              <p class="text-sm text-rose-500 italic font-medium">
                {{ isSingle ? t('inventory.requiredMarker') : t('inventory.bulkEmptyMarker') }}
              </p>
              <div class="flex items-center gap-3">
                <Button
                  @click="closeModal"
                  :disabled="isSubmitting"
                  variant="white"
                  size="xl"
                >
                  {{ t('common.cancel') }}
                </Button>
                <Button
                  @click="handleSubmit"
                  :disabled="isSubmitting"
                  variant="primary"
                  size="xl"
                  class="relative"
                >
                  <Loader2 v-if="isSubmitting" class="absolute inset-0 m-auto h-5 w-5 animate-spin" />
                  <span :class="{ 'opacity-0': isSubmitting }">
                    {{ isSingle ? t('inventory.saveChanges') : t('inventory.saveBulkChanges') }}
                  </span>
                </Button>
              </div>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>
