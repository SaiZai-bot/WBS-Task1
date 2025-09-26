<?php

namespace App\Controllers;

class Product extends BaseController {
    public function index() {
        $data = array(
            'title' => 'TW32 App - Add User',
        );

        return view('include/head_view', $data)
            .view('include/nav_view')
            .view('product_view')
            .view('include/foot_view');
    }
}

?>