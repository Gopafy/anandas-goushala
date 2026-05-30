<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Contact Enquiry</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <h2>New Website Enquiry</h2>
    <p>A new enquiry has been submitted through the website contact form.</p>
    <hr>
    <p><strong>Name:</strong> {{ $enquiry->name }}</p>
    <p><strong>Email:</strong> {{ $enquiry->email }}</p>
    <p><strong>Phone:</strong> {{ $enquiry->phone ?? 'Not provided' }}</p>
    <p><strong>Subject:</strong> {{ $enquiry->subject }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $enquiry->message }}</p>
    <hr>
    <p>Please log in to the <a href="{{ route('admin.login') }}">Admin Panel</a> to manage this enquiry.</p>
</body>
</html>
