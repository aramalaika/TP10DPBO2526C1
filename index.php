<?php
// Menghubungkan database
require_once __DIR__ . '/config/database.php';

// Menghubungkan semua ViewModel
require_once __DIR__ . '/ViewModels/MoodViewModel.php';
require_once __DIR__ . '/ViewModels/SongViewModel.php';
require_once __DIR__ . '/ViewModels/JournalViewModel.php';
require_once __DIR__ . '/ViewModels/PlaylistViewModel.php';
require_once __DIR__ . '/ViewModels/PlaylistSongViewModel.php';

// Menentukan halaman dan aksi
$page = $_GET['page'] ?? 'moods';
$action = $_GET['action'] ?? '';

// Membuat objek ViewModel
$moodVM = new MoodViewModel($pdo);
$songVM = new SongViewModel($pdo);
$journalVM = new JournalViewModel($pdo);
$playlistVM = new PlaylistViewModel($pdo);
$playlistSongVM = new PlaylistSongViewModel($pdo);

// Mengatur halaman Mood
if ($page === 'moods') {

    // Menampilkan form tambah mood
    if ($action === 'add') {
        echo file_get_contents(__DIR__ . '/Views/mood_form.html');
        exit;
    }

    // Menyimpan mood baru
    if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {

        $namaMood = trim($_POST['nama_mood'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');

        if ($namaMood === '' || $deskripsi === '') {
            die("Nama mood dan deskripsi wajib diisi!");
        }

        $berhasil = $moodVM->addMood([
            'nama_mood' => $namaMood,
            'deskripsi' => $deskripsi
        ]);

        if ($berhasil) {
            header("Location: index.php?page=moods");
            exit;
        } else {
            die("Gagal menambahkan mood!");
        }
    }


    // Menampilkan form edit mood
    if ($action === 'edit') {
        $id = (int) ($_GET['id'] ?? 0);
        $mood = $moodVM->getMoodById($id);

        if (!$mood) {
            die("Mood tidak ditemukan!");
        }

        $html = file_get_contents(
            __DIR__ . '/Views/mood_edit.html'
        );

        $html = str_replace(
            '{{ID}}',
            $id,
            $html
        );

        $html = str_replace(
            '{{NAMA_MOOD}}',
            htmlspecialchars($mood['nama_mood'], ENT_QUOTES, 'UTF-8'),
            $html
        );

        $html = str_replace(
            '{{DESKRIPSI}}',
            htmlspecialchars($mood['deskripsi'], ENT_QUOTES, 'UTF-8'),
            $html
        );

        echo $html;
        exit;
    }

    // Menyimpan perubahan mood
    if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int) ($_GET['id'] ?? 0);

        $namaMood = trim($_POST['nama_mood'] ?? '');
        $deskripsi = trim($_POST['deskripsi'] ?? '');

        if ($id <= 0 || $namaMood === '' || $deskripsi === '') {
            die("Data mood tidak valid!");
        }

        $berhasil = $moodVM->editMood($id, [
            'nama_mood' => $namaMood,
            'deskripsi' => $deskripsi
        ]);

        if ($berhasil) {
            header("Location: index.php?page=moods");
            exit;
        }

        die("Gagal mengubah mood!");
    }

    // Menghapus mood
    if ($action === 'delete') {
        $id = (int) ($_GET['id'] ?? 0);

        if ($id > 0) {
            try {
                $moodVM->removeMood($id);
            } catch (PDOException $e) {
                die("Mood tidak bisa dihapus karena masih digunakan oleh data lain.");
            }
        }

        header("Location: index.php?page=moods");
        exit;
    }


    echo $moodVM->render();
    exit;
}


