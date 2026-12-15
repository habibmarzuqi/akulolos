import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import AdminLayout from '@/layouts/admin-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, router, useForm } from '@inertiajs/react';
import { KeyRound, LoaderCircle, Search, ShieldAlert, ShieldCheck, Trash2, UserPlus } from 'lucide-react';
import { FormEvent, useState } from 'react';

interface RoleEntry {
    id: number;
    name: string;
    scope: 'global' | 'tenant';
    permissions: string[];
}

interface PermissionEntry {
    id: number;
    code: string;
    description: string | null;
}

interface UserEntry {
    id: number;
    name: string;
    email: string;
    status: string;
    global_roles: Array<{ id: number; name: string }>;
    tenant_memberships: Array<{
        tenant_id: number;
        tenant_name: string | null;
        status: string;
        roles: Array<{ id: number; name: string }>;
    }>;
}

interface TenantEntry {
    id: number;
    name: string;
    slug: string;
    status: string;
}

interface AuditEntry {
    id: number;
    actor_id: number | null;
    action: string;
    resource_type: string;
    resource_id: string;
    created_at: string | null;
}

interface AccountsAndAccessProps {
    filters: { search: string };
    roles: RoleEntry[];
    permissions: PermissionEntry[];
    users: UserEntry[];
    tenants: TenantEntry[];
    audit_logs: AuditEntry[];
    status?: string | null;
    errors?: Record<string, string>;
}

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Admin', href: '/admin/akun-and-akses' },
    { title: 'Akun & Akses (RBAC)', href: '/admin/akun-and-akses' },
];

