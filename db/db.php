<?php
class ProductCRUD {
    private $db;

    public function __construct($host, $username, $password, $database) {
        $this->db = new mysqli($host, $username, $password, $database);

        if ($this->db->connect_error) {
            die("Connection failed: " . $this->db->connect_error);
        }
    }

    public function getLatestId($tableName) {
        $tableName = $this->db->real_escape_string($tableName);
    
        $query = "SELECT MAX(booking_id) AS latest_id FROM $tableName";
        $result = $this->db->query($query);
    
        if ($result) {
            $row = $result->fetch_assoc();
            return $row['latest_id'];
        } else {
            return false;
        }
    }
    

    public function createRecord($tableName, $data) {
        $tableName = $this->db->real_escape_string($tableName);

        // Create the INSERT query dynamically based on the table name and data
        $columns = implode(', ', array_keys($data));
        $values = "'" . implode("', '", array_values($data)) . "'";
        $query = "INSERT INTO $tableName ($columns) VALUES ($values)";

        $result = $this->db->query($query);

        if ($result) {
            return true;
        } else {
            return false;
        }
    }

    public function delete_one($table, $field, $value)
    {
    
        $sql = "UPDATE $table SET status = 'Unavailable' WHERE $field = '$value'";
        
        if ($this->db->query($sql) === TRUE) {
            return true;
        } else {
            echo "Error: " . $sql . "<br>" . $this->db->error;
            return false;
        }
    }

    public function delete($table, $field ,$value){

        $sql = "DELETE FROM $table WHERE $field = '$value'";
        
        if ($this->db->query($sql) === TRUE) {
            return true;
        } else {
            echo "Error: " . $sql . "<br>" . $this->db->error;
            return false;
        }

    }

    public function read($sql)
    {
        $result = $this->db->query($sql);

        if (!$result) {
            // Query execution failed
            echo "Error: " . $this->db->error;
            return false;
        }

        if ($result->num_rows > 0) {
            $records = array();
            while ($row = $result->fetch_assoc()) {
                $records[] = $row;
            }
            return $records;
        } else {
            // No records found
            return false;
        }
    }


    public function updateData($table, $condition, $data) {

        $table = $this->db->real_escape_string($table);
        $condition = $this->db->real_escape_string($condition);
    

        $setClause = [];
        foreach ($data as $key => $value) {
            $key = $this->db->real_escape_string($key);
            $value = $this->db->real_escape_string($value);
            $setClause[] = "$key = '$value'";
        }
        $setClause = implode(', ', $setClause);
    
        $query = "UPDATE $table SET $setClause WHERE $condition";
        $result = $this->db->query($query);
    
        if ($result) {
            return true;
        } else {
            return false;
        }
    }

    public function update($table, $condition, $data)
{
    // Check if any changes are made in the data
    $changed = false;
    $existingData = $this->getSingleRow("SELECT * FROM $table WHERE $condition");
    
    if ($existingData) {
        foreach ($data as $key => $value) {
            if ($existingData[$key] !== $value) {
                $changed = true;
                break;
            }
        }
        
        if (!$changed) {
            return true; // No changes, no need to update
        }
    } else {
        return false; // Record not found
    }
    
    $set = "";
    foreach ($data as $key => $value) {
        $set .= "$key = '$value',";
    }
    $set = rtrim($set, ',');

    $sql = "UPDATE $table SET $set WHERE $condition";

    if ($this->db->query($sql) === TRUE) {
        return true;
    } else {
        echo "Error: " . $sql . "<br>" . $this->db->error;
        return false;
    }
}

    public function getSingleRow($sql)
    {
        $result = $this->db->query($sql);

        if ($result === false) {
            // Query failed
            die("Query failed: " . $this->db->error);
        }

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            $result->free_result(); // Free the result set to release resources
            return $row;
        } else {
            // No rows found
            return false;
        }
    }

    public function getAllRecords($tableName, $condition = "") {
        $tableName = $this->db->real_escape_string($tableName);
        $condition = ($condition !== "") ? "WHERE " . $condition : "";

        $query = "SELECT * FROM $tableName $condition";
        $result = $this->db->query($query);

        $records = array();
        while ($row = $result->fetch_assoc()) {
            $records[] = $row;
        }

        return $records;
    }

    public function getOneRecord($tableName, $field, $value) {
        $tableName = $this->db->real_escape_string($tableName);
        $field = $this->db->real_escape_string($field);
        $value = $this->db->real_escape_string($value);

        $query = "SELECT * FROM $tableName WHERE $field = '$value' LIMIT 1";
        $result = $this->db->query($query);

        if (!$result) {
            // Query execution failed
            echo "Error: " . $this->db->error;
            return false;
        }

        if ($result->num_rows > 0) {
            $record = $result->fetch_assoc();
            return $record;
        } else {
            // No record found
            return false;
        }
    }


    
}

?>
