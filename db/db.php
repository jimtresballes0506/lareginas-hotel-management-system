<?php
/**
 * Small database helper used by every page.
 *
 * All values are sent to MySQL as prepared-statement parameters, never pasted
 * into SQL text. Write conditions with "?" placeholders and pass the values
 * separately, for example:
 *
 *   $crud->read("SELECT * FROM tbl_booking WHERE booking_id = ?", [$id]);
 *   $crud->update('tbl_room', 'room_id = ?', ['status' => 'Available'], [$id]);
 *
 * Table and column names cannot be parameters, so they are checked against a
 * strict pattern instead.
 */
class ProductCRUD {
    private $db;

    public function __construct($host, $username, $password, $database) {
        $this->db = new mysqli($host, $username, $password, $database);

        if ($this->db->connect_error) {
            die("Database connection failed.");
        }
        $this->db->set_charset('utf8mb4');
    }

    /** Allow only plain table/column names such as tbl_room or room_id. */
    private function ident($name) {
        $name = trim($name);
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $name)) {
            throw new InvalidArgumentException("Invalid SQL identifier");
        }
        return "`$name`";
    }

    /** Prepare, bind and execute a statement. Returns the statement or false. */
    private function run($sql, array $params = []) {
        $stmt = $this->db->prepare($sql);
        if (!$stmt) {
            error_log("SQL prepare failed: " . $this->db->error);
            return false;
        }
        if ($params) {
            $types = '';
            foreach ($params as $p) {
                $types .= is_int($p) ? 'i' : (is_float($p) ? 'd' : 's');
            }
            $stmt->bind_param($types, ...array_values($params));
        }
        if (!$stmt->execute()) {
            error_log("SQL execute failed: " . $stmt->error);
            return false;
        }
        return $stmt;
    }

    private function rows($stmt) {
        if (!$stmt) {
            return false;
        }
        $result = $stmt->get_result();
        $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
        $stmt->close();
        return $rows;
    }

    public function getLatestId($tableName) {
        $rows = $this->rows($this->run("SELECT MAX(booking_id) AS latest_id FROM " . $this->ident($tableName)));
        return $rows ? $rows[0]['latest_id'] : false;
    }

    /** Insert a row. Returns the new ID (or true) on success, false on failure. */
    public function createRecord($tableName, $data) {
        $columns = implode(', ', array_map([$this, 'ident'], array_keys($data)));
        $marks   = implode(', ', array_fill(0, count($data), '?'));
        $stmt = $this->run("INSERT INTO " . $this->ident($tableName) . " ($columns) VALUES ($marks)", array_values($data));
        if (!$stmt) {
            return false;
        }
        $id = $stmt->insert_id;
        $stmt->close();
        return $id ?: true;
    }

    /** Soft-delete: mark a row as Unavailable. */
    public function delete_one($table, $field, $value) {
        return $this->update($table, $this->ident($field) . " = ?", ['status' => 'Unavailable'], [$value]);
    }

    public function delete($table, $field, $value) {
        $stmt = $this->run("DELETE FROM " . $this->ident($table) . " WHERE " . $this->ident($field) . " = ?", [$value]);
        if (!$stmt) {
            return false;
        }
        $stmt->close();
        return true;
    }

    /** Run a SELECT. Returns an array of rows, or false when there are none. */
    public function read($sql, array $params = []) {
        $rows = $this->rows($this->run($sql, $params));
        return $rows ? $rows : false;
    }

    /** Update rows. $condition uses "?" placeholders filled from $params. */
    public function update($table, $condition, $data, array $params = []) {
        $set = implode(', ', array_map(function ($col) {
            return $this->ident($col) . " = ?";
        }, array_keys($data)));
        $stmt = $this->run(
            "UPDATE " . $this->ident($table) . " SET $set WHERE $condition",
            array_merge(array_values($data), $params)
        );
        if (!$stmt) {
            return false;
        }
        $stmt->close();
        return true;
    }

    /** Same as update(); kept for older pages. */
    public function updateData($table, $condition, $data, array $params = []) {
        return $this->update($table, $condition, $data, $params);
    }

    /** Return one row, or false when not exactly one row matches. */
    public function getSingleRow($sql, array $params = []) {
        $rows = $this->rows($this->run($sql, $params));
        return ($rows && count($rows) === 1) ? $rows[0] : false;
    }

    /** $condition is an optional WHERE clause with "?" placeholders. */
    public function getAllRecords($tableName, $condition = "", array $params = []) {
        $where = ($condition !== "") ? " WHERE " . $condition : "";
        $rows = $this->rows($this->run("SELECT * FROM " . $this->ident($tableName) . $where, $params));
        return $rows ?: [];
    }

    public function getOneRecord($tableName, $field, $value) {
        $rows = $this->rows($this->run(
            "SELECT * FROM " . $this->ident($tableName) . " WHERE " . $this->ident($field) . " = ? LIMIT 1",
            [$value]
        ));
        return $rows ? $rows[0] : false;
    }
}
