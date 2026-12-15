import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import AdminLayout from '@/layouts/admin-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/react';
import { ExternalLink, Globe, LoaderCircle, ShieldAlert, ShieldCheck } from 'lucide-react';
import { FormEvent, useState } from 'react';

type SeoRouteEntry = {
    meta_title: string;
    meta_description: string;
    canonical_url: string;
    robots: string;
};

type BannerEntry = {
    id: number;
    media_id: number;
    media_path: string | null;
    title: string;
    target_url: string | null;
    start_at: string;
    end_at: string;
    status: string;
};

type PublicMediaOption = {
    id: number;
    path: string;
    mime: string;
};

type TestimonialEntry = {
    id: number;
    author_name: string;
    program_label: string;
    quote: string;
    rating: number;
    moderation_status: string;
    verified: boolean;
    status: string;
};

type MediaItemEntry = {
    id: number;
    disk: string;
    path: string;
    mime: string;
    size_bytes: number;
    sha256: string;
    visibility: 'private' | 'public';
    created_at: string | null;
};

interface WebsiteAndCmsProps {
    stats: {
        published_pages: number;
        draft_pages: number;
        published_articles: number;
        active_banners: number;
        media_files: number;
    };
    homepage: {
        title: string;
        body: string;
        status: string;
        published_at: string | null;
    };
    seo: {
        status: string;
        published_at: string | null;
        entries: Record<string, SeoRouteEntry>;
        allowed_robots: string[];
    };
    banners: BannerEntry[];
    public_media: PublicMediaOption[];
    media_items: MediaItemEntry[];
    testimonials: TestimonialEntry[];
    abilities: {
        canManageHomepage: boolean;
        canManageSeo: boolean;
        canManageBanners: boolean;
        canManageTestimonials: boolean;
        canManageMedia: boolean;
    };
    status?: string | null;
    errors?: Record<string, string>;
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Admin', href: '/admin/website-and-cms' },
    { title: 'Website & CMS', href: '/admin/website-and-cms' },
];

const DEFAULT_SEO_KEYS = ['home', 'programs', 'articles', 'faq'];

