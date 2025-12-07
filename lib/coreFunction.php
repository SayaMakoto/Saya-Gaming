<?php
    require_once("db.php");
    class CoreFunction extends Database {
        function setQuery($sql) {
            $result = $this->conn->query($sql);

            if(!$result) {
                die("Query failed: ". $this->conn->error);
            }
            return $result;
        }

        function getAll($sql) {
            $result = $this->setQuery($sql);
            $a = array();
            while ($row = $result->fetch_assoc()) {
                $a[] = $row;
            }
            return $a;
        }
        
        function getOne($sql) {
            $result = $this->setQuery($sql);
            $a = $result->fetch_assoc();
            return $a;
        }
        

        function addRecord($table, $params = array()) {
            $sql = "INSERT INTO ".$table."(";
            $txtKey = "";
            $txtValue = "";
            $i = 0;
            foreach($params as $key => $value) {
                if($i < count($params)-1) {
                    $txtKey .= "`".$key."`, ";
                    $txtValue .= "'".$value."', ";
                } else {
                    $txtKey .= "`".$key."`";
                    $txtValue .= "'".$value."'";
                }
                $i++;
            }
            $sql .= $txtKey;
            $sql .= ") VALUES (";
            $sql .= $txtValue;
            $sql .= ")";
            $this->setQuery($sql);
        }

        function editRecord($table, $slug, $params = array()) {
            $txtSet = "";
            $i = 0;
            foreach($params as $key => $value) {
                if($i < count($params) - 1) {
                    $txtSet .= "$key = '$value', ";
                } else {
                    $txtSet .= "$key = '$value' ";
                }
                $i++;
            }
            $sql = "UPDATE ". $table ." SET ". $txtSet ." WHERE slug = '$slug'";
            $this->setQuery($sql);
        }

        public function editRecord_id($table, $id, $data) {
            $set = [];
            foreach ($data as $key => $value) {
                $set[] = "$key = '$value'";
            }
            $setStr = implode(", ", $set);
            $sql = "UPDATE $table SET $setStr WHERE id = '$id'";
            $this->setQuery($sql);
        }


        function delRecord($table, $slug) {
            $sql = "DELETE FROM ".$table." WHERE slug = '".$slug."'";
            $this->setQuery($sql);
        }

        function Insert($sql) {
            $result = $this->conn->query($sql);
            if (!$result) {
                die("Query failed: " . $this->conn->error);
            }
            return $this->conn->insert_id;
        }

        function CheckExist($table, $field, $value) {
            $sql = "SELECT * FROM $table WHERE $field = '$value'";
            $result = $this->getAll($sql);
            $check = true;
            if(count($result) > 0) {
                $check = false;
            }
            return $check;
        }
    }
?>