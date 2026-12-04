@extends('emails.layouts.base')

@section('title', $subjectLine ?? config('padukuhan.name'))
@section('eyebrow', $eyebrow ?? 'Informasi Padukuhan')

@section('content')
    <h2 style="margin: 0 0 12px 0; font-size: 18px; color: #1E3A5F;">Halo {{ $user->name }},</h2>
    <p style="margin: 0 0 16px 0; font-size: 15px; line-height: 1.65; color: #334155; white-space: pre-line;">{{ $bodyText }}</p>

    @if (! empty($ctaUrl) && ! empty($ctaLabel))
        <p style="margin: 22px 0;">
            <a href="{{ $ctaUrl }}" style="display: inline-block; background-color: #2563EB; color: #FFFFFF; text-decoration: none; font-weight: 700; font-size: 14px; padding: 12px 22px; border-radius: 6px;">
                {{ $ctaLabel }}
            </a>
        </p>
    @endif
@endsection
