<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation de réception</title>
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
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
        .confirmation-box {
            background: white;
            padding: 25px;
            border-radius: 8px;
            border-left: 4px solid #28a745;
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
        .highlight {
            background: #e8f5e8;
            padding: 15px;
            border-radius: 6px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>✅ Message Bien Reçu !</h1>
        <p>Merci pour votre intérêt pour mes services</p>
    </div>

    <div class="content">
        <p>Bonjour <strong>{{ $contact->name }}</strong>,</p>
        
        <div class="confirmation-box">
            <h3>🎉 Votre message a été reçu avec succès !</h3>
            <p>Nous avons bien reçu votre demande concernant : <strong>"{{ $contact->subject }}"</strong></p>
        </div>

        <div class="highlight">
            <h4>📞 Prochaines étapes :</h4>
            <ul>
                <li>Je vais examiner votre demande en détail</li>
                <li>Vous recevrez une réponse personnalisée sous <strong>24-48h</strong></li>
                <li>Si votre projet est urgent, n'hésitez pas à me relancer</li>
            </ul>
        </div>

        <p>En attendant, vous pouvez :</p>
        <ul>
            <li>🔍 Explorer mes <a href="{{ url('/portfolio') }}">réalisations</a></li>
            <li>📱 Découvrir mes <a href="{{ url('/mobile-apps') }}">applications mobiles</a></li>
            <li>💻 Consulter mon <a href="https://github.com/Helton32">GitHub (Helton32)</a></li>
            <li>ℹ️ En savoir plus <a href="{{ url('/about') }}">sur mon parcours</a></li>
        </ul>

        <div style="background: #e3f2fd; padding: 20px; border-radius: 8px; margin-top: 25px;">
            <h4>💡 Spécialisations :</h4>
            <p>
                <strong>📱 Applications Mobiles :</strong> React Native, TypeScript, Redux<br>
                <strong>🌐 Sites Web :</strong> Laravel, PHP, MySQL, APIs REST<br>
                <strong>☁️ Services :</strong> Firebase, Stripe, Pusher, Cloud Functions
            </p>
        </div>

        <p style="margin-top: 25px;">
            Au plaisir d'échanger avec vous très bientôt !<br>
            <strong>Halick</strong><br>
            <em>Développeur Applications Mobiles & Web Laravel</em>
        </p>
    </div>

    <div class="footer">
        <p>
            <strong>Portfolio Halick</strong><br>
            📧 mekde@hotmail.fr<br>
            <small>Message envoyé le {{ $contact->formatted_created_at }}</small>
        </p>
    </div>
</body>
</html>
