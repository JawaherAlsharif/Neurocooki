@extends('emails.layout')

@section('body')
 <h2 style="margin:18px 0 10px">{{ $title }}</h2>
 @foreach ($lines as $line)
  <p style="margin:6px 0">{{ $line }}</p>
 @endforeach
 @if ($buttonUrl)
  <p style="margin:24px 0 6px"><a href="{{ $buttonUrl }}" style="background:#E7A35A;color:#3B241C;border:2px solid #5A2E22;border-radius:12px;padding:12px 26px;font-weight:700;text-decoration:none">{{ $buttonText }}</a></p>
 @endif
@endsection
