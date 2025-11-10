<?php
class DatabaseCache implements CacheInterface {

  public function __construct(protected \PDO $pdo){}

  public function get(string $key): mixed
  {
    $stmt = $this->pdo->prepare("SELECT value, expires_at FROM cache WHERE `key` = :key");
    $stmt->execute(['key' => $key]);
    $row = $stmt->fetch(\PDO::FETCH_ASSOC);

    if ($row && $row['expires_at'] > time()) {
      return unserialize($row['value']);
    }
    return null;
  }

  public function set(string $key, mixed $value, int $ttl = 3600) : bool 
  {
    $expires = time() + $ttl;
    $stmt = $this->pdo->prepare(
      "INSERT INTO cache (`key`, value, expires_at) VALUES (:key, :value, :expires) ON DUPLICATE KEY UPDATE value = :value, expires_at = :expires"
    );
    return $stmt->execute([
      'key' => $key,
      'value' => serialize($value),
      'expires' => $expires
    ]);
  }

  public function delete(string $key): bool
  {
    $stmt = $this->pdo->prepare("DELETE FROM cache WHERE `key` = :key");
    return $stmt->execute(['key' => $key]);
  }

  public function clear(): bool
  {
    $stmt = $this->pdo->prepare("DELETE FROM cache");
    return $stmt->execute();
  }

  public function has(string $key): bool {
    $stmt = $this->pdo->prepare("SELECT 1 FROM cache WHERE `key` = :key AND expires_at > :now");
    $stmt->execute(['key' => $key, 'now' => time()]);
    return (bool)$stmt->fetchColumn();
  }
}