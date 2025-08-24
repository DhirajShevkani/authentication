<?php

class QueryBuilder {
    private ?PDO $pdo = null;
    private ?PDOStatement $stmt = null;
    private string $table;

    protected array $whereConditions = [];// saves the query condition. The og condition is lost
    protected array $bindings = [];// saves the og where condition input by the user. Becoz hume query me daalna hoga
    protected int $offset = -1;
    protected int $numberOfRows = -1;

    public function __construct(DatabaseConnection $connection) {
        $this->pdo = $connection->getPdo();
    }

    /**
     * Executes any Raw DDL query passed to the function
     * @param $sql: DDL statement to be fired
     */

    public function executeDDL(string $sql) {
        return $this->pdo->exec($sql) !==false; //ye query execute kr k result tb return krega agr voh false erturn nhi krega tb
    }

    public function table(string $table): self {
        $this->table = $table;
        return $this;
    }

    public function insert(array $data): bool {
        $keys = array_keys($data);
        $fields = "`".implode("`, `",$keys) . "`";//create columnanmes as `columnname`,. 1st or last ` humne alg daale becoz impolde nhi daalta
        $placeholders = ":" . implode(", :", $keys);//create values(columnname) as :value . 1st humne alg daale becoz impolde nhi daalta
        $sql = "INSERT INTO {$this->table} ({$fields}) VALUES ({$placeholders});";
        $this->stmt = $this->pdo->prepare($sql);
        $data = $this->stmt->execute($data);
        $this->reset();
        return $data;
    }

    public function where(string $field, string $operator, string $value): self {
        $this->whereConditions[] = "`$field` $operator :$field";// query condition
        $this->bindings["$field"] = $value;// og condition
        
        return $this;
    }

    public function delete(): bool {
        $sql = "DELETE FROM `$this->table`" . $this->bindWhereClause();
        $this->stmt = $this->pdo->prepare($sql);
        $data = $this->stmt->execute($this->bindings);
        $this->reset();
        return $data;
    }

    public function count(): int {
        $sql = "SELECT COUNT(*) as count FROM {$this->table}" . $this->bindWhereClause(); // count of the specified column
        $this->stmt = $this->pdo->prepare($sql);
        $this->stmt->execute($this->bindings);
        $data = $this->stmt->fetchAll(PDO::FETCH_ASSOC);
        $data = $data[0]['count'];
        $this->reset();
        return $data;
    }

    public function limit(int $offset, int $numberOfRows): self {// sets limit for fetching data 
        $this->offset = $offset;
        $this->numberOfRows = $numberOfRows;
        return $this;
    }

    public function get(array $columns = []): array {
        if(empty($columns)) {
            $selectedColumns = "*";
        } else {
            $selectedColumns = implode(", ", $columns);// stores values as 'columnname,'
        }

        $sql = "SELECT $selectedColumns FROM {$this->table}" . $this->bindWhereClause();

        if($this->numberOfRows !== -1) {
            $sql = $sql . " LIMIT {$this->offset}, {$this->numberOfRows}";
        }

        $this->stmt = $this->pdo->prepare($sql);
        $this->stmt->execute($this->bindings);
        $data =$this->stmt->fetchAll(PDO::FETCH_ASSOC);
        $this->reset();
        return $data;
    } 

    public function update(array $data): bool {
        $setClause = implode(", ", array_map(function($field) {
            return "`$field` = :update$field";
        }, array_keys($data)));//returns data as `field` = :updatefield for query

        $sql = "UPDATE {$this->table} SET {$setClause}" . $this->bindWhereClause();
        $this->stmt = $this->pdo->prepare($sql);
        $this->bindValues($data);
        $data = $this->stmt->execute($this->bindings);
        $this->reset();
        return $data;
    }

    public function exists(array $data): bool {
        foreach($data as $key=>$value) {
            $this->where($key, "=", $value);//checks if the specified value is in the array
        }
        return $this->count();
    }

    public function first(): array|bool {
        $this->numberOfRows = 1;
        $this->offset = 0;
        $data = $this->get();
        return !empty($data) ? $data[0] : false;
    }

    private function reset() {// helpsin running multiple queries together
        $this->whereConditions = [];
        $this->bindings = [];
        $this->offset = -1;
        $this->numberOfRows = -1;
        $this->stmt = null;
    }

    private function bindValues(array $data): void {
        foreach($data as $key => $value) {
            $this->bindings["update$key"] = $value;// replaces the placeholder with actual values
        }
    }

    private function bindWhereClause(): string {
        if(empty($this->whereConditions)) {
            return '';
        }

        return " WHERE " . implode(" AND ", $this->whereConditions); //returns query for where
    }
}
?>