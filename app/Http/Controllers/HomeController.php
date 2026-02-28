<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() { /* 顯示所有資料列表 */ }

    public function create() { /* 顯示新增資料的表單頁面 */ }

    public function store(Request $request) { /* 處理新增資料的儲存動作 */ }

    public function show(string $id) { /* 顯示單一筆詳細資料 */ }

    public function edit(string $id) { /* 顯示編輯資料的表單頁面 */ }

    public function update(Request $request, string $id) { /* 處理更新資料的動作 */ }

    public function destroy(string $id) { /* 處理刪除資料的動作 */ }
}