// ==========================================
// MENGATUR HALAMAN SONGS
// ==========================================
if ($page === 'songs') {

    // Mengambil semua data mood untuk dropdown
    $moods = $moodVM->getMoods();

    // Menampilkan form tambah lagu
    if ($action === 'add') {
        $html = file_get_contents(
            __DIR__ . '/Views/song_form.html'
        );

        $options = '';

        foreach ($moods as $mood) {
            $idMood = (int) $mood['id'];
            $namaMood = htmlspecialchars(
                $mood['nama_mood'],
                ENT_QUOTES,
                'UTF-8'
            );

            $options .= "<option value='$idMood'>$namaMood</option>";
        }

        $html = str_replace(
            '{{MOOD_OPTIONS}}',
            $options,
            $html
        );

        echo $html;
        exit;
    }

    // Menyimpan lagu baru
    if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {

        $data = [
            'judul' => trim($_POST['judul'] ?? ''),
            'artis' => trim($_POST['artis'] ?? ''),
            'album' => trim($_POST['album'] ?? ''),
            'genre' => trim($_POST['genre'] ?? ''),
            'durasi' => trim($_POST['durasi'] ?? ''),
            'mood_id' => (int) ($_POST['mood_id'] ?? 0)
        ];

        foreach ($data as $key => $value) {
            if ($value === '' || $value === 0) {
                die("Semua data lagu wajib diisi!");
            }
        }

        $berhasil = $songVM->addSong($data);

        if ($berhasil) {
            header("Location: index.php?page=songs");
            exit;
        }

        die("Gagal menambahkan lagu!");
    }

    // Menampilkan form edit lagu
    if ($action === 'edit') {

        $id = (int) ($_GET['id'] ?? 0);
        $song = $songVM->getSongById($id);

        if (!$song) {
            die("Lagu tidak ditemukan!");
        }

        $html = file_get_contents(
            __DIR__ . '/Views/song_edit.html'
        );

        $html = str_replace('{{ID}}', $id, $html);

        $fields = [
            'JUDUL' => 'judul',
            'ARTIS' => 'artis',
            'ALBUM' => 'album',
            'GENRE' => 'genre',
            'DURASI' => 'durasi'
        ];

        foreach ($fields as $placeholder => $column) {
            $html = str_replace(
                '{{' . $placeholder . '}}',
                htmlspecialchars(
                    $song[$column],
                    ENT_QUOTES,
                    'UTF-8'
                ),
                $html
            );
        }

        $options = '';

        foreach ($moods as $mood) {
            $idMood = (int) $mood['id'];
            $namaMood = htmlspecialchars(
                $mood['nama_mood'],
                ENT_QUOTES,
                'UTF-8'
            );

            $selected = (
                $idMood === (int) $song['mood_id']
            ) ? 'selected' : '';

            $options .= "<option value='$idMood' $selected>$namaMood</option>";
        }

        $html = str_replace(
            '{{MOOD_OPTIONS}}',
            $options,
            $html
        );

        echo $html;
        exit;
    }

    // Menyimpan perubahan lagu
    if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {

        $id = (int) ($_GET['id'] ?? 0);

        $data = [
            'judul' => trim($_POST['judul'] ?? ''),
            'artis' => trim($_POST['artis'] ?? ''),
            'album' => trim($_POST['album'] ?? ''),
            'genre' => trim($_POST['genre'] ?? ''),
            'durasi' => trim($_POST['durasi'] ?? ''),
            'mood_id' => (int) ($_POST['mood_id'] ?? 0)
        ];

        if ($id <= 0) {
            die("ID lagu tidak valid!");
        }

        foreach ($data as $value) {
            if ($value === '' || $value === 0) {
                die("Semua data lagu wajib diisi!");
            }
        }

        $berhasil = $songVM->editSong($id, $data);

        if ($berhasil) {
            header("Location: index.php?page=songs");
            exit;
        }

        die("Gagal mengubah lagu!");
    }

    // Menghapus lagu
    if ($action === 'delete') {

        $id = (int) ($_GET['id'] ?? 0);

        if ($id > 0) {
            try {
                $songVM->removeSong($id);
            } catch (PDOException $e) {
                die("Lagu tidak bisa dihapus karena masih digunakan dalam playlist.");
            }
        }

        header("Location: index.php?page=songs");
        exit;
    }

    // Menampilkan daftar lagu
    echo $songVM->render();
    exit;
}


