<?php

namespace App\Http\Controllers;

use DB;
use Toastr;
use Session;
use Carbon\Carbon;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Post;
use App\Models\Order;
use App\Models\About;
use App\Models\Course;
use App\Models\Batch;
use App\Models\Team;
use App\Models\Slider;
use App\Models\Coupons;
use App\Models\Seminer;
use App\Models\RealState;
use App\Models\RealState_msg;
use App\Models\RealState_setting;
use App\Models\Service;
use App\Models\Category;
use App\Models\Messsage;
use App\Models\Sponsore;
use App\Models\ClassList;
use App\Models\Purchases;
use App\Models\CourseVideo;
use App\Models\Contactus;
use App\Models\Event;
use App\Models\Marketplace;
use App\Models\WebHosting;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use App\Models\OrderDetails;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use App\Models\ServicePackage;
use App\Models\DiscountRequest;
use App\Models\WebHostingOrder;
use Illuminate\Support\Facades\Auth;
use Gloudemans\Shoppingcart\Facades\Cart;

class HomeController extends Controller
{
    //
    public function home(){
       $categories=Category::where('status',1)->get();
       $seminers=Seminer::where('status',1)->with('teacher')->get();
       $courses=Course::where('status',1)->latest()->get();
       $total_courses = Course::count();

       $orders =Order::where('status',1)->latest()->get();
       $total_orders = $orders->count();
       $courseVideos = CourseVideo::where('status',1)->get();
       $testimonials=Testimonial::where('status',1)->with('user')->get();
       $offline_courses=Course::where('offline_or_online',0)->where('status',1)->get();
       $online_courses=Course::where('offline_or_online',1)->where('status',1)->get();
       $teachers=DB::table('users')->where('role_id', 4)->where('status',1)->get();
       $totalTeachers = $teachers->count();
       $students=DB::table('users')->where('role_id', 2)->where('status',1)->get();
       $totalStudents = $students->count();
       $services=Service::where('status',1)->latest()->get();
       $blogs=Blog::where('status',1)->latest()->get();
       $teams = Team::get();
       $site_setting=SiteSetting::first();
       $sponsores=Sponsore::where('status',1)->get();
       $posts=Post::where('status',1)->get();
       $sliders = Slider::where('status', 1)->latest()->get();
       $about = About::where('status',1)->latest()->first();
       $marketplace_logos = Marketplace::where('status', 1)->get();
       

       return view('index',compact('courseVideos','marketplace_logos','about','total_courses','totalTeachers','totalStudents','total_orders','sliders','teams','students','categories','courses','offline_courses','online_courses', 'teachers', 'testimonials', 'site_setting', 'sponsores', 'posts', 'seminers','services','blogs'));
    }


    public function event(){

      $events = Event::where('status',1)->get();
      return view('event',compact('events'));
    }

    public function blog_details($slug)
    {
      $blog = Blog::where('slug', $slug)->first();

       return view('blog_details',compact('blog'));
    }

    public function page_details($slug)
    {
      $item = Page::where('slug', $slug)->first();
       return view('page_details',compact('item'));
    }

    public function categoryCourse($slug){
        $category=Category::where('slug',$slug)->first();
        $courses=Course::where('category_id',$category->id)->where('status',1)->paginate(6);
        $categories=Category::where('status',1)->get();
        return view('frontend_pages.category_courses',compact('category','courses','categories'));
    }

    // realstate

    public function realstate(){

      $realStates = RealState::where('status',1)->get();
      $RealState_setting = RealState_setting::where('status', 1)->orderBy('id', 'desc')->first();
      return view('frontend_pages.realstate',compact('realStates','RealState_setting'));
    }

    public function realstate_details($id){
      $realState = RealState::where('id',$id)->first();
      $RealState_setting = RealState_setting::where('status', 1)->orderBy('id', 'desc')->first();
      return view('frontend_pages.realstate-details',compact('realState','RealState_setting'));
    }

    public function realState_msg(Request $request){
      $data=new RealState_msg();
      $data->name=$request->name;
      $data->email=$request->email;
      $data->phone=$request->phone;
      $data->message=$request->message;
      $data->save();
      return redirect()->back()->withSuccess('Message send successfully');

    }


    public function sortBy(Request $request){

       if($request->sort_by ==1){
         $courses=Course::where('category_id',$request->category_id)->where('status',1)->latest()->get();
       }
       if($request->sort_by ==2){
        $courses=Course::where('category_id',$request->category_id)->where('status',1)->get();
      }
      if($request->sort_by ==3){
        $courses=Course::where('category_id',$request->category_id)->orderBy('price','asc')->get();
      }
      if($request->sort_by ==4){
        $courses=Course::where('category_id',$request->category_id)->orderBy('price','desc')->get();
      }

      return view('frontend_pages.search_result',compact('courses'));
    }

