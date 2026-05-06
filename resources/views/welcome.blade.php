<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>NozataSleep - Landing</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="public-shell page-transition">
        <header class="landing-nav">
            <div>
                <p class="brand">NozataSleep</p>
                <p class="subtitle">Personal sleep companion</p>
            </div>
            <div class="landing-actions">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="button secondary">Masuk Admin</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="button secondary">Masuk Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="button ghost">Login</a>
                    <a href="{{ route('register') }}" class="button primary">Mulai Sekarang</a>
                @endauth
            </div>
        </header>

        <main>
            <section class="landing-hero">
                <div class="landing-hero-copy">
                    <span class="landing-pill">Calm. Warm. Immersive.</span>
                    <h1>NozataSleep membantu kamu tidur lebih konsisten tanpa rasa terhakimi.</h1>
                    <p>
                        Pantau sesi tidur, dengarkan soundscape favorit, dapatkan insight personal, dan bangun dengan alarm
                        yang tenang namun tepat waktu.
                    </p>
                    <div class="landing-actions">
                        <a href="{{ route('login') }}" class="button secondary">Lihat Demo Login</a>
                        <a href="{{ route('register') }}" class="button primary">Coba Gratis</a>
                    </div>
                </div>
                <div class="landing-hero-card">
                    <h2>Yang Bisa Kamu Dapatkan</h2>
                    <ul>
                        <li>Sleep Score 0-100 + insight harian</li>
                        <li>Sleep debt rolling 7 sesi</li>
                        <li>Tren kualitas tidur 7 hari</li>
                        <li>Global & Personal Soundscape</li>
                        <li>Alarm tepat waktu dengan snooze control</li>
                    </ul>
                </div>
            </section>

            <section class="landing-section">
                <h2>Fitur Utama</h2>
                <div class="landing-grid">
                    <article class="landing-card">
                        <h3>Sleep Tracking</h3>
                        <p>Start/stop sesi manual atau input manual dengan mood, gangguan, dan catatan.</p>
                    </article>
                    <article class="landing-card">
                        <h3>Soundscape Engine</h3>
                        <p>Gabungkan beberapa layer audio, atur volume, fade in/out, dan preset default.</p>
                    </article>
                    <article class="landing-card">
                        <h3>Sleep Coach</h3>
                        <p>Target harian, evaluasi mingguan, streak, dan badge konsistensi untuk habit building.</p>
                    </article>
                    <article class="landing-card">
                        <h3>Admin Control</h3>
                        <p>Monitoring agregat, manajemen user, manajemen sound, audit log, backup dan restore.</p>
                    </article>
                </div>
            </section>

            <section class="landing-section">
                <h2>Kenapa NozataSleep Berbeda</h2>
                <div class="landing-grid two-col">
                    <article class="landing-card">
                        <h3>Experience-first</h3>
                        <p>
                            Desain malam yang lembut, transisi fade halus, dan bahasa pendamping membuat pengguna betah
                            kembali setiap malam.
                        </p>
                    </article>
                    <article class="landing-card">
                        <h3>Data-driven</h3>
                        <p>
                            Analitik score, konsistensi, debt, dan perbandingan minggu sebelumnya membantu keputusan yang
                            jelas dan actionable.
                        </p>
                    </article>
                </div>
            </section>
        </main>

        <footer class="landing-footer">
            <p>NozataSleep © {{ now()->year }}. Built for calm nights and stronger mornings.</p>
        </footer>
    </div>
</body>
</html>
