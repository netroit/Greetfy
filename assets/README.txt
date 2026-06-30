STRUKTUR ASSETS GREETFY
=======================

assets/
├── img/
│   └── logo-dummy.svg   ← Ganti dengan logo.png milikmu
│                          Update src di builder.html baris ~45
│
└── gif/                 ← Taruh GIF milikmu di sini
    Nama file harus persis:
    - birthday-cover.gif     (muncul di step pertama kartu ulang tahun)
    - birthday-final.gif     (muncul di pertanyaan akhir ulang tahun)
    - birthday-success.gif   (muncul setelah user klik YES)
    - valentine-cover.gif    (step pertama kartu valentine)
    - valentine-final.gif    (pertanyaan akhir valentine)
    - valentine-success.gif  (setelah klik YES)
    - graduation-cover.gif   (step pertama kartu wisuda)
    - graduation-final.gif   (pertanyaan akhir wisuda)
    - graduation-success.gif (setelah klik YES)

    Kalau file GIF tidak ada → otomatis fallback ke animasi emoji SVG.
