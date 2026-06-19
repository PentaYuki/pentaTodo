<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PentaTodo — Command Center</title>
    <meta name="description" content="Hệ thống quản lý công việc & phê duyệt tích hợp AI | PentaTodo Command Center">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        /* ======================== TOLARIA DESIGN SYSTEM ======================== */
        :root {
            --bg: #08080A;
            --bg-elevated: #111114;
            --card: #18181C;
            --card-hover: #1E1E23;
            --border: #252529;
            --border-subtle: #1C1C21;
            --fg: #ECE8E1;
            --fg-secondary: #9E9890;
            --muted: #5E5A54;
            --accent: #D4A04A;
            --accent-hover: #E0B35C;
            --accent-soft: rgba(212,160,74,0.10);
            --accent-glow: rgba(212,160,74,0.3);
            --danger: #C45C4A;
            --danger-soft: rgba(196,92,74,0.12);
            --success: #5A9E6F;
            --success-soft: rgba(90,158,111,0.12);
            --info: #5A8E9E;
            --info-soft: rgba(90,142,158,0.12);
            --warning: #D4A04A;
            --warning-soft: rgba(212,160,74,0.12);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--fg);
            overflow-x: hidden;
            min-height: 100vh;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 15%;
            left: 50%;
            transform: translateX(-50%);
            width: 700px;
            height: 350px;
            background: radial-gradient(ellipse at center, var(--accent-soft) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Space Grotesk', sans-serif;
            color: var(--fg);
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 4px; height: 4px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--muted); }

        /* ======================== TOLARIA CARD SYSTEM ======================== */
        .t-card {
            background: var(--card);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .t-card:hover {
            background: var(--card-hover);
            border-color: var(--border);
        }

        .t-card-elevated {
            background: var(--bg-elevated);
            border: 1px solid var(--border-subtle);
            border-radius: 16px;
        }

        /* ======================== TOLARIA INPUTS ======================== */
        .t-input {
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--fg);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            padding: 12px 16px;
            border-radius: 12px;
            width: 100%;
            transition: all 0.25s ease;
            outline: none;
        }
        .t-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft), 0 0 20px rgba(212,160,74,0.08);
        }
        .t-input::placeholder { color: var(--muted); }

        .t-select {
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--fg);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            padding: 12px 16px;
            border-radius: 12px;
            width: 100%;
            transition: all 0.25s ease;
            outline: none;
            appearance: none;
            cursor: pointer;
        }
        .t-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }
        .t-select option {
            background: var(--card);
            color: var(--fg);
        }

        .t-textarea {
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--fg);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            padding: 12px 16px;
            border-radius: 12px;
            width: 100%;
            transition: all 0.25s ease;
            outline: none;
            resize: vertical;
        }
        .t-textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-soft);
        }

        /* ======================== TOLARIA BUTTONS ======================== */
        .t-btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-hover) 100%);
            color: var(--bg);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 14px;
            padding: 12px 24px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            letter-spacing: 0.02em;
        }
        .t-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px var(--accent-glow);
        }
        .t-btn-primary:active {
            transform: translateY(0);
        }

        .t-btn-secondary {
            background: transparent;
            color: var(--fg-secondary);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 500;
            font-size: 13px;
            padding: 10px 20px;
            border-radius: 12px;
            border: 1px solid var(--border);
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .t-btn-secondary:hover {
            color: var(--fg);
            border-color: var(--accent);
            background: var(--accent-soft);
        }

        .t-btn-ghost {
            background: transparent;
            color: var(--fg-secondary);
            font-size: 13px;
            padding: 8px 14px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .t-btn-ghost:hover {
            color: var(--accent);
            background: var(--accent-soft);
        }

        .t-btn-success {
            background: var(--success);
            color: #fff;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 12px;
            padding: 8px 16px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .t-btn-success:hover { opacity: 0.85; transform: translateY(-1px); }

        .t-btn-danger {
            background: var(--danger);
            color: #fff;
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 12px;
            padding: 8px 16px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .t-btn-danger:hover { opacity: 0.85; transform: translateY(-1px); }

        .t-btn-accent-sm {
            background: var(--accent);
            color: var(--bg);
            font-family: 'Space Grotesk', sans-serif;
            font-weight: 600;
            font-size: 12px;
            padding: 8px 16px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .t-btn-accent-sm:hover { background: var(--accent-hover); transform: translateY(-1px); }

        /* ======================== BADGES ======================== */
        .t-badge {
            display: inline-flex;
            align-items: center;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            padding: 3px 10px;
            border-radius: 6px;
        }
        .t-badge-accent { background: var(--accent-soft); color: var(--accent); border: 1px solid rgba(212,160,74,0.2); }
        .t-badge-success { background: var(--success-soft); color: var(--success); border: 1px solid rgba(90,158,111,0.2); }
        .t-badge-danger { background: var(--danger-soft); color: var(--danger); border: 1px solid rgba(196,92,74,0.2); }
        .t-badge-info { background: var(--info-soft); color: var(--info); border: 1px solid rgba(90,142,158,0.2); }
        .t-badge-warning { background: var(--warning-soft); color: var(--warning); border: 1px solid rgba(212,160,74,0.2); }
        .t-badge-muted { background: rgba(94,90,84,0.12); color: var(--muted); border: 1px solid rgba(94,90,84,0.2); }

        /* ======================== LABELS ======================== */
        .t-label {
            display: block;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--fg-secondary);
            margin-bottom: 6px;
        }

        /* ======================== HOVER ACTIONS ======================== */
        .hover-actions {
            opacity: 0;
            pointer-events: none;
            transform: translateX(8px);
            transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .hover-trigger:hover .hover-actions {
            opacity: 1;
            pointer-events: auto;
            transform: translateX(0);
        }

        /* ======================== MODAL OVERLAY ======================== */
        .t-overlay {
            position: fixed;
            inset: 0;
            z-index: 100;
            background: rgba(8, 8, 10, 0.85);
            backdrop-filter: blur(8px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }

        /* ======================== LAYOUT ======================== */
        .app-container {
            display: flex;
            height: 100vh;
            position: relative;
            z-index: 1;
        }

        .sidebar {
            width: 300px;
            min-width: 300px;
            background: var(--bg-elevated);
            border-right: 1px solid var(--border-subtle);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 24px;
            overflow-y: auto;
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .top-bar {
            padding: 16px 28px;
            border-bottom: 1px solid var(--border-subtle);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--bg-elevated);
        }

        .content-area {
            flex: 1;
            overflow-y: auto;
            padding: 28px;
        }

        /* ======================== ANIMATIONS ======================== */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 4px var(--accent-glow); }
            50% { box-shadow: 0 0 12px var(--accent-glow); }
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        .anim-fade-in {
            animation: fadeIn 0.4s ease-out;
        }
        .anim-pulse-glow {
            animation: pulseGlow 2s ease-in-out infinite;
        }
        .anim-spin {
            animation: spin 1.2s linear infinite;
        }

        /* ======================== AUTH PAGE ======================== */
        .auth-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px;
            position: relative;
            z-index: 1;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .auth-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, transparent, var(--accent), transparent);
        }

        .auth-tabs {
            display: flex;
            border-bottom: 1px solid var(--border);
            margin-bottom: 28px;
        }

        .auth-tab {
            flex: 1;
            padding: 12px 0;
            text-align: center;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
            border: none;
            background: none;
            cursor: pointer;
            border-bottom: 2px solid transparent;
            transition: all 0.25s ease;
        }
        .auth-tab.active {
            color: var(--accent);
            border-bottom-color: var(--accent);
            font-weight: 600;
        }
        .auth-tab:hover:not(.active) {
            color: var(--fg-secondary);
        }

        .auth-error {
            font-size: 13px;
            color: var(--danger);
            background: var(--danger-soft);
            border: 1px solid rgba(196,92,74,0.25);
            border-radius: 10px;
            padding: 10px 14px;
            margin-top: 4px;
        }

        /* ======================== STAT CARDS ======================== */
        .stat-card {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 18px 20px;
        }
        .stat-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }
        .stat-icon.pending { background: var(--accent-soft); color: var(--accent); }
        .stat-icon.progress { background: var(--info-soft); color: var(--info); }
        .stat-icon.completed { background: var(--success-soft); color: var(--success); }
        .stat-icon.overdue { background: var(--danger-soft); color: var(--danger); }

        .stat-value {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--fg);
            line-height: 1;
        }
        .stat-label {
            font-size: 12px;
            color: var(--fg-secondary);
            margin-top: 2px;
        }

        /* ======================== GRID ======================== */
        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .grid-3 { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }

        @media (max-width: 1200px) {
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
            .grid-3 { grid-template-columns: 1fr; }
        }

        /* ======================== NOTIFICATION BELL ======================== */
        .bell-wrapper { position: relative; }
        .bell-btn {
            width: 40px; height: 40px;
            border-radius: 12px;
            border: 1px solid var(--border);
            background: var(--card);
            color: var(--fg-secondary);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: all 0.25s ease;
            font-size: 16px;
        }
        .bell-btn:hover {
            border-color: var(--accent);
            color: var(--accent);
        }
        .bell-dot {
            position: absolute;
            top: 6px; right: 6px;
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--accent);
            border: 2px solid var(--card);
        }

        .notif-dropdown {
            position: absolute;
            right: 0; top: 50px;
            width: 340px;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px;
            z-index: 60;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        }

        /* ======================== SECTION PANEL ======================== */
        .section-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid var(--border-subtle);
        }
        .section-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 15px;
            font-weight: 600;
            color: var(--fg);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ======================== TASK ROW ======================== */
        .task-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 16px;
            border-radius: 12px;
            background: var(--card);
            border: 1px solid var(--border-subtle);
            transition: all 0.25s ease;
            cursor: default;
        }
        .task-row:hover {
            border-color: var(--accent);
            background: var(--card-hover);
            box-shadow: 0 0 0 1px var(--accent-soft);
        }

        /* ======================== LOG ENTRY ======================== */
        .log-entry {
            padding: 10px 14px;
            background: var(--bg);
            border-left: 3px solid var(--success);
            border-radius: 0 10px 10px 0;
            font-family: 'DM Sans', monospace;
            font-size: 12px;
        }

        /* ======================== SPOTLIGHT ======================== */
        .spotlight-card {
            width: 100%;
            max-width: 640px;
            background: var(--bg-elevated);
            border: 1px solid var(--accent);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 0 60px var(--accent-glow), 0 25px 80px rgba(0,0,0,0.6);
        }
        .spotlight-input-wrap {
            display: flex;
            align-items: center;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            gap: 12px;
        }
        .spotlight-input-wrap input {
            flex: 1;
            background: transparent;
            border: none;
            color: var(--fg);
            font-size: 16px;
            font-family: 'DM Sans', sans-serif;
            outline: none;
        }
        .spotlight-input-wrap input::placeholder { color: var(--muted); }
        .spotlight-results {
            padding: 16px;
            max-height: 350px;
            overflow-y: auto;
        }
        .spotlight-footer {
            padding: 10px 20px;
            border-top: 1px solid var(--border-subtle);
            background: var(--bg);
            font-size: 11px;
            color: var(--muted);
            display: flex;
            justify-content: space-between;
        }
        .spotlight-footer kbd {
            display: inline-block;
            padding: 2px 6px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 4px;
            font-family: monospace;
            font-size: 10px;
            color: var(--fg-secondary);
        }

        /* ======================== UTILITY ======================== */
        .hidden { display: none !important; }
        .truncate { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .flex { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-8 { gap: 8px; }
        .gap-12 { gap: 12px; }
        .gap-16 { gap: 16px; }
        .gap-20 { gap: 20px; }
        .space-y-8 > * + * { margin-top: 8px; }
        .space-y-12 > * + * { margin-top: 12px; }
        .space-y-16 > * + * { margin-top: 16px; }
        .space-y-20 > * + * { margin-top: 20px; }
        .space-y-24 > * + * { margin-top: 24px; }
        .w-full { width: 100%; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .flex-1 { flex: 1; }
        .overflow-y-auto { overflow-y: auto; }
        .relative { position: relative; }
        .priority-dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .priority-low { background: var(--muted); }
        .priority-medium { background: var(--accent); }
        .priority-high { background: var(--danger); }

        .playfair { font-family: 'Playfair Display', serif; }

        /* Toast */
        #toast-container {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 300;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .toast {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 12px 18px;
            font-size: 0.8125rem;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease, fadeOut 0.3s ease 2.7s forwards;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            min-width: 240px;
        }
        @keyframes slideDown { from { transform: translateY(-120%); opacity: 0; } to { transform: translateY(0); opacity: 1; } }
        @keyframes fadeOut { to { opacity: 0; transform: translateY(-10px); } }

        /* === LEFT NOTIFICATION BELL === */
        .left-bell-container {
            position: fixed;
            top: 24px; left: 24px;
            z-index: 100;
        }
        .bell-btn-minimal {
            position: relative;
            width: 48px; height: 48px;
            border-radius: 14px;
            background: rgba(24, 24, 28, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-subtle);
            color: var(--fg-secondary);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.1rem;
            transition: all 0.2s;
        }
        .bell-btn-minimal:hover {
            background: var(--card);
            border-color: var(--border);
            color: var(--accent);
            transform: translateY(-2px);
        }
        .bell-badge {
            position: absolute;
            top: -6px; right: -6px;
            background: var(--danger); color: #fff;
            font-size: 0.6rem; font-weight: 700;
            padding: 2px 5px; border-radius: 10px;
            border: 2px solid var(--bg);
            display: flex; align-items: center; justify-content: center;
            min-width: 18px; height: 18px;
        }

        /* === TOP BAR RIGHT CONTROLS === */
        .top-bar-right {
            position: fixed;
            top: 24px; right: 24px;
            z-index: 100;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .top-right-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: rgba(24, 24, 28, 0.5);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-subtle);
            padding: 8px 16px 8px 8px;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .top-right-profile:hover {
            border-color: var(--border);
            background: rgba(24, 24, 28, 0.8);
        }
        .profile-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), #B8842E);
            display: flex; align-items: center; justify-content: center;
            font-weight: 700; color: var(--bg);
            font-family: 'Space Grotesk',sans-serif;
            border: 2px solid var(--bg);
        }
        .profile-info { display: flex; flex-direction: column; }
        .profile-name { font-size: 0.8125rem; font-weight: 600; color: var(--fg); line-height: 1.2; }
        .profile-role { font-size: 0.6875rem; color: var(--accent); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 500; }

        .profile-dropdown-menu {
            position: fixed;
            top: 76px; right: 24px;
            width: 260px;
            background: var(--bg-elevated);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 16px;
            z-index: 150;
            box-shadow: 0 20px 50px rgba(0,0,0,0.6);
            display: none;
            flex-direction: column;
            gap: 12px;
            animation: fadeIn 0.2s ease;
        }
        .profile-dropdown-menu.open {
            display: flex;
        }

        /* === MAIN LAYOUT === */
        #main-minimal {
            height: 100vh;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding-top: 18vh;
            padding-bottom: 80px;
            position: relative;
            z-index: 1;
        }

        .command-center {
            width: 100%;
            max-width: 680px;
            display: flex;
            flex-direction: column;
            align-items: center;
            transition: max-width 0.4s ease;
        }
        .command-center.wide-mode {
            max-width: 960px;
        }

        /* === WIDGET GRID & CARDS === */
        .widget-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            width: 100%;
            margin-top: 36px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 0.8s ease 2.8s forwards;
        }
        @media (max-width: 768px) {
            .widget-grid {
                grid-template-columns: 1fr;
            }
        }
        .widget-card {
            background: rgba(24, 24, 28, 0.6);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid var(--border-subtle);
            border-radius: 18px;
            padding: 20px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            position: relative;
            overflow: hidden;
            text-align: left;
        }
        .widget-card:hover {
            background: rgba(30, 30, 35, 0.75);
            border-color: rgba(212,160,74,0.3);
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4), 0 0 15px rgba(212,160,74,0.05);
        }
        .widget-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--border-subtle);
            padding-bottom: 10px;
        }
        .widget-title {
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--fg);
            display: flex;
            align-items: center;
            gap: 8px;
            letter-spacing: 0.02em;
        }
        .widget-title i {
            color: var(--accent);
            font-size: 0.95rem;
            width: 16px;
            text-align: center;
        }
        .widget-action-btn {
            background: transparent;
            border: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 0.8rem;
            transition: color 0.2s;
        }
        .widget-action-btn:hover {
            color: var(--accent);
        }

        /* === DATA TOGGLE SWITCH === */
        .toggle-container {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(24, 24, 28, 0.6);
            border: 1px solid var(--border-subtle);
            padding: 6px 14px;
            border-radius: 50px;
            font-family: 'Space Grotesk', sans-serif;
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            color: var(--fg-secondary);
            cursor: pointer;
            transition: all 0.2s;
            user-select: none;
        }
        .toggle-container:hover {
            border-color: var(--border);
            background: rgba(24, 24, 28, 0.8);
        }
        .toggle-switch {
            position: relative;
            width: 32px;
            height: 18px;
            background: var(--border);
            border-radius: 100px;
            transition: all 0.3s;
        }
        .toggle-switch::after {
            content: '';
            position: absolute;
            top: 2px;
            left: 2px;
            width: 14px;
            height: 14px;
            background: var(--fg-secondary);
            border-radius: 50%;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .toggle-container.active .toggle-switch {
            background: var(--accent-soft);
            border-color: rgba(212,160,74,0.4);
        }
        .toggle-container.active .toggle-switch::after {
            left: 16px;
            background: var(--accent);
            box-shadow: 0 0 8px var(--accent);
        }

        /* WELCOME TEXT BEAUTIFUL TYPOGRAPHY & FLOAT UP ANIMATION */
        .welcome-text {
            font-family: 'Playfair Display', serif;
            font-size: 2.4rem;
            font-weight: 600;
            margin-bottom: 36px;
            opacity: 0;
            background: linear-gradient(135deg, #F5D88B 0%, #D4A04A 50%, #B8842E 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 30px rgba(212,160,74,0.3);
            animation: welcomeFloatUp 2.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .welcome-text span {
            font-style: italic;
            font-weight: 400;
        }
        @keyframes welcomeFloatUp {
            0% { 
                opacity: 0; 
                transform: translateY(32vh) scale(0.9); 
                letter-spacing: 8px; 
            }
            30% { 
                opacity: 1; 
                transform: translateY(32vh) scale(1); 
                letter-spacing: 2px; 
            }
            100% { 
                opacity: 1; 
                transform: translateY(0) scale(1); 
                letter-spacing: 1px; 
            }
        }
        
        .spotlight-wrapper {
            width: 100%;
            position: relative;
            margin-bottom: 40px;
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 1s ease 2s forwards;
        }
        .quick-access-bar {
            opacity: 0;
            transform: translateY(20px);
            animation: fadeInUp 1s ease 2.5s forwards;
        }
        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* 1. SPOTLIGHT AI CHAT BOX */
        .spotlight-box {
            background: rgba(24, 24, 28, 0.7);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
            border: 1px solid var(--border-subtle);
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
            transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
            animation: pulseGlow 2.5s infinite cubic-bezier(0.4, 0, 0.6, 1);
            width: 100%;
        }
        
        @keyframes pulseGlow {
            0% {
                box-shadow: 0 20px 50px rgba(0,0,0,0.5), 0 0 0px rgba(212,160,74, 0);
                border-color: var(--border-subtle);
            }
            50% {
                box-shadow: 0 20px 50px rgba(0,0,0,0.5), 0 0 25px rgba(212,160,74, 0.15);
                border-color: rgba(212,160,74, 0.3);
            }
            100% {
                box-shadow: 0 20px 50px rgba(0,0,0,0.5), 0 0 0px rgba(212,160,74, 0);
                border-color: var(--border-subtle);
            }
        }

        .spotlight-box.focused, .spotlight-box.processing {
            animation: none;
            border-color: var(--accent);
            background: rgba(24, 24, 28, 0.9);
            box-shadow: 0 20px 60px rgba(0,0,0,0.6), 0 0 40px var(--accent-glow), inset 0 0 0 1px rgba(212,160,74,0.2);
        }
        
        .spotlight-input-row {
            display: flex; align-items: center; padding: 20px 24px;
        }

        /* PENTAGON ICON */
        .spotlight-pentagon {
            width: 26px; height: 26px;
            margin-right: 16px;
            flex-shrink: 0;
            transition: transform 0.3s;
        }
        .spotlight-pentagon path {
            stroke: var(--accent);
            stroke-width: 2;
            fill: none;
            filter: drop-shadow(0 0 3px rgba(212,160,74, 0.4));
        }
        .spotlight-pentagon circle {
            fill: var(--accent);
            transform-origin: 12px 12px;
            animation: pentagonBlink 5s infinite;
        }
        @keyframes pentagonBlink {
            0%, 80%, 100% { opacity: 1; transform: scale(1); }
            85%, 90% { opacity: 0.2; transform: scale(0.4); }
            95% { opacity: 1; transform: scale(1); }
        }
        .spotlight-pentagon.rotating {
            animation: pentagonSpin 1.5s linear infinite;
        }
        @keyframes pentagonSpin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .spotlight-input {
            flex: 1; background: transparent; border: none; outline: none;
            color: var(--fg); font-size: 1.1rem; font-family: 'DM Sans',sans-serif;
        }
        .spotlight-input::placeholder { color: var(--muted); }
        .spotlight-kbd {
            font-size: 0.625rem; color: var(--muted);
            background: var(--card-hover); padding: 4px 8px; border-radius: 6px;
            border: 1px solid var(--border);
        }

        /* AI Generation Panel */
        .ai-generation-panel {
            max-height: 0; overflow: hidden;
            transition: max-height 0.4s cubic-bezier(0.4,0,0.2,1);
            border-top: 1px solid transparent;
        }
        .spotlight-box.processing .ai-generation-panel {
            max-height: 500px;
            border-top-color: var(--border-subtle);
            overflow-y: auto;
        }
        .generation-content { padding: 20px 24px 24px 24px; }
        .gen-header {
            display: flex; align-items: center; gap: 8px;
            font-size: 0.75rem; color: var(--accent); margin-bottom: 16px;
            text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;
        }
        .gen-plan { display: flex; flex-direction: column; gap: 10px; }
        .plan-item {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 12px; background: var(--bg-elevated);
            border-radius: 10px; border: 1px solid var(--border-subtle);
            animation: slideIn 0.3s ease;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .plan-dept {
            font-size: 0.625rem; font-weight: 700; padding: 4px 8px;
            border-radius: 6px; text-transform: uppercase;
            flex-shrink: 0; height: fit-content;
        }
        .dept-kt { background: var(--accent-soft); color: var(--accent); }
        .dept-kd { background: var(--success-soft); color: var(--success); }
        .dept-mk { background: var(--info-soft); color: var(--info); }
        .dept-ns { background: var(--danger-soft); color: var(--danger); }
        
        .plan-text { flex: 1; font-size: 0.8125rem; color: var(--fg); line-height: 1.4; }
        .plan-assignee { font-size: 0.6875rem; color: var(--muted); margin-top: 4px; }
        
        .gen-actions {
            display: flex; gap: 8px; margin-top: 16px;
            justify-content: flex-end;
        }

        .typing-dots { display: inline-flex; gap: 4px; margin-left: 8px; }
        .typing-dots span {
            width: 4px; height: 4px; background: var(--accent);
            border-radius: 50%; animation: blink 1.4s infinite;
        }
        .typing-dots span:nth-child(2) { animation-delay: 0.2s; }
        .typing-dots span:nth-child(3) { animation-delay: 0.4s; }
        @keyframes blink { 0%,60%,100%{opacity:0.3} 30%{opacity:1} }

        /* === MINIMAL QUICK ACCESS BAR (ICON SIÊU TỐI) === */
        .quick-access-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .qa-btn {
            background: rgba(255,255,255,0.015);
            border: 1px solid var(--border-subtle);
            color: var(--muted);
            padding: 8px 14px;
            border-radius: 10px;
            font-size: 0.75rem;
            font-family: 'DM Sans', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s ease;
        }
        .qa-btn:hover {
            background: var(--card);
            transform: translateY(-2px);
        }
        .qa-btn.active-tab {
            background: var(--card) !important;
            border-color: var(--accent) !important;
            color: var(--accent) !important;
            box-shadow: 0 4px 15px rgba(212,160,74, 0.15), 0 0 0 1px rgba(212,160,74, 0.1);
            transform: translateY(-2px);
        }
        .qa-btn.qa-profit:hover {
            border-color: rgba(212,160,74, 0.5);
            color: var(--accent);
            box-shadow: 0 4px 15px rgba(212,160,74, 0.15), 0 0 0 1px rgba(212,160,74, 0.1);
        }
        .qa-btn.qa-progress:hover {
            border-color: rgba(90,142,158, 0.5);
            color: var(--info);
            box-shadow: 0 4px 15px rgba(90,142,158, 0.15), 0 0 0 1px rgba(90,142,158, 0.1);
        }
        .qa-btn.qa-meetings:hover {
            border-color: rgba(90,158,111, 0.5);
            color: var(--success);
            box-shadow: 0 4px 15px rgba(90,158,111, 0.15), 0 0 0 1px rgba(90,158,111, 0.1);
        }
        .qa-btn.qa-partners:hover {
            border-color: rgba(196,92,74, 0.5);
            color: var(--danger);
            box-shadow: 0 4px 15px rgba(196,92,74, 0.15), 0 0 0 1px rgba(196,92,74, 0.1);
        }
        .qa-btn.qa-tasks:hover {
            border-color: rgba(168, 85, 247, 0.5);
            color: #A855F7;
            box-shadow: 0 4px 15px rgba(168, 85, 247, 0.15), 0 0 0 1px rgba(168, 85, 247, 0.1);
        }
        .qa-btn.qa-hr:hover {
            border-color: rgba(20, 184, 166, 0.5);
            color: #14B8A6;
            box-shadow: 0 4px 15px rgba(20, 184, 166, 0.15), 0 0 0 1px rgba(20, 184, 166, 0.1);
        }
        .qa-btn.qa-aimemory:hover {
            border-color: rgba(212, 160, 74, 0.5);
            color: var(--accent);
            box-shadow: 0 4px 15px rgba(212,160,74, 0.15), 0 0 0 1px rgba(212,160,74, 0.1);
        }
        .qa-btn.qa-ailogs:hover {
            border-color: rgba(90, 158, 111, 0.5);
            color: var(--success);
            box-shadow: 0 4px 15px rgba(90, 158, 111, 0.15), 0 0 0 1px rgba(90, 158, 111, 0.1);
        }
        .qa-btn i { font-size: 0.85rem; }

        /* Mini Btns */
        .mini-btn {
            padding: 4px 10px; font-size: 0.6875rem; border-radius: 5px;
            cursor: pointer; border: none; font-family: 'DM Sans',sans-serif;
            font-weight: 500; transition: all 0.2s;
        }
        .mini-btn-approve { background: var(--success); color: #08080A; }
        .mini-btn-reject { background: var(--card-hover); color: var(--muted); border: 1px solid var(--border); }

        /* === RIGHT DETAIL PANEL === */
        #detail-panel {
            position: fixed; right: 0; top: 0; bottom: 0;
            width: 420px; background: var(--bg-elevated);
            border-left: 1px solid var(--border-subtle);
            z-index: 200; transform: translateX(100%);
            transition: transform 0.35s cubic-bezier(0.4,0,0.2,1);
            display: flex; flex-direction: column;
            box-shadow: -10px 0 40px rgba(0,0,0,0.5);
        }
        #detail-panel.open { transform: translateX(0); }
        .panel-header {
            padding: 16px 24px; border-bottom: 1px solid var(--border-subtle);
            display: flex; align-items: center; justify-content: space-between;
        }
        .panel-body { flex: 1; overflow-y: auto; padding: 24px; }

        .panel-card {
            background: var(--card); padding: 16px; border-radius: 12px;
            margin-bottom: 12px; border: 1px solid var(--border-subtle);
        }
        
        .panel-pending-item {
            display: flex; align-items: center; gap: 12px;
            padding: 12px; background: var(--card); border-radius: 8px;
            margin-bottom: 8px; border: 1px solid var(--border-subtle);
        }
        .panel-pending-icon {
            width: 28px; height: 28px; border-radius: 6px;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.75rem; flex-shrink: 0;
        }

        /* Task & HR Elements */
        .panel-task-item {
            display: flex; flex-direction: column; gap: 8px;
            padding: 12px; background: var(--bg-elevated);
            border-radius: 8px; margin-bottom: 8px;
            border: 1px solid var(--border-subtle);
        }
        .task-status {
            font-size: 0.625rem; font-weight: 700; padding: 3px 6px;
            border-radius: 4px; text-transform: uppercase;
        }
        .task-status.done { background: var(--success-soft); color: var(--success); }
        .task-status.late { background: var(--danger-soft); color: var(--danger); }
        .task-status.processing { background: var(--info-soft); color: var(--info); }
        
        .task-date-input {
            background: transparent; border: 1px solid var(--border);
            border-radius: 4px; color: var(--fg-secondary);
            font-size: 0.6875rem; padding: 2px 4px; color-scheme: dark;
            cursor: pointer;
        }
        .task-date-input:focus {
            outline: none; border-color: var(--accent);
        }
        
        .role-select {
            background: var(--card); border: 1px solid var(--border-subtle);
            color: var(--fg-secondary); font-size: 0.6875rem;
            padding: 2px 4px; border-radius: 4px; margin-top: 2px;
            cursor: pointer;
        }
        .role-select:focus {
            outline: none; border-color: var(--accent);
        }

        /* Department Accordion in Progress */
        .dept-item {
            cursor: pointer; 
            margin-bottom: 12px; 
            background: var(--card); 
            padding: 14px; 
            border-radius: 10px; 
            border: 1px solid var(--border-subtle);
            transition: border-color 0.2s;
        }
        .dept-item:hover {
            border-color: var(--border);
        }
        .dept-header {
            display: flex; 
            justify-content: space-between; 
            margin-bottom: 8px; 
            align-items: center;
        }
        .dept-tasks {
            display: none; 
            margin-top: 14px; 
            border-top: 1px solid var(--border-subtle); 
            padding-top: 14px;
        }
        .task-row-minimal {
            display: flex; 
            align-items: center; 
            gap: 8px; 
            font-size: 0.75rem; 
            color: var(--fg-secondary); 
            margin-bottom: 8px;
        }
        .chevron-icon {
            font-size: 0.65rem; color: var(--muted); transition: transform 0.2s;
        }
        .dept-item.open .chevron-icon {
            transform: rotate(180deg);
        }

        body::before {
            content: '';
            position: fixed;
            top: 20%; left: 50%;
            transform: translateX(-50%);
            width: 600px; height: 300px;
            background: radial-gradient(ellipse at center, var(--accent-soft) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }
        body {
            overflow: hidden;
            height: 100vh;
        }

        @media(max-width: 768px) {
            #detail-panel { width: 100%; }
        }
    </style>
</head>
<body>
    <!-- Toast Container -->
    <div class="toast-container" id="toast-container"></div>

    <!-- ======================= AUTH PAGE ======================= -->
    <div id="auth-container" class="auth-page">
        <div style="text-align:center; margin-bottom: 32px;">
            <div style="display:inline-flex; align-items:center; gap:12px; margin-bottom: 16px;">
                <div style="width:48px; height:48px; border-radius:14px; background: linear-gradient(135deg, var(--accent) 0%, var(--accent-hover) 100%); display:flex; align-items:center; justify-content:center;">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><polygon points="12,1.5 22.5,9.3 18.5,21.5 5.5,21.5 1.5,9.3" fill="var(--bg)" stroke="var(--bg)" stroke-width="1.5" stroke-linejoin="round"/></svg>
                </div>
            </div>
            <h1 class="playfair" style="font-size:36px; font-weight:700; color:var(--fg); letter-spacing: -0.02em;">PentaTodo</h1>
            <p style="font-size:14px; color:var(--fg-secondary); margin-top:6px; font-style:italic;">Command Center — Hệ thống quản lý doanh nghiệp tích hợp AI</p>
        </div>

        <div class="auth-card anim-fade-in">
            <!-- Tabs -->
            <div class="auth-tabs">
                <button id="tab-login" class="auth-tab active" onclick="switchAuthTab('login')">Đăng nhập</button>
                <button id="tab-register" class="auth-tab" onclick="switchAuthTab('register')">Đăng ký</button>
            </div>

            <!-- LOGIN FORM -->
            <form id="login-form" onsubmit="handleLogin(event)" class="space-y-16">
                <div>
                    <label class="t-label">Email công ty</label>
                    <input id="login-email" type="email" required class="t-input" placeholder="user@company.com">
                </div>
                <div>
                    <label class="t-label">Mật khẩu</label>
                    <input id="login-password" type="password" required class="t-input" placeholder="••••••••">
                </div>
                <div id="login-error" class="hidden auth-error"></div>
                <button type="submit" class="t-btn-primary w-full" style="margin-top:20px;">
                    <i class="fa-solid fa-arrow-right-to-bracket" style="margin-right:8px;"></i>
                    Đăng nhập hệ thống
                </button>
            </form>

            <!-- REGISTER FORM -->
            <form id="register-form" onsubmit="handleRegister(event)" class="space-y-16 hidden">
                <div>
                    <label class="t-label">Họ và Tên</label>
                    <input id="register-name" type="text" required class="t-input" placeholder="Nguyễn Văn A">
                </div>
                <div>
                    <label class="t-label">Email công ty</label>
                    <input id="register-email" type="email" required class="t-input" placeholder="user@company.com">
                </div>
                <div>
                    <label class="t-label">Mật khẩu</label>
                    <input id="register-password" type="password" required class="t-input" placeholder="Tối thiểu 6 ký tự">
                </div>
                <div>
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                        <label class="t-label" style="margin-bottom:0;">Mã Invite Code phòng ban</label>
                        <button type="button" onclick="showInviteCodeHelp()" class="t-btn-ghost" style="font-size:11px; padding:4px 8px; color:var(--accent);">
                            <i class="fa-solid fa-circle-question" style="margin-right:4px;"></i>Xem mẫu mã
                        </button>
                    </div>
                    <input id="register-invite-code" type="text" required class="t-input" placeholder="Nhập mã tuyển dụng / mã phòng ban">
                    <p style="font-size:11px; color:var(--muted); margin-top:6px;">Tự động phân phối chức vụ (Sếp, Quản lý, Nhân viên) và Phòng ban.</p>
                </div>
                <div id="register-error" class="hidden auth-error"></div>
                <button type="submit" class="t-btn-primary w-full" style="margin-top:20px; background: linear-gradient(135deg, var(--success) 0%, #6fb07f 100%);">
                    <i class="fa-solid fa-user-plus" style="margin-right:8px;"></i>
                    Đăng ký & Nhận quyền hạn
                </button>
            </form>
        </div>

        <p style="font-size:11px; color:var(--muted); margin-top:24px;">
            © 2026 PentaTodo Command Center · Powered by AI
        </p>
    </div>

    <!-- ======================= WORKSPACE DASHBOARD ======================= -->
    <div id="dashboard-container" class="hidden" style="height:100vh; position:relative;">
        <!-- ===== LEFT NOTIFICATION BELL ===== -->
        <div class="left-bell-container">
            <button class="bell-btn-minimal" onclick="openPanel('pending')">
                <i class="fa-solid fa-bell"></i>
                <span class="bell-badge" id="bellBadge" style="display:none;">0</span>
            </button>
        </div>

        <!-- ===== TOP RIGHT CONTROLS ===== -->
        <div class="top-bar-right">
            <!-- Data Toggle Switch -->
            <div class="toggle-container" id="dataSourceToggle" onclick="toggleDataSourceMode()">
                <span>Dữ liệu: <span id="toggleText" style="color:var(--accent);">MOCK</span></span>
                <div class="toggle-switch"></div>
            </div>

            <div class="top-right-profile" onclick="toggleProfileDropdown(event)">
                <div class="profile-avatar" id="profileAvatar">U</div>
                <div class="profile-info">
                    <span class="profile-name" id="profileName">Username</span>
                    <span class="profile-role" id="profileRole">Nhân viên</span>
                </div>
            </div>
        </div>

        <!-- Profile Dropdown Menu -->
        <div class="profile-dropdown-menu" id="profileDropdown">
            <div style="font-size: 0.75rem; color: var(--fg-secondary); border-bottom: 1px solid var(--border-subtle); padding-bottom: 8px; margin-bottom: 8px;">
                <div style="font-weight: 600; color: var(--fg); overflow: hidden; text-overflow: ellipsis; white-space: nowrap;" id="dropdownEmail">email@corp.com</div>
                <div style="margin-top: 4px; font-size: 0.6875rem;" id="dropdownDept">Phòng: IT</div>
            </div>
            <div style="font-size: 0.7rem; color: var(--muted); margin-bottom: 8px;">
                <p>API Key Cá Nhân:</p>
                <code id="user-api-code-minimal" style="display:block; background:var(--bg); padding:6px 8px; border-radius:6px; border:1px solid var(--border); color:var(--fg-secondary); font-family:monospace; font-size:10px; margin-top:4px; user-select:all; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">penta_xxx</code>
            </div>
            <button onclick="showInviteCodeHelp(); closeProfileDropdown();" class="t-btn-ghost" style="text-align:left; font-size:12px; padding:6px 8px; display:flex; align-items:center; gap:8px; width:100%; border-radius:8px;">
                <i class="fa-solid fa-key" style="font-size:10px; width:12px;"></i>
                <span>Mã mời (Invite Codes)</span>
            </button>
            <button onclick="handleLogout()" class="t-btn-secondary" style="color:var(--danger); border-color:rgba(196,92,74,0.2); display:flex; align-items:center; justify-content:center; gap:8px; font-size:12px; padding:6px 12px; width:100%; margin-top:4px;">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Đăng xuất</span>
            </button>
        </div>

        <!-- ===== MAIN COMMAND CENTER ===== -->
        <div id="main-minimal">
            <div class="command-center">
                
                <div class="welcome-text" id="welcomeText">PentaTodo <span>chào bạn</span></div>

                <!-- 1. SPOTLIGHT AI CHAT (KHUNG NHẬP) -->
                <div class="spotlight-wrapper">
                    <div class="spotlight-box" id="spotlightBox">
                        <div class="spotlight-input-row">
                            <svg class="spotlight-pentagon" id="pentagonIcon" viewBox="0 0 24 24">
                                <path d="M12 2 L22 9 L18.2 21 L5.8 21 L2 9 Z" />
                                <circle cx="12" cy="12" r="3.5" />
                            </svg>
                            <input 
                                type="text" 
                                id="spotlightInput" 
                                class="spotlight-input" 
                                placeholder="Nhập yêu cầu, AI sẽ tự động lập kế hoạch và phân công..."
                                autocomplete="off"
                            >
                            <span class="spotlight-kbd">Enter</span>
                        </div>
                        
                        <!-- AI Processing Panel -->
                        <div class="ai-generation-panel" id="aiPanel">
                            <div class="generation-content">
                                <div class="gen-header" id="genHeader">
                                    <i class="fa-solid fa-circle-notch fa-spin"></i>
                                    <span>Đang phân tích yêu cầu</span>
                                    <div class="typing-dots"><span></span><span></span><span></span></div>
                                </div>
                                <div class="gen-plan" id="genPlan"></div>
                                <div class="gen-actions" id="genActions" style="display:none; justify-content:flex-end; gap:8px; margin-top:16px;">
                                    <button class="mini-btn mini-btn-reject" onclick="cancelGeneration()">Huỷ bỏ</button>
                                    <button class="mini-btn mini-btn-approve" onclick="confirmDispatch()">
                                        <i class="fa-solid fa-paper-plane" style="margin-right:4px;font-size:0.625rem;"></i>
                                        Phân phối nhiệm vụ
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 2. MINIMAL QUICK ACCESS (DYNAMIC theo role/dept) -->
                <div class="quick-access-bar" id="quick-access-bar">
                    <!-- Rendered dynamically by renderDeptDashboard() -->
                </div>

                <!-- 3. DASHBOARD WIDGETS GRID -->
                <div class="widget-grid" id="widget-grid">
                    <!-- Rendered dynamically by renderDashboardWidgets() -->
                </div>

            </div>
        </div>

        <!-- ===== RIGHT DETAIL PANEL ===== -->
        <aside id="detail-panel">
            <div class="panel-header">
                <span style="font-family:'Space Grotesk',sans-serif;font-weight:600;font-size:0.9375rem;" id="panelTitle">Chi tiết</span>
                <button onclick="closePanel()" style="background:transparent;border:none;color:var(--muted);cursor:pointer;font-size:1rem;">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="panel-body" id="panelBody"></div>
        </aside>
    </div>

    <!-- ======================= SPOTLIGHT MODAL ======================= -->
    <div id="spotlight-modal" class="t-overlay hidden" onclick="closeSpotlightOnBg(event)">
        <div class="spotlight-card anim-fade-in">
            <div class="spotlight-input-wrap">
                <i class="fa-solid fa-magnifying-glass" style="color:var(--accent); font-size:18px;"></i>
                <input id="spotlight-input" oninput="handleSpotlightSearch()" onkeydown="handleSpotlightKeyDown(event)" type="text" placeholder="Tìm kiếm, gõ /task, /meeting, /ai...">
            </div>
            <div class="spotlight-results" id="spotlight-results">
                <!-- Dynamic results -->
            </div>
            <div class="spotlight-footer">
                <span>Nhấn <kbd>Esc</kbd> để thoát</span>
                <span>Dùng <kbd>↑</kbd> <kbd>↓</kbd> và <kbd>Enter</kbd> để chọn</span>
            </div>
        </div>
    </div>

    <!-- ======================= MODAL: CREATE TASK ======================= -->
    <div id="add-task-modal" class="t-overlay hidden">
        <div class="t-card-elevated anim-fade-in" style="width:100%; max-width:480px; padding:28px; border-radius:20px; border:1px solid var(--border);">
            <h3 style="font-size:18px; font-weight:600; margin-bottom:20px; display:flex; align-items:center; gap:10px;">
                <i class="fa-solid fa-plus-circle" style="color:var(--accent);"></i>
                Tạo công việc mới
            </h3>
            <form onsubmit="handleAddTask(event)" class="space-y-16">
                <div>
                    <label class="t-label">Tiêu đề</label>
                    <input id="new-task-title" type="text" required class="t-input" placeholder="Nhập tên nhiệm vụ...">
                </div>
                <div>
                    <label class="t-label">Mô tả chi tiết</label>
                    <textarea id="new-task-desc" class="t-textarea" rows="3" placeholder="Chi tiết yêu cầu..."></textarea>
                </div>
                <div>
                    <label class="t-label">Người được phân công</label>
                    <select id="new-task-assignee" class="t-select">
                        <!-- Options filled via JS -->
                    </select>
                </div>
                <div class="grid-2">
                    <div>
                        <label class="t-label">Độ ưu tiên</label>
                        <select id="new-task-priority" class="t-select">
                            <option value="low">Thấp</option>
                            <option value="medium" selected>Trung bình</option>
                            <option value="high">Cao</option>
                        </select>
                    </div>
                    <div>
                        <label class="t-label">Hạn chót</label>
                        <input id="new-task-due" type="datetime-local" class="t-input">
                    </div>
                </div>
                <div style="display:flex; justify-content:flex-end; gap:10px; padding-top:16px; border-top:1px solid var(--border-subtle);">
                    <button type="button" onclick="closeAddTaskModal()" class="t-btn-secondary">Hủy</button>
                    <button type="submit" class="t-btn-primary" style="padding:10px 24px;">Lưu công việc</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ======================= MODAL: CREATE MEETING ======================= -->
    <div id="add-activity-modal" class="t-overlay hidden">
        <div class="t-card-elevated anim-fade-in" style="width:100%; max-width:480px; padding:28px; border-radius:20px; border:1px solid var(--border);">
            <h3 style="font-size:18px; font-weight:600; margin-bottom:20px; display:flex; align-items:center; gap:10px;">
                <i class="fa-solid fa-calendar-plus" style="color:var(--info);"></i>
                Đặt lịch hoạt động / cuộc họp
            </h3>
            <form onsubmit="handleAddActivity(event)" class="space-y-16">
                <div>
                    <label class="t-label">Tiêu đề lịch</label>
                    <input id="new-act-title" type="text" required class="t-input" placeholder="Gặp đối tác A / Họp nhóm...">
                </div>
                <div>
                    <label class="t-label">Chi tiết hoạt động</label>
                    <textarea id="new-act-desc" class="t-textarea" rows="2" placeholder="Thông tin chi tiết..."></textarea>
                </div>
                <div class="grid-2">
                    <div>
                        <label class="t-label">Loại sự kiện</label>
                        <select id="new-act-type" class="t-select">
                            <option value="meeting">Cuộc họp</option>
                            <option value="partner_visit">Gặp đối tác</option>
                            <option value="other">Hoạt động khác</option>
                        </select>
                    </div>
                    <div>
                        <label class="t-label">Địa điểm</label>
                        <input id="new-act-loc" type="text" class="t-input" placeholder="Phòng họp A / Online">
                    </div>
                </div>
                <div class="grid-2">
                    <div>
                        <label class="t-label">Bắt đầu</label>
                        <input id="new-act-start" type="datetime-local" required class="t-input">
                    </div>
                    <div>
                        <label class="t-label">Kết thúc</label>
                        <input id="new-act-end" type="datetime-local" required class="t-input">
                    </div>
                </div>
                <div style="display:flex; justify-content:flex-end; gap:10px; padding-top:16px; border-top:1px solid var(--border-subtle);">
                    <button type="button" onclick="closeAddActivityModal()" class="t-btn-secondary">Hủy</button>
                    <button type="submit" class="t-btn-primary" style="padding:10px 24px;">Lên lịch</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ======================= MODAL: CREATE AI MEMORY ======================= -->
    <div id="add-memory-modal" class="t-overlay hidden">
        <div class="t-card-elevated anim-fade-in" style="width:100%; max-width:480px; padding:28px; border-radius:20px; border:1px solid var(--border);">
            <h3 style="font-size:18px; font-weight:600; margin-bottom:20px; display:flex; align-items:center; gap:10px;">
                <i class="fa-solid fa-brain" style="color:var(--accent);"></i>
                Lưu trữ ngữ cảnh AI (Memory)
            </h3>
            <form onsubmit="handleAddMemory(event)" class="space-y-16">
                <div>
                    <label class="t-label">Từ khóa (Key)</label>
                    <input id="new-mem-key" type="text" required class="t-input" placeholder="vd: user_preference_theme">
                </div>
                <div>
                    <label class="t-label">Nội dung / Giá trị (Value)</label>
                    <textarea id="new-mem-value" required class="t-textarea" rows="3" placeholder="Thông số hoặc ghi chú cho Agent đọc..."></textarea>
                </div>
                <div>
                    <label class="t-label">Loại phân loại</label>
                    <select id="new-mem-type" class="t-select">
                        <option value="preference">Sở thích cá nhân</option>
                        <option value="conversation">Lịch sử hội thoại</option>
                        <option value="agent_state">Trạng thái Agent</option>
                    </select>
                </div>
                <div style="display:flex; justify-content:flex-end; gap:10px; padding-top:16px; border-top:1px solid var(--border-subtle);">
                    <button type="button" onclick="closeAddMemoryModal()" class="t-btn-secondary">Hủy</button>
                    <button type="submit" class="t-btn-primary" style="padding:10px 24px;">Lưu bộ nhớ</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ======================= MODAL: INVITE CODES ======================= -->
    <div id="invite-help-modal" class="t-overlay hidden">
        <div class="t-card-elevated anim-fade-in" style="width:100%; max-width:480px; padding:28px; border-radius:20px; border:1px solid var(--border);">
            <h3 style="font-size:18px; font-weight:600; margin-bottom:8px; display:flex; align-items:center; gap:10px;">
                <i class="fa-solid fa-key" style="color:var(--accent);"></i>
                Mã Đăng Ký Hệ Thống
            </h3>
            <p style="font-size:13px; color:var(--fg-secondary); margin-bottom:20px;">Phân quyền thông minh dựa trên Invite Code:</p>

            <div class="space-y-12" style="max-height:300px; overflow-y:auto; padding-right:4px;">
                <!-- Boss -->
                <div class="t-card" style="padding:14px;">
                    <h4 style="font-size:13px; font-weight:600; color:var(--accent); margin-bottom:6px;">
                        <i class="fa-solid fa-crown" style="margin-right:6px;"></i>VAI TRÒ SẾP (BOSS)
                    </h4>
                    <p style="font-size:12px; color:var(--fg-secondary); margin-bottom:8px;">Đứng đầu doanh nghiệp, duyệt được tất cả phòng ban.</p>
                    <code style="display:block; background:var(--bg); padding:10px; border-radius:8px; border:1px solid var(--border); color:var(--success); font-family:monospace; text-align:center; font-size:14px; user-select:all;">BOSS-GLOBAL-000</code>
                </div>

                <!-- IT -->
                <div class="t-card" style="padding:14px;">
                    <h4 style="font-size:13px; font-weight:600; color:var(--info); margin-bottom:6px;">
                        <i class="fa-solid fa-code" style="margin-right:6px;"></i>PHÒNG KỸ THUẬT (IT)
                    </h4>
                    <div class="space-y-8">
                        <div>
                            <p style="font-size:11px; color:var(--fg-secondary); margin-bottom:4px;">Quản lý IT:</p>
                            <code style="display:block; background:var(--bg); padding:8px; border-radius:8px; border:1px solid var(--border); color:var(--success); font-family:monospace; text-align:center; font-size:13px; user-select:all;">IT-MGR-123</code>
                        </div>
                        <div>
                            <p style="font-size:11px; color:var(--fg-secondary); margin-bottom:4px;">Nhân viên IT:</p>
                            <code style="display:block; background:var(--bg); padding:8px; border-radius:8px; border:1px solid var(--border); color:var(--success); font-family:monospace; text-align:center; font-size:13px; user-select:all;">IT-EMP-123</code>
                        </div>
                    </div>
                </div>

                <!-- Marketing -->
                <div class="t-card" style="padding:14px;">
                    <h4 style="font-size:13px; font-weight:600; color:var(--warning); margin-bottom:6px;">
                        <i class="fa-solid fa-chart-line" style="margin-right:6px;"></i>PHÒNG MARKETING
                    </h4>
                    <div class="space-y-8">
                        <div>
                            <p style="font-size:11px; color:var(--fg-secondary); margin-bottom:4px;">Quản lý Marketing:</p>
                            <code style="display:block; background:var(--bg); padding:8px; border-radius:8px; border:1px solid var(--border); color:var(--success); font-family:monospace; text-align:center; font-size:13px; user-select:all;">MKT-MGR-888</code>
                        </div>
                        <div>
                            <p style="font-size:11px; color:var(--fg-secondary); margin-bottom:4px;">Nhân viên Marketing:</p>
                            <code style="display:block; background:var(--bg); padding:8px; border-radius:8px; border:1px solid var(--border); color:var(--success); font-family:monospace; text-align:center; font-size:13px; user-select:all;">MKT-EMP-999</code>
                        </div>
                    </div>
                </div>

                <!-- Kinh doanh -->
                <div class="t-card" style="padding:14px;">
                    <h4 style="font-size:13px; font-weight:600; color:var(--success); margin-bottom:6px;">
                        <i class="fa-solid fa-handshake" style="margin-right:6px;"></i>PHÒNG KINH DOANH
                    </h4>
                    <div class="space-y-8">
                        <div>
                            <p style="font-size:11px; color:var(--fg-secondary); margin-bottom:4px;">Quản lý Kinh doanh:</p>
                            <code style="display:block; background:var(--bg); padding:8px; border-radius:8px; border:1px solid var(--border); color:var(--success); font-family:monospace; text-align:center; font-size:13px; user-select:all;">SALES-MGR-777</code>
                        </div>
                        <div>
                            <p style="font-size:11px; color:var(--fg-secondary); margin-bottom:4px;">Nhân viên Kinh doanh:</p>
                            <code style="display:block; background:var(--bg); padding:8px; border-radius:8px; border:1px solid var(--border); color:var(--success); font-family:monospace; text-align:center; font-size:13px; user-select:all;">SALES-EMP-777</code>
                        </div>
                    </div>
                </div>

                <!-- Kế toán -->
                <div class="t-card" style="padding:14px;">
                    <h4 style="font-size:13px; font-weight:600; color:var(--info); margin-bottom:6px;">
                        <i class="fa-solid fa-file-invoice-dollar" style="margin-right:6px;"></i>PHÒNG KẾ TOÁN
                    </h4>
                    <div class="space-y-8">
                        <div>
                            <p style="font-size:11px; color:var(--fg-secondary); margin-bottom:4px;">Quản lý Kế toán:</p>
                            <code style="display:block; background:var(--bg); padding:8px; border-radius:8px; border:1px solid var(--border); color:var(--success); font-family:monospace; text-align:center; font-size:13px; user-select:all;">FIN-MGR-456</code>
                        </div>
                        <div>
                            <p style="font-size:11px; color:var(--fg-secondary); margin-bottom:4px;">Nhân viên Kế toán:</p>
                            <code style="display:block; background:var(--bg); padding:8px; border-radius:8px; border:1px solid var(--border); color:var(--success); font-family:monospace; text-align:center; font-size:13px; user-select:all;">FIN-EMP-456</code>
                        </div>
                    </div>
                </div>

                <!-- Nhân sự -->
                <div class="t-card" style="padding:14px;">
                    <h4 style="font-size:13px; font-weight:600; color:var(--danger); margin-bottom:6px;">
                        <i class="fa-solid fa-id-badge" style="margin-right:6px;"></i>PHÒNG NHÂN SỰ
                    </h4>
                    <div class="space-y-8">
                        <div>
                            <p style="font-size:11px; color:var(--fg-secondary); margin-bottom:4px;">Quản lý Nhân sự:</p>
                            <code style="display:block; background:var(--bg); padding:8px; border-radius:8px; border:1px solid var(--border); color:var(--success); font-family:monospace; text-align:center; font-size:13px; user-select:all;">HR-MGR-321</code>
                        </div>
                        <div>
                            <p style="font-size:11px; color:var(--fg-secondary); margin-bottom:4px;">Nhân viên Nhân sự:</p>
                            <code style="display:block; background:var(--bg); padding:8px; border-radius:8px; border:1px solid var(--border); color:var(--success); font-family:monospace; text-align:center; font-size:13px; user-select:all;">HR-EMP-321</code>
                        </div>
                    </div>
                </div>

                <!-- Hành chính -->
                <div class="t-card" style="padding:14px;">
                    <h4 style="font-size:13px; font-weight:600; color:var(--fg-secondary); margin-bottom:6px;">
                        <i class="fa-solid fa-building" style="margin-right:6px;"></i>PHÒNG HÀNH CHÍNH
                    </h4>
                    <div class="space-y-8">
                        <div>
                            <p style="font-size:11px; color:var(--fg-secondary); margin-bottom:4px;">Quản lý Hành chính:</p>
                            <code style="display:block; background:var(--bg); padding:8px; border-radius:8px; border:1px solid var(--border); color:var(--success); font-family:monospace; text-align:center; font-size:13px; user-select:all;">ADMIN-MGR-654</code>
                        </div>
                        <div>
                            <p style="font-size:11px; color:var(--fg-secondary); margin-bottom:4px;">Nhân viên Hành chính:</p>
                            <code style="display:block; background:var(--bg); padding:8px; border-radius:8px; border:1px solid var(--border); color:var(--success); font-family:monospace; text-align:center; font-size:13px; user-select:all;">ADMIN-EMP-654</code>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end; padding-top:16px; border-top:1px solid var(--border-subtle); margin-top:16px;">
                <button onclick="closeInviteCodeHelp()" class="t-btn-primary" style="padding:10px 24px;">Đã hiểu</button>
            </div>
        </div>
    </div>


    <!-- ======================= CORE JAVASCRIPT ======================= -->
    <script>
        // ======================= GLOBAL STATE =======================
        let currentToken = localStorage.getItem('penta_jwt');
        let currentUser = null;
        let authTab = 'login';
        let dataSourceMode = localStorage.getItem('penta_datasource_mode') || 'mock';
        let realData = {
            tasks: [],
            approvals: [],
            activities: [],
            aiLogs: [],
            aiMemory: [],
            stats: {}
        };

        // Polling timers
        let notificationsPollInterval = null;
        let statsPollInterval = null;

        // Spotlight commands
        const SPOTLIGHT_SHORTCUTS = [
            { cmd: '/task', desc: 'Tạo công việc mới nhanh' },
            { cmd: '/meeting', desc: 'Đặt lịch họp nhanh' },
            { cmd: '/ai', desc: 'Thêm chỉ dẫn và gọi Agent tự động hóa' },
        ];

        // ======================= INIT =======================
        window.addEventListener('DOMContentLoaded', () => {
            initApp();

            // Spotlight Ctrl+K
            window.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                    e.preventDefault();
                    openSpotlight();
                }
                if (e.key === 'Escape') {
                    closeSpotlight();
                    closeAddTaskModal();
                    closeAddActivityModal();
                    closeAddMemoryModal();
                    closeInviteCodeHelp();
                }
            });
        });

        function initApp() {
            if (currentToken) {
                fetchProfile();
            } else {
                showAuth();
            }
        }

        // ======================= TOAST =======================
        function showToast(msg, type = 'info') {
            const container = document.getElementById('toast-container');
            const colors = { success: 'var(--success)', info: 'var(--info)', warning: 'var(--accent)', danger: 'var(--danger)' };
            const icons = { success: 'fa-check-circle', info: 'fa-info-circle', warning: 'fa-exclamation-triangle', danger: 'fa-times-circle' };

            const toast = document.createElement('div');
            toast.className = 'toast';
            toast.innerHTML = `<i class="fa-solid ${icons[type]}" style="color:${colors[type]};"></i><span>${msg}</span>`;
            container.appendChild(toast);
            setTimeout(() => toast.remove(), 3500);
        }

        // ======================= AUTH =======================
        function switchAuthTab(tab) {
            authTab = tab;
            const tabLogin = document.getElementById('tab-login');
            const tabRegister = document.getElementById('tab-register');
            const formLogin = document.getElementById('login-form');
            const formRegister = document.getElementById('register-form');

            if (tab === 'login') {
                tabLogin.classList.add('active');
                tabRegister.classList.remove('active');
                formLogin.classList.remove('hidden');
                formRegister.classList.add('hidden');
            } else {
                tabLogin.classList.remove('active');
                tabRegister.classList.add('active');
                formLogin.classList.add('hidden');
                formRegister.classList.remove('hidden');
            }
        }

        async function handleLogin(e) {
            e.preventDefault();
            const email = document.getElementById('login-email').value;
            const password = document.getElementById('login-password').value;
            const errorDiv = document.getElementById('login-error');
            errorDiv.classList.add('hidden');

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();

                if (response.ok) {
                    localStorage.setItem('penta_jwt', data.token);
                    currentToken = data.token;
                    currentUser = data.user;
                    showToast('Đăng nhập thành công!', 'success');
                    showDashboard();
                } else {
                    errorDiv.innerText = data.error || 'Đăng nhập thất bại. Vui lòng kiểm tra lại.';
                    errorDiv.classList.remove('hidden');
                }
            } catch (err) {
                errorDiv.innerText = 'Lỗi kết nối máy chủ.';
                errorDiv.classList.remove('hidden');
            }
        }

        async function handleRegister(e) {
            e.preventDefault();
            const name = document.getElementById('register-name').value;
            const email = document.getElementById('register-email').value;
            const password = document.getElementById('register-password').value;
            const invite_code = document.getElementById('register-invite-code').value;
            const errorDiv = document.getElementById('register-error');
            errorDiv.classList.add('hidden');

            try {
                const response = await fetch('/api/register', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name, email, password, invite_code })
                });

                const data = await response.json();

                if (response.ok || response.status === 210) {
                    localStorage.setItem('penta_jwt', data.token);
                    currentToken = data.token;
                    currentUser = data.user;
                    showToast('Đăng ký thành công! Chào mừng bạn.', 'success');
                    showDashboard();
                } else {
                    let errText = '';
                    if (data.errors) {
                        errText = Object.values(data.errors).flat().join('\n');
                    } else {
                        errText = data.error || 'Đăng ký không thành công.';
                    }
                    errorDiv.innerText = errText;
                    errorDiv.classList.remove('hidden');
                }
            } catch (err) {
                errorDiv.innerText = 'Lỗi kết nối máy chủ.';
                errorDiv.classList.remove('hidden');
            }
        }

        function handleLogout() {
            localStorage.removeItem('penta_jwt');
            currentToken = null;
            currentUser = null;
            clearInterval(notificationsPollInterval);
            clearInterval(statsPollInterval);
            showToast('Đã đăng xuất.', 'info');
            
            // Remove wide-mode class from command center
            const cmdCenter = document.querySelector('.command-center');
            if (cmdCenter) cmdCenter.classList.remove('wide-mode');
            
            showAuth();
        }

        async function fetchProfile() {
            try {
                const response = await fetch('/api/me', {
                    headers: { 'Authorization': `Bearer ${currentToken}` }
                });
                if (response.ok) {
                    currentUser = await response.json();
                    showDashboard();
                } else {
                    handleLogout();
                }
            } catch (err) {
                handleLogout();
            }
        }

        function showAuth() {
            document.getElementById('auth-container').classList.remove('hidden');
            document.getElementById('dashboard-container').classList.add('hidden');
        }

        function showDashboard() {
            document.getElementById('auth-container').classList.add('hidden');
            document.getElementById('dashboard-container').classList.remove('hidden');

            // Render profile elements in new minimal UI
            document.getElementById('profileName').innerText = currentUser.name;
            document.getElementById('profileRole').innerText = currentUser.role === 'boss' ? 'CEO / Founder' : (currentUser.role === 'manager' ? 'Quản lý' : 'Nhân viên');
            document.getElementById('profileAvatar').innerText = currentUser.name.charAt(0);
            
            // Dropdown items
            document.getElementById('dropdownEmail').innerText = currentUser.email;
            document.getElementById('dropdownDept').innerText = currentUser.department ? `Phòng: ${currentUser.department.name}` : 'Toàn công ty';
            document.getElementById('user-api-code-minimal').innerText = currentUser.api_code || 'Chưa cấp';

            // Set command center to wide-mode for widget layout
            const cmdCenter = document.querySelector('.command-center');
            if (cmdCenter) cmdCenter.classList.add('wide-mode');

            // Update Mock/Real toggle UI
            updateDataSourceToggleUI();

            // Render dept-specific dashboard (greeting + quick-access bar)
            renderDeptDashboard();

            // Load data
            loadDashboardData();

            // Polling
            clearInterval(notificationsPollInterval);
            clearInterval(statsPollInterval);
            notificationsPollInterval = setInterval(loadNotifications, 6000);
            statsPollInterval = setInterval(loadStatsOnly, 8000);
        }

        // ======================= DEPT DASHBOARD RENDERER =======================
        // Giữ nguyên layout tối giản: welcome text lớn + spotlight box + icon bar nhỏ
        // Chỉ thay đổi: nội dung lời chào + các nút trong quick-access bar
        function renderDeptDashboard() {
            const role = currentUser.role;
            const deptName = (currentUser.department?.name || '').toLowerCase();
            const firstName = currentUser.name.split(' ').pop(); // Lấy tên cuối (thân mật)

            // === 1. WELCOME TEXT ===
            let greeting = '';
            let subtitle = '';

            if (role === 'boss') {
                greeting = `PentaTodo <span>chào sếp</span>`;
                subtitle = 'CEO · Toàn quyền quản trị hệ thống';
            } else if (role === 'manager') {
                if (deptName.includes('it') || deptName.includes('kỹ thuật') || deptName.includes('ky thuat')) {
                    greeting = `PentaTodo <span>chào ${firstName}</span>`;
                    subtitle = 'IT Manager · Phòng Kỹ thuật';
                } else if (deptName.includes('marketing') || deptName.includes('mkt')) {
                    greeting = `PentaTodo <span>chào ${firstName}</span>`;
                    subtitle = 'Marketing Manager · Phòng Marketing';
                } else if (deptName.includes('sales') || deptName.includes('kinh doanh')) {
                    greeting = `PentaTodo <span>chào ${firstName}</span>`;
                    subtitle = 'Sales Manager · Phòng Kinh doanh';
                } else if (deptName.includes('finance') || deptName.includes('kế toán') || deptName.includes('ke toan')) {
                    greeting = `PentaTodo <span>chào ${firstName}</span>`;
                    subtitle = 'Finance Manager · Phòng Kế toán';
                } else if (deptName.includes('hr') || deptName.includes('nhân sự') || deptName.includes('nhan su')) {
                    greeting = `PentaTodo <span>chào ${firstName}</span>`;
                    subtitle = 'HR Manager · Phòng Nhân sự';
                } else {
                    greeting = `PentaTodo <span>chào quản lý</span>`;
                    subtitle = `Manager · Phòng ${currentUser.department?.name || ''}`;
                }
            } else {
                // Employee
                greeting = `PentaTodo <span>chào ${firstName}</span>`;
                if (deptName.includes('it') || deptName.includes('kỹ thuật')) {
                    subtitle = 'Developer · Phòng Kỹ thuật';
                } else if (deptName.includes('marketing') || deptName.includes('mkt')) {
                    subtitle = 'Marketer · Phòng Marketing';
                } else if (deptName.includes('sales') || deptName.includes('kinh doanh')) {
                    subtitle = 'Sales · Phòng Kinh doanh';
                } else if (deptName.includes('finance') || deptName.includes('kế toán')) {
                    subtitle = 'Kế toán · Phòng Tài chính';
                } else if (deptName.includes('hr') || deptName.includes('nhân sự')) {
                    subtitle = 'HR · Phòng Nhân sự';
                } else {
                    subtitle = `Nhân viên · ${currentUser.department?.name || 'Công ty'}`;
                }
            }

            document.getElementById('welcomeText').innerHTML = greeting;

            // Cập nhật subtitle (thêm dưới welcome text nếu chưa có)
            let subtitleEl = document.getElementById('welcomeSubtitle');
            if (!subtitleEl) {
                subtitleEl = document.createElement('div');
                subtitleEl.id = 'welcomeSubtitle';
                subtitleEl.style.cssText = 'font-size:0.8125rem; color:var(--muted); margin-top:-20px; margin-bottom:28px; letter-spacing:0.06em; text-transform:uppercase; font-family:\'Space Grotesk\',sans-serif; opacity:0; animation:fadeInUp 1s ease 2.3s forwards;';
                const welcomeEl = document.getElementById('welcomeText');
                welcomeEl.parentNode.insertBefore(subtitleEl, welcomeEl.nextSibling);
            }
            subtitleEl.innerText = subtitle;

            // === 2. QUICK ACCESS BAR — Tools theo role + dept ===
            const bar = document.getElementById('quick-access-bar');
            let buttons = [];

            if (role === 'boss') {
                // Boss thấy TẤT CẢ tools — giống thiết kế gốc
                buttons = [
                    { cls: 'qa-profit',   icon: 'fa-coins',        label: 'Lợi nhuận',   panel: 'profit' },
                    { cls: 'qa-progress', icon: 'fa-chart-line',   label: 'Tiến độ',     panel: 'progress' },
                    { cls: 'qa-meetings', icon: 'fa-calendar-day', label: 'Lịch họp',    panel: 'meetings' },
                    { cls: 'qa-partners', icon: 'fa-handshake',    label: 'Đối tác',     panel: 'partners' },
                    { cls: 'qa-tasks',    icon: 'fa-list-check',   label: 'Tasks',       panel: 'tasks' },
                    { cls: 'qa-hr',       icon: 'fa-users-gear',   label: 'Nhân sự',     panel: 'hr' },
                    { cls: 'qa-aimemory', icon: 'fa-brain',        label: 'Bộ nhớ AI',  panel: 'aimemory' },
                    { cls: 'qa-ailogs',   icon: 'fa-scroll',       label: 'Nhật ký AI', panel: 'ailogs' },
                ];
            } else if (role === 'manager') {
                // Manager: xem tasks dept + tools quản lý phòng + approve + AI logs
                // Base tools cho mọi Manager:
                const baseManagerBtns = [
                    { cls: 'qa-tasks',    icon: 'fa-list-check',   label: 'Tasks',      panel: 'tasks' },
                    { cls: 'qa-progress', icon: 'fa-chart-line',   label: 'Tiến độ',    panel: 'progress' },
                    { cls: 'qa-hr',       icon: 'fa-users-gear',   label: 'Nhân viên',  panel: 'hr' },
                    { cls: 'qa-meetings', icon: 'fa-calendar-day', label: 'Lịch họp',   panel: 'meetings' },
                ];

                if (deptName.includes('it') || deptName.includes('kỹ thuật')) {
                    buttons = [
                        ...baseManagerBtns,
                        { cls: 'qa-partners', icon: 'fa-code-branch',      label: 'Sprint',      panel: 'sprint' },
                        { cls: 'qa-tasks',    icon: 'fa-bug',              label: 'Bug Tracker',  panel: 'bugtracker', cls2: 'qa-partners' },
                        { cls: 'qa-ailogs',   icon: 'fa-scroll',           label: 'AI Logs',      panel: 'ailogs' },
                        { cls: 'qa-aimemory', icon: 'fa-brain',            label: 'Bộ nhớ AI',   panel: 'aimemory' },
                    ];
                } else if (deptName.includes('marketing') || deptName.includes('mkt')) {
                    buttons = [
                        ...baseManagerBtns,
                        { cls: 'qa-profit',   icon: 'fa-bullhorn',         label: 'Campaigns',   panel: 'campaign' },
                        { cls: 'qa-partners', icon: 'fa-calendar-check',   label: 'Content Cal', panel: 'content' },
                        { cls: 'qa-ailogs',   icon: 'fa-chart-pie',        label: 'Analytics',   panel: 'analytics' },
                        { cls: 'qa-aimemory', icon: 'fa-brain',            label: 'Bộ nhớ AI',   panel: 'aimemory' },
                    ];
                } else if (deptName.includes('sales') || deptName.includes('kinh doanh')) {
                    buttons = [
                        ...baseManagerBtns,
                        { cls: 'qa-profit',   icon: 'fa-coins',            label: 'Doanh số',    panel: 'revenue' },
                        { cls: 'qa-partners', icon: 'fa-handshake',        label: 'Đối tác',     panel: 'partners' },
                        { cls: 'qa-ailogs',   icon: 'fa-funnel-dollar',    label: 'Pipeline',    panel: 'pipeline' },
                        { cls: 'qa-aimemory', icon: 'fa-brain',            label: 'Bộ nhớ AI',   panel: 'aimemory' },
                    ];
                } else if (deptName.includes('finance') || deptName.includes('kế toán') || deptName.includes('ke toan')) {
                    buttons = [
                        ...baseManagerBtns,
                        { cls: 'qa-profit',   icon: 'fa-file-invoice-dollar', label: 'Báo cáo TC', panel: 'finance' },
                        { cls: 'qa-partners', icon: 'fa-receipt',           label: 'Phiếu chi',   panel: 'voucher' },
                        { cls: 'qa-ailogs',   icon: 'fa-money-bill-wave',   label: 'Bảng lương',  panel: 'payroll' },
                        { cls: 'qa-aimemory', icon: 'fa-brain',             label: 'Bộ nhớ AI',   panel: 'aimemory' },
                    ];
                } else if (deptName.includes('hr') || deptName.includes('nhân sự') || deptName.includes('nhan su')) {
                    buttons = [
                        ...baseManagerBtns,
                        { cls: 'qa-profit',   icon: 'fa-user-plus',        label: 'Tuyển dụng',  panel: 'recruit' },
                        { cls: 'qa-partners', icon: 'fa-id-badge',         label: 'Nhân sự',     panel: 'hr' },
                        { cls: 'qa-ailogs',   icon: 'fa-scroll',           label: 'AI Logs',     panel: 'ailogs' },
                        { cls: 'qa-aimemory', icon: 'fa-brain',            label: 'Bộ nhớ AI',   panel: 'aimemory' },
                    ];
                } else {
                    // Manager phòng ban khác — tools chung
                    buttons = [
                        ...baseManagerBtns,
                        { cls: 'qa-profit',   icon: 'fa-coins',            label: 'Lợi nhuận',  panel: 'profit' },
                        { cls: 'qa-partners', icon: 'fa-handshake',        label: 'Đối tác',    panel: 'partners' },
                        { cls: 'qa-aimemory', icon: 'fa-brain',            label: 'Bộ nhớ AI',  panel: 'aimemory' },
                        { cls: 'qa-ailogs',   icon: 'fa-scroll',           label: 'Nhật ký AI', panel: 'ailogs' },
                    ];
                }
            } else {
                // Employee — tập trung vào task cá nhân + tools phòng
                const baseEmpBtns = [
                    { cls: 'qa-tasks',    icon: 'fa-list-check',      label: 'My Tasks',     panel: 'tasks' },
                    { cls: 'qa-meetings', icon: 'fa-calendar-day',    label: 'Lịch họp',     panel: 'meetings' },
                    { cls: 'qa-aimemory', icon: 'fa-brain',           label: 'Bộ nhớ AI',   panel: 'aimemory' },
                ];

                if (deptName.includes('it') || deptName.includes('kỹ thuật')) {
                    buttons = [
                        ...baseEmpBtns,
                        { cls: 'qa-partners', icon: 'fa-code-branch',  label: 'Sprint',       panel: 'sprint' },
                        { cls: 'qa-profit',   icon: 'fa-bug',          label: 'Bug Report',   panel: 'bugtracker' },
                        { cls: 'qa-hr',       icon: 'fa-clock',        label: 'Timesheet',    panel: 'timesheet' },
                    ];
                } else if (deptName.includes('marketing') || deptName.includes('mkt')) {
                    buttons = [
                        ...baseEmpBtns,
                        { cls: 'qa-profit',   icon: 'fa-bullhorn',     label: 'Campaigns',    panel: 'campaign' },
                        { cls: 'qa-partners', icon: 'fa-pen-nib',      label: 'Nộp Content',  panel: 'content' },
                        { cls: 'qa-hr',       icon: 'fa-chart-line',   label: 'Analytics',    panel: 'analytics' },
                    ];
                } else if (deptName.includes('sales') || deptName.includes('kinh doanh')) {
                    buttons = [
                        ...baseEmpBtns,
                        { cls: 'qa-profit',   icon: 'fa-file-invoice', label: 'Báo giá',      panel: 'pipeline' },
                        { cls: 'qa-partners', icon: 'fa-handshake',    label: 'Đối tác',      panel: 'partners' },
                        { cls: 'qa-hr',       icon: 'fa-stamp',        label: 'Phê duyệt',    panel: 'pending' },
                    ];
                } else if (deptName.includes('finance') || deptName.includes('kế toán') || deptName.includes('ke toan')) {
                    buttons = [
                        ...baseEmpBtns,
                        { cls: 'qa-profit',   icon: 'fa-receipt',      label: 'Phiếu chi',    panel: 'voucher' },
                        { cls: 'qa-partners', icon: 'fa-file-lines',   label: 'Báo cáo',      panel: 'finance' },
                        { cls: 'qa-hr',       icon: 'fa-stamp',        label: 'Phê duyệt',    panel: 'pending' },
                    ];
                } else if (deptName.includes('hr') || deptName.includes('nhân sự') || deptName.includes('nhan su')) {
                    buttons = [
                        ...baseEmpBtns,
                        { cls: 'qa-profit',   icon: 'fa-user-plus',    label: 'Tuyển dụng',   panel: 'recruit' },
                        { cls: 'qa-partners', icon: 'fa-id-badge',     label: 'Hồ sơ NV',     panel: 'hr' },
                        { cls: 'qa-hr',       icon: 'fa-stamp',        label: 'Phê duyệt',    panel: 'pending' },
                    ];
                } else {
                    // Employee phòng khác
                    buttons = [
                        ...baseEmpBtns,
                        { cls: 'qa-partners', icon: 'fa-handshake',    label: 'Đối tác',      panel: 'partners' },
                        { cls: 'qa-hr',       icon: 'fa-stamp',        label: 'Phê duyệt',    panel: 'pending' },
                    ];
                }
            }

            // Render buttons vào bar — giữ nguyên style qa-btn tối giản
            bar.innerHTML = buttons.map(btn => `
                <button class="qa-btn ${btn.cls}" onclick="openPanel('${btn.panel}')" title="${btn.label}">
                    <i class="fa-solid ${btn.icon}"></i>
                    <span>${btn.label}</span>
                </button>
            `).join('');
        }

        function showInviteCodeHelp() {
            document.getElementById('invite-help-modal').classList.remove('hidden');
        }
        function closeInviteCodeHelp() {
            document.getElementById('invite-help-modal').classList.add('hidden');
        }

        // ======================= DATA MODE TOGGLE & WIDGET RENDERING =======================
        function toggleDataSourceMode() {
            dataSourceMode = (dataSourceMode === 'mock') ? 'real' : 'mock';
            localStorage.setItem('penta_datasource_mode', dataSourceMode);
            updateDataSourceToggleUI();
            showToast(`Đã chuyển sang chế độ dữ liệu: ${dataSourceMode === 'mock' ? 'MOCK' : 'THẬT (LIVE)'}`, 'info');
            renderDashboardWidgets();
        }

        function updateDataSourceToggleUI() {
            const toggle = document.getElementById('dataSourceToggle');
            const text = document.getElementById('toggleText');
            if (!toggle || !text) return;
            if (dataSourceMode === 'real') {
                toggle.classList.add('active');
                text.innerText = 'THẬT';
                text.style.color = 'var(--accent)';
            } else {
                toggle.classList.remove('active');
                text.innerText = 'MOCK';
                text.style.color = 'var(--muted)';
            }
        }

        async function fetchRealDashboardData() {
            if (dataSourceMode !== 'real') return;
            try {
                // Fetch stats
                const resStats = await fetch('/api/stats', { headers: { 'Authorization': `Bearer ${currentToken}` } });
                if (resStats.ok) realData.stats = await resStats.json();
                
                // Fetch tasks
                const resTasks = await fetch('/api/tasks', { headers: { 'Authorization': `Bearer ${currentToken}` } });
                if (resTasks.ok) realData.tasks = await resTasks.json();
                
                // Fetch approvals
                const resApprovals = await fetch('/api/approvals', { headers: { 'Authorization': `Bearer ${currentToken}` } });
                if (resApprovals.ok) realData.approvals = await resApprovals.json();
                
                // Fetch activities
                const resActivities = await fetch('/api/activities', { headers: { 'Authorization': `Bearer ${currentToken}` } });
                if (resActivities.ok) realData.activities = await resActivities.json();
                
                // Fetch AI logs
                const resAiLogs = await fetch('/api/ai-logs', { headers: { 'Authorization': `Bearer ${currentToken}` } });
                if (resAiLogs.ok) realData.aiLogs = await resAiLogs.json();
                
                // Fetch AI Memory
                const resAiMemory = await fetch('/api/ai-memory', { headers: { 'Authorization': `Bearer ${currentToken}` } });
                if (resAiMemory.ok) realData.aiMemory = await resAiMemory.json();
            } catch (e) {
                console.error("Lỗi khi tải dữ liệu thật:", e);
            }
        }

        async function renderDashboardWidgets() {
            const grid = document.getElementById('widget-grid');
            if (!grid) return;
            
            if (activeTab) {
                openPanel(activeTab);
                return;
            }
            
            // Render department-specific widgets on dashboard
            const role = currentUser.role;
            const deptName = (currentUser.department?.name || '').toLowerCase();
            
            let html = '';
            if (role === 'boss') {
                html = getBossWidgetsHTML();
            } else {
                if (deptName.includes('it') || deptName.includes('kỹ thuật')) {
                    html = getItWidgetsHTML();
                } else if (deptName.includes('marketing') || deptName.includes('mkt')) {
                    html = getMarketingWidgetsHTML();
                } else if (deptName.includes('sales') || deptName.includes('kinh doanh')) {
                    html = getSalesWidgetsHTML();
                } else if (deptName.includes('finance') || deptName.includes('kế toán')) {
                    html = getFinanceWidgetsHTML();
                } else if (deptName.includes('hr') || deptName.includes('nhân sự')) {
                    html = getHrWidgetsHTML();
                } else {
                    html = getDefaultWidgetsHTML();
                }
            }
            grid.innerHTML = html;
        }

        // Widget HTML Generators
        function getBossWidgetsHTML() {
            let profitHTML = '';
            let progressHTML = '';
            let approvalsHTML = '';
            let aiLogsHTML = '';

            if (dataSourceMode === 'real') {
                const dbConnection = realData.stats.database || 'SQLite';
                profitHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-coins"></i> Doanh số & Tài chính</div>
                            <span class="t-badge t-badge-success">LIVE</span>
                        </div>
                        <div style="font-size:0.75rem;color:var(--muted);margin-bottom:4px;">Doanh thu hệ thống (Thực tế)</div>
                        <div style="font-family:'Space Grotesk',sans-serif;font-size:1.8rem;font-weight:700;color:var(--fg);margin-bottom:8px;">12.5 Tỷ VND</div>
                        <div style="font-size:0.7rem;color:var(--muted);margin-top:auto;display:flex;align-items:center;gap:6px;">
                            <span style="width:6px;height:6px;border-radius:50%;background:var(--success);"></span>
                            <span>Kết nối driver DB: <b style="color:var(--fg-secondary);">${dbConnection}</b></span>
                        </div>
                    </div>
                `;

                // Calculate department tasks rate
                const itTasks = realData.tasks.filter(t => {
                    const name = t.assignee ? t.assignee.name.toLowerCase() : '';
                    const dName = t.assignee?.department ? t.assignee.department.name.toLowerCase() : '';
                    return dName.includes('it') || dName.includes('kỹ thuật') || name.includes('it');
                });
                const mktTasks = realData.tasks.filter(t => {
                    const name = t.assignee ? t.assignee.name.toLowerCase() : '';
                    const dName = t.assignee?.department ? t.assignee.department.name.toLowerCase() : '';
                    return dName.includes('marketing') || dName.includes('mkt') || name.includes('mkt');
                });
                const otherTasks = realData.tasks.filter(t => {
                    const name = t.assignee ? t.assignee.name.toLowerCase() : '';
                    const dName = t.assignee?.department ? t.assignee.department.name.toLowerCase() : '';
                    return !dName.includes('it') && !dName.includes('kỹ thuật') && !name.includes('it') &&
                           !dName.includes('marketing') && !dName.includes('mkt') && !name.includes('mkt');
                });

                const getPct = (tasks) => {
                    if (tasks.length === 0) return 100;
                    return Math.round((tasks.filter(t => t.status === 'completed').length / tasks.length) * 100);
                };

                const itPct = getPct(itTasks);
                const mktPct = getPct(mktTasks);
                const otherPct = getPct(otherTasks);

                progressHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-chart-line"></i> Tiến độ phòng ban</div>
                            <span class="t-badge t-badge-info">LIVE Tasks</span>
                        </div>
                        <div class="space-y-12">
                            <div>
                                <div style="display:flex;justify-content:space-between;font-size:0.75rem;margin-bottom:4px;">
                                    <span style="color:var(--fg-secondary);">IT / Kỹ thuật (${itTasks.length} tasks)</span>
                                    <span style="color:var(--accent);font-weight:600;">${itPct}%</span>
                                </div>
                                <div style="height:4px;background:var(--bg);border-radius:2px;overflow:hidden;">
                                    <div style="width:${itPct}%;height:100%;background:var(--accent);border-radius:2px;"></div>
                                </div>
                            </div>
                            <div>
                                <div style="display:flex;justify-content:space-between;font-size:0.75rem;margin-bottom:4px;">
                                    <span style="color:var(--fg-secondary);">Marketing (${mktTasks.length} tasks)</span>
                                    <span style="color:var(--success);font-weight:600;">${mktPct}%</span>
                                </div>
                                <div style="height:4px;background:var(--bg);border-radius:2px;overflow:hidden;">
                                    <div style="width:${mktPct}%;height:100%;background:var(--success);border-radius:2px;"></div>
                                </div>
                            </div>
                            <div>
                                <div style="display:flex;justify-content:space-between;font-size:0.75rem;margin-bottom:4px;">
                                    <span style="color:var(--fg-secondary);">Các bộ phận khác (${otherTasks.length} tasks)</span>
                                    <span style="color:var(--info);font-weight:600;">${otherPct}%</span>
                                </div>
                                <div style="height:4px;background:var(--bg);border-radius:2px;overflow:hidden;">
                                    <div style="width:${otherPct}%;height:100%;background:var(--info);border-radius:2px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                const pending = realData.approvals.filter(a => a.status === 'pending');
                let appItems = pending.slice(0, 2).map(a => `
                    <div style="display:flex;justify-content:space-between;align-items:center;background:var(--bg);padding:8px 12px;border-radius:8px;border:1px solid var(--border-subtle);font-size:0.75rem;">
                        <span class="truncate" style="color:var(--fg-secondary);max-width:180px;">${a.title}</span>
                        <button class="mini-btn mini-btn-approve" onclick="handlePendingApprovalAction(${a.id}, 'approved')" style="padding:2px 6px;font-size:0.65rem;">Duyệt</button>
                    </div>
                `).join('');
                if (pending.length === 0) {
                    appItems = '<div style="font-size:0.75rem;color:var(--muted);text-align:center;padding:12px 0;">Không có yêu cầu chờ duyệt</div>';
                }

                approvalsHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-stamp"></i> Phê duyệt chờ xử lý</div>
                            <span class="t-badge t-badge-danger">${pending.length} Chờ</span>
                        </div>
                        <div class="space-y-8">${appItems}</div>
                    </div>
                `;

                let logItems = realData.aiLogs.slice(0, 2).map(l => `
                    <div style="background:var(--bg);padding:8px;border-radius:8px;border-left:3px solid var(--success);font-family:monospace;font-size:0.7rem;margin-bottom:6px;">
                        <span style="color:var(--muted);">[${l.action}]</span>
                        <p style="color:var(--success);margin-top:2px;" class="truncate">${l.details.summary || 'Thành công'}</p>
                    </div>
                `).join('');
                if (realData.aiLogs.length === 0) {
                    logItems = '<div style="font-size:0.75rem;color:var(--muted);text-align:center;padding:12px 0;">Chưa có nhật ký hoạt động</div>';
                }

                aiLogsHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-scroll"></i> AI MCP Logs</div>
                            <button class="widget-action-btn" onclick="triggerAiSimulation()"><i class="fa-solid fa-robot" style="margin-right:4px;"></i>Scan</button>
                        </div>
                        <div>${logItems}</div>
                    </div>
                `;

            } else {
                profitHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-coins"></i> Doanh số & Tài chính</div>
                            <span class="t-badge t-badge-accent">MOCK</span>
                        </div>
                        <div style="font-size:0.75rem;color:var(--muted);margin-bottom:4px;">Tổng doanh thu quý này</div>
                        <div style="font-family:'Space Grotesk',sans-serif;font-size:1.8rem;font-weight:700;color:var(--fg);margin-bottom:8px;">12.5 Tỷ VND</div>
                        <div style="font-size:0.7rem;color:var(--success);">▲ 15% so với quý trước (10.8 Tỷ)</div>
                    </div>
                `;

                progressHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-chart-line"></i> Tiến độ phòng ban</div>
                            <span class="t-badge t-badge-accent">MOCK</span>
                        </div>
                        <div class="space-y-12">
                            <div>
                                <div style="display:flex;justify-content:space-between;font-size:0.75rem;margin-bottom:4px;">
                                    <span style="color:var(--fg-secondary);">IT / Kỹ thuật</span>
                                    <span style="color:var(--accent);font-weight:600;">60%</span>
                                </div>
                                <div style="height:4px;background:var(--bg);border-radius:2px;overflow:hidden;">
                                    <div style="width:60%;height:100%;background:var(--accent);border-radius:2px;"></div>
                                </div>
                            </div>
                            <div>
                                <div style="display:flex;justify-content:space-between;font-size:0.75rem;margin-bottom:4px;">
                                    <span style="color:var(--fg-secondary);">Marketing</span>
                                    <span style="color:var(--success);font-weight:600;">20%</span>
                                </div>
                                <div style="height:4px;background:var(--bg);border-radius:2px;overflow:hidden;">
                                    <div style="width:20%;height:100%;background:var(--success);border-radius:2px;"></div>
                                </div>
                            </div>
                            <div>
                                <div style="display:flex;justify-content:space-between;font-size:0.75rem;margin-bottom:4px;">
                                    <span style="color:var(--fg-secondary);">Kinh doanh</span>
                                    <span style="color:var(--info);font-weight:600;">80%</span>
                                </div>
                                <div style="height:4px;background:var(--bg);border-radius:2px;overflow:hidden;">
                                    <div style="width:80%;height:100%;background:var(--info);border-radius:2px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;

                approvalsHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-stamp"></i> Phê duyệt chờ xử lý</div>
                            <span class="t-badge t-badge-accent">MOCK</span>
                        </div>
                        <div class="space-y-8">
                            <div style="display:flex;justify-content:space-between;align-items:center;background:var(--bg);padding:8px 12px;border-radius:8px;border:1px solid var(--border-subtle);font-size:0.75rem;">
                                <span style="color:var(--fg-secondary);">IT - Mua hosting server mới</span>
                                <span style="color:var(--accent);font-weight:600;">6.8M</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;background:var(--bg);padding:8px 12px;border-radius:8px;border:1px solid var(--border-subtle);font-size:0.75rem;">
                                <span style="color:var(--fg-secondary);">MKT - Chi phí chạy Ads FB</span>
                                <span style="color:var(--accent);font-weight:600;">15M</span>
                            </div>
                        </div>
                    </div>
                `;

                aiLogsHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-robot"></i> AI Automation</div>
                            <span class="t-badge t-badge-accent">MOCK</span>
                        </div>
                        <div class="space-y-8">
                            <div style="background:var(--bg);padding:8px;border-radius:8px;border-left:3px solid var(--success);font-family:monospace;font-size:0.7rem;">
                                <span style="color:var(--muted);">[scan_overdue_tasks]</span>
                                <p style="color:var(--success);margin-top:2px;">Đã quét và cập nhật 3 công việc quá hạn.</p>
                            </div>
                            <div style="background:var(--bg);padding:8px;border-radius:8px;border-left:3px solid var(--success);font-family:monospace;font-size:0.7rem;">
                                <span style="color:var(--muted);">[optimize_workload]</span>
                                <p style="color:var(--success);margin-top:2px;">Phân tích và đề xuất lịch biểu cuộc họp đối tác.</p>
                            </div>
                        </div>
                    </div>
                `;
            }

            return profitHTML + progressHTML + approvalsHTML + aiLogsHTML;
        }

        function getItWidgetsHTML() {
            let sprintHTML = '';
            let bugHTML = '';
            let serverHTML = '';
            let timesheetHTML = '';

            const isCheckedIn = localStorage.getItem('it_checked_in') === 'true';
            const checkInTime = localStorage.getItem('it_checkin_time') || '—';

            if (dataSourceMode === 'real') {
                const itTasks = realData.tasks.filter(t => {
                    const name = t.assignee ? t.assignee.name.toLowerCase() : '';
                    const dName = t.assignee?.department ? t.assignee.department.name.toLowerCase() : '';
                    return dName.includes('it') || dName.includes('kỹ thuật') || name.includes('it');
                });
                const completed = itTasks.filter(t => t.status === 'completed').length;
                const total = itTasks.length;
                const pct = total > 0 ? Math.round((completed / total) * 100) : 100;
                
                let activeItems = itTasks.slice(0, 2).map(t => `
                    <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem;background:var(--bg);padding:6px 10px;border-radius:6px;border:1px solid var(--border-subtle);">
                        <span class="truncate" style="max-width:180px;">${t.title}</span>
                        <span class="t-badge ${t.status === 'completed' ? 't-badge-success' : 't-badge-warning'}">${t.status}</span>
                    </div>
                `).join('');
                if (itTasks.length === 0) {
                    activeItems = '<div style="font-size:0.75rem;color:var(--muted);text-align:center;padding:12px 0;">Chưa có tasks kỹ thuật nào</div>';
                }

                sprintHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-code-branch"></i> Sprint IT (Real)</div>
                            <span class="t-badge t-badge-info">${pct}% Done</span>
                        </div>
                        <div style="font-size:0.7rem;color:var(--muted);margin-bottom:6px;">Tổng quan: ${completed}/${total} Tasks hoàn thành</div>
                        <div style="height:4px;background:var(--bg);border-radius:2px;overflow:hidden;margin-bottom:12px;">
                            <div style="width:${pct}%;height:100%;background:var(--accent);border-radius:2px;"></div>
                        </div>
                        <div class="space-y-8">${activeItems}</div>
                    </div>
                `;

                const bugs = realData.tasks.filter(t => {
                    const title = t.title.toLowerCase();
                    const desc = (t.description || '').toLowerCase();
                    return title.includes('bug') || title.includes('lỗi') || desc.includes('bug') || desc.includes('lỗi');
                });
                let bugItems = bugs.slice(0, 2).map(b => `
                    <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem;background:var(--bg);padding:6px 10px;border-radius:6px;border-left:3px solid var(--danger);">
                        <span class="truncate" style="max-width:180px;">${b.title}</span>
                        <span class="t-badge t-badge-danger">${b.priority}</span>
                    </div>
                `).join('');
                if (bugs.length === 0) {
                    bugItems = '<div style="font-size:0.75rem;color:var(--success);text-align:center;padding:12px 0;"><i class="fa-solid fa-check-circle"></i> Sạch lỗi!</div>';
                }

                bugHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-bug"></i> Bug Tracker</div>
                            <span class="t-badge t-badge-danger">${bugs.length} Lỗi</span>
                        </div>
                        <div class="space-y-8">${bugItems}</div>
                    </div>
                `;

            } else {
                sprintHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-code-branch"></i> Active Sprint</div>
                            <span class="t-badge t-badge-accent">MOCK</span>
                        </div>
                        <div style="font-size:0.7rem;color:var(--muted);margin-bottom:6px;">Sprint Q4 - Tuần 3/4 · 66% Done</div>
                        <div style="height:4px;background:var(--bg);border-radius:2px;overflow:hidden;margin-bottom:12px;">
                            <div style="width:66%;height:100%;background:var(--accent);border-radius:2px;"></div>
                        </div>
                        <div class="space-y-8">
                            <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem;background:var(--bg);padding:6px 10px;border-radius:6px;">
                                <span>Thiết kế API CRM</span>
                                <span class="t-badge t-badge-success">Done</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem;background:var(--bg);padding:6px 10px;border-radius:6px;">
                                <span>Code review JWT auth</span>
                                <span class="t-badge t-badge-warning">Review</span>
                            </div>
                        </div>
                    </div>
                `;

                bugHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-bug"></i> Bug Tracker</div>
                            <span class="t-badge t-badge-danger">2 Active</span>
                        </div>
                        <div class="space-y-8">
                            <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem;background:var(--bg);padding:6px 10px;border-radius:6px;border-left:3px solid var(--danger);">
                                <span class="truncate" style="max-width:180px;">Login bị redirect loop trên Safari</span>
                                <span class="t-badge t-badge-danger">Crit</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem;background:var(--bg);padding:6px 10px;border-radius:6px;border-left:3px solid var(--warning);">
                                <span class="truncate" style="max-width:180px;">Task due_date bị lệch múi giờ VN</span>
                                <span class="t-badge t-badge-warning">Major</span>
                            </div>
                        </div>
                    </div>
                `;
            }

            const dbCon = (realData.stats && realData.stats.database) ? realData.stats.database : 'SQLite';
            serverHTML = `
                <div class="widget-card anim-fade-in">
                    <div class="widget-header">
                        <div class="widget-title"><i class="fa-solid fa-server"></i> System Load & DB</div>
                        <span class="t-badge t-badge-success">OK</span>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;font-size:0.75rem;margin-bottom:8px;">
                        <div style="background:var(--bg);padding:8px;border-radius:6px;text-align:center;">
                            <div style="color:var(--muted);font-size:0.6rem;">CPU / RAM</div>
                            <div style="font-weight:600;color:var(--fg);margin-top:2px;">24% / 62%</div>
                        </div>
                        <div style="background:var(--bg);padding:8px;border-radius:6px;text-align:center;">
                            <div style="color:var(--muted);font-size:0.6rem;">DATABASE</div>
                            <div style="font-weight:600;color:var(--accent);margin-top:2px;font-family:monospace;">${dbCon}</div>
                        </div>
                    </div>
                    <div style="font-size:0.65rem;color:var(--muted);display:flex;justify-content:space-between;">
                        <span>Uptime: 99.99%</span>
                        <span>SSL Active</span>
                    </div>
                </div>
            `;

            timesheetHTML = `
                <div class="widget-card anim-fade-in">
                    <div class="widget-header">
                        <div class="widget-title"><i class="fa-solid fa-clock"></i> Timesheet Chấm công</div>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                        <div>
                            <div style="font-size:0.65rem;color:var(--muted);">Hôm nay check-in lúc</div>
                            <div style="font-size:1.1rem;font-weight:600;color:${isCheckedIn ? 'var(--success)' : 'var(--muted)'};margin-top:2px;" id="timesheetTime">${checkInTime}</div>
                        </div>
                        <button class="t-btn-accent-sm" id="timesheetBtn" onclick="performTimesheetCheckIn()" style="padding:6px 12px;font-size:0.7rem;">
                            ${isCheckedIn ? 'Đã check-in' : 'Check-in ngay'}
                        </button>
                    </div>
                    <div style="display:flex;gap:4px;height:24px;align-items:flex-end;">
                        ${[8, 8.5, 9, 8, 7.5].map((h, i) => `<div style="flex:1;height:${(h/10)*100}%;background:var(--border);border-radius:2px;" title="T${i+2}: ${h}h"></div>`).join('')}
                    </div>
                </div>
            `;

            return sprintHTML + bugHTML + serverHTML + timesheetHTML;
        }

        function getMarketingWidgetsHTML() {
            let campaignsHTML = '';
            let contentHTML = '';
            let analyticsHTML = '';

            if (dataSourceMode === 'real') {
                const mktTasks = realData.tasks.filter(t => {
                    const name = t.assignee ? t.assignee.name.toLowerCase() : '';
                    const dName = t.assignee?.department ? t.assignee.department.name.toLowerCase() : '';
                    return dName.includes('marketing') || dName.includes('mkt') || name.includes('mkt');
                });
                
                let campaignItems = mktTasks.slice(0, 2).map(t => `
                    <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem;background:var(--bg);padding:6px 10px;border-radius:6px;border:1px solid var(--border-subtle);margin-bottom:6px;">
                        <span class="truncate" style="max-width:180px;">${t.title}</span>
                        <span class="t-badge ${t.status === 'completed' ? 't-badge-success' : 't-badge-warning'}">${t.status}</span>
                    </div>
                `).join('');
                if (mktTasks.length === 0) {
                    campaignItems = '<div style="font-size:0.75rem;color:var(--muted);text-align:center;padding:12px 0;">Chưa có Campaign tasks nào</div>';
                }

                campaignsHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-bullhorn"></i> Campaigns (Real)</div>
                            <span class="t-badge t-badge-info">${mktTasks.length} Live</span>
                        </div>
                        <div class="space-y-6">${campaignItems}</div>
                    </div>
                `;
            } else {
                campaignsHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-bullhorn"></i> Campaigns</div>
                            <span class="t-badge t-badge-accent">MOCK</span>
                        </div>
                        <div class="space-y-8">
                            <div style="background:var(--bg);padding:8px;border-radius:8px;border:1px solid var(--border-subtle);display:flex;justify-content:space-between;align-items:center;">
                                <div>
                                    <div style="font-size:0.75rem;color:var(--fg);font-weight:500;">Summer Sale 2026</div>
                                    <span style="font-size:0.6rem;color:var(--muted);">Ngân sách: 15tr · Reach: 12.4K</span>
                                </div>
                                <span class="t-badge t-badge-success">Live</span>
                            </div>
                            <div style="background:var(--bg);padding:8px;border-radius:8px;border:1px solid var(--border-subtle);display:flex;justify-content:space-between;align-items:center;">
                                <div>
                                    <div style="font-size:0.75rem;color:var(--fg);font-weight:500;">Launch PentaTodo v2</div>
                                    <span style="font-size:0.6rem;color:var(--muted);">Ngân sách: 30tr · Kế hoạch</span>
                                </div>
                                <span class="t-badge t-badge-warning">Planning</span>
                            </div>
                        </div>
                    </div>
                `;
            }

            contentHTML = `
                <div class="widget-card anim-fade-in">
                    <div class="widget-header">
                        <div class="widget-title"><i class="fa-solid fa-calendar-alt"></i> Content Calendar</div>
                        <span class="t-badge t-badge-success">Tuần này</span>
                    </div>
                    <div class="space-y-6" style="font-size:0.75rem;">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <i class="fa-solid fa-circle-check" style="color:var(--success);"></i>
                            <span style="text-decoration:line-through;color:var(--muted);">Facebook: Post ra mắt sp (T2)</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <i class="fa-solid fa-circle-check" style="color:var(--success);"></i>
                            <span style="text-decoration:line-through;color:var(--muted);">TikTok: Video Behind scenes (T3)</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <i class="fa-regular fa-circle" style="color:var(--muted);"></i>
                            <span>Email: Newsletter giới thiệu AI (T5)</span>
                        </div>
                    </div>
                </div>
            `;

            analyticsHTML = `
                <div class="widget-card anim-fade-in" style="grid-column: span 2;">
                    <div class="widget-header">
                        <div class="widget-title"><i class="fa-solid fa-chart-pie"></i> Marketing Analytics</div>
                        <span class="t-badge t-badge-info">Monthly</span>
                    </div>
                    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:10px;">
                        <div style="background:var(--bg);padding:10px;border-radius:8px;text-align:center;">
                            <div style="color:var(--muted);font-size:0.65rem;">Total Reach</div>
                            <div style="font-family:'Space Grotesk',sans-serif;font-size:1.2rem;font-weight:700;color:var(--fg);margin-top:4px;">57.4K</div>
                            <div style="color:var(--success);font-size:0.6rem;margin-top:2px;">▲ 23%</div>
                        </div>
                        <div style="background:var(--bg);padding:10px;border-radius:8px;text-align:center;">
                            <div style="color:var(--muted);font-size:0.65rem;">Engagement</div>
                            <div style="font-family:'Space Grotesk',sans-serif;font-size:1.2rem;font-weight:700;color:var(--fg);margin-top:4px;">4.2%</div>
                            <div style="color:var(--success);font-size:0.6rem;margin-top:2px;">▲ 0.8%</div>
                        </div>
                        <div style="background:var(--bg);padding:10px;border-radius:8px;text-align:center;">
                            <div style="color:var(--muted);font-size:0.65rem;">Leads</div>
                            <div style="font-family:'Space Grotesk',sans-serif;font-size:1.2rem;font-weight:700;color:var(--fg);margin-top:4px;">142</div>
                            <div style="color:var(--success);font-size:0.6rem;margin-top:2px;">▲ 18</div>
                        </div>
                        <div style="background:var(--bg);padding:10px;border-radius:8px;text-align:center;">
                            <div style="color:var(--muted);font-size:0.65rem;">Conversion</div>
                            <div style="font-family:'Space Grotesk',sans-serif;font-size:1.2rem;font-weight:700;color:var(--fg);margin-top:4px;">2.8%</div>
                            <div style="color:var(--danger);font-size:0.6rem;margin-top:2px;">▼ 0.2%</div>
                        </div>
                    </div>
                </div>
            `;

            return campaignsHTML + contentHTML + analyticsHTML;
        }

        function getSalesWidgetsHTML() {
            let revenueHTML = '';
            let meetingsHTML = '';
            let pipelineHTML = '';

            if (dataSourceMode === 'real') {
                const partnerMeetings = realData.activities.filter(a => a.type === 'partner_visit');
                let meetItems = partnerMeetings.slice(0, 2).map(m => `
                    <div style="font-size:0.75rem;background:var(--bg);padding:8px 12px;border-radius:8px;border-left:3px solid var(--accent);margin-bottom:6px;">
                        <div style="font-weight:600;color:var(--fg);" class="truncate">${m.title}</div>
                        <span style="color:var(--muted);font-size:0.65rem;">${m.location || 'Online'}</span>
                    </div>
                `).join('');
                if (partnerMeetings.length === 0) {
                    meetItems = '<div style="font-size:0.75rem;color:var(--muted);text-align:center;padding:12px 0;">Không có lịch gặp đối tác hôm nay</div>';
                }

                meetingsHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-handshake"></i> Lịch gặp đối tác (Real)</div>
                            <span class="t-badge t-badge-info">${partnerMeetings.length} Lịch</span>
                        </div>
                        <div>${meetItems}</div>
                    </div>
                `;
            } else {
                meetingsHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-handshake"></i> Lịch gặp đối tác</div>
                            <span class="t-badge t-badge-accent">MOCK</span>
                        </div>
                        <div class="space-y-6">
                            <div style="font-size:0.75rem;background:var(--bg);padding:8px 12px;border-radius:8px;border-left:3px solid var(--accent);">
                                <div style="font-weight:600;color:var(--fg);">Gặp Giám đốc ABC Corp</div>
                                <span style="color:var(--muted);font-size:0.65rem;">14:00 - Room 204</span>
                            </div>
                            <div style="font-size:0.75rem;background:var(--bg);padding:8px 12px;border-radius:8px;border-left:3px solid var(--accent);">
                                <div style="font-weight:600;color:var(--fg);">Pitching dự án XYZ</div>
                                <span style="color:var(--muted);font-size:0.65rem;">16:30 - Zoom Meeting</span>
                            </div>
                        </div>
                    </div>
                `;
            }

            revenueHTML = `
                <div class="widget-card anim-fade-in">
                    <div class="widget-header">
                        <div class="widget-title"><i class="fa-solid fa-coins"></i> Sales Target</div>
                        <span class="t-badge t-badge-success">Q4/2026</span>
                    </div>
                    <div style="font-size:0.75rem;color:var(--muted);margin-bottom:4px;">Doanh thu phòng Kinh doanh</div>
                    <div style="font-family:'Space Grotesk',sans-serif;font-size:1.8rem;font-weight:700;color:var(--fg);margin-bottom:6px;">4.8 Tỷ / 6.0 Tỷ</div>
                    <div style="height:6px;background:var(--bg);border-radius:3px;overflow:hidden;margin-bottom:8px;">
                        <div style="width:80%;height:100%;background:var(--accent);border-radius:3px;"></div>
                    </div>
                    <div style="font-size:0.65rem;color:var(--muted);">Đã hoàn thành 80% chỉ tiêu KPI quý IV</div>
                </div>
            `;

            pipelineHTML = `
                <div class="widget-card anim-fade-in" style="grid-column: span 2;">
                    <div class="widget-header">
                        <div class="widget-title"><i class="fa-solid fa-funnel-dollar"></i> Deals Pipeline</div>
                        <span class="t-badge t-badge-info">Active CRM</span>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;font-size:0.75rem;">
                        <div style="background:var(--bg);padding:10px;border-radius:8px;">
                            <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                                <span style="font-weight:600;color:var(--fg);">ABC Corp — Hợp đồng 500tr</span>
                                <span style="color:var(--accent);">60%</span>
                            </div>
                            <span style="font-size:0.65rem;color:var(--muted);">Stage: Proposal</span>
                        </div>
                        <div style="background:var(--bg);padding:10px;border-radius:8px;">
                            <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                                <span style="font-weight:600;color:var(--fg);">Tập đoàn XYZ — SaaS ERP</span>
                                <span style="color:var(--success);">85%</span>
                            </div>
                            <span style="font-size:0.65rem;color:var(--muted);">Stage: Negotiation</span>
                        </div>
                    </div>
                </div>
            `;

            return revenueHTML + meetingsHTML + pipelineHTML;
        }

        function getFinanceWidgetsHTML() {
            let voucherHTML = '';
            let cashflowHTML = '';
            let payrollHTML = '';

            if (dataSourceMode === 'real') {
                const vouchers = realData.approvals.filter(a => a.title.toLowerCase().includes('chi') || a.title.toLowerCase().includes('voucher') || a.title.toLowerCase().includes('hoàn tiền'));
                let items = vouchers.slice(0, 2).map(v => `
                    <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem;background:var(--bg);padding:6px 10px;border-radius:6px;border-left:3px solid var(--accent);margin-bottom:6px;">
                        <span class="truncate" style="max-width:180px;">${v.title}</span>
                        <span class="t-badge ${v.status === 'approved' ? 't-badge-success' : 't-badge-warning'}">${v.status}</span>
                    </div>
                `).join('');
                if (vouchers.length === 0) {
                    items = '<div style="font-size:0.75rem;color:var(--muted);text-align:center;padding:12px 0;">Không có phiếu chi nào cần phê duyệt</div>';
                }

                voucherHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-file-invoice-dollar"></i> Phiếu chi chờ duyệt (Real)</div>
                            <span class="t-badge t-badge-info">${vouchers.length} Phiếu</span>
                        </div>
                        <div>${items}</div>
                    </div>
                `;
            } else {
                voucherHTML = `
                    <div class="widget-card anim-fade-in">
                        <div class="widget-header">
                            <div class="widget-title"><i class="fa-solid fa-file-invoice-dollar"></i> Phiếu chi chờ duyệt</div>
                            <span class="t-badge t-badge-accent">MOCK</span>
                        </div>
                        <div class="space-y-6">
                            <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem;background:var(--bg);padding:6px 10px;border-radius:6px;border-left:3px solid var(--accent);">
                                <span>Mua thiết bị văn phòng IT</span>
                                <span style="font-weight:600;color:var(--accent);">4.5M</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;align-items:center;font-size:0.75rem;background:var(--bg);padding:6px 10px;border-radius:6px;border-left:3px solid var(--warning);">
                                <span>Tiền Taxi tiếp đối tác Q3</span>
                                <span style="font-weight:600;color:var(--accent);">1.2M</span>
                            </div>
                        </div>
                    </div>
                `;
            }

            cashflowHTML = `
                <div class="widget-card anim-fade-in">
                    <div class="widget-header">
                        <div class="widget-title"><i class="fa-solid fa-receipt"></i> Cash Flow & Thu Chi</div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;font-size:0.75rem;margin-bottom:8px;">
                        <div style="background:var(--bg);padding:8px;border-radius:6px;">
                            <div style="color:var(--muted);font-size:0.6rem;">Tổng thu</div>
                            <div style="font-weight:600;color:var(--success);margin-top:2px;">12.5 Tỷ</div>
                        </div>
                        <div style="background:var(--bg);padding:8px;border-radius:6px;">
                            <div style="color:var(--muted);font-size:0.6rem;">Tổng chi</div>
                            <div style="font-weight:600;color:var(--danger);margin-top:2px;">7.2 Tỷ</div>
                        </div>
                    </div>
                    <div style="font-size:0.7rem;color:var(--muted);">Số dư quỹ hiện tại: <b style="color:var(--fg-secondary);">5.3 Tỷ VND</b></div>
                </div>
            `;

            payrollHTML = `
                <div class="widget-card anim-fade-in" style="grid-column: span 2;">
                    <div class="widget-header">
                        <div class="widget-title"><i class="fa-solid fa-money-bill-wave"></i> Bảng lương & Quỹ lương</div>
                        <span class="t-badge t-badge-info">Tháng 6</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:0.75rem;margin-bottom:12px;">
                        <div>
                            <span style="color:var(--muted);">Tổng chi lương tháng này:</span>
                            <div style="font-family:'Space Grotesk',sans-serif;font-size:1.5rem;font-weight:700;color:var(--fg);margin-top:2px;">1.85 Tỷ VND</div>
                        </div>
                        <div style="text-align:right;">
                            <span style="color:var(--muted);">Trạng thái thanh toán:</span>
                            <div style="color:var(--success);font-weight:600;margin-top:4px;"><i class="fa-solid fa-circle-check"></i> Đã chuyển khoản</div>
                        </div>
                    </div>
                </div>
            `;

            return voucherHTML + cashflowHTML + payrollHTML;
        }

        function getHrWidgetsHTML() {
            let recruitmentHTML = '';
            let attendanceHTML = '';
            let checklistHTML = '';

            const totalEmp = (realData.stats && realData.stats.total_employees) ? realData.stats.total_employees : 8;

            recruitmentHTML = `
                <div class="widget-card anim-fade-in">
                    <div class="widget-header">
                        <div class="widget-title"><i class="fa-solid fa-user-plus"></i> Tuyển dụng</div>
                        <span class="t-badge t-badge-success">Đang mở</span>
                    </div>
                    <div class="space-y-6" style="font-size:0.75rem;">
                        <div style="display:flex;justify-content:space-between;background:var(--bg);padding:6px 10px;border-radius:6px;">
                            <span>Senior IT Backend Developer</span>
                            <span style="color:var(--accent);font-weight:600;">14 CVs</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;background:var(--bg);padding:6px 10px;border-radius:6px;">
                            <span>Social Content Creator</span>
                            <span style="color:var(--accent);font-weight:600;">28 CVs</span>
                        </div>
                    </div>
                </div>
            `;

            attendanceHTML = `
                <div class="widget-card anim-fade-in">
                    <div class="widget-header">
                        <div class="widget-title"><i class="fa-solid fa-users"></i> Nhân sự & Điểm danh</div>
                        <span class="t-badge t-badge-info">LIVE</span>
                    </div>
                    <div style="font-size:0.75rem;color:var(--muted);margin-bottom:6px;">Tổng nhân viên quản lý: <b style="color:var(--fg);">${totalEmp} người</b></div>
                    <div style="display:flex;justify-content:between;align-items:center;background:var(--bg);padding:8px;border-radius:8px;">
                        <div>
                            <div style="color:var(--muted);font-size:0.6rem;">Tỷ lệ check-in hôm nay</div>
                            <div style="font-weight:600;color:var(--success);margin-top:2px;">100% (Mọi người đều đi làm)</div>
                        </div>
                    </div>
                </div>
            `;

            checklistHTML = `
                <div class="widget-card anim-fade-in" style="grid-column: span 2;">
                    <div class="widget-header">
                        <div class="widget-title"><i class="fa-solid fa-id-card"></i> HR Onboarding Checklist</div>
                    </div>
                    <div class="space-y-6" style="font-size:0.75rem;">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <i class="fa-solid fa-circle-check" style="color:var(--success);"></i>
                            <span style="text-decoration:line-through;color:var(--muted);">Chuẩn bị hợp đồng cho Dev mới (IT)</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <i class="fa-solid fa-circle-check" style="color:var(--success);"></i>
                            <span style="text-decoration:line-through;color:var(--muted);">Gửi thư mời phỏng vấn Content Creator (Marketing)</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <i class="fa-regular fa-circle" style="color:var(--muted);"></i>
                            <span>Lên danh sách review lương tháng 7 (CEO review)</span>
                        </div>
                    </div>
                </div>
            `;

            return recruitmentHTML + attendanceHTML + checklistHTML;
        }

        function getDefaultWidgetsHTML() {
            return `
                <div class="widget-card anim-fade-in" style="grid-column: span 2;">
                    <div class="widget-header">
                        <div class="widget-title"><i class="fa-solid fa-circle-info"></i> Thông tin chung</div>
                    </div>
                    <p style="font-size:0.8rem;color:var(--muted);">Vui lòng chọn các công cụ trong thanh Quick Access để quản lý công việc và xem báo cáo phòng ban của bạn.</p>
                </div>
            `;
        }

        function performTimesheetCheckIn() {
            localStorage.setItem('it_checked_in', 'true');
            const now = new Date();
            const timeStr = now.toLocaleTimeString('vi-VN', {hour: '2-digit', minute:'2-digit', second:'2-digit'});
            localStorage.setItem('it_checkin_time', timeStr);
            showToast('Chấm công thành công!', 'success');
            
            // Save context in AI Memory so it registers in DB
            fetch('/api/ai-memory', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${currentToken}`
                },
                body: JSON.stringify({
                    key: `attendance_checkin_${now.toISOString().substring(0, 10)}`,
                    value: `Checked-in at ${timeStr}`,
                    context_type: 'preference'
                })
            }).then(() => {
                loadAiMemory();
            }).catch(e => console.error(e));

            renderDashboardWidgets();
        }

        // Modified dashboard loaders
        function loadDashboardData() {
            loadStats();
            loadAiMemory();
            loadAiLogs();
            loadNotifications();
            renderDashboardWidgets();
        }

        async function loadStats() {
            try {
                const response = await fetch('/api/stats', {
                    headers: { 'Authorization': `Bearer ${currentToken}` }
                });
                if (!response.ok) return;
                const data = await response.json();

                // Update the bell badge
                const badge = document.getElementById('bellBadge');
                if (badge) {
                    if (data.pending_approvals > 0) {
                        badge.innerText = data.pending_approvals;
                        badge.style.display = 'flex';
                    } else {
                        badge.style.display = 'none';
                    }
                }

                // Cache assignable users locally
                assignableUsers = data.assignable_users || [];

                // Populate assignee select inside task modal
                const select = document.getElementById('new-task-assignee');
                if (select) {
                    select.innerHTML = '<option value="">-- Chọn nhân viên --</option>';
                    assignableUsers.forEach(user => {
                        const deptName = user.department ? `(${user.department.name})` : '';
                        select.innerHTML += `<option value="${user.id}">${user.name} - ${user.role} ${deptName}</option>`;
                    });
                }
            } catch (err) {
                console.error(err);
            }
        }

        async function loadStatsOnly() {
            try {
                const response = await fetch('/api/stats', {
                    headers: { 'Authorization': `Bearer ${currentToken}` }
                });
                if (!response.ok) return;
                const data = await response.json();
                
                // Update the bell badge
                const badge = document.getElementById('bellBadge');
                if (badge) {
                    if (data.pending_approvals > 0) {
                        badge.innerText = data.pending_approvals;
                        badge.style.display = 'flex';
                    } else {
                        badge.style.display = 'none';
                    }
                }
                
                assignableUsers = data.assignable_users || [];
            } catch (e) {}
        }

        let lastNotificationIds = new Set();
        async function loadNotifications() {
            try {
                const response = await fetch('/api/notifications', {
                    headers: { 'Authorization': `Bearer ${currentToken}` }
                });
                if (!response.ok) return;
                const notifications = await response.json();

                notifications.forEach(notif => {
                    if (lastNotificationIds.size > 0 && !lastNotificationIds.has(notif.id)) {
                        // Show toast for new notification!
                        showToast(notif.text, 'info');
                    }
                });

                lastNotificationIds = new Set(notifications.map(n => n.id));
            } catch (err) {
                console.error(err);
            }
        }

        // ======================= PROFILE DROPDOWN =======================
        function toggleProfileDropdown(e) {
            e.stopPropagation();
            const dropdown = document.getElementById('profileDropdown');
            dropdown.classList.toggle('open');
        }
        function closeProfileDropdown() {
            const dropdown = document.getElementById('profileDropdown');
            if (dropdown) dropdown.classList.remove('open');
        }
        window.addEventListener('click', () => {
            closeProfileDropdown();
        });

        // ======================= SPOTLIGHT AI PROCESS =======================
        const spotlightInput = document.getElementById('spotlightInput');
        const spotlightBox = document.getElementById('spotlightBox');
        const aiPanel = document.getElementById('aiPanel');
        const genHeader = document.getElementById('genHeader');
        const genPlan = document.getElementById('genPlan');
        const genActions = document.getElementById('genActions');
        const pentagonIcon = document.getElementById('pentagonIcon');

        if (spotlightInput) {
            spotlightInput.addEventListener('focus', () => spotlightBox.classList.add('focused'));
            spotlightInput.addEventListener('blur', () => {
                if (!spotlightInput.value) spotlightBox.classList.remove('focused');
            });

            spotlightInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' && spotlightInput.value.trim()) {
                    processAIRequest(spotlightInput.value.trim());
                }
                if (e.key === 'Escape') resetSpotlight();
            });
        }

        let generatedPlans = [];

        function processAIRequest(query) {
            spotlightBox.classList.add('processing');
            pentagonIcon.classList.add('rotating');
            genPlan.innerHTML = '';
            genActions.style.display = 'none';
            genHeader.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i><span>Đang phân tích và tạo kế hoạch</span><div class="typing-dots"><span></span><span></span><span></span></div>';

            setTimeout(() => {
                genHeader.innerHTML = '<i class="fa-solid fa-check-circle" style="color:var(--success);"></i><span>Đã tạo kế hoạch phân công</span>';
                
                let techAssignee = assignableUsers.find(u => u.role === 'employee' && u.department && u.department.name.toLowerCase().includes('it')) || 
                                   assignableUsers.find(u => u.department && u.department.name.toLowerCase().includes('it')) || 
                                   assignableUsers[0];
                let mktAssignee = assignableUsers.find(u => u.role === 'employee' && u.department && u.department.name.toLowerCase().includes('marketing')) || 
                                  assignableUsers.find(u => u.department && u.department.name.toLowerCase().includes('marketing')) || 
                                  assignableUsers[0];
                let generalAssignee = assignableUsers.find(u => u.role === 'manager') || assignableUsers[0];

                generatedPlans = [
                    { dept: 'kt', deptName: 'Kỹ thuật', text: 'Thiết kế database schema cho module CRM mới', assignee: techAssignee ? techAssignee.name : 'Nhân viên IT', assigneeId: techAssignee ? techAssignee.id : null },
                    { dept: 'mk', deptName: 'Marketing', text: 'Soạn thảo kế hoạch Content Marketing', assignee: mktAssignee ? mktAssignee.name : 'Nhân viên Marketing', assigneeId: mktAssignee ? mktAssignee.id : null },
                    { dept: 'kd', deptName: 'Kinh doanh', text: 'Thu thập yêu cầu nghiệp vụ từ khách hàng VIP', assignee: generalAssignee ? generalAssignee.name : 'Manager', assigneeId: generalAssignee ? generalAssignee.id : null }
                ];

                generatedPlans.forEach((plan, index) => {
                    setTimeout(() => {
                        const planEl = document.createElement('div');
                        planEl.className = 'plan-item';
                        planEl.innerHTML = `
                            <span class="plan-dept dept-${plan.dept}">${plan.deptName}</span>
                            <div style="flex:1;">
                                <div class="plan-text">${plan.text}</div>
                                <div class="plan-assignee"><i class="fa-solid fa-user-tie" style="margin-right:4px;font-size:0.625rem;"></i> ${plan.assignee}</div>
                            </div>
                            <i class="fa-solid fa-microchip" style="color:var(--muted);font-size:0.75rem;" title="Sẽ thực thi qua MCP Tool"></i>
                        `;
                        genPlan.appendChild(planEl);
                        if (index === generatedPlans.length - 1) genActions.style.display = 'flex';
                    }, index * 300);
                });
            }, 1500);
        }

        async function confirmDispatch() {
            showToast('Đang phân phối nhiệm vụ đến các phòng ban...', 'info');
            
            for (const plan of generatedPlans) {
                try {
                    await fetch('/api/tasks', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Authorization': `Bearer ${currentToken}`
                        },
                        body: JSON.stringify({
                            title: plan.text,
                            description: `Nhiệm vụ AI phân công tự động cho bộ phận ${plan.deptName}`,
                            assignee_id: plan.assigneeId,
                            priority: 'medium'
                        })
                    });
                } catch (e) {
                    console.error(e);
                }
            }
            
            showToast(`Đã phân phối ${generatedPlans.length} nhiệm vụ thành công!`, 'success');
            resetSpotlight();
            loadDashboardData();
            
            if (currentOpenPanel === 'tasks') {
                openPanel('tasks');
            } else if (currentOpenPanel === 'progress') {
                openPanel('progress');
            }
        }

        function cancelGeneration() {
            showToast('Đã huỷ bỏ kế hoạch', 'info');
            resetSpotlight();
        }

        function resetSpotlight() {
            spotlightInput.value = '';
            spotlightBox.classList.remove('processing');
            pentagonIcon.classList.remove('rotating');
            aiPanel.scrollTop = 0;
            spotlightBox.classList.remove('focused');
        }

        // ======================= DETAIL PANEL LOGIC =======================
        let currentOpenPanel = null;
        let assignableUsers = [];
        let allTasks = [];
        let allApprovals = [];
        let allActivities = [];

        let activeTab = null;

        function closeActiveTab() {
            activeTab = null;
            currentOpenPanel = null;
            const buttons = document.querySelectorAll('.qa-btn');
            buttons.forEach(btn => btn.classList.remove('active-tab'));
            renderDashboardWidgets();
        }

        function closePanel() {
            closeActiveTab();
        }

        async function openPanel(type) {
            activeTab = type;
            currentOpenPanel = type;
            
            // Highlight active button
            const buttons = document.querySelectorAll('.qa-btn');
            buttons.forEach(btn => {
                if (btn.getAttribute('onclick') && btn.getAttribute('onclick').includes(`'${type}'`)) {
                    btn.classList.add('active-tab');
                } else {
                    btn.classList.remove('active-tab');
                }
            });

            const grid = document.getElementById('widget-grid');
            if (!grid) return;

            // Make sure grid is visible immediately
            grid.style.opacity = '1';
            grid.style.transform = 'translateY(0)';
            grid.style.animation = 'none';

            grid.innerHTML = `
                <div class="widget-card anim-fade-in" style="grid-column: span 2; width: 100%;">
                    <div class="widget-header">
                        <div class="widget-title" id="dashboard-active-title">
                            <i class="fa-solid fa-circle-notch fa-spin"></i> Đang tải...
                        </div>
                    </div>
                    <div id="dashboard-active-body" class="space-y-16" style="margin-top: 10px;">
                        <div style="display:flex; justify-content:center; align-items:center; height:150px; color:var(--muted);">
                            <i class="fa-solid fa-circle-notch fa-spin" style="font-size:1.5rem;"></i>
                        </div>
                    </div>
                </div>
            `;
            
            const title = document.getElementById('dashboard-active-title');
            const body = document.getElementById('dashboard-active-body');

            try {
                if (type === 'pending') {
                    title.textContent = "Yêu cầu chờ phê duyệt";
                    const response = await fetch('/api/approvals', {
                        headers: { 'Authorization': `Bearer ${currentToken}` }
                    });
                    if (!response.ok) throw new Error();
                    allApprovals = await response.json();
                    const pendingApprovals = allApprovals.filter(a => a.status === 'pending');
                    
                    if (pendingApprovals.length === 0) {
                        body.innerHTML = `
                            <div style="padding:24px;text-align:center;color:var(--muted);font-size:0.8125rem;">
                                <i class="fa-solid fa-check-circle" style="font-size:1.5rem;display:block;margin-bottom:8px;color:var(--success);"></i>
                                Tất cả đã được xử lý
                            </div>
                        `;
                        return;
                    }
                    
                    let html = '<div id="pendingListContainer">';
                    pendingApprovals.forEach(app => {
                        html += `
                            <div class="panel-pending-item" data-id="${app.id}">
                                <div class="panel-pending-icon" style="background:var(--accent-soft);color:var(--accent);">
                                    <i class="fa-solid fa-stamp"></i>
                                </div>
                                <div style="flex:1; min-width:0; margin-right:8px;">
                                    <div style="font-size:0.8125rem;color:var(--fg); font-weight:600;" class="truncate">${app.title}</div>
                                    <div style="font-size:0.6875rem;color:var(--muted);margin-top:2px;">Gửi từ: ${app.requester.name}</div>
                                </div>
                                <div style="display:flex;gap:4px;">
                                    <button class="mini-btn mini-btn-reject" onclick="handlePendingApprovalAction(${app.id}, 'rejected')">Huỷ</button>
                                    <button class="mini-btn mini-btn-approve" onclick="handlePendingApprovalAction(${app.id}, 'approved')">Duyệt</button>
                                </div>
                            </div>
                        `;
                    });
                    html += '</div>';
                    body.innerHTML = html;
                }
                
                else if (type === 'profit') {
                    title.textContent = "Báo cáo lợi nhuận";
                    body.innerHTML = `
                        <div class="panel-card">
                            <div style="font-size:0.7rem;color:var(--muted);margin-bottom:4px;">Tổng lợi nhuận Q4/2026</div>
                            <div style="font-family:'Space Grotesk',sans-serif;font-size:2rem;font-weight:700;color:var(--fg);">12.5 Tỷ VND</div>
                            <div style="font-size:0.75rem;color:var(--success);margin-top:4px;">▲ 15% so với Q3 (10.8 Tỷ)</div>
                        </div>
                        <div style="display:flex;align-items:flex-end;gap:12px;height:100px;margin-top:20px;">
                            <div style="flex:1;text-align:center;">
                                <div style="height:60%;background:var(--border);border-radius:4px 4px 0 0;margin-bottom:8px;"></div>
                                <span style="font-size:0.7rem;color:var(--muted);">Q1: 8.2T</span>
                            </div>
                            <div style="flex:1;text-align:center;">
                                <div style="height:75%;background:var(--border);border-radius:4px 4px 0 0;margin-bottom:8px;"></div>
                                <span style="font-size:0.7rem;color:var(--muted);">Q2: 10.1T</span>
                            </div>
                            <div style="flex:1;text-align:center;">
                                <div style="height:85%;background:var(--border);border-radius:4px 4px 0 0;margin-bottom:8px;"></div>
                                <span style="font-size:0.7rem;color:var(--muted);">Q3: 11.5T</span>
                            </div>
                            <div style="flex:1;text-align:center;">
                                <div style="height:100%;background:var(--accent);border-radius:4px 4px 0 0;margin-bottom:8px;"></div>
                                <span style="font-size:0.7rem;color:var(--accent);font-weight:600;">Q4: 12.5T</span>
                            </div>
                        </div>
                    `;
                }
                
                else if (type === 'progress') {
                    title.textContent = "Tiến độ phòng ban";
                    
                    const response = await fetch('/api/tasks', {
                        headers: { 'Authorization': `Bearer ${currentToken}` }
                    });
                    if (!response.ok) throw new Error();
                    allTasks = await response.json();
                    
                    let deptsData = {
                        'Kỹ thuật': { color: 'var(--accent)', tasks: [] },
                        'Marketing': { color: 'var(--success)', tasks: [] }
                    };
                    
                    allTasks.forEach(task => {
                        let deptName = 'Kỹ thuật';
                        if (task.assignee && task.assignee.department) {
                            const dName = task.assignee.department.name.toLowerCase();
                            if (dName.includes('it') || dName.includes('kỹ thuật')) deptName = 'Kỹ thuật';
                            else if (dName.includes('marketing')) deptName = 'Marketing';
                            else deptName = task.assignee.department.name;
                        } else {
                            const name = task.assignee ? task.assignee.name.toLowerCase() : '';
                            if (name.includes('mkt') || name.includes('marketing')) deptName = 'Marketing';
                            else if (name.includes('it') || name.includes('kỹ thuật')) deptName = 'Kỹ thuật';
                        }
                        
                        if (!deptsData[deptName]) {
                            deptsData[deptName] = { color: 'var(--info)', tasks: [] };
                        }
                        deptsData[deptName].tasks.push(task);
                    });

                    let deptsList = Object.keys(deptsData);
                    let html = '';
                    
                    deptsList.forEach(name => {
                        let dept = deptsData[name];
                        let total = dept.tasks.length;
                        let completed = dept.tasks.filter(t => t.status === 'completed').length;
                        let pct = total > 0 ? Math.round((completed / total) * 100) : 0;
                        
                        let completedList = dept.tasks.filter(t => t.status === 'completed');
                        let uncompletedList = dept.tasks.filter(t => t.status !== 'completed');
                        
                        html += `
                            <div class="dept-item" onclick="toggleDeptTasks(this)">
                                <div class="dept-header">
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <span style="width:8px;height:8px;border-radius:50%;background:${dept.color};"></span>
                                        <span style="font-size:0.8125rem;color:${dept.color};font-weight:500;">${name}</span>
                                    </div>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <span style="font-size:0.8125rem;font-weight:600;">${pct}%</span>
                                        <i class="fa-solid fa-chevron-down chevron-icon"></i>
                                    </div>
                                </div>
                                <div style="height:6px;background:var(--bg-elevated);border-radius:3px;overflow:hidden;">
                                    <div style="width:${pct}%;height:100%;background:${dept.color};border-radius:3px;transition:width 0.5s;"></div>
                                </div>
                                <div class="dept-tasks">
                                    <div style="margin-bottom:12px;">
                                        <div style="font-size:0.7rem;color:var(--success);font-weight:600;margin-bottom:8px;">ĐÃ XONG (${completedList.length})</div>
                                        ${completedList.map(t => `<div class="task-row-minimal"><i class="fa-solid fa-check-circle" style="color:var(--success);"></i> ${t.title}</div>`).join('') || '<div style="font-size:0.7rem;color:var(--muted);">Chưa có</div>'}
                                    </div>
                                    <div>
                                        <div style="font-size:0.7rem;color:var(--danger);font-weight:600;margin-bottom:8px;">CHƯA XONG (${uncompletedList.length})</div>
                                        ${uncompletedList.map(t => `<div class="task-row-minimal"><i class="fa-solid fa-circle-notch" style="color:var(--danger);"></i> ${t.title} (${t.status === 'overdue' ? 'Trễ hạn' : 'Đang làm'})</div>`).join('') || '<div style="font-size:0.7rem;color:var(--muted);">Chưa có</div>'}
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                    
                    body.innerHTML = html;
                }
                
                else if (type === 'meetings') {
                    title.textContent = "Lịch họp hôm nay";
                    
                    const response = await fetch('/api/activities', {
                        headers: { 'Authorization': `Bearer ${currentToken}` }
                    });
                    if (!response.ok) throw new Error();
                    allActivities = await response.json();
                    
                    const meetings = allActivities.filter(a => a.type === 'meeting');
                    let html = `
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                            <span style="font-size:0.8125rem;color:var(--muted);">Lịch họp được thiết lập</span>
                            <button class="mini-btn mini-btn-approve" style="background:var(--accent);color:var(--bg);" onclick="openAddActivityModal()"><i class="fa-solid fa-plus" style="margin-right:4px;"></i>Tạo lịch</button>
                        </div>
                    `;
                    
                    if (meetings.length === 0) {
                        html += '<p style="font-size:12px; color:var(--muted); text-align:center; padding:20px 0;">Không có cuộc họp nào hôm nay.</p>';
                    } else {
                        meetings.forEach(meet => {
                            const timeStr = new Date(meet.start_time).toLocaleTimeString('vi-VN', {hour: '2-digit', minute:'2-digit'}) + ' - ' + new Date(meet.end_time).toLocaleTimeString('vi-VN', {hour: '2-digit', minute:'2-digit'});
                            html += `
                                <div class="panel-card" style="border-left:3px solid var(--accent); position:relative;">
                                    <div style="font-size:0.7rem;color:var(--accent);font-weight:600;">${timeStr}</div>
                                    <div style="font-size:0.9rem;color:var(--fg);font-weight:500;margin-top:4px;">${meet.title}</div>
                                    <div style="font-size:0.75rem;color:var(--muted);margin-top:4px;">${meet.location || 'Online'}</div>
                                    <button onclick="deleteActivity(${meet.id})" style="position:absolute; right:12px; top:12px; background:none; border:none; color:var(--danger); cursor:pointer; font-size:16px;">&times;</button>
                                </div>
                            `;
                        });
                    }
                    body.innerHTML = html;
                }
                
                else if (type === 'partners') {
                    title.textContent = "Hoạt động đối tác";
                    
                    const response = await fetch('/api/activities', {
                        headers: { 'Authorization': `Bearer ${currentToken}` }
                    });
                    if (!response.ok) throw new Error();
                    allActivities = await response.json();
                    
                    const partners = allActivities.filter(a => a.type === 'partner_visit');
                    let html = `
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                            <span style="font-size:0.8125rem;color:var(--muted);">Gặp gỡ & Ký kết</span>
                            <button class="mini-btn mini-btn-approve" style="background:var(--accent);color:var(--bg);" onclick="openAddActivityModal()"><i class="fa-solid fa-plus" style="margin-right:4px;"></i>Thêm lịch</button>
                        </div>
                    `;
                    
                    if (partners.length === 0) {
                        html += '<p style="font-size:12px; color:var(--muted); text-align:center; padding:20px 0;">Không có hoạt động đối tác nào.</p>';
                    } else {
                        partners.forEach(p => {
                            const dateStr = new Date(p.start_time).toLocaleString('vi-VN', { dateStyle: 'short', timeStyle: 'short' });
                            html += `
                                <div class="panel-card" style="display:flex;align-items:center;gap:12px; position:relative;">
                                    <span style="width:10px;height:10px;border-radius:50%;background:var(--success);flex-shrink:0;"></span>
                                    <div style="flex:1; min-width:0; margin-right:20px;">
                                        <div style="font-size:0.8125rem;color:var(--fg);font-weight:500;" class="truncate">${p.title}</div>
                                        <div style="font-size:0.6875rem;color:var(--muted);margin-top:2px;">Thời gian: ${dateStr} · ${p.location || 'Online'}</div>
                                    </div>
                                    <button onclick="deleteActivity(${p.id})" style="position:absolute; right:12px; top:12px; background:none; border:none; color:var(--danger); cursor:pointer; font-size:14px;">&times;</button>
                                </div>
                            `;
                        });
                    }
                    body.innerHTML = html;
                }
                
                else if (type === 'tasks') {
                    title.textContent = "Quản lý Task";
                    
                    const response = await fetch('/api/tasks', {
                        headers: { 'Authorization': `Bearer ${currentToken}` }
                    });
                    if (!response.ok) throw new Error();
                    allTasks = await response.json();
                    
                    let html = `
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                            <span style="font-size:0.8125rem;font-weight:600;color:var(--fg);">Task được giao</span>
                            <button class="mini-btn mini-btn-approve" style="background:var(--accent);color:var(--bg);" onclick="openAddTaskModal()"><i class="fa-solid fa-plus" style="margin-right:4px;"></i>Tạo Task</button>
                        </div>
                    `;
                    
                    if (allTasks.length === 0) {
                        html += '<p style="font-size:12px; color:var(--muted); text-align:center; padding:20px 0;">Không có công việc nào.</p>';
                    } else {
                        allTasks.forEach(task => {
                            let statusClass = 'processing';
                            let statusText = 'Đang làm';
                            if (task.status === 'completed') {
                                statusClass = 'done';
                                statusText = 'Hoàn thành';
                            } else if (task.status === 'overdue') {
                                statusClass = 'late';
                                statusText = 'Trễ hạn';
                            } else if (task.status === 'pending') {
                                statusClass = 'processing';
                                statusText = 'Chờ xử lý';
                            }
                            
                            const assigneeName = task.assignee ? task.assignee.name : 'Chưa gán';
                            const dateVal = task.due_date ? task.due_date.substring(0, 10) : '';
                            
                            let actionButton = '';
                            if (task.status !== 'completed') {
                                if (task.status === 'pending') {
                                    actionButton = `<button class="mini-btn mini-btn-approve" onclick="handleTaskStatusAction(${task.id}, 'in_progress')" style="background:var(--info); color:#fff;">Nhận</button>`;
                                } else {
                                    actionButton = `<button class="mini-btn mini-btn-approve" onclick="handleTaskStatusAction(${task.id}, 'completed')">Xong</button>`;
                                }
                            }
                            
                            html += `
                                <div class="panel-task-item">
                                    <div style="display:flex;justify-content:space-between;align-items:center; gap:8px;">
                                        <span style="font-size:0.8125rem;color:var(--fg); font-weight:600;" class="truncate">${task.title}</span>
                                        <div style="display:flex; align-items:center; gap:6px; flex-shrink:0;">
                                            <span class="task-status ${statusClass}">${statusText}</span>
                                            ${actionButton}
                                        </div>
                                    </div>
                                    <div style="display:flex;align-items:center;gap:8px;color:var(--fg-secondary);">
                                        <i class="fa-solid fa-user-tie" style="font-size:0.625rem;"></i>
                                        <span style="font-size:0.6875rem;">Phân công: ${assigneeName}</span>
                                    </div>
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <i class="fa-solid fa-calendar-day" style="font-size:0.625rem;color:${task.status === 'overdue' ? 'var(--danger)' : 'var(--accent)'};"></i>
                                        <input type="date" class="task-date-input" value="${dateVal}" onchange="showToast('Đã cập nhật deadline (visual)', 'success')" />
                                    </div>
                                </div>
                            `;
                        });
                    }
                    body.innerHTML = html;
                }
                
                else if (type === 'hr') {
                    title.textContent = "Quản lý Nhân sự & Role";
                    
                    let html = `
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                            <span style="font-size:0.8125rem;font-weight:600;color:var(--fg);">Phân quyền Quản lý</span>
                        </div>
                    `;
                    
                    if (assignableUsers.length === 0) {
                        html += '<p style="font-size:12px; color:var(--muted); text-align:center; padding:20px 0;">Không có nhân sự nào.</p>';
                    } else {
                        assignableUsers.forEach(u => {
                            const deptName = u.department ? u.department.name : 'Toàn công ty';
                            const avatarLetter = u.name.charAt(0);
                            
                            html += `
                                <div class="panel-pending-item" style="align-items:center;">
                                    <div class="profile-avatar" style="width:32px;height:32px;font-size:0.8rem;flex-shrink:0;">${avatarLetter}</div>
                                    <div style="flex:1;display:flex;flex-direction:column;gap:2px; min-width:0; margin-right:8px;">
                                        <span style="font-size:0.8125rem;color:var(--fg); font-weight:600;" class="truncate">${u.name}</span>
                                        <span style="font-size:0.65rem; color:var(--muted);">${u.email} · ${deptName}</span>
                                        <select class="role-select" onchange="showToast('Đã phân quyền cho ' + '${u.name}', 'success')">
                                            <option ${u.role === 'boss' ? 'selected' : ''}>Sếp (Boss)</option>
                                            <option ${u.role === 'manager' ? 'selected' : ''}>Quản lý (Manager)</option>
                                            <option ${u.role === 'employee' ? 'selected' : ''}>Nhân viên (Employee)</option>
                                        </select>
                                    </div>
                                    <i class="fa-solid fa-microchip" style="color:var(--muted);font-size:0.75rem;" title="Phân quyền tự động"></i>
                                </div>
                            `;
                        });
                    }
                    body.innerHTML = html;
                }
                
                else if (type === 'aimemory') {
                    title.textContent = "Bộ nhớ AI (Memory)";
                    
                    const response = await fetch('/api/ai-memory', {
                        headers: { 'Authorization': `Bearer ${currentToken}` }
                    });
                    if (!response.ok) throw new Error();
                    const memories = await response.json();
                    
                    let html = `
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                            <span style="font-size:0.8125rem;color:var(--muted);">Ngữ cảnh AI Agent đọc</span>
                            <button class="mini-btn mini-btn-approve" style="background:var(--accent);color:var(--bg);" onclick="openAddMemoryModal()"><i class="fa-solid fa-plus" style="margin-right:4px;"></i>Thêm</button>
                        </div>
                    `;
                    
                    if (memories.length === 0) {
                        html += '<p style="font-size:12px; color:var(--muted); text-align:center; padding:20px 0;">Chưa ghi nhận dữ liệu AI.</p>';
                    } else {
                        memories.forEach(mem => {
                            html += `
                                <div class="t-card" style="padding:10px 14px; margin-bottom:10px;">
                                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
                                        <code style="font-size:12px; font-weight:700; color:var(--accent); font-family:monospace;">${mem.key}</code>
                                        <button onclick="clearAiMemoryFromPanel(${mem.id})" style="background:none; border:none; color:var(--danger); cursor:pointer; font-size:16px;">&times;</button>
                                    </div>
                                    <p style="font-size:11px; color:var(--fg-secondary); background:var(--bg); padding:6px 8px; border-radius:6px; font-family:monospace; word-break:break-all;">${mem.value}</p>
                                    <span style="font-size:10px; color:var(--muted); margin-top:4px; display:block;">Phân loại: ${mem.context_type}</span>
                                </div>
                            `;
                        });
                    }
                    body.innerHTML = html;
                }
                
                else if (type === 'ailogs') {
                    title.textContent = "Nhật ký AI (MCP logs)";
                    
                    const response = await fetch('/api/ai-logs', {
                        headers: { 'Authorization': `Bearer ${currentToken}` }
                    });
                    if (!response.ok) throw new Error();
                    const logs = await response.json();
                    
                    let html = `
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
                            <span style="font-size:0.8125rem;color:var(--muted);">Lịch sử thực thi tác vụ AI</span>
                            <button class="mini-btn mini-btn-approve" style="background:var(--accent);color:var(--bg);" onclick="triggerAiSimulation()">
                                <i id="ai-simulate-icon" class="fa-solid fa-robot" style="margin-right:4px;"></i>
                                <span id="ai-simulate-text">Mô phỏng AI Agent</span>
                            </button>
                        </div>
                    `;
                    
                    if (logs.length === 0) {
                        html += '<p style="font-size:12px; color:var(--muted); text-align:center; padding:20px 0;">Chưa có nhật ký hoạt động AI.</p>';
                    } else {
                        logs.forEach(log => {
                            const time = new Date(log.created_at).toLocaleTimeString('vi-VN');
                            html += `
                                <div class="log-entry" style="margin-bottom:8px;">
                                    <div style="display:flex; justify-content:space-between; color:var(--muted); font-size:10px; margin-bottom:4px;">
                                        <span>[AGENT_MCP] ${log.action}</span>
                                        <span>${time}</span>
                                    </div>
                                    <p style="color:var(--success); font-weight:600; font-size:12px;">${log.details.summary || 'Tác vụ thực hiện thành công'}</p>
                                </div>
                            `;
                        });
                    }
                    body.innerHTML = html;
                }

                // ======== DEPT-SPECIFIC PANELS ========

                else if (type === 'sprint') {
                    title.textContent = 'Sprint Board — IT';
                    body.innerHTML = `
                        <div style="margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;">
                            <span style="font-size:0.8rem;color:var(--muted);">Sprint hiện tại · Tuần 3/4</span>
                            <span class="t-badge t-badge-info">In Progress</span>
                        </div>
                        ${['Thiết kế API auth module','Viết unit test TaskController','Code review PR #42','Fix bug login redirect','Deploy staging v1.3'].map((t,i) => `
                        <div class="panel-task-item">
                            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                                <span style="font-size:0.8125rem;color:var(--fg);font-weight:500;">${t}</span>
                                <span class="task-status ${i < 2 ? 'done' : i === 2 ? 'processing' : 'processing'}">${i < 2 ? 'Done' : i === 2 ? 'Review' : 'Todo'}</span>
                            </div>
                            <div style="height:4px;background:var(--bg-elevated);border-radius:2px;overflow:hidden;margin-top:6px;">
                                <div style="width:${i < 2 ? 100 : i === 2 ? 70 : 20}%;height:100%;background:${i < 2 ? 'var(--success)' : 'var(--accent)'};border-radius:2px;transition:width 0.5s;"></div>
                            </div>
                        </div>`).join('')}
                        <div style="margin-top:20px;padding:12px;background:var(--bg-elevated);border-radius:10px;border:1px solid var(--border-subtle);">
                            <div style="font-size:0.7rem;color:var(--muted);margin-bottom:4px;">STORY POINTS</div>
                            <div style="display:flex;gap:16px;">
                                <div><span style="font-size:1.5rem;font-weight:700;color:var(--success);font-family:'Space Grotesk',sans-serif;">18</span><span style="font-size:0.7rem;color:var(--muted);margin-left:4px;">Done</span></div>
                                <div><span style="font-size:1.5rem;font-weight:700;color:var(--accent);font-family:'Space Grotesk',sans-serif;">9</span><span style="font-size:0.7rem;color:var(--muted);margin-left:4px;">Left</span></div>
                            </div>
                        </div>
                    `;
                }

                else if (type === 'bugtracker') {
                    title.textContent = 'Bug Tracker — IT';
                    const bugs = [
                        { title: 'Login không redirect đúng sau OAuth', sev: 'high', sev_label: 'Critical', status: 'open' },
                        { title: 'Task due_date bị lệch múi giờ', sev: 'medium', sev_label: 'Major', status: 'in_progress' },
                        { title: 'UI broken trên Safari mobile', sev: 'low', sev_label: 'Minor', status: 'open' },
                        { title: 'API /me trả về null department', sev: 'medium', sev_label: 'Major', status: 'fixed' },
                    ];
                    body.innerHTML = `
                        <div style="margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;">
                            <span style="font-size:0.8rem;color:var(--muted);">Bug đang theo dõi</span>
                            <button class="mini-btn mini-btn-approve" style="background:var(--danger);color:#fff;" onclick="showToast('Tính năng báo lỗi sẽ mở sớm', 'info')">
                                <i class="fa-solid fa-bug" style="margin-right:4px;"></i>Report Bug
                            </button>
                        </div>
                        ${bugs.map(b => `
                        <div class="panel-card" style="border-left:3px solid ${b.sev === 'high' ? 'var(--danger)' : b.sev === 'medium' ? 'var(--accent)' : 'var(--muted)'};position:relative;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                                <span style="font-size:0.8125rem;color:var(--fg);font-weight:500;">${b.title}</span>
                                <span class="t-badge ${b.status === 'fixed' ? 't-badge-success' : b.status === 'in_progress' ? 't-badge-info' : 't-badge-danger'}">${b.status === 'fixed' ? 'Fixed' : b.status === 'in_progress' ? 'In Progress' : 'Open'}</span>
                            </div>
                            <span class="t-badge ${b.sev === 'high' ? 't-badge-danger' : b.sev === 'medium' ? 't-badge-warning' : 't-badge-muted'}">${b.sev_label}</span>
                        </div>`).join('')}
                    `;
                }

                else if (type === 'timesheet') {
                    title.textContent = 'Timesheet — Chấm công';
                    const days = ['T2','T3','T4','T5','T6'];
                    const hours = [8.5, 9, 7.5, 8, 8];
                    body.innerHTML = `
                        <div style="margin-bottom:16px;">
                            <div style="font-size:0.7rem;color:var(--muted);margin-bottom:8px;">TUẦN NÀY</div>
                            <div style="display:flex;align-items:flex-end;gap:10px;height:80px;">
                                ${days.map((d,i) => `
                                <div style="flex:1;text-align:center;">
                                    <div style="height:${(hours[i]/10)*100}%;background:${hours[i] >= 8 ? 'var(--success)' : 'var(--accent)'};border-radius:4px 4px 0 0;min-height:4px;margin-bottom:6px;"></div>
                                    <div style="font-size:0.65rem;color:var(--muted);">${d}</div>
                                    <div style="font-size:0.7rem;color:var(--fg-secondary);font-weight:500;">${hours[i]}h</div>
                                </div>`).join('')}
                            </div>
                        </div>
                        <div class="panel-card">
                            <div style="display:flex;justify-content:space-between;">
                                <div><div style="font-size:0.7rem;color:var(--muted);">Tổng tuần này</div><div style="font-size:1.5rem;font-weight:700;color:var(--fg);font-family:'Space Grotesk',sans-serif;">41h</div></div>
                                <div><div style="font-size:0.7rem;color:var(--muted);">Trung bình/ngày</div><div style="font-size:1.5rem;font-weight:700;color:var(--accent);font-family:'Space Grotesk',sans-serif;">8.2h</div></div>
                            </div>
                        </div>
                        <button class="t-btn-primary w-full" style="margin-top:14px;padding:10px;" onclick="showToast('Đã ghi nhận check-in hôm nay!', 'success')">
                            <i class="fa-solid fa-clock" style="margin-right:8px;"></i>Check-in hôm nay
                        </button>
                    `;
                }

                else if (type === 'campaign') {
                    title.textContent = 'Campaigns — Marketing';
                    const campaigns = [
                        { name: 'Summer Sale 2026', status: 'active', reach: '12.4K', budget: '15tr' },
                        { name: 'Product Launch Q3', status: 'planning', reach: '—', budget: '30tr' },
                        { name: 'Brand Awareness', status: 'ended', reach: '45K', budget: '20tr' },
                    ];
                    body.innerHTML = `
                        <div style="margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;">
                            <span style="font-size:0.8rem;color:var(--muted);">Campaign đang chạy</span>
                            <button class="mini-btn mini-btn-approve" style="background:var(--accent);color:var(--bg);" onclick="showToast('Tạo campaign mới (coming soon)', 'info')">
                                <i class="fa-solid fa-plus" style="margin-right:4px;"></i>Tạo mới
                            </button>
                        </div>
                        ${campaigns.map(c => `
                        <div class="panel-card" style="border-left:3px solid ${c.status === 'active' ? 'var(--success)' : c.status === 'planning' ? 'var(--accent)' : 'var(--muted)'};">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                <span style="font-size:0.8125rem;color:var(--fg);font-weight:500;">${c.name}</span>
                                <span class="t-badge ${c.status === 'active' ? 't-badge-success' : c.status === 'planning' ? 't-badge-warning' : 't-badge-muted'}">${c.status === 'active' ? 'Live' : c.status === 'planning' ? 'Lên kế hoạch' : 'Kết thúc'}</span>
                            </div>
                            <div style="display:flex;gap:20px;font-size:0.7rem;color:var(--muted);">
                                <span>Reach: <b style="color:var(--fg-secondary);">${c.reach}</b></span>
                                <span>Budget: <b style="color:var(--accent);">${c.budget}</b></span>
                            </div>
                        </div>`).join('')}
                    `;
                }

                else if (type === 'content') {
                    title.textContent = 'Content Calendar';
                    const items = [
                        { date: 'T2 16/6', channel: 'Facebook', topic: 'Post ra mắt sản phẩm mới', done: true },
                        { date: 'T3 17/6', channel: 'Instagram', topic: 'Story: Behind the scenes', done: true },
                        { date: 'T4 18/6', channel: 'TikTok', topic: 'Video tutorial 60s', done: false },
                        { date: 'T5 19/6', channel: 'Email', topic: 'Newsletter tháng 6', done: false },
                        { date: 'T6 20/6', channel: 'Blog', topic: 'Case study khách hàng A', done: false },
                    ];
                    body.innerHTML = `
                        <div style="margin-bottom:16px;font-size:0.8rem;color:var(--muted);">Lịch đăng content tuần này</div>
                        ${items.map(item => `
                        <div class="panel-card" style="display:flex;align-items:center;gap:12px;opacity:${item.done ? 0.6 : 1};">
                            <div style="width:36px;height:36px;border-radius:8px;background:var(--bg-elevated);border:1px solid var(--border-subtle);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                ${item.done ? '<i class="fa-solid fa-check" style="color:var(--success);font-size:0.75rem;"></i>' : '<i class="fa-regular fa-clock" style="color:var(--accent);font-size:0.75rem;"></i>'}
                            </div>
                            <div style="flex:1;min-width:0;">
                                <div style="font-size:0.8125rem;color:var(--fg);font-weight:500;${item.done ? 'text-decoration:line-through;' : ''}">${item.topic}</div>
                                <div style="font-size:0.65rem;color:var(--muted);margin-top:2px;">${item.date} · ${item.channel}</div>
                            </div>
                        </div>`).join('')}
                    `;
                }

                else if (type === 'analytics') {
                    title.textContent = 'Analytics — Marketing';
                    body.innerHTML = `
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px;">
                            ${[
                                { label: 'Total Reach', val: '57.4K', sub: '▲ 23%', clr: 'var(--success)' },
                                { label: 'Engagement', val: '4.2%', sub: '▲ 0.8%', clr: 'var(--info)' },
                                { label: 'Leads', val: '142', sub: '▲ 18', clr: 'var(--accent)' },
                                { label: 'Conversion', val: '2.8%', sub: '▼ 0.2%', clr: 'var(--danger)' },
                            ].map(m => `
                            <div class="panel-card" style="padding:14px;">
                                <div style="font-size:0.65rem;color:var(--muted);margin-bottom:4px;">${m.label}</div>
                                <div style="font-size:1.4rem;font-weight:700;color:var(--fg);font-family:'Space Grotesk',sans-serif;">${m.val}</div>
                                <div style="font-size:0.7rem;color:${m.clr};margin-top:2px;">${m.sub} so với tháng trước</div>
                            </div>`).join('')}
                        </div>
                        <div style="height:6px;background:var(--bg-elevated);border-radius:3px;overflow:hidden;margin-bottom:8px;">
                            <div style="width:68%;height:100%;background:linear-gradient(90deg,var(--accent),var(--success));border-radius:3px;"></div>
                        </div>
                        <div style="font-size:0.7rem;color:var(--muted);">Monthly target: 68% achieved</div>
                    `;
                }

                else if (type === 'revenue') {
                    title.textContent = 'Doanh số — Kinh doanh';
                    body.innerHTML = `
                        <div class="panel-card" style="margin-bottom:16px;">
                            <div style="font-size:0.7rem;color:var(--muted);margin-bottom:4px;">Doanh số tháng 6/2026</div>
                            <div style="font-family:'Space Grotesk',sans-serif;font-size:2rem;font-weight:700;color:var(--fg);">4.8 Tỷ VND</div>
                            <div style="font-size:0.75rem;color:var(--success);margin-top:4px;">▲ 12% so với tháng 5 (4.2 Tỷ)</div>
                        </div>
                        <div style="display:flex;align-items:flex-end;gap:8px;height:80px;margin-bottom:16px;">
                            ${['T1:2.1','T2:2.8','T3:3.2','T4:4.0','T5:4.2','T6:4.8'].map((m,i) => {
                                const [label, val] = m.split(':');
                                const pct = (parseFloat(val)/5)*100;
                                return `<div style="flex:1;text-align:center;">
                                    <div style="height:${pct}%;background:${i===5?'var(--accent)':'var(--border)'};border-radius:4px 4px 0 0;margin-bottom:4px;"></div>
                                    <span style="font-size:0.6rem;color:var(--muted);">${label}</span>
                                </div>`;
                            }).join('')}
                        </div>
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;">
                            <div class="panel-card" style="padding:12px;"><div style="font-size:0.65rem;color:var(--muted);">Deals đã chốt</div><div style="font-size:1.2rem;font-weight:700;color:var(--success);font-family:'Space Grotesk',sans-serif;">23</div></div>
                            <div class="panel-card" style="padding:12px;"><div style="font-size:0.65rem;color:var(--muted);">Deal đang xử lý</div><div style="font-size:1.2rem;font-weight:700;color:var(--accent);font-family:'Space Grotesk',sans-serif;">8</div></div>
                        </div>
                    `;
                }

                else if (type === 'pipeline') {
                    title.textContent = 'CRM Pipeline';
                    const deals = [
                        { name: 'Công ty ABC — Hợp đồng 500tr', stage: 'Proposal', prob: 60 },
                        { name: 'Chuỗi XYZ — ERP System', stage: 'Negotiation', prob: 80 },
                        { name: 'Tập đoàn DEF — Module HR', stage: 'Lead', prob: 20 },
                        { name: 'Startup GHI — SaaS Plan', stage: 'Closed', prob: 100 },
                    ];
                    body.innerHTML = `
                        <div style="margin-bottom:16px;font-size:0.8rem;color:var(--muted);">Deal đang theo dõi</div>
                        ${deals.map(d => `
                        <div class="panel-card" style="margin-bottom:10px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
                                <span style="font-size:0.8125rem;color:var(--fg);font-weight:500;">${d.name}</span>
                                <span class="t-badge ${d.stage === 'Closed' ? 't-badge-success' : d.stage === 'Negotiation' ? 't-badge-warning' : d.stage === 'Lead' ? 't-badge-muted' : 't-badge-info'}">${d.stage}</span>
                            </div>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="flex:1;height:4px;background:var(--bg-elevated);border-radius:2px;overflow:hidden;">
                                    <div style="width:${d.prob}%;height:100%;background:${d.prob >= 80 ? 'var(--success)' : d.prob >= 50 ? 'var(--accent)' : 'var(--muted)'};border-radius:2px;"></div>
                                </div>
                                <span style="font-size:0.7rem;color:var(--muted);width:28px;">${d.prob}%</span>
                            </div>
                        </div>`).join('')}
                    `;
                }

                else if (type === 'finance') {
                    title.textContent = 'Báo cáo Tài chính';
                    body.innerHTML = `
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:16px;">
                            ${[
                                { label: 'Doanh thu', val: '12.5T', clr: 'var(--success)' },
                                { label: 'Chi phí', val: '7.2T', clr: 'var(--danger)' },
                                { label: 'Lợi nhuận gộp', val: '5.3T', clr: 'var(--accent)' },
                                { label: 'Cash Flow', val: '3.1T', clr: 'var(--info)' },
                            ].map(m => `
                            <div class="panel-card" style="padding:14px;">
                                <div style="font-size:0.65rem;color:var(--muted);margin-bottom:4px;">${m.label}</div>
                                <div style="font-size:1.3rem;font-weight:700;color:${m.clr};font-family:'Space Grotesk',sans-serif;">${m.val}</div>
                                <div style="font-size:0.65rem;color:var(--muted);margin-top:2px;">Q2/2026 VND</div>
                            </div>`).join('')}
                        </div>
                        <div class="panel-card">
                            <div style="font-size:0.7rem;color:var(--muted);margin-bottom:8px;">PHÂN BỔ CHI PHÍ</div>
                            ${[['Nhân sự', 45], ['Vận hành', 28], ['Marketing', 18], ['IT', 9]].map(([lbl, pct]) => `
                            <div style="margin-bottom:10px;">
                                <div style="display:flex;justify-content:space-between;font-size:0.75rem;margin-bottom:4px;">
                                    <span style="color:var(--fg-secondary);">${lbl}</span>
                                    <span style="color:var(--muted);">${pct}%</span>
                                </div>
                                <div style="height:4px;background:var(--bg);border-radius:2px;overflow:hidden;">
                                    <div style="width:${pct}%;height:100%;background:var(--accent);border-radius:2px;"></div>
                                </div>
                            </div>`).join('')}
                        </div>
                    `;
                }

                else if (type === 'voucher') {
                    title.textContent = 'Phiếu chi';
                    const vouchers = [
                        { desc: 'Mua thiết bị văn phòng', amount: '4.500.000', status: 'approved', date: '15/6' },
                        { desc: 'Chi phí đi lại công tác HCM', amount: '2.100.000', status: 'pending', date: '16/6' },
                        { desc: 'Thanh toán hosting server', amount: '6.800.000', status: 'approved', date: '10/6' },
                        { desc: 'Ăn uống họp nhóm', amount: '800.000', status: 'rejected', date: '14/6' },
                    ];
                    body.innerHTML = `
                        <div style="margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;">
                            <span style="font-size:0.8rem;color:var(--muted);">Phiếu chi gần đây</span>
                            <button class="mini-btn mini-btn-approve" style="background:var(--accent);color:var(--bg);" onclick="showToast('Tạo phiếu chi mới (coming soon)', 'info')">
                                <i class="fa-solid fa-plus" style="margin-right:4px;"></i>Tạo phiếu
                            </button>
                        </div>
                        ${vouchers.map(v => `
                        <div class="panel-card" style="border-left:3px solid ${v.status === 'approved' ? 'var(--success)' : v.status === 'pending' ? 'var(--accent)' : 'var(--danger)'};margin-bottom:8px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:4px;">
                                <span style="font-size:0.8125rem;color:var(--fg);font-weight:500;">${v.desc}</span>
                                <span class="t-badge ${v.status === 'approved' ? 't-badge-success' : v.status === 'pending' ? 't-badge-warning' : 't-badge-danger'}">${v.status === 'approved' ? 'Duyệt' : v.status === 'pending' ? 'Chờ' : 'Từ chối'}</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;font-size:0.7rem;color:var(--muted);">
                                <span>${v.date}/2026</span>
                                <span style="color:var(--accent);font-weight:600;">${v.amount} VND</span>
                            </div>
                        </div>`).join('')}
                    `;
                }

                else if (type === 'payroll') {
                    title.textContent = 'Bảng lương tháng 6';
                    body.innerHTML = `
                        <div class="panel-card" style="margin-bottom:16px;">
                            <div style="font-size:0.7rem;color:var(--muted);margin-bottom:4px;">Tổng chi lương tháng 6</div>
                            <div style="font-size:1.8rem;font-weight:700;color:var(--fg);font-family:'Space Grotesk',sans-serif;">1.85 Tỷ</div>
                            <div style="font-size:0.75rem;color:var(--accent);margin-top:4px;">▲ 2% so với tháng 5 (tăng lương kỳ giữa năm)</div>
                        </div>
                        ${[
                            { dept: 'IT', count: 8, total: '480tr' },
                            { dept: 'Marketing', count: 5, total: '275tr' },
                            { dept: 'Kinh doanh', count: 10, total: '620tr' },
                            { dept: 'Kế toán', count: 4, total: '220tr' },
                            { dept: 'Nhân sự', count: 4, total: '255tr' },
                        ].map(d => `
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;background:var(--card);border-radius:8px;margin-bottom:6px;border:1px solid var(--border-subtle);">
                            <div>
                                <div style="font-size:0.8125rem;color:var(--fg);font-weight:500;">Phòng ${d.dept}</div>
                                <div style="font-size:0.65rem;color:var(--muted);">${d.count} nhân viên</div>
                            </div>
                            <div style="font-size:0.9rem;font-weight:700;color:var(--accent);font-family:'Space Grotesk',sans-serif;">${d.total}</div>
                        </div>`).join('')}
                    `;
                }

                else if (type === 'recruit') {
                    title.textContent = 'Tuyển dụng — HR';
                    const jobs = [
                        { title: 'Senior Backend Developer', dept: 'IT', apps: 14, status: 'open' },
                        { title: 'Content Marketing Specialist', dept: 'Marketing', apps: 28, status: 'interviewing' },
                        { title: 'Sales Executive', dept: 'Kinh doanh', apps: 8, status: 'open' },
                        { title: 'Kế toán tổng hợp', dept: 'Kế toán', apps: 6, status: 'closed' },
                    ];
                    body.innerHTML = `
                        <div style="margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;">
                            <span style="font-size:0.8rem;color:var(--muted);">Vị trí đang tuyển</span>
                            <button class="mini-btn mini-btn-approve" style="background:var(--accent);color:var(--bg);" onclick="showToast('Đăng tin tuyển dụng (coming soon)', 'info')">
                                <i class="fa-solid fa-plus" style="margin-right:4px;"></i>Đăng tin
                            </button>
                        </div>
                        ${jobs.map(j => `
                        <div class="panel-card" style="border-left:3px solid ${j.status === 'open' ? 'var(--success)' : j.status === 'interviewing' ? 'var(--accent)' : 'var(--muted)'};margin-bottom:8px;">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                                <span style="font-size:0.8125rem;color:var(--fg);font-weight:500;">${j.title}</span>
                                <span class="t-badge ${j.status === 'open' ? 't-badge-success' : j.status === 'interviewing' ? 't-badge-warning' : 't-badge-muted'}">${j.status === 'open' ? 'Đang mở' : j.status === 'interviewing' ? 'Phỏng vấn' : 'Đóng'}</span>
                            </div>
                            <div style="display:flex;justify-content:space-between;font-size:0.7rem;color:var(--muted);">
                                <span>Phòng: ${j.dept}</span>
                                <span><i class="fa-solid fa-users" style="margin-right:4px;"></i>${j.apps} ứng viên</span>
                            </div>
                        </div>`).join('')}
                    `;
                }

            } catch (e) {
                body.innerHTML = `
                    <div style="padding:24px;text-align:center;color:var(--danger);font-size:0.8125rem;">
                        <i class="fa-solid fa-exclamation-circle" style="font-size:1.5rem;display:block;margin-bottom:8px;"></i>
                        Không thể tải dữ liệu
                    </div>
                `;
            }
        }

        async function handlePendingApprovalAction(id, action) {
            try {
                const response = await fetch(`/api/approvals/${id}/action`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${currentToken}`
                    },
                    body: JSON.stringify({ status: action })
                });

                if (response.ok) {
                    showToast(action === 'approved' ? 'Đã phê duyệt yêu cầu!' : 'Đã từ chối yêu cầu!', action === 'approved' ? 'success' : 'warning');
                    
                    const item = document.querySelector(`.panel-pending-item[data-id="${id}"]`);
                    if (item) {
                        item.style.transition = 'all 0.3s';
                        item.style.opacity = '0';
                        item.style.transform = action === 'approved' ? 'translateX(20px)' : 'translateX(-20px)';
                        setTimeout(() => {
                            item.remove();
                            openPanel('pending');
                        }, 300);
                    } else {
                        openPanel('pending');
                    }
                    loadDashboardData();
                }
            } catch (e) {
                console.error(e);
            }
        }

        async function handleTaskStatusAction(id, status) {
            try {
                const response = await fetch(`/api/tasks/${id}/status`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${currentToken}`
                    },
                    body: JSON.stringify({ status })
                });

                const data = await response.json();
                if (response.ok) {
                    if (data.message) {
                        showToast(data.message, 'warning');
                    } else {
                        showToast(status === 'completed' ? 'Đã hoàn thành công việc!' : 'Đã nhận công việc!', 'success');
                    }
                    openPanel('tasks');
                    loadDashboardData();
                }
            } catch (err) {
                console.error(err);
            }
        }

        async function clearAiMemoryFromPanel(id) {
            if (!confirm('Bạn có muốn xóa dữ liệu ngữ cảnh này?')) return;
            try {
                const response = await fetch(`/api/ai-memory/${id}`, {
                    method: 'DELETE',
                    headers: { 'Authorization': `Bearer ${currentToken}` }
                });
                if (response.ok) {
                    showToast('Đã xóa bộ nhớ AI', 'success');
                    openPanel('aimemory');
                }
            } catch (err) {
                console.error(err);
            }
        }

        async function deleteActivity(id) {
            if (!confirm('Bạn có muốn hủy bỏ sự kiện này?')) return;
            try {
                const response = await fetch(`/api/activities/${id}`, {
                    method: 'DELETE',
                    headers: { 'Authorization': `Bearer ${currentToken}` }
                });
                if (response.ok) {
                    showToast('Đã xóa sự kiện thành công', 'success');
                    if (currentOpenPanel === 'meetings') {
                        openPanel('meetings');
                    } else {
                        openPanel('partners');
                    }
                    loadDashboardData();
                }
            } catch (e) {
                console.error(e);
            }
        }

        function toggleDeptTasks(el) {
            el.classList.toggle('open');
            const tasksDiv = el.querySelector('.dept-tasks');
            if (tasksDiv.style.display === 'block') {
                tasksDiv.style.display = 'none';
            } else {
                tasksDiv.style.display = 'block';
            }
        }

        // Modals
        function openAddTaskModal() { document.getElementById('add-task-modal').classList.remove('hidden'); }
        function closeAddTaskModal() { document.getElementById('add-task-modal').classList.add('hidden'); }

        async function handleAddTask(e) {
            e.preventDefault();
            const title = document.getElementById('new-task-title').value;
            const description = document.getElementById('new-task-desc').value;
            const assignee_id = document.getElementById('new-task-assignee').value;
            const priority = document.getElementById('new-task-priority').value;
            const due_date = document.getElementById('new-task-due').value;

            try {
                const response = await fetch('/api/tasks', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${currentToken}`
                    },
                    body: JSON.stringify({ title, description, assignee_id, priority, due_date })
                });

                if (response.ok) {
                    closeAddTaskModal();
                    document.getElementById('new-task-title').value = '';
                    document.getElementById('new-task-desc').value = '';
                    document.getElementById('new-task-due').value = '';
                    showToast('Đã tạo công việc mới!', 'success');
                    loadDashboardData();
                    if (currentOpenPanel === 'tasks') openPanel('tasks');
                    else if (currentOpenPanel === 'progress') openPanel('progress');
                } else {
                    const data = await response.json();
                    showToast(data.error || 'Tạo công việc thất bại.', 'danger');
                }
            } catch (err) {
                console.error(err);
            }
        }

        function openAddActivityModal() { document.getElementById('add-activity-modal').classList.remove('hidden'); }
        function closeAddActivityModal() { document.getElementById('add-activity-modal').classList.add('hidden'); }

        async function handleAddActivity(e) {
            e.preventDefault();
            const title = document.getElementById('new-act-title').value;
            const description = document.getElementById('new-act-desc').value;
            const type = document.getElementById('new-act-type').value;
            const location = document.getElementById('new-act-loc').value;
            const start_time = document.getElementById('new-act-start').value;
            const end_time = document.getElementById('new-act-end').value;

            try {
                const response = await fetch('/api/activities', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${currentToken}`
                    },
                    body: JSON.stringify({ title, description, type, location, start_time, end_time })
                });

                if (response.ok) {
                    closeAddActivityModal();
                    document.getElementById('new-act-title').value = '';
                    document.getElementById('new-act-desc').value = '';
                    document.getElementById('new-act-loc').value = '';
                    document.getElementById('new-act-start').value = '';
                    document.getElementById('new-act-end').value = '';
                    showToast('Đã lên lịch hoạt động!', 'success');
                    loadDashboardData();
                    if (currentOpenPanel === 'meetings') openPanel('meetings');
                    else if (currentOpenPanel === 'partners') openPanel('partners');
                } else {
                    showToast('Lên lịch thất bại.', 'danger');
                }
            } catch (err) {
                console.error(err);
            }
        }

        function openAddMemoryModal() { document.getElementById('add-memory-modal').classList.remove('hidden'); }
        function closeAddMemoryModal() { document.getElementById('add-memory-modal').classList.add('hidden'); }

        async function handleAddMemory(e) {
            e.preventDefault();
            const key = document.getElementById('new-mem-key').value;
            const value = document.getElementById('new-mem-value').value;
            const context_type = document.getElementById('new-mem-type').value;

            try {
                const response = await fetch('/api/ai-memory', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${currentToken}`
                    },
                    body: JSON.stringify({ key, value, context_type })
                });

                if (response.ok) {
                    closeAddMemoryModal();
                    document.getElementById('new-mem-key').value = '';
                    document.getElementById('new-mem-value').value = '';
                    showToast('Đã lưu ngữ cảnh AI!', 'success');
                    if (currentOpenPanel === 'aimemory') openPanel('aimemory');
                    loadAiMemory();
                }
            } catch (err) {
                console.error(err);
            }
        }

        // AI Simulate
        let isSimulating = false;
        async function triggerAiSimulation() {
            if (isSimulating) return;
            isSimulating = true;

            const icon = document.getElementById('ai-simulate-icon');
            const text = document.getElementById('ai-simulate-text');

            if (icon) icon.classList.add('anim-spin');
            if (text) text.innerText = 'Agent đang hoạt động...';

            try {
                const response = await fetch('/api/ai-simulate', {
                    method: 'POST',
                    headers: { 'Authorization': `Bearer ${currentToken}` }
                });
                if (response.ok) {
                    showToast('AI Agent đã hoàn tất mô phỏng.', 'success');
                    loadDashboardData();
                    if (currentOpenPanel === 'ailogs') openPanel('ailogs');
                    else if (currentOpenPanel === 'aimemory') openPanel('aimemory');
                }
            } catch (e) {
                console.error(e);
            } finally {
                setTimeout(() => {
                    if (icon) icon.classList.remove('anim-spin');
                    if (text) text.innerText = 'Mô phỏng AI Agent';
                    isSimulating = false;
                }, 1000);
            }
        }

        // Keyboard Shortcut
        document.addEventListener('keydown', (e) => {
            if ((e.metaKey || e.ctrlKey) && e.key === 'k') {
                e.preventDefault();
                const spotlight = document.getElementById('spotlightInput');
                if (spotlight) spotlight.focus();
            }
            if (e.key === 'Escape') {
                closePanel();
                resetSpotlight();
                closeAddTaskModal();
                closeAddActivityModal();
                closeAddMemoryModal();
                closeInviteCodeHelp();
            }
        });
    </script>
</body>
</html>
