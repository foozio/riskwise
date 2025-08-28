<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>RiskWise IRM</title>

        <!-- Fonts -->
        <link href="https://fonts.bunny.net/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Styles -->
        <style>
            /*! normalize.css v8.0.1 | MIT License | github.com/necolas/normalize.css */
            html {
                line-height: 1.15;
                -webkit-text-size-adjust: 100%;
            }
            body {
                margin: 0;
                font-family: 'Nunito', sans-serif;
                background-color: #f7fafc;
            }
            .container {
                display: flex;
                flex-direction: column;
                min-height: 100vh;
                justify-content: center;
                align-items: center;
                padding: 2rem;
            }
            .content {
                text-align: center;
                max-width: 800px;
            }
            .title {
                font-size: 2.5rem;
                font-weight: 700;
                margin-bottom: 1rem;
                color: #2d3748;
            }
            .subtitle {
                font-size: 1.5rem;
                color: #4a5568;
                margin-bottom: 2rem;
            }
            .description {
                font-size: 1.125rem;
                color: #718096;
                line-height: 1.75;
                margin-bottom: 2rem;
            }
            .btn {
                display: inline-block;
                padding: 0.75rem 1.5rem;
                background-color: #ed8936;
                color: white;
                border-radius: 0.375rem;
                text-decoration: none;
                font-weight: 600;
                transition: background-color 0.2s;
            }
            .btn:hover {
                background-color: #dd6b20;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="content">
                <div class="title">
                    RiskWise Integrated Risk Management
                </div>
                
                <div class="subtitle">
                    Comprehensive Risk Management Solution
                </div>
                
                <div class="description">
                    RiskWise IRM is a powerful platform designed to help organizations identify, assess, and mitigate risks across all business functions. 
                    With modules for risk management, compliance monitoring, ISO control management, and business effectiveness tools, 
                    RiskWise provides a holistic approach to integrated risk management.
                </div>
                
                <a href="/admin" class="btn">
                    Access Admin Panel
                </a>
            </div>
        </div>
    </body>
</html>