import { describe, it, expect } from 'vitest';
import {
  parseAssetStatuses,
  hasAssetStatus,
  getBaseAssetStatus,
  isRestrictedAssetStatus,
  getAssetStatusBadgeClass,
  getAssetStatusLabel,
  isMaintenanceAllowed,
  formatAssetStatusLabels,
} from '../assetStatus';

describe('assetStatus utility', () => {
  it('parses single and comma-separated asset statuses', () => {
    expect(parseAssetStatuses(null)).toEqual([]);
    expect(parseAssetStatuses('')).toEqual([]);
    expect(parseAssetStatuses('tersedia')).toEqual(['tersedia']);
    expect(parseAssetStatuses('tersedia,pending_dm')).toEqual(['tersedia', 'pending_dm']);
    expect(parseAssetStatuses(' tidak_aktif , pending_bod_boc ')).toEqual(['tidak_aktif', 'pending_bod_boc']);
  });

  it('checks hasAssetStatus case-insensitively across comma-separated tokens', () => {
    expect(hasAssetStatus('tersedia,pending_dm', 'pending_dm')).toBe(true);
    expect(hasAssetStatus('tersedia,pending_dm', 'TERSEDIA')).toBe(true);
    expect(hasAssetStatus('tidak_aktif,pending_bod_boc', 'pending_bod_boc')).toBe(true);
    expect(hasAssetStatus('tidak_aktif,pending_bod_boc', 'dihapus')).toBe(false);
  });

  it('extracts base asset status excluding pending tokens', () => {
    expect(getBaseAssetStatus('tersedia,pending_dm')).toBe('tersedia');
    expect(getBaseAssetStatus('tidak_aktif,pending_bod_boc')).toBe('tidak_aktif');
    expect(getBaseAssetStatus('pending_dm')).toBe('tersedia');
    expect(getBaseAssetStatus('dihapus')).toBe('dihapus');
  });

  it('identifies restricted asset statuses accurately', () => {
    expect(isRestrictedAssetStatus('tersedia')).toBe(false);
    expect(isRestrictedAssetStatus('dipinjam_st')).toBe(false);
    expect(isRestrictedAssetStatus('tersedia,pending_dm')).toBe(true);
    expect(isRestrictedAssetStatus('tidak_aktif,pending_bod_boc')).toBe(true);
    expect(isRestrictedAssetStatus('dihapus')).toBe(true);
    expect(isRestrictedAssetStatus('belum_diverifikasi')).toBe(true);
    expect(isRestrictedAssetStatus('lisensi_kedaluwarsa')).toBe(true);
    expect(isRestrictedAssetStatus('assignment_tak_valid')).toBe(true);
  });

  it('determines whether maintenance is allowed accurately based on status', () => {
    // Allowed statuses
    expect(isMaintenanceAllowed('tersedia')).toBe(true);
    expect(isMaintenanceAllowed('dipinjam_st')).toBe(true);
    expect(isMaintenanceAllowed('di_assign_lt')).toBe(true);
    expect(isMaintenanceAllowed('rusak')).toBe(true);

    // Disallowed statuses
    expect(isMaintenanceAllowed('tidak_aktif')).toBe(false);
    expect(isMaintenanceAllowed('belum_aktif')).toBe(false);
    expect(isMaintenanceAllowed('belum_diverifikasi')).toBe(false);
    expect(isMaintenanceAllowed('verifikasi_ditolak')).toBe(false);
    expect(isMaintenanceAllowed('lisensi_kedaluwarsa')).toBe(false);
    expect(isMaintenanceAllowed('dihapus')).toBe(false);

    // Multi-status checks
    expect(isMaintenanceAllowed('tersedia, pending_dm')).toBe(true);
    expect(isMaintenanceAllowed('tidak_aktif, pending_dm')).toBe(false);
    expect(isMaintenanceAllowed('tersedia', 'belum_diverifikasi')).toBe(false);
  });

  it('resolves badge classes and localized labels', () => {
    expect(getAssetStatusBadgeClass('tersedia')).toContain('bg-emerald-100');
    expect(getAssetStatusBadgeClass('di_assign_lt')).toContain('bg-sky-100');
    expect(getAssetStatusBadgeClass('assignment_tak_valid')).toContain('bg-orange-100');
    expect(getAssetStatusBadgeClass('dipinjam_st')).toContain('bg-amber-100');
    expect(getAssetStatusBadgeClass('dipinjam_sewa')).toContain('bg-indigo-100');
    expect(getAssetStatusBadgeClass('pending_dm')).toContain('bg-purple-100');
    expect(getAssetStatusBadgeClass('ditandai_rusak_total')).toContain('bg-red-50');
    expect(getAssetStatusBadgeClass('ditandai_rusak_total')).toContain('text-red-700');
    expect(getAssetStatusBadgeClass('belum_aktif')).toContain('bg-amber-50');
    expect(getAssetStatusBadgeClass('aktif')).toContain('bg-emerald-100');
    expect(getAssetStatusBadgeClass('tidak_aktif')).toContain('bg-gray-200');
    expect(getAssetStatusBadgeClass('dihapus')).toContain('bg-rose-100');
    expect(getAssetStatusBadgeClass('lisensi_kedaluwarsa')).toContain('bg-rose-100');

    const mockT = (k: string) => ({
      'status.tersedia': 'Available',
      'status.diAssignLt': 'Di-assign (LT)',
      'status.assignmentTidakValid': 'Invalid Assignment',
      'status.dipinjamSt': 'Borrowed (ST)',
      'status.pendingDm': 'Pending:DM',
      'status.tidakAktif': 'Inactive',
      'status.pendingBodBoc': 'Pending:BoD/BoC',
      'status.dihapus': 'Deleted',
      'status.lisensiKedaluwarsa': 'License Expired',
    }[k] || k);

    expect(getAssetStatusLabel('tersedia', mockT)).toBe('Available');
    expect(getAssetStatusLabel('di_assign_lt', mockT)).toBe('Di-assign (LT)');
    expect(getAssetStatusLabel('assignment_tak_valid', mockT)).toBe('Invalid Assignment');
    expect(getAssetStatusLabel('dipinjam_st', mockT)).toBe('Borrowed (ST)');
    expect(getAssetStatusLabel('lisensi_kedaluwarsa', mockT)).toBe('License Expired');
    expect(formatAssetStatusLabels('tidak_aktif,pending_bod_boc', mockT)).toBe('Inactive, Pending:BoD/BoC');
  });
});
