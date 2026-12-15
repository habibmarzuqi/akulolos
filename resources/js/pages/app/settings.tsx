import { Head, router, useForm } from '@inertiajs/react';
import { Laptop, LoaderCircle, ShieldAlert, ShieldCheck, Trash2 } from 'lucide-react';
import { FormEventHandler, useState } from 'react';

import AppearanceToggleTab from '@/components/appearance-tabs';
import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import AppLayout from '@/layouts/app-layout';
import SettingsLayout from '@/layouts/settings/layout';
import { type BreadcrumbItem } from '@/types';

interface SessionEntry {
    id: string;
    ip_address: string | null;
    user_agent: string | null;
    last_activity_at: string;
    is_current: boolean;
}

interface MfaSetupData {
    secret: string;
    otpauth_uri: string;
    recovery_codes: string[];
}

interface ConsentPurposeEntry {
    purpose: string;
    label: string;
    required: boolean;
    active_version: string;
    granted_version: string | null;
    is_granted: boolean;
    granted_at: string | null;
}

interface ConsentHistoryEntry {
    id: number;
    purpose: string;
    version: string;
    granted_at: string;
    revoked_at: string | null;
}

interface DeletionRequestEntry {
    id: number;
    status: string;
    requested_at: string;
    eligible_at: string;
    completed_at: string | null;
}

interface AppSettingsProps {
    profile: {
        name: string;
        email: string;
        phone: string | null;
        education: string | null;
        region: string | null;
        timezone: string;
    };
    timezones: string[];
    mfa: {
        enabled: boolean;
        pending_setup: boolean;
        confirmed_at: string | null;
    };
    sessions: SessionEntry[];
    consents: {
        purposes: ConsentPurposeEntry[];
        history: ConsentHistoryEntry[];
    };
    deletionRequest?: DeletionRequestEntry | null;
    deletionGraceDays: number;
    mfaSetup?: MfaSetupData | null;
    status?: string | null;
    errors?: Record<string, string>;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Keamanan & Sesi',
        href: '/app/settings',
    },
];

