from pptx import Presentation
from pptx.util import Inches, Pt
from pptx.dml.color import RGBColor
from pptx.enum.shapes import MSO_SHAPE
from pptx.enum.text import PP_ALIGN
from pathlib import Path


def rgb(hex_color: str) -> RGBColor:
    hex_color = hex_color.strip('#')
    return RGBColor(int(hex_color[0:2], 16), int(hex_color[2:4], 16), int(hex_color[4:6], 16))


COLORS = {
    'bg': rgb('#081329'),
    'bg2': rgb('#0f1f3d'),
    'surface': rgb('#162646'),
    'surface2': rgb('#1c2d54'),
    'accent': rgb('#8f94ff'),
    'accent2': rgb('#adb3ff'),
    'mint': rgb('#72d3c9'),
    'warn': rgb('#f1c27f'),
    'text': rgb('#e8edff'),
    'muted': rgb('#b4bfdc'),
    'white': rgb('#ffffff'),
}

prs = Presentation()
prs.slide_width = Inches(13.333)
prs.slide_height = Inches(7.5)
blank_layout = prs.slide_layouts[6]


def add_background(slide):
    bg = slide.shapes.add_shape(MSO_SHAPE.RECTANGLE, 0, 0, prs.slide_width, prs.slide_height)
    bg.fill.solid()
    bg.fill.fore_color.rgb = COLORS['bg']
    bg.line.fill.background()

    glow1 = slide.shapes.add_shape(MSO_SHAPE.OVAL, Inches(-1.8), Inches(-1.5), Inches(5), Inches(4.2))
    glow1.fill.solid()
    glow1.fill.fore_color.rgb = COLORS['accent']
    glow1.fill.transparency = 0.82
    glow1.line.fill.background()

    glow2 = slide.shapes.add_shape(MSO_SHAPE.OVAL, Inches(9.8), Inches(-1.1), Inches(5.3), Inches(4.1))
    glow2.fill.solid()
    glow2.fill.fore_color.rgb = COLORS['accent2']
    glow2.fill.transparency = 0.86
    glow2.line.fill.background()


def add_top_brand(slide, text='NozataSleep'):
    box = slide.shapes.add_textbox(Inches(0.5), Inches(0.24), Inches(3.5), Inches(0.4))
    tf = box.text_frame
    tf.clear()
    p = tf.paragraphs[0]
    p.text = text
    p.font.name = 'Segoe UI Semibold'
    p.font.size = Pt(13)
    p.font.color.rgb = COLORS['muted']


def add_title(slide, title, subtitle=None):
    t = slide.shapes.add_textbox(Inches(0.75), Inches(0.9), Inches(11.8), Inches(1.2))
    tf = t.text_frame
    tf.clear()
    p = tf.paragraphs[0]
    p.text = title
    p.font.name = 'Segoe UI Semibold'
    p.font.size = Pt(40)
    p.font.color.rgb = COLORS['text']
    if subtitle:
        s = slide.shapes.add_textbox(Inches(0.78), Inches(2.0), Inches(11.5), Inches(0.8))
        stf = s.text_frame
        stf.clear()
        sp = stf.paragraphs[0]
        sp.text = subtitle
        sp.font.name = 'Segoe UI'
        sp.font.size = Pt(18)
        sp.font.color.rgb = COLORS['muted']


def add_footer(slide, text):
    b = slide.shapes.add_textbox(Inches(0.7), Inches(7.03), Inches(12), Inches(0.3))
    tf = b.text_frame
    tf.clear()
    p = tf.paragraphs[0]
    p.text = text
    p.font.name = 'Segoe UI'
    p.font.size = Pt(10)
    p.font.color.rgb = COLORS['muted']


