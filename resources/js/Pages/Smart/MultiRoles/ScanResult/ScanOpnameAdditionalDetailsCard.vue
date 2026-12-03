<script setup lang="ts">
/**
 * Collapsible Additional Details card for ScanOpnameTab.
 * Mirrors the desktop Edit Asset additional attributes while deferring heavy DOM mounting until expanded.
 */
import { computed, ref } from 'vue';
import { useI18n } from 'vue-i18n';
import { ChevronDown } from 'lucide-vue-next';
import { Button } from '@/Components/ui/button';
import {
  DropdownMenu,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuTrigger,
} from '@/Components/ui/dropdown-menu';
import { Field, FieldLabel, FieldContent, FieldError } from '@/Components/ui/field';
import Combobox from '@/Components/Combobox.vue';

interface Props {
  form: any;
  projects?: any[];
  isBorrowingTypeDisabled?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
  projects: () => [],
  isBorrowingTypeDisabled: false,
});

const { t } = useI18n();
const isOpen = ref(false);

const projectOptions = computed(() => {
  return (props.projects || []).map((p: any) => ({
    id: p.id ?? p.id_project,
    name: p.no_project ? `[${p.no_project}] ${p.project_name}` : (p.name || p.project_name),
  }));
});
</script>

<template>
  <div class="bg-card rounded-2xl border border-border overflow-hidden shadow-sm">
    <button
      type="button"
      @click="isOpen = !isOpen"
      class="w-full px-4 py-3 border-b border-border bg-muted/20 flex items-center justify-between transition-colors hover:bg-muted/30 cursor-pointer focus:outline-none"
      :aria-expanded="isOpen"
    >
      <h3 class="text-xs font-bold text-foreground uppercase tracking-wider">
        {{ t('scanner.additionalDetails') || t('inventory.moreInfo') }}
      </h3>
      <ChevronDown
        class="w-4 h-4 text-foreground/70 transition-transform duration-200 transform"
        :class="{ 'rotate-180': isOpen }"
      />
    </button>

    <Transition
      enter-active-class="transition-all duration-200 ease-out"
      enter-from-class="opacity-0 -translate-y-1"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition-all duration-150 ease-in"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 -translate-y-1"
    >
      <div v-if="isOpen" class="p-4 space-y-4">
        <!-- Specification -->
        <Field :data-invalid="!!form.errors.specification || undefined">
          <FieldLabel><span>{{ t('inventory.specification') }}</span></FieldLabel>
          <FieldContent>
            <textarea
              v-model="form.specification"
              rows="2"
              maxlength="255"
              :placeholder="t('inventory.specificationPlaceholder')"
              class="w-full px-4 py-2 text-sm border border-input rounded-xl bg-background focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors resize-none"
            />
          </FieldContent>
          <FieldError v-if="form.errors.specification">{{ form.errors.specification }}</FieldError>
        </Field>

        <!-- Borrowing Type (LT / ST) -->
        <Field :data-disabled="isBorrowingTypeDisabled || undefined" :data-invalid="!!form.errors.borrowing_type || undefined">
          <FieldLabel>
            <span>{{ t('inventory.borrowingType') }}</span>
          </FieldLabel>
          <FieldContent>
            <div
              v-if="isBorrowingTypeDisabled"
              class="w-full flex items-center justify-between px-4 py-2 text-sm border border-input rounded-xl bg-muted/30 text-muted-foreground cursor-not-allowed h-10 select-none"
            >
              <span>{{ form.borrowing_type ? String(form.borrowing_type).toUpperCase() : '' }}</span>
              <ChevronDown class="w-4 h-4 opacity-50" />
            </div>
            <DropdownMenu v-else>
              <DropdownMenuTrigger asChild>
                <Button variant="outline" type="button" class="w-full justify-between rounded-xl font-normal h-10 px-4 text-foreground">
                  {{ form.borrowing_type ? form.borrowing_type.toUpperCase() : '' }}
                  <ChevronDown class="w-4 h-4 opacity-50" />
                </Button>
              </DropdownMenuTrigger>
              <DropdownMenuContent align="start" class="w-(--reka-dropdown-menu-trigger-width) min-w-(--reka-dropdown-menu-trigger-width) rounded-xl z-[1001]">
                <DropdownMenuItem @select="form.borrowing_type = 'lt'">LT</DropdownMenuItem>
                <DropdownMenuItem @select="form.borrowing_type = 'st'">ST</DropdownMenuItem>
              </DropdownMenuContent>
            </DropdownMenu>
          </FieldContent>
          <FieldError v-if="form.errors.borrowing_type">{{ form.errors.borrowing_type }}</FieldError>
        </Field>

        <!-- Unit Price -->
        <Field :data-invalid="!!form.errors.price || undefined">
          <FieldLabel><span>{{ t('scanner.unitPrice') }}</span></FieldLabel>
          <FieldContent>
            <div class="flex rounded-xl border border-input bg-background focus-within:ring-2 focus-within:ring-primary/20 focus-within:border-primary transition-colors h-10 overflow-hidden w-full">
              <span class="inline-flex items-center px-3 bg-muted/10 text-muted-foreground text-sm border-r border-input select-none font-medium">Rp</span>
              <input
                type="number"
                v-model="form.price"
                :placeholder="t('scanner.unitPricePlaceholder')"
                min="0"
                class="flex-1 min-w-0 px-4 py-2 text-sm bg-transparent border-0 focus:outline-none focus:ring-0 transition-colors h-full"
              />
            </div>
          </FieldContent>
          <FieldError v-if="form.errors.price">{{ form.errors.price }}</FieldError>
        </Field>

        <!-- Classification (Aset / Inventaris) -->
        <Field :data-invalid="!!form.errors.classification || undefined">
          <FieldLabel>
            <span>{{ t('inventory.classification') }}</span>
          </FieldLabel>
          <FieldContent>
            <DropdownMenu>
              <DropdownMenuTrigger asChild>
                <Button variant="outline" type="button" class="w-full justify-between rounded-xl font-normal h-10 px-4 text-foreground">
                  {{ form.classification === 'aset' ? t('inventory.classificationAsset') : t('inventory.classificationInventory') }}
                  <ChevronDown class="w-4 h-4 opacity-50" />
                </Button>
              </DropdownMenuTrigger>
              <DropdownMenuContent align="start" class="w-(--reka-dropdown-menu-trigger-width) min-w-(--reka-dropdown-menu-trigger-width) rounded-xl z-[1001]">
                <DropdownMenuItem @select="form.classification = 'aset'">{{ t('inventory.classificationAsset') }}</DropdownMenuItem>
                <DropdownMenuItem @select="form.classification = 'inventaris'">{{ t('inventory.classificationInventory') }}</DropdownMenuItem>
              </DropdownMenuContent>
            </DropdownMenu>
          </FieldContent>
          <FieldError v-if="form.errors.classification">{{ form.errors.classification }}</FieldError>
        </Field>

        <!-- Ownership (Kepemilikan) -->
        <Field :data-invalid="!!form.errors.is_non_owned || undefined">
          <FieldLabel>
            <span>{{ t('inventory.ownership') }}</span>
          </FieldLabel>
          <FieldContent>
            <DropdownMenu>
              <DropdownMenuTrigger asChild>
                <Button variant="outline" type="button" class="w-full justify-between rounded-xl font-normal h-10 px-4 text-foreground">
                  {{ form.is_non_owned ? t('inventory.managedOnly') : t('inventory.companyOwned') }}
                  <ChevronDown class="w-4 h-4 opacity-50" />
                </Button>
              </DropdownMenuTrigger>
              <DropdownMenuContent align="start" class="w-(--reka-dropdown-menu-trigger-width) min-w-(--reka-dropdown-menu-trigger-width) rounded-xl z-[1001]">
                <DropdownMenuItem @select="form.is_non_owned = false">{{ t('inventory.companyOwned') }}</DropdownMenuItem>
                <DropdownMenuItem @select="form.is_non_owned = true">{{ t('inventory.managedOnly') }}</DropdownMenuItem>
              </DropdownMenuContent>
            </DropdownMenu>
          </FieldContent>
          <FieldError v-if="form.errors.is_non_owned">{{ form.errors.is_non_owned }}</FieldError>
        </Field>

        <!-- Burden (Corporate / Project) -->
        <Field :data-invalid="!!form.errors.burden || undefined">
          <FieldLabel>
            <span>{{ t('inventory.burden') }}</span>
          </FieldLabel>
          <FieldContent>
            <DropdownMenu>
              <DropdownMenuTrigger asChild>
                <Button variant="outline" type="button" class="w-full justify-between rounded-xl font-normal h-10 px-4 text-foreground">
                  {{ form.burden === 'project' ? t('inventory.project') : t('inventory.corporate') }}
                  <ChevronDown class="w-4 h-4 opacity-50" />
                </Button>
              </DropdownMenuTrigger>
              <DropdownMenuContent align="start" class="w-(--reka-dropdown-menu-trigger-width) min-w-(--reka-dropdown-menu-trigger-width) rounded-xl z-[1001]">
                <DropdownMenuItem @select="form.burden = 'corporate'">{{ t('inventory.corporate') }}</DropdownMenuItem>
                <DropdownMenuItem @select="form.burden = 'project'">{{ t('inventory.project') }}</DropdownMenuItem>
              </DropdownMenuContent>
            </DropdownMenu>
          </FieldContent>
          <FieldError v-if="form.errors.burden">{{ form.errors.burden }}</FieldError>
        </Field>

        <!-- Project selector (when Burden is project) -->
        <Field v-if="form.burden === 'project'" :data-invalid="!!form.errors.project_id || undefined">
          <FieldLabel>
            <span>{{ t('inventory.project') }}</span>
          </FieldLabel>
          <FieldContent>
            <Combobox
              v-model="form.project_id"
              :options="projectOptions"
              :search-placeholder="t('inventory.searchProjectPlaceholder')"
              :default-label="t('inventory.selectProject')"
              width-class="w-full h-10 px-4 rounded-xl"
              :error="!!form.errors.project_id"
            />
          </FieldContent>
          <FieldError v-if="form.errors.project_id">{{ form.errors.project_id }}</FieldError>
        </Field>

        <!-- Serial Number -->
        <Field :data-invalid="!!form.errors.serial_number || undefined">
          <FieldLabel for="scan-opname-serial-number">
            <span>{{ t('inventory.serialNumber') }}</span>
          </FieldLabel>
          <FieldContent>
            <input
              id="scan-opname-serial-number"
              type="text"
              v-model="form.serial_number"
              :placeholder="t('inventory.serialNumberPlaceholder')"
              class="w-full px-4 py-2 text-sm border rounded-xl bg-background focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors h-10"
              :class="[form.errors.serial_number ? 'border-destructive' : 'border-input']"
            />
          </FieldContent>
          <FieldError v-if="form.errors.serial_number">{{ form.errors.serial_number }}</FieldError>
        </Field>

        <!-- Warranty End Date -->
        <Field :data-invalid="!!form.errors.warranty_date || undefined">
          <FieldLabel for="scan-opname-warranty-date">
            <span>{{ t('inventory.warrantyDate') }}</span>
          </FieldLabel>
          <FieldContent>
            <input
              id="scan-opname-warranty-date"
              type="date"
              v-model="form.warranty_date"
              class="w-full px-4 py-2 text-sm border rounded-xl bg-background focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors h-10"
              :class="[form.errors.warranty_date ? 'border-destructive' : 'border-input']"
            />
          </FieldContent>
          <FieldError v-if="form.errors.warranty_date">{{ form.errors.warranty_date }}</FieldError>
        </Field>
      </div>
    </Transition>
  </div>
</template>
