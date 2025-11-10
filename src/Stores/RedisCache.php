<?php
class RedisCache implements CacheInterface {
  protected \Redis $redis;
  public function __construct(\Redis $redis)
  {
    $this->redis = $redis;
  }

  public function get(string $key): mixed 
  {
    $value = $this->redis->get($key);
    return $value !== false ? unserialize($value) : null;
  }

  public function set(string $key, mixed $value, int $ttl = 3600): bool 
  {
    return $this->redis->setex($key, $ttl, serialize($value));
  }

  public function delete(string $key): bool
  {
    return $this->redis->del($key);
  }

  public function clear(): bool
  {
    return $this->redis->flushDB();
  }

  public function has(string $key): bool
  {
    return $this->redis->exists($key);
  }
}