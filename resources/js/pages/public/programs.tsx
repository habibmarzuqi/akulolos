import SeoHead, { type SeoMeta } from '@/components/seo-head';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import PublicLayout from '@/layouts/public-layout';
import { Link, router } from '@inertiajs/react';
import { ArrowRight, Search } from 'lucide-react';
import { FormEvent, useState } from 'react';

interface CatalogProgramItem {
    slug: string;
    title: string;
    excerpt: string;
    published_at: string | null;
}

interface ProgramsCatalogProps {
    intro: {
        title: string;
        body_html: string;
        published_at: string | null;
    } | null;
    filters: {
        q: string;
        program: string;
    };
    available_programs: string[];
    items: CatalogProgramItem[];
    seo?: SeoMeta;
}

export default function ProgramsCatalog({ intro, filters, available_programs, items, seo }: ProgramsCatalogProps) {
    const [search, setSearch] = useState(filters.q);
    const [program, setProgram] = useState(filters.program || 'all');

    const applyFilters = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            route('programs.index'),
            {
                q: search || undefined,
                program: program !== 'all' ? program : undefined,
            },
            { preserveState: true, replace: true },
        );
    };

    return (
        <PublicLayout>
            <SeoHead fallbackTitle={intro?.title ?? 'Katalog Program AKULOLOS'} seo={seo} />

            <section className="mx-auto max-w-[1440px] space-y-8 px-4 py-12 sm:px-6 lg:px-8">
                <div className="space-y-3">
                    <Badge variant="secondary">Katalog Program</Badge>
                    <h1 className="text-3xl font-bold tracking-tight sm:text-4xl">{intro?.title ?? 'Katalog Program Seleksi'}</h1>
                    {intro?.body_html ? (
                        <div className="text-muted-foreground max-w-3xl text-base" dangerouslySetInnerHTML={{ __html: intro.body_html }} />
                    ) : (
                        <p className="text-muted-foreground max-w-3xl text-base">
                            Temukan program persiapan seleksi dan paket tryout terkurasi sesuai target kelulusan Anda.
                        </p>
                    )}
                </div>

                <form onSubmit={applyFilters} className="flex flex-wrap items-center gap-3">
                    <Input
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari program atau materi..."
                        className="w-full sm:w-72"
                    />
                    <Select value={program} onValueChange={setProgram}>
                        <SelectTrigger className="w-full sm:w-52">
                            <SelectValue placeholder="Semua program" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Semua program</SelectItem>
                            {available_programs.map((slug) => (
                                <SelectItem key={slug} value={slug}>
                                    {slug.toUpperCase()}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                    <Button type="submit" variant="outline">
                        <Search className="h-4 w-4" />
                        Filter
                    </Button>
                </form>

                {items.length === 0 ? (
                    <Card>
                        <CardContent className="p-8 text-center">
                            <p className="text-muted-foreground text-sm">Belum ada program terbit yang sesuai dengan filter Anda.</p>
                        </CardContent>
                    </Card>
                ) : (
                    <div className="grid gap-6 md:grid-cols-3">
                        {items.map((item) => (
                            <Card key={item.slug} className="flex flex-col justify-between">
                                <CardHeader>
                                    <Badge variant="outline" className="w-fit uppercase">
                                        {item.slug}
                                    </Badge>
                                    <CardTitle className="pt-1 text-lg">{item.title}</CardTitle>
                                    <CardDescription>{item.excerpt || 'Informasi lengkap program tersedia pada halaman detail.'}</CardDescription>
                                </CardHeader>
                                <CardContent>
                                    <Button asChild className="w-full">
                                        <Link href={route('programs.show', { slug: item.slug })}>
                                            Lihat Program
                                            <ArrowRight className="h-4 w-4" />
                                        </Link>
                                    </Button>
                                </CardContent>
                            </Card>
                        ))}
                    </div>
                )}
            </section>
        </PublicLayout>
    );
}
