import { type ReactNode } from 'react';

interface ExamLayoutProps {
    children: ReactNode;
    header?: ReactNode;
    footer?: ReactNode;
}

export default function ExamLayout({ children, header, footer }: ExamLayoutProps) {
    return (
        <div className="bg-background text-foreground flex min-h-screen flex-col">
            {header && <header className="border-border bg-card sticky top-0 z-40 h-16 border-b px-4 sm:px-6">{header}</header>}
            <main className="mx-auto w-full max-w-[1440px] flex-1 p-4 sm:p-6">{children}</main>
            {footer && <footer className="border-border bg-card sticky bottom-0 z-30 border-t px-4 py-3 sm:px-6">{footer}</footer>}
        </div>
    );
}
