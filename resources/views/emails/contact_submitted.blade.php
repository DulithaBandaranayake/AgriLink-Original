<div style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; color: #111827;">
    <h2>New contact form submission</h2>

    <p><strong>Name:</strong> {{ $contact->name }}</p>
    <p><strong>Email:</strong> {{ $contact->email }}</p>
    <p><strong>Subject:</strong> {{ $contact->subject }}</p>

    <hr />

    <p>{{ nl2br(e($contact->message)) }}</p>

    <p style="color: #6b7280; font-size: 13px;">This message was saved to the database as well.</p>
</div>
