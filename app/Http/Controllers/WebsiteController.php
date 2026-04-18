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


class WebsiteController extends Controller
{
    public function home(){
        $blogs=Blog::all();
        $boats=Boat::all();
        $testimonials=Testimonial::all();
        $about=About::first();
        return view('index',compact('blogs','boats','testimonials','about'));
    }
    public function about(){
        return view('about');
    }
    public function blog(){
        $blogs=Blog::all();
        return view('blog',compact('blogs'));
    }
    public function contact(){
        return view('contact');
    }
    public function blogdetail($id){
        $find=Blog::find($id);
        return view('blogdetail',compact('find'));
    }
    public function storecontact(Request $request){
        $request->validate([
            'username'=>'required',
            'email'=>'required|email',
            'subject'=>'required',
            'message'=>'required'
        ]);
        $contact=new Contact();
        $contact->name=$request->username;
        $contact->email=$request->email;
        $contact->subject=$request->subject;
        $contact->message=$request->message;
        $inserted=$contact->save();
        if($inserted){
            return redirect()->route('contact')->with('msg','Message Sent Successfully');
        }
    }

}
