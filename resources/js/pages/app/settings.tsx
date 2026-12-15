import { Head, router, useForm } from '@inertiajs/react';
import { Laptop, LoaderCircle, ShieldAlert, ShieldCheck, Trash2 } from 'lucide-react';
import { FormEventHandler, useState } from 'react';

import InputError from '@/components/input-error';
import { Alert, AlertDescription, AlertTitle } from '@/components/ui/alert';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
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

interface AppSettingsProps {
    mfa: {
        enabled: boolean;
        pending_setup: boolean;
        confirmed_at: string | null;
    };
    sessions: SessionEntry[];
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

export default function AppSettingsPage({ mfa, sessions, mfaSetup, status, errors = {} }: AppSettingsProps) {
    const [startingSetup, setStartingSetup] = useState(false);
    const [revokingSessionId, setRevokingSessionId] = useState<string | null>(null);
    const [revokingOthers, setRevokingOthers] = useState(false);

    const confirmForm = useForm({
        code: '',
    });

    const disableForm = useForm({
        current_password: '',
    });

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

                    {(errors.mfa || errors.session) && (
                        <Alert variant="destructive">
                            <ShieldAlert className="h-4 w-4" />
                            <AlertTitle>Terjadi Kesalahan</AlertTitle>
                            <AlertDescription>{errors.mfa || errors.session}</AlertDescription>
                        </Alert>
                    )}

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
                </div>
            </SettingsLayout>
        </AppLayout>
    );
}
