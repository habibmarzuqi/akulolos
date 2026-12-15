import SeoHead, { type SeoMeta } from '@/components/seo-head';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import PublicLayout from '@/layouts/public-layout';
import { router } from '@inertiajs/react';
import { HelpCircle, Search } from 'lucide-react';
import { FormEvent, useState } from 'react';

interface FaqItemEntry {
    question: string;
    answer_html: string;
}

interface FaqCategoryEntry {
    slug: string;
    title: string;
    published_at: string | null;
    items: FaqItemEntry[];
}

interface FaqPageProps {
    filters: {
        q: string;
        category: string;
    };
    available_categories: Array<{ slug: string; title: string }>;
    categories: FaqCategoryEntry[];
    seo?: SeoMeta;
}

export default function FaqPage({ filters, available_categories, categories, seo }: FaqPageProps) {
    const [search, setSearch] = useState(filters.q);
    const [category, setCategory] = useState(filters.category || 'all');

    const submitFilters = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            route('faq.index'),
            {
                q: search || undefined,
                category: category !== 'all' ? category : undefined,
            },
            { preserveState: true, replace: true },
        );
    };

    return (
        <PublicLayout>
            <SeoHead fallbackTitle="Pusat Bantuan & FAQ" seo={seo} />

            <section className="mx-auto max-w-[1440px] space-y-8 px-4 py-12 sm:px-6 lg:px-8">
                <div className="space-y-3">
                    <Badge variant="secondary" className="gap-1.5">
                        <HelpCircle className="h-3.5 w-3.5" />
                        Pusat Bantuan
                    </Badge>
                    <h1 className="text-3xl font-bold tracking-tight sm:text-4xl">Pertanyaan yang Sering Diajukan (FAQ)</h1>
                    <p className="text-muted-foreground max-w-3xl text-base">
                        Temukan jawaban seputar pendaftaran akun, pelaksanaan tryout CAT, keamanan akun, dan langganan.
                    </p>
                </div>

                <form onSubmit={submitFilters} className="flex flex-wrap items-center gap-3">
                    <Input
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        placeholder="Cari pertanyaan atau topik..."
                        className="w-full sm:w-80"
                    />
                    <Select value={category} onValueChange={setCategory}>
                        <SelectTrigger className="w-full sm:w-56">
                            <SelectValue placeholder="Semua kategori" />
                        </SelectTrigger>
                        <SelectContent>
                            <SelectItem value="all">Semua kategori</SelectItem>
                            {available_categories.map((cat) => (
                                <SelectItem key={cat.slug} value={cat.slug}>
                                    {cat.title}
                                </SelectItem>
                            ))}
                        </SelectContent>
                    </Select>
                    <Button type="submit" variant="outline">
                        <Search className="h-4 w-4" />
                        Filter
                    </Button>
                </form>

                {categories.length === 0 ? (
                    <Card>
                        <CardContent className="p-8 text-center">
                            <p className="text-muted-foreground text-sm">Belum ada FAQ terbit yang sesuai dengan pencarian Anda.</p>
                        </CardContent>
                    </Card>
                ) : (
                    <div className="space-y-6">
                        {categories.map((cat) => (
                            <Card key={cat.slug}>
                                <CardHeader>
                                    <CardTitle className="text-xl">{cat.title}</CardTitle>
                                </CardHeader>
                                <CardContent className="space-y-4">
                                    {cat.items.map((item, idx) => (
                                        <div key={`${cat.slug}-${idx}`} className="space-y-1.5 rounded-lg border p-4">
                                            <h2 className="text-sm font-semibold">{item.question}</h2>
                                            <div
                                                className="text-muted-foreground text-sm leading-relaxed"
                                                dangerouslySetInnerHTML={{ __html: item.answer_html }}
                                            />
                                        </div>
                                    ))}
                                </CardContent>
                            </Card>
                        ))}
                    </div>
                )}
            </section>
        </PublicLayout>
    );
}
