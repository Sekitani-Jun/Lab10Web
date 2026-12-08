<?php

class Database
{
    protected mysqli $conn;

    // Whitelist nama tabel dan kolom untuk mencegah SQL injection pada identifier
    private array $allowedTables = ['data_barang', 'users', 'artikel', 'kategori'];
    private array $allowedColumns = [
        'data_barang' => ['id_barang', 'kategori', 'nama', 'gambar', 'harga_beli', 'harga_jual', 'stok'],
        'users'       => ['id', 'nama', 'email', 'password_hash', 'role'],
        'artikel'     => ['id', 'judul', 'kategori', 'status', 'tag', 'isi'],
        'kategori'    => ['id', 'nama_kategori', 'keterangan'],
    ];

    public function __construct()
    {
        $config = require ROOT_PATH . '/config/database.php';

        $this->conn = new mysqli(
            $config['host'],
            $config['username'],
            $config['password'],
            $config['db_name']
        );

        if ($this->conn->connect_error) {
            error_log('Koneksi database gagal: ' . $this->conn->connect_error);
            throw new RuntimeException('Koneksi ke server database gagal.');
        }

        $this->conn->set_charset('utf8mb4');
    }

    private function validateIdentifier(string $table, array $columns = []): void
    {
        if (!in_array($table, $this->allowedTables, true)) {
            throw new InvalidArgumentException("Tabel '{$table}' tidak diizinkan.");
        }

        foreach ($columns as $col) {
            if (!in_array($col, $this->allowedColumns[$table], true)) {
                throw new InvalidArgumentException("Kolom '{$col}' tidak valid untuk tabel '{$table}'.");
            }
        }
    }

    private function detectParamTypes(array $values): string
    {
        $types = '';
        foreach ($values as $val) {
            if (is_int($val)) {
                $types .= 'i';
            } elseif (is_float($val)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
        }
        return $types;
    }

    public function query(string $sql)
    {
        return $this->conn->query($sql);
    }

    public function getAll(string $table, string $orderBy = ''): array
    {
        $this->validateIdentifier($table);
        $sql = "SELECT * FROM `{$table}`";

        if ($orderBy !== '') {
            $parts = explode(' ', trim($orderBy));
            $col   = $parts[0];
            $dir   = (isset($parts[1]) && strtoupper($parts[1]) === 'ASC') ? 'ASC' : 'DESC';
            $this->validateIdentifier($table, [$col]);
            $sql .= " ORDER BY `{$col}` {$dir}";
        }

        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getById(string $table, string $pkColumn, int $id): ?array
    {
        $this->validateIdentifier($table, [$pkColumn]);
        $stmt = $this->conn->prepare("SELECT * FROM `{$table}` WHERE `{$pkColumn}` = ? LIMIT 1");
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $row    = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        return $row ?: null;
    }

    public function insert(string $table, array $data): bool
    {
        $columns = array_keys($data);
        $this->validateIdentifier($table, $columns);

        $colList      = implode(', ', array_map(fn($c) => "`{$c}`", $columns));
        $placeholders = implode(', ', array_fill(0, count($columns), '?'));
        $values       = array_values($data);
        $types        = $this->detectParamTypes($values);

        $stmt = $this->conn->prepare("INSERT INTO `{$table}` ({$colList}) VALUES ({$placeholders})");
        $stmt->bind_param($types, ...$values);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function update(string $table, array $data, string $pkColumn, int $id): bool
    {
        $columns = array_keys($data);
        $this->validateIdentifier($table, array_merge($columns, [$pkColumn]));

        $setClause = implode(', ', array_map(fn($c) => "`{$c}` = ?", $columns));
        $values    = array_values($data);
        $values[]  = $id;
        $types     = $this->detectParamTypes($values);

        $stmt = $this->conn->prepare("UPDATE `{$table}` SET {$setClause} WHERE `{$pkColumn}` = ?");
        $stmt->bind_param($types, ...$values);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }

    public function delete(string $table, string $pkColumn, int $id): bool
    {
        $this->validateIdentifier($table, [$pkColumn]);
        $stmt = $this->conn->prepare("DELETE FROM `{$table}` WHERE `{$pkColumn}` = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();

        $affected = $stmt->affected_rows > 0;
        $stmt->close();

        return $affected;
    }

    /* Method Khusus Latihan 3 & Integrasi Form-Database (Tabel users) */
    public function getAllUsers(): array
    {
        return $this->getAll('users', 'id DESC');
    }

    public function insertUser(string $nama, string $email): bool
    {
        return $this->insert('users', [
            'nama'  => $nama,
            'email' => $email,
        ]);
    }

    public function deleteUser(int $id): bool
    {
        return $this->delete('users', 'id', $id);
    }

    /* Method Khusus Latihan Pengayaan C (Tabel artikel) */
    public function getAllArtikel(): array
    {
        return $this->getAll('artikel', 'id DESC');
    }

    public function insertArtikel(array $data): bool
    {
        return $this->insert('artikel', $data);
    }

    public function updateArtikel(int $id, array $data): bool
    {
        return $this->update('artikel', $data, 'id', $id);
    }

    public function deleteArtikel(int $id): bool
    {
        return $this->delete('artikel', 'id', $id);
    }

    public function close(): void
    {
        if (isset($this->conn)) {
            $this->conn->close();
        }
    }
    public function findUserByEmail(string $email): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user   = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        return $user ?: null;
    }
    public function registerUser(string $nama, string $email, string $passwordHash): bool
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok;
    }
}
