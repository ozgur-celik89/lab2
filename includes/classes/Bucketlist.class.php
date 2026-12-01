<?php

class Bucketlist
{
    // Properties
    private $db;
    private $name;
    private $description;
    private $priority;

    // Constructor
    function __construct()
    {
        $this->db = new mysqli(DBHOST, DBUSER, DBPASS, DBDATABASE);

        // Felkontroll
        if ($this->db->connect_errno > 0) {
            die("Fel vid anslutning: " . $this->db->connect_error);
        }
    }

    // Returnera saker
    public function getItems(): array
    {
        $sql = "SELECT * FROM bucketlist;";
        $result = mysqli_query($this->db, $sql);

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // Lägg till sak
    public function addItem(string $name, string $description, string $priority): bool
    {
        // Kontrollera input
        if (!$this->setName($name)) return false;
        if (!$this->setDescription($description)) return false;
        if (!$this->setPriority($priority)) return false;

        $sql = "INSERT INTO bucketlist(name, description, priority)VALUES('$this->name', '$this->description', '$this->priority');";

        return mysqli_query($this->db, $sql);
    }

    // Radera sak
    public function deleteItem(int $id): bool
    {
        $sql = "DELETE FROM bucketlist WHERE id=$id;";

        return mysqli_query($this->db, $sql);
    }

    /** Set- och get-metoder */
    public function setName(string $name): bool
    {
        if ($name != "") {
            $this->name = $this->db->real_escape_string($name);
            return true;
        }
        return false;
    }

    public function setDescription(string $description): bool
    {
        if ($description != "") {
            $this->description = $this->db->real_escape_string($description);
            return true;
        }
        return false;
    }

    public function setPriority(string $priority): bool
    {
        if ($priority != "") {
            $this->priority = $this->db->real_escape_string($priority);
            return true;
        }
        return false;
    }
}
