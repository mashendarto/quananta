@component('mail::message')
# Pesan Kontak Baru Menerima

**Nama:** {{ $submission->name }}  
**Email:** {{ $submission->email }}  
**Tanggal:** {{ $submission->created_at->format('d F Y, H:i') }}

---

## Pesan:

{{ $submission->message }}

{{-- End of message --}}
Terima kasih,<br>
{{ config('app.name') }}
@endcomponent
