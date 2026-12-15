import { Link } from '@inertiajs/react';
import { type ReactNode } from 'react';

interface PublicLayoutProps {
    children: ReactNode;
}

export default function PublicLayout({ children }: PublicLayoutProps) {
    return (
        <div className="bg-background text-foreground flex min-h-screen flex-col">
            <header className="border-border bg-card/95 sticky top-0 z-40 h-16 border-b backdrop-blur">
                <div className="mx-auto flex h-full max-w-[1440px] items-center justify-between px-4 sm:px-6 lg:px-8">
                    <Link href="/" className="text-primary text-lg font-bold tracking-tight">
                        AKULOLOS
                    </Link>
                    <nav className="flex items-center gap-4 text-sm font-medium">
                        <Link href="/login" className="text-muted-foreground hover:text-foreground">
                            Masuk
                        </Link>
                        <Link
                            href="/register"
                            className="bg-primary text-primary-foreground hover:bg-primary/90 rounded-lg px-4 py-2 transition-colors"
                        >
                            Daftar
                        </Link>
                    </nav>
                </div>
            </header>
            <main className="flex-1">{children}</main>
            <footer className="border-border bg-card text-muted-foreground border-t py-6 text-center text-sm">
                AKULOLOS — Platform Persiapan Seleksi &amp; Karier Lintas Program
            </footer>
        </div>
    );
}
