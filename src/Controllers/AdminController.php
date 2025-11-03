<?php

namespace AdminPanel\Controllers;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use AdminPanel\Core\View;
use AdminPanel\Core\Auth;
use AdminPanel\Models\NavModel;
use AdminPanel\Models\DataModel;
use AdminPanel\Models\ImportModel;
use AdminPanel\Services\ModalService;
use AdminPanel\Services\DataService;

class AdminController extends BaseController
{
    public $navModel;
    private $modalService;

    public function getNavModel(){
        return $this->navModel;
    }

    public function __construct()
    {
        parent::__construct();
        $this->navModel = new NavModel(); // Initialize the UserModel
        $this->modalService = new ModalService();
        Auth::check(); // Restrict access to logged-in users
    }

    public function index(Request $request, $id = null)
{
    $user_role_id = $_SESSION['user']['role_id'];
    $navigation = $this->getNavModel()->getNavRoutes($user_role_id);
    $navigationStatic = $this->getNavModel()->getStaticNavRoutes($user_role_id);
    $currentPath = $request->getPathInfo(); // Returns the current URI path (e.g., '/admin' or '/admin/123')
    $pathData = $this->getNavModel()->getNavRouteInfo($currentPath);
    $dataModel = new DataModel();
    $headers = $dataModel->getPanelHeaders($pathData['id_panel']);
    $headers = $headers[1];


    $modals = $this->modalService->getModalsForRole($user_role_id);

    $GLOBALS['route_info']['path'] = $pathData['url'];
    $GLOBALS['route_info']['table'] = $pathData['naziv_baza'];
    $GLOBALS['route_info']['id_panel'] = $pathData['id_panel'];
    $GLOBALS['route_info']['data_type'] = $pathData['tip'];
    $GLOBALS['route_info']['actions'] = array_values(array_filter((explode(",",$pathData['akcije']))));
    
    if ($id === null) {
        // Logic for /admin
        View::renderTemplate('pages/admin', [
            'title' => 'Admin Dashboard',
            'navigation' => $navigation,
            'navigationStatic' => $navigationStatic,
            'currentPath' => $currentPath,
            'modals' => $modals
        ]);
    } else {
        // Logic for /admin/{id}
        View::renderTemplate('pages/admin', [
            'title' => 'Admin Detail',
            'navigation' => $navigation,
            'navigationStatic' => $navigationStatic,
            'id' => $id,
            'currentPath' => $currentPath,
            'headers' => $headers,
            'modals' => $modals
        ]);
    }
}

    public function home()
    { 
        $user_role_id = $_SESSION['user']['role_id'];
        $navigation = $this->getNavModel()->getNavRoutes($user_role_id);
        $navigationStatic = $this->getNavModel()->getStaticNavRoutes($user_role_id);
        // Render the template with the dashboard page
        View::renderTemplate('pages/home', [
            'title' => 'Admin',
            'navigation' => $navigation,
            'navigationStatic' => $navigationStatic
        ]); 
    }

    public function getHeaders(Request $request, $id_panel = null) 
    {
        if(is_array($id_panel)){
            $id_panel = $id_panel[0];
        }

        $dataModel = new DataModel();
        $headers = $dataModel->getPanelHeaders($id_panel);
        $headers = $headers[1];
        header('Content-Type: application/json; charset=utf-8');
        return json_encode($headers);
    }

    public function getData(Request $request, $id_panel = null)
    {
        if(is_array($id_panel)){
            $id_panel = $id_panel[0];
        }
        $dataModel = new DataModel();
        $data = $dataModel->getPanelData($id_panel);
        $results = array(
            "sEcho" => 1,
            "iTotalRecords" => count($data),
            "iTotalDisplayRecords" => count($data),
            "aaData" => $data
        );
        header('Content-Type: application/json; charset=utf-8');
        // Wrapping in 'data' key for DataTables
        return json_encode($results);
    }

