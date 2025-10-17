<?php
namespace App\Http\Controllers;

use App;
use Auth;
use App\Models\Payment;

class ReportController extends Controller
{
    public function report1($pid)
    {
        // Fetch payment with relations
        $payment = Payment::with('enrollment.student','enrollment.batch')->findOrFail($pid);

        // Create PDF wrapper
        $pdf = App::make('dompdf.wrapper');

        // Safe printed by
        $printedBy = Auth::check() ? Auth::user()->name : 'System';

        // HTML content with Bootstrap styling
        $html = '
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; background-color: #4CAF50; color: white; padding: 10px 0; }
                .info { margin: 20px 0; }
                .info p { margin: 5px 0; }
                table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                table, th, td { border: 1px solid black; }
                th, td { padding: 10px; text-align: left; }
                .footer { margin-top: 20px; }
                .footer span { display: block; margin: 3px 0; }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>Payment Receipt</h2>
            </div>

            <div class="info">
                <p><strong>Receipt No:</strong> '.$pid.'</p>
                <p><strong>Date:</strong> '.$payment->paid_date.'</p>
                <p><strong>Enrollment No:</strong> '.$payment->enrollment->enroll_no.'</p>
                <p><strong>Student Name:</strong> '.$payment->enrollment->student->name.'</p>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>'.$payment->enrollment->batch->name.'</td>
                        <td>'.$payment->amount.'</td>
                    </tr>
                </tbody>
            </table>

            <div class="footer">
                <span><strong>Printed By:</strong> '.$printedBy.'</span>
                <span><strong>Printed Date:</strong> '.date('Y-m-d').'</span>
            </div>
        </body>
        </html>
        ';

        $pdf->loadHTML($html);
        return $pdf->stream('payment_receipt_'.$pid.'.pdf');
    }
}
