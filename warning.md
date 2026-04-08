🔹 Query & Relasi

- N+M query → relasi bertingkat, query makin banyak
- Overfetching → ambil data/relasi terlalu banyak
- Underfetching → data kurang → query ulang
- Duplicate query → query yang sama dipanggil berulang
- Heavy query di dalam loop

🔹 Struktur Query

- SELECT \* → ambil semua kolom padahal tidak perlu
- JOIN tanpa kondisi tepat → cartesian explosion (data meledak)
- Query tanpa LIMIT / pagination

🔹 Index & Filtering

- Missing index → full table scan → lambat
- Filter / sorting di kolom tanpa index

🔹 Data Transfer & Memory

- Ambil data terlalu besar sekaligus
- Tidak pakai pagination

🔹 Caching

- Tidak menggunakan caching untuk query yang sering dipakai

🔹 Arsitektur & Desain

- Relasi database tidak optimal
- Terlalu banyak eager loading yang tidak perlu
