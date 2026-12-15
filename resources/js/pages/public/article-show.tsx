import SeoHead, { type SeoMeta } from '@/components/seo-head';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import PublicLayout from '@/layouts/public-layout';
import { Link } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';

interface ArticleShowProps {
    article: {
        id: number;
        slug: string;
        title: string;
        body_html: string;
        published_at: string | null;
    };
    seo?: SeoMeta;
}

export default function ArticleShow({ article, seo }: ArticleShowProps) {
    return (
        <PublicLayout>
            <SeoHead fallbackTitle={article.title} seo={seo} />

            <article className="mx-auto max-w-4xl space-y-6 px-4 py-12 sm:px-6 lg:px-8">
                <Button asChild variant="ghost" size="sm" className="-ml-3">
                    <Link href={route('articles.index')}>
                        <ArrowLeft className="h-4 w-4" />
                        Semua Artikel
                    </Link>
                </Button>

                <div className="space-y-2">
                    <h1 className="text-3xl font-bold tracking-tight sm:text-4xl">{article.title}</h1>
                    {article.published_at && (
                        <p className="text-muted-foreground text-sm">Diterbitkan pada {new Date(article.published_at).toLocaleString('id-ID')}</p>
                    )}
                </div>

                <Card>
                    <CardContent className="p-6">
                        <div className="space-y-4 text-base leading-relaxed" dangerouslySetInnerHTML={{ __html: article.body_html }} />
                    </CardContent>
                </Card>
            </article>
        </PublicLayout>
    );
}
