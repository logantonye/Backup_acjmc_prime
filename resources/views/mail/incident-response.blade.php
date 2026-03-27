<p>Hello {{ trim(($incident->first_name ?? '') . ' ' . ($incident->last_name ?? '')) ?: 'there' }},</p>

<p>Thank you for submitting an incident report to the Administration of Criminal Justice Monitoring Committee. Here is a
    quick recap of the details we received:</p>

<ul>
    <li><strong>Location:</strong> {{ $incident->location ?? 'Not provided' }}</li>
    <li><strong>Occurred on:</strong> {{ optional($incident->happened_at)->format('F j, Y g:i A') ?? 'Not provided' }}
    </li>
</ul>

<p>Your description:</p>
<blockquote style="border-left: 4px solid #1d4ed8; margin: 1rem 0; padding-left: 1rem; color: #1f2937;">
    {{ $incident->description }}
</blockquote>

<p>Our response:</p>
<blockquote style="border-left: 4px solid #16a34a; margin: 1rem 0; padding-left: 1rem; color: #1f2937;">
    {{ $responseMessage }}
</blockquote>

<p>Please keep this message for your records. If you have further information or follow-up questions, reply to this
    email and we will continue assisting you.</p>

<p>Regards,<br>ACJMC Support Team</p>
