<?php
class PlaylistSong
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil semua data relasi playlist dan lagu
    public function getAll(): array
    {
        $query = "SELECT
                    ps.id,
                    ps.playlist_id,
                    ps.song_id,
                    p.nama_playlist,
                    s.judul,
                    s.artis
                  FROM playlist_songs ps
                  JOIN playlists p ON ps.playlist_id = p.id
                  JOIN songs s ON ps.song_id = s.id
                  ORDER BY ps.id ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Mengambil relasi berdasarkan ID
    public function getById(int $id): array|false
    {
        $query = "SELECT * FROM playlist_songs WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Menambahkan lagu ke playlist
    public function create(array $data): bool
    {
        $query = "INSERT INTO playlist_songs
                  (playlist_id, song_id)
                  VALUES
                  (:playlist_id, :song_id)";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            'playlist_id' => $data['playlist_id'],
            'song_id' => $data['song_id']
        ]);
    }

    // Mengubah lagu dalam playlist
    public function update(int $id, array $data): bool
    {
        $query = "UPDATE playlist_songs SET
                  playlist_id = :playlist_id,
                  song_id = :song_id
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            'id' => $id,
            'playlist_id' => $data['playlist_id'],
            'song_id' => $data['song_id']
        ]);
    }

    // Menghapus lagu dari playlist
    public function delete(int $id): bool
    {
        $query = "DELETE FROM playlist_songs WHERE id = :id";

        $stmt = $this->db->prepare($query);

        return $stmt->execute(['id' => $id]);
    }
}
?>
