@extends('layout')
@section('content')
 
<div class="card">
  <div class="card-header">Enrollment Application</div>
  <div class="card-body">
      
      <form action="{{ url('enrollments') }}" method="post">
        {!! csrf_field() !!}
        <label>Enrollments Number</label></br>
        <input type="text" name="enroll_no" id="enroll_no" class="form-control"></br>


        <label>batch Id</label></br>
         <select name="batch_id" id="batch_id" class="form-control" required>
            <option value="">Select Batch Id</option>
            @foreach($batches as $id=>$name)
                <option value="{{ $id}}">{{ $name }}</option>
            @endforeach
        </select>
        <!-- <input type="text" name="batch_id" id="batch_id" class="form-control"></br> -->


        <label>Student Id</label></br>
           <select name="student_id" id="student_id" class="form-control" required>
            <option value="">Select Student Id</option>
            @foreach($students as $id=>$name)
                <option value="{{ $id}}">{{ $name }}</option>
            @endforeach
        </select>
        <!-- <input type="text" name="student_id" id="student_id" class="form-control"></br> -->

        <label>Join Date</label></br>
        <input type="date" name="join_date" id="join_date" class="form-control"></br>


        <label>Fee</label></br>
        <input type="text" name="fee" id="fee" class="form-control"></br>


        <input type="submit" value="Save" class="btn btn-success"></br>
    </form>
   
  </div>
</div>
 
@stop