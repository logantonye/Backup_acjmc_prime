<p>Hello {{ $contact->name ?? 'there' }},</p>

<p>Thank you for contacting the Administration of Criminal Justice Monitoring Committee. We received your message:</p>

<blockquote style="border-left: 4px solid #1d4ed8; margin: 1rem 0; padding-left: 1rem; color: #1f2937;">
    {{ $contact->message }}
</blockquote>

<p>Our team has reviewed your request and shared the response below:</p>

<blockquote style="border-left: 4px solid #16a34a; margin: 1rem 0; padding-left: 1rem; color: #1f2937;">
    {{ $responseMessage }}
</blockquote>

<p>If you have any additional questions or clarifications, please reply to this email and we will be happy to assist.
</p>

<p>Regards,<br>ACJMC Support Team</p>