export default function AppSettingsPage({
    profile,
    timezones,
    mfa,
    sessions,
    consents,
    deletionRequest,
    deletionGraceDays,
    mfaSetup,
    status,
    errors = {},
}: AppSettingsProps) {
    const [startingSetup, setStartingSetup] = useState(false);
    const [revokingSessionId, setRevokingSessionId] = useState<string | null>(null);
    const [revokingOthers, setRevokingOthers] = useState(false);
    const [busyConsentPurpose, setBusyConsentPurpose] = useState<string | null>(null);
    const [cancellingDeletion, setCancellingDeletion] = useState(false);

    const deletionForm = useForm({
        current_password: '',
        confirmation: '',
    });

    const profileForm = useForm({
        name: profile.name,
        phone: profile.phone ?? '',
        education: profile.education ?? '',
        region: profile.region ?? '',
        timezone: profile.timezone,
    });

    const confirmForm = useForm({
        code: '',
    });

    const disableForm = useForm({
        current_password: '',
    });

    const submitProfile: FormEventHandler = (e) => {
        e.preventDefault();
        profileForm.patch(route('app.settings.profile.update'), {
            preserveScroll: true,
        });
    };

    const startMfaSetup = () => {
        setStartingSetup(true);
        router.post(
            route('app.settings.mfa.setup'),
            {},
            {
                preserveScroll: true,
                onFinish: () => setStartingSetup(false),
            },
        );
    };

    const submitConfirmMfa: FormEventHandler = (e) => {
        e.preventDefault();
        confirmForm.post(route('app.settings.mfa.confirm'), {
            preserveScroll: true,
            onSuccess: () => confirmForm.reset('code'),
        });
    };

    const submitDisableMfa: FormEventHandler = (e) => {
        e.preventDefault();
        disableForm.delete(route('app.settings.mfa.destroy'), {
            preserveScroll: true,
            onSuccess: () => disableForm.reset('current_password'),
        });
    };

    const revokeSession = (sessionId: string) => {
        setRevokingSessionId(sessionId);
        router.delete(route('app.settings.sessions.destroy', { sessionId }), {
            preserveScroll: true,
            onFinish: () => setRevokingSessionId(null),
        });
    };

    const revokeOtherSessions = () => {
        setRevokingOthers(true);
        router.delete(route('app.settings.sessions.destroy_others'), {
            preserveScroll: true,
            onFinish: () => setRevokingOthers(false),
        });
    };

    const grantConsent = (purpose: string, version: string) => {
        setBusyConsentPurpose(purpose);
        router.post(
            route('app.settings.consents.store'),
            { purpose, version },
            {
                preserveScroll: true,
                onFinish: () => setBusyConsentPurpose(null),
            },
        );
    };

    const revokeConsent = (purpose: string) => {
        setBusyConsentPurpose(purpose);
        router.delete(route('app.settings.consents.destroy', { purpose }), {
            preserveScroll: true,
            onFinish: () => setBusyConsentPurpose(null),
        });
    };

    const submitDeletionRequest: FormEventHandler = (e) => {
        e.preventDefault();
        deletionForm.post(route('app.settings.deletion.request'), {
            preserveScroll: true,
            onSuccess: () => deletionForm.reset('current_password', 'confirmation'),
        });
    };

    const cancelDeletionRequest = () => {
        setCancellingDeletion(true);
        router.delete(route('app.settings.deletion.cancel'), {
            preserveScroll: true,
            onFinish: () => setCancellingDeletion(false),
        });
    };

    const hasOtherSessions = sessions.some((session) => !session.is_current);

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Keamanan & Sesi Perangkat" />

            <SettingsLayout>
                <div className="space-y-6">
                    {status && (
                        <Alert>
                            <ShieldCheck className="h-4 w-4" />
                            <AlertTitle>Berhasil</AlertTitle>
                            <AlertDescription>{status}</AlertDescription>
                        </Alert>
                    )}

                    {(errors.mfa || errors.session || errors.consent || errors.deletion) && (
                        <Alert variant="destructive">
                            <ShieldAlert className="h-4 w-4" />
                            <AlertTitle>Terjadi Kesalahan</AlertTitle>
                            <AlertDescription>{errors.mfa || errors.session || errors.consent || errors.deletion}</AlertDescription>
                        </Alert>
                    )}

                    <Card>
                        <CardHeader>
                            <CardTitle>Profil &amp; Preferensi</CardTitle>
                            <CardDescription>Kelola nama, nomor HP, latar pendidikan, domisili, dan zona waktu belajar Anda.</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <form onSubmit={submitProfile} className="space-y-4">
                                <div className="grid gap-2">
                                    <Label htmlFor="profile-name">Nama lengkap</Label>
                                    <Input
                                        id="profile-name"
                                        type="text"
                                        required
                                        value={profileForm.data.name}
                                        onChange={(e) => profileForm.setData('name', e.target.value)}
                                        disabled={profileForm.processing}
                                        placeholder="Nama lengkap"
                                    />
                                    <InputError message={profileForm.errors.name} />
                                </div>

                                <div className="grid gap-2">
                                    <div className="flex items-center justify-between gap-2">
                                        <Label htmlFor="profile-email">Alamat email</Label>
                                        <TextLink href={route('profile.edit')} className="text-xs">
                                            Ubah email
                                        </TextLink>
                                    </div>
                                    <Input id="profile-email" type="email" value={profile.email} readOnly disabled />
                                </div>

                                <div className="grid gap-4 sm:grid-cols-2">
                                    <div className="grid gap-2">
                                        <Label htmlFor="profile-phone">Nomor HP (opsional)</Label>
                                        <Input
                                            id="profile-phone"
                                            type="tel"
                                            value={profileForm.data.phone}
                                            onChange={(e) => profileForm.setData('phone', e.target.value)}
                                            disabled={profileForm.processing}
                                            placeholder="08xxxxxxxxxx"
                                        />
                                        <InputError message={profileForm.errors.phone} />
                                    </div>

                                    <div className="grid gap-2">
                                        <Label htmlFor="profile-timezone">Zona waktu</Label>
                                        <Select
                                            value={profileForm.data.timezone}
                                            onValueChange={(value) => profileForm.setData('timezone', value)}
                                            disabled={profileForm.processing}
                                        >
                                            <SelectTrigger id="profile-timezone">
                                                <SelectValue placeholder="Pilih zona waktu" />
                                            </SelectTrigger>
                                            <SelectContent>
                                                {Array.from(new Set([...timezones, profile.timezone])).map((tz) => (
                                                    <SelectItem key={tz} value={tz}>
                                                        {tz}
                                                    </SelectItem>
                                                ))}
                                            </SelectContent>
                                        </Select>
                                        <InputError message={profileForm.errors.timezone} />
                                    </div>
                                </div>

                                <div className="grid gap-4 sm:grid-cols-2">
                                    <div className="grid gap-2">
                                        <Label htmlFor="profile-education">Pendidikan terakhir (opsional)</Label>
                                        <Input
                                            id="profile-education"
                                            type="text"
                                            value={profileForm.data.education}
                                            onChange={(e) => profileForm.setData('education', e.target.value)}
                                            disabled={profileForm.processing}
                                            placeholder="Contoh: SMA/MA, S1 Teknik"
                                        />
                                        <InputError message={profileForm.errors.education} />
                                    </div>

                                    <div className="grid gap-2">
                                        <Label htmlFor="profile-region">Wilayah / Domisili (opsional)</Label>
                                        <Input
                                            id="profile-region"
                                            type="text"
                                            value={profileForm.data.region}
                                            onChange={(e) => profileForm.setData('region', e.target.value)}
                                            disabled={profileForm.processing}
                                            placeholder="Contoh: DKI Jakarta"
                                        />
                                        <InputError message={profileForm.errors.region} />
                                    </div>
                                </div>

                                <Button type="submit" disabled={profileForm.processing}>
                                    {profileForm.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                    Simpan Profil
                                </Button>
                            </form>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <div className="flex items-center justify-between gap-4">
                                <div>
                                    <CardTitle>Autentikasi Dua Faktor (MFA)</CardTitle>
                                    <CardDescription>Lindungi akun Anda dengan kode TOTP 6 digit dari aplikasi authenticator.</CardDescription>
                                </div>
                                <Badge variant={mfa.enabled ? 'default' : 'secondary'}>
                                    {mfa.enabled ? 'Aktif' : mfa.pending_setup ? 'Menunggu Konfirmasi' : 'Nonaktif'}
                                </Badge>
                            </div>
                        </CardHeader>
                        <CardContent className="space-y-5">
                            {!mfa.enabled && !mfaSetup && (
                                <div className="space-y-3">
                                    <p className="text-muted-foreground text-sm">
                                        {mfa.pending_setup
                                            ? 'Setup MFA sebelumnya belum dikonfirmasi. Mulai ulang setup untuk mendapatkan secret dan kode pemulihan baru.'
                                            : 'Aktifkan MFA untuk mewajibkan verifikasi kode TOTP saat login.'}
                                    </p>
                                    <Button type="button" onClick={startMfaSetup} disabled={startingSetup}>
                                        {startingSetup && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                        Mulai Setup MFA
                                    </Button>
                                </div>
                            )}

                            {!mfa.enabled && mfaSetup && (
                                <div className="space-y-4 rounded-lg border p-4">
                                    <div className="space-y-1">
                                        <p className="text-sm font-medium">1. Simpan Secret TOTP ke Aplikasi Authenticator</p>
                                        <p className="text-muted-foreground text-xs">Secret ini hanya ditampilkan satu kali selama proses setup.</p>
                                        <code className="bg-muted block rounded px-3 py-2 text-xs break-all">{mfaSetup.secret}</code>
                                        <p className="text-muted-foreground text-xs break-all">URI: {mfaSetup.otpauth_uri}</p>
                                    </div>

                                    <div className="space-y-2">
                                        <p className="text-sm font-medium">2. Simpan Kode Pemulihan Sekali Pakai</p>
                                        <div className="grid grid-cols-2 gap-2">
                                            {mfaSetup.recovery_codes.map((code) => (
                                                <code key={code} className="bg-muted rounded px-2.5 py-1.5 text-center text-xs">
                                                    {code}
                                                </code>
                                            ))}
                                        </div>
                                    </div>

                                    <form onSubmit={submitConfirmMfa} className="space-y-3">
                                        <div className="grid gap-2">
                                            <Label htmlFor="mfa-code">3. Masukkan Kode TOTP 6 Digit</Label>
                                            <Input
                                                id="mfa-code"
                                                type="text"
                                                required
                                                value={confirmForm.data.code}
                                                onChange={(e) => confirmForm.setData('code', e.target.value)}
                                                disabled={confirmForm.processing}
                                                placeholder="123456"
                                            />
                                            <InputError message={confirmForm.errors.code} />
                                        </div>
                                        <Button type="submit" disabled={confirmForm.processing}>
                                            {confirmForm.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                            Konfirmasi &amp; Aktifkan MFA
                                        </Button>
                                    </form>
                                </div>
                            )}

                            {mfa.enabled && (
                                <div className="space-y-4">
                                    <p className="text-muted-foreground text-sm">
                                        MFA aktif sejak {mfa.confirmed_at ? new Date(mfa.confirmed_at).toLocaleString('id-ID') : '-'}.
                                    </p>

                                    <form onSubmit={submitDisableMfa} className="space-y-3 rounded-lg border p-4">
                                        <div className="grid gap-2">
                                            <Label htmlFor="current_password">Nonaktifkan MFA (masukkan kata sandi saat ini)</Label>
                                            <Input
                                                id="current_password"
                                                type="password"
                                                required
                                                autoComplete="current-password"
                                                value={disableForm.data.current_password}
                                                onChange={(e) => disableForm.setData('current_password', e.target.value)}
                                                disabled={disableForm.processing}
                                                placeholder="Kata sandi saat ini"
                                            />
                                            <InputError message={disableForm.errors.current_password} />
                                        </div>
                                        <Button type="submit" variant="destructive" disabled={disableForm.processing}>
                                            {disableForm.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                            Nonaktifkan MFA
                                        </Button>
                                    </form>
                                </div>
                            )}
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <div className="flex flex-wrap items-center justify-between gap-3">
                                <div>
                                    <CardTitle>Sesi Perangkat Aktif</CardTitle>
                                    <CardDescription>Pantau dan cabut akses sesi perangkat lain yang terhubung ke akun Anda.</CardDescription>
                                </div>
                                {hasOtherSessions && (
                                    <Button type="button" variant="outline" size="sm" onClick={revokeOtherSessions} disabled={revokingOthers}>
                                        {revokingOthers && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                        Cabut Semua Sesi Lain
                                    </Button>
                                )}
                            </div>
                        </CardHeader>
                        <CardContent>
                            {sessions.length === 0 ? (
                                <p className="text-muted-foreground text-sm">Belum ada sesi database aktif yang tercatat untuk akun ini.</p>
                            ) : (
                                <div className="space-y-3">
                                    {sessions.map((session) => (
                                        <div
                                            key={session.id}
                                            className="flex flex-col justify-between gap-3 rounded-lg border p-3 sm:flex-row sm:items-center"
                                        >
                                            <div className="flex items-start gap-3">
                                                <Laptop className="text-muted-foreground mt-0.5 h-5 w-5 shrink-0" />
                                                <div className="space-y-1">
                                                    <div className="flex items-center gap-2">
                                                        <span className="text-sm font-medium">{session.ip_address ?? 'IP tidak diketahui'}</span>
                                                        {session.is_current && <Badge variant="secondary">Perangkat ini</Badge>}
                                                    </div>
                                                    <p className="text-muted-foreground text-xs break-all">
                                                        {session.user_agent ?? 'User agent tidak tersedia'}
                                                    </p>
                                                    <p className="text-muted-foreground text-xs">
                                                        Aktivitas terakhir: {new Date(session.last_activity_at).toLocaleString('id-ID')}
                                                    </p>
                                                </div>
                                            </div>

                                            {!session.is_current && (
                                                <Button
                                                    type="button"
                                                    variant="outline"
                                                    size="sm"
                                                    onClick={() => revokeSession(session.id)}
                                                    disabled={revokingSessionId === session.id}
                                                >
                                                    {revokingSessionId === session.id ? (
                                                        <LoaderCircle className="h-4 w-4 animate-spin" />
                                                    ) : (
                                                        <Trash2 className="h-4 w-4" />
                                                    )}
                                                    Cabut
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
                            <CardTitle>Persetujuan Privasi (Consent)</CardTitle>
                            <CardDescription>Kelola persetujuan privasi dan catat versi kebijakan terbaru untuk akun Anda.</CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div className="space-y-3">
                                {consents.purposes.map((item) => {
                                    const needsUpdate = !item.is_granted || item.granted_version !== item.active_version;
                                    return (
                                        <div
                                            key={item.purpose}
                                            className="flex flex-col justify-between gap-3 rounded-lg border p-3 sm:flex-row sm:items-center"
                                        >
                                            <div className="space-y-1">
                                                <div className="flex flex-wrap items-center gap-2">
                                                    <span className="text-sm font-medium">{item.label}</span>
                                                    <Badge variant={item.is_granted ? 'default' : 'secondary'}>
                                                        {item.is_granted ? `Disetujui v${item.granted_version}` : 'Belum disetujui'}
                                                    </Badge>
                                                    {item.required && <Badge variant="outline">Wajib</Badge>}
                                                </div>
                                                <p className="text-muted-foreground text-xs">
                                                    Versi aktif: {item.active_version}
                                                    {item.granted_at
                                                        ? ` · Terakhir disetujui: ${new Date(item.granted_at).toLocaleString('id-ID')}`
                                                        : ''}
                                                </p>
                                            </div>

                                            <div className="flex items-center gap-2">
                                                {needsUpdate && (
                                                    <Button
                                                        type="button"
                                                        size="sm"
                                                        onClick={() => grantConsent(item.purpose, item.active_version)}
                                                        disabled={busyConsentPurpose === item.purpose}
                                                    >
                                                        {busyConsentPurpose === item.purpose && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                                        Setujui v{item.active_version}
                                                    </Button>
                                                )}
                                                {!item.required && item.is_granted && (
                                                    <Button
                                                        type="button"
                                                        size="sm"
                                                        variant="outline"
                                                        onClick={() => revokeConsent(item.purpose)}
                                                        disabled={busyConsentPurpose === item.purpose}
                                                    >
                                                        Cabut
                                                    </Button>
                                                )}
                                            </div>
                                        </div>
                                    );
                                })}
                            </div>

                            {consents.history.length > 0 && (
                                <div className="space-y-2 border-t pt-3">
                                    <p className="text-xs font-medium">Riwayat Persetujuan</p>
                                    <div className="space-y-1.5 text-xs">
                                        {consents.history.map((entry) => (
                                            <div
                                                key={entry.id}
                                                className="text-muted-foreground flex flex-wrap items-center justify-between gap-2 rounded border px-2.5 py-1.5"
                                            >
                                                <span>
                                                    {entry.purpose} · v{entry.version}
                                                </span>
                                                <span>
                                                    {entry.revoked_at
                                                        ? `Dicabut ${new Date(entry.revoked_at).toLocaleString('id-ID')}`
                                                        : `Aktif sejak ${new Date(entry.granted_at).toLocaleString('id-ID')}`}
                                                </span>
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            )}
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Tampilan &amp; Tema (M02-011)</CardTitle>
                            <CardDescription>Pilih mode terang, gelap, atau mengikuti sistem perangkat Anda.</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <AppearanceToggleTab />
                        </CardContent>
                    </Card>

                    <Card className="border-destructive/40">
                        <CardHeader>
                            <CardTitle>Penghapusan Akun &amp; Retensi Data</CardTitle>
                            <CardDescription>
                                Ajukan penghapusan akun dengan masa retensi {deletionGraceDays} hari sebelum anonimisasi permanen.
                            </CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            {deletionRequest?.status === 'pending' ? (
                                <div className="space-y-3 rounded-lg border p-4">
                                    <div className="flex items-center justify-between gap-2">
                                        <span className="text-sm font-medium">Pengajuan Penghapusan Aktif</span>
                                        <Badge variant="destructive">Menunggu Retensi</Badge>
                                    </div>
                                    <p className="text-muted-foreground text-xs">
                                        Diajukan pada {new Date(deletionRequest.requested_at).toLocaleString('id-ID')}. Akun akan diproses setelah{' '}
                                        {new Date(deletionRequest.eligible_at).toLocaleString('id-ID')}.
                                    </p>
                                    <Button type="button" variant="outline" onClick={cancelDeletionRequest} disabled={cancellingDeletion}>
                                        {cancellingDeletion && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                        Batalkan Pengajuan Penghapusan
                                    </Button>
                                </div>
                            ) : (
                                <form onSubmit={submitDeletionRequest} className="space-y-4">
                                    <div className="grid gap-2">
                                        <Label htmlFor="deletion-password">Kata sandi saat ini</Label>
                                        <Input
                                            id="deletion-password"
                                            type="password"
                                            required
                                            autoComplete="current-password"
                                            value={deletionForm.data.current_password}
                                            onChange={(e) => deletionForm.setData('current_password', e.target.value)}
                                            disabled={deletionForm.processing}
                                            placeholder="Masukkan kata sandi"
                                        />
                                        <InputError message={deletionForm.errors.current_password} />
                                    </div>

                                    <div className="grid gap-2">
                                        <Label htmlFor="deletion-confirmation">Ketik HAPUS AKUN untuk konfirmasi</Label>
                                        <Input
                                            id="deletion-confirmation"
                                            type="text"
                                            required
                                            value={deletionForm.data.confirmation}
                                            onChange={(e) => deletionForm.setData('confirmation', e.target.value)}
                                            disabled={deletionForm.processing}
                                            placeholder="HAPUS AKUN"
                                        />
                                        <InputError message={deletionForm.errors.confirmation} />
                                    </div>

                                    <Button type="submit" variant="destructive" disabled={deletionForm.processing}>
                                        {deletionForm.processing && <LoaderCircle className="h-4 w-4 animate-spin" />}
                                        Ajukan Penghapusan Akun
                                    </Button>
                                </form>
                            )}
                        </CardContent>
                    </Card>
                </div>
            </SettingsLayout>
        </AppLayout>
    );
}
