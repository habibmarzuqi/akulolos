import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import AdminLayout from '@/layouts/admin-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/react';
import { RefreshCw, ShieldAlert, ShieldCheck } from 'lucide-react';
import { FormEvent, useState } from 'react';

interface BackupEntry {
    path: string;
    size_bytes: number;
    last_modified: number;
}

interface AuditEntry {
    id: number;
    actor_id: number | null;
    action: string;
    resource_type: string;
    resource_id: string;
    request_id: string;
    created_at: string | null;
}

interface IncidentEntry {
    id: number;
    category: string;
    severity: string;
    status: string;
    details: string;
    detected_at: string | null;
}

interface RateLimitRule {
    max_attempts: number;
    decay_seconds: number;
}

interface SecurityInfraProps {
    filters: {
        search: string;
        severity: string;
    };
    status: {
        encryption_ready: boolean;
        cipher: string;
        require_tls: boolean;
        private_disk: string;
        app_key_valid: boolean;
        open_incidents_count: number;
        pending_outbox_count: number;
    };
    backups: BackupEntry[];
    rate_limits: Record<string, RateLimitRule>;
    audit_logs: AuditEntry[];
    incidents: IncidentEntry[];
    abilities: {
        canBackup: boolean;
        canRestore: boolean;
        canManageRateLimit: boolean;
    };
    flash?: {
        status?: string;
    };
    errors: Record<string, string>;
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Admin', href: '/admin/security-and-infra' },
    { title: 'Security & Infra', href: '/admin/security-and-infra' },
];

