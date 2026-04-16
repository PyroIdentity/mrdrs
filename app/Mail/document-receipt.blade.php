<h2>Document Request Receipt</h2>

<p>Hi {{ $data['name'] }},</p>

<p>Your request has been successfully submitted.</p>

<hr>

<p><b>Tracking Code:</b> {{ $data['tracking_code'] }}</p>
<p><b>Document:</b> {{ $data['document'] }}</p>
<p><b>Amount:</b> ₱{{ $data['amount'] }}</p>
<p><b>Deadline:</b> {{ $data['deadline'] }}</p>

<hr>

<p><b>Payment Instructions (In Office):</b></p>
<p>Please prepare ₱{{ $data['amount'] }} and pay at Barangay Hall before the deadline.</p>
<p>Location: Taytay Municipal Hall, Manila East Rd, Taytay, 1920 Rizal, Philippines</p>
<p>For more information, please visit FAQs or contact support on our website.</p>

<hr>

<p><b>Payment Instructions (Online):</b></p>
<p>You can pay using GCash on our number: 0915 458 2617 or +63 915 458 2617</p>
<p>Prepare ₱{{ $data['amount'] }} and send the payment to the number above</p>
<p>For more information, please visit FAQs or contact support on our website.</p>

<p>Thank you!</p>