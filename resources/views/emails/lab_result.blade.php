@component('mail::message')
# Your Lab Result is Attached

Dear {{ $labResult->patient_name }},

Please find your lab result attached to this email.

This document is confidential and intended for your use only.

Thank you for choosing HealthCare Diagnostic.

Regards,<br>
{{ config('app.name') }}
@endcomponent
