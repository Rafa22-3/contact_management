<?php
class Contact {
    private $conn;
    private $table = 'contacts';

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all contacts
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Search contacts
    public function search($keyword) {
        $keyword = $this->conn->real_escape_string($keyword);
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE name LIKE '%$keyword%' 
                  OR email LIKE '%$keyword%' 
                  OR phone LIKE '%$keyword%'
                  ORDER BY created_at DESC";
        $result = $this->conn->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Add contact
    public function add($name, $email, $phone, $address) {
        $name = $this->conn->real_escape_string($name);
        $email = $this->conn->real_escape_string($email);
        $phone = $this->conn->real_escape_string($phone);
        $address = $this->conn->real_escape_string($address);

        $query = "INSERT INTO " . $this->table . " 
                  (name, email, phone, address) 
                  VALUES ('$name', '$email', '$phone', '$address')";
        
        return $this->conn->query($query);
    }

    // Get single contact
    public function getById($id) {
        $id = (int)$id;
        $query = "SELECT * FROM " . $this->table . " WHERE id = $id";
        $result = $this->conn->query($query);
        return $result->fetch_assoc();
    }

    // Update contact
    public function update($id, $name, $email, $phone, $address) {
        $id = (int)$id;
        $name = $this->conn->real_escape_string($name);
        $email = $this->conn->real_escape_string($email);
        $phone = $this->conn->real_escape_string($phone);
        $address = $this->conn->real_escape_string($address);

        $query = "UPDATE " . $this->table . " 
                  SET name='$name', email='$email', phone='$phone', address='$address' 
                  WHERE id=$id";
        
        return $this->conn->query($query);
    }

    // Delete contact
    public function delete($id) {
        $id = (int)$id;
        $query = "DELETE FROM " . $this->table . " WHERE id=$id";
        return $this->conn->query($query);
    }
}
?>