export default function WebsiteAndCmsPage({
    stats,
    homepage,
    seo,
    banners,
    public_media,
    media_items,
    testimonials,
    abilities,
    status,
    errors = {},
}: WebsiteAndCmsProps) {
    const [selectedSeoKey, setSelectedSeoKey] = useState<string>('home');
    const [publishingSeo, setPublishingSeo] = useState(false);
    const [publishingHomepage, setPublishingHomepage] = useState(false);

    const mediaForm = useForm<{
        file: File | null;
        visibility: 'private' | 'public';
    }>({
        file: null,
        visibility: 'private',
    });

    const testimonialForm = useForm({
        author_name: '',
        program_label: 'CPNS',
        quote: '',
        rating: '5',
    });

    const bannerForm = useForm({
        media_id: public_media[0] ? String(public_media[0].id) : '',
        title: '',
        target_url: '/programs',
        start_at: '',
        end_at: '',
        status: 'draft',
    });

    const [seoEntries, setSeoEntries] = useState<Record<string, SeoRouteEntry>>(() => {
        const next: Record<string, SeoRouteEntry> = {};
        for (const key of DEFAULT_SEO_KEYS) {
            next[key] = seo.entries[key] ?? {
                meta_title: '',
                meta_description: '',
                canonical_url: key === 'home' ? '/' : `/${key}`,
                robots: 'index,follow',
            };
        }
        return next;
    });

    const homepageForm = useForm({
        title: homepage.title,
        body: homepage.body,
    });

    const currentSeo = seoEntries[selectedSeoKey] ?? {
        meta_title: '',
        meta_description: '',
        canonical_url: '/',
        robots: 'index,follow',
    };

    const updateSeoField = (field: keyof SeoRouteEntry, value: string) => {
        setSeoEntries((prev) => ({
            ...prev,
            [selectedSeoKey]: {
                ...currentSeo,
                [field]: value,
            },
        }));
    };

    const submitSeoDraft = (e: FormEvent) => {
        e.preventDefault();
        router.put(route('admin.cms.seo.draft'), { entries: seoEntries }, { preserveScroll: true });
    };

    const publishSeo = () => {
        setPublishingSeo(true);
        router.post(
            route('admin.cms.seo.publish'),
            {},
            {
                preserveScroll: true,
                onFinish: () => setPublishingSeo(false),
            },
        );
    };

    const submitHomepageDraft = (e: FormEvent) => {
        e.preventDefault();
        homepageForm.put(route('admin.cms.homepage.draft'), { preserveScroll: true });
    };

    const publishHomepage = () => {
        setPublishingHomepage(true);
        router.post(
            route('admin.cms.homepage.publish'),
            {},
            {
                preserveScroll: true,
                onFinish: () => setPublishingHomepage(false),
            },
        );
    };

    const submitCreateBanner = (e: FormEvent) => {
        e.preventDefault();
        bannerForm.post(route('admin.cms.banners.store'), {
            preserveScroll: true,
            onSuccess: () => bannerForm.reset('title', 'start_at', 'end_at'),
        });
    };

    const updateBannerStatus = (banner: BannerEntry, nextStatus: 'active' | 'archived') => {
        router.put(
            route('admin.cms.banners.update', { banner: banner.id }),
            {
                media_id: banner.media_id,
                title: banner.title,
                target_url: banner.target_url ?? '',
                start_at: banner.start_at,
                end_at: banner.end_at,
                status: nextStatus,
            },
            { preserveScroll: true },
        );
    };

    const submitCreateTestimonial = (e: FormEvent) => {
        e.preventDefault();
        testimonialForm.post(route('admin.cms.testimonials.store'), {
            preserveScroll: true,
            onSuccess: () => testimonialForm.reset('author_name', 'quote'),
        });
    };

    const moderateTestimonial = (id: number, decision: 'approve' | 'reject') => {
        router.post(route('admin.cms.testimonials.moderate', { page: id }), { decision }, { preserveScroll: true });
    };

    const submitUploadMedia = (e: FormEvent) => {
        e.preventDefault();
        if (!mediaForm.data.file) {
            return;
        }
        mediaForm.post(route('admin.cms.media.store'), {
            forceFormData: true,
            preserveScroll: true,
            onSuccess: () => mediaForm.reset('file'),
        });
    };

    const deleteMedia = (mediaId: number) => {
        router.delete(route('admin.cms.media.destroy', { media: mediaId }), { preserveScroll: true });
    };

    return (
        <AdminLayout breadcrumbs={breadcrumbs}>
            <Head title="Website & CMS" />

            <div className="space-y-6">
                <div className="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">Website &amp; CMS</h1>
                        <p className="text-muted-foreground text-sm">Kelola konten publik, metadata SEO, canonical URL, dan sitemap AKULOLOS.</p>
                    </div>
                    <Button asChild variant="outline" size="sm">
                        <a href={route('sitemap.xml')} target="_blank" rel="noreferrer">
                            <Globe className="h-4 w-4" />
                            Lihat sitemap.xml
                            <ExternalLink className="h-3.5 w-3.5" />
                        </a>
                    </Button>
                </div>

                {status && (
                    <Alert>
                        <ShieldCheck className="h-4 w-4" />
                        <AlertTitle>Berhasil</AlertTitle>
                        <AlertDescription>{status}</AlertDescription>
                    </Alert>
                )}

                {errors.cms && (
                    <Alert variant="destructive">
                        <ShieldAlert className="h-4 w-4" />
                        <AlertTitle>Operasi Ditolak</AlertTitle>
                        <AlertDescription>{errors.cms}</AlertDescription>
                    </Alert>
                )}

                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Halaman Terbit</CardDescription>
                            <CardTitle className="text-2xl">{stats.published_pages}</CardTitle>
                        </CardHeader>
                    </Card>
                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Draft Halaman</CardDescription>
                            <CardTitle className="text-2xl">{stats.draft_pages}</CardTitle>
                        </CardHeader>
                    </Card>
                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Artikel Terbit</CardDescription>
                            <CardTitle className="text-2xl">{stats.published_articles}</CardTitle>
                        </CardHeader>
                    </Card>
                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Banner Aktif</CardDescription>
                            <CardTitle className="text-2xl">{stats.active_banners}</CardTitle>
                        </CardHeader>
                    </Card>
                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Media Library</CardDescription>
                            <CardTitle className="text-2xl">{stats.media_files}</CardTitle>
                        </CardHeader>
                    </Card>
                </div>

                {abilities.canManageSeo && (
                    <Card>
                        <CardHeader>
                            <div className="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <CardTitle>Metadata SEO &amp; Canonical</CardTitle>
                                    <CardDescription>Atur judul, deskripsi, canonical URL, dan directive robots per rute publik.</CardDescription>
                                </div>
                                <Badge variant={seo.status === 'published' ? 'default' : 'secondary'}>{seo.status}</Badge>
                            </div>
                        </CardHeader>
                        <CardContent>
                            <form onSubmit={submitSeoDraft} className="space-y-4">
                                <div className="grid gap-4 sm:grid-cols-2">
                                    <div className="grid gap-2">
                                        <Label htmlFor="seo-route">Rute Publik</Label>
                                        <Select value={selectedSeoKey} onValueChange={setSelectedSeoKey}>
                                            <SelectTrigger id="seo-route">
                                                <SelectValue />
                                            </SelectTrigger>
                                            <SelectContent>
                                                {DEFAULT_SEO_KEYS.map((key) => (
                                                    <SelectItem key={key} value={key}>
                                                        {key}
                                                    </SelectItem>
                                                ))}
                                            </SelectContent>
                                        </Select>
                                    </div>

                                    <div className="grid gap-2">
                                        <Label htmlFor="seo-robots">Robots</Label>
                                        <Select value={currentSeo.robots} onValueChange={(v) => updateSeoField('robots', v)}>
                                            <SelectTrigger id="seo-robots">
                                                <SelectValue />
                                            </SelectTrigger>
                                            <SelectContent>
                                                {seo.allowed_robots.map((rule) => (
                                                    <SelectItem key={rule} value={rule}>
                                                        {rule}
                                                    </SelectItem>
                                                ))}
                                            </SelectContent>
                                        </Select>
                                    </div>
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="seo-title">Meta Title</Label>
                                    <Input
                                        id="seo-title"
                                        value={currentSeo.meta_title}
                                        onChange={(e) => updateSeoField('meta_title', e.target.value)}
                                        placeholder="Judul halaman untuk mesin pencari"
                                    />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="seo-description">Meta Description</Label>
                                    <Input
                                        id="seo-description"
                                        value={currentSeo.meta_description}
                                        onChange={(e) => updateSeoField('meta_description', e.target.value)}
                                        placeholder="Ringkasan halaman untuk hasil pencarian"
                                    />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="seo-canonical">Canonical URL</Label>
                                    <Input
                                        id="seo-canonical"
                                        value={currentSeo.canonical_url}
                                        onChange={(e) => updateSeoField('canonical_url', e.target.value)}
                                        placeholder="/programs atau https://akulolos.id/programs"
                                    />
                                </div>

                                <div className="flex flex-wrap gap-2">
                                    <Button type="submit">Simpan Draft SEO</Button>
                                    <Button type="button" variant="secondary" onClick={publishSeo} disabled={publishingSeo}>
                                        {publishingSeo && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                        Terbitkan SEO
                                    </Button>
                                </div>
                            </form>
                        </CardContent>
                    </Card>
                )}

                {abilities.canManageHomepage && (
                    <Card>
                        <CardHeader>
                            <div className="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <CardTitle>Konten Homepage (PG-001)</CardTitle>
                                    <CardDescription>Simpan draft tersanitasi atau terbitkan konten utama beranda.</CardDescription>
                                </div>
                                <Badge variant={homepage.status === 'published' ? 'default' : 'secondary'}>{homepage.status}</Badge>
                            </div>
                        </CardHeader>
                        <CardContent>
                            <form onSubmit={submitHomepageDraft} className="space-y-4">
                                <div className="grid gap-2">
                                    <Label htmlFor="home-title">Judul Homepage</Label>
                                    <Input
                                        id="home-title"
                                        value={homepageForm.data.title}
                                        onChange={(e) => homepageForm.setData('title', e.target.value)}
                                        required
                                    />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="home-body">Konten HTML (disanitasi server)</Label>
                                    <textarea
                                        id="home-body"
                                        rows={4}
                                        className="border-input bg-background w-full rounded-md border px-3 py-2 text-sm"
                                        value={homepageForm.data.body}
                                        onChange={(e) => homepageForm.setData('body', e.target.value)}
                                        required
                                    />
                                </div>
                                <div className="flex flex-wrap gap-2">
                                    <Button type="submit" disabled={homepageForm.processing}>
                                        {homepageForm.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                        Simpan Draft Homepage
                                    </Button>
                                    <Button type="button" variant="secondary" onClick={publishHomepage} disabled={publishingHomepage}>
                                        {publishingHomepage && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                        Terbitkan Homepage
                                    </Button>
                                </div>
                            </form>
                        </CardContent>
                    </Card>
                )}

                {abilities.canManageBanners && (
                    <Card>
                        <CardHeader>
                            <CardTitle>Manajemen Banner Terjadwal (M02-007)</CardTitle>
                            <CardDescription>Jadwalkan banner promosi publik menggunakan aset media berstatus public.</CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-6">
                            <form onSubmit={submitCreateBanner} className="space-y-4">
                                <div className="grid gap-4 sm:grid-cols-2">
                                    <div className="grid gap-2">
                                        <Label htmlFor="banner-title">Judul Banner</Label>
                                        <Input
                                            id="banner-title"
                                            value={bannerForm.data.title}
                                            onChange={(e) => bannerForm.setData('title', e.target.value)}
                                            required
                                        />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="banner-media">Media Publik</Label>
                                        <Select value={bannerForm.data.media_id} onValueChange={(v) => bannerForm.setData('media_id', v)}>
                                            <SelectTrigger id="banner-media">
                                                <SelectValue placeholder="Pilih media public" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                {public_media.map((media) => (
                                                    <SelectItem key={media.id} value={String(media.id)}>
                                                        {media.path}
                                                    </SelectItem>
                                                ))}
                                            </SelectContent>
                                        </Select>
                                    </div>
                                </div>

                                <div className="grid gap-4 sm:grid-cols-3">
                                    <div className="grid gap-2">
                                        <Label htmlFor="banner-target">Target URL</Label>
                                        <Input
                                            id="banner-target"
                                            value={bannerForm.data.target_url}
                                            onChange={(e) => bannerForm.setData('target_url', e.target.value)}
                                            placeholder="/programs"
                                        />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="banner-start">Mulai (UTC)</Label>
                                        <Input
                                            id="banner-start"
                                            type="datetime-local"
                                            value={bannerForm.data.start_at}
                                            onChange={(e) => bannerForm.setData('start_at', e.target.value)}
                                            required
                                        />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="banner-end">Selesai (UTC)</Label>
                                        <Input
                                            id="banner-end"
                                            type="datetime-local"
                                            value={bannerForm.data.end_at}
                                            onChange={(e) => bannerForm.setData('end_at', e.target.value)}
                                            required
                                        />
                                    </div>
                                </div>

                                <Button type="submit" disabled={bannerForm.processing || !bannerForm.data.media_id}>
                                    {bannerForm.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                    Simpan Banner
                                </Button>
                            </form>

                            {banners.length === 0 ? (
                                <p className="text-muted-foreground text-sm">Belum ada banner terdaftar.</p>
                            ) : (
                                <div className="space-y-2">
                                    {banners.map((banner) => (
                                        <div
                                            key={banner.id}
                                            className="flex flex-wrap items-center justify-between gap-3 rounded-lg border p-3 text-sm"
                                        >
                                            <div>
                                                <div className="flex items-center gap-2">
                                                    <span className="font-medium">{banner.title}</span>
                                                    <Badge variant={banner.status === 'active' ? 'default' : 'secondary'}>{banner.status}</Badge>
                                                </div>
                                                <p className="text-muted-foreground text-xs">
                                                    {banner.media_path ?? '-'} · {new Date(banner.start_at).toLocaleString('id-ID')} s.d.{' '}
                                                    {new Date(banner.end_at).toLocaleString('id-ID')}
                                                </p>
                                            </div>
                                            <div className="flex gap-2">
                                                {banner.status !== 'active' && (
                                                    <Button
                                                        type="button"
                                                        size="sm"
                                                        variant="outline"
                                                        onClick={() => updateBannerStatus(banner, 'active')}
                                                    >
                                                        Aktifkan
                                                    </Button>
                                                )}
                                                {banner.status !== 'archived' && (
                                                    <Button
                                                        type="button"
                                                        size="sm"
                                                        variant="outline"
                                                        onClick={() => updateBannerStatus(banner, 'archived')}
                                                    >
                                                        Arsipkan
                                                    </Button>
                                                )}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </CardContent>
                    </Card>
                )}

                {abilities.canManageTestimonials && (
                    <Card>
                        <CardHeader>
                            <CardTitle>Moderasi &amp; Verifikasi Testimoni (M02-008)</CardTitle>
                            <CardDescription>Hanya testimoni yang disetujui dan terverifikasi yang ditampilkan pada halaman publik.</CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-6">
                            <form onSubmit={submitCreateTestimonial} className="space-y-4">
                                <div className="grid gap-4 sm:grid-cols-3">
                                    <div className="grid gap-2">
                                        <Label htmlFor="testi-author">Nama Peserta</Label>
                                        <Input
                                            id="testi-author"
                                            value={testimonialForm.data.author_name}
                                            onChange={(e) => testimonialForm.setData('author_name', e.target.value)}
                                            required
                                        />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="testi-program">Program</Label>
                                        <Input
                                            id="testi-program"
                                            value={testimonialForm.data.program_label}
                                            onChange={(e) => testimonialForm.setData('program_label', e.target.value)}
                                            required
                                        />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="testi-rating">Rating (1-5)</Label>
                                        <Input
                                            id="testi-rating"
                                            type="number"
                                            min={1}
                                            max={5}
                                            value={testimonialForm.data.rating}
                                            onChange={(e) => testimonialForm.setData('rating', e.target.value)}
                                            required
                                        />
                                    </div>
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="testi-quote">Isi Testimoni</Label>
                                    <Input
                                        id="testi-quote"
                                        value={testimonialForm.data.quote}
                                        onChange={(e) => testimonialForm.setData('quote', e.target.value)}
                                        required
                                    />
                                </div>

                                <Button type="submit" disabled={testimonialForm.processing}>
                                    {testimonialForm.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                    Simpan Draft Testimoni
                                </Button>
                            </form>

                            {testimonials.length === 0 ? (
                                <p className="text-muted-foreground text-sm">Belum ada testimoni dalam antrean.</p>
                            ) : (
                                <div className="space-y-2">
                                    {testimonials.map((item) => (
                                        <div
                                            key={item.id}
                                            className="flex flex-wrap items-center justify-between gap-3 rounded-lg border p-3 text-sm"
                                        >
                                            <div className="space-y-1">
                                                <div className="flex flex-wrap items-center gap-2">
                                                    <span className="font-medium">{item.author_name}</span>
                                                    <Badge variant="outline">{item.program_label}</Badge>
                                                    <Badge variant={item.verified ? 'default' : 'secondary'}>{item.moderation_status}</Badge>
                                                </div>
                                                <p className="text-muted-foreground text-xs">&ldquo;{item.quote}&rdquo;</p>
                                            </div>
                                            <div className="flex gap-2">
                                                {item.moderation_status !== 'approved' && (
                                                    <Button
                                                        type="button"
                                                        size="sm"
                                                        variant="outline"
                                                        onClick={() => moderateTestimonial(item.id, 'approve')}
                                                    >
                                                        Setujui
                                                    </Button>
                                                )}
                                                {item.moderation_status !== 'rejected' && (
                                                    <Button
                                                        type="button"
                                                        size="sm"
                                                        variant="outline"
                                                        onClick={() => moderateTestimonial(item.id, 'reject')}
                                                    >
                                                        Tolak
                                                    </Button>
                                                )}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </CardContent>
                    </Card>
                )}

                {abilities.canManageMedia && (
                    <Card>
                        <CardHeader>
                            <CardTitle>Media Library &amp; Hak Akses (M02-009)</CardTitle>
                            <CardDescription>
                                Unggah aset JPG/PNG/WEBP/PDF (maks 5 MB) ke penyimpanan privat atau publik dengan checksum SHA-256.
                            </CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-6">
                            <form onSubmit={submitUploadMedia} className="grid gap-4 sm:grid-cols-3 sm:items-end">
                                <div className="grid gap-2">
                                    <Label htmlFor="media-file">Pilih File</Label>
                                    <Input
                                        id="media-file"
                                        type="file"
                                        accept=".jpg,.jpeg,.png,.webp,.pdf"
                                        onChange={(e) => mediaForm.setData('file', e.target.files?.[0] ?? null)}
                                        required
                                    />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="media-visibility">Hak Akses</Label>
                                    <Select
                                        value={mediaForm.data.visibility}
                                        onValueChange={(value: 'private' | 'public') => mediaForm.setData('visibility', value)}
                                    >
                                        <SelectTrigger id="media-visibility">
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            <SelectItem value="private">private (disk local)</SelectItem>
                                            <SelectItem value="public">public (banner/halaman publik)</SelectItem>
                                        </SelectContent>
                                    </Select>
                                </div>

                                <Button type="submit" disabled={mediaForm.processing || !mediaForm.data.file}>
                                    {mediaForm.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                    Unggah Aset
                                </Button>
                            </form>

                            {media_items.length === 0 ? (
                                <p className="text-muted-foreground text-sm">Belum ada aset media terunggah.</p>
                            ) : (
                                <div className="space-y-2">
                                    {media_items.map((item) => (
                                        <div
                                            key={item.id}
                                            className="flex flex-wrap items-center justify-between gap-3 rounded-lg border p-3 text-sm"
                                        >
                                            <div className="space-y-1">
                                                <div className="flex flex-wrap items-center gap-2">
                                                    <span className="font-medium break-all">{item.path}</span>
                                                    <Badge variant={item.visibility === 'public' ? 'default' : 'secondary'}>{item.visibility}</Badge>
                                                </div>
                                                <p className="text-muted-foreground text-xs">
                                                    {item.mime} · {(item.size_bytes / 1024).toFixed(1)} KB · sha256:{item.sha256.slice(0, 12)}...
                                                </p>
                                            </div>
                                            <div className="flex gap-2">
                                                <Button asChild size="sm" variant="outline">
                                                    <a href={route('admin.cms.media.show', { media: item.id })} target="_blank" rel="noreferrer">
                                                        Unduh
                                                    </a>
                                                </Button>
                                                <Button type="button" size="sm" variant="outline" onClick={() => deleteMedia(item.id)}>
                                                    Hapus
                                                </Button>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            )}
                        </CardContent>
                    </Card>
                )}
            </div>
        </AdminLayout>
    );
}
