<?php
require_once __DIR__ . '/../Models/PlaylistSong.php';

class PlaylistSongViewModel
{
    private PlaylistSong $playlistSongModel;

    public function __construct(PDO $db)
    {
        $this->playlistSongModel = new PlaylistSong($db);
    }

    // Mengambil semua data relasi
    public function getPlaylistSongs(): array
    {
        return $this->playlistSongModel->getAll();
    }

    // Mengambil relasi berdasarkan ID
    public function getPlaylistSongById(int $id): array|false
    {
        return $this->playlistSongModel->getById($id);
    }

    // Menambahkan lagu ke playlist
    public function addPlaylistSong(array $data): bool
    {
        return $this->playlistSongModel->create($data);
    }

    // Mengubah relasi playlist dan lagu
    public function editPlaylistSong(int $id, array $data): bool
    {
        return $this->playlistSongModel->update($id, $data);
    }

    // Menghapus lagu dari playlist
    public function removePlaylistSong(int $id): bool
    {
        return $this->playlistSongModel->delete($id);
    }


    // Menghubungkan data playlist dan lagu dengan HTML
    public function render(): string
    {
        $playlistSongs = $this->getPlaylistSongs();

        $cards = '';

        foreach ($playlistSongs as $item) {
            $id = (int) $item['id'];

            $namaPlaylist = htmlspecialchars(
                $item['nama_playlist'],
                ENT_QUOTES,
                'UTF-8'
            );

            $judul = htmlspecialchars(
                $item['judul'],
                ENT_QUOTES,
                'UTF-8'
            );

            $artis = htmlspecialchars(
                $item['artis'],
                ENT_QUOTES,
                'UTF-8'
            );

            $cards .= "
                <div class='playlist-card'>
                    <div class='card-icon'>♫</div>
                    <h3>$judul</h3>
                    <p>Artist: $artis</p>
                    <p>Playlist: $namaPlaylist</p>
                    <br>

                    <a href='index.php?page=playlist_songs&action=edit&id=$id'
                       class='btn btn-edit'>Edit</a>

                    <a href='index.php?page=playlist_songs&action=delete&id=$id'
                       class='btn btn-delete'
                       onclick='return confirm(\"Hapus lagu dari playlist ini?\")'>
                       Hapus
                    </a>
                </div>
            ";
        }

        $html = file_get_contents(
            __DIR__ . '/../Views/playlist_songs.html'
        );

        $html = str_replace(
            '{{TOTAL_DATA}}',
            count($playlistSongs),
            $html
        );

        $html = str_replace(
            '{{PLAYLIST_SONG_CARDS}}',
            $cards,
            $html
        );

        return $html;
    }

}
?>