def add_card(slide, left, top, width, height, title, bullets=None, accent=False):
    card = slide.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(left), Inches(top), Inches(width), Inches(height))
    card.fill.solid()
    card.fill.fore_color.rgb = COLORS['surface2' if accent else 'surface']
    card.fill.transparency = 0.06 if accent else 0.12
    card.line.color.rgb = COLORS['accent2' if accent else 'surface2']
    card.line.width = Pt(1)

    title_box = slide.shapes.add_textbox(Inches(left + 0.28), Inches(top + 0.2), Inches(width - 0.5), Inches(0.4))
    tf = title_box.text_frame
    tf.clear()
    p = tf.paragraphs[0]
    p.text = title
    p.font.name = 'Segoe UI Semibold'
    p.font.size = Pt(18)
    p.font.color.rgb = COLORS['text']

    if bullets:
        body = slide.shapes.add_textbox(Inches(left + 0.33), Inches(top + 0.72), Inches(width - 0.65), Inches(height - 0.95))
        btf = body.text_frame
        btf.clear()
        for i, item in enumerate(bullets):
            if i == 0:
                bp = btf.paragraphs[0]
            else:
                bp = btf.add_paragraph()
            bp.text = item
            bp.level = 0
            bp.font.name = 'Segoe UI'
            bp.font.size = Pt(14)
            bp.font.color.rgb = COLORS['muted']


def add_metric(slide, left, top, title, value, color='accent'):
    card = slide.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(left), Inches(top), Inches(2.95), Inches(1.45))
    card.fill.solid()
    card.fill.fore_color.rgb = COLORS['surface']
    card.line.color.rgb = COLORS[color]
    card.line.width = Pt(1.3)

    t = slide.shapes.add_textbox(Inches(left + 0.2), Inches(top + 0.17), Inches(2.6), Inches(0.35))
    tf = t.text_frame
    tf.clear()
    p = tf.paragraphs[0]
    p.text = title
    p.font.name = 'Segoe UI'
    p.font.size = Pt(12)
    p.font.color.rgb = COLORS['muted']

    v = slide.shapes.add_textbox(Inches(left + 0.2), Inches(top + 0.52), Inches(2.6), Inches(0.65))
    vtf = v.text_frame
    vtf.clear()
    vp = vtf.paragraphs[0]
    vp.text = value
    vp.font.name = 'Segoe UI Semibold'
    vp.font.size = Pt(23)
    vp.font.color.rgb = COLORS['text']


def add_steps(slide, left, top, steps):
    box_w = 2.35
    for i, step in enumerate(steps):
        x = left + i * (box_w + 0.28)
        card = slide.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(x), Inches(top), Inches(box_w), Inches(1.7))
        card.fill.solid()
        card.fill.fore_color.rgb = COLORS['surface']
        card.line.color.rgb = COLORS['accent2']
        card.line.width = Pt(1)

        num = slide.shapes.add_shape(MSO_SHAPE.OVAL, Inches(x + 0.14), Inches(top + 0.13), Inches(0.38), Inches(0.38))
        num.fill.solid()
        num.fill.fore_color.rgb = COLORS['accent']
        num.line.fill.background()
        nt = slide.shapes.add_textbox(Inches(x + 0.255), Inches(top + 0.18), Inches(0.15), Inches(0.2))
        ntf = nt.text_frame
        ntf.clear()
        np = ntf.paragraphs[0]
        np.text = str(i + 1)
        np.font.name = 'Segoe UI Semibold'
        np.font.size = Pt(10)
        np.font.color.rgb = COLORS['white']

        st = slide.shapes.add_textbox(Inches(x + 0.15), Inches(top + 0.62), Inches(box_w - 0.3), Inches(0.95))
        stf = st.text_frame
        stf.clear()
        sp = stf.paragraphs[0]
        sp.text = step
        sp.font.name = 'Segoe UI'
        sp.font.size = Pt(12.5)
        sp.font.color.rgb = COLORS['muted']


def add_relation(slide, y, left_text, right_text):
    l = slide.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(0.9), Inches(y), Inches(3.95), Inches(0.64))
    l.fill.solid(); l.fill.fore_color.rgb = COLORS['surface']; l.line.color.rgb = COLORS['surface2']
    lt = slide.shapes.add_textbox(Inches(1.1), Inches(y + 0.17), Inches(3.5), Inches(0.3))
    ltf = lt.text_frame; ltf.clear(); lp = ltf.paragraphs[0]; lp.text = left_text; lp.font.name='Segoe UI'; lp.font.size=Pt(12); lp.font.color.rgb=COLORS['text']

    arrow = slide.shapes.add_textbox(Inches(4.95), Inches(y + 0.18), Inches(0.9), Inches(0.3))
    atf = arrow.text_frame; atf.clear(); ap = atf.paragraphs[0]; ap.text = '→'; ap.alignment = PP_ALIGN.CENTER; ap.font.name='Segoe UI Semibold'; ap.font.size=Pt(18); ap.font.color.rgb=COLORS['accent2']

    r = slide.shapes.add_shape(MSO_SHAPE.ROUNDED_RECTANGLE, Inches(5.9), Inches(y), Inches(6.5), Inches(0.64))
    r.fill.solid(); r.fill.fore_color.rgb = COLORS['surface']; r.line.color.rgb = COLORS['surface2']
    rt = slide.shapes.add_textbox(Inches(6.1), Inches(y + 0.17), Inches(6.2), Inches(0.3))
    rtf = rt.text_frame; rtf.clear(); rp = rtf.paragraphs[0]; rp.text = right_text; rp.font.name='Segoe UI'; rp.font.size=Pt(12); rp.font.color.rgb=COLORS['text']


