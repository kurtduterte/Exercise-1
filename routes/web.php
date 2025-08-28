<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Exercise 1
Route::get('/hello', function () {
    return view('hello'); });

// Exercise 2
Route::get('/welcome', function () {
    $name = "John Doe";
    return view('welcome', compact('name'));
});

// Exercise 3
Route::get('/user', function () {
    $isGuest = true;
    $isAdmin = false; 
    return view('user', compact('isGuest', 'isAdmin'));
});

// Exercise 4
Route::get('/activities', function() {
    $activities = ['Running', 'Swimming', 'Cycling']; 
    return view('activities', compact('activities'));
});

// Exercise 8
Route::get('/students', function () {
    $students = [['id' => 1, 'name' => 'Alice', 'grade' => 'A'], 
    ['id' => 2, 'name' => 'Bob', 'grade' => 'B'], 
    ['id' => 3, 'name' => 'Charlie', 'grade' => 'C'],]; 
    return view('students.index', compact('students')); 
});

// Exercise 9
Route::get('/tasks', function () {
    $tasks = [];
    return view('tasks.index', compact('tasks')); 
});

// Exercise 10
Route::get('/about', function () {
    $info = "<strong>This is bold text</strong> with HTML tags."; 
    return view('about', compact('info'));
 });

// Exercise 11
Route::get('/products', function () {
    $products = ['laptop', 'Tablet', 'Smartphone', 'Monitor'];
    return view('products.index', compact('products'));
});

// Exercise 12
Route::get('/score', function() {
    $score = 75;
    return view('score', compact('score'));
});