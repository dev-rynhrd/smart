import { describe, it, expect, beforeEach, vi } from 'vitest';
import { reactive } from 'vue';
import { mount } from '@vue/test-utils';
import { i18n, setI18nLanguage } from '@/locales';
import ScanOpnameTab from '../ScanOpnameTab.vue';

const mockPost = vi.fn();

vi.mock('@inertiajs/vue3', async (importOriginal) => {
  const actual: any = await importOriginal();
  return {
    ...actual,
    useForm: (initial: any) =>
      reactive({
        ...initial,
        errors: {},
        processing: false,
        clearErrors: vi.fn(),
        transform: vi.fn().mockReturnThis(),
        post: mockPost,
      }),
  };
});

(globalThis as any).route = (name: string) => `/${name.replace(/\./g, '/')}`;

describe('ScanOpnameTab', () => {
  beforeEach(() => {
    setI18nLanguage('en');
    vi.clearAllMocks();
  });

  it('disables holder transfer options for Dipinjam (ST) assets', () => {
    const wrapper = mount(ScanOpnameTab, {
      props: {
        asset: {
          id: 1,
          number: 'AST-001',
          status: 'Dipinjam (ST)',
          condition: 'Bagus',
          location_id: 1,
          is_opname_allowed: true,
          active_borrowing: { user_id: 2, user_name: 'Borrower ST' },
        },
        locations: [{ id: 1, name: 'Warehouse', full_name: 'Warehouse' }],
        users: [{ id: 2, name: 'Borrower ST' }, { id: 3, name: 'Colleague' }],
      },
      global: { plugins: [i18n] },
    });

    expect(wrapper.text()).toContain('Existing Data');
    expect(wrapper.text()).toContain('Disabled for Borrowing');
    expect(wrapper.findAll('[role="radio"]')).toHaveLength(0);
  });

  it('selects transfer option without DM approval or risk-tier warning notice', async () => {
    const wrapper = mount(ScanOpnameTab, {
      props: {
        asset: {
          id: 2,
          number: 'AST-002',
          status: 'Di-assign (LT)',
          condition: 'Bagus',
          location: 'Gudang Utama',
          floor: 'Lantai 1',
          room: 'Ruang A',
          location_id: 1,
          is_opname_allowed: true,
          is_assigned_to_location: false,
          active_borrowing: { user_id: 2, user_name: 'User A' },
        },
        locations: [{ id: 1, name: 'Floor 3', full_name: 'Floor 3' }],
        users: [{ id: 2, name: 'User A' }, { id: 3, name: 'User B' }],
      },
      global: { plugins: [i18n] },
    });

    expect(wrapper.text()).toContain('User A');
    expect(wrapper.text()).toContain('Gudang Utama');

    const transferRadio = wrapper.find('[role="radio"][value="transfer"]');
    expect(transferRadio.exists()).toBe(true);
    await transferRadio.trigger('click');

    expect(wrapper.text()).toContain('Select Actual User');
    expect(wrapper.text()).not.toContain('Low Risk');
    expect(wrapper.text()).not.toContain('High Risk');
  });

  it('renders Quality Control, Photo, Additional Details without Notes, and supports Tersedia assign_to_location', async () => {
    const wrapper = mount(ScanOpnameTab, {
      props: {
        asset: {
          id: 4,
          number: 'AST-004',
          status: 'Tersedia',
          condition: 'Bagus',
          qc_pass: true,
          last_qc: '2026-11-10 09:00',
          location_id: 1,
          is_opname_allowed: true,
          serial_number: 'SN-OPN-04',
          warranty_date: '2028-05-10',
        },
        locations: [{ id: 1, name: 'Warehouse', full_name: 'Warehouse', is_active: true }],
        projects: [{ id: 101, no_project: 'PRJ-101', project_name: 'Alpha Project' }],
        users: [{ id: 10, name: 'PIC User' }],
      },
      global: { plugins: [i18n] },
    });

    const text = wrapper.text();
    expect(text).toContain('QC Pass');
    expect(text).toContain('Upload');
    expect(text).toContain('Take Photo');
    expect(text).toContain('Additional Details');
    expect(text).not.toContain('Audit Notes');

    const assignLocRadio = wrapper.find('[role="radio"][value="assign_to_location"]');
    expect(assignLocRadio.exists()).toBe(true);
    await assignLocRadio.trigger('click');
    expect(wrapper.text()).toContain('PIC Location Assignment');

    const detailsBtn = wrapper.findAll('button').find(b => b.text().toLowerCase().includes('additional details'));
    await detailsBtn?.trigger('click');
    expect((wrapper.find('#scan-opname-serial-number').element as HTMLInputElement).value).toBe('SN-OPN-04');
  });

  it('disables Location edit when assigned to location and re-enables it on transfer_to_another_location', async () => {
    const wrapper = mount(ScanOpnameTab, {
      props: {
        asset: {
          id: 5,
          number: 'AST-005',
          status: 'Di-assign (LT)',
          condition: 'Bagus',
          location_id: 1,
          is_opname_allowed: true,
          is_assigned_to_location: true,
          location_pic_id: 10,
          active_borrowing: { user_id: 10, user_name: 'PIC User' },
        },
        locations: [{ id: 1, name: 'Floor 1', full_name: 'Floor 1', is_active: true }],
        users: [{ id: 10, name: 'PIC User' }, { id: 11, name: 'New PIC' }],
      },
      global: { plugins: [i18n] },
    });

    expect((wrapper.vm as any).isLocationDisabled).toBe(true);

    const transferAnotherLoc = wrapper.find('[role="radio"][value="transfer_to_another_location"]');
    expect(transferAnotherLoc.exists()).toBe(true);
    await transferAnotherLoc.trigger('click');

    expect((wrapper.vm as any).isLocationDisabled).toBe(false);
    expect(wrapper.text()).toContain('PIC Location Assignment');
  });
});
