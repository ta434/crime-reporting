<?php
declare(strict_types=1);
require_once __DIR__.'/../helpers/Database.php';
final class Station
{
 public function all(): array{return Database::connection()->query('SELECT * FROM police_stations ORDER BY name')->fetchAll();}
 public function create(array $d): bool{$st=Database::connection()->prepare('INSERT INTO police_stations(name,address,latitude,longitude,phone,email) VALUES(?,?,?,?,?,?)');return $st->execute([$d['name'],$d['address'],$d['latitude']?:null,$d['longitude']?:null,$d['phone'],$d['email']]);}
 public function update(int $id,array $d): bool{$st=Database::connection()->prepare('UPDATE police_stations SET name=?,address=?,latitude=?,longitude=?,phone=?,email=?,is_active=? WHERE id=?');return $st->execute([$d['name'],$d['address'],$d['latitude']?:null,$d['longitude']?:null,$d['phone'],$d['email'],$d['is_active'],$id]);}
 public function delete(int $id): bool{$st=Database::connection()->prepare('DELETE FROM police_stations WHERE id=?');return $st->execute([$id]);}
}
