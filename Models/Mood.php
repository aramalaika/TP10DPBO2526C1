<?php

class Mood
{
    private PDO $db;

    // Constructor
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // READ: Mengambil semua data mood
    public function getAll(): array
    {
        $query = "SELECT * FROM moods ORDER BY id ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // READ: Mengambil mood berdasarkan ID
    public function getById(int $id): array|false
    {
        $query = "SELECT * FROM moods WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // CREATE: Menambahkan mood
    public function create(array $data): bool
    {
        $query = "INSERT INTO moods (nama_mood, deskripsi)
                  VALUES (:nama_mood, :deskripsi)";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            'nama_mood' => $data['nama_mood'],
            'deskripsi' => $data['deskripsi']
        ]);
    }

    // UPDATE: Mengubah mood
    public function update(int $id, array $data): bool
    {
        $query = "UPDATE moods
                  SET nama_mood = :nama_mood,
                      deskripsi = :deskripsi
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            'id' => $id,
            'nama_mood' => $data['nama_mood'],
            'deskripsi' => $data['deskripsi']
        ]);
    }

    // DELETE: Menghapus mood
    public function delete(int $id): bool
    {
        $query = "DELETE FROM moods WHERE id = :id";
        $stmt = $this->db->prepare($query);

        return $stmt->execute(['id' => $id]);
    }
}

?>
