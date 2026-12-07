import { router } from '@inertiajs/react';
import type { RouteDefinition } from '@/wayfinder';
import { useState } from 'react';
import type { FormEvent } from 'react';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { addDays } from '@/lib/format';
import { t } from '@/lib/i18n';
import type { Search } from '@/types';

type Props = {
    search: Search;
    action: (options: {
        query: Record<string, string | number>;
    }) => RouteDefinition<'get'>;
    cities?: string[];
};

export default function SearchForm({ search, action, cities }: Props) {
    const [values, setValues] = useState(search);
    const today = new Date().toISOString().slice(0, 10);

    function update<K extends keyof Search>(key: K, value: Search[K]) {
        setValues((current) => {
            const next = { ...current, [key]: value };

            // Keep the stay valid when the arrival date moves past departure.
            if (key === 'check_in' && next.check_out <= next.check_in) {
                next.check_out = addDays(next.check_in, 1);
            }

            return next;
        });
    }

    function submit(event: FormEvent) {
        event.preventDefault();

        const query: Record<string, string | number> = {
            check_in: values.check_in,
            check_out: values.check_out,
            guests: values.guests,
        };

        if (cities && values.city) {
            query.city = values.city;
        }

        router.get(action({ query }).url, {}, { preserveScroll: true });
    }

    return (
        <form
            onSubmit={submit}
            className="grid gap-4 rounded-xl border bg-card p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-[repeat(4,1fr)_auto] lg:items-end"
        >
            {cities && (
                <div className="grid gap-2">
                    <Label htmlFor="city">{t('Destination')}</Label>
                    <select
                        id="city"
                        value={values.city ?? ''}
                        onChange={(e) => update('city', e.target.value || null)}
                        className="h-9 rounded-md border border-input bg-transparent px-3 text-sm shadow-xs"
                    >
                        <option value="">{t('All cities')}</option>
                        {cities.map((city) => (
                            <option key={city} value={city}>
                                {city}
                            </option>
                        ))}
                    </select>
                </div>
            )}

            <div className="grid gap-2">
                <Label htmlFor="check_in">{t('Check-in')}</Label>
                <Input
                    id="check_in"
                    type="date"
                    min={today}
                    value={values.check_in}
                    onChange={(e) => update('check_in', e.target.value)}
                    required
                />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="check_out">{t('Check-out')}</Label>
                <Input
                    id="check_out"
                    type="date"
                    min={addDays(values.check_in, 1)}
                    value={values.check_out}
                    onChange={(e) => update('check_out', e.target.value)}
                    required
                />
            </div>

            <div className="grid gap-2">
                <Label htmlFor="guests">{t('Guests')}</Label>
                <Input
                    id="guests"
                    type="number"
                    min={1}
                    max={8}
                    value={values.guests}
                    onChange={(e) => update('guests', Number(e.target.value))}
                    required
                />
            </div>

            <Button type="submit" className="w-full lg:w-auto">
                {t('Search')}
            </Button>
        </form>
    );
}
