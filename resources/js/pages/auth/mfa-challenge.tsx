import { Head, useForm } from '@inertiajs/react';
import { LoaderCircle, ShieldCheck } from 'lucide-react';
import { FormEventHandler } from 'react';

import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import AuthLayout from '@/layouts/auth-layout';

type MfaChallengeForm = {
    code: string;
};

export default function MfaChallenge() {
    const { data, setData, post, processing, errors, reset } = useForm<MfaChallengeForm>({
        code: '',
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('mfa.challenge.verify'), {
            onFinish: () => reset('code'),
        });
    };

    return (
        <AuthLayout
            title="Verifikasi Autentikasi Dua Faktor"
            description="Masukkan kode 6 digit dari aplikasi authenticator atau salah satu kode pemulihan Anda."
        >
            <Head title="Verifikasi MFA" />

            <form className="flex flex-col gap-5" onSubmit={submit}>
                <div className="grid gap-2">
                    <Label htmlFor="code">Kode MFA atau kode pemulihan</Label>
                    <Input
                        id="code"
                        type="text"
                        required
                        autoFocus
                        autoComplete="one-time-code"
                        value={data.code}
                        onChange={(e) => setData('code', e.target.value)}
                        disabled={processing}
                        placeholder="123456 atau XXXX-XXXX"
                    />
                    <InputError message={errors.code} />
                </div>

                <Button type="submit" className="w-full" disabled={processing}>
                    {processing ? <LoaderCircle className="h-4 w-4 animate-spin" /> : <ShieldCheck className="h-4 w-4" />}
                    Verifikasi &amp; Masuk
                </Button>

                <div className="text-muted-foreground text-center text-sm">
                    Kembali ke <TextLink href={route('login')}>halaman login</TextLink>
                </div>
            </form>
        </AuthLayout>
    );
}
