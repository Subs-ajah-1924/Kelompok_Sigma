<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><title>{{ $announcement->title }}</title></head>
<body style="margin:0;background:#f8fafc;font-family:Arial,sans-serif;color:#1e293b;padding:32px 16px">
    <div style="max-width:600px;margin:auto;background:#fff;border-radius:16px;padding:32px;box-shadow:0 4px 18px rgba(15,23,42,.08)">
        <p style="margin:0 0 20px;color:#4f46e5;font-weight:bold;letter-spacing:1px">TASKUY</p>
        <h1 style="margin:0 0 20px;font-size:24px">{{ $announcement->title }}</h1>
        <p style="line-height:1.7;margin:0">Halo {{ $user->name }},</p>
        <div style="white-space:pre-line;line-height:1.7;margin-top:24px">{{ $announcement->body }}</div>
        <p style="margin:28px 0 0;color:#64748b">Salam,<br><strong>Tim TasKuy</strong></p>
    </div>
</body>
</html>
