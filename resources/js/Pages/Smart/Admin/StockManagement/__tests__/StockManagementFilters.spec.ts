import { describe, it, expect, beforeEach, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import { i18n, setI18nLanguage } from '@/locales';
import StockManagement from '../StockManagement.vue';

vi.mock('@/Layouts/AppLayout.vue', () => ({
  default: {
    name: 'AppLayout',
    template: '<div><slot /></div>',
  },
}));

vi.mock('../Modals/InputNewStockModal.vue', () => ({ default: { template: '<div></div>' } }));
vi.mock('../Modals/EditModelModal.vue', () => ({ default: { template: '<div></div>' } }));
vi.mock('@/Components/DeleteConfirmationModal.vue', () => ({ default: { template: '<div></div>' } }));
vi.mock('@/Components/ErrorModal.vue', () => ({ default: { template: '<div></div>' } }));

vi.mock('@inertiajs/vue3', async (importOriginal) => {
  const actual: any = await importOriginal();
  return {
    ...actual,
    usePage: () => ({
      props: { flash: {}, auth: { user: { id: 1 } } },
    }),
    router: {
      get: vi.fn(),
      post: vi.fn(),
      delete: vi.fn(),
    },
  };
});

describe('StockManagement.vue filter order & Indonesian localization', () => {
  beforeEach(() => {
    setI18nLanguage('id');
  });

  it('renders Kategori (Jenis) header and orders filters as Search -> Kind -> Category -> Type -> Brand', () => {
    const wrapper = mount(StockManagement, {
      props: {
        user: { id: 1, name: 'Admin' },
        categories: [{ id: 1, name: 'Komputer', code: 'COMP' }],
        subcategories: [{ id: 10, category_id: 1, name: 'Laptop', is_consumable: false }],
        types: [{ id: 10, category_id: 1, name: 'Laptop', is_consumable: false }],
        brands: [{ id: 1, name: 'Lenovo' }],
        uoms: [{ id: 1, name: 'Unit' }],
        barangs: [
          {
            id: 100,
            code: 'COMP-LP-001',
            name: 'ThinkPad T14',
            brand: 'Lenovo',
            category: 'Komputer',
            subcategory: 'Laptop',
            is_consumable: false,
            amount: 3,
          },
        ],
      },
      global: {
        plugins: [i18n],
      },
    });

    const text = wrapper.text();
    expect(text).toContain('Kategori (Jenis)');
    expect(text).not.toContain('Kategori (Tipe)');

    const kindIdx = text.indexOf('Semua macam');
    const categoryIdx = text.indexOf('Semua kategori');
    const typeIdx = text.indexOf('Semua jenis');
    const brandIdx = text.indexOf('Semua merek');

    expect(kindIdx).toBeGreaterThan(-1);
    expect(categoryIdx).toBeGreaterThan(kindIdx);
    expect(typeIdx).toBeGreaterThan(categoryIdx);
    expect(brandIdx).toBeGreaterThan(typeIdx);
  });
});
