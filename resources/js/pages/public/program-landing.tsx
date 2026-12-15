import SeoHead, { type SeoMeta } from '@/components/seo-head';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import PublicLayout from '@/layouts/public-layout';
import { type SharedData } from '@/types';
import { Link, usePage } from '@inertiajs/react';
import { ArrowLeft, ArrowRight } from 'lucide-react';

interface ProgramLandingBanner {
    id: number;
    title: string;
    target_url: string | null;
    image_url: string | null;
}

interface ProgramLandingProps {
    program_slug: string;
    title: string;
    body_html: string;
    published_at: string | null;
    banners: ProgramLandingBanner[];
    seo?: SeoMeta;
}

export default function ProgramLanding({ program_slug, title, body_html, published_at, banners, seo }: ProgramLandingProps) {
    const { auth } = usePage<SharedData>().props;

    return (
        <PublicLayout>
            <SeoHead fallbackTitle={title} seo={seo} />

            <section className="mx-auto max-w-[1440px] space-y-8 px-4 py-12 sm:px-6 lg:px-8">
                <div className="space-y-4">
                    <Link href={route('home')} className="text-muted-foreground hover:text-foreground inline-flex items-center gap-1.5 text-sm">
                        <ArrowLeft className="h-4 w-4" />
                        Kembali ke Beranda
                    </Link>

                    <div className="flex flex-wrap items-center gap-2">
                        <Badge variant="secondary" className="uppercase">
                            {program_slug}
                        </Badge>
                        {published_at && (
                            <span className="text-muted-foreground text-xs">Terbit: {new Date(published_at).toLocaleDateString('id-ID')}</span>
                        )}
                    </div>

                    <h1 className="text-3xl font-bold tracking-tight sm:text-4xl">{title}</h1>
                </div>

                <Card>
                    <CardContent className="p-6">
                        <div className="text-foreground space-y-4 text-base leading-relaxed" dangerouslySetInnerHTML={{ __html: body_html }} />
                    </CardContent>
                </Card>

                {banners.length > 0 && (
                    <div className="grid gap-4 md:grid-cols-3">
                        {banners.map((banner) => (
                            <Card key={banner.id}>
                                <CardContent className="flex items-center justify-between gap-3 p-4">
                                    <span className="text-sm font-medium">{banner.title}</span>
                                    {banner.target_url && (
                                        <Button asChild size="sm" variant="outline">
                                            <a href={banner.target_url}>Buka</a>
                                        </Button>
                                    )}
                                </CardContent>
                            </Card>
                        ))}
                    </div>
                )}

                <div className="flex flex-wrap gap-3">
                    {auth.user ? (
                        <Button asChild size="lg">
                            <Link href={route('dashboard')}>
                                Lanjutkan di Dashboard
                                <ArrowRight className="h-4 w-4" />
                            </Link>
                        </Button>
                    ) : (
                        <Button asChild size="lg">
                            <Link href={route('register')}>
                                Daftar Program Sekarang
                                <ArrowRight className="h-4 w-4" />
                            </Link>
                        </Button>
                    )}
                </div>
            </section>
        </PublicLayout>
    );
}
