<?php

namespace App\Http\Controllers;

use App\Models\ImageGallery;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;

class ImageGalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $images = ImageGallery::latest()->get();
        return view('index',compact('images'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $file = $request->file('image');
        $name = uniqid().'.'.$file->getClientOriginalExtension();
        $uploadPath = public_path('uploads/');

        if(!file_exists($uploadPath)){
            mkdir($uploadPath,0777,true);
        }

        $img = Image::read($file)
            ->resize(300, 300, function ($constraint){
                $constraint->aspectRatio();
            });

        $img->save(public_path('uploads/'.$name));

        ImageGallery::create([
            'image' => "uploads/".$name
        ]);

        return redirect()->route('images.index')->with('success','Image uploaded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ImageGallery $imageGallery)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ImageGallery $imageGallery)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ImageGallery $imageGallery)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ImageGallery $imageGallery)
    {
        //
    }
}
