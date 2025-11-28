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
    public function edit(ImageGallery $image)
    {
        return view('edit',compact('image'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ImageGallery $image)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $file = $request->file('image');
        $name = uniqid().'.'.$file->getClientOriginalExtension();
        $uploadPath = public_path('uploads/');

        if($file && $image->image && file_exists(public_path($image->image))){
            unlink(public_path($image->image));
        }

        $img = Image::read($file)
            ->resize(300, 300, function ($constraint){
                $constraint->aspectRatio();
            });

        $img->save(public_path('uploads/'.$name));

        $image->update([
            'image' => "uploads/".$name
        ]);

        return redirect()->route('images.index')->with('success','Image uploaded successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ImageGallery $image)
    {
        if($image && file_exists(public_path($image->image))){
            unlink(public_path($image->image));
        }
        $image->delete();

        return redirect()->route('images.index')->with('success','Image deleted successfully.');
    }
}
