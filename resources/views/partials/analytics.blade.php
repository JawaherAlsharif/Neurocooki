{{-- Vercel Web Analytics: page views only, no cookies; skipped on our own machines --}}
@unless (app()->environment('local', 'testing'))
<script>window.va = window.va || function () { (window.vaq = window.vaq || []).push(arguments); };</script>
<script defer src="/_vercel/insights/script.js"></script>
@endunless
