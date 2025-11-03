<?php

namespace AdminPanel\Services;

use AdminPanel\Models\DataModel;

class ModalService
{
    private $modalFile;

    public function __construct()
    {
        $this->modalFile = __DIR__ . '/../modals.json';
    }

    /**
     * Load all modals from the JSON file.
     *
     * @return array
     */
    private function loadModals(): array
    {
        if (!file_exists($this->modalFile)) {
            return [];
        }

        $content = file_get_contents($this->modalFile);
        return json_decode($content, true) ?? [];
    }

    /**
     * Get modals for the given role.
     *
     * @param int $roleId
     * @return array
     */
    public function getModalsForRole(int $roleId): array
    {
        $modals = $this->loadModals();

        // Filter modals based on role and active status
        return array_filter($modals, function ($modal) use ($roleId) {
            return $modal['is_active'] && in_array($roleId, $modal['roles']);
        });
    }
        
    /**
     * Show data fort the opened modal
     *
     * @param  array $complexStringArray
     * @param  array $editData
     * @return string
     */
    public function renderModalData( $complexStringArray, $editData = null) 
    {
        $formID = (!empty($editData)) ? "azurirajForma" : "dodajForma";
        $html = "<form id='".$formID."' class='myp-edit-form' method='post' action='/models/admin/change.php' enctype='multipart/form-data'>";
        $html .= (!empty($editData)) ? "<input type='hidden' name='type' value='edit'>" : "<input type='hidden' name='type' value='insert'>";
        $html .= (!empty($editData)) ? "<input type='hidden' id='dataId' name='id' value='".$editData['id']."'>": "";
        if($editData == false) { $editData = []; }
        foreach($complexStringArray as $fieldArray){
            if(!is_array($fieldArray)){
                $html .= $this->renderHiddenField($fieldArray);
            }else {
                foreach($fieldArray as $field){

                    if(isset($field['show_in_modal']) && $field['show_in_modal'] == "false"){
                        continue;
                    }

                    switch(trim($field['tip'])){
                        case "text":
                            $html .= $this->renderInputText($field,$editData);
                            break;
                        case "textarea":
                            $html .= $this->renderTextArea($field,$editData);
                            break;
                        case "check":
                            $html .= $this->renderInputCheck($field,$editData);
                            break;
                        case "date":
                            $html .= $this->renderInputDate($field,$editData);
                            break;
                        case "email":
                            $html .= $this->renderInputEmail($field,$editData);
                            break;
                        case "phone":
                            $html .= $this->renderInputPhone($field,$editData);
                            break;
                        case "color":
                            $html .= $this->renderInputColor($field,$editData);
                            break;
                        case "html":
                            $html .= $this->renderHTMLEditor($field,$editData);
                            break;
                        case "combo":
                            $html .= $this->renderComboBox($field,$editData);
                            break;
                        case "radio":
                            $html .= $this->renderRadioButton($field, $editData);
                            break;
                        case "checklist":
                            $html .= $this->renderCheckList($field,$editData);
                            break;
                        case "file":
                            $html .= $this->renderInputTypeFile($field,$editData);
                            break;
                        case "combomultiple":
                            $html .= $this->renderComboMultiple($field,$editData);
                            break;
                        case "image":
                            $html .= $this->renderImage($field,$editData);
                            break;
                        case "table":
                            $html .= $this->renderTable($field, $editData);
                            break;
                        
                    }
                }
            }
        }

        $html .= "</form>";
        return $html;
    }
    
    /**
     * Render hidden field for the modal
     *
     * @param  mixed $field
     * @return string
     */
    public function renderHiddenField( $field){
        if(!is_array($field)){
            return "<input type='hidden' value='$field' name='PKey'>";
        }
        return "<input type='hidden' value='".$field['polje']."' name='".$field['polje']."' >";
    }
    
