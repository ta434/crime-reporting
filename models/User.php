<?php
declare(strict_types=1);
require_once __DIR__.'/../helpers/Database.php';

final class User
{
    public function findByEmail(string $email): ?array { $st=Database::connection()->prepare('SELECT * FROM users WHERE email=? LIMIT 1'); $st->execute([$email]); $row=$st->fetch(); return $row ?: null; }
    public function find(int $id): ?array { $st=Database::connection()->prepare('SELECT * FROM users WHERE id=?'); $st->execute([$id]); $row=$st->fetch(); return $row ?: null; }
    public function register(string $name,string $email,string $phone,string $password): int { $db=Database::connection(); $st=$db->prepare('INSERT INTO users(name,email,phone,password_hash,role,status) VALUES(?,?,?,?,\'citizen\',\'active\')'); $st->execute([$name,$email,$phone,password_hash($password,PASSWORD_BCRYPT,['cost'=>12])]); return (int)$db->lastInsertId(); }
    public function all(): array { return Database::connection()->query("SELECT u.*,s.name station_name FROM users u LEFT JOIN police_stations s ON s.id=u.station_id ORDER BY u.created_at DESC")->fetchAll(); }
    public function updateRole(int $id,string $role,string $status,?int $stationId): bool { $st=Database::connection()->prepare('UPDATE users SET role=?,status=?,station_id=? WHERE id=?'); return $st->execute([$role,$status,$stationId,$id]); }
}
