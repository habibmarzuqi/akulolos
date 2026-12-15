import SeoHead, { type SeoMeta } from '@/components/seo-head';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import PublicLayout from '@/layouts/public-layout';
import { type SharedData } from '@/types';
import { Link, usePage } from '@inertiajs/react';
import { ArrowRight, BookOpen, CheckCircle2, Sparkles } from 'lucide-react';

interface HomepageBanner {
    id: number;
    title: string;
    target_url: string | null;
    image_url: string | null;
}

interface HomepageArticle {
    id: number;
    slug: string;
    title: string;
    excerpt: string;
    published_at: string | null;
}

interface CatalogItem {
    code: string;
    name: string;
    summary: string;
    cta_href: string;
}

interface TestimonialItem {
    id: number;
    author_name: string;
    program_label: string;
    quote: string;
    rating: number;
}

interface WelcomeProps {
    page?: {
        title: string;
        body_html: string;
        published_at: string | null;
    } | null;
    banners?: HomepageBanner[];
    articles?: HomepageArticle[];
    catalog?: CatalogItem[];
    testimonials?: TestimonialItem[];
    seo?: SeoMeta;
}

export default function Welcome({ page = null, banners = [], articles = [], catalog = [], testimonials = [], seo }: WelcomeProps) {
    const { auth } = usePage<SharedData>().props;

    return (
        <PublicLayout>
            <SeoHead fallbackTitle={page?.title ?? 'Beranda AKULOLOS'} seo={seo} />

            <section className="mx-auto max-w-[1440px] px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
                <div className="grid gap-8 lg:grid-cols-12 lg:items-center">
                    <div className="space-y-6 lg:col-span-7">
                        <Badge variant="secondary" className="gap-1.5">
                            <Sparkles className="h-3.5 w-3.5" />
                            Platform Persiapan Seleksi &amp; Tryout CAT
                        </Badge>

                        <h1 className="text-3xl font-bold tracking-tight sm:text-4xl lg:text-5xl">
                            {page?.title ?? 'Persiapan Seleksi Nasional & Karier Lebih Terukur'}
                        </h1>

                        {page?.body_html ? (
                            <div
                                className="text-muted-foreground space-y-3 text-base leading-relaxed"
                                dangerouslySetInnerHTML={{ __html: page.body_html }}
                            />
                        ) : (
                            <p className="text-muted-foreground text-base leading-relaxed sm:text-lg">
                                Latih kemampuan menghadapi CPNS, PPPK, dan UTBK-SNBT dengan simulasi CAT realistis, evaluasi kompetensi per subtes,
                                serta progres belajar yang terstruktur.
                            </p>
                        )}

                        <div className="flex flex-wrap items-center gap-3">
                            {auth.user ? (
                                <Button asChild size="lg">
                                    <Link href={route('dashboard')}>
                                        Buka Dashboard
                                        <ArrowRight className="h-4 w-4" />
                                    </Link>
                                </Button>
                            ) : (
                                <>
                                    <Button asChild size="lg">
                                        <Link href={route('register')}>
                                            Mulai Belajar Gratis
                                            <ArrowRight className="h-4 w-4" />
                                        </Link>
                                    </Button>
                                    <Button asChild variant="outline" size="lg">
                                        <Link href={route('login')}>Masuk ke Akun</Link>
                                    </Button>
                                </>
                            )}
                        </div>
                    </div>

                    <div className="lg:col-span-5">
                        <Card>
                            <CardHeader>
                                <CardTitle>Keunggulan Belajar di AKULOLOS</CardTitle>
                                <CardDescription>Dirancang untuk keandalan ujian dan evaluasi kompetensi nyata.</CardDescription>
                            </CardHeader>
                            <CardContent className="space-y-3 text-sm">
                                <div className="flex items-start gap-2.5">
                                    <CheckCircle2 className="text-primary mt-0.5 h-4 w-4 shrink-0" />
                                    <span>Simulasi ujian dengan batas waktu server dan penyimpanan jawaban otomatis.</span>
                                </div>
                                <div className="flex items-start gap-2.5">
                                    <CheckCircle2 className="text-primary mt-0.5 h-4 w-4 shrink-0" />
                                    <span>Kunci jawaban, pembahasan terverifikasi, dan rincian skor per kompetensi.</span>
                                </div>
                                <div className="flex items-start gap-2.5">
                                    <CheckCircle2 className="text-primary mt-0.5 h-4 w-4 shrink-0" />
                                    <span>Keamanan akun dengan autentikasi dua faktor dan kontrol sesi perangkat.</span>
                                </div>
                            </CardContent>
                        </Card>
                    </div>
                </div>
            </section>

            {banners.length > 0 && (
                <section className="mx-auto max-w-[1440px] px-4 pb-10 sm:px-6 lg:px-8">
                    <div className="grid gap-4 md:grid-cols-2">
                        {banners.map((banner) => (
                            <Card key={banner.id} className="overflow-hidden">
                                <CardContent className="flex items-center justify-between gap-4 p-5">
                                    <div className="space-y-1">
                                        <Badge variant="outline">Info Program</Badge>
                                        <h2 className="text-base font-semibold">{banner.title}</h2>
                                    </div>
                                    {banner.target_url && (
                                        <Button asChild size="sm" variant="secondary">
                                            <a href={banner.target_url}>Lihat Detail</a>
                                        </Button>
                                    )}
                                </CardContent>
                            </Card>
                        ))}
                    </div>
                </section>
            )}

            <section className="bg-muted/30 border-t py-12">
                <div className="mx-auto max-w-[1440px] space-y-6 px-4 sm:px-6 lg:px-8">
                    <div>
                        <h2 className="text-2xl font-semibold tracking-tight">Katalog Program Unggulan</h2>
                        <p className="text-muted-foreground text-sm">Pilih jalur seleksi yang sesuai dengan target kelulusan Anda.</p>
                    </div>

                    <div className="grid gap-6 md:grid-cols-3">
                        {catalog.map((item) => (
                            <Card key={item.code}>
                                <CardHeader>
                                    <Badge variant="secondary" className="w-fit">
                                        {item.code}
                                    </Badge>
                                    <CardTitle className="pt-1 text-lg">{item.name}</CardTitle>
                                    <CardDescription>{item.summary}</CardDescription>
                                </CardHeader>
                                <CardContent>
                                    <Button asChild variant="outline" className="w-full">
                                        <Link href={auth.user ? route('dashboard') : item.cta_href}>
                                            Pelajari Program
                                            <ArrowRight className="h-4 w-4" />
                                        </Link>
                                    </Button>
                                </CardContent>
                            </Card>
                        ))}
                    </div>
                </div>
            </section>

            <section className="border-t py-12">
                <div className="mx-auto max-w-[1440px] space-y-6 px-4 sm:px-6 lg:px-8">
                    <div className="flex items-center gap-2">
                        <BookOpen className="text-primary h-5 w-5" />
                        <h2 className="text-2xl font-semibold tracking-tight">Artikel &amp; Panduan Terbaru</h2>
                    </div>

                    {articles.length === 0 ? (
                        <p className="text-muted-foreground text-sm">Belum ada artikel terbit saat ini.</p>
                    ) : (
                        <div className="grid gap-6 md:grid-cols-3">
                            {articles.map((article) => (
                                <Card key={article.id}>
                                    <CardHeader>
                                        <CardTitle className="text-base">
                                            <Link href={route('articles.show', { slug: article.slug })} className="hover:underline">
                                                {article.title}
                                            </Link>
                                        </CardTitle>
                                        <CardDescription>{article.excerpt}</CardDescription>
                                    </CardHeader>
                                </Card>
                            ))}
                        </div>
                    )}
                </div>
            </section>

            {testimonials.length > 0 && (
                <section className="bg-muted/30 border-t py-12">
                    <div className="mx-auto max-w-[1440px] space-y-6 px-4 sm:px-6 lg:px-8">
                        <div>
                            <h2 className="text-2xl font-semibold tracking-tight">Testimoni Peserta Terverifikasi</h2>
                            <p className="text-muted-foreground text-sm">Pengalaman belajar alumni dan peserta AKULOLOS.</p>
                        </div>

                        <div className="grid gap-6 md:grid-cols-3">
                            {testimonials.map((item) => (
                                <Card key={item.id}>
                                    <CardHeader>
                                        <div className="flex items-center justify-between gap-2">
                                            <Badge variant="secondary">{item.program_label}</Badge>
                                            <span className="text-xs font-medium">{item.rating}/5</span>
                                        </div>
                                        <CardTitle className="pt-1 text-base">{item.author_name}</CardTitle>
                                        <CardDescription>&ldquo;{item.quote}&rdquo;</CardDescription>
                                    </CardHeader>
                                </Card>
                            ))}
                        </div>
                    </div>
                </section>
            )}
        </PublicLayout>
    );
}
