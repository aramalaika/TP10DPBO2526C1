
<?php
require_once __DIR__ . '/../Models/Playlist.php';

class PlaylistViewModel
{
    private Playlist $playlistModel;

    public function __construct(PDO $db)
    {
        $this->playlistModel = new Playlist($db);
    }

    // Mengambil seluruh data playlist
    public function getPlaylists(): array
    {
        return $this->playlistModel->getAll();
    }

    // Mengambil satu playlist berdasarkan ID
    public function getPlaylistById(int $id): array|false
    {
        return $this->playlistModel->getById($id);
    }

    // Menambahkan playlist
    public function addPlaylist(array $data): bool
    {
        return $this->playlistModel->create($data);
    }

    // Mengubah playlist
    public function editPlaylist(int $id, array $data): bool
    {
        return $this->playlistModel->update($id, $data);
    }

    // Menghapus playlist
    public function removePlaylist(int $id): bool
    {
        return $this->playlistModel->delete($id);
    }

    // Menghubungkan data playlist dengan HTML
    public function render(): string
    {
        $playlists = $this->getPlaylists();

        $cards = '';

        foreach ($playlists as $playlist) {
            $id = (int) $playlist['id'];
            $nama = htmlspecialchars($playlist['nama_playlist']);
            $deskripsi = htmlspecialchars($playlist['deskripsi']);
            $tanggal = htmlspecialchars($playlist['tanggal_dibuat']);

            $cards .= "
                <div class='playlist-card'>
                    <div class='card-icon'>♫</div>
                    <h3>$nama</h3>
                    <p>$deskripsi</p>
                    <br>
                    <p>Created: $tanggal</p>
                    <br>
                    <a href='index.php?page=playlists&action=edit&id=$id'
                       class='btn btn-edit'>Edit</a>
                    <a href='index.php?page=playlists&action=delete&id=$id'
                       class='btn btn-delete'
                       onclick='return confirm(\"Hapus playlist ini?\")'>Hapus</a>
                </div>
            ";
        }

        $html = file_get_contents(
            __DIR__ . '/../Views/playlists.html'
        );

        $html = str_replace(
            '{{TOTAL_DATA}}',
            count($playlists),
            $html
        );

        $html = str_replace(
            '{{PLAYLIST_CARDS}}',
            $cards,
            $html
        );

        return $html;
    }
}