// ==========================================
// MENGATUR HALAMAN JOURNALS
// ==========================================
if ($page === 'journals') {

    // Mengambil seluruh data mood untuk dropdown
    $moods = $moodVM->getMoods();

    // Menampilkan form tambah journal
    if ($action === 'add') {

        $html = file_get_contents(
            __DIR__ . '/Views/journal_form.html'
        );

        $options = '';

        foreach ($moods as $mood) {
            $idMood = (int) $mood['id'];
            $namaMood = htmlspecialchars(
                $mood['nama_mood'],
                ENT_QUOTES,
                'UTF-8'
            );

            $options .= "<option value='$idMood'>$namaMood</option>";
        }

        $html = str_replace(
            '{{MOOD_OPTIONS}}',
            $options,
            $html
        );

        echo $html;
        exit;
    }

    // Menyimpan journal baru
    if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {

        $data = [
            'judul' => trim($_POST['judul'] ?? ''),
            'cerita' => trim($_POST['cerita'] ?? ''),
            'mood_id' => (int) ($_POST['mood_id'] ?? 0),
            'tanggal' => trim($_POST['tanggal'] ?? '')
        ];

        foreach ($data as $value) {
            if ($value === '' || $value === 0) {
                die("Semua data journal wajib diisi!");
            }
        }

        $berhasil = $journalVM->addJournal($data);

        if ($berhasil) {
            header("Location: index.php?page=journals");
            exit;
        }

        die("Gagal menambahkan journal!");
    }

    // Menampilkan form edit journal
    if ($action === 'edit') {

        $id = (int) ($_GET['id'] ?? 0);
        $journal = $journalVM->getJournalById($id);

        if (!$journal) {
            die("Journal tidak ditemukan!");
        }

        $html = file_get_contents(
            __DIR__ . '/Views/journal_edit.html'
        );

        $html = str_replace('{{ID}}', $id, $html);

        $fields = [
            'JUDUL' => 'judul',
            'CERITA' => 'cerita',
            'TANGGAL' => 'tanggal'
        ];

        foreach ($fields as $placeholder => $column) {
            $html = str_replace(
                '{{' . $placeholder . '}}',
                htmlspecialchars(
                    $journal[$column],
                    ENT_QUOTES,
                    'UTF-8'
                ),
                $html
            );
        }

        $options = '';

        foreach ($moods as $mood) {
            $idMood = (int) $mood['id'];
            $namaMood = htmlspecialchars(
                $mood['nama_mood'],
                ENT_QUOTES,
                'UTF-8'
            );

            $selected = (
                $idMood === (int) $journal['mood_id']
            ) ? 'selected' : '';

            $options .= "<option value='$idMood' $selected>$namaMood</option>";
        }

        $html = str_replace(
            '{{MOOD_OPTIONS}}',
            $options,
            $html
        );

        echo $html;
        exit;
    }

    // Menyimpan perubahan journal
    if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {

        $id = (int) ($_GET['id'] ?? 0);

        $data = [
            'judul' => trim($_POST['judul'] ?? ''),
            'cerita' => trim($_POST['cerita'] ?? ''),
            'mood_id' => (int) ($_POST['mood_id'] ?? 0),
            'tanggal' => trim($_POST['tanggal'] ?? '')
        ];

        if ($id <= 0) {
            die("ID journal tidak valid!");
        }

        foreach ($data as $value) {
            if ($value === '' || $value === 0) {
                die("Semua data journal wajib diisi!");
            }
        }

        $berhasil = $journalVM->editJournal($id, $data);

        if ($berhasil) {
            header("Location: index.php?page=journals");
            exit;
        }

        die("Gagal mengubah journal!");
    }

    // Menghapus journal
    if ($action === 'delete') {

        $id = (int) ($_GET['id'] ?? 0);

        if ($id > 0) {
            $journalVM->removeJournal($id);
        }

        header("Location: index.php?page=journals");
        exit;
    }

    // Menampilkan daftar journal
    echo $journalVM->render();
    exit;
}

