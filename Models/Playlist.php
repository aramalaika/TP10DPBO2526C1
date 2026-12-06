<?php
class Playlist
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil semua playlist
    public function getAll(): array
    {
        $query = "SELECT * FROM playlists ORDER BY id ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Mengambil playlist berdasarkan ID
    public function getById(int $id): array|false
    {
        $query = "SELECT * FROM playlists WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Menambahkan playlist
    public function create(array $data): bool
    {
        $query = "INSERT INTO playlists
                  (nama_playlist, deskripsi, tanggal_dibuat)
                  VALUES
                  (:nama_playlist, :deskripsi, :tanggal_dibuat)";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            'nama_playlist' => $data['nama_playlist'],
            'deskripsi' => $data['deskripsi'],
            'tanggal_dibuat' => $data['tanggal_dibuat']
        ]);
    }

    // Mengubah playlist
    public function update(int $id, array $data): bool
    {
        $query = "UPDATE playlists SET
                  nama_playlist = :nama_playlist,
                  deskripsi = :deskripsi,
                  tanggal_dibuat = :tanggal_dibuat
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            'id' => $id,
            'nama_playlist' => $data['nama_playlist'],
            'deskripsi' => $data['deskripsi'],
            'tanggal_dibuat' => $data['tanggal_dibuat']
        ]);
    }

    // Menghapus playlist
    public function delete(int $id): bool
    {
        $query = "DELETE FROM playlists WHERE id = :id";

        $stmt = $this->db->prepare($query);
        return $stmt->execute(['id' => $id]);
    }
}
?>