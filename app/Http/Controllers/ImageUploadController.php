<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Image; // Imageモデルをインポート

class ImageUploadController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->extension();
            $path = $image->storeAs('public/images', $imageName);

            // データベースに保存
            $imageModel = new Image;
            $imageModel->path = 'images/' . $imageName;
            $imageModel->save();

             return redirect()->back()->with('success', '画像がアップロードされました。');
        }

        return redirect()->back()->with('error', '画像のアップロードに失敗しました。');
    }
}