    public function addToCart($id){
    if(Cart::content()->count()<1){
      $course=Course::findOrFail($id);
      Cart::add(
       $course->id,
       $course->title,
       1,
       $course->price,
      );

        // cart session save
        session(['course_id' => $course->id]);

        return redirect()->route('my.cart')->with('success', 'Course added to cart');

      // return response()->json(['success'=>'Course added to cart']);
    }
    else{
      return redirect()->route('my.cart')->with('error', 'You can checkout only one course at a time.');
      // return response()->json(['warning'=>'You can checkout only one course at a time.
      // ']);
    }

    }


    public function myCart(){
      $cart=Cart::content()->first();
     if($cart){
      session(['course_id' => $cart->id]);
     }
      return view('frontend_pages.mycart',compact('cart'));
    }
    public function cartDelete($id){
      Cart::remove($id);
      $cart=Cart::content();
      // return view('frontend_pages.mycart',compact('cart'));
      return response()->json(['error'=>'Course removed from cart']);
    }

    public function couponSubmit(Request $request){
       $check_coupon=Coupons::where('coupon_code',$request->coupon)->first();
       if($check_coupon){
         $count=$check_coupon->count;
         $days=$check_coupon->days;
         $limit=$check_coupon->coupon_limit;
         $discount=$check_coupon->discount;
         $expire_date=(new Carbon($check_coupon->created_at))->addDays($days);
         $today_date=now();
         if($today_date<$expire_date && $count<$limit){
          Session::put('coupon_id',$check_coupon->id);

           return response()->json(['discount'=>$discount,'success'=>'Coupon added']);
         }
         else{
           return response()->json(['error'=>'Coupon is not useable']);
         }


         $discount=$check_coupon->discount;

       }
       else{
        return response()->json(['errorr'=>'Coupone is not valid']);
       }

    }
    public function courseDetails($slug){
      $data=Course::where('slug',$slug)->with('teacher')->with('classlist')->first();
      $datas=ClassList::get();

      return view('frontend_pages.single-course-details',compact('data', 'datas' ));
    }

    public function loginCheckout(Request $request){
        $final_price=$request->final_price;
        $total_count=$request->total_count;
        $coupon_id=Session::get('coupon_id');
        $coupon=Coupons::where('id',$coupon_id)->first();
        Session::put('coupon',$coupon);
        $course=Course::where('id',Session::get('course_id'))->first();
        $payment_methods=PaymentMethod::where('status',1)->get();

        if($coupon){
          $coupon_discount=$coupon->discount;

        }else{
          $coupon_discount=0;
        }

        Session::put('total_count',$total_count);
        Session::put('final_price',$final_price);
        Session::put('course',$course);
        Session::put('coupon_discount',$coupon_discount);

      if(!Auth::user()){
        Session::put('checkout','checkout');

        return redirect()->route('student-login');
      }
      else{
        return redirect()->route('checkout');
      }

    }
    public function getPaymentMethod(Request $request){
      $data=PaymentMethod::where('id',$request->id)->first();
      return response()->json($data);
   }
   public function confirmOrder(Request $request){
    $course_id=Session::get('course_id');
    $coupon_id=Session::get('coupon_id');
    $coupon_data=Coupons::where('id',$coupon_id)->first();
    if($coupon_data){
      $coupon_data->count=$coupon_data->count+1;
      $coupon_data->update();
    }

  //  dd($request->all());
    $data=new Order();
    $data->course_id=$course_id;
    $data->coupon_id=$coupon_id;
    $data->payment_method_id=$request->payment_method_id;
    $data->transaction_id=$request->transaction_id;
    $data->payment_transition_number=$request->payment_transition_number;
    $data->quantity=$request->quantity;
    $data->amount=$request->amount;
    $data->user_id=Auth::user()->id;
    $data->status=0;
    $data->save();

    $order_details=new OrderDetails();
    $order_details->order_id=$data->id;
    $order_details->course_id=$course_id;
    $order_details->status=0;
    Cart::destroy();
    // $order_details->save();
    // Toastr::success('Confirm Order Successfull');
    return redirect()->route('student.order')->with('success','Confirm Order Succesfull');

   }
   public function checkout(){
    $coupon_id=Session::get('coupon_id');
    $coupon=Coupons::where('id',$coupon_id)->first();
    $payment_methods=PaymentMethod::where('status',1)->get();
    $total_count=Session::get('total_count');
    $final_price=Session::get('final_price');
     $course =Session::get('course');
      $coupon_discount=Session::get('coupon_discount');
      return view('frontend_pages.checkout',compact('final_price','course','coupon','coupon_discount','total_count','payment_methods'));

   }
   public function studentOrder(){
    $user=Auth::user();
    $orders=Order::where('user_id',$user->id)->get();

    return view('frontend_pages.orders',compact('orders'));
   }

   public function courses()
   {
       $courses = Course::where('status',1)->latest()->get();
       $categories = Category::where('status',1)->get();
       return view('pages.courses', compact('courses', 'categories'));
   }



   public function contactus()
   {

       return view('pages.contactus');
   }



