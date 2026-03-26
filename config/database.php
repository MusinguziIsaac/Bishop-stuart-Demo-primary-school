<?php

define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'school_db');

class DatabaseClient {
    private $pdo;

    public function __construct($useServiceKey = false) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";charset=utf8mb4;dbname=" . DB_NAME;
            $this->pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (\PDOException $e) {
            die("Database Connection Error: " . $e->getMessage() . "<br><br>Make sure MySQL is running in XAMPP and you have imported the 'config/mysql_database_setup.sql' file.");
        }
    }

    
    private function resolveTable(string $table): string {
        $map = ['profiles' => 'users'];
        return $map[$table] ?? $table;
    }


    private function parseQuery($query) {
        if (empty($query)) return ['', []];
        $params   = [];
        $clauses  = [];
        $order    = '';
        $limit    = '';

        $parts = explode('&', $query);
        foreach ($parts as $part) {
            $kv = explode('=', $part, 2);
            if (count($kv) !== 2) continue;

            $key = urldecode($kv[0]);
            $val = urldecode($kv[1]);

            if ($key === 'order') {
                $orderParts = explode('.', $val);
                $col = $orderParts[0] ?? 'id';
                $dir = strtoupper($orderParts[1] ?? 'ASC');
                if (!in_array($dir, ['ASC', 'DESC'])) $dir = 'ASC';
                $order = " ORDER BY `$col` $dir";
            } elseif ($key === 'limit') {
                $limit = " LIMIT " . (int)$val;
            } else {
                // Support: field=eq.value, field=is.true, field=is.false
                if (preg_match('/^(eq|is)\.(.+)$/', $val, $m)) {
                    $v = $m[2];
                    if ($v === 'true')  $v = 1;
                    if ($v === 'false') $v = 0;
                    $clauses[] = "`$key` = ?";
                    $params[]  = $v;
                }
            }
        }

        $sql = '';
        if (!empty($clauses)) {
            $sql = " WHERE " . implode(' AND ', $clauses);
        }

        return [$sql . $order . $limit, $params];
    }

    public function select($table, $select = '*', $query = '') {
        $table = $this->resolveTable($table);

        if ($select === '*') {
            $selectStr = '*';
        } else {
            $cols = array_map('trim', explode(',', $select));
            $selectStr = '`' . implode('`,`', $cols) . '`';
        }

        list($whereSql, $params) = $this->parseQuery($query);

        try {
            $stmt = $this->pdo->prepare("SELECT $selectStr FROM `$table` $whereSql");
            $stmt->execute($params);
            $data = $stmt->fetchAll();
            return ['status' => 200, 'data' => $data];
        } catch (Exception $e) {
            error_log('DB select error: ' . $e->getMessage());
            return ['status' => 500, 'error' => $e->getMessage()];
        }
    }

    public function insert($table, $data) {
        $table  = $this->resolveTable($table);
        $fields = array_keys($data);
        $placeholders = implode(',', array_fill(0, count($fields), '?'));
        $columns      = '`' . implode('`,`', $fields) . '`';
        $values       = array_values($data);

        // Convert booleans for MySQL
        $values = array_map(fn($v) => is_bool($v) ? (int)$v : $v, $values);

        try {
            $stmt = $this->pdo->prepare("INSERT INTO `$table` ($columns) VALUES ($placeholders)");
            $stmt->execute($values);
            $id = $this->pdo->lastInsertId();
            $data['id'] = $id;
            return ['status' => 201, 'data' => [$data]];
        } catch (Exception $e) {
            error_log('DB insert error: ' . $e->getMessage());
            return ['status' => 500, 'error' => $e->getMessage()];
        }
    }

    public function update($table, $data, $query = '') {
        $table = $this->resolveTable($table);
        list($whereSql, $params) = $this->parseQuery($query);
        if (empty($whereSql)) return ['status' => 400, 'error' => 'Update requires a query condition.'];

        $setParts  = [];
        $setParams = [];
        foreach ($data as $k => $v) {
            $setParts[]  = "`$k` = ?";
            $setParams[] = is_bool($v) ? (int)$v : $v;
        }
        $setStr = implode(', ', $setParts);
        $finalParams = array_merge($setParams, $params);

        try {
            $stmt = $this->pdo->prepare("UPDATE `$table` SET $setStr $whereSql");
            $stmt->execute($finalParams);
            return ['status' => 200];
        } catch (Exception $e) {
            error_log('DB update error: ' . $e->getMessage());
            return ['status' => 500, 'error' => $e->getMessage()];
        }
    }

    public function delete($table, $query = '') {
        $table = $this->resolveTable($table);
        list($whereSql, $params) = $this->parseQuery($query);
        if (empty($whereSql)) return ['status' => 400, 'error' => 'Delete requires a query condition.'];

        try {
            $stmt = $this->pdo->prepare("DELETE FROM `$table` $whereSql");
            $stmt->execute($params);
            return ['status' => 200];
        } catch (Exception $e) {
            error_log('DB delete error: ' . $e->getMessage());
            return ['status' => 500, 'error' => $e->getMessage()];
        }
    }

    public function signIn($email, $password) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                return ['status' => 200, 'data' => [
                    'access_token' => bin2hex(random_bytes(32)),
                    'user'         => [
                        'id'        => $user['id'],
                        'email'     => $user['email'],
                        'role'      => $user['role'],
                        'full_name' => $user['full_name'],
                    ]
                ]];
            }
            return ['status' => 400, 'data' => ['error_description' => 'Invalid email or password.']];
        } catch (Exception $e) {
            return ['status' => 500, 'error' => $e->getMessage()];
        }
    }

    public function signUp($email, $password, $metaData = []) {
        try {
            $stmt = $this->pdo->prepare("SELECT id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                return ['status' => 400, 'data' => ['error_description' => 'Email already registered.']];
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $name = $metaData['full_name'] ?? '';
            $role = $metaData['role'] ?? 'parent';

            $stmt = $this->pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $email, $hash, $role]);

            $id = $this->pdo->lastInsertId();
            return ['status' => 201, 'data' => ['id' => $id]];
        } catch (Exception $e) {
            return ['status' => 500, 'error' => $e->getMessage()];
        }
    }

    public function uploadFile($bucket, $path, $localFilePath, $mimeType) {
        // Local file storage fallback - file is already moved to /uploads/
        return ['status' => 200, 'url' => '/uploads/' . $bucket . '/' . basename($path)];
    }
}
