<?php
class DB extends SQLite3 {
    function __construct() {
        $this->open('db/gregor.db');
    }
}

$db = new DB();

if (!$db) {
    die("Connection failed: " . $db->lastErrorMsg());
}

$query = "
CREATE TABLE IF NOT EXISTS chants (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    description TEXT,
    audio_file TEXT NOT NULL,
    gabc_file TEXT NOT NULL
);
";

$db->exec($query);

// Sample data
$chants = [
    [
        'title' => 'Kyrie Eleison',
        'description' => 'A fundamental prayer of petition from the Mass.',
        'audio_file' => 'kyrie.mp3',
        'gabc_file' => 'kyrie.gabc'
    ],
    [
        'title' => 'Gloria in excelsis Deo',
        'description' => 'The "Greater Doxology" or "Angelic Hymn".',
        'audio_file' => 'gloria.mp3',
        'gabc_file' => 'gloria.gabc'
    ],
    [
        'title' => 'Credo',
        'description' => 'The Nicene Creed, a profession of faith.',
        'audio_file' => 'credo.mp3',
        'gabc_file' => 'credo.gabc'
    ],
    [
        'title' => 'Sanctus',
        'description' => 'A hymn of praise from the Mass.',
        'audio_file' => 'sanctus.mp3',
        'gabc_file' => 'sanctus.gabc'
    ],
    [
        'title' => 'Agnus Dei',
        'description' => 'A litany prayer to Christ as the "Lamb of God".',
        'audio_file' => 'agnus_dei.mp3',
        'gabc_file' => 'agnus_dei.gabc'
    ]
];

$stmt = $db->prepare('INSERT INTO chants (title, description, audio_file, gabc_file) VALUES (:title, :description, :audio_file, :gabc_file)');

foreach ($chants as $chant) {
    // Check if chant already exists
    $checkStmt = $db->prepare('SELECT COUNT(*) as count FROM chants WHERE title = :title');
    $checkStmt->bindValue(':title', $chant['title'], SQLITE3_TEXT);
    $result = $checkStmt->execute()->fetchArray(SQLITE3_ASSOC);

    if ($result['count'] == 0) {
        $stmt->bindValue(':title', $chant['title'], SQLITE3_TEXT);
        $stmt->bindValue(':description', $chant['description'], SQLITE3_TEXT);
        $stmt->bindValue(':audio_file', 'assets/chants/' . $chant['audio_file'], SQLITE3_TEXT);
        $stmt->bindValue(':gabc_file', 'assets/gabc/' . $chant['gabc_file'], SQLITE3_TEXT);
        $stmt->execute();
    }
}
?>
