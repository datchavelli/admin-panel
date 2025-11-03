<?php
namespace AdminPanel\Core;

class View
{
    public static function renderTemplate($content, $data = [])
    {
        $data['content'] = $content; // Add the content path to the data
        extract($data);
        require __DIR__ . '/../Views/templates/myAdminBasic.php';
    }
}
