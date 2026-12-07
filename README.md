# TP10DPBO2526C1
Janji: Saya Aracelli Jasmine Malaika dengan NIM 2501804 mengerjakan Tugas Praktikum 10 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahan-Nya, maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin.

# 1. Deskripsi Project

Meloire merupakan website berbasis PHP Native yang menggabungkan pengelolaan musik dan pencatatan suasana hati dalam satu platform.

Website ini membantu pengguna mengelola koleksi lagu berdasarkan mood, menyimpan cerita melalui diary digital, membuat playlist pribadi, serta menghubungkan lagu dengan playlist yang telah dibuat.

Project ini dikembangkan dengan menerapkan arsitektur **Model-View-ViewModel (MVVM)** untuk memisahkan pengelolaan data, tampilan, dan logika aplikasi agar struktur program lebih terorganisir.

Meloire menggunakan konsep desain pink pastel, cute, dan clean untuk memberikan tampilan yang sederhana dan nyaman digunakan.

# 2. Teknologi yang Digunakan

- PHP Native
- MySQL
- HTML5
- CSS3
- PDO (PHP Data Objects)
- Laragon
- Visual Studio Code
- phpMyAdmin

# 3. Database

Nama database: `meloire_mvvm_db`

Database Meloire memiliki lima tabel utama:

| Tabel | Fungsi |
|---|---|
| moods | Menyimpan kategori suasana hati |
| songs | Menyimpan informasi koleksi lagu |
| journals | Menyimpan diary dan cerita pengguna |
| playlists | Menyimpan playlist pribadi |
| playlist_songs | Menghubungkan lagu dengan playlist |

## Relasi Antar Tabel

- `songs.mood_id` berelasi dengan `moods.id`.
- `journals.mood_id` berelasi dengan `moods.id`.
- `playlist_songs.playlist_id` berelasi dengan `playlists.id`.
- `playlist_songs.song_id` berelasi dengan `songs.id`.

Relasi antar tabel menggunakan **Foreign Key** untuk menjaga keterhubungan dan konsistensi data.

# 4. Fitur Website

## A. Mood Management

- Menambahkan mood.
- Menampilkan daftar mood.
- Mengedit data mood.
- Menghapus data mood.

## B. Song Management

- Menambahkan lagu.
- Menampilkan koleksi lagu.
- Mengedit informasi lagu.
- Menghapus lagu.
- Menghubungkan lagu dengan mood.

## C. Journal Management

- Menambahkan diary atau cerita pribadi.
- Menampilkan daftar diary.
- Mengedit diary.
- Menghapus diary.
- Menghubungkan diary dengan mood.

## D. Playlist Management

- Membuat playlist.
- Menampilkan daftar playlist.
- Mengedit playlist.
- Menghapus playlist.

## E. Playlist Songs Management

- Menambahkan lagu ke dalam playlist.
- Menampilkan daftar lagu dalam playlist.
- Mengedit hubungan lagu dengan playlist.
- Menghapus lagu dari playlist.

Seluruh fitur utama telah menerapkan operasi CRUD (Create, Read, Update, Delete).

# 5. Arsitektur dan Alur Program

Project Meloire menerapkan pola arsitektur **Model-View-ViewModel (MVVM)**.

## A. Model

Model bertanggung jawab untuk mengelola data dan berkomunikasi langsung dengan database MySQL.

Class Model yang digunakan:
- Mood.php
- Song.php
- Journal.php
- Playlist.php
- PlaylistSong.php

## B. View

View bertanggung jawab untuk menampilkan antarmuka aplikasi kepada pengguna.

View dibuat menggunakan file HTML dengan placeholder seperti `{{TOTAL_DATA}}` dan `{{MOOD_CARDS}}` yang akan diisi oleh ViewModel.

## C. ViewModel

ViewModel bertugas menghubungkan Model dengan View, mengelola data yang akan ditampilkan, serta menangani proses CRUD.

Class ViewModel yang digunakan:
- MoodViewModel.php
- SongViewModel.php
- JournalViewModel.php
- PlaylistViewModel.php
- PlaylistSongViewModel.php

## D. Alur Program

1. Pengguna membuka website Meloire melalui browser.
2. Sistem melakukan koneksi ke database MySQL melalui file `config/database.php`.
3. File `index.php` menerima permintaan halaman dan menghubungkan ViewModel yang dibutuhkan.
4. ViewModel memanggil Model untuk mengambil atau mengolah data.
5. Model berkomunikasi dengan database menggunakan PDO dan Prepared Statements.
6. ViewModel mengolah data dan mengisi placeholder pada file HTML menggunakan `file_get_contents()` dan `str_replace()`.
7. View menampilkan hasil pengolahan data kepada pengguna.
8. Pengguna dapat melakukan operasi Create, Read, Update, dan Delete (CRUD).
9. Perubahan data disimpan ke database dan ditampilkan kembali pada website.

# 6. Struktur Folder

```text
TP10DPBO2526C1/
│
├── project/
│   │
│   ├── assets/
│   │   └── style.css
│   │
│   ├── config/
│   │   └── database.php
│   │
│   ├── database/
│   │
│   ├── Models/
│   │   ├── Mood.php
│   │   ├── Song.php
│   │   ├── Journal.php
│   │   ├── Playlist.php
│   │   └── PlaylistSong.php
│   │
│   ├── ViewModels/
│   │   ├── MoodViewModel.php
│   │   ├── SongViewModel.php
│   │   ├── JournalViewModel.php
│   │   ├── PlaylistViewModel.php
│   │   └── PlaylistSongViewModel.php
│   │
│   ├── Views/
│   │   ├── moods.html
│   │   ├── songs.html
│   │   ├── journals.html
│   │   ├── playlists.html
│   │   ├── playlist_songs.html
│   │   ├── mood_form.html
│   │   ├── mood_edit.html
│   │   ├── journal_form.html
│   │   ├── journal_edit.html
│   │   ├── playlist_form.html
│   │   ├── playlist_edit.html
│   │   ├── playlist_song_form.html
│   │   └── playlist_song_edit.html
│   │
│   ├── index.php
│   └── test_db.php
│
├── dokumentasi/
│
└── README.md
```

# 7. Dokumentasi Program

## A. Mood
https://github.com/user-attachments/assets/575b9e62-5e52-416b-90b8-3be001bc7f54



## B. Songs
https://github.com/user-attachments/assets/9dfd1c90-a1fc-4373-96af-da4901ef6f5f


## C. Journals
https://github.com/user-attachments/assets/e66ec9c2-fbd9-4c7c-a4e4-3244b4ffb184



## D.Playlists
https://github.com/user-attachments/assets/78c50493-cd83-4215-bcf8-6b60e77b9f7f



## E. Playlists Songs
https://github.com/user-attachments/assets/a846c278-42a8-4fc8-855b-3c9e87253431


