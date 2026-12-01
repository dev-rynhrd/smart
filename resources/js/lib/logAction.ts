/**
 * Log Action standardization and localization utilities.
 * Single source of truth for log actions across the application.
 */
import { h, type VNode } from 'vue';
import { router } from '@inertiajs/vue3';
import { ExternalLink } from 'lucide-vue-next';
import { i18n } from '@/locales';

export const LOG_ACTION_KEY_MAP: Record<string, string> = {
  'registrasi': 'admin.logActionTypes.registrasi',
  'registration': 'admin.logActionTypes.registrasi',
  'perubahan status': 'admin.logActionTypes.perubahanStatus',
  'perubahan_status': 'admin.logActionTypes.perubahanStatus',
  'status change': 'admin.logActionTypes.perubahanStatus',
  'perubahan kondisi': 'admin.logActionTypes.perubahanKondisi',
  'perubahan_kondisi': 'admin.logActionTypes.perubahanKondisi',
  'condition change': 'admin.logActionTypes.perubahanKondisi',
  'pemindahan': 'admin.logActionTypes.pemindahan',
  'relocation': 'admin.logActionTypes.pemindahan',
  'transfer': 'admin.logActionTypes.pemindahan',
  'peminjaman': 'admin.logActionTypes.peminjaman',
  'borrowing': 'admin.logActionTypes.peminjaman',
  'loan': 'admin.logActionTypes.peminjaman',
  'pengembalian': 'admin.logActionTypes.pengembalian',
  'return': 'admin.logActionTypes.pengembalian',
  'pemeliharaan': 'admin.logActionTypes.pemeliharaan',
  'maintenance': 'admin.logActionTypes.pemeliharaan',
  'approval': 'admin.logActionTypes.approval',
  'persetujuan': 'admin.logActionTypes.approval',
  'penghapusan': 'admin.logActionTypes.penghapusan',
  'disposal': 'admin.logActionTypes.penghapusan',
  'deaktivasi': 'admin.logActionTypes.deaktivasi',
  'deactivation': 'admin.logActionTypes.deaktivasi',
  'deletion': 'admin.logActionTypes.deaktivasi',
  'penyesuaian': 'admin.logActionTypes.adjustment',
  'adjustment': 'admin.logActionTypes.adjustment',
  'stok masuk': 'admin.logActionTypes.stockIn',
  'stock in': 'admin.logActionTypes.stockIn',
  'stock_in': 'admin.logActionTypes.stockIn',
  'stok keluar': 'admin.logActionTypes.stockOut',
  'stock out': 'admin.logActionTypes.stockOut',
  'stock_out': 'admin.logActionTypes.stockOut',
  'create': 'admin.logActionTypes.create',
  'tambah': 'admin.logActionTypes.create',
  'update': 'admin.logActionTypes.update',
  'ubah': 'admin.logActionTypes.update',
  'delete': 'admin.logActionTypes.delete',
  'hapus': 'admin.logActionTypes.delete',
  'assignment': 'admin.logActionTypes.assignment',
  'penetapan': 'admin.logActionTypes.assignment',
  'assignment tak valid': 'admin.logActionTypes.assignmentTakValid',
  'assignment tidak valid': 'admin.logActionTypes.assignmentTakValid',
  'invalid assignment': 'admin.logActionTypes.assignmentTakValid',
  'disapproval': 'admin.logActionTypes.disapproval',
  'penolakan': 'admin.logActionTypes.disapproval',
  'quality control': 'admin.logActionTypes.qualityControl',
  'quality_control': 'admin.logActionTypes.qualityControl',
  'qc': 'admin.logActionTypes.qualityControl',
  'pemeriksaan qc': 'admin.logActionTypes.qualityControl',
  'perubahan qc': 'admin.logActionTypes.qualityControl',
  'stock opname': 'admin.logActionTypes.stockOpname',
  'stock_opname': 'admin.logActionTypes.stockOpname',
  'transfer opname': 'admin.logActionTypes.transferOpname',
  'transfer_opname': 'admin.logActionTypes.transferOpname',
  'pengembalian assignment': 'admin.logActionTypes.pengembalianAssignment',
};

/**
 * Normalizes and localizes the audit action string based on the active language.
 *
 * @param action - Raw action string from database/lifecycle log
 * @param t - Optional component-scoped translate function to maintain vue reactivity
 * @returns Localized action string
 */
export function getLocalizedLogAction(
  action: string | null | undefined,
  t?: (key: string) => string
): string {
  if (!action || action === '-') return '-';
  const key = LOG_ACTION_KEY_MAP[action.trim().toLowerCase()];
  if (key) {
    if (t) {
      return t(key);
    }
    if ((i18n.global as any).te && (i18n.global as any).te(key)) {
      return (i18n.global as any).t(key);
    }
  }
  return action;
}

/**
 * Renders an audit log note, automatically turning any associated request number
 * into an interactive, clickable SPA link to the request detail page.
 */
export function renderLogNote(
  note: string | null | undefined,
  requestId?: number | null,
  requestNumber?: string | null
): VNode | string {
  if (!note || note === '-') return '-';

  const formatLine = (line: string): (string | VNode)[] => {
    if (!requestId) return [line];

    const targetNumber = requestNumber || line.match(/\b\d{4}-\d{2}-\d{4}\b/)?.[0];
    if (!targetNumber || !line.includes(targetNumber)) {
      return [line];
    }

    const idx = line.indexOf(targetNumber);
    const before = line.substring(0, idx);
    const after = line.substring(idx + targetNumber.length);

    const linkVNode = h(
      'a',
      {
        href: `/smart/requests/${targetNumber}`,
        class: 'text-primary font-semibold hover:underline inline-flex items-center gap-1 cursor-pointer no-underline',
        onClick: (e: MouseEvent) => {
          e.preventDefault();
          e.stopPropagation();
          router.visit(`/smart/requests/${targetNumber}`);
        },
      },
      [
        targetNumber,
        h(ExternalLink, { class: 'inline-block h-3 w-3 text-primary/70 shrink-0' }),
      ]
    );

    return [before, linkVNode, after];
  };

  if (note.includes(' | ')) {
    const lines = note.split(' | ');
    return h(
      'ul',
      { class: 'list-disc pl-4 space-y-0.5 text-muted-foreground whitespace-normal text-left min-w-[200px]' },
      lines.map((line) => h('li', {}, formatLine(line)))
    );
  }

  return h(
    'div',
    { class: 'text-muted-foreground whitespace-normal text-left min-w-[200px]' },
    formatLine(note)
  );
}
