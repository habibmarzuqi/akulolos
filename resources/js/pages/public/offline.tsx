import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import PublicLayout from '@/layouts/public-layout';
import { Head, Link } from '@inertiajs/react';
import { WifiOff } from 'lucide-react';

export default function OfflinePage() {
    return (
        <PublicLayout>
            <Head title="Koneksi Terputus" />

            <section className="mx-auto flex max-w-xl items-center justify-center px-4 py-16 sm:px-6">
                <Card className="w-full text-center">
                    <CardHeader className="space-y-2">
                        <div className="bg-muted mx-auto flex h-12 w-12 items-center justify-center rounded-full">
                            <WifiOff className="text-muted-foreground h-6 w-6" />
                        </div>
                        <CardTitle>Anda Sedang Offline</CardTitle>
                        <CardDescription>
                            Koneksi internet tidak tersedia saat ini. Data privat dan sesi ujian tidak disimpan di cache publik demi keamanan akun
                            Anda.
                        </CardDescription>
                    </CardHeader>
                    <CardContent className="flex justify-center gap-3">
                        <Button type="button" onClick={() => window.location.reload()}>
                            Muat Ulang
                        </Button>
                        <Button asChild variant="outline">
                            <Link href="/">Beranda</Link>
                        </Button>
                    </CardContent>
                </Card>
            </section>
        </PublicLayout>
    );
}