    /**
     * Render input type text for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderInputText( $field,  $data = null){
        $edit = ($field['edit']) ? "" : "disabled";
        $print = "<div class=\"edit-row row-textfield\">";
        $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label>';
        if($data != null){
            $print .= '<input type="text" name="' . $field['polje'] . '" '.$edit.' value="' . $data[$field['polje']] . '" class="form-control">';
        }else {
            $print .= '<input type="text" name="' . $field['polje'] . '" '.$edit.' value="" class="form-control">';
        }
        $print .= "</div>";
        return $print;
    }
    
    /**
     * Render input type phone for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderInputPhone(array $field, array $data = null){
        //! ispisi ga kao input type tel
        $edit = ($field['edit']) ? "" : "disabled";
        $print = "<div class=\"edit-row row-phonefield\">";
        if($data != null){
            $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label><input type="tel" name="' . $field['polje'] . '" '.$edit.'  value="' . $data[$field['polje']] . '"  class="form-control">';
        } else {
            $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label><input type="tel" name="' . $field['polje'] . '" '.$edit.'   class="form-control">';
        }
        $print .= "</div>";

        return $print;
    }
    
    /**
     * Render input type email for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderInputEmail(array $field, array $data=null){
         //! ispisi ga kao input type email
        $edit = ($field['edit']) ? "" : "disabled";
         $print = "<div class=\"edit-row row-emailfield\">";
         if($data != null){
             $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label><input type="email" name="' . $field['polje'] . '" '.$edit.' value="' . $data[$field['polje']] . '"  class="form-control">';
         } else {
            $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label><input type="email" name="' . $field['polje'] . '" '.$edit.'  class="form-control">';
         }
         $print .= "</div>";
         return $print;
    }
    
    /**
     * Render input type color for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderInputColor(array $field, array $data = null){
        $edit = ($field['edit']) ? "" : "disabled";
        $print = "<div class=\"edit-row row-colorfield\">";
        if($data != null){
            $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label><input type="color" name="' . $field['polje'] . '" '.$edit.' value="' . $data[$field['polje']] . '" class="form-control">';
        } else {
            $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label><input type="color" name="' . $field['polje'] . '" '.$edit.' class="form-control">';
        }
        $print .= "</div>";
        return $print;
    }
    
    /**
     * Render textarea for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderTextArea(array $field, array $data=null) {
        $explodedAttr = explode(" ",$field['attr']);
        $edit = ($field['edit']) ? "" : "disabled";
        $limit = $explodedAttr[1];
        $print = "<div class=\"edit-row row-textarea row-counter\">";
        $print .= "<label class=\"edit-label\">" . $field['opis'] . "</label>";
        $print .= "<div class=\"field-counter\">";
        if($data != null){
            $print .= "<textarea data-counter=\"true\" name=" . $field['polje'] . " '.$edit.' data-max=\"$limit\" class=\"form-control\">" . $data[$field['polje']] . "</textarea>";
        } else {
            $print .= "<textarea data-counter=\"true\" name=" . $field['polje'] . " '.$edit.' data-max=\"$limit\" class=\"form-control\"></textarea>";
        }
        $print .= "<div id=\"charNum\" class=\"num-counter\" data-charvalue=\"\"><span></span></div>";
        $print .= "</div>";
        $print .= "</div>";
        return $print;
    }
    
    /**
     * Render input type check for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderInputCheck(array $field, array $data=null) {
        $edit = ($field['edit']) ? "" : "disabled";
        //! ispisi ga kao checkbox
        $print = "<div class=\"edit-row row-checkbox\">";
        if ($data != null && $data[$field['polje']] == 1) {
            $selected = "checked";
        } else {
            $selected = "";
        }
        $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label><input type="checkbox" '.$edit.' name="' . $field['polje'] . '" ' . $selected . '  class="form-control">';
        $print .= "</div>";
        return $print;
    }
    
    /**
     * Render HTML Editor for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderHTMLEditor(array $field, array $data = null){
        $edit = ($field['edit']) ? true : false;
        $print = "";
        if($edit){
            $print = "<div class=\"edit-row row-html\">";
            if($data != null){
                $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label><textarea data-type="html" class="stranica" id="' . $field['polje'] . '" name="' . $field['polje'] . '" rows="10" cols="80">' . $data[$field['polje']] . '</textarea>';
            } else {
                $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label><textarea data-type="html" class="stranica" id="' . $field['polje'] . '" name="' . $field['polje'] . '" rows="10" cols="80"></textarea>';
            }
            $print .= "</div>";
        }
        return $print;
    }
    
    /**
     * Render input type date for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderInputDate(array $field, array $data=null){
        //! ispisi ga kao input type date
        $edit = ($field['edit']) ? "" : "disabled";
        $dateToday = date("Y-m-d");
        if($data != null){
            if (strlen($data[$field['polje']]) > 10) {
                // $query[$value['polje']]
                $strToTime = strtotime($data[$field['polje']]);
                $timeToDate = date("Y-m-d", $strToTime);
                $data[$field['polje']] = $timeToDate;
            }
        }

        $print = "<div class=\"edit-row row-datefield\">";
        if($data != null){
            $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label><input type="date" name="' . $field['polje'] . '" '.$edit.' min="' . $dateToday . '" value="' . $data[$field['polje']] . '"  class="form-control">';
        } else {
            $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label><input type="date" name="' . $field['polje'] . '" '.$edit.' min="' . $dateToday . '"  class="form-control">';
        }
        $print .= "</div>";
        return $print;
    }
    
    /**
     * Render select field for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderComboBox(array $field, array $data=null)
    {
        //! Ispisi ga ako je combobox
        $edit = ($field['edit']) ? "" : "disabled";
        $dataModel = new DataModel();
        $comboSelect = $dataModel->getDataFromQuery($field['comboupit']);
        $print = "<div class=\"edit-row row-selectlist\">";
        $print .= "<label class=\"edit-label\">" . $field['opis'] . "</label><select id='combo' name='" . $field['polje'] . "' ".$edit." class='form-select' data-type='select2-ini'>";
        foreach ($comboSelect as $combo) {
            $comboField = $field['naziv_polja'];
            $comboField = trim($comboField);
            if ($data != null && $combo['id'] == $data[$comboField]) {
                $print .= '<option value=' . $combo['id'] . ' selected>' . $combo['naziv'] . '</option>';
            } else {
                $print .= '<option value=' . $combo['id'] . '>' . $combo['naziv'] . '</option>';
            }
        }
        $print .= "</select>";
        $print .= "</div>";
        return $print;
    }
    
    /**
     * Render select multiple for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderComboMultiple(array $field, array $data=null)
    {
        //! Ispisi ga ako je combobox
        $edit = ($field['edit']) ? "" : "disabled";
        $dataModel = new DataModel();
        $id = $data['id'];
        $comboSelect = $dataModel->getDataFromQuery($field['comboupit']);
        $print = "<div class=\"edit-row row-selectlist row-selectlist-multiple\">";
        $print .= "<label class=\"edit-label\">" . $field['opis'] . "</label>
                    <select id='combo' name='" . $field['polje'] . "[]' class='form-select' $edit data-type='select2-ini' multiple>";
        foreach ($comboSelect as $combo) {
            $comboField = $field['naziv_polja'];
            if(!isset($field['pivot_id'])){
                if ($combo['id'] == $data[$comboField]) {
                    $print .= '<option value=' . $combo['id'] . ' selected>' . $combo['naziv'] . '</option>';
                } else {
                    $print .= '<option value=' . $combo['id'] . '>' . $combo['naziv'] . '</option>';
                }
            } else {
                $pivot_checker_field = $field['pivot_conn_check'];
                $combo_pivot_checker_field = $combo[$pivot_checker_field];
                if($combo_pivot_checker_field != null){
                    if(str_contains($combo_pivot_checker_field,",")) { 
                        $pivotConnectionCheckerField = explode(",",$combo_pivot_checker_field);
                    } else{
                        $pivotConnectionCheckerField[] = $combo_pivot_checker_field;
                    }
                }
                if (isset($pivotConnectionCheckerField) && in_array($id,$pivotConnectionCheckerField)) {
                    $print .= '<option value=' . $combo['id'] . ' selected>' . $combo['naziv'] . '</option>';
                } else {
                    $print .= '<option value=' . $combo['id'] . '>' . $combo['naziv'] . '</option>';
                }
                unset($pivotConnectionCheckerField);
            }
            
            
        }
        $print .= "</select>";
        $print .= "</div>";
        return $print;
    }
    
    /**
     * Input type radio for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderRadioButton(array $field, array $data=null)
    {
        $fullValues = $field['values'];
        $edit = ($field['edit']) ? "" : "disabled";
        $fullValues = explode(",", $field['values']);
        $print = "<div class=\"edit-row row-radiolist\">";
        $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label>';
        $print .= "<div class=\"radio-list\">";
        foreach ($fullValues as $index => $val) {
            $newVal = explode("=", $val);
            $label = trim($newVal[0]);
            $radioValue = trim($newVal[1]);

            if (trim($data[$field['polje']]) == $radioValue) {
                $selected = "checked";
            } else {
                $selected = "";
            }

            $print .= "<label class=\"radio-label\">$label<input type=\"radio\" id=\"$label\" name=\"" . $field['polje'] . "\" $selected value=\"$radioValue\" $edit class=\"form-control\"></label>";
        }
        $print .= "</div>";
        $print .= "</div>";

        return $print;
    }
    
    /**
     * Render checklist for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderCheckList(array $field, array $data = null)
    {
         //! ispisi ga kao checkbox
         $edit = ($field['edit']) ? "" : "disabled";
         $fullValues = $field['values'];
         $fullValues = explode(",", $field['values']);
         $print = "<div class=\"edit-row row-checkbox\">";
         $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label>';
         $selected = "";
         foreach ($fullValues as $index => $val) {
             $label = trim($val);
             //! label
             if (str_contains($data[$field['polje']], ",")) {
                 $data[$field['polje']] = explode(",", $data[$field['polje']]);
             }
             if (is_array($data[$field['polje']])) {
                 foreach ($data[$field['polje']] as $sentValue) {
                     $print .= "AAA";
                     if ($sentValue == $label) {
                         $selected = "checked";
                     } else {
                         $selected = "";
                     }
                 }
             } else {
                 if ($data[$field['polje']] == $label) {
                     $selected = "checked";
                 } else {
                     $selected = "";
                 }
             }
             $print .= "<label class=\"radio-label\">$label<input $edit type=\"checkbox\" id=\"$label\" value=\"$label\" name=\"" . $field['polje'] . "[]\" $selected class=\"form-control\"></label>";
         }
         $print .= "</div>";
         return $print;
    }
    
    /**
     * Render input type file for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderInputTypeFile(array $field, array $data = null)
    {
        $dataModel = new DataModel();
        $edit = ($field['edit']) ? "" : "disabled";
        $prefix = $field['prefix'];
        $labela = $field['opis'];
        $id = $data['id'];
        $poljeFile = $field['polje'];
        $query = $field['extupit'];
        $foreignKey = $field['foreign_key'];
        $print = "<div class=\"edit-row row-newimage\">";
        $print .= "<label class=\"edit-label\">Fajlovi</label>";

        if (isset($value['ext_table'])) {
            $getAllFiles = $dataModel->getDataFromQueryWihParam($query,$foreignKey,$id);
            if (count($getAllFiles) > 0) {
                foreach ($getAllFiles as $index => $file) {
                    $print .= "<div class=\"single-image\"><div class=\"preview-holder\"><a href='" . $file['path'] . "' target='_blanc' title='" . $file['file_name'] . "'><img onerror=\"this.onerror=null;this.src='/assets/img/no_image.webp';\" src='/assets/img/file.png'  class='preview'/></a></div>";
                    $print .= "<div class=\"img-options\">";
                    $print .= "<button class='btn btn-xs btn-danger deleteFile' data-filefield='".$field['polje']."'  data-filesrc='file' data-filetable='" . $field['ext_table'] . "'  data-elementid='" . $id . "' data-table='" . $field['ext_table'] . "'  data-id='" . $file['id'] . "' title='Obriši fajl'><i class=\"ri-delete-bin-2-line\"></i></button>";
                    $print .= "</div>";
                    $print .= "</div>";
                }
            }
        }
        $print .= "</div>";
        $print .= "<div class=\"edit-row row-newimage\">";
        $print .= "<label class=\"edit-label\">$labela</label>";

        $print .= "<input type='file' name='$poljeFile' $edit  class='form-control new-file' accept=\"" . $field['accept'] . "\">";
        $print .= "</div>";
        return $print;
    }
    
    /**
     * Render image logic for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderImage(array $field, array $data = null)
    {
        if(isset($data) && !empty($data)){
            $id = $data['id'];
            $edit = ($field['edit']) ? "" : "disabled";
            $podatak_za_slike = $GLOBALS['podatak_za_slike'];
            $table = $GLOBALS['route_info']['table'];
            $dataModel = new DataModel();
            $countSlika = 0;
             if ($field['src'] == "database" && $data != null) {
                $sqlSlike = $field["imageupit"];
                $table = $field['putanja'];
                $nazivTabele = $field['tabela'];
                $imgPolja = $field['sva_polja'];
                if (isset($field['new_img_polje'])) {
                    $nazivPolja = $field['new_img_polje'];
                } else {
                    $nazivPolja = $field['polje'];
                }
                // var_dump($sqlSlike);
                $poljeZaPodatak = $field['id_polja'];
                $poljeZaIspis = $field['naziv_polja'];
                $id = $data[$poljeZaPodatak];
    
                $getAllSlike = $dataModel->getDataFromQueryWihParam($sqlSlike,$poljeZaIspis,$id);
    
    
                $print = "<input type='hidden' name='img-table' id='img-table' value='$nazivTabele' >";
                $print .= "<input type='hidden' name='img-table-fields' id='img-table-fields' value='$imgPolja' >";
                if (!empty($getAllSlike)) {
                    $countSlika = count($getAllSlike);
                    $print .= "<div class=\"edit-row row-imagelist\"><input type='hidden' name='imageCount' value='$countSlika' ><label class=\"edit-label\">Slike</label>";
                    $print .= "<div class=\"all-images\">";
                    foreach ($getAllSlike as $slika) {
                        $base64Img = base64_encode($slika['data']);
                        $print .= "<div class=\"single-image\"><div class=\"preview-holder\"><img onerror=\"this.onerror=null;this.src='".$GLOBALS['domain']."/assets/img/no_image.webp';\" src='" . $GLOBALS['domain'] . $table. "/image/" . $slika[$podatak_za_slike] . "/" . $slika["tip"] . "'  class='preview'/></div>";
                        $print .= "<div class=\"img-options\">";
                        $print .= "<button class='btn btn-xs btn-primary changeImage' data-type='database' data-imagefield='".$field['polje_za_sliku']."' data-dataid='".$data['id']."' data-imgtable='" . $nazivTabele . "' data-id='" . $slika['id'] . "' title='Promeni sliku'><i class=\"ri-image-edit-line\"></i></button>";
    
                        if ($slika["tip"] != $GLOBALS['primary-image']) {
                            $print .= "<button class='btn btn-xs btn-danger deleteImage' data-imgfield='".$field['polje']."'  data-imgsrc='" . $field['src'] . "' data-imgtable='" . $nazivTabele . "'  data-elementid='" . $id . "' data-table='" . $table . "' data-tip='" . $slika["tip"] . "' data-id='" . $slika['id'] . "' title='Obriši sliku'><i class=\"ri-delete-bin-2-line\"></i></button>";
                            $print .= "<button class='btn btn-xs btn-warning makePrimaryImg' data-imgtable='" . $nazivTabele . "'  data-type='" . $slika["tip"] . "' data-elementid ='" . $id . "' data-id='" . $slika['id'] . "' title='Postavi kao osnovnu sliku'><i class=\"ri-landscape-line\"></i></button>";
                        }
                        $print .= "</div>";
                        $print .= "</div>";
                    }
                    $print .= "</div>";
                    $print .= "</div>";
                }
            } else if($field['src'] != 'database' && $data != null) {
                $prefix = $field['prefix'];
                if($prefix[0] == "/"){
                    $prefix = ltrim($prefix,"/");
                }
                @$sqlSlike = $field["imageupit"];
                @$nazivTabele = $field['tabela'];
                $poljeZaPodatak = $field['naziv_polja'];
                if (isset($field['new_img_polje'])) {
                    $nazivPolja = $field['new_img_polje'];
                } else {
                    $nazivPolja = $field['polje'];
                }
                // var_dump($poljeZaPodatak);
                if(isset($field['id_polja'])){
                    $poljeZaIspis = $field['id_polja'];
                }
                if(isset($field['sva_polja'])){
                    $imgPolja = $field['sva_polja'];
                }
                // var_dump($query[$poljeZaPodatak]);
                if (!isset($data[$poljeZaPodatak]) || $data[$poljeZaPodatak] == NULL) {
                    $data[$poljeZaPodatak] = "";
                }
    
                if (!str_contains($data[$poljeZaPodatak], $prefix)) {
                    $slika_path = $prefix . $data[$poljeZaPodatak];
                } else {
                    $slika_path = $data[$poljeZaPodatak];
                }
    
                if (isset($field['opis'])) {
                    $labela = $field['opis'];
                } else {
                    $labela = "Slike";
                }
    
    
                //! Obicno ima jedna slika, ali imamo slucajeve kad ima i vise
                if (isset($sqlSlike)) {
                    $print = "<input type='hidden' name='img-table' id='img-table' value='$nazivTabele' >";
                    $print .= "<input type='hidden' name='img-table-fields' id='img-table-fields' value='$imgPolja' >";
                    $getAllSlike = $dataModel->getDataFromQueryWihParam($sqlSlike,$poljeZaIspis,$id);
                    $countSlika = count($getAllSlike);
                    $print .= "<div class=\"edit-row row-imagelist\"><input type='hidden' name='imageCount' value='" . @$countSlika . "' ><label class=\"edit-label\">$labela</label>";
                    $print .= "<div class=\"all-images\">";
                    if (count($getAllSlike) > 0) {
                        foreach ($getAllSlike as $slika) {                        
                            $print .= "<div class=\"single-image\"><div class=\"preview-holder\"><img onerror=\"this.onerror=null;this.src='".$GLOBALS['domain']."/assets/img/no_image.webp';\" src='" .$GLOBALS['main_project_url'] .'/'. $slika['img_path'] . "'  class='preview'/></div>";
                            $print .= "<div class=\"img-options\">";
                            $print .= "<button class='btn btn-xs btn-primary changeImage'  data-fieldid='$poljeZaPodatak' data-imgtable='" . $nazivTabele . "' data-id='" . $slika['id'] . "' title='Promeni sliku'><i class=\"ri-image-edit-line\"></i></button>";
    
                            if ($slika["tip"] != $GLOBALS['primary-image']) {
                                $print .= "<button class='btn btn-xs btn-danger deleteImage' data-imgfield='".$field['polje']."'  data-imgsrc='" . $field['src'] . "' data-imgtable='" . $nazivTabele . "'  data-elementid='" . $id . "' data-table='" . $table . "' data-tip='" . $slika["tip"] . "' data-id='" . $slika['id'] . "' title='Obriši sliku'><i class=\"ri-delete-bin-2-line\"></i></button>";
                                $print .= "<button class='btn btn-xs btn-warning makePrimaryImg' data-imgtable='" . $nazivTabele . "'  data-type='" . $slika["tip"] . "' data-elementid ='" . $id . "' data-id='" . $slika['id'] . "' title='Postavi kao osnovnu sliku'><i class=\"ri-landscape-line\"></i></button>";
                            }
                            $print .= "</div>";
                            $print .= "</div>";
                        }
                    }
                } else {
                    $print = "<div class=\"edit-row row-imagelist\"><input type='hidden' name='imageCount' value='" . @$countSlika . "' ><label class=\"edit-label\">$labela</label>";
                    $print .= "<div class=\"all-images\">";
                    //! Jedna slika
                    $print .= "<div class=\"single-image\"><div class=\"preview-holder\"><img src='" .$GLOBALS['main_project_url'] . $slika_path . "' onerror=\"this.onerror=null;this.src='".$GLOBALS['domain']."/assets/img/no_image.webp';\"  class='preview'/></div>";
                    $print .= "<div class=\"img-options\">";
                    $print .= "<button class='btn btn-xs btn-primary changeImage' data-fieldid='$poljeZaPodatak' data-imgtable='" . $nazivTabele . "' data-id='$id' title='Promeni sliku'><i class=\"ri-image-edit-line\"></i></button>";
    
                    $print .= "<button class='btn btn-xs btn-danger deleteImage' data-imgfield='".$field['polje']."' data-imgpath='" . $slika_path . "' data-imgsrc='" . $field['src'] . "' data-imgtable='" . $nazivTabele . "'  data-elementid='" . $id . "' data-table='" . $table . "' data-tip='" . $id . "' data-id='" . $id . "' title='Obriši sliku'><i class=\"ri-delete-bin-2-line\"></i></button>";
                    $print .= "</div>";
                    $print .= "</div>";
                }
                $print .= "</div>";
                $print .= "</div>";
            }
            if(!isset($field['no-add']) && $data != null){
                $print .= "<div class=\"edit-row row-newimage\">";
                $print .= "<label class=\"edit-label\">Dodaj novu sliku</label><input type='file' data-maintable='".$field['glavna_tabela']."' data-imagefield='".$field['polje_za_sliku']."' data-insertfield='$poljeZaIspis' data-fieldid='$nazivPolja'  data-action='new' data-imgtablefields='" . $imgPolja . "' data-imgtable='" . $nazivTabele . "' class='newImage form-control' name='newImage'>
                        <input type='hidden' name='newImage64' data-fieldid='$nazivPolja' name='newImage64' class='imgBase64' data-action='new'>";
                $print .= "</div>";
            }
            if($data == null){
                $nazivPolja = $field['polje'];
                if(isset($field['sva_polja'])){
                    $imgPolja = $field['sva_polja'];
                } else {
                    $imgPolja = null;
                }
                if(isset($field['naziv_tabele'])){
                    $nazivTabele = $field['naziv_tabele'];
                }else {
                    $nazivTabele = null;
                }
                $print = "<div class=\"edit-row row-newimage\">";
                $print .= "<label class=\"edit-label\">Dodaj novu sliku</label><input type='file' data-fieldid='$nazivPolja'  data-action='new' data-type='standalone' data-imgtablefields='" . $imgPolja . "' data-imgtable='" . $nazivTabele . "' class='newImage form-control' name='newImage'>
                        <input type='hidden' name='newImage64' data-fieldid='$nazivPolja' name='newImage64' class='imgBase64' data-action='new'>";
                $print .= "</div>";
            }
            return $print;
        }
    }
    
    /**
     * Render table for the modal
     *
     * @param  array $field
     * @param  array $data
     * @return string
     */
    public function renderTable(array $field, array $data = null) {
        $id = $data['id'];
        $columns = explode(",", $field['columns']);
        $query = str_replace("{id}", $id, $field['tableupit']);
        $dataModel = new DataModel();
        $data_details = $dataModel->getDataFromQuery($query);
        $print = "<div class=\"edit-row row-table-view\">";
        $print .= "<label class=\"edit-label\">" . $field['opis'] . '</label>';
        $print .= "<table>";
        $print .= "<thead><tr>";
        foreach ($columns as $column) {
            $print .= "<th>$column</th>";
        }
        $print .= "</tr></thead>";
        $print .= "<tbody>";
        foreach ($data_details as $detail) {
            $print .= "<tr>";
            foreach ($columns as $column) {
                $print .= "<td>" . $detail[$column] . "</td>";
            }
            $print .= "</tr>";
        }
        $print .= "</tbody>";
        $print .= "</table>";
        $print .= "</div>";

        return $print;
    }
}