    public function getModalContent(Request $request, $parameters)
    {
        $currentPath = $request->getPathInfo(); // Returns the current URI path (e.g., '/admin' or '/admin/123')
        $pathData = $this->getNavModel()->getNavRouteInfo($currentPath);
        $GLOBALS['route_info']['table'] = $pathData['naziv_baza'];
        $parameters = array_unique($parameters);
        $url = $parameters['url'];
        if(isset($parameters['id'])){
            $id = $parameters['id'];
        }
        $type = $parameters['type'];
        $content = 'Modal content not found.';

        // Getting the right content for the modal.
        $dataModel = new DataModel();
        $complexStringArray = $dataModel->getPanelHeaders($url,$type);
        if($complexStringArray){
            if(!isset($parameters['id'])){
                $content = $this->modalService->renderModalData($complexStringArray);
            } else {
                $editData = $dataModel->getPanelDataById($url,$id);
                $content = $this->modalService->renderModalData($complexStringArray,$editData);
            }
        }
        return new Response($content, 200);
    }

    //! Poziva se i ako pise 0 references.
    public function saveData(Request $request) 
    {
        $currentPath = $request->getPathInfo(); // Returns the current URI path (e.g., '/admin' or '/admin/123')
        $currentPath = str_replace("/save","",$currentPath);
        $pathData = $this->getNavModel()->getNavRouteInfo($currentPath);
        $dataService = new DataService();
        $processData = $dataService->save($request->request->all(),$pathData['id_panel'],$pathData['naziv_baza']);
        return $processData;
    }

    //! Poziva se i ako pise 0 references.
    public function removeData(Request $request)
    {
        $currentPath = $request->getPathInfo(); // Returns the current URI path (e.g., '/admin' or '/admin/123')
        $currentPath = str_replace("/remove","",$currentPath);
        $pathData = $this->getNavModel()->getNavRouteInfo($currentPath);
        $dataService = new DataService();
        $processData = $dataService->remove($request->request->all(),$pathData['naziv_baza']);
        return $processData;
    }

    public function getImage(Request $request, $parameters)
    {
        $currentPath = $request->getPathInfo(); // Returns the current URI path (e.g., '/admin' or '/admin/123')
        $pathData = $this->getNavModel()->getNavRouteInfo($currentPath);
        $GLOBALS['route_info']['table'] = $pathData['naziv_baza'];
        $field = $GLOBALS['config']['podatak_za_slike'];
        $parameters = array_unique($parameters);
        $dataModel = new DataModel();
        $image = $dataModel->getImageByType($parameters['data'],$parameters['type'], $field);
        header("Content-Type: image/jpg");
        echo $image;
    }

    public function saveImage(Request $request, $parameters)
    {
        $currentPath = $request->getPathInfo(); // Returns the current URI path (e.g., '/admin' or '/admin/123')
        $pathData = $this->getNavModel()->getNavRouteInfo($currentPath);
        $GLOBALS['route_info']['table'] = $pathData['naziv_baza'];
        $field = $GLOBALS['config']['podatak_za_slike'];
        $parameters = array_unique($parameters);
        $type = $parameters['type'];
        $imageId = $parameters['data'];
        $dataModel = new DataModel();
        $image = $dataModel->processDBImage($_POST,$type, $field, $imageId);
        return $image;
    }

    public function removeImage(Request $request, $parameters)
    {
        $currentPath = $request->getPathInfo(); // Returns the current URI path (e.g., '/admin' or '/admin/123')
        $pathData = $this->getNavModel()->getNavRouteInfo($currentPath);
        $GLOBALS['route_info']['table'] = $pathData['naziv_baza'];
        $field = $GLOBALS['config']['podatak_za_slike'];
        $parameters = array_unique($parameters);
        $imageId = $parameters['data'];
        $dataModel = new DataModel();
        $image = $dataModel->deleteDBImage($_POST, $imageId);
        return $image;
    }

    public function bulkInsert(Request $request, $parameters)
    {
        $currentPath = $request->getPathInfo(); // Returns the current URI path (e.g., '/admin' or '/admin/123')
        $currentPath = explode("/bulk-insert/",$currentPath);
        $currentPath = $currentPath[0];
        $pathData = $this->getNavModel()->getNavRouteInfo($currentPath);
        $GLOBALS['route_info']['table'] = $pathData['naziv_baza'];
        $bazaPriprema = $pathData['baza_priprema'];
        $bulkInsertPolja = $pathData['bulk_insert_polja'];
        $parameters = array_unique($parameters);
        $type = $parameters['data']; //! Tip bulk insert-a
        $importModel = new ImportModel();
        $newBulkImport = $importModel->bulkImport($_POST, $bazaPriprema, $bulkInsertPolja );
        if($newBulkImport)
        {
            return true;
        }
        return false;
    }

}