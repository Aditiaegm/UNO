import type { ItemCondition } from '@/types/marketplace';

export function formatRupiah(amount: number): string {
  const rounded = Math.round(amount || 0);
  const formatted = rounded.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  return `Rp ${formatted}`;
}

export function formatConditionLabel(condition: ItemCondition | string): string {
  switch (condition) {
    case 'new':
      return 'Brand New';
    case 'like_new':
      return 'Like New';
    case 'good':
      return 'Good';
    case 'fair':
      return 'Fair';
    default:
      return condition;
  }
}

export function formatShortDate(isoOrDate: string | null): string {
  if (!isoOrDate) return '';
  const date = new Date(isoOrDate);
  if (Number.isNaN(date.getTime())) return isoOrDate;
  return date.toLocaleDateString('en-US', {
    day: 'numeric',
    month: 'short',
    year: 'numeric',
  });
}
