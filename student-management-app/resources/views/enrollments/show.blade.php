@extends('layout')
@section('content')
 
 
<div class="card">
  <div class="card-header">Enrollment Page</div>
  <div class="card-body">
   
 
        <div class="card-body">
        <h5 class="card-title">Enrollments : {{ $enrollments->name }}</h5>
        <p class="card-text">batch Id : {{ $enrollments->batch->name }}</p>
        <p class="card-text">Student Id : {{ $enrollments->student->name }}</p>
        <p class="card-text">Join Date: {{ $enrollments->join_date }}</p>
        <p class="card-text">Fee : {{ $enrollments->fee }}</p>
  </div>
       
    </hr>
  
  </div>
</div>
@endsection