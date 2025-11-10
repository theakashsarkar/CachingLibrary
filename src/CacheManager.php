<?php
class CacheManager
{
  public function __construct(protected CacheInterface $store){}
  public function getStore(): CacheInterface
  {
    return $this->store;
  }
  public function setStore(CacheInterface $store)
  {
    $this->store = $store;
  }
}