export default function SecurityAndInfraPage({
    filters,
    status,
    backups,
    rate_limits,
    audit_logs,
    incidents,
    abilities,
    errors,
}: SecurityInfraProps) {
    const [search, setSearch] = useState(filters.search ?? '');
    const [severity, setSeverity] = useState(filters.severity || 'all');
    const [restoreTarget, setRestoreTarget] = useState<string | null>(null);

    const backupForm = useForm({ label: 'manual' });
    const restoreForm = useForm({ path: '', confirmation: '' });
    const rateLimitForm = useForm({
        limiter: Object.keys(rate_limits)[0] ?? 'auth-login',
        subject_key: '',
    });

    const applyFilters = (e: FormEvent) => {
        e.preventDefault();
        router.get(
            route('admin.security.index'),
            {
                search: search.trim() || undefined,
                severity: severity === 'all' ? undefined : severity,
            },
            { preserveState: true, replace: true },
        );
    };

    const handleCreateBackup = (e: FormEvent) => {
        e.preventDefault();
        backupForm.post(route('admin.security.backups.store'), { preserveScroll: true });
    };

    const openRestoreDialog = (path: string) => {
        setRestoreTarget(path);
        restoreForm.setData({ path, confirmation: '' });
    };

    const handleVerifyRestore = (e: FormEvent) => {
        e.preventDefault();
        restoreForm.post(route('admin.security.restores.verify'), {
            preserveScroll: true,
            onSuccess: () => {
                setRestoreTarget(null);
                restoreForm.reset();
            },
        });
    };

    const handleResetRateLimit = (e: FormEvent) => {
        e.preventDefault();
        rateLimitForm.post(route('admin.security.rate-limits.reset'), {
            preserveScroll: true,
            onSuccess: () => rateLimitForm.setData('subject_key', ''),
        });
    };

    return (
        <AdminLayout breadcrumbs={breadcrumbs}>
            <Head title="Security & Infra" />

            <div className="space-y-6">
                <div className="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 className="text-2xl font-bold tracking-tight">Security &amp; Infrastruktur</h1>
                        <p className="text-muted-foreground text-sm">
                            Status enkripsi, secrets, backup terenkripsi, verifikasi pemulihan, dan rate limit per endpoint.
                        </p>
                    </div>
                    <Button variant="outline" size="sm" onClick={() => router.reload()}>
                        <RefreshCw className="mr-2 size-4" />
                        Muat ulang
                    </Button>
                </div>

                {(errors.restore || errors.limiter || errors.subject_key) && (
                    <Alert variant="destructive">
                        <ShieldAlert className="size-4" />
                        <AlertTitle>Operasi ditolak</AlertTitle>
                        <AlertDescription>{errors.restore ?? errors.limiter ?? errors.subject_key}</AlertDescription>
                    </Alert>
                )}

                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Enkripsi &amp; Cipher</CardDescription>
                            <CardTitle className="flex items-center gap-2 text-lg">
                                <ShieldCheck className="text-success size-5" />
                                {status.cipher}
                            </CardTitle>
                        </CardHeader>
                        <CardContent className="flex flex-wrap gap-2 text-xs">
                            <Badge variant={status.encryption_ready ? 'default' : 'destructive'}>
                                {status.encryption_ready ? 'Siap' : 'Belum siap'}
                            </Badge>
                            <Badge variant="secondary">Disk: {status.private_disk}</Badge>
                            <Badge variant="secondary">TLS: {status.require_tls ? 'Wajib' : 'Opsional lokal'}</Badge>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Secrets Hygiene</CardDescription>
                            <CardTitle className="text-lg">{status.app_key_valid ? 'APP_KEY Valid' : 'Periksa APP_KEY'}</CardTitle>
                        </CardHeader>
                        <CardContent className="text-muted-foreground text-xs">
                            Secret hanya dibaca server-side dan disensor pada audit log.
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Insiden Terbuka</CardDescription>
                            <CardTitle className="text-lg">{status.open_incidents_count}</CardTitle>
                        </CardHeader>
                        <CardContent className="text-muted-foreground text-xs">Tercatat di security_incidents.</CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="pb-2">
                            <CardDescription>Outbox Pending</CardDescription>
                            <CardTitle className="text-lg">{status.pending_outbox_count}</CardTitle>
                        </CardHeader>
                        <CardContent className="text-muted-foreground text-xs">Event durabel menunggu worker.</CardContent>
                    </Card>
                </div>

                <div className="grid gap-6 lg:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle>Backup Terenkripsi &amp; Uji Restore</CardTitle>
                            <CardDescription>Disimpan pada disk privat ({status.private_disk}) dengan checksum SHA-256.</CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            {abilities.canBackup && (
                                <form onSubmit={handleCreateBackup} className="flex flex-wrap items-end gap-2">
                                    <div className="flex-1 space-y-1">
                                        <Label htmlFor="backup-label">Label Backup</Label>
                                        <Input
                                            id="backup-label"
                                            value={backupForm.data.label}
                                            onChange={(e) => backupForm.setData('label', e.target.value)}
                                            placeholder="manual"
                                        />
                                    </div>
                                    <Button type="submit" disabled={backupForm.processing}>
                                        {backupForm.processing ? 'Membuat...' : 'Buat Backup'}
                                    </Button>
                                </form>
                            )}

                            {backups.length === 0 ? (
                                <p className="text-muted-foreground text-sm">Belum ada arsip backup terenkripsi.</p>
                            ) : (
                                <div className="divide-border divide-y rounded-lg border">
                                    {backups.map((item) => (
                                        <div key={item.path} className="flex items-center justify-between gap-2 p-3 text-sm">
                                            <div className="min-w-0">
                                                <p className="truncate font-medium">{item.path}</p>
                                                <p className="text-muted-foreground text-xs">{item.size_bytes} bytes</p>
                                            </div>
                                            {abilities.canRestore && (
                                                <Button variant="outline" size="sm" onClick={() => openRestoreDialog(item.path)}>
                                                    Uji Restore
                                                </Button>
                                            )}
                                        </div>
                                    ))}
                                </div>
                            )}
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Rate Limit per Endpoint</CardTitle>
                            <CardDescription>Konfigurasi throttle aktif dan reset bucket administratif.</CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div className="grid gap-2 sm:grid-cols-2">
                                {Object.entries(rate_limits).map(([name, rule]) => (
                                    <div key={name} className="rounded-lg border p-3 text-sm">
                                        <p className="font-medium">{name}</p>
                                        <p className="text-muted-foreground text-xs">
                                            {rule.max_attempts} req / {rule.decay_seconds}s
                                        </p>
                                    </div>
                                ))}
                            </div>

                            {abilities.canManageRateLimit && (
                                <form onSubmit={handleResetRateLimit} className="grid gap-3 border-t pt-4 sm:grid-cols-3">
                                    <Select value={rateLimitForm.data.limiter} onValueChange={(v) => rateLimitForm.setData('limiter', v)}>
                                        <SelectTrigger>
                                            <SelectValue placeholder="Pilih limiter" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {Object.keys(rate_limits).map((name) => (
                                                <SelectItem key={name} value={name}>
                                                    {name}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                    <Input
                                        value={rateLimitForm.data.subject_key}
                                        onChange={(e) => rateLimitForm.setData('subject_key', e.target.value)}
                                        placeholder="user:1 atau ip:127.0.0.1"
                                    />
                                    <Button type="submit" variant="secondary" disabled={rateLimitForm.processing}>
                                        {rateLimitForm.processing ? 'Mereset...' : 'Reset Limiter'}
                                    </Button>
                                </form>
                            )}
                        </CardContent>
                    </Card>
                </div>

                <Card>
                    <CardHeader>
                        <CardTitle>Audit Log &amp; Insiden Keamanan</CardTitle>
                        <CardDescription>Filter histori tindakan sensitif dan insiden terbaru.</CardDescription>
                    </CardHeader>
                    <CardContent className="space-y-4">
                        <form onSubmit={applyFilters} className="flex flex-wrap gap-2">
                            <Input
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                placeholder="Cari action, resource, atau request ID..."
                                className="max-w-xs"
                            />
                            <Select value={severity} onValueChange={setSeverity}>
                                <SelectTrigger className="w-40">
                                    <SelectValue placeholder="Severity" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="all">Semua severity</SelectItem>
                                    <SelectItem value="low">Low</SelectItem>
                                    <SelectItem value="medium">Medium</SelectItem>
                                    <SelectItem value="high">High</SelectItem>
                                    <SelectItem value="critical">Critical</SelectItem>
                                </SelectContent>
                            </Select>
                            <Button type="submit" variant="outline">
                                Filter
                            </Button>
                        </form>

                        {audit_logs.length === 0 ? (
                            <p className="text-muted-foreground text-sm">Belum ada entri audit log yang cocok.</p>
                        ) : (
                            <div className="overflow-x-auto rounded-lg border">
                                <table className="w-full text-left text-sm">
                                    <thead className="bg-muted text-muted-foreground text-xs uppercase">
                                        <tr>
                                            <th className="px-3 py-2">Aksi</th>
                                            <th className="px-3 py-2">Resource</th>
                                            <th className="px-3 py-2">Request ID</th>
                                            <th className="px-3 py-2">Waktu (UTC)</th>
                                        </tr>
                                    </thead>
                                    <tbody className="divide-border divide-y">
                                        {audit_logs.map((log) => (
                                            <tr key={log.id}>
                                                <td className="px-3 py-2 font-medium">{log.action}</td>
                                                <td className="px-3 py-2">
                                                    {log.resource_type}:{log.resource_id}
                                                </td>
                                                <td className="text-muted-foreground px-3 py-2 font-mono text-xs">{log.request_id}</td>
                                                <td className="text-muted-foreground px-3 py-2 text-xs">{log.created_at ?? '-'}</td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        )}

                        {incidents.length > 0 && (
                            <div className="space-y-2 pt-2">
                                <h3 className="text-sm font-semibold">Insiden Keamanan</h3>
                                <div className="divide-border divide-y rounded-lg border">
                                    {incidents.map((inc) => (
                                        <div key={inc.id} className="flex items-start justify-between gap-2 p-3 text-sm">
                                            <div>
                                                <p className="font-medium">
                                                    {inc.category} ({inc.status})
                                                </p>
                                                <p className="text-muted-foreground text-xs">{inc.details}</p>
                                            </div>
                                            <Badge variant="destructive">{inc.severity}</Badge>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}
                    </CardContent>
                </Card>
            </div>

            <Dialog open={restoreTarget !== null} onOpenChange={(open) => !open && setRestoreTarget(null)}>
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>Konfirmasi Verifikasi Restore</DialogTitle>
                        <DialogDescription>
                            Ketik <code>RESTORE_VERIFIED</code> untuk memverifikasi integritas arsip <strong>{restoreTarget}</strong>.
                        </DialogDescription>
                    </DialogHeader>
                    <form onSubmit={handleVerifyRestore} className="space-y-4">
                        <div className="space-y-1">
                            <Label htmlFor="restore-confirmation">Konfirmasi</Label>
                            <Input
                                id="restore-confirmation"
                                value={restoreForm.data.confirmation}
                                onChange={(e) => restoreForm.setData('confirmation', e.target.value)}
                                placeholder="RESTORE_VERIFIED"
                            />
                        </div>
                        <DialogFooter>
                            <Button type="button" variant="outline" onClick={() => setRestoreTarget(null)}>
                                Batal
                            </Button>
                            <Button type="submit" disabled={restoreForm.processing}>
                                {restoreForm.processing ? 'Memverifikasi...' : 'Verifikasi'}
                            </Button>
                        </DialogFooter>
                    </form>
                </DialogContent>
            </Dialog>
        </AdminLayout>
    );
}
