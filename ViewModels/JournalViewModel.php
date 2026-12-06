
<?php
require_once __DIR__ . '/../Models/Journal.php';

class JournalViewModel
{
    private Journal $journalModel;

    public function __construct(PDO $db)
    {
        $this->journalModel = new Journal($db);
    }

    // Mengambil seluruh data journal
    public function getJournals(): array
    {
        return $this->journalModel->getAll();
    }

    // Mengambil satu journal berdasarkan ID
    public function getJournalById(int $id): array|false
    {
        return $this->journalModel->getById($id);
    }

    // Menambahkan journal
    public function addJournal(array $data): bool
    {
        return $this->journalModel->create($data);
    }

    // Mengubah journal
    public function editJournal(int $id, array $data): bool
    {
        return $this->journalModel->update($id, $data);
    }

    // Menghapus journal
    public function removeJournal(int $id): bool
    {
        return $this->journalModel->delete($id);
    }

    // Menghubungkan data journal dengan HTML
    public function render(): string
    {
        $journals = $this->getJournals();

        $cards = '';

        foreach ($journals as $journal) {
            $id = (int) $journal['id'];
            $judul = htmlspecialchars($journal['judul']);
            $cerita = htmlspecialchars($journal['cerita']);
            $mood = htmlspecialchars($journal['nama_mood']);
            $tanggal = htmlspecialchars($journal['tanggal']);

            $cards .= "
                <div class='journal-card'>
                    <p class='eyebrow'>$tanggal</p>
                    <h3>$judul</h3>
                    <p>$cerita</p>
                    <br>
                    <span class='count-badge'>♡ $mood</span>
                    <br><br>
                    <a href='index.php?page=journals&action=edit&id=$id'
                       class='btn btn-edit'>Edit</a>
                    <a href='index.php?page=journals&action=delete&id=$id'
                       class='btn btn-delete'
                       onclick='return confirm(\"Hapus journal ini?\")'>Hapus</a>
                </div>
            ";
        }

        $html = file_get_contents(
            __DIR__ . '/../Views/journals.html'
        );

        $html = str_replace(
            '{{TOTAL_DATA}}',
            count($journals),
            $html
        );

        $html = str_replace(
            '{{JOURNAL_CARDS}}',
            $cards,
            $html
        );

        return $html;
    }
}
