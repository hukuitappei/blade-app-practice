<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    public function index()
    {
        $pageTitle = '商品一覧';

        $products = collect([
            (object) [
                'name' => 'ノートパソコン',
                'category' => 'パソコン',
                'price' => 120000,
                'in_stock' => true,
            ],
            (object) [
                'name' => 'ワイヤレスマウス',
                'category' => '周辺機器',
                'price' => 3500,
                'in_stock' => true,
            ],
            (object) [
                'name' => 'キーボード',
                'category' => '周辺機器',
                'price' => 8000,
                'in_stock' => false,
            ],
        ]);

        $lastUpdated = now()->format('Y年m月d日 H:i');

        return view('products.index', compact(
            'pageTitle',
            'products',
            'lastUpdated'
        ));
    }
}