   public function submit_message(Request $request)
   {

      $this->validate($request, [
          'name' => 'required|',
          'email' => 'required',
          'message' => 'required',
      ]);

      $data = new Contactus();
      $data->name = $request->name;
      $data->email = $request->email;
      $data->message = $request->message;
      $data->status = 0;
      $data->save();

      return redirect()->back()->withSuccess('Message send successfully');


   }


   public function search_course(Request $request)
   {
        $name = $request->name;
        $category_id = $request->category_id;

        $courses = Course::where(function($filter) use ($name, $category_id) {
                       if (!empty($name) || $name != '') {
                           $filter->where('name', '>=' , $name);
                       }
                       if (!empty($category_id) || $category_id != '') {
                           $filter->where('category_id', $category_id);
                       }
                   })
                ->get();

      return view('pages.search_course', compact('courses'));


   }
   public function blogs()
   {
     $blogs=Blog::where('status',1)->latest()->get();
     return view('blogs',compact('blogs'));
   }

   public function aboutUs()
   {
       $testimonials=Testimonial::where('status',1)->with('user')->get();
       $courses=Course::where('status',1)->latest()->get();
       $total_courses = Course::count();

       $orders =Order::where('status',1)->latest()->get();
       $total_orders = $orders->count();

       $teachers=DB::table('users')->where('role_id', 4)->where('status',1)->get();
       $totalTeachers = $teachers->count();
       $students=DB::table('users')->where('role_id', 2)->where('status',1)->get();
       $totalStudents = $students->count();
       $teams = Team::all();
       $logos = Marketplace::where('status', 1)->get();

      $about = About::where('status',1)->latest()->first();

    return view('about-us',compact('teams','logos','about','testimonials','total_courses','total_orders','totalTeachers','totalStudents'));
   }

    public function contactUss()
   {

    $site_setting=SiteSetting::first();
    return view('contact-us',compact('site_setting'));
   }




   public function messageSubmit(Request $request)
   {
      $data=new Messsage();
      $data->name=$request->name;
      $data->email=$request->email;
      $data->phone=$request->phone;
      $data->message=$request->message;
      $data->save();
      return redirect()->back()->withSuccess('Message send successfully');
   }
   public function service($slug)
   {
    $data=Service::where('slug',$slug)->first();

    $services=Service::where('status',1)->latest()->get();
    $service_packages=ServicePackage::where('service_id',$data->id)->get();
    return view('service',compact('data','services','service_packages'));
   }
   public function all_services(){
    $services=Service::where('status',1)->latest()->get();
    return view('all_services',compact('services'));
   }
   public function hosting()
   {
    $hostings=WebHosting::where('status',1)->get();
    return view('hosting',compact('hostings'));
   }
   public function hostingOrder($slug)
   {
    $data=WebHosting::where('slug',$slug)->first();
    return view('hosting_order',compact('data'));
   }
   public function hostingOrderSubmit(Request $request)
   {
      $data=new WebHostingOrder();
      $data->webhosting_id=$request->webhosting_id;
      $data->domain_name=$request->domain_name;
      $data->customer_name=$request->customer_name;
      $data->email=$request->email;
      $data->phone=$request->phone;
      $data->address=$request->address;
      $data->customer_bkash_number=$request->customer_bkash_number;
      $data->transaction_id=$request->transaction_id;
      $data->order_note=$request->order_note;
      $data->is_check=0;
      $data->status='pending';
      $data->save();
      return redirect()->route('hosting.order.success');

   }
   public function hostingOrderSuccess(){
    return view('hosting_order_complete');
   }
   public function domain()
   {
    return view('domain');
   }

   public function discountRequest(Request $request){

      $data= new DiscountRequest();
      $data->course_id = $request->course_id;
      $data->name=$request->name;
      $data->phone=$request->phone;
      $data->note=$request->note;
      $data->mentor_id = $request->mentor_id;
      $data->save();

      $url = "https://sms.freebirdsit.com/api/v3/sms/send";
      $api_key = '179|9FyeuUHuheSdu4XpAoiZv30wWwTR0vGZ85at7boze27e3399';
      $message = 'আপনার ডিসকাউন্ট রিকোয়েস্ট অনুগ্রহটি গ্রহণ করা হলো |অনুগ্রহ করে আপনার মেন্টরের সাথে যোগাযোগ করুন';

      if (!str_starts_with($data->phone, '+880')) {
          $to = '+880' . $data->phone;
      }

      $data = [
          "sender_id" => 8809601012414,
          "recipient" => $to,
          "type" => "plain",
          "message" => $message
      ];
      $ch = curl_init();
      curl_setopt($ch, CURLOPT_URL, $url);
      curl_setopt($ch, CURLOPT_POST, 1);
      curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
      curl_setopt($ch, CURLOPT_HTTPHEADER, array(
          'Accept: application/json',
          'Content-Type: application/json',
          'Authorization: Bearer ' . $api_key
      ));
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
      $response = curl_exec($ch);
      curl_close($ch);
      $response = json_decode($response,true);
      // Check if the message is sent successfully

      Toastr::success('তোমার রিকুয়েস্ট গ্রহন করা হলো');
      return redirect()->back();

   }
}
