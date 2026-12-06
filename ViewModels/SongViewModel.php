
<?php
require_once __DIR__ . '/../Models/Song.php';

class SongViewModel
{
    private Song $songModel;

    public function __construct(PDO $db)
    {
        $this->songModel = new Song($db);
    }

    // Mengambil seluruh data lagu
    public function getSongs(): array
    {
        return $this->songModel->getAll();
    }

    // Mengambil satu lagu berdasarkan ID
    public function getSongById(int $id): array|false
    {
        return $this->songModel->getById($id);
    }
    
    // Menambahkan lagu
    public function addSong(array $data): bool
    {
        return $this->songModel->create($data);
    }

    // Mengubah lagu
    public function editSong(int $id, array $data): bool
    {
        return $this->songModel->update($id, $data);
    }

    // Menghapus lagu
    public function removeSong(int $id): bool
    {
        return $this->songModel->delete($id);
    }

    // Menghubungkan data lagu dengan HTML
    public function render(): string
    {
        $songs = $this->getSongs();

        $rows = '';
        $no = 1;

        foreach ($songs as $song) {
            $id = (int) $song['id'];
            $judul = htmlspecialchars($song['judul']);
            $artis = htmlspecialchars($song['artis']);
            $album = htmlspecialchars($song['album']);
            $genre = htmlspecialchars($song['genre']);
            $durasi = htmlspecialchars($song['durasi']);
            $mood = htmlspecialchars($song['nama_mood']);

            $rows .= "
                <tr>
                    <td>$no</td>
                    <td><strong>$judul</strong></td>
                    <td>$artis</td>
                    <td>$album</td>
                    <td>$genre</td>
                    <td>$durasi</td>
                    <td>$mood</td>
                    <td>
                        <a href='index.php?page=songs&action=edit&id=$id'
                           class='btn btn-edit'>Edit</a>
                        <a href='index.php?page=songs&action=delete&id=$id'
                           class='btn btn-delete'
                           onclick='return confirm(\"Hapus lagu ini?\")'>Hapus</a>
                    </td>
                </tr>
            ";

            $no++;
        }

        $html = file_get_contents(
            __DIR__ . '/../Views/songs.html'
        );

        $html = str_replace(
            '{{TOTAL_DATA}}',
            count($songs),
            $html
        );

        $html = str_replace(
            '{{SONG_ROWS}}',
            $rows,
            $html
        );

        return $html;
    }
}
