@extends('layout')
@section('content')
   <div class="container mt-4">
    <div class="card shadow-sm rounded">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Payment Application</h4>
            <a href="{{ url('/payments/create') }}" class="btn btn-success btn-sm">
                <i class="fa fa-plus"></i> Add New Payment
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover text-center">
                    <thead class="thead-dark">
                        <tr>
                                        <th>#</th>
                                        <th>Enrollment No</th>
                                        <th>Paid Date</th>
                                        <th>Amount</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($payments as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->enrollment->enroll_no }}</td>
                                        <td>{{ $item->paid_date }}</td>
                                        <td>{{ $item->amount }}</td>


 
                                        <td>
                                            <a href="{{ url('/payments/' . $item->id) }}" title="View Payment ">
                                                <button class="btn btn-info btn-sm"><i class="fa fa-eye" aria-hidden="true">
                                                 </i> View</button></a>


                                            <a href="{{ url('/payments/' . $item->id . '/edit') }}" title="Edit Payment">
                                                <button class="btn btn-primary btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true">
                                                 </i> Edit</button></a>
 
                                            <form method="POST" action="{{ url('/payments' . '/' . $item->id) }}" accept-charset="UTF-8" style="display:inline">
                                                {{ method_field('DELETE') }}
                                                {{ csrf_field() }}

                                                <button type="submit" class="btn btn-danger btn-sm" title="Delete Payment" onclick="return confirm('Confirm delete?')">
                                                    <i class="fa fa-trash-o" aria-hidden="true"></i> Delete</button>
                                            </form>
                                            <a href="{{ url('/report/report1/' . $item->id) }}" title="Print Payment "><button class="btn btn-success btn-sm"><i class="fa fa-eye" aria-hidden="true"></i> print</button></a>

                                            

                                      </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
 
                    </div>
                </div>
            
        
    
@endsection