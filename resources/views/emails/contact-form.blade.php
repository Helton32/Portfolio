<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle demande de contact</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px 10px 0 0;
            text-align: center;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
            border: 1px solid #e9ecef;
        }
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin: 20px 0;
        }
        .info-item {
            background: white;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        .info-label {
            font-weight: bold;
            color: #666;
            font-size: 12px;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .info-value {
            color: #333;
            font-size: 16px;
        }
        .message-box {
            background: white;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            margin: 20px 0;
        }
        .btn {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 6px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #e9ecef;
            color: #666;
            font-size: 14px;
        }
        .priority {
            background: #dc3545;
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📧 Nouvelle Demande de Contact</h1>
        <p>Une nouvelle demande vient d'être soumise sur votre portfolio</p>
    </div>

    <div class="content">
        <div class="info-grid">
            <div class="info-item">
                <div class="info-label">Nom</div>
                <div class="info-value">{{ $contact->name }}</div>
            </div>
            
            <div class="info-item">
                <div class="info-label">Email</div>
                <div class="info-value">{{ $contact->email }}</div>
            </div>
            
            @if($contact->phone)
            <div class="info-item">
                <div class="info-label">Téléphone</div>
                <div class="info-value">{{ $contact->phone }}</div>
            </div>
            @endif
            
            @if($contact->company)
            <div class="info-item">
                <div class="info-label">Entreprise</div>
                <div class="info-value">{{ $contact->company }}</div>
            </div>
            @endif
        </div>

        <div class="info-item" style="margin: 20px 0;">
            <div class="info-label">Sujet</div>
            <div class="info-value">{{ $contact->subject }}</div>
        </div>

        <div class="message-box">
            <div class="info-label">Message</div>
            <div style="margin-top: 10px; white-space: pre-wrap;">{{ $contact->message }}</div>
        </div>

        <div style="text-align: center;">
            <a href="{{ $adminUrl }}" class="btn">📋 Voir dans l'administration</a>
        </div>

        <div style="background: #e3f2fd; padding: 15px; border-radius: 8px; margin-top: 20px;">
            <small>
                <strong>Informations techniques :</strong><br>
                📅 Reçu le : {{ $contact->formatted_created_at }}<br>
                🌐 IP : {{ $contact->ip_address }}<br>
                💻 Navigateur : {{ Str::limit($contact->user_agent, 100) }}
            </small>
        </div>
    </div>

    <div class="footer">
        <p>
            <strong>Portfolio Halick</strong><br>
            Développeur Applications Mobiles & Web Laravel<br>
            <small>Cet email a été généré automatiquement par votre système de contact.</small>
        </p>
    </div>
</body>
</html>
