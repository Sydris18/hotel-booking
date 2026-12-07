export type Locale = 'fr' | 'en';

type Replacements = Record<string, string | number>;

let currentLocale: Locale = 'fr';
let messages: Record<string, string> = {};

/**
 * Called once when the app boots. Switching language reloads the page,
 * so the translations never change while the app is running.
 */
export function setupI18n(
    locale: Locale,
    translations: Record<string, string> = {},
): void {
    currentLocale = locale;
    messages = translations;
}

export function getLocale(): Locale {
    return currentLocale;
}

export function intlLocale(): string {
    return currentLocale === 'fr' ? 'fr-FR' : 'en-GB';
}

/**
 * Same behaviour as Laravel's __(): the key is the English text and
 * ":name" placeholders are replaced.
 */
export function t(key: string, replace: Replacements = {}): string {
    let text = messages[key] || key;

    for (const [name, value] of Object.entries(replace)) {
        text = text.replaceAll(`:${name}`, String(value));
    }

    return text;
}

/**
 * Picks the singular or plural key. French uses the singular for 0 and 1,
 * English only for 1.
 */
export function tc(
    count: number,
    singular: string,
    plural: string,
    replace: Replacements = {},
): string {
    const useSingular = currentLocale === 'fr' ? count <= 1 : count === 1;

    return t(useSingular ? singular : plural, { count, ...replace });
}