# Slide 1 - Cover
slide = prs.slides.add_slide(blank_layout)
add_background(slide)
add_top_brand(slide)
add_title(slide, 'NozataSleep', 'Personal Sleep Companion Digital | Product Deck 2026')
add_card(
    slide, 0.78, 2.55, 7.1, 2.3,
    'Visi Produk',
    [
        'Membantu pengguna membangun kebiasaan tidur sehat tanpa kesan menghakimi.',
        'Menggabungkan emotional design + sleep analytics + soundscape immersion.',
    ],
    accent=True,
)
add_card(
    slide, 8.1, 2.55, 4.4, 2.3,
    'Tagline',
    [
        'Teman malam yang tenang.',
        'Tidak berisik, tidak rumit, tapi actionable.',
    ],
)
add_footer(slide, 'Deck ini dibuat otomatis dari implementasi web app NozataSleep (Laravel 12).')

# Slide 2 - Agenda
slide = prs.slides.add_slide(blank_layout)
add_background(slide)
add_top_brand(slide)
add_title(slide, 'Agenda Presentasi', 'Ringkasan topik utama')
add_card(slide, 0.8, 2.0, 5.9, 4.8, 'Produk & Value', [
    'Problem sleep hygiene & opportunity.',
    'User flow dan pengalaman utama.',
    'Fitur key differentiator (soundscape + alarm + coach).',
])
add_card(slide, 6.8, 2.0, 5.8, 4.8, 'Teknis & Operasional', [
    'Arsitektur modular berbasis Laravel.',
    'Model data, security, role-based control.',
    'Roadmap scale-up: wearable, ML, subscription.',
], accent=True)

# Slide 3 - Problem & Opportunity
slide = prs.slides.add_slide(blank_layout)
add_background(slide)
add_top_brand(slide)
add_title(slide, 'Masalah yang Diselesaikan', 'Tracking tidur sering terlalu "medis" dan tidak membangun kebiasaan.')
add_metric(slide, 0.9, 2.2, 'Pain Point', 'Data banyak\ninsight minim', 'warn')
add_metric(slide, 4.1, 2.2, 'Gap UX', 'Aplikasi terlalu\nkaku', 'accent')
add_metric(slide, 7.3, 2.2, 'Opportunity', 'Companion\nberbasis habit', 'mint')
add_metric(slide, 10.5, 2.2, 'Nozata Angle', 'Calm +\nActionable', 'accent2')
add_card(slide, 0.9, 4.1, 11.6, 2.2, 'Strategi Solusi', [
    'Experience-first: mood, sound, transisi halus, dan bahasa suportif.',
    'Data-driven: sleep score, sleep debt, trend mingguan, evaluasi kebiasaan.',
])

# Slide 4 - Product Overview
slide = prs.slides.add_slide(blank_layout)
add_background(slide)
add_top_brand(slide)
add_title(slide, 'Gambaran Produk', 'Satu platform, dua role: User & Admin')
add_card(slide, 0.8, 2.05, 5.8, 4.95, 'User Experience', [
    'Start/stop sleep session + input manual.',
    'Dashboard circular score + insight harian.',
    'Soundscape global & personal preset.',
    'Alarm presisi waktu + snooze control.',
    'Sleep coach + badge streak konsistensi.',
], accent=True)
add_card(slide, 6.75, 2.05, 5.8, 4.95, 'Admin Experience', [
    'Dashboard agregat: users, score, durasi global.',
    'User management: role, active status, reset password.',
    'Global sound management + statistik penggunaan.',
    'Audit log dan backup/restore database.',
])