export default function AccountsAndAccessPage({ filters, roles, permissions, users, audit_logs, status, errors = {} }: AccountsAndAccessProps) {
    const [searchText, setSearchText] = useState(filters.search);
    const [selectedPermissionsByRole, setSelectedPermissionsByRole] = useState<Record<number, string[]>>(() =>
        Object.fromEntries(roles.map((role) => [role.id, role.permissions])),
    );
    const [syncingRoleId, setSyncingRoleId] = useState<number | null>(null);

    const createRoleForm = useForm<{
        name: string;
        scope: 'global' | 'tenant';
        permissions: string[];
    }>({
        name: '',
        scope: 'global',
        permissions: [],
    });

    const globalAssignForm = useForm({
        user_id: users[0] ? String(users[0].id) : '',
        role_id: roles.find((r) => r.scope === 'global') ? String(roles.find((r) => r.scope === 'global')!.id) : '',
    });

    const handleSearch = (e: FormEvent) => {
        e.preventDefault();
        router.get(route('admin.accounts.index'), { search: searchText }, { preserveState: true, replace: true });
    };

    const submitCreateRole = (e: FormEvent) => {
        e.preventDefault();
        createRoleForm.post(route('admin.accounts.roles.store'), {
            preserveScroll: true,
            onSuccess: () => createRoleForm.reset(),
        });
    };

    const toggleCreatePermission = (code: string, checked: boolean) => {
        const next = checked
            ? Array.from(new Set([...createRoleForm.data.permissions, code]))
            : createRoleForm.data.permissions.filter((item) => item !== code);
        createRoleForm.setData('permissions', next);
    };

    const toggleRolePermission = (roleId: number, code: string, checked: boolean) => {
        const current = selectedPermissionsByRole[roleId] ?? roles.find((r) => r.id === roleId)?.permissions ?? [];
        const next = checked ? Array.from(new Set([...current, code])) : current.filter((item) => item !== code);
        setSelectedPermissionsByRole((prev) => ({ ...prev, [roleId]: next }));
    };

    const saveRolePermissions = (roleId: number) => {
        const perms = selectedPermissionsByRole[roleId] ?? roles.find((r) => r.id === roleId)?.permissions ?? [];
        setSyncingRoleId(roleId);
        router.put(
            route('admin.accounts.roles.permissions.sync', { role: roleId }),
            { permissions: perms },
            {
                preserveScroll: true,
                onFinish: () => setSyncingRoleId(null),
            },
        );
    };

    const submitAssignGlobal = (e: FormEvent) => {
        e.preventDefault();
        globalAssignForm.post(route('admin.accounts.global_assignments.store'), {
            preserveScroll: true,
        });
    };

    const revokeGlobalRole = (userId: number, roleId: number) => {
        router.delete(route('admin.accounts.global_assignments.destroy'), {
            data: { user_id: userId, role_id: roleId },
            preserveScroll: true,
        });
    };

    const globalRoles = roles.filter((role) => role.scope === 'global');

    return (
        <AdminLayout breadcrumbs={breadcrumbs}>
            <Head title="Akun & Akses (RBAC)" />

            <div className="space-y-6">
                <div>
                    <h1 className="text-2xl font-semibold tracking-tight">Manajemen Akun &amp; Akses (RBAC)</h1>
                    <p className="text-muted-foreground text-sm">
                        Kelola role global/tenant, izin granular per tindakan, serta penugasan akses akun secara teraudit.
                    </p>
                </div>

                {status && (
                    <Alert>
                        <ShieldCheck className="h-4 w-4" />
                        <AlertTitle>Berhasil</AlertTitle>
                        <AlertDescription>{status}</AlertDescription>
                    </Alert>
                )}

                {errors.rbac && (
                    <Alert variant="destructive">
                        <ShieldAlert className="h-4 w-4" />
                        <AlertTitle>Operasi Ditolak</AlertTitle>
                        <AlertDescription>{errors.rbac}</AlertDescription>
                    </Alert>
                )}

                <div className="grid gap-6 lg:grid-cols-2">
                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2">
                                <KeyRound className="h-4 w-4" /> Buat Role Baru
                            </CardTitle>
                            <CardDescription>Definisikan role baru beserta izin granular awalnya.</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <form onSubmit={submitCreateRole} className="space-y-4">
                                <div className="grid gap-4 sm:grid-cols-2">
                                    <div className="grid gap-2">
                                        <Label htmlFor="role-name">Nama role</Label>
                                        <Input
                                            id="role-name"
                                            value={createRoleForm.data.name}
                                            onChange={(e) => createRoleForm.setData('name', e.target.value)}
                                            placeholder="contoh: content_editor"
                                            required
                                        />
                                    </div>
                                    <div className="grid gap-2">
                                        <Label htmlFor="role-scope">Scope</Label>
                                        <Select
                                            value={createRoleForm.data.scope}
                                            onValueChange={(value: 'global' | 'tenant') => createRoleForm.setData('scope', value)}
                                        >
                                            <SelectTrigger id="role-scope">
                                                <SelectValue />
                                            </SelectTrigger>
                                            <SelectContent>
                                                <SelectItem value="global">global</SelectItem>
                                                <SelectItem value="tenant">tenant</SelectItem>
                                            </SelectContent>
                                        </Select>
                                    </div>
                                </div>

                                <div className="space-y-2">
                                    <Label>Izin awal</Label>
                                    <div className="grid max-h-40 gap-2 overflow-y-auto rounded border p-3 sm:grid-cols-2">
                                        {permissions.map((permission) => (
                                            <label key={permission.id} className="flex items-center gap-2 text-xs">
                                                <Checkbox
                                                    checked={createRoleForm.data.permissions.includes(permission.code)}
                                                    onCheckedChange={(checked) => toggleCreatePermission(permission.code, checked === true)}
                                                />
                                                <span>{permission.code}</span>
                                            </label>
                                        ))}
                                    </div>
                                </div>

                                <Button type="submit" disabled={createRoleForm.processing}>
                                    {createRoleForm.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                    Simpan Role
                                </Button>
                            </form>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2">
                                <UserPlus className="h-4 w-4" /> Tugaskan Role Global
                            </CardTitle>
                            <CardDescription>Hanya role scope global dan akun berstatus active yang dapat ditugaskan.</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <form onSubmit={submitAssignGlobal} className="space-y-4">
                                <div className="grid gap-2">
                                    <Label htmlFor="assign-user">Pengguna</Label>
                                    <Select value={globalAssignForm.data.user_id} onValueChange={(v) => globalAssignForm.setData('user_id', v)}>
                                        <SelectTrigger id="assign-user">
                                            <SelectValue placeholder="Pilih pengguna" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {users.map((user) => (
                                                <SelectItem key={user.id} value={String(user.id)}>
                                                    {user.name} ({user.email})
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="assign-role">Role global</Label>
                                    <Select value={globalAssignForm.data.role_id} onValueChange={(v) => globalAssignForm.setData('role_id', v)}>
                                        <SelectTrigger id="assign-role">
                                            <SelectValue placeholder="Pilih role global" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {globalRoles.map((role) => (
                                                <SelectItem key={role.id} value={String(role.id)}>
                                                    {role.name}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                </div>

                                <Button
                                    type="submit"
                                    disabled={globalAssignForm.processing || !globalAssignForm.data.user_id || !globalAssignForm.data.role_id}
                                >
                                    {globalAssignForm.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                    Berikan Role Global
                                </Button>
                            </form>
                        </CardContent>
                    </Card>
                </div>

                <Card>
                    <CardHeader>
                        <CardTitle>Matriks Role &amp; Permission</CardTitle>
                        <CardDescription>Sesuaikan izin granular pada tiap role yang tersedia.</CardDescription>
                    </CardHeader>
                    <CardContent className="space-y-4">
                        {roles.length === 0 ? (
                            <p className="text-muted-foreground text-sm">Belum ada role terdaftar.</p>
                        ) : (
                            roles.map((role) => {
                                const activeCodes = selectedPermissionsByRole[role.id] ?? role.permissions;
                                return (
                                    <div key={role.id} className="space-y-3 rounded-lg border p-4">
                                        <div className="flex flex-wrap items-center justify-between gap-2">
                                            <div className="flex items-center gap-2">
                                                <span className="font-medium">{role.name}</span>
                                                <Badge variant="secondary">{role.scope}</Badge>
                                            </div>
                                            <Button
                                                type="button"
                                                size="sm"
                                                onClick={() => saveRolePermissions(role.id)}
                                                disabled={syncingRoleId === role.id}
                                            >
                                                {syncingRoleId === role.id && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                                Simpan Izin
                                            </Button>
                                        </div>

                                        <div className="grid gap-2 sm:grid-cols-3">
                                            {permissions.map((permission) => (
                                                <label key={permission.id} className="flex items-center gap-2 text-xs">
                                                    <Checkbox
                                                        checked={activeCodes.includes(permission.code)}
                                                        onCheckedChange={(checked) =>
                                                            toggleRolePermission(role.id, permission.code, checked === true)
                                                        }
                                                    />
                                                    <span>{permission.code}</span>
                                                </label>
                                            ))}
                                        </div>
                                    </div>
                                );
                            })
                        )}
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <div className="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <CardTitle>Daftar Akun &amp; Penugasan Role</CardTitle>
                                <CardDescription>Tinjau dan cabut role global yang terpasang pada akun.</CardDescription>
                            </div>
                            <form onSubmit={handleSearch} className="flex items-center gap-2">
                                <Input
                                    value={searchText}
                                    onChange={(e) => setSearchText(e.target.value)}
                                    placeholder="Cari nama atau email..."
                                    className="w-56"
                                />
                                <Button type="submit" size="sm" variant="outline">
                                    <Search className="h-4 w-4" />
                                </Button>
                            </form>
                        </div>
                    </CardHeader>
                    <CardContent className="space-y-3">
                        {users.length === 0 ? (
                            <p className="text-muted-foreground text-sm">Tidak ada pengguna yang cocok.</p>
                        ) : (
                            users.map((user) => (
                                <div key={user.id} className="flex flex-col justify-between gap-3 rounded-lg border p-3 sm:flex-row sm:items-center">
                                    <div>
                                        <div className="flex items-center gap-2">
                                            <span className="font-medium">{user.name}</span>
                                            <Badge variant={user.status === 'active' ? 'default' : 'secondary'}>{user.status}</Badge>
                                        </div>
                                        <p className="text-muted-foreground text-xs">{user.email}</p>
                                    </div>

                                    <div className="flex flex-wrap items-center gap-2">
                                        {user.global_roles.length === 0 ? (
                                            <span className="text-muted-foreground text-xs">Tanpa role global</span>
                                        ) : (
                                            user.global_roles.map((role) => (
                                                <div key={role.id} className="flex items-center gap-1 rounded border px-2 py-1 text-xs">
                                                    <span>{role.name}</span>
                                                    <button
                                                        type="button"
                                                        onClick={() => revokeGlobalRole(user.id, role.id)}
                                                        className="text-destructive hover:opacity-80"
                                                        aria-label={`Cabut ${role.name}`}
                                                    >
                                                        <Trash2 className="h-3.5 w-3.5" />
                                                    </button>
                                                </div>
                                            ))
                                        )}
                                    </div>
                                </div>
                            ))
                        )}
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Audit Log RBAC Terbaru</CardTitle>
                    </CardHeader>
                    <CardContent>
                        {audit_logs.length === 0 ? (
                            <p className="text-muted-foreground text-sm">Belum ada aktivitas RBAC tercatat.</p>
                        ) : (
                            <div className="space-y-2 text-xs">
                                {audit_logs.map((log) => (
                                    <div key={log.id} className="flex flex-wrap items-center justify-between gap-2 rounded border px-3 py-2">
                                        <span className="font-medium">{log.action}</span>
                                        <span className="text-muted-foreground">
                                            {log.resource_type}:{log.resource_id} · actor #{log.actor_id ?? '-'}
                                        </span>
                                    </div>
                                ))}
                            </div>
                        )}
                    </CardContent>
                </Card>
            </div>
        </AdminLayout>
    );
}
