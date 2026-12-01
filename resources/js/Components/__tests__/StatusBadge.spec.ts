import { describe, it, expect, beforeEach } from 'vitest';
import { mount } from '@vue/test-utils';
import StatusBadge from '../StatusBadge.vue';
import { i18n, setI18nLanguage } from '@/locales';
import { getLocalizedRequestStatusLabel } from '@/lib/requestStatus';

describe('StatusBadge.vue localization', () => {
  beforeEach(() => {
    setI18nLanguage('id');
  });

  it('renders Indonesian status by default', () => {
    const wrapper = mount(StatusBadge, {
      props: {
        status: 'tersedia',
      },
      global: {
        plugins: [i18n],
      },
    });

    expect(wrapper.text()).toBe('Tersedia');
  });

  it('renders English status when locale is en', () => {
    setI18nLanguage('en');
    const wrapper = mount(StatusBadge, {
      props: {
        status: 'tersedia',
      },
      global: {
        plugins: [i18n],
      },
    });

    expect(wrapper.text()).toBe('Available');
  });

  it('translates damaged status correctly in English', () => {
    setI18nLanguage('en');
    const wrapper = mount(StatusBadge, {
      props: {
        status: 'rusak_total',
      },
      global: {
        plugins: [i18n],
      },
    });

    expect(wrapper.text()).toBe('Beyond Repair');
  });

  it('localizes request status via requestStatus utility', () => {
    setI18nLanguage('id');
    expect(getLocalizedRequestStatusLabel('wait')).toBe('Menunggu approval');

    setI18nLanguage('en');
    expect(getLocalizedRequestStatusLabel('wait')).toBe('Pending Approval');
    expect(getLocalizedRequestStatusLabel('handover')).toBe('Handover');
  });

  it('renders multiple badges when status is comma-separated (e.g. tidak_aktif,pending_bod_boc)', () => {
    setI18nLanguage('en');
    const wrapper = mount(StatusBadge, {
      props: {
        status: 'tidak_aktif,pending_bod_boc',
      },
      global: {
        plugins: [i18n],
      },
    });

    const pills = wrapper.findAll('span > span');
    expect(pills.length).toBe(2);
    expect(pills[0].text()).toBe('Inactive');
    expect(pills[1].text()).toBe('Pending: BoD/BoC');
  });

  it('stacks activeStatus first before status and approvalStatus', () => {
    setI18nLanguage('en');
    const wrapper = mount(StatusBadge, {
      props: {
        activeStatus: 'aktif',
        status: 'tersedia',
        approvalStatus: 'pending_bod_boc',
      },
      global: {
        plugins: [i18n],
      },
    });

    const pills = wrapper.findAll('span > span');
    expect(pills.length).toBe(3);
    expect(pills[0].text()).toBe('Active');
    expect(pills[1].text()).toBe('Available');
    expect(pills[2].text()).toBe('Pending: BoD/BoC');

    setI18nLanguage('id');
    const wrapperId = mount(StatusBadge, {
      props: {
        activeStatus: 'belum_aktif',
        status: 'belum_diverifikasi',
      },
      global: {
        plugins: [i18n],
      },
    });
    const pillsId = wrapperId.findAll('span > span');
    expect(pillsId[0].text()).toBe('Belum Aktif');
    expect(pillsId[1].text()).toBe('Belum Diverifikasi');
  });
});
