/**
 * Centralized asset status parsing, multi-status helpers, badge styling, and i18n label resolution.
 */

export const STATUS_KEY_MAP: Record<string, string> = {
  'belum_aktif': 'status.belumAktif',
  'aktif': 'status.aktif',
  'tersedia': 'status.tersedia',
  'di_assign_lt': 'status.diAssignLt',
  'assignment_tak_valid': 'status.assignmentTidakValid',
  'dipinjam_st': 'status.dipinjamSt',
  'dipinjam_sewa': 'status.dipinjamSewa',
  'tidak_aktif': 'status.tidakAktif',
  'pending': 'status.pending',
  'pending_dm': 'status.pendingDm',
  'pending_bod_boc': 'status.pendingBodBoc',
  'bagus': 'status.bagus',
  'rusak': 'status.rusak',
  'ditandai_rusak_total': 'status.ditandaiRusakTotal',
  'rusak_total': 'status.rusakTotal',
  'hilang': 'status.hilang',
  'dihapus': 'status.dihapus',
  'lisensi_kedaluwarsa': 'status.lisensiKedaluwarsa',
  'rejected': 'status.ditolak',
  'approved': 'status.disetujui',
  'success': 'status.sukses',
  'belum_diverifikasi': 'status.belumDiverifikasi',
  'verifikasi_ditolak': 'status.verifikasiDitolak',
  'wait': 'status.menungguApproval',
  'approve': 'status.diApprove',
  'confirm': 'status.dikonfirmasiAdmin',
  'menunggu_serah_terima': 'status.menungguSerahTerima',
  'handover': 'status.serahTerima',
  'borrow': 'status.dipinjam',
  'return': 'status.dipinjam',
  'cancelled': 'status.dibatalkan',
  'partial': 'status.parsial',
};

/**
 * Split a comma-separated status string or resolve activeStatus + status + approvalStatus into trimmed non-empty tokens.
 * Order: activeStatus first, then status tokens, then approvalStatus.
 */
export function parseAssetStatuses(
  rawStatus?: string | null,
  approvalStatus?: string | null,
  activeStatus?: string | null,
): string[] {
  const tokens: string[] = [];
  if (activeStatus) {
    const trimmed = String(activeStatus).trim();
    if (trimmed) tokens.push(trimmed);
  }
  if (rawStatus) {
    for (const s of String(rawStatus).split(',')) {
      const trimmed = s.trim();
      if (trimmed && !tokens.includes(trimmed)) tokens.push(trimmed);
    }
  }
  if (approvalStatus) {
    const trimmed = String(approvalStatus).trim();
    if (trimmed && !tokens.includes(trimmed)) {
      tokens.push(trimmed);
    }
  }
  return tokens;
}

/**
 * Check if an asset status string, approvalStatus, or activeStatus contains a specific status token (case-insensitive).
 */
export function hasAssetStatus(
  rawStatus?: string | null,
  target?: string | null,
  approvalStatus?: string | null,
  activeStatus?: string | null,
): boolean {
  if (!target) return false;
  const targetLower = target.trim().toLowerCase();
  return parseAssetStatuses(rawStatus, approvalStatus, activeStatus).some((s) => s.toLowerCase() === targetLower);
}

/**
 * Extract the primary base status (excluding pending* tokens), defaulting to 'tersedia'.
 */
export function getBaseAssetStatus(rawStatus?: string | null): string {
  const tokens = parseAssetStatuses(rawStatus);
  for (const token of tokens) {
    if (!token.toLowerCase().startsWith('pending')) {
      return token;
    }
  }
  return 'tersedia';
}

/**
 * Check if any status token on the asset restricts manual status/condition edits.
 */
export function isRestrictedAssetStatus(rawStatus?: string | null, activeStatus?: string | null): boolean {
  const tokens = parseAssetStatuses(rawStatus, null, activeStatus);
  if (tokens.length === 0) return false;
  return tokens.some((token) => {
    const s = token.toLowerCase();
    return (
      s === 'tidak_aktif' ||
      s === 'belum_aktif' ||
      s === 'dihapus' ||
      s === 'lisensi_kedaluwarsa' ||
      s === 'pending' ||
      s.startsWith('pending') ||
      s === 'belum_diverifikasi' ||
      s === 'verifikasi_ditolak' ||
      s === 'assignment_tak_valid'
    );
  });
}

/**
 * Check if maintenance can be performed on an asset given its status/approvalStatus/activeStatus.
 * Maintenance is disallowed for: 'tidak_aktif', 'belum_aktif', 'belum_diverifikasi', 'verifikasi_ditolak', 'lisensi_kedaluwarsa', 'dihapus'.
 */
export function isMaintenanceAllowed(
  rawStatus?: string | null,
  approvalStatus?: string | null,
  activeStatus?: string | null,
): boolean {
  const tokens = parseAssetStatuses(rawStatus, approvalStatus, activeStatus);
  if (tokens.length === 0) return true;
  return !tokens.some((token) => {
    const s = token.toLowerCase();
    return (
      s === 'tidak_aktif' ||
      s === 'belum_aktif' ||
      s === 'belum_diverifikasi' ||
      s === 'verifikasi_ditolak' ||
      s === 'lisensi_kedaluwarsa' ||
      s === 'dihapus'
    );
  });
}

