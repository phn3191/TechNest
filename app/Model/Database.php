<?php
class Database
    {
        private $db_host;
        private $db_name;
        private $db_user;
        private $db_pass;
        public  $connect;

        public function __construct($db_host, $db_name, $db_user, $db_pass)
        {
            $this->db_host = $db_host;
            $this->db_name = $db_name;
            $this->db_user = $db_user;
            $this->db_pass = $db_pass;
        }

        public function connect()
        {
            try {
                $this->connect = new PDO(
                    "mysql:host=$this->db_host;dbname=$this->db_name;charset=utf8",
                    $this->db_user,
                    $this->db_pass
                );
                $this->connect->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                echo "Connection failed: " . $e->getMessage();
            }
        }

        public function getall($sql)
        {
            $stmt = $this->connect->prepare($sql);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        public function action($sql)
        {
            $stmt = $this->connect->prepare($sql);
            return $stmt->execute();
        }
        public function All($sql, $params = [])
    {
        $stmt = $this->connect->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
        public function getOne($sql, $params = [])
    {
        $stmt = $this->connect->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC); // Chỉ lấy fetch thay vì fetchAll
    }
    public function actionCRUD($sql, $params = [])
    {
        $stmt = $this->connect->prepare($sql);
        return $stmt->execute($params);
    }
    public function insertId()
    {
        return $this->connect->lastInsertId();
    }
    public function pdo_execute_return_id($sql, $params = []) {
    try {
      $stmt = $this->connect->prepare($sql);
        $stmt->execute($params);
        // Trả về ID của dòng vừa chèn
          return $this->connect->lastInsertId();
    } catch (PDOException $e) {
        echo "Lỗi SQL: " . $e->getMessage();
        die();
    }
}
    }
    
