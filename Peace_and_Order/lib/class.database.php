<?php
require_once __DIR__ . '/../../config.php';

class database{

    protected $host;
    protected $username;
    protected $password;
    protected $db;   
    protected $port; 
    protected $_mysqli;
    protected $_query;

    
    public function __construct($host = DB_HOST, $username = DB_USER, $password = DB_PASS, $database = DB_NAME, $port = DB_PORT){
        $this->host = $host;
        $this->username = $username;
        $this->password = $password;
        $this->db = $database;
        $this->port = $port;

        $this->connection();
    }

    public function connection(){
        $this->_mysqli = new mysqli($this->host, $this->username, $this->password, $this->db, $this->port) or die('There was a problem connecting to the database');
        $this->_mysqli->set_charset('utf8');
    }

    public function real_escape($string){
        return $this->_mysqli->real_escape_string(stripslashes(addslashes(str_replace("'", "", "$string"))));
    }

    // Escape a value for use inside a quoted SQL string, keeping its content intact.
    public function escape($value){
        return $value === null ? null : $this->_mysqli->real_escape_string((string) $value);
    }

    public function select($query){
        $result = $this->_mysqli->query($query);
        if($result){
            if($result->num_rows > 0){
                return $result;
            }else{
                return false;
            }
        }
    }

    public function insert($query){
        $this->_mysqli->query($query);
        return $this->_mysqli->insert_id;
    }

    public function update($query){
        // return $query;
        $this->_mysqli->query($query);
    }

    public function delete($query){
        // return $query;
        $this->_mysqli->query($query);
    }

    public function rawData($query){
        $result = $this->_mysqli->query($query);
        if($result){
            if($result->num_rows > 0){
                while($row = $result->fetch_array(MYSQLI_ASSOC)){
                    $data[] = $row;
                }    
                return $data;
            }else{
                return false;
            }
        }

    }


}

?>