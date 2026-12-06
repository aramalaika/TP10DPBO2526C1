<?php

class Song
{
    private PDO $db;

    // Constructor
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // READ: Mengambil semua data lagu beserta nama mood
    public function getAll(): array
    {
        $query = "SELECT songs.*, moods.nama_mood
                  FROM songs
                  JOIN moods ON songs.mood_id = moods.id
                  ORDER BY songs.id ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // READ: Mengambil lagu berdasarkan ID
    public function getById(int $id): array|false
    {
        $query = "SELECT * FROM songs WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // CREATE: Menambahkan lagu
    public function create(array $data): bool
    {
        $query = "INSERT INTO songs
                  (judul, artis, album, genre, durasi, mood_id)
                  VALUES
                  (:judul, :artis, :album, :genre, :durasi, :mood_id)";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            'judul' => $data['judul'],
            'artis' => $data['artis'],
            'album' => $data['album'],
            'genre' => $data['genre'],
            'durasi' => $data['durasi'],
            'mood_id' => $data['mood_id']
        ]);
    }

    // UPDATE: Mengubah data lagu
    public function update(int $id, array $data): bool
    {
        $query = "UPDATE songs SET
                  judul = :judul,
                  artis = :artis,
                  album = :album,
                  genre = :genre,
                  durasi = :durasi,
                  mood_id = :mood_id
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            'id' => $id,
            'judul' => $data['judul'],
            'artis' => $data['artis'],
            'album' => $data['album'],
            'genre' => $data['genre'],
            'durasi' => $data['durasi'],
            'mood_id' => $data['mood_id']
        ]);
    }

    // DELETE: Menghapus lagu
    public function delete(int $id): bool
    {
        $query = "DELETE FROM songs WHERE id = :id";
        $stmt = $this->db->prepare($query);

        return $stmt->execute(['id' => $id]);
    }
}

?>
