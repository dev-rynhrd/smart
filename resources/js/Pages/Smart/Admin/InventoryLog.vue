<script setup lang="ts">
/**
 * Dedicated Inventory Logs Audit Trail Page component.
 * Uses reusable InventoryLogCard inside AppLayout.
 */
import { useI18n } from 'vue-i18n';
import AppLayout from '@/Layouts/AppLayout.vue';
import InventoryLogCard, { type InventoryLogItem } from '@/Pages/Smart/Admin/StockManagement/Tabs/components/InventoryLogCard.vue';

const props = defineProps<{
  logs: InventoryLogItem[];
}>();

const { t } = useI18n();
</script>

<template>
  <AppLayout :title="t('admin.inventoryLogTitle')">
    <div class="space-y-4">
      <InventoryLogCard :logs="props.logs" />
    </div>
  </AppLayout>
</template>
