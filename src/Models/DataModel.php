<?php

// File: src/Models/UserModel.php
namespace AdminPanel\Models;
use PDO;
use Imagick;

class DataModel extends BaseModel
{
    protected $db;
    
    /**
     * Converts the custom (complex) string from the database into a working array 
     *
     * @param  string $complexString
     * @return array
     */
    public function getDataFromComplexString(string $complexString)
    {
        $br = 0;
        $resultArr = array();
        $complexStringArray = explode("#", $complexString);
        $complexStringArrayPrimaryKey = explode("|", $complexStringArray[0]);

        foreach ($complexStringArrayPrimaryKey as $CSAPK) {
            $pkItems = explode("=>", $CSAPK);
            if (isset($pkItems[1])) {
                $pkArr[0][$pkItems[0]] = $pkItems[1];
            }
        }
        // Extract primary key field
        if (isset($pkArr[0]['polje'])) {
            $pkPolje = $pkArr[0]['polje'];
            array_push($resultArr, $pkPolje);
        }

        // Process remaining fields
        $polja = array_slice($complexStringArray, 1);
        $niz1 = array();
        foreach ($polja as $polje) {
            $split1 = explode("|", $polje);
            array_push($niz1, $split1);
        }

        // Build the result array
        $arr = array();
        foreach ($niz1 as $n) {
            foreach ($n as $nn) {
                $new = explode('=>', $nn);
                if ($new[0] == "edit") {
                    $br++;
                    $arr[$br][$new[0]] = $new[1];
                } else {
                    @$arr[$br][$new[0]] = $new[1];
                }
            }
        }

        // Push the result array
        if (!empty($arr)) {
            array_push($resultArr, $arr);
        }

        return $resultArr;
    }
    
