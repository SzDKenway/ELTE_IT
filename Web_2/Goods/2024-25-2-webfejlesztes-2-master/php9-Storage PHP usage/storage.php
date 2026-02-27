/**
 * IFileIO interfész
 * Fájlba történő adatmentés és -betöltés metódusait definiálja.
 *
 * Absztrakt FileIO osztály
 * Megvalósítja az IFileIO-t, és alapvető fájl létezés- és jogosultságellenőrzést biztosít.
 *
 * @property string $filepath Az IO műveletekhez használt fájl valós elérési útja.
 * @method __construct(string $filename) Inicializálja a fájl IO objektumot, és ellenőrzi a fájl létezését és elérhetőségét.
 *
 * JsonIO osztály
 * Adatok olvasása és írása JSON formátumban.
 *
 * @property bool $assoc Meghatározza, hogy a JSON adat asszociatív tömbként térjen-e vissza.
 * @method __construct(string $filename, bool $assoc = true) Inicializálja a JSON IO objektumot.
 * @method mixed load() JSON adat betöltése és dekódolása a fájlból.
 * @method void save($data) Adat kódolása és mentése JSON-ként a fájlba.
 * @method mixed load_from_file(string $filename, bool $array_result = false, $default_data = []) JSON adat betöltése adott fájlból, tömb/objektum eredmény és alapértelmezett adat lehetőséggel.
 * @method void save_to_file(string $filename, $data) Adat mentése JSON-ként adott fájlba.
 *
 * SerializeIO osztály
 * Adatok olvasása és írása PHP szerializációval.
 *
 * @method mixed load() Adat betöltése és deszerializálása a fájlból.
 * @method void save($data) Adat szerializálása és mentése a fájlba.
 * @method mixed load_from_file(string $filename, bool $array_result = false, $default_data = []) Szerializált adat betöltése adott fájlból, tömb/objektum eredmény és alapértelmezett adat lehetőséggel.
 * @method void save_to_file(string $filename, $data) Adat mentése szerializált formában adott fájlba.
 *
 * IStorage interfész
 * CRUD és tömeges műveletek definiálása egy tárolórendszerhez.
 *
 * @method string add($record) Új rekord hozzáadása és egyedi azonosítójának visszaadása.
 * @method mixed findById(string $id) Rekord keresése egyedi azonosító alapján.
 * @method array findAll(array $params = []) Minden rekord keresése adott paraméterek alapján.
 * @method mixed findOne(array $params = []) Első rekord keresése adott paraméterek alapján.
 * @method void update(string $id, $record) Rekord frissítése azonosító alapján.
 * @method void delete(string $id) Rekord törlése azonosító alapján.
 * @method array findMany(callable $condition) Minden rekord keresése egyedi feltétel alapján.
 * @method void updateMany(callable $condition, callable $updater) Minden rekord frissítése feltétel és frissítő függvény alapján.
 * @method void deleteMany(callable $condition) Minden rekord törlése feltétel alapján.
 * 
 * Storage osztály
 * IStorage megvalósítása, amely memóriában kezeli a rekordokat, és IFileIO implementációval tárolja azokat.
 *
 * @property array $contents A rekordok memóriabeli tárolása.
 * @property IFileIO $io Az állandó tárolást végző fájl IO kezelő.
 * @method __construct(IFileIO $io) Inicializálja a tárolót, és betölti a meglévő rekordokat.
 * @method __destruct() Rekordok mentése az állandó tárolóba a destruktorban.
 * @method string add($record) Új rekord hozzáadása és egyedi azonosítójának visszaadása.
 * @method mixed findById(string $id) Rekord keresése egyedi azonosító alapján.
 * @method array findAll(array $params = []) Minden rekord keresése adott paraméterek alapján.
 * @method mixed findOne(array $params = []) Első rekord keresése adott paraméterek alapján.
 * @method void update(string $id, $record) Rekord frissítése azonosító alapján.
 * @method void delete(string $id) Rekord törlése azonosító alapján.
 * @method array findMany(callable $condition) Minden rekord keresése egyedi feltétel alapján.
 * @method void updateMany(callable $condition, callable $updater) Minden rekord frissítése feltétel és frissítő függvény alapján.
 * @method void deleteMany(callable $condition) Minden rekord törlése feltétel alapján.
 * @method array query($condition) Alias a findMany-hez.
 */
<?php
interface IFileIO
{
    public function save($data);
    public function load();
}

abstract class FileIO implements IFileIO
{
    protected $filepath;

    public function __construct($filename)
    {
        if (!file_exists(filename: $filename)) {
            if (false === @file_put_contents(filename: $filename, data: '')) {
                throw new Exception(message: "Cannot create data source {$filename}.");
            }
        }
        if (!is_readable(filename: $filename) || !is_writable(filename: $filename)) {
            throw new Exception(message: "Data source {$filename} is not readable or writable.");
        }
        $this->filepath = realpath(path: $filename);
    }
}

