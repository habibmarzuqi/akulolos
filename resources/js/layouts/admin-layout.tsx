import AppLayoutTemplate from '@/layouts/app/app-sidebar-layout';
import { type BreadcrumbItem } from '@/types';
import { type ReactNode } from 'react';

interface AdminLayoutProps {
    children: ReactNode;
    breadcrumbs?: BreadcrumbItem[];
}

export default function AdminLayout({ children, breadcrumbs }: AdminLayoutProps) {
    return (
        <AppLayoutTemplate breadcrumbs={breadcrumbs}>
            <div className="mx-auto w-full max-w-[1440px] p-4 sm:p-6">{children}</div>
        </AppLayoutTemplate>
    );
}
