<?php
class Journal
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    // Mengambil semua data journal beserta nama mood
    public function getAll(): array
    {
        $query = "SELECT journals.*, moods.nama_mood
                  FROM journals
                  JOIN moods ON journals.mood_id = moods.id
                  ORDER BY journals.id ASC";

        $stmt = $this->db->prepare($query);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Mengambil journal berdasarkan ID
    public function getById(int $id): array|false
    {
        $query = "SELECT * FROM journals WHERE id = :id";

        $stmt = $this->db->prepare($query);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch();
    }

    // Menambahkan journal
    public function create(array $data): bool
    {
        $query = "INSERT INTO journals
                  (judul, cerita, mood_id, tanggal)
                  VALUES
                  (:judul, :cerita, :mood_id, :tanggal)";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            'judul' => $data['judul'],
            'cerita' => $data['cerita'],
            'mood_id' => $data['mood_id'],
            'tanggal' => $data['tanggal']
        ]);
    }

    // Mengubah journal
    public function update(int $id, array $data): bool
    {
        $query = "UPDATE journals SET
                  judul = :judul,
                  cerita = :cerita,
                  mood_id = :mood_id,
                  tanggal = :tanggal
                  WHERE id = :id";

        $stmt = $this->db->prepare($query);

        return $stmt->execute([
            'id' => $id,
            'judul' => $data['judul'],
            'cerita' => $data['cerita'],
            'mood_id' => $data['mood_id'],
            'tanggal' => $data['tanggal']
        ]);
    }

    // Menghapus journal
    public function delete(int $id): bool
    {
        $query = "DELETE FROM journals WHERE id = :id";

        $stmt = $this->db->prepare($query);
        return $stmt->execute(['id' => $id]);
    }
}
?>