class JsonIO extends FileIO
{
    private $assoc;

    public function __construct($filename, $assoc = true)
    {
        parent::__construct(filename: $filename);
        $this->assoc = $assoc;
    }

    public function load(): mixed
    {
        $file_content = file_get_contents(filename: $this->filepath);
        return json_decode(json: $file_content, associative: $this->assoc) ?: [];
    }

    public function save($data): void
    {
        $json_content = json_encode(value: $data, flags: JSON_PRETTY_PRINT);
        file_put_contents(filename: $this->filepath, data: $json_content);
    }

    public function load_from_file(string $filename, bool $array_result = false, $default_data = []): mixed
    {
        if (!file_exists(filename: $filename)) {
            return $default_data;
        }
        $file_content = file_get_contents(filename: $filename);
        $result = json_decode(json: $file_content, associative: $array_result);
        return $result !== null ? $result : $default_data;
    }

    public function save_to_file(string $filename, $data): void
    {
        $json_content = json_encode(value: $data, flags: JSON_PRETTY_PRINT);
        file_put_contents(filename: $filename, data: $json_content);
    }
}

class SerializeIO extends FileIO
{
    public function load(): mixed
    {
        $file_content = file_get_contents(filename: $this->filepath);
        return unserialize(data: $file_content) ?: [];
    }

    public function save($data): void
    {
        $serialized_content = serialize(value: $data);
        file_put_contents(filename: $this->filepath, data: $serialized_content);
    }

    public function load_from_file(string $filename, bool $array_result = false, $default_data = []): mixed
    {
        if (!file_exists(filename: $filename)) {
            return $default_data;
        }
        $file_content = file_get_contents(filename: $filename);
        $result = unserialize(data: $file_content);
        if ($array_result && is_object(value: $result)) {
            $result = (array)$result;
        }
        return $result !== false && $result !== null ? $result : $default_data;
    }

    public function save_to_file(string $filename, $data): void
    {
        $serialized_content = serialize(value: $data);
        file_put_contents(filename: $filename, data: $serialized_content);
    }
}

interface IStorage
{
    public function add($record): string;
    public function findById(string $id);
    public function findAll(array $params = []);
    public function findOne(array $params = []);
    public function update(string $id, $record);
    public function delete(string $id);

    public function findMany(callable $condition);
    public function updateMany(callable $condition, callable $updater);
    public function deleteMany(callable $condition);
}

class Storage implements IStorage
{
    protected $contents;
    protected $io;

    public function __construct(IFileIO $io)
    {
        $this->io = $io;
        $this->contents = (array)$this->io->load();
    }

    public function __destruct()
    {
        try {
            $this->io->save($this->contents);
        } catch (Exception $e) {
            error_log(message: "Failed to save data on destruction: " . $e->getMessage());
        }
    }

    public function add($record): string
    {
        $id = uniqid(prefix: '', more_entropy: true);
        if (is_array(value: $record)) {
            $record['id'] = $id;
        } elseif (is_object(value: $record)) {
            $record->id = $id;
        }
        $this->contents[$id] = $record;
        return $id;
    }

    public function findById(string $id): mixed
    {
        return $this->contents[$id] ?? null;
    }

    public function findAll(array $params = []): array
    {
        return array_filter(array: $this->contents, callback: function ($item) use ($params): bool {
            foreach ($params as $key => $value) {
                if (((array)$item)[$key] !== $value) {
                    return false;
                }
            }
            return true;
        });
    }

    public function findOne(array $params = []): mixed
    {
        $found_items = $this->findAll(params: $params);
        $first_index = array_key_first(array: $found_items);
        return $first_index !== null ? $found_items[$first_index] : null;
    }

    public function update(string $id, $record): void
    {
        if (is_array(value: $record)) {
            $record['id'] = $id;
        } elseif (is_object(value: $record)) {
            $record->id = $id;
        }
        $this->contents[$id] = $record;
    }

    public function delete(string $id): void
    {
        unset($this->contents[$id]);
    }

    public function findMany(callable $condition): array
    {
        return array_filter(array: $this->contents, callback: $condition);
    }

    public function updateMany(callable $condition, callable $updater): void
    {
        array_walk(array:$this->contents, callback: function (&$item) use ($condition, $updater): void {
            if ($condition($item)) {
                $updater($item);
            }
        });
    }

    public function deleteMany(callable $condition): void
    {
        $this->contents = array_filter(array: $this->contents, callback: fn($item): bool => !$condition($item));
    }

    public function query($condition): array
    {
        return $this->findMany(condition: $condition);
    }
}
