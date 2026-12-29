<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\User;
use App\Support\SizanSifreler;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class YoneticiSifresi extends Command
{
    protected $signature = 'admin:sifre {eposta? : Şifresi değişecek hesabın e-posta adresi}';

    protected $description = 'Yönetim hesabına yeni şifre verir ve o hesabın açık oturumlarını kapatır';

    public function handle(): int
    {
        $hesaplar = $this->yonetimHesaplari();
        if ($hesaplar->isEmpty()) {
            $this->error('Yönetim yetkisi olan hesap bulunamadı.');

            return self::FAILURE;
        }

        $this->table(['E-posta', 'Ad', 'Yetki', 'Oluşturulma'], $hesaplar->map(fn (User $u): array => [
            $u->email, $u->name, $u->role?->label(), $u->created_at?->format('d.m.Y'),
        ]));
        $this->line('Tanımadığınız bir hesap varsa yönetim panelinden silin.');

        $eposta = $this->argument('eposta')
            ?? $this->choice('Hangi hesabın şifresi değişsin?', $hesaplar->pluck('email')->all());
        $hesap = $hesaplar->firstWhere('email', $eposta);
        if (! $hesap) {
            $this->error("{$eposta} yönetim hesapları arasında yok.");

            return self::FAILURE;
        }

        $sifre = (string) $this->secret('Yeni şifre (en az 12 karakter, yazarken görünmez)');
        if (mb_strlen($sifre) < 12 || SizanSifreler::iceriyor($sifre)) {
            $this->error('Şifre en az 12 karakter olmalı ve daha önce sızmış bir şifre olmamalı.');

            return self::FAILURE;
        }
        if ($sifre !== (string) $this->secret('Yeni şifre (tekrar)')) {
            $this->error('İki şifre aynı değil, değişiklik yapılmadı.');

            return self::FAILURE;
        }

        $hesap->forceFill(['password' => $sifre, 'remember_token' => Str::random(60)])->save();
        $this->oturumlariKapat($hesap);
        $this->info("{$hesap->email} hesabının şifresi değişti, açık oturumları kapatıldı.");

        return self::SUCCESS;
    }

    /** @return Collection<int, User> */
    private function yonetimHesaplari(): Collection
    {
        return User::query()->whereIn('role', [UserRole::Admin, UserRole::Craftsman])->orderBy('id')->get();
    }

    private function oturumlariKapat(User $hesap): void
    {
        if (config('session.driver') === 'database') {
            DB::table(config('session.table'))->where('user_id', $hesap->id)->delete();
        } elseif (config('session.driver') === 'file') {
            // Dosya oturumlarında kime ait olduğu bilinmez; hepsi kapatılır.
            File::delete(File::files(config('session.files')));
        }
    }
}
