<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Tasks for Today')</title>

    <style>
        :root {
            --navy: #172c35;
            --navy-light: #26434b;
            --cream: #f4f1ea;
            --paper: #fffdf8;
            --text: #243238;
            --muted: #737b78;
            --line: #dcdad3;
            --coral: #c96f51;
            --coral-light: #f3dfd5;
            --green: #3f705b;
            --green-light: #deebe2;
            --gold: #9a702e;
            --gold-light: #f5e8c9;
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background:
                linear-gradient(rgba(244, 241, 234, 0.94), rgba(244, 241, 234, 0.94)),
                repeating-linear-gradient(
                    0deg,
                    transparent,
                    transparent 38px,
                    rgba(36, 50, 56, 0.025) 39px
                );
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
        }

        .site-header {
            background: var(--navy);
            border-bottom: 4px solid var(--coral);
            color: white;
        }

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1160px;
            margin: 0 auto;
            padding: 25px 34px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            font-family: Georgia, "Times New Roman", serif;
            font-size: 25px;
            font-weight: bold;
            letter-spacing: -0.5px;
            text-decoration: none;
        }

        .brand-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            background: var(--coral);
            color: white;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            font-weight: bold;
        }

        .brand span {
            color: #e6a181;
        }

        .navigation {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .navigation a {
            position: relative;
            color: #e7ece9;
            font-size: 14px;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .navigation a:hover {
            color: #f0aa8b;
        }

        .navigation a::after {
            position: absolute;
            right: 0;
            bottom: -9px;
            left: 0;
            height: 2px;
            background: var(--coral);
            content: "";
            transform: scaleX(0);
            transition: transform 0.2s ease;
        }

        .navigation a:hover::after {
            transform: scaleX(1);
        }

        main {
            max-width: 1160px;
            min-height: 680px;
            margin: 0 auto;
            padding: 70px 34px 100px;
        }

        h1 {
            margin: 0;
            color: var(--navy);
            font-family: Georgia, "Times New Roman", serif;
            font-size: 46px;
            font-weight: normal;
            letter-spacing: -1px;
            line-height: 1.15;
        }

        .subtitle {
            max-width: 650px;
            margin: 14px 0 34px;
            color: var(--muted);
            font-size: 16px;
        }

        h1::after {
            display: block;
            width: 58px;
            height: 4px;
            margin-top: 18px;
            background: var(--coral);
            content: "";
        }

        .card,
        .content-panel {
            overflow: hidden;
            background: var(--paper);
            border: 1px solid var(--line);
            border-top: 5px solid var(--coral);
            box-shadow: 0 10px 24px rgba(23, 44, 53, 0.08);
        }

        .card {
            padding: 34px;
        }

        .panel-heading {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 22px 28px;
            background: #faf8f2;
            border-bottom: 1px solid var(--line);
        }

        .panel-heading h2 {
            margin: 0;
            color: var(--navy);
            font-family: Georgia, "Times New Roman", serif;
            font-size: 22px;
            font-weight: normal;
        }

        .panel-heading p {
            margin: 0;
            color: var(--muted);
            font-size: 13px;
        }

        .task {
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            gap: 30px;
            padding: 23px 28px;
            background: var(--paper);
            border-bottom: 1px solid var(--line);
            transition: background 0.2s ease, padding-left 0.2s ease;
        }

        .task:last-child {
            border-bottom: none;
        }

        .task:hover {
            padding-left: 34px;
            background: #fbf6ee;
        }

        .task-title {
            color: var(--navy);
            font-size: 16px;
            font-weight: bold;
        }

        .task-date {
            margin-top: 5px;
            color: var(--muted);
            font-size: 13px;
        }

        .badge {
            min-width: 92px;
            padding: 7px 12px;
            border: 1px solid transparent;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-align: center;
            text-transform: uppercase;
        }

        .badge.completed {
            background: var(--green-light);
            border-color: #bdd5c4;
            color: var(--green);
        }

        .badge.pending {
            background: var(--gold-light);
            border-color: #e8d4a5;
            color: var(--gold);
        }

        table {
            width: 100%;
            overflow: hidden;
            background: var(--paper);
            border: 1px solid var(--line);
            border-collapse: collapse;
            box-shadow: 0 10px 24px rgba(23, 44, 53, 0.08);
        }

        th,
        td {
            padding: 18px 24px;
            border-bottom: 1px solid var(--line);
            text-align: left;
        }

        th {
            background: var(--navy);
            color: white;
            font-size: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        td {
            color: var(--text);
            font-size: 15px;
        }

        tr:nth-child(even) td {
            background: #fbf8f2;
        }

        tr:hover td {
            background: #f7eee5;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .profile-details {
            padding: 30px;
        }

        .profile-row {
            display: grid;
            grid-template-columns: 160px 1fr;
            gap: 25px;
            padding: 17px 0;
            border-bottom: 1px solid var(--line);
        }

        .profile-row:last-child {
            border-bottom: none;
        }

        .profile-label {
            color: var(--muted);
            font-size: 14px;
        }

        .profile-value {
            color: var(--navy);
            font-weight: bold;
        }

        footer {
            padding: 29px 34px;
            background: var(--navy);
            border-top: 4px solid var(--coral);
            color: #dce5e0;
            font-size: 13px;
            letter-spacing: 0.2px;
            text-align: center;
        }

        @media (max-width: 700px) {
            .header-inner {
                display: block;
                padding: 22px;
            }

            .navigation {
                flex-wrap: wrap;
                gap: 18px;
                margin-top: 22px;
            }

            main {
                min-height: 650px;
                padding: 48px 20px 75px;
            }

            h1 {
                font-size: 38px;
            }

            .card {
                padding: 24px;
            }

            .task {
                grid-template-columns: 1fr;
                gap: 13px;
                padding: 21px;
            }

            .task:hover {
                padding-left: 25px;
            }

            .badge {
                width: fit-content;
            }

            table {
                font-size: 13px;
            }

            th,
            td {
                padding: 14px 12px;
            }

            .profile-row {
                grid-template-columns: 1fr;
                gap: 5px;
            }
        }
    </style>
</head>

<body>
    <header class="site-header">
        <div class="header-inner">
            <a href="{{ url('/') }}" class="brand">
                <span class="brand-mark">T</span>
                Tasks <span>for Today</span>
            </a>

            <nav class="navigation">
                <a href="{{ url('/') }}">Home</a>
                <a href="{{ url('/tasks') }}">Tasks</a>
                <a href="{{ url('/profile') }}">Profile</a>
                <a href="{{ url('/about') }}">About</a>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        Tasks for Today Management System · Aldrin Brylle Marapao
    </footer>
</body>
</html>