    /**
     * Finds the 'select_upit' from the database and executes it, returning the queries values.
     *
     * @param  mixed $id_panel
     * @return array
     */
    public function getPanelData( $id_panel)
    {
        if(is_numeric($id_panel)){
            $stmt = $this->db->prepare('SELECT select_upit FROM admin_panel WHERE id_panel = :id LIMIT 1;');
        } else {
            $stmt = $this->db->prepare('SELECT select_upit FROM admin_panel WHERE url LIKE :id LIMIT 1;');
            $id_panel = "%$id_panel%";
        }
        $stmt->bindValue(':id', $id_panel, PDO::PARAM_STR);
        $stmt->execute();
        $upit = $stmt->fetch(PDO::FETCH_ASSOC);
        $upit = $upit['select_upit'];

        $stmt2 = $this->db->prepare($upit);
        $stmt2->execute();
        return $stmt2->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Gets the data from the 'select_upit' but returns data by the selected/sent ID
     *
     * @param  int $id_panel
     * @param  int $data_id
     * @return array
     */
    public function getPanelDataById($id_panel, $data_id)
    {
        $allData = $this->getPanelData($id_panel);
        $result = array_filter($allData, function ($product) use ($data_id) {
            return $product['id'] === $data_id;
        });
        return reset($result);
    }
    
    /**
     * Gets the panel headers by panels id and type. (Complex String to Array)
     *
     * @param  string $id_panel
     * @param  string $type
     * @return void
     */
    public function getPanelHeaders(string $id_panel, string $type = "edit")
    {
        switch($type){
            case "edit":
                $type = "tip_polje";
                break;
            case "insert":
                $type = "insert_polje";
                break;
            case "bulk":
                // $type = "bulk_polja";
                die();            
        }
        if(is_numeric($id_panel)){
            $stmt = $this->db->prepare('SELECT '.$type.' FROM admin_panel WHERE id_panel = :id LIMIT 1;');
        } else {
            $stmt = $this->db->prepare('SELECT '.$type.' FROM admin_panel WHERE url LIKE :id LIMIT 1;');
            $id_panel = "%$id_panel%";
        }
        
        $stmt->bindValue(':id', $id_panel, PDO::PARAM_STR);
            $stmt->execute();
            $tip_polje = $stmt->fetch(PDO::FETCH_ASSOC);
            if($tip_polje){
                $tip_polje = $tip_polje[$type];
                return $this->getDataFromComplexString($tip_polje);
            }
        return false;
    }
    
    /**
     * Technically just executes a query
     *
     * @param  string $query
     * @return array
     */
    public function getDataFromQuery($query)
    {
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Gets data from the field with a parameter
     *
     * @param  string $query
     * @param  string $field
     * @param  int $id
     * @return array
     */
    public function getDataFromQueryWihParam($query,$field,$id)
    {
        $field = "@".trim($field)."@";
        $id = "'".trim($id)."'";
        $query = str_replace($field,$id,$query);
        $result = $this->getDataFromQuery($query);
        return $result;
    }
    
    /**
     * Executes a query to remove data from the sent database.
     *
     * @param  array $data
     * @param  string $table
     * @return bool
     */
    public function removeData(array $data, string $table)
    {
        $id = $data['id'];
        $field = $data['field'];
        $sql = "DELETE FROM $table WHERE $field = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id",$id);
        return $stmt->execute();
    }
    
    /**
     * Processes data. It either Updates the row or Inserts a new one.
     *
     * @param  array $data
     * @param  string $table
     * @param  array $complexArray
     * @param  string $type
     * @return bool
     */
    public function processData(array $data, string $table, array $complexArray, string $type)
    {
        $polja = [];
        $params = [];

        // Collect fields that are editable
        foreach ($complexArray as $row) {
            if ($row['edit'] == 1) {
                if ($row['tip'] == "image" && !isset($_FILES)) {
                    if(!isset($_FILES['changeImg']) && isset($_FILES['newImage'])){
                        if($_FILES['newImage']['name'] == ""){
                            continue;
                        }
                    }
                    continue;
                } else if($row['tip'] == "image" && isset($_FILES) && count($_FILES) == 0){
                    continue;
                }
                $polja[] = $row['polje'];
            }
        }

        if ($type == "edit") {
            $sql = "UPDATE $table SET ";
        } else {
            $sql = "INSERT INTO $table (" . implode(",", $polja) . ") VALUES (";
        }

        $primaryKey = $data['PKey'];
        if(str_contains($table,"artikal")){
            $primaryKey = "idartikal";
        }

        foreach ($complexArray as $array) {
            if ($array['tip'] == "image" && $array['src'] == "database" && isset($array['naziv_tabele'])) {
                continue;
            }
            $sqlPart = $this->processDataType($array, $data, $type);

            if (!empty($sqlPart)) {
                $sql .= $sqlPart;

                // Add bindable parameters
            if($data[$array['polje']] == "on"){
                $data[$array['polje']] = 1;
            }
                $params[$array['polje']] = $data[$array['polje']] ?? null;
                
            }
        }

        $sql = rtrim($sql, ",") . ($type == "edit" ? " WHERE $primaryKey = :primaryKey" : ")");

        // Ensure primary key is added for edit
        if ($type == "edit") {
            $params['primaryKey'] = $data['id'];
        }

        
        $stmt = $this->db->prepare($sql);
        

        // Bind Parameters
        foreach ($params as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }

        return $stmt->execute();
    }
    
    /**
     * For each of the field type it processes the data, helping it to process data differently for different file types.
     *
     * @param  array $complexRow
     * @param  array $data
     * @param  string $type
     * @return bool|string
     */
    public function processDataType(array $complexRow, array &$data = null, string $type)
    {
        $identicni = ['text', 'textarea', 'html', 'date', 'email', 'phone', 'color', 'check'];
        if($complexRow['edit'] == 0) {return false;}
        if ($data !== null) {
            $sql = "";
            switch ($complexRow['tip']) {
                case in_array($complexRow['tip'], $identicni):
                    $sql .= ($type == "edit") 
                        ? "{$complexRow['polje']} = :{$complexRow['polje']} ," 
                        : " :{$complexRow['polje']} ,";
                    break;

                case "image":
                    if ($complexRow['src'] == "file"  && isset($_FILES) && !empty($_FILES)) {
                        //! Ako se cuva na serveru
                        if(isset($_FILES['newImage']) && $_FILES['newImage']['name'] == ""){
                            break;
                        }
                        $imagePath = $this->processFileImage($type, $complexRow, $_FILES);
                        $sql .= ($type == "edit") 
                            ? "{$complexRow['polje']} = :{$complexRow['polje']} ," 
                            : " :{$complexRow['polje']} ,";
                        $data[$complexRow['polje']] = $imagePath;
                    } 
                    break;
            }
            return $sql;
        }
        return false;
    }
    
    /**
     * Processes an image that is stored in the server, and the path to it stored in the same table where the edit originated.
     *
     * @param  string $type
     * @param  array $fieldData
     * @param  array $files
     * @return string
     */
    public function processFileImage(string $type,array $fieldData,array $files){
        $field = ($type == "edit") ? "changeImg" : "newImage";
        $imagePath = "";
        $image = $files[$field];
        $prefix = $fieldData['prefix'];
        $fileField = $fieldData['field'] ?? $fieldData['polje'];
        $uploadedFile = $image;
        $fileTmpName = $uploadedFile['tmp_name'];
        $ext = $fieldData['ext'];
        $fileName = "uploaded_image_".time().".jpg";
        $pathDB = $GLOBALS['main_project_url'] . $prefix . $fileName;
        $path = $GLOBALS['main_project_location'] . $prefix . $fileName;
        $pathRelative = $prefix . $fileName;
        //! Ovde moze i da se resize-uje slika po potrebi.
        move_uploaded_file($fileTmpName, $path);
        return $pathRelative;
    }
    
    /**
     * Insert or Update an image that is stored on an external database. 
     *
     * @param  array $sentData
     * @param  string $type
     * @param  string $field
     * @param  string $imageId
     * @return bool|string
     */
    public function processDBImage(array $sentData, string $type, string $field, string $imageId)
    {
        $table = $sentData['imgTable'];
        if (!isset($_FILES['image'])) {
            return "Error: No image uploaded!";
        }
        $image = $_FILES['image'];
        $imageField = $sentData['imgField'];
        // $imagick = new \Imagick();
        if($type == "edit"){
            $imageId = $sentData['imageId'];
            $image = file_get_contents($image['tmp_name']);
            $sql = "UPDATE $table SET $imageField = :img WHERE id = :imgID";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(":img",$image);
            $stmt->bindValue(":imgID",$imageId);
            if(!$stmt->execute()){
                return "Error: Unable to update the image.";
            }
        } else {
            $dataId = $imageId;
            $imageTableFields = $sentData['imgTableFields'];
            $insertField = $sentData['insertField'];
            $mainTable = $sentData['mainTable'];
            $image = file_get_contents($image['tmp_name']);

            $imageTableFieldsArray = explode(",",$imageTableFields);
            $remove = [$insertField, $imageField];
            $imageTableFieldsArray = array_filter($imageTableFieldsArray, function($value) use ($remove) {
                return !in_array($value, $remove);
            });
            
            $sql = "INSERT INTO $table (".implode(",",$imageTableFieldsArray).",$insertField,$imageField) VALUES (";
            foreach($imageTableFieldsArray as $index => $imgTbField){
                if($imgTbField == "tip"){
                    $sql .= "(SELECT MAX($imgTbField) + 1 AS tip FROM $table t WHERE $insertField = '$dataId'), ";
                }else {
                    $sql .= "(SELECT $imgTbField FROM $mainTable WHERE $insertField = '$dataId' ),";
                }
            }
            $sql .= ":insertField , :imageField )";

            var_dump($sql);
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(":insertField",$dataId);
            $stmt->bindValue(":imageField", $image);

            if(!$stmt->execute()){
                return "Error: Unable to insert the image.";
            }
        }

        return true;
    }
    
    /**
     * Removes the image from the external database.
     *
     * @param  array $data
     * @param  int $imageId
     * @return bool
     */
    public function deleteDBImage(array $data,int $imageId)
    {
        $table = $data['imgTable'];
        $sql = "DELETE FROM $table WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(":id",$imageId);
        if(!$stmt->execute()){
            echo "ERROR: Unable to remove the image";
        }
        return true;
    }
    
    /**
     * Printing of the image from the database.
     *
     * @param  string $data
     * @param  int $type
     * @param  string $field
     * @return mixed
     */
    public function getImageByType(string $data,int $type,string $field)
    {
        $sql1 = "select s.data as img from slike s inner join artikal_site a on a.idartikal=s.idartikal where a.".$field."= :data and s.tip = :tip  order by id desc limit 0,1;";
        $stmt = $this->db->prepare($sql1);
        $stmt->bindValue(":data",$data);
        $stmt->bindValue(":tip",$type);
            if(!$stmt->execute()){
                return false;
            }
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);        
        // $w = 200;
        // $h = 200;
        $imagick = new \Imagick();
        $imagick->readImageBlob($result[0]['img']);
        return $imagick->getImageBlob();
    }
    
    /**
     * getTableHeaders
     *
     * @param  string $table
     * @return mixed
     */
    public function getTableHeaders(string $table, string $type)
    {
        $sql = "DESCRIBE $table";
        $stmt = $this->db->prepare($sql);
        if(!$stmt->execute()){
            return "Error: Failed to execute query";
        }
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);    
        $headers = [];
        foreach($result as $header){
            $headers[] = $header['Field'];
        }    
        if(str_contains($table,"artikal") && $type=='bulk-print'){
            array_splice($headers,1,0,"validan_brend");
            array_splice($headers,1,0,"validan_grupa");
            array_splice($headers,1,0,"validan_artikal");
            array_splice($headers,1,0,"validan_proizvodjac");
        }
        return $headers;
    }

    public function getForBulkInsertTableHeaders(string $table, int $id_panel)
    {
        $sql = "SELECT bulk_insert_polja WHERE naziv_baza = :table AND id_panel = :id ";
    }

}