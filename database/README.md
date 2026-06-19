# Database Game Wulangreh

Seeder data awal hanya bisa dijalankan dari CLI:

```bash
php index.php game_seed run
```

Seeder memakai Query Builder CodeIgniter, mengisi story `S001` sampai `S018`
sesuai flow di `docs/STORY_FLOW.md`, lalu mengganti pilihan untuk story yang
ikut di-seed.

Catatan indikator:
Skema database masih memakai nama kolom awal agar struktur aplikasi tetap
sederhana dan kompatibel.

- `skor_tanggungjawab` dibaca sebagai skor Santun.
- `skor_kejujuran` dibaca sebagai skor Jujur informasi.
- `skor_kepemimpinan` dibaca sebagai skor Kendali diri.
