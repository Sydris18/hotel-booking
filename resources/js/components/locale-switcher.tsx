import { getLocale } from '@/lib/i18n';
import type { Locale } from '@/lib/i18n';
import { cn } from '@/lib/utils';
import { locale as switchLocale } from '@/routes';

const locales: { code: Locale; label: string; name: string }[] = [
    { code: 'fr', label: 'FR', name: 'Français' },
    { code: 'en', label: 'EN', name: 'English' },
];

/**
 * Plain links on purpose: a full page load brings the new translations.
 */
export default function LocaleSwitcher({ className }: { className?: string }) {
    const current = getLocale();

    return (
        <div className={cn('flex items-center text-xs font-medium', className)}>
            {locales.map((item, index) => (
                <span key={item.code} className="flex items-center">
                    {index > 0 && (
                        <span className="px-1 text-muted-foreground">/</span>
                    )}
                    <a
                        href={switchLocale(item.code).url}
                        title={item.name}
                        lang={item.code}
                        aria-current={
                            item.code === current ? 'true' : undefined
                        }
                        className={cn(
                            'rounded px-1 py-0.5',
                            item.code === current
                                ? 'text-foreground'
                                : 'text-muted-foreground hover:text-foreground',
                        )}
                    >
                        {item.label}
                    </a>
                </span>
            ))}
        </div>
    );
}