# Slide 5 - User Journey
slide = prs.slides.add_slide(blank_layout)
add_background(slide)
add_top_brand(slide)
add_title(slide, 'User Journey Inti', 'Didesain agar ritme malam hingga pagi terasa mulus')
add_steps(slide, 0.72, 2.2, [
    'Atur target\n& preferensi',
    'Start Sleep\n(fade + sound)',
    'Sesi aktif\nminim gangguan',
    'Wake + rating\nsubjektif',
    'Lihat score\ndan insight',
])
add_card(slide, 0.8, 4.45, 11.7, 2.1, 'Output ke pengguna', [
    'Sleep Score 0-100, kategori kualitas, debt 7 sesi, trend 7 hari, dan rekomendasi harian.',
])

# Slide 6 - Sleep Analytics
slide = prs.slides.add_slide(blank_layout)
add_background(slide)
add_top_brand(slide)
add_title(slide, 'Mesin Analitik Tidur', 'Scoring menggabungkan objektif + subjektif')
add_card(slide, 0.85, 2.0, 5.7, 4.7, 'Komponen Sleep Score', [
    'Durasi vs target (max 35).',
    'Konsistensi jam tidur (max 20).',
    'Gangguan tidur (max 15).',
    'Rating subjektif bangun (max 20).',
    'Streak konsistensi (max 10).',
    'Kategori: Excellent / Good / Fair / Poor / Critical.',
], accent=True)
add_card(slide, 6.75, 2.0, 5.7, 4.7, 'Sleep Debt (rolling)', [
    'Debt = Σ max(0, target - durasi) dari 7 sesi terakhir.',
    'Memberi gambaran defisit kumulatif, bukan hanya satu malam.',
    'Dipakai untuk insight tren dan prioritas recovery sleep.',
    'Insight tambahan: perbandingan % terhadap minggu sebelumnya.',
])

# Slide 7 - Soundscape + Alarm
slide = prs.slides.add_slide(blank_layout)
add_background(slide)
add_top_brand(slide)
add_title(slide, 'Soundscape Engine + Alarm Tepat Waktu', 'Immersive audio dari malam sampai bangun')
add_card(slide, 0.8, 2.1, 5.8, 4.8, 'Soundscape', [
    'Global sound: Nature, Urban, White Noise, Fantasy, Focus.',
    'Personal preset multi-layer dengan volume per layer.',
    'Preview dengan timer + fade in/out.',
    'Local cache via service worker untuk efisiensi bandwidth.',
], accent=True)
add_card(slide, 6.75, 2.1, 5.8, 4.8, 'Alarm', [
    'Trigger alarm by local scheduler (per detik, timezone aware).',
    'Bunyi tepat di wake_time + opsi smart window.',
    'Audio alarm menggunakan stream soundscape + fade-in 3 detik.',
    'Snooze 5 menit sampai batas max_snooze.',
])

# Slide 8 - Admin & Governance
slide = prs.slides.add_slide(blank_layout)
add_background(slide)
add_top_brand(slide)
add_title(slide, 'Admin, Operasional, dan Governance', 'Tetap agregat, tidak melanggar privasi sensitif')
add_card(slide, 0.8, 2.0, 3.75, 4.9, 'Global Monitoring', [
    'Total user',
    'Daily active user',
    'Avg durasi global',
    'Avg score global',
    'Popular sound',
])
add_card(slide, 4.75, 2.0, 3.75, 4.9, 'Kontrol Operasional', [
    'Aktif/nonaktif akun',
    'Ubah role user/admin',
    'Reset password',
    'Kelola kategori sound',
])
add_card(slide, 8.7, 2.0, 3.75, 4.9, 'Audit & Data Safety', [
    'Admin activity logs',
    'Backup DB',
    'Restore DB',
    'Upload limit audio',
], accent=True)