// MENGATUR HALAMAN PLAYLIST
if ($page === 'playlists') {

    // Menampilkan form tambah playlist
    if ($action === 'add') {
        echo file_get_contents(
            __DIR__ . '/Views/playlist_form.html'
        );
        exit;
    }

    // Menyimpan playlist baru
    if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {

        $data = [
            'nama_playlist' => trim($_POST['nama_playlist'] ?? ''),
            'deskripsi' => trim($_POST['deskripsi'] ?? ''),
            'tanggal_dibuat' => trim($_POST['tanggal_dibuat'] ?? '')
        ];

        foreach ($data as $value) {
            if ($value === '') {
                die("Semua data playlist wajib diisi!");
            }
        }

        $berhasil = $playlistVM->addPlaylist($data);

        if ($berhasil) {
            header("Location: index.php?page=playlists");
            exit;
        }

        die("Gagal menambahkan playlist!");
    }

    // Menampilkan form edit playlist
    if ($action === 'edit') {

        $id = (int) ($_GET['id'] ?? 0);
        $playlist = $playlistVM->getPlaylistById($id);

        if (!$playlist) {
            die("Playlist tidak ditemukan!");
        }

        $html = file_get_contents(
            __DIR__ . '/Views/playlist_edit.html'
        );

        $html = str_replace(
            '{{ID}}',
            $id,
            $html
        );

        $fields = [
            'NAMA_PLAYLIST' => 'nama_playlist',
            'DESKRIPSI' => 'deskripsi',
            'TANGGAL_DIBUAT' => 'tanggal_dibuat'
        ];

        foreach ($fields as $placeholder => $column) {
            $html = str_replace(
                '{{' . $placeholder . '}}',
                htmlspecialchars(
                    $playlist[$column],
                    ENT_QUOTES,
                    'UTF-8'
                ),
                $html
            );
        }

        echo $html;
        exit;
    }

    // Menyimpan perubahan playlist
    if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {

        $id = (int) ($_GET['id'] ?? 0);

        $data = [
            'nama_playlist' => trim($_POST['nama_playlist'] ?? ''),
            'deskripsi' => trim($_POST['deskripsi'] ?? ''),
            'tanggal_dibuat' => trim($_POST['tanggal_dibuat'] ?? '')
        ];

        if ($id <= 0) {
            die("ID playlist tidak valid!");
        }

        foreach ($data as $value) {
            if ($value === '') {
                die("Semua data playlist wajib diisi!");
            }
        }

        $berhasil = $playlistVM->editPlaylist($id, $data);

        if ($berhasil) {
            header("Location: index.php?page=playlists");
            exit;
        }

        die("Gagal mengubah playlist!");
    }

    // Menghapus playlist
    if ($action === 'delete') {

        $id = (int) ($_GET['id'] ?? 0);

        if ($id > 0) {
            try {
                $playlistVM->removePlaylist($id);
            } catch (PDOException $e) {
                die("Playlist tidak bisa dihapus karena masih memiliki lagu yang terhubung.");
            }
        }

        header("Location: index.php?page=playlists");
        exit;
    }

    // Menampilkan daftar playlist
    echo $playlistVM->render();
    exit;
}


 // ==========================================
 // MENGATUR HALAMAN PLAYLIST SONGS
 // ==========================================
