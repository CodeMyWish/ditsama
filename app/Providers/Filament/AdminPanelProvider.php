<?php

namespace App\Providers\Filament; // Namespace untuk class provider panel Filament

use App\Filament\Pages\Auth\CustomLogyn; // Memanggil halaman login custom yang dibuat sendiri
use BezhanSalleh\FilamentShield\FilamentShieldPlugin; // Memanggil plugin FilamentShield untuk role dan permission
use Filament\Http\Middleware\Authenticate; // Middleware untuk memastikan user sudah login
use Filament\Http\Middleware\AuthenticateSession; // Middleware untuk menjaga session login tetap valid
use Filament\Http\Middleware\DisableBladeIconComponents; // Middleware untuk menonaktifkan komponen icon Blade tertentu
use Filament\Http\Middleware\DispatchServingFilamentEvent; // Middleware untuk menjalankan event saat Filament dibuka
use Filament\Panel; // Class utama untuk konfigurasi panel Filament
use Filament\PanelProvider; // Class dasar untuk membuat provider panel Filament
use Filament\Support\Colors\Color; // Class untuk menentukan warna tema panel

use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse; // Middleware untuk menambahkan cookie ke response
use Illuminate\Cookie\Middleware\EncryptCookies; // Middleware untuk mengenkripsi cookie
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken; // Middleware untuk keamanan CSRF
use Illuminate\Routing\Middleware\SubstituteBindings; // Middleware untuk mengikat route ke model
use Illuminate\Session\Middleware\StartSession; // Middleware untuk memulai session
use Illuminate\View\Middleware\ShareErrorsFromSession; // Middleware untuk membagikan error session ke view

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default() // Menandakan panel ini sebagai panel utama
            ->id('admin') // Memberi ID panel dengan nama "admin"
            ->path('admin') // Menentukan URL panel admin, yaitu /admin
            ->login(CustomLogyn::class) // Menggunakan halaman login custom bernama CustomLogyn
            //->registration() // Jika diaktifkan, akan menampilkan halaman registrasi
            ->databaseNotifications() // Mengaktifkan notifikasi yang disimpan di database
            ->brandLogo('/image/ditsama_logo.png') // Menentukan logo utama panel
            // ->darkModeBrandLogo('/image/ditsama_logo.png') // Logo khusus untuk mode gelap, masih dinonaktifkan
            ->brandLogoHeight('50px') // Mengatur tinggi logo menjadi 50px
            // ->sidebarCollapsibleOnDesktop() // Jika diaktifkan, sidebar bisa dilipat di desktop
            ->colors([
                'primary' => Color::Blue, // Mengatur warna utama panel menjadi biru
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources') // Mendeteksi resource otomatis dari folder Resources
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages') // Mendeteksi page custom otomatis dari folder Pages
            ->discoverClusters(in: app_path('Filament/Clusters'), for: 'App\\Filament\\Clusters') // Mendeteksi cluster otomatis dari folder Clusters
            ->pages([
                // Daftar halaman manual bisa ditaruh di sini
            ])
            ->widgets([
                \App\Filament\Widgets\SiaranHariIniWidget::class, // Widget yang ditampilkan di dashboard panel
                // \App\Filament\Widgets\FakultasChart::class, // Widget lain, tetapi masih dikomentari
            ])
            ->theme(asset('css/filament/admin/theme.css')) // Menghubungkan file CSS tema khusus panel
            ->middleware([
                EncryptCookies::class, // Mengenkripsi cookie
                AddQueuedCookiesToResponse::class, // Menambahkan cookie ke response
                StartSession::class, // Memulai session pengguna
                AuthenticateSession::class, // Menjaga session login tetap aktif
                ShareErrorsFromSession::class, // Membagikan pesan error dari session ke tampilan
                VerifyCsrfToken::class, // Melindungi aplikasi dari serangan CSRF
                SubstituteBindings::class, // Menghubungkan parameter route dengan model
                DisableBladeIconComponents::class, // Menonaktifkan komponen icon Blade tertentu
                DispatchServingFilamentEvent::class, // Menjalankan event saat panel Filament dibuka
            ])
            ->authMiddleware([
                Authenticate::class, // Memastikan hanya user yang sudah login yang bisa mengakses panel
            ])
            ->plugins([
                FilamentShieldPlugin::make() // Menambahkan plugin FilamentShield untuk role dan permission
            ]);
    }
}
