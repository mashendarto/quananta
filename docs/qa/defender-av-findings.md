# Temuan Peringatan Trojan (Microsoft Defender) selama Gate 4

Tanggal pemeriksaan: 2026-12-08
Mesin: macOS, Microsoft Defender for Endpoint 101.26102.0009, definisi 1.463.657.0
Cakupan: `mdatp health`, `mdatp threat list`, `mdatp threat get`, isi folder
quarantine, korelasi dengan riwayat perintah sesi, dan reproduksi terkontrol.

## Ringkasan

Peringatan **`Trojan:PHP/WebShell!MSR`** yang muncul berulang selama Gate 4
**bukan malware dan bukan akibat proses build/deploy**. Penyebabnya satu baris
fixture di test keamanan upload yang ditambahkan pada Gate 4:

`app/tests/Feature/Admin/MediaUploadTest.php:81`

```php
$script = UploadedFile::fake()->createWithContent('shell.png', '<?php system($_GET["c"]); ?>');
```

Laravel menulis isi fixture itu ke file sementara lewat `tmpfile()`
(`Illuminate\Http\Testing\FileFactory::createWithContent()`), lalu Defender
memindai file baru tersebut secara real-time dan mendeteksinya sebagai
webshell. Deteksinya **secara teknis benar** — isinya memang one-liner
webshell — tetapi konteksnya adalah test yang justru memastikan upload seperti
itu **ditolak**. File tidak pernah dieksekusi, hanya dibaca sebagai payload
upload, lalu dihapus otomatis saat file handle ditutup.

## Bukti forensik

| Item | Nilai |
|---|---|
| Total deteksi `Trojan:PHP/WebShell!MSR` | **26** |
| Ukuran file yang dideteksi | **28 byte** (semua identik) |
| SHA-256 (base64, dari record Defender) | `mHgNaFkpKzvKprWZUvM5b3MXRfMQXx6oVvKie3JX9o0=` |
| SHA-256 payload test | `98780d6859292b3bcaa6b59952f3396f731745f3105f1ea856f2a27b7257f68d` → **sama persis** |
| Jenis pemindaian | `real_time` (semua 26) |
| Lokasi file | seluruhnya `/private/var/folders/.../T/php*` (TMPDIR) |
| Nama file | `php` + 19 karakter acak — pola `tmpfile()` PHP 8.6 |
| Status | `infected`, sudah dikarantina |
| Sebaran | 2026-12-07 16:16–16:32 (8×), 2026-12-08 05:12–15:27 (18×) |

Sisa karantina di `/Library/Application Support/Microsoft/Defender/quarantine/`
ada 4 file berukuran 28 byte (salinan terenkode Defender). Tidak ada file
menetap di TMPDIR; `tmpfile()` membuat file yang otomatis dihapus saat ditutup.

### Korelasi waktu

Deteksi pertama (2026-12-07 16:16:24) bertepatan dengan sesi penulisan dan
eksekusi `MediaUploadTest` — commit `27cb48a` (`security: hardening and
headers`, 16:32:38) baru dibuat setelahnya. Setiap deteksi berikutnya berjarak
beberapa detik dari eksekusi Pest yang memuat test tersebut. Contoh output
perintah pada 16:16:25 di riwayat sesi:

```
PASS  Tests\Feature\Admin\MediaUploadTest
✓ an admin can upload an image to an allowlisted collection
✓ a php script renamed to .png is rejected
```

## Reproduksi terkontrol

| Langkah | Jumlah deteksi |
|---|---:|
| Sebelum menjalankan test | 25 |
| `pest tests/Feature/Admin/MediaUploadTest.php --filter "php script renamed"` | **26** |

Selisih tepat **+1** untuk satu eksekusi satu test. Ini mengonfirmasi hubungan
sebab-akibat, bukan kebetulan.

### Uji kontrol (apakah semua PHP di TMPDIR diflag?)

| File sementara | Ukuran | Hasil |
|---|---:|---|
| `<?php system($_GET["c"]); ?>` (payload test) | 28 B | **dideteksi** |
| `<?php echo "This is not an image"; ?>` (PHP jinak) | 37 B | tidak dideteksi |
| Teks biasa tanpa tag PHP | 32 B | tidak dideteksi |

