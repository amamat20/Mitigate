# 🌍 MITIGATE: Sistem Pakar & Pemetaan Ketahanan Rumah Terhadap Gempa

![Docker](https://img.shields.io/badge/docker-%230db7ed.svg?style=for-the-badge&logo=docker&logoColor=white)
![PHP](https://img.shields.io/badge/php-%23777BB4.svg?style=for-the-badge&logo=php&logoColor=white)
![Python](https://img.shields.io/badge/python-3670A0?style=for-the-badge&logo=python&logoColor=ffdd54)
![MySQL](https://img.shields.io/badge/mysql-%2300f.svg?style=for-the-badge&logo=mysql&logoColor=white)

**MITIGATE** adalah platform berbasis web yang mengintegrasikan edukasi mitigasi bencana, Sistem Pakar untuk analisis struktur bangunan, dan Sistem Informasi Geografis (GIS). Proyek ini dirancang untuk memetakan dan mengevaluasi tingkat kerentanan serta ketahanan rumah terhadap risiko gempa bumi, misalnya untuk studi kasus di area padat penduduk seperti kawasan Sekeloa, Bandung.

## ✨ Fitur Utama

- 📚 **Modul Edukasi Kebencanaan:** Panduan langkah-langkah penanganan bencana (Mitigasi, Kesiapsiagaan, Respons, Pemulihan, Evaluasi).
- 🧠 **Sistem Pakar Analisis Struktur:** Menggunakan parameter teknik sipil (Klasifikasi Tanah, Mutu Beton/Baja, Dinding Geser, Simetri Denah) untuk menghitung indeks ketahanan rumah.
- 🗺️ **Pemetaan Interaktif (Leaflet.js):** Visualisasi sebaran rumah rentan dan tahan gempa berdasarkan basis data wilayah (RW/Desa), lengkap dengan kalkulasi nilai rata-rata kerentanan per area.

## 📸 Tampilan Aplikasi

| Landing Page | Sistem Pakar Analisis |
| :---: | :---: |
| <img src="link_gambar_1.jpg" width="400"> | <img src="link_gambar_2.png" width="400"> |
*(Catatan: Anda bisa mengunggah screenshot aplikasi ke folder `assets` di GitHub dan menaruh linknya di sini)*

## 🛠️ Teknologi yang Digunakan

Aplikasi ini dibangun menggunakan arsitektur *containerized* dengan layanan berikut:
- **Frontend:** PHP, Apache, HTML/CSS (Edukate Template), JS, Leaflet.js
- **Backend Service:** Python (memproses logika perhitungan sistem pakar/machine learning)
- **Database:** MySQL & phpMyAdmin
- **Deployment:** Docker & Docker Compose

## 🚀 Cara Menjalankan Proyek (Local Development)

Pastikan Anda sudah menginstal [Docker](https://www.docker.com/) di mesin Anda.

1. **Clone repositori ini:**
   ```bash
   git clone [https://github.com/username-anda/mitigate-sistem-pakar.git](https://github.com/username-anda/mitigate-sistem-pakar.git)
   cd mitigate-sistem-pakar
2. **Jalankan layanan menggunakan Docker Compose::**
   ```bash
   docker compose up -d
3. **Akses Aplikasi:::**
    - **Web Aplikasi:** http://localhost
    - **phpMyAdmin:** (http://localhost:8080)

    ## 👨‍💻 Pengembang
    **Bayu Putra Pamungkas - Full-Stack Development & System Integration**