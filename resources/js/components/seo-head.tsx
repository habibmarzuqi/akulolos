import { Head } from '@inertiajs/react';

export interface SeoMeta {
    meta_title?: string | null;
    meta_description?: string | null;
    canonical_url?: string;
    robots?: string;
}

interface SeoHeadProps {
    fallbackTitle: string;
    seo?: SeoMeta;
}

export default function SeoHead({ fallbackTitle, seo }: SeoHeadProps) {
    const title = seo?.meta_title || fallbackTitle;

    return (
        <Head title={title}>
            {seo?.meta_description && <meta name="description" content={seo.meta_description} />}
            {seo?.robots && <meta name="robots" content={seo.robots} />}
            {seo?.canonical_url && <link rel="canonical" href={seo.canonical_url} />}
        </Head>
    );
}
