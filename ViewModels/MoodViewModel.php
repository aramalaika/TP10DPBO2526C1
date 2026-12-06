
<?php
require_once __DIR__ . '/../Models/Mood.php';

class MoodViewModel
{
    private Mood $moodModel;

    public function __construct(PDO $db)
    {
        $this->moodModel = new Mood($db);
    }

    public function getMoods(): array
    {
        return $this->moodModel->getAll();
    }

    // Mengambil satu mood berdasarkan ID
    public function getMoodById(int $id): array|false
    {
        return $this->moodModel->getById($id);
    }

    public function addMood(array $data): bool
    {
        return $this->moodModel->create($data);
    }

    public function editMood(int $id, array $data): bool
    {
        return $this->moodModel->update($id, $data);
    }

    public function removeMood(int $id): bool
    {
        return $this->moodModel->delete($id);
    }

    public function render(): string
    {
        $moods = $this->getMoods();
        $cards = '';

        $icons = [
            'Happy' => '☀️',
            'Sad' => '🌧️',
            'Love' => '💗',
            'Calm' => '🌷',
            'Angry' => '🔥',
            'Lonely' => '🌙',
            'Dreamy' => '☁️'
        ];

        foreach ($moods as $mood) {
            $id = (int) $mood['id'];
            $nama = htmlspecialchars($mood['nama_mood']);
            $deskripsi = htmlspecialchars($mood['deskripsi']);

            $icon = $icons[$mood['nama_mood']] ?? '♡';

            $cards .= "
                <div class='mood-card'>
                    <div class='card-icon'>$icon</div>
                    <h3>$nama</h3>
                    <p>$deskripsi</p>

                    <div class='mood-actions'>
                        <a href='index.php?page=moods&action=edit&id=$id'
                           class='btn-secondary'>
                            Edit ♡
                        </a>

                        <a href='index.php?page=moods&action=delete&id=$id'
                           class='btn-delete'
                           onclick=\"return confirm('Are you sure you want to delete this mood?')\">
                            Delete
                        </a>
                    </div>
                </div>
            ";
        }

        $html = file_get_contents(
            __DIR__ . '/../Views/moods.html'
        );

        $html = str_replace(
            '{{TOTAL_DATA}}',
            count($moods),
            $html
        );

        $html = str_replace(
            '{{MOOD_CARDS}}',
            $cards,
            $html
        );

        return $html;
    }
}
?>
