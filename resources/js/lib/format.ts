import { intlLocale } from '@/lib/i18n';

export function formatPrice(cents: number): string {
    return new Intl.NumberFormat(intlLocale(), {
        style: 'currency',
        currency: 'EUR',
    }).format(cents / 100);
}

/**
 * Dates come from the API as "YYYY-MM-DD". Parsing them as UTC avoids
 * off-by-one errors in time zones west of Greenwich.
 */
export function parseDate(date: string): Date {
    const [year, month, day] = date.split('-').map(Number);

    return new Date(Date.UTC(year, month - 1, day));
}

export function formatDate(
    date: string,
    options: Intl.DateTimeFormatOptions = {
        weekday: 'short',
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    },
): string {
    return parseDate(date).toLocaleDateString(intlLocale(), {
        ...options,
        timeZone: 'UTC',
    });
}

export function daysBetween(from: string, to: string): number {
    return Math.round(
        (parseDate(to).getTime() - parseDate(from).getTime()) / 86_400_000,
    );
}

export function addDays(date: string, days: number): string {
    const result = parseDate(date);
    result.setUTCDate(result.getUTCDate() + days);

    return result.toISOString().slice(0, 10);
}
