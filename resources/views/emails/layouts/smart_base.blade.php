{{--
    Shared clean HTML layout for SMART automated email notifications.
--}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Notification - SMART')</title>
    <!--[if mso]>
    <style type="text/css">
        body, table, td, a { font-family: Arial, Helvetica, sans-serif !important; }
    </style>
    <![endif]-->
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #f8fafc;
            color: #0f172a;
            font-family: Helvetica, Arial, sans-serif;
            -webkit-font-smoothing: antialiased;
            -webkit-text-size-adjust: 100%;
        }
        table {
            border-spacing: 0;
            border-collapse: collapse;
        }
        td {
            padding: 0;
        }
        .wrapper {
            width: 100%;
            table-layout: fixed;
            background-color: #f8fafc;
            padding: 40px 16px;
        }
        .main-card {
            width: 100%;
            max-width: 580px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 4px 20px -2px rgba(79, 70, 229, 0.08);
        }
        .gradient-line {
            height: 4px;
            background: #4f46e5;
            background: linear-gradient(to right, #4f46e5, #7c3aed);
        }
        .header {
            padding: 15px 32px;
            border-bottom: 1px solid #f1f5f9;
        }
        .app-title {
            font-size: 18px;
            font-weight: 750;
            color: #4f46e5;
            letter-spacing: -0.02em;
            margin: 0;
        }
        .app-subtitle {
            font-size: 12px;
            color: #64748b;
            margin-top: 2px;
        }
        .content {
            padding: 20px 32px;
        }
        .greeting {
            font-size: 15px;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 10px 0;
        }
        .message {
            font-size: 14px;
            line-height: 1.6;
            color: #475569;
            margin: 0 0 24px 0;
        }
        .info-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 16px 20px;
            margin-bottom: 28px;
        }
        .info-table {
            width: 100%;
            font-size: 13px;
        }
        .info-table td {
            padding: 6px 0;
            vertical-align: top;
        }
        .info-label {
            width: 145px;
            color: #64748b;
            font-weight: 500;
        }
        .info-value {
            color: #0f172a;
            font-weight: 600;
        }
        .info-code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-weight: 700;
            color: #0f172a;
        }
        .btn-container {
            text-align: center;
        }
        .btn-primary {
            display: inline-block;
            background: #4f46e5;
            background: linear-gradient(to right, #4f46e5, #7c3aed);
            color: #ffffff !important;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 8px;
            box-shadow: 0 4px 14px 0 rgba(79, 70, 229, 0.3);
        }
        .fallback-text {
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.5;
            margin-top: 24px;
            border-top: 1px solid #f1f5f9;
            padding-top: 16px;
            word-break: break-all;
        }
        .fallback-text a {
            color: #4f46e5;
            text-decoration: underline;
        }
        .footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 18px 32px;
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main-card">
            <div class="gradient-line"></div>
            <div class="header">
                <h1 class="app-title">SMART</h1>
                <div class="app-subtitle">Asset Management &amp; Request Tracking System</div>
            </div>
            <div class="content">
                @yield('content')
            </div>
            <div class="footer">
                Automated email from <strong>SMART</strong> &bull; Please do not reply to this email.
            </div>
        </div>
    </div>
</body>
</html>
