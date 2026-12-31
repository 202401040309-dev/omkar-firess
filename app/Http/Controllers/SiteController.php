<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
class SiteController extends Controller
{
    public function home(){ return view('pages.home'); }
    public function about(){ return view('pages.about'); }
    public function services(){ return view('pages.services'); }
    public function systems(){ return view('pages.systems'); }
    public function experience(){ return view('pages.experience'); }
    public function contact(){ return view('pages.contact'); }
    public function enquiry(Request $request){
        $data=$request->validate([
            'name'=>['required','string','max:120'],
            'phone'=>['required','string','max:30'],
            'email'=>['required','email','max:190'],
            'service'=>['nullable','string','max:120'],
            'message'=>['required','string','max:5000'],
        ]);
        $path=storage_path('app/private/enquiries.csv');
        if(!is_dir(dirname($path))) mkdir(dirname($path),0755,true);
        $fp=fopen($path,'a');
        if(!$fp) return back()->withInput()->withErrors(['form'=>'Unable to save your enquiry. Please call us directly.']);
        flock($fp,LOCK_EX); fputcsv($fp,[now()->toDateTimeString(),$data['name'],$data['phone'],$data['email'],$data['service']??'General enquiry',$data['message']]); flock($fp,LOCK_UN); fclose($fp);
        return redirect()->route('contact')->with('status','Thank you. Your enquiry has been received. Our team will get in touch.');
    }
}
