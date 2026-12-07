import { Link, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import AppLogoIcon from '@/components/app-logo-icon';
import LocaleSwitcher from '@/components/locale-switcher';
import { Button } from '@/components/ui/button';
import { t } from '@/lib/i18n';
import { dashboard, home, login, logout, register } from '@/routes';
import { index as myBookings } from '@/routes/bookings';

export default function PublicLayout({ children }: { children: ReactNode }) {
    const { auth, name } = usePage().props;

    return (
        <div className="flex min-h-screen flex-col bg-background">
            <header className="border-b">
                <div className="mx-auto flex h-16 max-w-6xl items-center justify-between px-4">
                    <Link
                        href={home()}
                        className="flex items-center gap-2 font-semibold"
                    >
                        <span className="flex size-8 items-center justify-center rounded-md bg-primary text-primary-foreground">
                            <AppLogoIcon className="size-5 fill-current" />
                        </span>
                        {name}
                    </Link>

                    <nav className="flex items-center gap-2 text-sm">
                        <LocaleSwitcher className="mr-2" />
                        {auth.user ? (
                            <>
                                {auth.user.is_admin && (
                                    <Button variant="ghost" asChild>
                                        <Link href={dashboard()}>
                                            {t('Back office')}
                                        </Link>
                                    </Button>
                                )}
                                <Button variant="ghost" asChild>
                                    <Link href={myBookings()}>
                                        {t('My bookings')}
                                    </Link>
                                </Button>
                                <Button variant="outline" asChild>
                                    <Link href={logout()} as="button">
                                        {t('Log out')}
                                    </Link>
                                </Button>
                            </>
                        ) : (
                            <>
                                <Button variant="ghost" asChild>
                                    <Link href={login()}>{t('Log in')}</Link>
                                </Button>
                                <Button asChild>
                                    <Link href={register()}>
                                        {t('Sign up')}
                                    </Link>
                                </Button>
                            </>
                        )}
                    </nav>
                </div>
            </header>

            <main className="mx-auto w-full max-w-6xl flex-1 px-4 py-8">
                {children}
            </main>

            <footer className="border-t py-6 text-center text-sm text-muted-foreground">
                {name} &middot; {t('Demo project, no real bookings are made.')}
            </footer>
        </div>
    );
}
