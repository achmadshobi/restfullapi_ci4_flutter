<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Products extends BaseController
{
    protected ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        return $this->response->setJSON($this->productModel->findAll());
    }

    public function show($id = null)
    {
        $data = $this->productModel->find($id);

        if (!$data) {
            return $this->response->setStatusCode(404)->setJSON([
                'message' => 'Product not found'
            ]);
        }

        return $this->response->setJSON($data);
    }

    public function create()
    {
        $data = $this->request->getJSON(true);

        $validation = \Config\Services::validation();

        $validation->setRules([
            'name' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Nama produk wajib diisi',
                    'min_length' => 'Nama produk minimal 3 karakter'
                ]
            ],
            'price' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Harga wajib diisi',
                    'numeric' => 'Harga harus berupa angka'
                ]
            ],
            'description' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'Deskripsi wajib diisi',
                    'min_length' => 'Deskripsi minimal 3 karakter'
                ]
            ]
        ]);

        if (!$validation->run($data ?? [])) {
            return $this->response->setJSON([
                'message' => 'Validation failed',
                'errors' => $validation->getErrors()
            ])->setStatusCode(422);
        }

        $id = $this->productModel->insert([
            'name' => $data['name'],
            'price' => $data['price'],
            'description' => $data['description'],
        ]);

        return $this->response->setJSON([
            'message' => 'Product created',
            'id' => $id
        ])->setStatusCode(201);
    }

    public function update($id = null)
    {
        $existing = $this->productModel->find($id);

        if (!$existing) {
            return $this->response->setStatusCode(404)->setJSON([
                'message' => 'Product not found'
            ]);
        }

        $data = $this->request->getJSON(true);

        $validation = \Config\Services::validation();
        $validation->setRules([
            'name' => 'required|min_length[3]',
            'price' => 'required|numeric',
            'description' => 'required|min_length[3]',
        ]);

        if (!$validation->run($data ?? [])) {
            return $this->response->setJSON([
                'message' => 'Validation failed',
                'errors'  => $validation->getErrors()
            ])->setStatusCode(422);
        }

        $this->productModel->update($id, [
            'name' => $data['name'],
            'price' => $data['price'],
            'description' => $data['description'],
        ]);

        return $this->response->setJSON([
            'message' => 'Product updated'
        ]);
    }

    public function delete($id = null)
    {
        $existing = $this->productModel->find($id);

        if (!$existing) {
            return $this->response->setStatusCode(404)->setJSON([
                'message' => 'Product not found'
            ]);
        }

        $this->productModel->delete($id);

        return $this->response->setJSON([
            'message' => 'Product deleted'
        ]);
    }
}
