<?php

// File: src/Models/UserModel.php
namespace AdminPanel\Models;
use PDO;
use PDOException;
use Imagick;

class ImportModel extends BaseModel
{
    protected $db;

    public function bulkImport(array $sentData, string $insertTable, string $insertTableHeaders)
{
    $excelData =  mb_convert_encoding($sentData['excelData'], 'UTF-8');
    $rows = $this->parseTabDelimitedData($excelData);
    $comment = trim($sentData['komentar']);
    $guid = $sentData['guid'];
    $insertTableHeaders = explode(",",$insertTableHeaders);
    // Prepare the INSERT statement with placeholders
    $placeholders = "(".implode(",", array_fill(0, count($insertTableHeaders), "?")).")";
    $sql = "INSERT INTO $insertTable (" . implode(",", $insertTableHeaders) . ") VALUES $placeholders";
    $stmt = $this->db->prepare($sql);
    $empty = "";

    foreach ($rows as $row) {
        $values = [];
        $status = "OK";

        foreach ($insertTableHeaders as $index => $field) {
            switch (trim($field)) {
                case "sess":
                    $values[] = $guid;
                    break;
                case "komentar":
                    $values[] = $comment;
                    break;
                case "sifra":
                    $values[] = isset($row[$index]) && !is_array($row[$index]) && !empty($row[$index]) ? $row[$index] : $empty;
                    $status = !$this->checkArticle($row[$index]) ? "Greška" : $status;
                    break;
                case "id_grupa":
                case "grupa":
                    $idGrupe = $this->getIdGroupFromName($row[$index]);
                    $values[] = $idGrupe;
                    $status = $idGrupe == 0 ? "Greška" : $status;
                    break;
                case "idpro":
                    $idProizvodjaca = $this->getIdFromManufacturer($row[$index]);
                    $values[] = $idProizvodjaca;
                    $status = $idProizvodjaca == 0 ? "Greška" : $status;
                    break;
                case "id_brend":
                    $idBrenda = $this->getIdFromBrand($row[$index]);
                    $values[] = $idBrenda;
                    $status = $idBrenda == 0 ? "Greška" : $status;
                    break;
                case "status":
                    $values[] = $status;
                    break;
                default:
                    $values[] = isset($row[$index]) && !is_array($row[$index]) && !empty($row[$index]) ? $row[$index] : $empty;
                    break;
            }
        }

        // Execute the statement for each row
        if($stmt->execute($values)){
            return true;
        }
        return false;
    }

    // Execute stored procedure after all inserts
    $this->db->exec("CALL after_insert_artikal('$guid')");

    return true;
}


    public function parseTabDelimitedData($input) {
        $lines = preg_split("/\r\n|\r|\n/", $input); // Split input into lines
        $rows = [];
        $currentRow = [];
        $inQuotedField = false;
        $currentField = '';
    
        foreach ($lines as $line) {
            $columns = preg_split("/\t/", $line); // Split line into columns
    
            foreach ($columns as $column) {
                if ($inQuotedField) {
                    // Append to current field until the closing quote is found
                    $currentField .= "\n" . $column;
                    if (substr($column, -1) === '"') {
                        $currentField = trim($currentField, '"'); // Remove enclosing quotes
                        $currentRow[] = $currentField;
                        $currentField = '';
                        $inQuotedField = false;
                    }
                } else {
                    if (substr($column, 0, 1) === '"' && substr($column, -1) !== '"') {
                        // Detect the start of a multi-line field
                        $currentField = $column;
                        $inQuotedField = true;
                    } else {
                        // Regular field (blank or non-blank)
                        $currentRow[] = trim($column, '"'); // Ensure blank data is included
                    }
                }
            }
    
            // If not in a quoted field, finalize the row
            if (!$inQuotedField) {
                $rows[] = $currentRow;
                $currentRow = [];
            }
        }
    
        return $rows;
    }

    public function checkArticle($data){
        $check = "SELECT IF(nul(COUNT(sifra))>0,0,1) AS validan_artikal FROM artikal_site art WHERE art.sifra = :data ";
        $stmt = $this->db->prepare($check);
        $stmt->bindValue(":data",$data);
        if(!$stmt->execute())
        {
            echo "FAilEd!";
            return 0;
        }
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if(!empty($result)){
            return $result[0]["validan_artikal"];
        }
        return 0;
    }

    public function getIdGroupFromName($data)
    {
        if (preg_match('/^([^(]+)\(([^)]+)\)$/', $data, $matches)) {
            $grupa = trim($matches[1]);       // Extract 'Hrana' (group name)
            $kategorija = trim($matches[2]);  // Extract 'Psi' (category name)
    
            // SQL query to find the category ID of the group
            $sql = "
                SELECT g.category_id
                FROM plain_grupa AS g
                JOIN plain_grupa AS c ON g.parent_id = c.category_id
                WHERE g.name = :grupa AND c.name = :kategorija
            ";
    
            // Execute query with parameters to prevent SQL injection
            $stmt = $this->db->prepare($sql);

            $stmt->bindValue(":grupa",$grupa);
            $stmt->bindValue(":kategorija",$kategorija);

            if(!$stmt->execute()){
                echo "Failed";
                return 0;
            }

            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            // Check and return result
            if (!empty($result)) {
                return $result[0]['category_id'];
            }
        }
    
        return 0; // Return false if not found or invalid format
    }

    public function getIdFromManufacturer($data)
    {
        $sql = "SELECT id_pro FROM proizvodjaci WHERE proizvodjac = :data ";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":data",$data);
        if(!$stmt->execute())
        {
            echo "Failed!";
            return 0;
        }
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if(!empty($result)){
            return $result[0]["id_pro"];
        }
        return 0;
    }

    public function getIdFromBrand($data)
    {
        $sql = "SELECT id FROM brendovi where naziv = :data ";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":data",$data);
        if(!$stmt->execute())
        {
            echo "Failed!";
            return 0;
        }
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if(!empty($result)){
            return $result[0]['id'];
        }
        return 0;
    }
}