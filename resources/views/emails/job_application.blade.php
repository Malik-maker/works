<h2>New Job Application</h2>

<p><strong>Applicant:</strong> {{ $applicant->name }}</p>
<p><strong>Email:</strong> {{ $applicant->email }}</p>
<p><strong>Job:</strong> {{ $job->job_title }}</p>

@if(!empty($messageBody))
    <hr>
    <p><strong>Message from Applicant:</strong></p>
    <p>{{ $messageBody }}</p>
@endif

<hr>
<p>The applicant’s resume is attached to this email.</p>
