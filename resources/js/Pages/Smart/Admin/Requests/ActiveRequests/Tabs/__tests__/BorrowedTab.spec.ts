import { describe, it, expect, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import BorrowedTab from '../BorrowedTab.vue';
import { i18n } from '@/locales';

(global as any).route = vi.fn((name: string) => `/${name}`);

vi.mock('@inertiajs/vue3', () => ({
  router: {
    get: vi.fn(),
    post: vi.fn(),
  },
  Link: {
    name: 'Link',
    props: ['href'],
    template: '<a :href="href"><slot /></a>',
  },
  usePage: vi.fn(() => ({
    props: {
      auth: {
        user: { name: 'Admin', role: 'admin_cfs' },
        roles: ['admin_cfs'],
        permissions: ['requests.fulfill'],
      },
    },
  })),
}));

describe('BorrowedTab.vue', () => {
  it('widens the search bar container to accommodate the borrow ID placeholder', () => {
    const wrapper = mount(BorrowedTab, {
      props: {
        requests: [],
      },
      global: {
        plugins: [i18n],
        mocks: {
          route: (name: string) => `/${name}`,
        },
      },
    });

    const searchInput = wrapper.find('input[placeholder]');
    expect(searchInput.exists()).toBe(true);
    expect(searchInput.attributes('placeholder')).toMatch(/Cari nomor peminjaman|Search borrowing number/i);

    const searchContainer = searchInput.element.closest('div.space-y-1\\.5');
    expect(searchContainer).not.toBeNull();
    expect(searchContainer!.className).toContain('sm:w-[380px]');
    expect(searchContainer!.className).toContain('w-full');
    expect(searchContainer!.className).not.toContain('w-[310px]');
  });
});
