<?php
class MemoryCache implements CacheInterface {
  protected array $cache = [];
  protected array $expiry = [];

  public function get(string $key): mixed {
    if (!$this->has($key)) {
      return null;
    }
    return $this->cache[$key];
  }

  public function set(string $key, mixed $value, int $ttl = 3600): bool {
    $this->cache[$key] = $value;
    $this->expiry[$key] = time() + $ttl;
    return true;
  }

  public function delete(string $key): bool
  {
    unset($this->cache[$key], $this->expiry[$key]);
    return true;
  }

  public function clear(): bool
  {
    $this->cache = [];
    $this->cache = [];
    return true;
  }

  public function has(string $key): bool
  {
    return isset($this->cache[$key]) && $this->expiry[$key] > time();
  }
}