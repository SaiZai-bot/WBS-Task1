<?php

namespace App\Controllers;

class Product extends BaseController {
    public function index() {

        $data['title'] = "Product List";
        
        $data['products'] = [
            ['id' => 1, 'name' => 'Product 1',  'price' => 100.00, 'stock' => 10],
            ['id' => 2, 'name' => 'Product 2',  'price' => 150.00, 'stock' => 50],
            ['id' => 3, 'name' => 'Product 3',  'price' => 160.00, 'stock' => 70],
            ['id' => 4, 'name' => 'Product 4',  'price' => 190.00, 'stock' => 90],
            ['id' => 5, 'name' => 'Product 5',  'price' => 90.00, 'stock' => 100]
        ];

        return view('include/head_product_view', $data)
            .view('include/nav_view')

            //for productss
            .view('productTable_view', $data)
            .view('include/foot_view');
    }

    public function add(){
        $data['title'] = "Add Product";

        return view('include/head_view', $data)
            .view('include/nav_view')
            .view('productAdd_view')
            .view('include/foot_view');

    }

    public function edit($id = null) {
        $data['title'] = "Edit Product";

        $products = [
            ['id' => 1, 'name' => 'Product 1', 'price' => 100.00, 'stock' => 10],
            ['id' => 2, 'name' => 'Product 2', 'price' => 150.00, 'stock' => 50],
            ['id' => 3, 'name' => 'Product 3', 'price' => 160.00, 'stock' => 70],
            ['id' => 4, 'name' => 'Product 4', 'price' => 190.00, 'stock' => 90],
            ['id' => 5, 'name' => 'Product 5', 'price' => 90.00, 'stock' => 100]
        ];

        $data['product'] = null;
        foreach ($products as $product) {
            if ($product['id'] == $id) {
                $data['product'] = $product;
                break;
            }
        }

        if ($data['product'] === null) {
            return redirect()->to('/product');
        }

        return view('include/head_view', $data)
            .view('include/nav_view')
            .view('productEdit_view', $data)
            .view('include/foot_view');
    }


    public function view($id = null){
        $data['title'] = "View Product";

        $products = [
            ['id' => 1, 'name' => 'Product 1', 'price' => 100.00, 'stock' => 10],
            ['id' => 2, 'name' => 'Product 2', 'price' => 150.00, 'stock' => 50],
            ['id' => 3, 'name' => 'Product 3', 'price' => 160.00, 'stock' => 70],
            ['id' => 4, 'name' => 'Product 4', 'price' => 190.00, 'stock' => 90],
            ['id' => 5, 'name' => 'Product 5', 'price' => 90.00, 'stock' => 100]
        ];

        $data['product'] = null;
        foreach ($products as $product) {
            if ($product['id'] == $id) {
                $data['product'] = $product;
                break;
            }
        }

        if ($data['product'] === null) {
        return redirect()->to('/product');
    }

        return view('include/head_view', $data)
            . view('include/nav_view')
            . view('product_view', $data)
            . view('include/foot_view');
    }


        }

?>