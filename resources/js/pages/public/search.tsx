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

interface SearchResultEntry {
    type: 'program' | 'article' | 'faq';
    slug: string;
    title: string;
    excerpt: string;
    url: string;
    published_at: string | null;
}

interface SearchPageProps {
    filters: {
        q: string;
        type: string;
    };
    results: SearchResultEntry[];
    total_indexed: number;
    seo?: SeoMeta;
}

const TYPE_LABELS: Record<string, string> = {
    program: 'Program',
    article: 'Artikel',
    faq: 'FAQ',
};

export default function SearchPage({ filters, results, total_indexed, seo }: SearchPageProps) {
    const [query, setQuery] = useState(filters.q);
    const [type, setType] = useState(filters.type || 'all');

    const submitSearch = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            route('search.index'),
            {
                q: query || undefined,
                type: type !== 'all' ? type : undefined,
            },
            { preserveState: true, replace: true },
        );
    };

    return (
        <PublicLayout>
            <SeoHead fallbackTitle="Pencarian Konten AKULOLOS" seo={seo} />

            <section className="mx-auto max-w-[1440px] space-y-8 px-4 py-12 sm:px-6 lg:px-8">
                <div className="space-y-2">
                    <Badge variant="secondary">Indeks Konten Publik</Badge>
                    <h1 className="text-3xl font-bold tracking-tight sm:text-4xl">Pencarian Program, Artikel &amp; FAQ</h1>
                    <p className="text-muted-foreground text-sm">Menelusuri {total_indexed} konten publik terbit di AKULOLOS.</p>
                </div>

                <form onSubmit={submitSearch} className="flex flex-wrap items-center gap-3">
                    <Input
                        value={query}
                        onChange={(e) => setQuery(e.target.value)}
                        placeholder="Ketik kata kunci (misal: CPNS, MFA, TIU)..."
                        className="w-full sm:w-80"
                    />
                    <Select value={type} onValueChange={setType}>
                        <SelectTrigger className="w-full sm:w-48">
                            <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Semua Konten</SelectItem>
                            <SelectItem value="program">Program</SelectItem>
                            <SelectItem value="article">Artikel</SelectItem>
                            <SelectItem value="faq">FAQ</SelectItem>
                        </SelectContent>
                    </Select>
                    <Button type="submit">
                        <Search className="h-4 w-4" />
                        Cari
                    </Button>
                </form>

                {results.length === 0 ? (
                    <Card>
                        <CardContent className="p-8 text-center">
                            <p className="text-muted-foreground text-sm">Tidak ada konten terbit yang cocok dengan kata kunci tersebut.</p>
                        </CardContent>
                    </Card>
                ) : (
                    <div className="grid gap-4 md:grid-cols-2">
                        {results.map((item) => (
                            <Card key={`${item.type}-${item.slug}`}>
                                <CardHeader>
                                    <div className="flex items-center justify-between gap-2">
                                        <Badge variant="outline">{TYPE_LABELS[item.type] ?? item.type}</Badge>
                                        {item.published_at && (
                                            <span className="text-muted-foreground text-xs">
                                                {new Date(item.published_at).toLocaleDateString('id-ID')}
                                            </span>
                                        )}
                                    </div>
                                    <CardTitle className="pt-1 text-lg">{item.title}</CardTitle>
                                    <CardDescription>{item.excerpt}</CardDescription>
                                </CardHeader>
                                <CardContent>
                                    <Button asChild variant="outline" size="sm">
                                        <Link href={item.url}>
                                            Buka Halaman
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
