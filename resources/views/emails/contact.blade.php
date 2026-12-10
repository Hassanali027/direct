{{-- Admin email for the Contact Us form: only the fields that form has. --}}
@php
    $th = 'border: 1px solid #ddd; padding: 12px; text-align: left; font-size: 14px; background-color: #3498DB; color: #ffffff; width: 30%; font-weight: bold;';
    $td = 'border: 1px solid #ddd; padding: 12px; text-align: left; font-size: 14px; color: #333333; background-color: #ffffff;';
    $filled = fn ($key) => trim((string) ($data[$key] ?? '')) !== '' && ($data[$key] ?? '') !== 'N/A';
@endphp
<!DOCTYPE html>
<html>
<head>
    <link rel="icon" href="{{ asset('images/favicon-direct-custom-boxes.png') }}" type="image/png">
</head>
<body style="background-color: #f9f9f9; padding: 20px;">
    <h2 style="text-align: center; color: #3498DB; font-family: Arial, sans-serif; margin-bottom: 20px; font-size: 24px;">
        New Contact Us Request Received
    </h2>
    <table style="width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto;">
        @if($filled('name'))
        <tr>
            <th style="{{ $th }}">Client Name:</th>
            <td style="{{ $td }}">{{ $data['name'] }}</td>
        </tr>
        @endif

        @if($filled('email'))
        <tr>
            <th style="{{ $th }}">Client Email:</th>
            <td style="{{ $td }}">{{ $data['email'] }}</td>
        </tr>
        @endif

        @if($filled('phone'))
        <tr>
            <th style="{{ $th }}">Client Phone:</th>
            <td style="{{ $td }}">{{ $data['phone'] }}</td>
        </tr>
        @endif

        @if($filled('subject'))
        <tr>
            <th style="{{ $th }}">Subject:</th>
            <td style="{{ $td }}">{{ $data['subject'] }}</td>
        </tr>
        @endif

        @if($filled('message'))
        <tr>
            <th style="{{ $th }}">Message:</th>
            <td style="{{ $td }}">{!! nl2br(e($data['message'])) !!}</td>
        </tr>
        @endif

        @if($filled('product_name'))
        <tr>
            <th style="{{ $th }}">Product Page:</th>
            <td style="{{ $td }}">{{ $data['product_name'] }}</td>
        </tr>
        @endif

        <tr>
            <th style="{{ $th }}">Source:</th>
            <td style="{{ $td }}">{{ $data['source'] ?? 'Contact Us' }}</td>
        </tr>
    </table>
</body>
</html>