# Slide 9 - Architecture
slide = prs.slides.add_slide(blank_layout)
add_background(slide)
add_top_brand(slide)
add_title(slide, 'Arsitektur Teknis', 'Modular, scalable, dan siap pengembangan lanjut')
add_relation(slide, 2.05, 'Frontend (Blade + JS + Vite)', 'Experience layer: dashboard, soundscape, alarm, coach')
add_relation(slide, 2.9, 'HTTP Layer (Routes + Form Requests)', 'Validasi ketat + middleware role/active user')
add_relation(slide, 3.75, 'Controllers (User/Admin)', 'Orkestrasi use-case per domain')
add_relation(slide, 4.6, 'Services (Score, Debt, Badge, Audit, Backup)', 'Business rules terpusat, reusable, testable')
add_relation(slide, 5.45, 'Eloquent Models + Migrations', 'Relasi data konsisten, FK jelas, siap scaling')
add_footer(slide, 'Core stack: Laravel 12, MySQL/SQLite, Queue, Vite, Service Worker cache.')

# Slide 10 - Database Blueprint
slide = prs.slides.add_slide(blank_layout)
add_background(slide)
add_top_brand(slide)
add_title(slide, 'Blueprint Database', 'Pemisahan data global vs personal terjaga')
add_card(slide, 0.8, 2.0, 3.7, 2.2, 'Identity', [
    'users',
    'sessions',
    'password_reset_tokens',
])
add_card(slide, 4.8, 2.0, 3.7, 2.2, 'Sleep Core', [
    'sleep_sessions',
    'sleep_scores',
    'user_badges',
], accent=True)
add_card(slide, 8.8, 2.0, 3.7, 2.2, 'Sound Engine', [
    'global_sounds',
    'user_sound_presets',
    'preset_details',
])
add_card(slide, 0.8, 4.45, 3.7, 2.2, 'Alarm & Reminder', [
    'alarms',
    'notifications',
])
add_card(slide, 4.8, 4.45, 3.7, 2.2, 'Admin Ops', [
    'admin_logs',
    'backup snapshots',
])
add_card(slide, 8.8, 4.45, 3.7, 2.2, 'Preference Layer', [
    'user_global_sound_favorites',
    'user_uploaded_sounds (opsional)',
])

# Slide 11 - Security & Reliability
slide = prs.slides.add_slide(blank_layout)
add_background(slide)
add_top_brand(slide)
add_title(slide, 'Security, Reliability, Compliance', 'Dirancang untuk real project skala startup')
add_card(slide, 0.85, 2.0, 5.7, 4.8, 'Security Controls', [
    'Password hash bawaan Laravel.',
    'Role-based access control (user/admin).',
    'Input validation via FormRequest.',
    'Admin action tercatat di audit log.',
    'Akun dapat dinonaktifkan oleh admin.',
], accent=True)
add_card(slide, 6.75, 2.0, 5.7, 4.8, 'Reliability Controls', [
    'Queue ready untuk reminder/event asynchronous.',
    'Backup & restore database bawaan admin panel.',
    'Caching audio lokal mengurangi request berulang.',
    'Test suite basic + lint/build checks.',
])

# Slide 12 - Roadmap
slide = prs.slides.add_slide(blank_layout)
add_background(slide)
add_top_brand(slide)
add_title(slide, 'Roadmap Pengembangan', 'Prioritas 2-3 kuartal berikutnya')
add_steps(slide, 0.7, 2.15, [
    'Q1\nWearable\nintegration',
    'Q2\nML quality\nprediction',
    'Q3\nUser\nsegmentation',
    'Q4\nPremium\nsubscription',
    'Q5\nB2B wellness\npartnership',
])
add_card(slide, 0.8, 4.45, 11.7, 2.1, 'Business Impact yang Ditargetkan', [
    'Retensi pengguna lebih tinggi lewat habit loop, peningkatan kualitas tidur mingguan, dan monetisasi premium berbasis value nyata.',
], accent=True)

# Slide 13 - Closing
slide = prs.slides.add_slide(blank_layout)
add_background(slide)
add_top_brand(slide)
add_title(slide, 'NozataSleep', 'A calm night companion with strong technical foundation.')
add_card(slide, 1.0, 2.4, 11.3, 2.5, 'Key Takeaway', [
    'Experience design yang lembut + analytics yang tegas = produk yang dipakai berulang.',
    'Arsitektur modular sudah siap untuk scale ke wearable, ML, dan monetisasi.',
])
add_footer(slide, 'Terima kasih. Siap lanjut ke live demo / Q&A.')

out_dir = Path('docs')
out_dir.mkdir(parents=True, exist_ok=True)
out_path = out_dir / 'NozataSleep_Product_Deck.pptx'
prs.save(out_path)
print(f'Generated: {out_path}')
