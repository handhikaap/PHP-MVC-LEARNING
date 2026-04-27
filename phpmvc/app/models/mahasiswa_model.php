<?php

class mahasiswa_model{
    public function getAllmahasiswa(){
      $this->stmt = $this->dbh->prepare("SELECT * FROM mahasiswa");
      $this->stmt->execute();
      return $this->stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}