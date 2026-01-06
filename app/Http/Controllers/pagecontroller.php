<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class PageController extends Controller
{

    
    public function home(){
        return view('home');

    }
    public function about(){
                return view('about');

    }
    public function contact(){
                return view('contact');

    }
    public function user($name){
        return view('user', ['name' => $name]);
    }

    public function product(){
        $products = [
    ['name' =>'Laptop','price' =>800],
    ['name' =>'Phone','price' =>500],
];

 return view('products' , ['products' => $products]);
    }
    
}


// what happens when you visit /about ?
// it will display the about view in the resources file
//who decides which method will be excuted?
//the route file will be the one who decides that method.
//where is the view rendered ?
//in the browser.


//the name was passed as a parameter in the url and we stored it using the name variable.

// 1️⃣ What is a Resource Controller?
// A Resource Controller is a special type of controller that is built to handle all CRUD operations (Create, Read, Update, Delete)

// 2️⃣ What methods does it generate automatically?
// Laravel automatically generates 7 standard CRUD methods inside your controller.


// 3️⃣ Why is it useful in CRUD systems?
// A CRUD system is all about managing data records


// How many routes were created automatically?
// When you use a resource controller:
//  7 routes are created automatically.


// When should we use a resource controller?
// whenever you are working with a CRUD



// - What is the difference between:
// ```php
// Route::get('/products', ...)
// ```
// and
// ```php
// Route::resource('products', ...)
// ```




// When you write:
// Route::resource('products', ProductController::class);
// // Laravel automatically creates 7 routes:
// Route::get('/products', ...) creates only one route.
// Route::resource('products', ...) creates a complete CRUD system.






// 1️⃣ When should I use a **normal controller**?
// A normal controller is used when your logic does not follow full CRUD.


// 2️⃣ When should I use a **resource controller**?
// A resource controller is for database entities that support CRUD.


// 3️⃣ What is the full request flow?

// Browser / API Client
//         ↓
//        Route
//         ↓
//    Controller  ← decision & logic
//         ↓
//      Model     ← database
//         ↓
//       View / JSON
//         ↓
//      Response to user