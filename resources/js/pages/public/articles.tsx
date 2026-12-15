import SeoHead, { type SeoMeta } from '@/components/seo-head';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import PublicLayout from '@/layouts/public-layout';
import { Link, router } from '@inertiajs/react';
import { ArrowRight, Search } from 'lucide-react';
import { FormEvent, useState } from 'react';

interface ArticleListItem {
    id: number;
    slug: string;
    title: string;
    excerpt: string;
    published_at: string | null;
}

interface ArticlesPageProps {
    filters: { q: string };
    articles: ArticleListItem[];
    seo?: SeoMeta;
}

export default function ArticlesPage({ filters, articles, seo }: ArticlesPageProps) {
    const [search, setSearch] = useState(filters.q);

    const submitSearch = (e: FormEvent) => {
        e.preventDefault();
        router.get(route('articles.index'), { q: search || undefined }, { preserveState: true, replace: true });
    };

    return (
        <PublicLayout>
            <SeoHead fallbackTitle="Artikel & Panduan Belajar" seo={seo} />

            <section className="mx-auto max-w-[1440px] space-y-8 px-4 py-12 sm:px-6 lg:px-8">
                <div className="space-y-3">
                    <Badge variant="secondary">Artikel &amp; Edukasi</Badge>
                    <h1 className="text-3xl font-bold tracking-tight sm:text-4xl">Artikel &amp; Strategi Seleksi</h1>
                    <p className="text-muted-foreground max-w-3xl text-base">
                        Panduan terstruktur, tips persiapan ujian CAT, serta pembahasan materi seleksi terkini.
                    </p>
                </div>

                <form onSubmit={submitSearch} className="flex flex-wrap items-center gap-3">
                    <Input
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari judul atau topik artikel..."
                        className="w-full sm:w-80"
                    />
                    <Button type="submit" variant="outline">
                        <Search className="h-4 w-4" />
                        Cari
                    </Button>
                </form>

                {articles.length === 0 ? (
                    <Card>
                        <CardContent className="p-8 text-center">
                            <p className="text-muted-foreground text-sm">Belum ada artikel terbit yang sesuai dengan pencarian Anda.</p>
                        </CardContent>
                    </Card>
                ) : (
                    <div className="grid gap-6 md:grid-cols-3">
                        {articles.map((article) => (
                            <Card key={article.id} className="flex flex-col justify-between">
                                <CardHeader>
                                    {article.published_at && (
                                        <span className="text-muted-foreground text-xs">
                                            {new Date(article.published_at).toLocaleDateString('id-ID')}
                                        </span>
                                    )}
                                    <CardTitle className="text-lg">{article.title}</CardTitle>
                                    <CardDescription>{article.excerpt}</CardDescription>
                                </CardHeader>
                                <CardContent>
                                    <Button asChild variant="outline" className="w-full">
                                        <Link href={route('articles.show', { slug: article.slug })}>
                                            Baca Artikel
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
