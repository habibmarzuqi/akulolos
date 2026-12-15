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
import { Layers, LoaderCircle, ShieldAlert, ShieldCheck, Trash2 } from 'lucide-react';
import { FormEvent } from 'react';

type ProgramEntry = {
    id: number;
    slug: string;
    name: string;
    status: string;
    periods_count: number;
    competencies_count: number;
    created_at: string | null;
};

interface MasterDataPageProps {
    stats: {
        programs: number;
        periods: number;
        competencies: number;
        institutions: number;
        formations: number;
    };
    programs: ProgramEntry[];
    allowed_program_statuses: string[];
    abilities: {
        canManagePrograms: boolean;
    };
    status?: string | null;
    errors?: Record<string, string>;
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Admin', href: '/admin/master-data' },
    { title: 'Master Data', href: '/admin/master-data' },
];

export default function MasterDataPage({ stats, programs, allowed_program_statuses, abilities, status, errors = {} }: MasterDataPageProps) {
    const programForm = useForm({
        slug: '',
        name: '',
        status: 'draft',
    });

    const submitCreateProgram = (e: FormEvent) => {
        e.preventDefault();
        programForm.post(route('admin.master_data.programs.store'), {
            preserveScroll: true,
            onSuccess: () => programForm.reset('slug', 'name'),
        });
    };

    const updateProgramStatus = (program: ProgramEntry, nextStatus: string) => {
        router.put(
            route('admin.master_data.programs.update', { program: program.id }),
            { name: program.name, status: nextStatus },
            { preserveScroll: true },
        );
    };

    const deleteProgram = (programId: number) => {
        router.delete(route('admin.master_data.programs.destroy', { program: programId }), { preserveScroll: true });
    };

    return (
        <AdminLayout breadcrumbs={breadcrumbs}>
            <Head title="Master Data Program" />

            <div className="space-y-6">
                <div>
                    <h1 className="text-2xl font-semibold tracking-tight">Master Data &amp; Kategori Seleksi</h1>
                    <p className="text-muted-foreground text-sm">
                        Kelola kategori program, versi periode, hierarki kompetensi, dan referensi instansi AKULOLOS.
                    </p>
                </div>

                {status && (
                    <Alert>
                        <ShieldCheck className="h-4 w-4" />
                        <AlertTitle>Berhasil</AlertTitle>
                        <AlertDescription>{status}</AlertDescription>
                    </Alert>
                )}

                {errors.master_data && (
                    <Alert variant="destructive">
                        <ShieldAlert className="h-4 w-4" />
                        <AlertTitle>Operasi Ditolak</AlertTitle>
                        <AlertDescription>{errors.master_data}</AlertDescription>
                    </Alert>
                )}

                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Program</CardDescription>
                            <CardTitle className="text-2xl">{stats.programs}</CardTitle>
                        </CardHeader>
                    </Card>
                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Periode</CardDescription>
                            <CardTitle className="text-2xl">{stats.periods}</CardTitle>
                        </CardHeader>
                    </Card>
                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Kompetensi</CardDescription>
                            <CardTitle className="text-2xl">{stats.competencies}</CardTitle>
                        </CardHeader>
                    </Card>
                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Instansi</CardDescription>
                            <CardTitle className="text-2xl">{stats.institutions}</CardTitle>
                        </CardHeader>
                    </Card>
                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Formasi</CardDescription>
                            <CardTitle className="text-2xl">{stats.formations}</CardTitle>
                        </CardHeader>
                    </Card>
                </div>

                {abilities.canManagePrograms && (
                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2">
                                <Layers className="h-4 w-4" /> Program Seleksi (M03-001)
                            </CardTitle>
                            <CardDescription>
                                Tambahkan atau kelola status kategori seleksi. Program yang sudah dirujuk periode atau kompetensi tidak dapat dihapus.
                            </CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-6">
                            <form onSubmit={submitCreateProgram} className="grid gap-4 sm:grid-cols-4 sm:items-end">
                                <div className="grid gap-2">
                                    <Label htmlFor="program-slug">Slug</Label>
                                    <Input
                                        id="program-slug"
                                        value={programForm.data.slug}
                                        onChange={(e) => programForm.setData('slug', e.target.value)}
                                        placeholder="contoh: cpns-skd"
                                        required
                                    />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="program-name">Nama Program</Label>
                                    <Input
                                        id="program-name"
                                        value={programForm.data.name}
                                        onChange={(e) => programForm.setData('name', e.target.value)}
                                        placeholder="CPNS SKD"
                                        required
                                    />
                                </div>
                                <div className="grid gap-2">
                                    <Label htmlFor="program-status">Status</Label>
                                    <Select value={programForm.data.status} onValueChange={(v) => programForm.setData('status', v)}>
                                        <SelectTrigger id="program-status">
                                            <SelectValue />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {allowed_program_statuses.map((st) => (
                                                <SelectItem key={st} value={st}>
                                                    {st}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                </div>
                                <Button type="submit" disabled={programForm.processing}>
                                    {programForm.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                    Tambah Program
                                </Button>
                            </form>

                            {programs.length === 0 ? (
                                <p className="text-muted-foreground text-sm">Belum ada program seleksi terdaftar.</p>
                            ) : (
                                <div className="space-y-2">
                                    {programs.map((program) => (
                                        <div
                                            key={program.id}
                                            className="flex flex-wrap items-center justify-between gap-3 rounded-lg border p-3 text-sm"
                                        >
                                            <div>
                                                <div className="flex items-center gap-2">
                                                    <span className="font-medium">{program.name}</span>
                                                    <Badge variant="outline">{program.slug}</Badge>
                                                    <Badge variant={program.status === 'active' ? 'default' : 'secondary'}>{program.status}</Badge>
                                                </div>
                                                <p className="text-muted-foreground text-xs">
                                                    {program.periods_count} periode · {program.competencies_count} kompetensi
                                                </p>
                                            </div>
                                            <div className="flex gap-2">
                                                {program.status !== 'active' && (
                                                    <Button
                                                        type="button"
                                                        size="sm"
                                                        variant="outline"
                                                        onClick={() => updateProgramStatus(program, 'active')}
                                                    >
                                                        Aktifkan
                                                    </Button>
                                                )}
                                                {program.status !== 'archived' && (
                                                    <Button
                                                        type="button"
                                                        size="sm"
                                                        variant="outline"
                                                        onClick={() => updateProgramStatus(program, 'archived')}
                                                    >
                                                        Arsipkan
                                                    </Button>
                                                )}
                                                <Button type="button" size="sm" variant="outline" onClick={() => deleteProgram(program.id)}>
                                                    <Trash2 className="h-4 w-4" />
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
