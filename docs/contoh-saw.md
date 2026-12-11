# Contoh Perhitungan Manual Metode SAW — LPK Hikari Man Power

Dokumen ini menyajikan perhitungan manual langkah demi langkah menggunakan metode **Simple Additive Weighting (SAW)** untuk **5 pendaftar dummy** (`HMP-2026-8001` sampai `HMP-2026-8005`) dari `DummySawSeeder`.

> **Catatan:** Nilai ekstrem (`max` dan `min`) pada kelima pendaftar ini sama dengan nilai ekstrem pada seluruh 8 pendaftar lengkap di `DummySawSeeder`, sehingga angka normalisasi (`r`) dan skor akhir (`V`) di bawah ini **identik hingga 6 angka di belakang koma** dengan hasil pada halaman `/admin/saw-ranking` dan file ekspor Excel.

---

## 1. Tabel Kriteria dan Bobot (CONTOH, MENUNGGU KONFIRMASI HR)

| Kode | Nama Kriteria | Tipe | Sumber | Bobot (%) | Bobot Desimal ($w_j$) | Skala / Konversi |
| :--- | :--- | :--- | :--- | :---: | :---: | :--- |
| **C1** | Pendidikan | Benefit | Otomatis | 10% | `0.10` | Paket C=2, SMA=3, SMK=4, D3=4, S1=5 |
| **C2** | Psikotes | Benefit | Manual HR | 15% | `0.15` | 0 – 100 |
| **C3** | Wawancara | Benefit | Manual HR | 15% | `0.15` | 0 – 100 |
| **C4** | Usia | Cost | Otomatis | 25% | `0.25` | Usia dalam tahun saat mendaftar (18 – 30) |
| **C5** | MCU | Benefit | Manual HR | 35% | `0.35` | 5=Layak tanpa catatan, 4=Catatan ringan, 3=Layak dgn catatan |
| **Total** | | | | **100%** | **`1.00`** | |

---

## 2. Matriks Keputusan ($X$)

| Alternatif | Kode Pendaftaran | Nama Pendaftar (DUMMY) | C1 (Pend.) | C2 (Psikotes) | C3 (Wawancara) | C4 (Usia) | C5 (MCU) |
| :--- | :--- | :--- | :---: | :---: | :---: | :---: | :---: |
| **A1** | `HMP-2026-8001` | [DUMMY] Andi Saputra (SMK, 20 thn) | 4 | 85 | 80 | 20 | 5 |
| **A2** | `HMP-2026-8002` | [DUMMY] Budi Santoso (SMA, 22 thn) | 3 | 90 | 85 | 22 | 5 |
| **A3** | `HMP-2026-8003` | [DUMMY] Citra Dewi (S1, 25 thn) | 5 | 80 | 90 | 25 | 4 |
| **A4** | `HMP-2026-8004` | [DUMMY] Dimas Pratama (SMK, 19 thn) | 4 | 75 | 78 | 19 | 4 |
| **A5** | `HMP-2026-8005` | [DUMMY] Eka Putri (D3, 24 thn) | 4 | 88 | 82 | 24 | 3 |
| **Ekstrem** | | **Max (Benefit) / Min (Cost)** | **Max = 5** | **Max = 90** | **Max = 90** | **Min = 19** | **Max = 5** |

---

## 3. Rumus dan Matriks Normalisasi ($R$)

Rumus normalisasi SAW:
- **Kriteria Benefit (C1, C2, C3, C5):** $r_{ij} = \dfrac{x_{ij}}{\max(x_j)}$
- **Kriteria Cost (C4):** $r_{ij} = \dfrac{\min(x_j)}{x_{ij}}$

Contoh perhitungan untuk **A1 (Andi Saputra)**:
- $r_{11} = 4 / 5 = 0.800000$
- $r_{12} = 85 / 90 = 0.944444$
- $r_{13} = 80 / 90 = 0.888889$
- $r_{14} = 19 / 20 = 0.950000$
- $r_{15} = 5 / 5 = 1.000000$

Hasil lengkap Matriks Normalisasi ($R$, dibulatkan 6 desimal):

| Alternatif | Nama Pendaftar | $r_1$ (C1) | $r_2$ (C2) | $r_3$ (C3) | $r_4$ (C4) | $r_5$ (C5) |
| :--- | :--- | :---: | :---: | :---: | :---: | :---: |
| **A1** | [DUMMY] Andi Saputra | `0.800000` | `0.944444` | `0.888889` | `0.950000` | `1.000000` |
| **A2** | [DUMMY] Budi Santoso | `0.600000` | `1.000000` | `0.944444` | `0.863636` | `1.000000` |
| **A3** | [DUMMY] Citra Dewi | `1.000000` | `0.888889` | `1.000000` | `0.760000` | `0.800000` |
| **A4** | [DUMMY] Dimas Pratama | `0.800000` | `0.833333` | `0.866667` | `1.000000` | `0.800000` |
| **A5** | [DUMMY] Eka Putri | `0.800000` | `0.977778` | `0.911111` | `0.791667` | `0.600000` |