Artinya: bukan "PHP apa pun di TMPDIR" yang diflag, melainkan pola webshell
spesifik dari fixture tersebut.

## Apakah ini berbahaya?

Tidak, untuk repo ini:

1. File hidup hanya di TMPDIR, dibuat oleh `tmpfile()`, dan dihapus otomatis
   saat handle ditutup (akhir proses PHPUnit).
2. Isinya tidak pernah di-`include`/`eval`; hanya dikirim sebagai body upload
   agar validator menolaknya. Assertion test justru mengharuskan upload gagal.
3. Tidak ada file hasil deteksi yang tersisa di disk proyek.
4. Tidak ada jalur eksekusi: tidak ada request HTTP nyata, tidak ada web server
   yang menyajikan file itu.

Yang perlu diperhatikan justru sebaliknya: peringatan ini **membuktikan
real-time protection bekerja** dan signature-nya mengenai pola webshell yang
benar.

## Peringatan lain yang mungkin terlihat

`Trojan:Script/Wacatac.C!ml` — **16 record, tidak terkait Gate 4**:

- Semua berasal dari pemindaian `on_demand`, bukan aktivitas build.
- Path: backup lama 2020 di OneDrive
  (`.../Web Mashendarto.com/backup-*.tar.gz`, file `mail/cur`, `mail/new`).
- 8 file unik, masing-masing tercatat dua kali (salinan OneDrive lokal + cache
  `.Dbfs`).
- Tidak ada kaitannya dengan `/Users/mashendarto/WebApp/Quananta`.

## Rekomendasi

1. **Ganti payload fixture dengan PHP jinak** (paling disarankan). Test tetap
   valid karena yang diuji adalah deteksi MIME berdasarkan isi file, bukan
   eksekusi kode:

   ```php
   $script = UploadedFile::fake()->createWithContent('shell.png', '<?php echo "This is not an image"; ?>');
   ```

   Sudah diuji: payload ini **tidak** memicu deteksi, sehingga noise hilang
   tanpa menurunkan cakupan keamanan.

2. **Jangan** menonaktifkan real-time protection atau mengecualikan seluruh
   TMPDIR. Exclusion akan melemahkan proteksi untuk semua proses, dan nilainya
   jauh lebih besar daripada manfaat menghilangkan 1 peringatan per test run.

3. Bersihkan 4 sisa karantina 28 byte lewat UI Defender bila ingin riwayatnya
   rapi (opsional, tidak berdampak).

## Status perbaikan (2026-12-08)

Rekomendasi nomor 1 sudah diterapkan di
`app/tests/Feature/Admin/MediaUploadTest.php`:

- Payload `<?php system($_GET["c"]); ?>` diganti
  `<?php echo "This is not an image"; ?>`.
- Nama test dan assertion tidak berubah; yang diuji tetap "isi file bukan
  gambar → upload ditolak".
- Verifikasi: `MediaUploadTest` **12 passed (43 assertions)** dan jumlah deteksi
  Defender tetap **26 → 26** setelah test dijalankan (sebelumnya +1 per run).


## Catatan operasional (bukan penyebab)

- `realTimeProtectionEnabled = true`, `realTimeProtectionSubsystem = endpoint_security_extension`.
- `behaviorMonitoring = disabled`, `networkProtectionStatus = stopped`,
  `tamperProtection = disabled` — mengikuti kebijakan/MDM, bukan efek repo.
- Definisi terakhir diperbarui ±12 jam sebelum pemeriksaan
  (`definitionsUpdatedMinutesAgo = 720`).

## Cara mengaudit ulang

```sh
mdatp threat list --output json | \
  python3 -c "import json,sys; d=json.load(sys.stdin); print(sum(1 for s in d['threats']['scans'] for t in s.get('threats',[]) if t['threat']['name']=='Trojan:PHP/WebShell!MSR'))"

./vendor/bin/pest tests/Feature/Admin/MediaUploadTest.php --filter "php script renamed"
# jalankan perintah pertama lagi dan bandingkan angkanya
```
