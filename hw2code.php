<?php

interface IStorage
{
    public function add(string $key, mixed $data): void;
    public function remove(string $key): void;
    public function contains(string $key): bool;
    public function get(string $key): mixed;
}

class Storage implements IStorage, JsonSerializable {
    private array $storage = [];

    public function add(string $key, mixed $data): void
    {
        $this->storage[$key] = $data;
    }
    public function remove(string $key): void
    {
        unset($this->storage[$key]);
    }
    public function contains(string $key): bool
    {
        return array_key_exists($key, $this->storage);
    }
    public function get(string $key): mixed
    {
        return $this->contains($key) ? $this->storage[$key] : null;
    }

    public function jsonSerialize(): mixed
    {
        return $this->storage;
    }
}

class Animal implements JsonSerializable {
    public $name;
    public $health;
    public $alive;
    protected $power;

    public function __construct(string $name, int $health, int $power){
        $this->name = $name;
        $this->health = $health;
        $this->power = $power;
        $this->alive = true;
    }

    public function calcDamage(){
        return $this->power * (mt_rand(100, 300) / 200);
    }

    public function applyDamage(int $damage){
        $this->health -= $damage;

        if($this->health <= 0){
            $this->health = 0;
            $this->alive = false;
        }
    }

    public function jsonSerialize(): mixed
    {
        return [
            'type'     => 'Animal',
            'name'     => $this->name,
            'health'   => $this->health,
            'is_alive' => $this->alive,
        ];
    }
}

class JSONLogger {
    protected array $objects = [];

    public function addObject($obj) : void{
        if ($obj instanceof JsonSerializable) {
            $this->objects[] = $obj;
        }
    }

    public function log(string $betweenLogs = ',') : string{
        $logs = array_map(function($obj){
            return json_encode($obj->jsonSerialize(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $this->objects);

        return implode($betweenLogs, $logs);
    }
}

$a1          = new Animal('Murzik', 20, 5);
$a2          = new Animal('Bobik', 30, 3);
$gameStorage = new Storage();
$gameStorage->add('test', mt_rand(1, 10));

$logger = new JSONLogger();
$logger->addObject($a1);
$logger->addObject($a2);
$logger->addObject($gameStorage);

echo $logger->log('<br>') . '<hr>';

$a2->applyDamage( (int)$a1->calcDamage() );
$gameStorage->add('other', mt_rand(1, 10));

echo $logger->log('<br>');