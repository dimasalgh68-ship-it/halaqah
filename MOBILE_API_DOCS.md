# 📱 Dokumentasi API Mobile - Halaqah Tahfidz

Dokumentasi ini ditujukan untuk developer aplikasi mobile (Android/iOS) guna menghubungkan UI dengan Backend Laravel.

## 🔑 Autentikasi
Sistem menggunakan **Laravel Sanctum**. Setiap permintaan setelah login harus menyertakan header:
`Authorization: Bearer {your_token}`

---

## 1. Auth API
| Endpoint | Method | Deskripsi | Params |
| :--- | :--- | :--- | :--- |
| `/api/login` | `POST` | Login & dapatkan token | `email`, `password`, `device_name` |
| `/api/logout` | `POST` | Hapus token akses | - |
| `/api/me` | `GET` | Ambil profil user login | - |

---

## 2. Dashboard Ustadz
| Endpoint | Method | Deskripsi | Respons Utama |
| :--- | :--- | :--- | :--- |
| `/api/ustadz/dashboard` | `GET` | Statistik halaqah ustadz | `stats`, `top_students` |

---

## 3. Absensi Santri
| Endpoint | Method | Deskripsi | Params |
| :--- | :--- | :--- | :--- |
| `/api/ustadz/attendances` | `GET` | List santri & status hari ini | - |
| `/api/ustadz/attendances` | `POST` | Absen per satu santri | `student_id`, `status`, `tanggal` (opt) |
| `/api/ustadz/attendances/bulk` | `POST` | Absen banyak santri | `attendances` (array: [{id, status}]) |

---

## 4. Pencatatan Hafalan (Setoran)
| Endpoint | Method | Deskripsi | Respons / Params |
| :--- | :--- | :--- | :--- |
| `/api/ustadz/memorizations/create` | `GET` | Data untuk form (Surah & Santri) | `surahs`, `students` |
| `/api/ustadz/memorizations` | `POST` | Simpan setoran baru | `student_id`, `surah_id`, `ayat_awal`, `ayat_akhir`, `jenis`, `tanggal` |
| `/api/ustadz/memorizations/student/{id}` | `GET` | Riwayat setoran per santri | - |

---

## 5. Target & Reward
| Endpoint | Method | Deskripsi | Params |
| :--- | :--- | :--- | :--- |
| `/api/ustadz/targets` | `GET` | Daftar target halaqah | - |
| `/api/ustadz/targets` | `POST` | Buat target baru | `student_id`, `target_juz`, `deadline`, `description` |
| `/api/ustadz/targets/{id}/grant-reward`| `POST` | Berikan reward target | - |

---

## 6. Laporan Bulanan
| Endpoint | Method | Deskripsi | Params |
| :--- | :--- | :--- | :--- |
| `/api/ustadz/halaqah-reports` | `GET` | Riwayat laporan bulanan | - |
| `/api/ustadz/halaqah-reports/submit` | `POST` | Setor rekap ke Admin | `notes` |

---

## 💡 Catatan Validasi:
- **Setoran**: Santri tidak bisa setor jika status absensinya bukan **Hadir**.
- **Ayat**: Sistem otomatis menolak jika ayat awal > ayat akhir atau melebihi jumlah ayat dalam surah.
- **Overlap**: Sistem menolak jika ayat yang disetorkan sudah pernah dicatat sebelumnya.
