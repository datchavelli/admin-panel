<?php

namespace AdminPanel\Services;

use AdminPanel\Models\DataModel;

class DataService
{
    private $dataModel;

    public function __construct()
    {
        $this->dataModel = new DataModel();
    }
    
    /**
     * Function to save(Update|Insert) data that is being sent
     *
     * @param  array $data
     * @param  int $id_panel
     * @param  string $table
     * @return bool
     */
    public function save(array $data, int $id_panel, string $table)
    {
        // Validation?
        $complexArray = $this->dataModel->getPanelHeaders($id_panel,$data['type']);
        if(isset($complexArray[1]) && is_array($complexArray[1])){
            $complexArray = $complexArray[1];
        }
        
        return $this->dataModel->processData($data, $table, $complexArray, $data['type']);
          
    }    
    /**
     * Remove (DELETE) data that is being sent
     *
     * @param  array $data
     * @param  string $table
     * @return bool
     */
    public function remove(array $data,  string $table)
    {   
        return $this->dataModel->removeData($data,$table);
    }
}