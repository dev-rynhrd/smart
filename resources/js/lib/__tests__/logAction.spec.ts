import { describe, it, expect, beforeEach } from 'vitest';
import { getLocalizedLogAction, LOG_ACTION_KEY_MAP, renderLogNote } from '../logAction';
import { setI18nLanguage } from '@/locales';
import { isVNode } from 'vue';

describe('logAction utility', () => {
  beforeEach(() => {
    setI18nLanguage('id');
  });

  it('translates all core audit actions to Indonesian when active locale is id', () => {
    setI18nLanguage('id');
    expect(getLocalizedLogAction('Registrasi')).toBe('Registrasi');
    expect(getLocalizedLogAction('Perubahan status')).toBe('Perubahan Status');
    expect(getLocalizedLogAction('Perubahan kondisi')).toBe('Perubahan Kondisi');
    expect(getLocalizedLogAction('Pemindahan')).toBe('Pemindahan');
    expect(getLocalizedLogAction('Peminjaman')).toBe('Peminjaman');
    expect(getLocalizedLogAction('Pengembalian')).toBe('Pengembalian');
    expect(getLocalizedLogAction('Pemeliharaan')).toBe('Pemeliharaan');
    expect(getLocalizedLogAction('Approval')).toBe('Persetujuan');
    expect(getLocalizedLogAction('Persetujuan')).toBe('Persetujuan');
    expect(getLocalizedLogAction('Penghapusan')).toBe('Penghapusan');
    expect(getLocalizedLogAction('Deaktivasi')).toBe('Penghapusan');
    expect(getLocalizedLogAction('Adjustment')).toBe('Penyesuaian');
    expect(getLocalizedLogAction('Assignment')).toBe('Assignment');
    expect(getLocalizedLogAction('Disapproval')).toBe('Penolakan');
    expect(getLocalizedLogAction('Penolakan')).toBe('Penolakan');
    expect(getLocalizedLogAction('Quality Control')).toBe('Quality Control');
    expect(getLocalizedLogAction('Pemeriksaan QC')).toBe('Quality Control');
    expect(getLocalizedLogAction('Perubahan QC')).toBe('Quality Control');
  });

  it('translates all core audit actions to English when active locale is en', () => {
    setI18nLanguage('en');
    expect(getLocalizedLogAction('Registrasi')).toBe('Registration');
    expect(getLocalizedLogAction('Perubahan status')).toBe('Status Change');
    expect(getLocalizedLogAction('Perubahan kondisi')).toBe('Condition Change');
    expect(getLocalizedLogAction('Pemindahan')).toBe('Relocation');
    expect(getLocalizedLogAction('Peminjaman')).toBe('Borrowing');
    expect(getLocalizedLogAction('Pengembalian')).toBe('Return');
    expect(getLocalizedLogAction('Pemeliharaan')).toBe('Maintenance');
    expect(getLocalizedLogAction('Approval')).toBe('Approval');
    expect(getLocalizedLogAction('Persetujuan')).toBe('Approval');
    expect(getLocalizedLogAction('Penghapusan')).toBe('Deletion');
    expect(getLocalizedLogAction('Deaktivasi')).toBe('Deletion');
    expect(getLocalizedLogAction('Adjustment')).toBe('Adjustment');
    expect(getLocalizedLogAction('Assignment')).toBe('Assignment');
    expect(getLocalizedLogAction('Disapproval')).toBe('Disapproval');
    expect(getLocalizedLogAction('Penolakan')).toBe('Disapproval');
    expect(getLocalizedLogAction('Quality Control')).toBe('Quality Control');
    expect(getLocalizedLogAction('Pemeriksaan QC')).toBe('Quality Control');
    expect(getLocalizedLogAction('Perubahan QC')).toBe('Quality Control');
  });

  it('handles case insensitivity and underscore variations', () => {
    setI18nLanguage('en');
    expect(getLocalizedLogAction('perubahan_status')).toBe('Status Change');
    expect(getLocalizedLogAction('perubahan_kondisi')).toBe('Condition Change');
    expect(getLocalizedLogAction('registrasi')).toBe('Registration');
    expect(getLocalizedLogAction('Assignment Tak Valid')).toBe('Invalid Assignment');
    setI18nLanguage('id');
    expect(getLocalizedLogAction('Assignment Tak Valid')).toBe('Assignment Tak Valid');
  });

  it('supports passing custom component-scoped translator function', () => {
    const mockT = (key: string) => `mock:${key}`;
    expect(getLocalizedLogAction('Registrasi', mockT)).toBe('mock:admin.logActionTypes.registrasi');
  });

  it('falls back gracefully on unknown, empty or dash values', () => {
    expect(getLocalizedLogAction(null)).toBe('-');
    expect(getLocalizedLogAction(undefined)).toBe('-');
    expect(getLocalizedLogAction('-')).toBe('-');
    expect(getLocalizedLogAction('UnknownAction123')).toBe('UnknownAction123');
  });

  describe('renderLogNote', () => {
    it('returns dash for null, undefined or empty notes', () => {
      expect(renderLogNote(null)).toBe('-');
      expect(renderLogNote(undefined)).toBe('-');
      expect(renderLogNote('')).toBe('-');
      expect(renderLogNote('-')).toBe('-');
    });

    it('returns plain text when no requestId is provided', () => {
      const vnode = renderLogNote('Peminjaman (ST) 2026-11-0002 untuk Yoga (265656).');
      expect(isVNode(vnode)).toBe(true);
      expect((vnode as any).children[0]).toBe('Peminjaman (ST) 2026-11-0002 untuk Yoga (265656).');
    });

    it('renders interactive link when requestId and request number are present in note', () => {
      const vnode = renderLogNote(
        'Peminjaman (ST) 2026-11-0002 untuk Yoga (265656). Catatan: Keperluan site.',
        42,
        '2026-11-0002'
      );
      expect(isVNode(vnode)).toBe(true);
      const children = (vnode as any).children;
      expect(children).toHaveLength(3);
      expect(children[0]).toBe('Peminjaman (ST) ');
      expect(isVNode(children[1])).toBe(true);
      expect(children[1].props.href).toBe('/smart/requests/2026-11-0002');
      expect(children[2]).toBe(' untuk Yoga (265656). Catatan: Keperluan site.');
    });

    it('renders list items when note contains pipeline delimiter', () => {
      const vnode = renderLogNote('Line 1 | Line 2', null);
      expect(isVNode(vnode)).toBe(true);
      expect((vnode as any).type).toBe('ul');
      expect((vnode as any).children).toHaveLength(2);
    });
  });
});