if ($page === 'playlist_songs') {

    // Mengambil data playlist dan lagu
    $playlists = $playlistVM->getPlaylists();
    $songs = $songVM->getSongs();

    // Menampilkan form tambah relasi
    if ($action === 'add') {

        $html = file_get_contents(
            __DIR__ . '/Views/playlist_song_form.html'
        );

        $playlistOptions = '';

        foreach ($playlists as $playlist) {
            $id = (int) $playlist['id'];
            $nama = htmlspecialchars(
                $playlist['nama_playlist'],
                ENT_QUOTES,
                'UTF-8'
            );

            $playlistOptions .= "<option value='$id'>$nama</option>";
        }

        $songOptions = '';

        foreach ($songs as $song) {
            $id = (int) $song['id'];
            $judul = htmlspecialchars(
                $song['judul'],
                ENT_QUOTES,
                'UTF-8'
            );

            $artis = htmlspecialchars(
                $song['artis'],
                ENT_QUOTES,
                'UTF-8'
            );

            $songOptions .= "<option value='$id'>$judul - $artis</option>";
        }

        $html = str_replace(
            '{{PLAYLIST_OPTIONS}}',
            $playlistOptions,
            $html
        );

        $html = str_replace(
            '{{SONG_OPTIONS}}',
            $songOptions,
            $html
        );

        echo $html;
        exit;
    }

    // Menyimpan relasi baru
    if ($action === 'save' && $_SERVER['REQUEST_METHOD'] === 'POST') {

        $data = [
            'playlist_id' => (int) ($_POST['playlist_id'] ?? 0),
            'song_id' => (int) ($_POST['song_id'] ?? 0)
        ];

        if ($data['playlist_id'] <= 0 || $data['song_id'] <= 0) {
            die("Playlist dan lagu wajib dipilih!");
        }

        try {
            $berhasil = $playlistSongVM->addPlaylistSong($data);
        } catch (PDOException $e) {
            die("Lagu sudah ada di playlist tersebut atau data tidak valid!");
        }

        if ($berhasil) {
            header("Location: index.php?page=playlist_songs");
            exit;
        }

        die("Gagal menambahkan lagu ke playlist!");
    }

    // Menampilkan form edit relasi
    if ($action === 'edit') {

        $id = (int) ($_GET['id'] ?? 0);
        $item = $playlistSongVM->getPlaylistSongById($id);

        if (!$item) {
            die("Data relasi tidak ditemukan!");
        }

        $html = file_get_contents(
            __DIR__ . '/Views/playlist_song_edit.html'
        );

        $html = str_replace('{{ID}}', $id, $html);

        $playlistOptions = '';

        foreach ($playlists as $playlist) {
            $playlistId = (int) $playlist['id'];
            $nama = htmlspecialchars(
                $playlist['nama_playlist'],
                ENT_QUOTES,
                'UTF-8'
            );

            $selected = (
                $playlistId === (int) $item['playlist_id']
            ) ? 'selected' : '';

            $playlistOptions .= "<option value='$playlistId' $selected>$nama</option>";
        }

        $songOptions = '';

        foreach ($songs as $song) {
            $songId = (int) $song['id'];
            $judul = htmlspecialchars(
                $song['judul'],
                ENT_QUOTES,
                'UTF-8'
            );

            $artis = htmlspecialchars(
                $song['artis'],
                ENT_QUOTES,
                'UTF-8'
            );

            $selected = (
                $songId === (int) $item['song_id']
            ) ? 'selected' : '';

            $songOptions .= "<option value='$songId' $selected>$judul - $artis</option>";
        }

        $html = str_replace(
            '{{PLAYLIST_OPTIONS}}',
            $playlistOptions,
            $html
        );

        $html = str_replace(
            '{{SONG_OPTIONS}}',
            $songOptions,
            $html
        );

        echo $html;
        exit;
    }

    // Menyimpan perubahan relasi
    if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {

        $id = (int) ($_GET['id'] ?? 0);

        $data = [
            'playlist_id' => (int) ($_POST['playlist_id'] ?? 0),
            'song_id' => (int) ($_POST['song_id'] ?? 0)
        ];

        if ($id <= 0 || $data['playlist_id'] <= 0 || $data['song_id'] <= 0) {
            die("Data relasi tidak valid!");
        }

        try {
            $berhasil = $playlistSongVM->editPlaylistSong($id, $data);
        } catch (PDOException $e) {
            die("Lagu sudah ada di playlist tersebut atau data tidak valid!");
        }

        if ($berhasil) {
            header("Location: index.php?page=playlist_songs");
            exit;
        }

        die("Gagal mengubah relasi playlist!");
    }

    // Menghapus relasi
    if ($action === 'delete') {

        $id = (int) ($_GET['id'] ?? 0);

        if ($id > 0) {
            $playlistSongVM->removePlaylistSong($id);
        }

        header("Location: index.php?page=playlist_songs");
        exit;
    }

    // Menampilkan daftar relasi
    echo $playlistSongVM->render();
    exit;
}

// Menampilkan halaman lainnya
switch ($page) {

    case 'songs':
        echo $songVM->render();
        break;

    case 'journals':
        echo $journalVM->render();
        break;

    case 'playlists':
        echo $playlistVM->render();
        break;

    default:
        echo $moodVM->render();
        break;
}
?>