---

## 4. Perhitungan Skor Preferensi Akhir ($V$) dan Peringkat

Rumus skor akhir:
$$V_i = (0.10 \times r_{i1}) + (0.15 \times r_{i2}) + (0.15 \times r_{i3}) + (0.25 \times r_{i4}) + (0.35 \times r_{i5})$$

- **A1 (Andi Saputra):**
  $(0.10 \times 0.800000) + (0.15 \times 0.944444) + (0.15 \times 0.888889) + (0.25 \times 0.950000) + (0.35 \times 1.000000) = 0.080000 + 0.141667 + 0.133333 + 0.237500 + 0.350000 = \mathbf{0.942500}$
- **A2 (Budi Santoso):**
  $(0.10 \times 0.600000) + (0.15 \times 1.000000) + (0.15 \times 0.944444) + (0.25 \times 0.863636) + (0.35 \times 1.000000) = 0.060000 + 0.150000 + 0.141667 + 0.215909 + 0.350000 = \mathbf{0.917576}$
- **A4 (Dimas Pratama):**
  $(0.10 \times 0.800000) + (0.15 \times 0.833333) + (0.15 \times 0.866667) + (0.25 \times 1.000000) + (0.35 \times 0.800000) = 0.080000 + 0.125000 + 0.130000 + 0.250000 + 0.280000 = \mathbf{0.865000}$
- **A3 (Citra Dewi):**
  $(0.10 \times 1.000000) + (0.15 \times 0.888889) + (0.15 \times 1.000000) + (0.25 \times 0.760000) + (0.35 \times 0.800000) = 0.100000 + 0.133333 + 0.150000 + 0.190000 + 0.280000 = \mathbf{0.853333}$
- **A5 (Eka Putri):**
  $(0.10 \times 0.800000) + (0.15 \times 0.977778) + (0.15 \times 0.911111) + (0.25 \times 0.791667) + (0.35 \times 0.600000) = 0.080000 + 0.146667 + 0.136667 + 0.197917 + 0.210000 = \mathbf{0.771250}$

### Tabel Peringkat Akhir (5 Sampel)

| Peringkat | Alternatif | Kode Pendaftaran | Nama Pendaftar | Skor Akhir ($V$) |
| :---: | :---: | :--- | :--- | :---: |
| **1** | A1 | `HMP-2026-8001` | [DUMMY] Andi Saputra | **`0.942500`** |
| **2** | A2 | `HMP-2026-8002` | [DUMMY] Budi Santoso | **`0.917576`** |
| **3** | A4 | `HMP-2026-8004` | [DUMMY] Dimas Pratama | **`0.865000`** |
| **4** | A3 | `HMP-2026-8003` | [DUMMY] Citra Dewi | **`0.853333`** |
| **5** | A5 | `HMP-2026-8005` | [DUMMY] Eka Putri | **`0.771250`** |

---

## 5. Cara Memeriksa Hasil di Microsoft Excel

1. Klik tombol **Ekspor Ranking Excel** pada halaman `/admin/saw-ranking`, lalu buka file `.xlsx` hasil unduhan.
2. Pada sheet **`Matriks Keputusan (X)`** (mis. kolom `C` sampai `G` mulai baris `2`), uji rumus normalisasi di kolom kosong:
   - Benefit (`C1`, `C2`, `C3`, `C5`): `=ROUND(C2/MAX($C$2:$C$9), 6)`
   - Cost (`C4`): `=ROUND(MIN($F$2:$F$9)/F2, 6)`
3. Cocokkan hasilnya dengan sheet **`Matriks Normalisasi (R)`**.
4. Pada sheet **`Matriks Normalisasi (R)`**, hitung skor akhir menggunakan `SUMPRODUCT` terhadap bobot desimal di sheet **`Bobot & Kriteria`**:
   ```excel
   =ROUND(C2*0.10 + D2*0.15 + E2*0.15 + F2*0.25 + G2*0.35, 6)
   ```
5. Cocokkan hasil rumus Excel dengan kolom **Skor Akhir (V)** pada sheet **`Skor Akhir & Peringkat`** — seluruh angka harus sama hingga 6 angka di belakang koma.
