@extends('layout')
@section('content')
 
<div class="card">
  <div class="card-header">Payment Edit Page</div>
  <div class="card-body">
      
      <form action="{{ url('payments/' .$payments->id) }}" method="post">
        {!! csrf_field() !!}
        @method("PATCH")
        <input type="hidden" name="id" id="id" value="{{$payments->id}}" id="id" />



           <label>Enrollment No</label></br>
        <select name="enrollment_id" id="enrollment_id" class="form-control" required>
            <option value="">Select Enrollment No</option>
            @foreach($enrollments as $id=>$enroll_no)
                <option value="{{ $id}}">{{ $enroll_no }}</option>
            @endforeach
        </select>
        
        <label>Paid Date</label></br>
        <input type="date" name="course_id" id="course_id" value="{{$payments->paid_date}}" class="form-control"></br>
        <label>Amount</label></br>
        <input type="text" name="start_date" id="start_date" value="{{$payments->amount}}" class="form-control"></br>
        <input type="submit" value="Update" class="btn btn-success"></br>
    </form>
   
  </div>
</div>
 
@endsection