<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Banner;
use App\Models\Boat;
use App\Models\About;
use App\Models\Blog;
use App\Models\Testimonial;
use App\Models\Contact;
use App\Models\Logo;
use App\Models\BoatImage;
use App\Models\ShipFeature;

use DB;
class AdminController extends Controller
{
    /*public function __construct()
    {
        $this->middleware(['admin']); // Apply admin middleware to all methods
    }*/
    public function home(){
        return view('admin/index');
    }
    public function login(Request $request){
        $email=$request->email;
        $password=$request->password;
        $check=DB::table('admins')->Where('email',$email)->Where('password',$password)->first();
        if($check){
          return redirect()->route('dashboard');
        }else{
            return redirect()->route('login')->with('msg','Invalid Credentials');
        }
    }
    public function dashboard(){
        $count=Boat::count();
        return view('admin/dashboard',compact('count'));
    }
    public function banner(){
        $data=Banner::first();
        return view('admin/banner',compact('data'));
    }
    public function updatebanner(Request $request){
        $data=Banner::first();
        $data->name=$request->heading;
        if($request->hasFile('video')){
            $video=$request->file('video');
            $videoName=time().'.'.$video->getClientOriginalExtension();
            $video->move(public_path('uploads'), $videoName);
            $data->video=$videoName;
        }
        $saved=$data->save();
        if($saved){
            return redirect()->route('banner')->with('msg2','Data Updated Successfully');
        }
    }
    public function boats(){
        $boats=Boat::all();
        return view('admin/boat_services',compact('boats'));
    }
    public function addboat(){
        return view('admin/add_boat');
    }
    public function storeboat(Request $request){
        $request->validate([
            'heading'=>'required',
            'price'=>'required',
            'capacity'=>'required',
            'length'=>'required',
            'power'=>'required',
            'length'=>'required',
            'dcp'=>'required',
            'file'=>'required',
            'images'=>'required'
        ]);
        $boat=new Boat;
        $boat->heading=$request->heading;
        $boat->price=$request->price;
        $boat->capacity=$request->capacity;
        $boat->length=$request->length;
        $boat->power=$request->power;
        $boat->description=$request->dcp;
        if($request->hasFile('file')){
            $file=$request->file('file');
            $extension=$file->getClientOriginalExtension();
            $filename=time().'-'.$extension;
            $file->move('admin/uploads/',$filename);
            $boat->image=$filename;
        }
        $saved=$boat->save();
        if($saved){
            $lastId=Boat::latest()->value('id');
            if($request->hasFile('images')){
                $images = $request->file('images');
                foreach ($images as $image) {
                    $extension = $image->getClientOriginalExtension();
                    $filename = time() . '-' . uniqid() . '.' . $extension;
                    $image->move('admin/uploads/', $filename);

                    // Create a new BoatImage record for each image
                    $boatImage = new BoatImage;
                    $boatImage->boat_id = $lastId;
                    $boatImage->image = $filename;
                    $boatImage->save();
                }
            }
            if(isset($request->features)){
                foreach ($request->features as $key => $f) {
                    $feature = new ShipFeature;
                    $feature->boat_id=$lastId;
                    $feature->name=$f;
                    $feature->save();
                }
            }
            return redirect()->route('boats')->with('msg2','Boat Added Successfully');
        }
    }
    public function deleteboat($id) {
        $read=Boat::Where('id',$id)->first();
        $deleted=$read->delete();
        if($deleted){
            return redirect()->route('boats')->with('msg2','Boat Deleted Successfully');   
        }
    }
    public function editboat($id){
        $data=Boat::find($id);
        return view('admin/edit_boat',compact('data'));
    }
    public function updateboat(Request $request){
        $request->validate([
            'heading'=>'required',
            'price'=>'required',
            'capacity'=>'required',
            'length'=>'required',
            'power'=>'required',
            'length'=>'required',
            'dcp'=>'required',

        ]);
        $fid=$request->id;
        $data=Boat::find($fid);
        $data->heading=$request->heading;
        $data->price=$request->price;
        $data->capacity=$request->capacity;
        $data->length=$request->length;
        $data->power=$request->power;
        $data->description=$request->dcp;
        if($request->hasFile('file')){
            $file=$request->file('file');
            $extension=$file->getClientOriginalExtension();
            $filename=time().'-'.$extension;
            $file->move('admin/uploads/',$filename);
             $data->image=$filename;
        }
        $saved=$data->save();
        if($saved){
            return redirect()->route('boats')->with('msg2','Boat Updated Successfully');
        }
    }
    public function about(){
        $about=About::first();
        return view('admin/about',compact('about'));

    }
    public function updateabout(Request $request){
        $id=$request->id;
        $data=About::find($id);
        $data->heading=$request->heading;
        $data->description=$request->dcp;
        if($request->hasFile('image')){
            $file=$request->file('image');
            $extension=$file->getClientOriginalExtension();
            $filename=time().'-'.$extension;
            $file->move('admin/uploads/',$filename);
            $data->image=$filename;

        }
        $saved=$data->save();
        if($saved){
            return redirect()->route('about')->with('msg2','Data Updated Successfully');
        }
    }
    public function blogs(){
        $blogs=Blog::all();
        return view('admin/blog',compact('blogs'));
    }
    public function addblog(){
        return view('admin/add_blog');
    }
    public function storeblog(Request $request){
        $blog=new Blog();   
        $blog->heading=$request->heading;
        $blog->description=$request->dcp;
        $request->validate([
            'heading'=>'required',
            'dcp'=>'required'
        ]);
        if($request->hasFile('image')){
            $img=$request->file('image');
            $extension=$img->getClientOriginalExtension();
            $filename=time().'-'.$extension;
            $img->move('admin/uploads/',$filename);
            $blog->image=$filename;
        }
        $saved=$blog->save();
        if($saved){
             return redirect()->route('blogs')->with('msg','Blog Added Successfully');
        }
    }
    public function editblog($id){
        $data=Blog::find($id);
        return view('admin/update_blog',compact('data'));
    }
    public function updateblog(Request $request){
        $id=$request->id;
        $data=Blog::find($id);
        $request->validate([
            'heading'=>'required',
            'dcp'=>'required'
        ]);
        $data->heading=$request->heading;
        $data->description=$request->dcp;
        if($request->hasFile('image')){
            $image=$request->file('image');
            $extension=$image->getClientOriginalExtension();
            $filename=time().'-'.$extension;
            $image->move('admin/uploads/',$filename);
            $data->image=$filename;
        }   
        $upd=$data->save();
        if($upd){
              return redirect()->route('blogs')->with('msg','Blog Updated Successfully');
        }
    }
    public function deleteblog($id){
        $data=Blog::find($id);
        $w=$data->delete();
        if($w){
             return redirect()->route('blogs')->with('msg','Blog Deleted Successfully');
        }
    }
    public function testimonials(){
        $testimonials=Testimonial::all();
        return view('admin/testimonial',compact('testimonials'));
    }
    public function addtestimonial(){
        return view('admin/add_testimonial');
    }
     public function storetestimonial(Request $request){
        $testimonial=new Testimonial();   
        $testimonial->heading=$request->heading;
        $testimonial->description=$request->dcp;
        $request->validate([
            'heading'=>'required',
            'dcp'=>'required'
        ]);
        if($request->hasFile('image')){
            $img=$request->file('image');
            $extension=$img->getClientOriginalExtension();
            $filename=time().'-'.$extension;
            $img->move('admin/uploads/',$filename);
            $testimonial->image=$filename;
        }
        $saved=$testimonial->save();
        if($saved){
             return redirect()->route('testimonials')->with('msg','Testimonial Added Successfully');
        }
    }
    public function deletetestimonial($id){
        $data=Testimonial::find($id);
        $w=$data->delete();
        if($w){
             return redirect()->route('testimonials')->with('msg','Testimonial Deleted Successfully');
        }
    }
      public function edittestimonial($id){
        $data=Testimonial::find($id);
        return view('admin/update_testimonial',compact('data'));
    }
    public function updatetestimonial(Request $request){
        $id=$request->id;
        $data=Testimonial::find($id);
        $request->validate([
            'heading'=>'required',
            'dcp'=>'required'
        ]);
        $data->heading=$request->heading;
        $data->description=$request->dcp;
        if($request->hasFile('image')){
            $image=$request->file('image');
            $extension=$image->getClientOriginalExtension();
            $filename=time().'-'.$extension;
            $image->move('admin/uploads/',$filename);
            $data->image=$filename;
        }   
        $upd=$data->save();
        if($upd){
              return redirect()->route('testimonials')->with('msg','Blog Updated Successfully');
        }
    }
    public function contact(){
        $contact=Contact::all();
        return view('admin/contact',compact('contact'));
    }
    public function delcontact($id){
        $data=Contact::find($id);
        $deleted=$data->delete();
        if($deleted){
            return redirect()->route('contactus')->with('msg','Message Deleted Successfully');
        }
    }
    public function showlogo(){
        return view('admin/logo');
    }
    public function updatelogo(Request $request){
        $w=Logo::first();
        if($request->hasFile('image')){
            $image=$request->file('image');
            $extension=$image->getClientOriginalExtension();
            $filename=time().'-'.$extension;
            $image->move('admin/uploads/',$filename);
            $w->image=$filename;
        }
        $upd=$w->save();
        if($upd){
              return redirect()->route('logo')->with('msg','Logo Updated Successfully');
        }
    }
    public function boatdetail($id){
        $data=Boat::find($id);
        $recs=BoatImage::Where('boat_id',$id)->get();
        $recs2=ShipFeature::Where('boat_id',$id)->get();
        return view('admin/view_boat_detail',compact('data','recs','recs2'));
    }
    public function deleteimage($id){
        $data=BoatImage::find($id);
        $deleted=$data->delete();
        if($deleted){
             return redirect()->route('boats')->with('msg2','Boat Deleted Successfully');   
        }
    }
    public function deletefeature($id){
        $data=ShipFeature::find($id);
        $deleted=$data->delete();
        if($deleted){
             return redirect()->route('boats')->with('msg2','Boat Feature Deleted');   
        }
    }
}
