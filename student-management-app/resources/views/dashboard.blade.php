@extends('layout')

@section('content')

<div class="container-fluid">
  <h2 class="mb-4">Welcome to Student Management Dashboard 🎓</h2>

  <div class="row g-4">
    <!-- Students -->
    <div class="col-md-3">
      <div class="card text-center p-3" style="background: linear-gradient(135deg, #007bff, #00c6ff); color: white;">
        <div class="card-body">
          <i class="bi bi-person-fill fs-1"></i>
          <h5 class="mt-2">Students</h5>
          <h3>{{ $studentCount ?? '120' }}</h3>
        </div>
      </div>
    </div>

    <!-- Teachers -->
    <div class="col-md-3">
      <div class="card text-center p-3" style="background: linear-gradient(135deg, #6610f2, #9b59b6); color: white;">
        <div class="card-body">
          <i class="bi bi-person-badge fs-1"></i>
          <h5 class="mt-2">Teachers</h5>
          <h3>{{ $teacherCount ?? '25' }}</h3>
        </div>
      </div>
    </div>

    <!-- Courses -->
    <div class="col-md-3">
      <div class="card text-center p-3" style="background: linear-gradient(135deg, #28a745, #58d68d); color: white;">
        <div class="card-body">
          <i class="bi bi-book fs-1"></i>
          <h5 class="mt-2">Courses</h5>
          <h3>{{ $courseCount ?? '15' }}</h3>
        </div>
      </div>
    </div>

    <!-- Payments -->
    <div class="col-md-3">
      <div class="card text-center p-3" style="background: linear-gradient(135deg, #f39c12, #f1c40f); color: white;">
        <div class="card-body">
          <i class="bi bi-cash-stack fs-1"></i>
          <h5 class="mt-2">Payments</h5>
          <h3>{{ $paymentTotal ?? '2500' }}</h3>
        </div>
      </div>
    </div>
  </div>

  
@endsection
