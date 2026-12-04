# TDD Evidence Report - Admin Authentication & Authorization

**Tanggal:** Fri, 04 Dec 2026  
**Commit:** `1898799` - `feat: admin authentication and authorization`  
**Test Runner:** Pest 5.3 + PHPUnit 13  
**Status:** GREEN ✅ (10/10 passed)

## Ringkasan

Implementasi sistem autentikasi dan otorisasi admin lengkap dengan middleware session timeout, role-based access control, dan proteksi against brute force attacks.

## User Journeys & Acceptance Criteria

| # | Journey | Kriteria |
|---|---------|----------|
| 1 | Login page dapat diakses oleh guest | ✅ 200 OK |
| 2 | Guest diarahkan ke login jika akses dashboard | ✅ Redirect |
| 3 | User dapat login dengan kredensial valid | ✅ Redirect ke dashboard, terautentikasi |
| 4 | User tidak dapat login dengan password salah | ✅ Guest, error pada field email |
| 5 | User dapat logout | ✅ Redirect ke login, guest |
| 6 | User tanpa role tidak dapat akses admin | ✅ 403 Forbidden |
| 7 | Admin role dapat akses dashboard | ✅ 200 OK |
| 8 | Editor role dapat akses dashboard | ✅ 200 OK |
| 9 | Session timeout setelah idle lifetime | ✅ Redirect ke login, guest |
| 10 | Login throttled setelah 5 percobaan gagal | ✅ 429 Too Many Requests |

## Task Report

### Route Logout - Pindah ke Middleware Auth Saja
**File:** `app/routes/web.php`

**Perubahan:**
- `logout` dipindah dari group `['auth', 'admin']` ke route terpisah dengan middleware `auth` saja
- Alasan: User tanpa role tetap harus bisa logout (keamanan dasar)

**Evidence:** Test `user can log out` passed (0.03s)

### EnsureSessionNotExpired Middleware
**File Baru:** `app/app/Http/Middleware/EnsureSessionNotExpired.php`

**Implementasi:**
- Cek `_last_activity` di session setiap request terautentikasi
- Jika `time() - _last_activity > session.lifetime * 60`, logout + invalidasi session
- Set `_last_activity` ke `time()` pada request berikutnya

**Evidence:** Test `session times out after configured idle lifetime` passed (0.03s)

### Bootstrap App - Refaktor Kebersihan
**File:** `app/bootstrap/app.php`

**Perubahan:**
- Hilangkan duplikasi `withRouting`/`withMiddleware` yang rusak
- Tambahkan `redirectGuestsTo(fn () => route('admin.login'))`
- Tambahkan `redirectUsersTo(fn () => route('admin.dashboard'))`
- Tambahkan `EnsureSessionNotExpired` middleware ke web middleware group

**Evidence:** Semua redirect tests passed

### Throttle Login - Kontrak Test Diperbaiki
**File:** `app/tests/Feature/Admin/AuthTest.php`

**Masalah Ditemukan:**
- Test lama menggunakan `assertSessionHasErrors('email')` untuk attempt ke-6
- Laravel standar mengembalikan 429 (Too Many Requests) untuk throttle break

**Perbaikan:**
- Ganti ke `assertTooManyRequests()` sesuai perilaku Laravel yang benar
- Periode throttle: 5 attempts per menit (`throttle:5,1`)

**Evidence:** Test `login is throttled after repeated failed attempts` passed (1.06s)

### Session Timeout Test - Menggunakan withSession
**File:** `app/tests/Feature/Admin/AuthTest.php`

**Masalah Ditemukan:**
- `travel(121)->minutes()` tidak mengubah timestamp session yang disimpan
- `actingAs()` tidak menyimpan `_last_activity` secara otomatis

**Perbaikan:**
- Pakai `withSession(['_last_activity' => time() - 121 * 60])` untuk simulasi session expired

**Evidence:** Test `session times out after configured idle lifetime` passed (0.03s)

## Test Specification

| # | What is guaranteed | Test Method | Type | Result | Evidence |
|---|--------------------|-------------|------|--------|----------|
| 1 | Login page accessible | `$this->get(route('admin.login'))` | unit | PASS | `AuthTest.php:14-18` |
| 2 | Guest redirected to login | `assertRedirect(route('admin.login'))` | integration | PASS | `AuthTest.php:20-24` |
| 3 | Login succeeds with valid credentials | `assertRedirect`, `assertAuthenticatedAs()` | integration | PASS | `AuthTest.php:26-36` |
| 4 | Login fails with invalid password | `assertGuest`, `assertSessionHasErrors()` | integration | PASS | `AuthTest.php:38-48` |
| 5 | User can logout | `assertRedirect`, `assertGuest()` | integration | PASS | `AuthTest.php:50-57` |
| 6 | Non-admin user forbidden from admin | `assertForbidden()` | integration | PASS | `AuthTest.php:59-65` |
| 7 | Admin role can access dashboard | `assertOk()` | integration | PASS | `AuthTest.php:67-73` |
| 8 | Editor role can access dashboard | `assertOk()` | integration | PASS | `AuthTest.php:75-81` |
| 9 | Idle session expires after lifetime | `assertRedirect`, `assertGuest()` | integration | PASS | `AuthTest.php:83-96` |
| 10 | Login throttled after 5 failures | `assertTooManyRequests()` | integration | PASS | `AuthTest.php:98-117` |

## Coverage & Known Gaps

Coverage tidak diukur karena tidak dijalankan `--coverage` flag. Test fokus pada integrasi (Feature tests). Semua test unit auth dasar sudah ada di fase sebelumnya.

Gap yang tidak diuji:
- Session baru tidak perlu `_last_activity` check (dijalankan oleh middleware jika ada)
- Logout tidak memerlukan middleware admin (sudah didukung oleh route terpisah)

## Merge Evidence

**Checkpoint commits:**
- RED: Test session timeout gagal sebelum middleware ada
- GREEN: Semua 10 test pass setelah implementasi middleware
- Implementation: `EnsureSessionNotExpired` middleware, refaktor bootstrap

**Status:** SIAP untuk code review

---

*Diciptakan secara otomatis oleh tdd-workflow skill*