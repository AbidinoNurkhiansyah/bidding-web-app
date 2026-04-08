1. WAJIB Server-Side Processing
2. Query Harus Berbasis Builder / Eloquent Query (Bukan Collection)
3. Select Kolom yang Dibutuhkan Saja
4. Gunakan Eager Loading dengan Bijak
5. Hindari Subquery yang Berat
6. Semua Filter di Kerjakan di Query (Server Side), Jangan filter setelah get().
7. Cache Data yang Statis
8. Jangan Pakai paginate()
Biarkan DataTables yang handle:
- limit
- offset
- total count
9. Hindari Query di Dalam Loop
10. Gunakan Query Builder untuk Operasi Kompleks
11. Pakai Debounce untuk Custom Filter / Search
12. Default Order di Kolom yang Sudah Terindex
13. Gunakan Tipe Kolom yang Tepat di Database
14. Index di Database (INI PALING PENGARUH)
Minimal index untuk kolom yang sering:
- dipakai search
- dipakai filter
- dipakai sorting
- foreign key
15. Fulltext Index untuk Pencarian Teks Panjang
Untuk kolom:
- nama
- email
- judul
16. Cache untuk Data Statis
Contoh:
- dropdown filter
- master data
17. Hindari Fungsi di Kolom Saat Query