/**
 * Resolve visual pill badge classes for a single status token.
 */
export function getAssetStatusBadgeClass(status?: string | null): string {
  const s = status?.trim();
  if (!s) return 'bg-gray-100 text-gray-800';
  const lower = s.toLowerCase();

  if (lower === 'belum_diverifikasi' || lower === 'belum_aktif') {
    return 'bg-amber-50 text-amber-900 border border-amber-300 dark:bg-amber-950/40 dark:text-amber-300 dark:border-amber-700';
  }
  if (lower === 'verifikasi_ditolak') {
    return 'bg-rose-50 text-rose-900 border border-rose-300 dark:bg-rose-950/40 dark:text-rose-300 dark:border-rose-700';
  }
  if (lower === 'assignment_tak_valid') {
    return 'bg-orange-100 text-orange-800 border border-orange-300 dark:bg-orange-950/40 dark:text-orange-300 dark:border-orange-700';
  }
  if (lower === 'tersedia' || lower === 'aktif') return 'bg-emerald-100 text-emerald-800';
  if (lower === 'di_assign_lt') {
    return 'bg-sky-100 text-sky-800 dark:bg-sky-950/40 dark:text-sky-300 dark:border-sky-700';
  }
  if (lower === 'dipinjam_st') return 'bg-amber-100 text-amber-800';
  if (lower === 'dipinjam_sewa') {
    return 'bg-indigo-100 text-indigo-800 dark:bg-indigo-950/40 dark:text-indigo-300 dark:border-indigo-700';
  }
  if (lower === 'tidak_aktif') return 'bg-gray-200 text-gray-800';
  if (lower === 'pending' || lower.startsWith('pending')) return 'bg-purple-100 text-purple-800';
  if (lower === 'bagus') return 'bg-emerald-100 text-emerald-800';
  if (lower === 'rusak') return 'bg-rose-100 text-rose-800';
  if (lower === 'ditandai_rusak_total') {
    return 'bg-red-50 text-red-700 border border-red-300 dark:bg-red-950/40 dark:text-red-300 dark:border-red-700';
  }
  if (lower === 'rusak_total') return 'bg-red-100 text-red-800';
  if (lower === 'hilang') return 'bg-rose-100 text-rose-800';
  if (lower === 'dihapus' || lower === 'lisensi_kedaluwarsa' || lower === 'rejected' || lower === 'cancelled') return 'bg-rose-100 text-rose-800';
  if (lower === 'approved' || lower === 'success') return 'bg-emerald-100 text-emerald-800';
  return 'bg-gray-100 text-gray-800';
}

/**
 * Resolve localized label for a single status token.
 */
export function getAssetStatusLabel(
  status?: string | null,
  t?: (key: string) => string,
  te?: (key: string) => boolean,
): string {
  if (!status) return '';
  const trimmed = status.trim();
  const key = STATUS_KEY_MAP[trimmed.toLowerCase()];
  if (key && t && (!te || te(key))) {
    const translated = t(key);
    if (translated && translated !== key) {
      return translated;
    }
  }
  return trimmed;
}

/**
 * Format a potentially comma-separated status string into comma-separated localized labels.
 */
export function formatAssetStatusLabels(
  rawStatus?: string | null,
  t?: (key: string) => string,
  te?: (key: string) => boolean,
): string {
  const tokens = parseAssetStatuses(rawStatus);
  if (tokens.length === 0) return '';
  return tokens.map((token) => getAssetStatusLabel(token, t, te)).join(', ');
}

export const CONDITION_KEY_MAP: Record<string, string> = {
  'bagus': 'inventory.conditionGood',
  'rusak': 'inventory.conditionDamaged',
  'ditandai_rusak_total': 'inventory.conditionMarkedTotalDamage',
  'rusak_total': 'inventory.conditionTotalDamage',
  'hilang': 'inventory.conditionLost',
};

export function getConditionLabel(
  cond?: string | null,
  t?: (key: string) => string,
  te?: (key: string) => boolean,
): string {
  if (!cond || cond === '-') return '';
  const trimmed = cond.trim();
  const key = CONDITION_KEY_MAP[trimmed.toLowerCase()];
  if (key && t && (!te || te(key))) {
    const translated = t(key);
    if (translated && translated !== key) {
      return translated;
    }
  }
  return trimmed;
}

export function getConditionColorClass(cond?: string | null): string {
  if (!cond) return 'text-foreground';
  const c = cond.trim().toLowerCase();
  if (c === 'bagus') return 'text-emerald-600 dark:text-emerald-500 font-semibold';
  if (c === 'lelang/hibah') return 'text-purple-600 dark:text-purple-500 font-semibold';
  if (c === 'rusak' || c === 'rusak_total' || c === 'ditandai_rusak_total' || c === 'hilang') {
    return 'text-rose-600 dark:text-rose-500 font-semibold';
  }
  return 'text-foreground';
}
