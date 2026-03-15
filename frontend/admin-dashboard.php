<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduBridge Uganda &middot; Admin + analytics</title>
    <meta name="description" content="Professional Admin Dashboard &ndash; Ugandan school format (UGX, local districts)">
    <!-- Fonts, Icons & Charts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,400..700;1,14..32,400..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }
        .admin-wrapper { display: flex; min-height: 100vh; }

        /* ---------- SIDEBAR ---------- */
        .admin-sidebar {
            width: 280px;
            background: linear-gradient(135deg, #0d3b66 0%, #1a5a8f 100%);
            color: white;
            display: flex;
            flex-direction: column;
            box-shadow: 8px 0 30px rgba(13, 59, 102, 0.25);
            position: sticky; top:0; height:100vh;
            overflow: hidden;
        }
        .sidebar-brand {
            padding: 28px 24px;
            display: flex; align-items: center; gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            flex-shrink: 0;
        }
        .sidebar-brand i { font-size: 2rem; color: #fbbf24; }
        .sidebar-brand h1 { font-size: 1.5rem; font-weight:700; color:white; }
        .sidebar-user {
            margin: 20px 16px; padding: 16px 18px;
            background: rgba(6,182,212,0.08); border-radius: 18px;
            border: 1px solid rgba(6,182,212,0.2);
            flex-shrink: 0;
        }
        .sidebar-user strong { display:block; color:white; }
        .sidebar-user-email { font-size:0.75rem; color:rgba(255,255,255,0.7); }
        
        .sidebar-content {
            flex: 1;
            overflow-y: auto;
            padding-right: 8px;
        }
        
        .sidebar-content::-webkit-scrollbar {
            width: 6px;
        }
        
        .sidebar-content::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
            border-radius: 10px;
        }
        
        .sidebar-content::-webkit-scrollbar-thumb {
            background: rgba(16,185,129,0.4);
            border-radius: 10px;
        }
        
        .sidebar-content::-webkit-scrollbar-thumb:hover {
            background: rgba(16,185,129,0.6);
        }
        
        .sidebar-section-title {
            font-size:0.7rem; text-transform:uppercase; letter-spacing:0.5px;
            color:rgba(255,255,255,0.5); padding:20px 24px 8px 24px;
        }
        .sidebar-menu { list-style:none; padding:0 12px; }
        .sidebar-menu li { margin-bottom:2px; }
        .sidebar-menu a {
            display:flex; align-items:center; gap:14px; padding:12px 18px;
            border-radius:12px; color:rgba(255,255,255,0.8); text-decoration:none;
            font-weight:500; font-size:0.9rem; transition:0.2s;
        }
        .sidebar-menu a i { width:22px; font-size:1.2rem; color: #10b981; }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background:rgba(16,185,129,0.16); color:white; transform:translateX(4px);
        }
        .sidebar-footer { 
            padding:20px 16px 28px; 
            border-top: 1px solid rgba(255,255,255,0.08);
            flex-shrink: 0;
        }
        .logout-btn {
            width:100%; padding:14px; background:rgba(239,68,68,0.1);
            border:1px solid rgba(239,68,68,0.3); border-radius:14px;
            color:#fca5a5; font-weight:600; display:flex; align-items:center;
            justify-content:center; gap:10px; cursor:pointer; transition:0.2s;
        }
        .logout-btn:hover { background:rgba(239,68,68,0.25); color:#fff; border-color:#ef4444; }

        /* ---------- MAIN CONTENT ---------- */
        .admin-main {
            flex:1; background:#f8fafc; padding:32px 40px; overflow-y:auto;
        }
        .admin-header {
            display:flex; justify-content:space-between; align-items:center;
            background:rgba(255,255,255,0.85); backdrop-filter:blur(8px);
            border:1px solid rgba(226,232,240,0.5); border-radius:32px;
            padding:18px 32px; margin-bottom:36px; box-shadow:0 10px 25px -8px rgba(13,59,102,0.08);
        }
        .admin-header h1 { font-size:1.9rem; font-weight:700; color:#0d3b66; display:flex; align-items:center; gap:8px; }
        .admin-header h1 i { color:#fbbf24; }
        .header-actions { display:flex; gap:12px; }
        .btn-icon {
            background:white; border:none; width:44px; height:44px; border-radius:50%;
            color:#0d3b66; font-size:1.2rem; cursor:pointer; box-shadow:0 4px 8px rgba(0,0,0,0.02);
            transition:0.2s; display:flex; align-items:center; justify-content:center;
        }
        .btn-icon:hover { background:#10b981; color:white; transform:translateY(-2px); }

        /* Header controls & search */
        .admin-header { gap:16px; }
        .header-left { display:flex; flex-direction:column; }
        .header-sub { font-size:0.9rem; color:#64748b; margin-top:6px; }
        .header-controls { display:flex; align-items:center; gap:12px; }
        .search-wrapper { position:relative; display:flex; align-items:center; }
        .search-wrapper input { width:320px; max-width:100%; min-width:0; padding:10px 40px 10px 14px; border-radius:12px; border:1px solid #e2e8f0; background:white; box-shadow:0 6px 18px rgba(16,185,129,0.04); transition:0.18s; box-sizing:border-box; }
        .search-wrapper input:focus { outline:none; transform:translateY(-2px); box-shadow:0 12px 30px rgba(16,185,129,0.08); }
        .admin-header { width:100%; box-sizing:border-box; }
        @media (max-width: 900px) {
            .admin-header { flex-direction:column; align-items:flex-start; gap:12px; padding:12px 16px; }
            .header-controls { width:100%; display:flex; flex-wrap:wrap; gap:8px; }
            .search-wrapper { flex:1; width:100%; }
            .search-wrapper input { width:100%; max-width:100%; }
            .admin-main { padding:20px; }
            .stats-grid { grid-template-columns: repeat(auto-fit, minmax(120px,1fr)); gap:12px; }
        }
        
        @media (max-width: 1200px) {
            .stats-grid { gap:12px; margin-bottom:20px; }
            div[style*="grid-template-columns: 1.5fr 1fr"] { grid-template-columns: 1fr !important; }
        }

        @media (max-width: 768px) {
            .admin-wrapper { flex-direction: column; }
            .admin-sidebar { width: 100%; height: auto; position: relative; }
            .admin-main { padding: 16px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; margin-bottom: 20px; }
            .stat-card { padding: 10px 8px; min-height: 48px; }
            .stat-icon { font-size: 1rem; margin-bottom: 4px; }
            .stat-label { font-size: 0.55rem; }
            .stat-value { font-size: 0.95rem; }
            .stat-change { font-size: 0.6rem; }
            div[style*="grid-template-columns: 1.5fr 1fr"] { grid-template-columns: 1fr !important; margin-bottom: 16px !important; }
            .chart-card { padding: 16px; }
            .quick-actions { flex-direction: column; gap: 10px; }
            .quick-action-btn { width: 100%; padding: 12px 16px; }
            .management-grid { grid-template-columns: 1fr; }
            .admin-header { padding: 12px; margin-bottom: 16px; }
        }

        @media (max-width: 640px) {
            .sidebar-brand { padding: 16px; }
            .sidebar-brand h1 { font-size: 1.2rem; }
            .admin-main { padding: 12px; }
            .stats-grid { grid-template-columns: 1fr; gap: 8px; margin-bottom: 16px; }
            .stat-card { padding: 8px 6px; min-height: 40px; }
            .stat-icon { font-size: 0.9rem; }
            .stat-label { font-size: 0.5rem; }
            .stat-value { font-size: 0.85rem; margin: 4px 0; }
            .header-controls { flex-direction: column; }
            .search-wrapper input { font-size: 14px; }
            .date-range { flex-direction: column; gap: 4px; }
            .chart-container { height: 250px; }
        }
        .search-wrapper button { position:absolute; right:6px; background:transparent; border:none; color:#64748b; cursor:pointer; font-size:0.95rem; }
        .date-range { display:flex; align-items:center; gap:8px; background:transparent; }
        .date-range input { border:1px solid #e2e8f0; padding:8px 10px; border-radius:8px; }
        .dash { color:#94a3b8; }
        .view-toggle button { background:transparent; border:1px solid #e6eef5; padding:8px 10px; border-radius:8px; cursor:pointer; color:#0d3b66; }
        .view-toggle button.active { background:#10b981; color:white; border-color:transparent; }

        /* Stat card subtle animation */
        .stat-card { transform:translateY(0); will-change:transform,box-shadow; }
        .stat-value { transition: transform 0.45s cubic-bezier(.2,.9,.3,1); }
        .stat-value.pop { transform: scale(1.06); color:#059669; }

        /* stats cards (compact-first design) */
        .stats-grid {
            display:grid; grid-template-columns:repeat(auto-fit, minmax(140px,1fr));
            gap:14px; margin-bottom:28px;
        }
        .stat-card {
            background:white; border-radius:14px; padding:14px 12px;
            box-shadow:0 6px 14px rgba(13,59,102,0.04); border:1px solid rgba(226,232,240,0.6);
            transition:transform 0.18s, box-shadow 0.18s; display:flex; flex-direction:column; align-items:flex-start;
            border-left: 3px solid #10b981; min-height:62px;
        }
        .stat-card:hover { transform:translateY(-4px); box-shadow:0 14px 28px rgba(16,185,129,0.08); }
        .stat-card:nth-child(even) { border-left-color: #fbbf24; }
        .stat-icon { font-size:1.4rem; margin-bottom:6px; color:#0d3b66; }
        .stat-label { font-size:0.65rem; font-weight:700; text-transform:uppercase; color:#64748b; letter-spacing:0.6px; }
        .stat-value { font-size:1.25rem; font-weight:800; color:#0d3b66; line-height:1.1; margin:6px 0; }
        .stat-change { font-size:0.68rem; color:#10b981; display:flex; align-items:center; gap:6px; }

        /* Denser compact view activated by view toggle */
        body.compact .stats-grid { gap:10px; }
        body.compact .stat-card { padding:10px 8px; border-radius:10px; min-height:48px; }
        body.compact .stat-icon { font-size:1.1rem; }
        body.compact .stat-label { font-size:0.6rem; }
        body.compact .stat-value { font-size:1rem; }
        body.compact .stat-change { font-size:0.6rem; }

        /* chart grid */
        .charts-grid {
            display:grid; grid-template-columns:1.5fr 1fr;
            gap:24px; margin-bottom:48px;
        }
        .chart-card {
            background:white; border-radius:32px; padding:24px; box-shadow:0 12px 28px -8px rgba(0,0,0,0.04);
        }
        .chart-card h3 {
            font-size:1.1rem; font-weight:600; color:#0d3b66; margin-bottom:16px;
            display:flex; align-items:center; gap:8px;
        }
        .chart-card h3 i { color:#fbbf24; }
        .chart-container { position:relative; height:300px; width:100%; }
        
        /* Dashboard layout for charts grid */
        .charts-grid > :first-child {
            grid-column: 1;
        }
        .charts-grid > :nth-child(2) {
            grid-column: 2;
            grid-row: 1 / span 2;
        }
        .charts-grid > :nth-child(3) {
            display: none;
        }
        
        @media (max-width: 1200px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
            .charts-grid > :nth-child(2) {
                grid-column: 1;
                grid-row: auto;
            }
            .charts-grid > :nth-child(3) {
                display: block;
            }
        }

        /* category breakdown */
        .section-title { font-size:1.5rem; font-weight:700; color:#0d3b66; margin:40px 0 24px; }
        .management-grid {
            display:grid; grid-template-columns:repeat(auto-fit, minmax(200px,1fr));
            gap:20px; margin-bottom:40px;
        }
        .management-card {
            background:white; border-radius:28px; padding:24px; text-decoration:none; color:inherit;
            box-shadow:0 10px 20px -8px rgba(13,59,102,0.06); transition:0.25s; position:relative;
        }
        .management-card:hover { transform:scale(1.02) translateY(-4px); box-shadow:0 24px 40px -12px rgba(16,185,129,0.2); }
        .management-card-icon { font-size:2.5rem; margin-bottom:12px; }
        .management-card h3 { font-size:1.2rem; font-weight:700; margin-bottom:6px; }
        .management-card p { font-size:0.8rem; color:#64748b; }
        .category-breakdown {
            background:white; border-radius:28px; padding:28px; margin-bottom:40px;
        }
        .category-item { margin-bottom:16px; }
        .category-info { display:flex; justify-content:space-between; margin-bottom:6px; font-size:0.9rem; }
        .category-bar { height:8px; background:#e2e8f0; border-radius:20px; overflow:hidden; }
        .category-fill { height:8px; background:linear-gradient(90deg,#10b981,#06b6d4); border-radius:20px; }

        /* quick actions */
        .quick-actions { 
            display:flex; flex-wrap:wrap; gap:14px; margin-bottom:40px;
            background:white; padding:20px; border-radius:28px; 
            box-shadow:0 10px 20px -8px rgba(13,59,102,0.06);
        }
        .quick-action-btn {
            background:white; border:none; padding:14px 26px; border-radius:50px;
            font-weight:600; color:#0d3b66; display:flex; align-items:center; gap:12px;
            box-shadow:0 4px 12px rgba(0,0,0,0.02); cursor:pointer; transition:0.2s;
        }
        .quick-action-btn:first-child { 
            background:#10b981; color:white;
        }
        .quick-action-btn:first-child:hover { 
            background:#059669; color:white; transform:translateY(-2px);
        }
        .quick-action-btn:hover { background:#10b981; color:white; transform:translateY(-2px); }
        .quick-action-btn:nth-child(even):hover { background:#fbbf24; color:#0d3b66; }
        
        /* Schools management section styling */
        #dashboard-section .management-grid {
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin: 0;
        }
        #dashboard-section .management-card {
            padding: 20px;
            text-align: center;
        }
        #dashboard-section .management-card-icon {
            font-size: 2rem;
            margin-bottom: 8px;
        }
        #dashboard-section .management-card h3 {
            font-size: 1rem;
            margin-bottom: 4px;
        }
        #dashboard-section .management-card p {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0d3b66;
        }
        
        /* Info box styling */
        .info-box {
            background:white; border-radius:28px; padding:28px; box-shadow:0 12px 24px -10px rgba(0,0,0,0.04);
            display: none;
        }
        .data-section { background:white; border-radius:28px; padding:24px; margin-top:24px; }
        .table-wrapper { overflow-x:auto; }
        .table { width:100%; border-collapse:collapse; }
        .table th { text-align:left; padding:16px 12px; background:#f8fafc; font-weight:600; color:#0d3b66; }
        .table td { padding:12px; border-bottom:1px solid #e2e8f0; }
        .badge { padding:4px 12px; border-radius:40px; font-size:0.75rem; font-weight:600; }
        .badge-success { background:#d1fae5; color:#065f46; }

        footer {
            background: linear-gradient(135deg, #0d3b66 0%, #1a5a8f 100%);
            color: white;
            margin-top: 64px;
            padding: 60px 40px 0;
            border-top: 1px solid rgba(16, 185, 129, 0.1);
        }
        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 48px;
            padding-bottom: 48px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .footer-section {
            display: flex;
            flex-direction: column;
        }
        .footer-section h3 {
            color: #fbbf24;
            margin-bottom: 20px;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 0.3px;
        }
        .footer-section p {
            color: #cbd5e0;
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 8px;
        }
        .footer-section a {
            color: #cbd5e0;
            text-decoration: none;
            font-size: 0.9rem;
            margin-bottom: 8px;
            transition: all 0.2s ease;
            display: inline-block;
            width: fit-content;
        }
        .footer-section a:hover {
            color: #fbbf24;
            transform: translateX(4px);
        }
        .social-links {
            display: flex;
            gap: 12px;
            margin-top: 12px;
        }
        .social-links a {
            background: rgba(16, 185, 129, 0.15);
            width: 44px;
            height: 44px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #10b981;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            margin: 0;
        }
        .social-links a:hover {
            background: #10b981;
            color: white;
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(16, 185, 129, 0.3);
        }
        .footer-bottom {
            text-align: center;
            padding: 24px 0;
            color: #8da0b5;
            font-size: 0.85rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }
        .footer-bottom p {
            margin: 0;
        }
        .footer-links-bottom {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .footer-links-bottom a {
            color: #8da0b5;
            text-decoration: none;
            font-size: 0.85rem;
            transition: 0.2s;
        }
        .footer-links-bottom a:hover {
            color: #fbbf24;
        }
        @media (max-width: 768px) {
            footer {
                padding: 40px 20px 0;
            }
            .footer-content {
                gap: 32px;
                padding-bottom: 32px;
                grid-template-columns: 1fr;
            }
            .footer-bottom {
                flex-direction: column;
            }
        }

        .section-content { display:none; }
        .section-content.active { display:block; }
        .loading { width:16px; height:16px; border:2px solid #eee; border-top-color:#f39c12; border-radius:50%; animation:spin 0.8s linear infinite; display:inline-block; }
        @keyframes spin { to { transform:rotate(360deg); } }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        .modal.show { display: flex; }
        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 40px;
            max-width: 600px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f8fafc;
        }
        .modal-header h2 { margin: 0; color: #0d3b66; font-size: 24px; }
        .modal-close {
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: #999;
            transition: 0.2s;
        }
        .modal-close:hover { color: #0d3b66; }

        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #0d3b66;
            font-size: 14px;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
            background: #fff;
            color: #0f172a;
            transition: all 0.2s;
        }
        .form-group select option {
            color: #0f172a;
            background: #fff;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        @media (max-width: 640px) {
            .form-row { grid-template-columns: 1fr; }
        }

        .modal-footer {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #f8fafc;
        }
        .btn-submit {
            background: #10b981;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.2s;
        }
        .btn-submit:hover { background: #059669; }
        .btn-cancel {
            background: #e2e8f0;
            color: #0d3b66;
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.2s;
        }
        .btn-cancel:hover { background: #cbd5e0; }

        .btn-edit-table {
            background: #3b82f6;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            margin-right: 6px;
            transition: 0.2s;
        }
        .btn-edit-table:hover { background: #1d4ed8; }
        .btn-delete-table {
            background: #ef4444;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 12px;
            transition: 0.2s;
        }
        .btn-delete-table:hover { background: #dc2626; }

        .alert {
            padding: 16px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .alert-success { background: #d1fae5; color: #065f46; border-left: 4px solid #10b981; }
        .alert-error { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }
        .alert-info { background: #dbeafe; color: #1e40af; border-left: 4px solid #3b82f6; }
        .alert-danger { background: #fee2e2; color: #991b1b; border-left: 4px solid #ef4444; }

        /* File Upload Styles */
        .file-upload-group {
            margin-bottom: 24px;
        }

        .file-upload-label {
            display: block;
            margin-bottom: 12px;
            font-weight: 600;
            color: #0d3b66;
            font-size: 14px;
        }

        .file-upload-area {
            border: 2px dashed #10b981;
            border-radius: 12px;
            padding: 24px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(16, 185, 129, 0.03);
            position: relative;
            overflow: hidden;
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
        }

        .file-upload-area:hover {
            border-color: #059669;
            background: rgba(16, 185, 129, 0.08);
            transform: translateY(-2px);
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(16, 185, 129, 0.1);
        }

        .file-upload-area:focus {
            outline: 2px solid #10b981;
            outline-offset: 2px;
        }

        .file-upload-area:active {
            transform: translateY(0);
        }

        .file-upload-area.dragover {
            border-color: #0d3b66;
            background: rgba(13, 59, 102, 0.1);
            box-shadow: 0 8px 24px rgba(16, 185, 129, 0.2);
        }

        .file-upload-area input[type="file"] {
            display: none;
        }

        .file-upload-placeholder {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            color: #64748b;
        }

        .file-upload-placeholder i {
            font-size: 2.5rem;
            color: #10b981;
        }

        .file-upload-text {
            font-weight: 500;
            color: #0d3b66;
            cursor: pointer;
        }

        .file-upload-text span {
            color: #10b981;
            font-weight: 700;
            text-decoration: underline;
        }

        .file-upload-text small {
            display: block;
            font-size: 0.85rem;
            color: #94a3b8;
            margin-top: 4px;
            cursor: pointer;
        }

        .file-upload-area:hover .file-upload-text span {
            text-decoration-style: dotted;
        }

        .file-preview-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            gap: 12px;
            margin-top: 16px;
        }

        .file-preview-item {
            position: relative;
            border-radius: 8px;
            overflow: hidden;
            background: #f8fafc;
            aspect-ratio: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .file-preview-item img,
        .file-preview-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .file-preview-item.placeholder {
            background: #e2e8f0;
            color: #94a3b8;
            font-size: 0.9rem;
            justify-content: center;
            text-align: center;
            flex-direction: column;
        }

        .file-remove-btn {
            position: absolute;
            top: 4px;
            right: 4px;
            background: rgba(239, 68, 68, 0.9);
            border: none;
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .file-preview-item:hover .file-remove-btn {
            opacity: 1;
        }

        .file-remove-btn:hover {
            background: rgba(239, 68, 68, 1);
        }

        .logo-preview {
            position: relative;
            width: 120px;
            height: 120px;
            border-radius: 12px;
            overflow: hidden;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 12px;
        }

        .logo-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .logo-preview.empty {
            border: 2px dashed #cbd5e0;
            color: #94a3b8;
            font-size: 2.5rem;
        }

        .file-count-badge {
            display: inline-block;
            background: #10b981;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 8px;
        }

        .modal-content {
            max-height: 85vh;
            overflow-y: auto;
        }

        .modal-content::-webkit-scrollbar {
            width: 6px;
        }

        .modal-content::-webkit-scrollbar-track {
            background: rgba(0, 0, 0, 0.02);
        }

        .modal-content::-webkit-scrollbar-thumb {
            background: rgba(16, 185, 129, 0.3);
            border-radius: 3px;
        }

        .modal-content::-webkit-scrollbar-thumb:hover {
            background: rgba(16, 185, 129, 0.5);
        }

        /* Enhanced Form Styling */
        .modal-content form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .modal-content form input[type="text"],
        .modal-content form input[type="email"],
        .modal-content form input[type="tel"],
        .modal-content form input[type="number"],
        .modal-content form select {
            padding: 12px 14px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            font-family: Inter, sans-serif;
            transition: all 0.3s ease;
            background: #fff;
            color: #0f172a;
        }

        .modal-content form select option {
            background: #fff;
            color: #0f172a;
        }

        .modal-content form input[type="text"]:focus,
        .modal-content form input[type="email"]:focus,
        .modal-content form input[type="tel"]:focus,
        .modal-content form input[type="number"]:focus,
        .modal-content form select:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .modal-content form input::placeholder {
            color: #94a3b8;
        }

        .form-file-input {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .form-file-input input[type="file"] {
            display: none;
        }

        .form-file-label {
            display: inline-block;
            padding: 12px 14px;
            background: #f8fafc;
            border: 2px dashed #cbd5e0;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            text-align: center;
            color: #64748b;
            font-weight: 500;
        }

        .form-file-label:hover {
            border-color: #10b981;
            background: #f0fdf4;
            color: #10b981;
        }

        .file-name-display {
            font-size: 0.85rem;
            color: #10b981;
            margin-top: 8px;
            font-weight: 500;
        }

        .form-row-wrap {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .verified-row {
            align-items: center;
        }

        .verified-switch {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1px solid #cbd5f5;
            background: #eff6ff;
            font-weight: 600;
            color: #0f172a;
        }

        .verified-switch input {
            width: auto;
            margin: 0;
        }

        .verified-hint {
            color: #475569;
            font-size: 0.85rem;
            line-height: 1.4;
        }

        @media (max-width: 640px) {
            .form-row-wrap {
                grid-template-columns: 1fr;
            }
        }

        .modal-content form button[type="submit"] {
            padding: 12px 24px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .modal-content form button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }

        .modal-content form button[type="submit"]:active {
            transform: translateY(0);
        }

    </style>
</head>
<body>
<div class="admin-wrapper">
    <!-- SIDEBAR -->
    <div class="admin-sidebar">
        <div class="sidebar-brand"><i class="fas fa-graduation-cap"></i><h1>EduBridge Uganda</h1></div>
        <div class="sidebar-user"><strong id="sidebarUserName">Admin</strong><div class="sidebar-user-email" id="sidebarUserEmail">admin@edubridge.ug</div></div>
        
        <div class="sidebar-content">
            <div class="sidebar-section-title">Core</div>
            <ul class="sidebar-menu">
                <li><a href="#" class="nav-link active" data-section="dashboard"><i class="fas fa-chart-line"></i> Dashboard</a></li>
                <li><a href="#" class="nav-link" data-section="schools"><i class="fas fa-school"></i> Schools</a></li>
                <li><a href="#" class="nav-link" data-section="events"><i class="fas fa-calendar"></i> Events</a></li>
                <li><a href="#" class="nav-link" data-section="jobs"><i class="fas fa-briefcase"></i> Jobs</a></li>
            </ul>

            <div class="sidebar-section-title">Management</div>
            <ul class="sidebar-menu">
                <li><a href="#" class="nav-link" data-section="papers"><i class="fas fa-file-pdf"></i> Past Papers</a></li>
                <li><a href="#" class="nav-link" data-section="market"><i class="fas fa-store"></i> Market</a></li>
            </ul>
        </div>

        <div class="sidebar-footer"><button class="logout-btn" id="logoutBtn"><i class="fas fa-sign-out-alt"></i> Logout</button></div>
    </div>

    <!-- MAIN PANEL -->
    <div class="admin-main">
        <div class="admin-header">
            <div class="header-left">
                <h1><i class="fas fa-chart-line"></i> <span id="headerTitle">Dashboard</span></h1>
                <div class="header-sub">Manage schools, events, jobs, papers, and market items</div>
            </div>
            <div class="header-controls">
                <div class="search-wrapper">
                    <input id="globalSearch" type="search" placeholder="Search schools, events, jobs, papers, market..." aria-label="Search">
                    <button id="clearSearch" title="Clear"><i class="fas fa-times"></i></button>
                </div>
                <div class="date-range">
                    <input id="dateStart" type="date" title="From">
                </div>
                <div class="view-toggle" title="Toggle compact/expanded view">
                    <button id="viewCompact" class="active" title="Compact"><i class="fas fa-list"></i></button>
                </div>
                <div class="header-actions">
                    <button class="btn-icon" id="refreshBtn"><i class="fas fa-sync-alt"></i></button>
                </div>
            </div>
        </div>

        <!-- DASHBOARD (active) with UGANDAN stats -->
        <div id="dashboard-section" class="section-content active">
            <!-- STATS GRID -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-school"></i></div>
                    <div class="stat-label">Schools</div>
                    <div class="stat-value" id="dashSchoolsCount">0</div>
                    <div class="stat-change" id="dashSchoolsChange">&nbsp;</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-briefcase"></i></div>
                    <div class="stat-label">Jobs</div>
                    <div class="stat-value" id="dashJobsCount">0</div>
                    <div class="stat-change" id="dashJobsChange">&nbsp;</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-calendar"></i></div>
                    <div class="stat-label">Events</div>
                    <div class="stat-value" id="dashEventsCount">0</div>
                    <div class="stat-change" id="dashEventsChange">&nbsp;</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-file-pdf"></i></div>
                    <div class="stat-label">Papers</div>
                    <div class="stat-value" id="dashPapersCount">0</div>
                    <div class="stat-change" id="dashPapersChange">&nbsp;</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-store"></i></div>
                    <div class="stat-label">Market</div>
                    <div class="stat-value" id="dashMarketCount">0</div>
                    <div class="stat-change" id="dashMarketChange">&nbsp;</div>
                </div>
            </div>

            <!-- MAIN CONTENT GRID -->
            <div style="display: grid; grid-template-columns: 1.5fr 1fr; gap: 24px; margin-bottom: 32px;">
                <!-- LEFT COLUMN: Platform Overview & Schools -->
                <div>
                    <!-- PLATFORM OVERVIEW CHART -->
                    <div class="chart-card">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                            <h3><i class="fas fa-chart-line"></i> Platform Overview</h3>
                            <select style="padding: 6px 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 0.9rem; background: white; cursor: pointer;">
                                <option>This Month</option>
                                <option>This Year</option>
                                <option>Last 30 Days</option>
                            </select>
                        </div>
                        <div class="chart-container"><canvas id="growthBarChart"></canvas></div>
                    </div>

                    <!-- SCHOOLS MANAGEMENT SECTION -->
                    <div style="margin-top: 24px;">
                        <h2 class="section-title" style="margin: 0 0 16px 0; font-size: 1.3rem;">Schools Management</h2>
                        <div class="management-grid">
                            <div class="management-card">
                                <div class="management-card-icon" style="color: #fbbf24;">📋</div>
                                <h3>Pending</h3>
                                <p id="pendingSchools">12</p>
                            </div>
                            <div class="management-card">
                                <div class="management-card-icon" style="color: #10b981;">✓</div>
                                <h3>Approved</h3>
                                <p id="approvedSchools">89</p>
                            </div>
                            <div class="management-card">
                                <div class="management-card-icon" style="color: #3b82f6;">⭐</div>
                                <h3>Featured</h3>
                                <p id="featuredSchools">23</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN: Recent Activities & Calendar -->
                <div>
                    <!-- RECENT ACTIVITIES -->
                    <div class="chart-card" style="margin-bottom: 24px;">
                        <h3 style="margin-bottom: 20px;"><i class="fas fa-bell"></i> Recent Activities</h3>
                        <div id="recentActivitiesList" style="display: flex; flex-direction: column; gap: 12px; max-height: 450px; overflow-y: auto;"></div>
                    </div>

                    <!-- CALENDAR & EVENTS -->
                    <div class="chart-card">
                        <h3 style="margin-bottom: 20px;"><i class="fas fa-calendar-alt"></i> Calendar & Events</h3>
                        <div style="padding: 16px 0;">
                            <div style="text-align: center; margin-bottom: 16px;">
                                <div style="font-weight: 700; color: #0d3b66; font-size: 1.2rem;">April 2025</div>
                            </div>
                            <div style="display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px; text-align: center; font-size: 0.8rem;">
                                <div style="color: #64748b; font-weight: 600;">M</div>
                                <div style="color: #64748b; font-weight: 600;">T</div>
                                <div style="color: #64748b; font-weight: 600;">W</div>
                                <div style="color: #64748b; font-weight: 600;">T</div>
                                <div style="color: #64748b; font-weight: 600;">F</div>
                                <div style="color: #64748b; font-weight: 600;">S</div>
                                <div style="color: #64748b; font-weight: 600;">S</div>
                                <div>1</div><div>2</div><div>3</div><div>4</div><div>5</div><div>6</div><div>7</div>
                                <div>8</div><div>9</div><div>10</div><div>11</div><div>12</div><div>13</div><div>14</div>
                                <div>15</div><div>16</div><div>17</div><div>18</div><div>19</div><div>20</div><div>21</div>
                                <div>22</div><div>23</div><div style="background: #fbbf24; color: white; border-radius: 50%; padding: 4px; font-weight: 700;">24</div><div>25</div><div>26</div><div>27</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Other charts (hidden on main layout, shown on responsive) -->
            <div class="charts-grid" style="display:grid !important; margin-top: 32px;">
                <div class="chart-card">
                    <h3><i class="fas fa-chart-line"></i> Activity trends</h3>
                    <div class="chart-container"><canvas id="applicationsLineChart"></canvas></div>
                </div>
                <div class="chart-card">
                    <h3><i class="fas fa-chart-radar"></i> Content distribution</h3>
                    <div class="chart-container"><canvas id="resourceRadarChart"></canvas></div>
                </div>
            </div>

            <!-- info box with live UGX calculations -->
            <div class="info-box" id="liveCalculations">
                <h3><i class="fas fa-calculator"></i> Live platform calculations (Uganda)</h3>
                <p><strong>Total schools (UGA):</strong> <span id="totalSchools">0</span> | <strong>Avg students per school:</strong> <span id="avgStudents">0</span></p>
                <p><strong>Total estimated enrollment:</strong> <span id="totalStudents">0</span> students</p>
                <p><strong>Most common district:</strong> <span id="topCategory">Kampala</span> &middot; <strong>Term growth rate:</strong> <span id="growthRate">5.1%</span></p>
            </div>
        </div>

        <!-- Other sections (same structure, but Ugandan format can be added if needed) -->
        <div id="schools-section" class="section-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h2 style="color: #0d3b66; font-size: 24px; margin: 0;">Schools Management</h2>
                <button class="quick-action-btn" id="addSchoolBtn" style="margin: 0;">
                    <i class="fas fa-plus"></i> Add School
                </button>
            </div>

            <div id="schoolsAlert"></div>

            <div class="data-section">
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>School Name</th>
                                <th>Category</th>
                                <th>Location</th>
                                <th>Students</th>
                                <th>Email</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="schoolsTableBody">
                            <tr><td colspan="6" style="text-align: center; padding: 40px;"><span class="loading"></span> Loading schools...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- EVENTS SECTION -->
        <div id="events-section" class="section-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h2 style="color: #0d3b66; font-size: 24px; margin: 0;">Events Management</h2>
                <button class="quick-action-btn" id="addEventBtn" style="margin: 0;"><i class="fas fa-plus"></i> Add Event</button>
            </div>
            <div id="eventsAlert"></div>
            <div class="data-section">
                <div class="table-wrapper">
                    <table class="table">
                        <thead><tr><th>Event Name</th><th>Date</th><th>Time</th><th>Location</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody id="eventsTableBody"><tr><td colspan="6" style="text-align: center; padding: 40px;"><span class="loading"></span> Loading events...</td></tr></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- JOBS SECTION -->
        <div id="jobs-section" class="section-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h2 style="color: #0d3b66; font-size: 24px; margin: 0;">Jobs Management</h2>
                <button class="quick-action-btn" id="addJobBtn" style="margin: 0;"><i class="fas fa-plus"></i> Add Job</button>
            </div>
            <div id="jobsAlert"></div>
            <div class="data-section">
                <div class="table-wrapper">
                    <table class="table">
                        <thead><tr><th>Job Title</th><th>Organization</th><th>Location</th><th>Deadline</th><th>Status</th><th>Actions</th></tr></thead>
                        <tbody id="jobsTableBody"><tr><td colspan="6" style="text-align: center; padding: 40px;"><span class="loading"></span> Loading jobs...</td></tr></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- MARKET SECTION -->
        <div id="market-section" class="section-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h2 style="color: #0d3b66; font-size: 24px; margin: 0;">Market Management</h2>
                <button class="quick-action-btn" id="addMarketBtn" style="margin: 0;"><i class="fas fa-plus"></i> Add Item</button>
            </div>
            <div id="marketAlert"></div>
            <div class="data-section">
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="marketTableBody">
                            <tr><td colspan="6" style="text-align: center; padding: 40px;"><span class="loading"></span> Loading market items...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
 <!-- PAPERS SECTION -->
        <div id="papers-section" class="section-content">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                <h2 style="color: #0d3b66; font-size: 24px; margin: 0;">Past Papers Management</h2>
                <button class="quick-action-btn" id="addPaperBtn" style="margin: 0;"><i class="fas fa-plus"></i> Add Paper</button>
            </div>
            <div id="papersAlert"></div>
            <div class="data-section">
                <div class="table-wrapper">
                    <table class="table">
                        <thead><tr><th>Subject</th><th>Year</th><th>Level</th><th>School</th><th>File</th><th>Actions</th></tr></thead>
                        <tbody id="papersTableBody"><tr><td colspan="6" style="text-align: center; padding: 40px;"><span class="loading"></span> Loading papers...</td></tr></tbody>
                    </table>
                </div>
            </div>
        </div>

       <!-- MODALS -->
    <!-- Schools Modal -->
    <div id="schoolModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 id="schoolModalTitle">Add New School</h2>
                <button class="modal-close" onclick="closeModal('schoolModal')">&times;</button>
            </div>
            <form id="schoolForm" action="connect.php" method="post" enctype="multipart/form-data">
                <input type="hidden" name="school_id" id="schoolId" value="">
                <div class="form-row-wrap">
                    <input type="text" name="name" id="schoolName" placeholder="School Name *" required>
                    <select name="category" id="schoolCategory" required>
                        <option value="" disabled selected>Category</option>
                        <option value="primary">Primary</option>
                        <option value="secondary">Secondary</option>
                        <option value="mixed">Mixed</option>
                        <option value="technical">Technical</option>
                        <option value="vocational">Vocational</option>
                        <option value="tertiary">Tertiary</option>
                    </select>
                </div>

                <div class="form-row-wrap">
                    <input type="text" name="city" id="schoolCity" placeholder="City" required>
                    <input type="text" name="location" id="schoolDistrict" placeholder="Location *" required>
                </div>

                <div class="form-row-wrap">
                    <input type="text" name="country" id="schoolCountry" placeholder="Country (e.g., Uganda)" value="Uganda">
                    <textarea name="description" id="schoolDescription" placeholder="Short description for families and directory" rows="3" style="min-height:110px; resize:vertical;"></textarea>
                </div>

                <div class="form-row-wrap">
                    <input type="text" name="address" id="schoolAddress" placeholder="Full address for listings">
                    <input type="number" name="students" id="schoolStudents" placeholder="Est. Students" min="0">
                </div>

                <div class="form-row-wrap">
                    <input type="number" name="faculty" id="schoolFaculty" placeholder="Faculty count" min="0">
                    <input type="number" step="0.1" min="0" max="5" name="rating" id="schoolRating" placeholder="Rating (0.0 - 5.0)">
                </div>

                <div class="form-row-wrap verified-row">
                    <label class="verified-switch">
                        <input type="checkbox" name="is_verified" id="schoolVerified" value="1">
                        <span>Verified profile</span>
                    </label>
                    <div class="verified-hint">
                        <small>Tick if this school record passes manual verification.</small>
                    </div>
                </div>

                <div class="form-row-wrap">
                    <input type="url" name="website" id="schoolWebsite" placeholder="Website (https://)">
                    <input type="email" name="contact_email" id="schoolEmail" placeholder="Contact email">
                </div>

                <div class="form-row-wrap">
                    <input type="tel" name="contact_phone" id="schoolPhone" placeholder="Contact phone">
                    <div style="font-size:0.85rem; color:#475569; padding-top:12px;">This number shows on the schools directory.</div>
                </div>
                <div style="border-top: 1px solid #e2e8f0; padding-top: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: #0d3b66; font-size: 0.9rem;">School Logo</label>
                    <div class="form-file-input">
                        <label for="schoolLogo" class="form-file-label"><i class="fas fa-image" style="margin-right: 8px;"></i> Click to upload logo</label>
                        <input type="file" id="schoolLogo" name="schoolLogo" accept="image/*" onchange="handleFileInput(event, 'logoName')">
                    </div>
                    <div class="file-info"><i class="fas fa-info-circle"></i> PNG/JPG, max 2MB</div>
                    <div id="logoName" style="margin-top: 6px; font-size: 0.9rem; color: #0d3b66;"></div>

                    <label style="display: block; margin: 20px 0 8px; font-weight: 600; color: #0d3b66; font-size: 0.9rem;">Upload Circular / Brochure</label>
                    <div class="form-file-input">
                        <label for="schoolCircular" class="form-file-label"><i class="fas fa-file-pdf" style="margin-right: 8px;"></i> Choose file</label>
                        <input type="file" id="schoolCircular" name="schoolCircular" accept=".pdf,.doc,.docx" onchange="handleFileInput(event, 'circularName')">
                    </div>
                    <div class="file-info"><i class="fas fa-info-circle"></i> PDF or Word document, max 4MB</div>
                    <div id="circularName" style="margin-top: 6px; font-size: 0.9rem; color: #0d3b66;"></div>

                    <label style="display: block; margin: 20px 0 8px; font-weight: 600; color: #0d3b66; font-size: 0.9rem;">Gallery Images</label>
                    <div class="form-file-input">
                        <label for="schoolImages" class="form-file-label"><i class="fas fa-images" style="margin-right: 8px;"></i> Upload images</label>
                        <input type="file" id="schoolImages" name="schoolImages[]" accept="image/*" multiple onchange="handleFileInput(event, 'imagesName')">
                    </div>
                    <div class="file-info"><i class="fas fa-info-circle"></i> PNG/JPG, max 5 files</div>
                    <div id="imagesName" style="margin-top: 6px; font-size: 0.9rem; color: #0d3b66;"></div>

                    <label style="display: block; margin: 20px 0 8px; font-weight: 600; color: #0d3b66; font-size: 0.9rem;">Promo Videos</label>
                    <div class="form-file-input">
                        <label for="schoolVideos" class="form-file-label"><i class="fas fa-video" style="margin-right: 8px;"></i> Upload videos</label>
                        <input type="file" id="schoolVideos" name="schoolVideos[]" accept="video/*" multiple onchange="handleFileInput(event, 'videosName')">
                    </div>
                    <div class="file-info"><i class="fas fa-info-circle"></i> MP4/MOV, max 3 videos</div>
                    <div id="videosName" style="margin-top: 6px; font-size: 0.9rem; color: #0d3b66;"></div>
                </div>

                <div class="modal-footer" style="margin-top: 24px;">
                    <button type="button" class="btn-cancel" onclick="closeModal('schoolModal')">Cancel</button>
                    <button type="submit" class="btn-submit"><i class="fas fa-plus" style="margin-right: 8px;"></i>Add School</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Events Modal -->
    <div id="eventsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h2 id="eventModalTitle">Add Event</h2><button class="modal-close" onclick="closeModal('eventsModal')">&times;</button></div>
            <form id="eventsForm" action="connect.php" method="post" enctype="multipart/form-data">
                <input type="hidden" id="eventId" name="event_id" value="">
                <div class="form-row">
                    <div class="form-group"><label for="eventName">Event Name *</label><input type="text" id="eventName" name="event_name" required></div>
                    <div class="form-group"><label for="eventDate">Date *</label><input type="date" id="eventDate" name="event_date" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label for="eventStartTime">Start Time</label><input type="time" id="eventStartTime" name="start_time"></div>
                    <div class="form-group"><label for="eventEndTime">End Time</label><input type="time" id="eventEndTime" name="end_time"></div>
                </div>
                <div class="form-group"><label for="eventDescription">Description</label><textarea id="eventDescription" name="event_description" style="resize: vertical; min-height: 90px;"></textarea></div>
                <div class="form-row">
                    <div class="form-group"><label for="eventLocation">Location</label><input type="text" id="eventLocation" name="location"></div>
                    <div class="form-group"><label for="eventVenue">Venue</label><input type="text" id="eventVenue" name="venue"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label for="eventDistrict">District</label><input type="text" id="eventDistrict" name="district"></div>
                    <div class="form-group"><label for="eventCountry">Country</label><input type="text" id="eventCountry" name="country" value="Uganda"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label for="eventOrganizerEmail">Organizer Email</label><input type="email" id="eventOrganizerEmail" name="organizer_email"></div>
                    <div class="form-group"><label for="eventOrganizerPhone">Organizer Phone</label><input type="text" id="eventOrganizerPhone" name="organizer_phone"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label for="eventImage">Event Image</label><input type="file" id="eventImage" name="event_image" accept="image/*"></div>
                    <div class="form-group">
                        <label for="eventStatus">Status</label>
                        <select id="eventStatus" name="status">
                            <option value="upcoming" selected>upcoming</option>
                            <option value="ongoing">ongoing</option>
                            <option value="completed">completed</option>
                            <option value="cancelled">cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('eventsModal')">Cancel</button>
                    <button type="submit" class="btn-submit">Add Event</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Jobs Modal -->
    <div id="jobsModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h2 id="jobModalTitle">Add Job</h2><button class="modal-close" onclick="closeModal('jobsModal')">&times;</button></div>
            <form id="jobsForm" action="connect.php" method="post" enctype="multipart/form-data">
                <input type="hidden" id="jobId" name="job_id" value="">
                <div class="form-row">
                    <div class="form-group"><label for="jobTitle">Job Title *</label><input type="text" id="jobTitle" name="job_title" required></div>
                    <div class="form-group"><label for="jobOrganization">Organization *</label><input type="text" id="jobOrganization" name="organization" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label for="jobLocation">Location</label><input type="text" id="jobLocation" name="location"></div>
                    <div class="form-group"><label for="jobDistrict">District</label><input type="text" id="jobDistrict" name="district"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label for="jobCountry">Country</label><input type="text" id="jobCountry" name="country" value="Uganda"></div>
                    <div class="form-group">
                        <label for="jobSalaryPeriod">Salary Period</label>
                        <select id="jobSalaryPeriod" name="salary_period">
                            <option value="hourly">hourly</option>
                            <option value="daily">daily</option>
                            <option value="weekly">weekly</option>
                            <option value="monthly" selected>monthly</option>
                            <option value="yearly">yearly</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label for="jobExperienceLevel">Experience Level</label><input type="text" id="jobExperienceLevel" name="experience_level"></div>
                    <div class="form-group"><label for="jobEducationLevel">Education Level</label><input type="text" id="jobEducationLevel" name="education_level"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label for="jobDeadline">Application Deadline</label><input type="date" id="jobDeadline" name="application_deadline"></div>
                    <div class="form-group">
                        <label for="jobStatus">Status</label>
                        <select id="jobStatus" name="status">
                            <option value="open" selected>open</option>
                            <option value="closed">closed</option>
                            <option value="paused">paused</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label for="jobContactPerson">Contact Person</label><input type="text" id="jobContactPerson" name="contact_person"></div>
                    <div class="form-group"><label for="jobContactEmail">Contact Email</label><input type="email" id="jobContactEmail" name="contact_email"></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label for="jobContactPhone">Contact Phone</label><input type="text" id="jobContactPhone" name="contact_phone"></div>
                    <div class="form-group"><label for="jobApplicationUrl">Application URL</label><input type="url" id="jobApplicationUrl" name="application_url" placeholder="https://..."></div>
                </div>
                <div class="form-group"><label for="jobImage">Job Image</label><input type="file" id="jobImage" name="job_image" accept="image/*"></div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('jobsModal')">Cancel</button>
                    <button type="submit" class="btn-submit">Add Job</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Market Modal -->
    <div id="marketModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h2 id="marketModalTitle">Add Market Item</h2><button class="modal-close" onclick="closeModal('marketModal')">&times;</button></div>
            <form id="marketForm" action="connect.php" method="post" enctype="multipart/form-data">
                <input type="hidden" id="marketItemId" name="item_id" value="">
                <div class="form-row">
                    <div class="form-group">
                        <label for="marketProductName">Product Name *</label>
                        <input type="text" id="marketProductName" name="product_name" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="marketCategory">Category</label>
                        <input type="text" id="marketCategory" name="category" placeholder="e.g. Uniform, Books, Stationery">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="marketPrice">Price *</label>
                        <input type="number" id="marketPrice" name="price" min="0" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="marketCurrency">Currency</label>
                        <input type="text" id="marketCurrency" name="currency" value="UGX">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="marketStockQty">Stock Qty</label>
                        <input type="number" id="marketStockQty" name="stock_qty" min="0" step="1" placeholder="Leave empty for unlimited">
                    </div>
                    <div class="form-group">
                        <label for="marketStatus">Status</label>
                        <select id="marketStatus" name="status">
                            <option value="available" selected>available</option>
                            <option value="out_of_stock">out_of_stock</option>
                            <option value="hidden">hidden</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="marketDescription">Description</label>
                    <textarea id="marketDescription" name="product_description" style="resize: vertical; min-height: 90px;"></textarea>
                </div>
                <div class="form-group">
                    <label for="marketImage">Product Image</label>
                    <input type="file" id="marketImage" name="product_image" accept="image/*">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('marketModal')">Cancel</button>
                    <button type="submit" class="btn-submit">Save Item</button>
                </div>
            </form>
        </div>
    </div>



    <!-- Papers Modal -->
    <div id="papersModal" class="modal">
        <div class="modal-content">
            <div class="modal-header"><h2 id="paperModalTitle">Add Paper</h2><button class="modal-close" onclick="closeModal('papersModal')">&times;</button></div>
            <form id="papersForm" action="connect.php" method="post" enctype="multipart/form-data">
                <input type="hidden" id="paperId" name="paper_id" value="">
                <div class="form-row">
                    <div class="form-group"><label for="paperSubject">Subject *</label><input type="text" id="paperSubject" name="subject" required></div>
                    <div class="form-group"><label for="paperYear">Year *</label><input type="number" id="paperYear" name="year" required></div>
                </div>
                <div class="form-row">
                    <div class="form-group"><label for="paperLevel">Level *</label><input type="text" id="paperLevel" name="level" required></div>
                    <div class="form-group"><label for="paperSchool">School</label><input type="text" id="paperSchool" name="school"></div>
                </div>
                <div class="form-group"><label for="paperFile">File *</label><input type="file" id="paperFile" name="file_path" accept=".pdf" required></div>
                <div class="modal-footer">
                    <button type="button" class="btn-cancel" onclick="closeModal('papersModal')">Cancel</button>
                    <button type="submit" class="btn-submit">Add Paper</button>
                </div>
            </form>
        </div>
    </div>


    <?php include __DIR__ . '/partials/footer.php'; ?>
    <?php if (false) { ?>
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-graduation-cap"></i> EduBridge Uganda</h3>
                <p>Supporting quality education across Uganda by connecting students with schools, scholarships, and opportunities.</p>
                <div class="social-links">
                    <a href="https://facebook.com" title="Facebook" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <a href="https://twitter.com" title="Twitter" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="https://linkedin.com" title="LinkedIn" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    <a href="https://instagram.com" title="Instagram" target="_blank"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3>Quick Links</h3>
                <a href="#"><i class="fas fa-arrow-right"></i> About Us</a>
                <a href="#"><i class="fas fa-arrow-right"></i> Browse Schools</a>
                <a href="#"><i class="fas fa-arrow-right"></i> Find Jobs</a>
                <a href="#"><i class="fas fa-arrow-right"></i> Scholarships</a>
                <a href="#"><i class="fas fa-arrow-right"></i> Past Papers</a>
            </div>
            
            <div class="footer-section">
                <h3>Resources</h3>
                <a href="#"><i class="fas fa-arrow-right"></i> UCE Past Papers</a>
                <a href="#"><i class="fas fa-arrow-right"></i> UACE Past Papers</a>
                <a href="#"><i class="fas fa-arrow-right"></i> Study Guides</a>
                <a href="#"><i class="fas fa-arrow-right"></i> Blog & News</a>
                <a href="#"><i class="fas fa-arrow-right"></i> FAQs</a>
            </div>
            
            <div class="footer-section">
                <h3>Contact & Support</h3>
                <p><strong>Email:</strong><br><a href="mailto:admin@edubridge.ug">admin@edubridge.ug</a></p>
                <p><strong>Phone:</strong><br><a href="tel:+256700123456">+256 700 123456</a></p>
                <p><strong>Location:</strong><br>Kampala, Uganda</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <div class="footer-credit">
                Developed by <a href="https://ritebyte.vercel.app/" target="_blank" rel="noopener noreferrer">RiteByte</a>.
            </div>
            <p>&copy; 2025 EduBridge Uganda. All rights reserved.</p>
            <div class="footer-links-bottom">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Cookie Policy</a>
                <a href="#">Contact Us</a>
            </div>
        </div>
    </footer>
    <?php } ?>
</div>

<script>
    // ===== DATA ARRAYS =====
    let schoolsData = [], eventsData = [], jobsData = [], papersData = [], marketData = [];
    const schoolCategoryLabels = {
        primary: 'Primary',
        secondary: 'Secondary',
        mixed: 'Mixed',
        technical: 'Technical',
        vocational: 'Vocational',
        tahfidh: 'Tahfidh & Islamic',
        university: 'University',
        tertiary: 'Tertiary',
        kindergarten: 'Kindergarten',
        nursery: 'Nursery',
        islamic: 'Islamic',
        public: 'Public',
        private: 'Private'
    };
    const defaultSchoolCategories = ['secondary', 'primary', 'mixed', 'technical', 'vocational', 'tahfidh', 'university', 'tertiary', 'kindergarten', 'nursery'];
    let editingId = {}, editingSectionType = null;
    let mainFilter = '', mainDateStart = null, mainDateEnd = null;

    // Mock API object
    const api = {
        API_BASE_URL: 'http://localhost:5000/api',
        async getCurrentUser() {
            // Mock user for demo purposes
            return { 
                name: 'Admin User', 
                email: 'admin@edubridge.ug', 
                is_admin: true,
                role: 'admin'
            };
        },
        async createSchool(data) {
            console.log('Creating school:', data);
            // Mock success response
            return {
                success: true,
                school: {
                    id: Date.now(),
                    ...data
                }
            };
        },
        async logout() {
            console.log('Logging out');
        }
    };

    // ===== AUTHENTICATION & INITIALIZATION =====
    document.addEventListener('DOMContentLoaded', async () => {
        document.addEventListener('schoolsDataChanged', () => {
            refreshSchoolCategoryOptions();
        });
        // Initialize all data
        initializeAllData();
        refreshSchoolCategoryOptions();
        
        // Listen for all data changes
        ['schools', 'events', 'jobs', 'papers', 'market'].forEach(type => {
            document.addEventListener(`${type}DataChanged`, () => updateStatsAndCalculations());
        });
        
        setupEventListeners();
        attachHeaderInteractions();
        updateStatsAndCalculations();
        initializeFileUploadAreas();

        const schoolForm = document.getElementById('schoolForm');
        if (schoolForm) schoolForm.addEventListener('submit', (e) => handleDirectSubmit(e, 'schools'));
        const eventsForm = document.getElementById('eventsForm');
        if (eventsForm) eventsForm.addEventListener('submit', (e) => handleDirectSubmit(e, 'events'));
        const jobsForm = document.getElementById('jobsForm');
        if (jobsForm) jobsForm.addEventListener('submit', (e) => handleDirectSubmit(e, 'jobs'));
        const papersForm = document.getElementById('papersForm');
        if (papersForm) papersForm.addEventListener('submit', (e) => handleDirectSubmit(e, 'papers'));
        const marketForm = document.getElementById('marketForm');
        if (marketForm) marketForm.addEventListener('submit', (e) => handleDirectSubmit(e, 'market'));
        
        // Load initial data for all sections
        ['schools', 'events', 'jobs', 'papers', 'market'].forEach(type => {
            const forceRemote = (type === 'schools' || type === 'events' || type === 'jobs' || type === 'papers' || type === 'market');
            loadData(type, forceRemote);
        });
    });

    // ===== GLOBAL MODAL & NOTIFICATION HELPERS =====
    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('show');
        }
    }

    function openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('show');
            if (modalId === 'schoolModal') {
                const form = document.getElementById('schoolForm');
                if (form) form.reset();
                ['logoName', 'circularName', 'imagesName', 'videosName'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el) el.textContent = '';
                });
            } else if (modalId === 'eventsModal') {
                const form = document.getElementById('eventsForm');
                if (form) form.reset();
            } else if (modalId === 'jobsModal') {
                const form = document.getElementById('jobsForm');
                if (form) form.reset();
            } else if (modalId === 'marketModal') {
                const form = document.getElementById('marketForm');
                if (form) form.reset();
            }
        }
    }

    function openSchoolModal() {
        editingId['schools'] = null;
        editingSectionType = 'schools';
        const titleEl = document.getElementById('schoolModalTitle');
        if (titleEl) titleEl.textContent = 'Add New School';
        const schoolIdInput = document.getElementById('schoolId');
        if (schoolIdInput) schoolIdInput.value = '';
        openModal('schoolModal');
    }

    function showNotification(message, type = 'info') {
        const toast = document.createElement('div');
        toast.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            font-weight: 500;
            z-index: 10000;
            max-width: 400px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        `;
        
        if (type === 'success') {
            toast.style.backgroundColor = '#10b981';
            toast.style.color = 'white';
        } else if (type === 'error') {
            toast.style.backgroundColor = '#ef4444';
            toast.style.color = 'white';
        } else {
            toast.style.backgroundColor = '#3b82f6';
            toast.style.color = 'white';
        }
        
        toast.innerHTML = message;
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transition = 'opacity 0.3s';
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }

    // ===== FILE UPLOAD HANDLERS =====
    function handleFileInput(event, displayId) {
        const files = event.target.files;
        const displayElement = document.getElementById(displayId);
        if (!displayElement) return;
        
        if (files.length === 0) {
            displayElement.textContent = '';
            return;
        }

        if (files.length === 1) {
            displayElement.innerHTML = `✓ ${files[0].name} (${formatFileSize(files[0].size)})`;
        } else {
            displayElement.innerHTML = `✓ ${files.length} files selected`;
        }
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

    // Normalize school records from PHP/API to the structure the UI expects
    function normalizeSchool(row, idx = 0) {
        return {
            id: Number(row.id || row.school_id || idx + 1),
            name: row.name || row.school_name || '',
            category: row.category || row.type || '',
            district: row.district || row.location || row.city || '',
            city: row.city || row.schoolCity || row.location || '',
            location: row.location || row.schoolDistrict || row.city || '',
            country: row.country || 'Uganda',
            address: row.address || '',
            students: Number(row.students || row.student_count || 0),
            faculty: Number(row.faculty || 0),
            rating: Number(row.rating || 0),
            is_verified: Boolean(Number(row.is_verified || 0)),
            contact_email: row.contact_email || row.email || '',
            contact_phone: row.contact_phone || row.phone || '',
            description: row.description || row.address || row.location || '',
            website: row.website || row.schoolWebsite || '',
            logo: row.logo || null,
            gallery_images: row.gallery_images || null,
            gallery_videos: row.gallery_videos || null,
            upload_circular: row.upload_circular || null,
            created_at: row.created_at || null,
            updated_at: row.updated_at || null
        };
    }

    function initializeFileUploadAreas() {
        // Add click handlers for each upload input so users can see selected file names
        const fileInputs = ['schoolLogo', 'schoolCircular', 'schoolImages', 'schoolVideos'];
        fileInputs.forEach(id => {
            const input = document.getElementById(id);
            if (input) {
                input.addEventListener('change', (e) => handleFileInput(e, id + 'Name'));
            }
        });
    }

    async function handleDirectSubmit(event, type) {
        event.preventDefault();
        const form = event.target;
        const formData = new FormData(form);
        let isUpdate = false;

        if (type === 'schools') {
            const schoolIdInput = document.getElementById('schoolId');
            if (schoolIdInput && schoolIdInput.value) {
                formData.set('action', 'update');
                formData.set('school_id', schoolIdInput.value);
                isUpdate = true;
            } else {
                formData.delete('school_id');
            }
        }

        if (type === 'events') {
            const eventIdInput = document.getElementById('eventId');
            if (eventIdInput && eventIdInput.value) {
                formData.set('event_id', eventIdInput.value);
                isUpdate = true;
            } else {
                formData.delete('event_id');
            }
        }

        if (type === 'jobs') {
            const jobIdInput = document.getElementById('jobId');
            if (jobIdInput && jobIdInput.value) {
                formData.set('job_id', jobIdInput.value);
                isUpdate = true;
            } else {
                formData.delete('job_id');
            }
        }

        if (type === 'papers') {
            const paperIdInput = document.getElementById('paperId');
            if (paperIdInput && paperIdInput.value) {
                formData.set('paper_id', paperIdInput.value);
                // File is only required for create; backend keeps existing file_path on update.
                isUpdate = true;
            } else {
                formData.delete('paper_id');
            }
        }

        if (type === 'market') {
            const itemIdInput = document.getElementById('marketItemId');
            if (itemIdInput && itemIdInput.value) {
                formData.set('item_id', itemIdInput.value);
                isUpdate = true;
            } else {
                formData.delete('item_id');
            }
        }

        try {
            const res = await fetch('connect.php', { method: 'POST', body: formData });
            let payload = null;
            try {
                payload = await res.json();
            } catch (err) {
                console.warn(`Unable to parse JSON for ${type}:`, err);
            }

            if (!res.ok) {
                throw new Error(payload?.error || `HTTP ${res.status}`);
            }

            if (type === 'schools') {
                if (!payload?.success) {
                    throw new Error(payload?.error || 'School save failed');
                }
                await loadData('schools', true);
                showAlert(type, isUpdate ? 'School updated!' : 'School saved!', 'success');
            } else if (type === 'events') {
                await loadData('events', true);
                showAlert(type, isUpdate ? 'Event updated!' : 'Event saved!', 'success');
            } else if (type === 'jobs') {
                await loadData('jobs', true);
                showAlert(type, isUpdate ? 'Job updated!' : 'Job saved!', 'success');
            } else if (type === 'papers') {
                await loadData('papers', true);
                showAlert(type, isUpdate ? 'Paper updated!' : 'Paper saved!', 'success');
            } else if (type === 'market') {
                await loadData('market', true);
                showAlert(type, isUpdate ? 'Market item updated!' : 'Market item saved!', 'success');
            }
        } catch (error) {
            console.error(`Error submitting ${type}:`, error);
            showAlert(type, `Failed to save ${type.slice(0,-1)}. ${error.message}`, 'danger');
        }

        form.reset();
        const schoolIdInput = document.getElementById('schoolId');
        if (schoolIdInput) schoolIdInput.value = '';
        const eventIdInput = document.getElementById('eventId');
        if (eventIdInput) eventIdInput.value = '';
        const jobIdInput = document.getElementById('jobId');
        if (jobIdInput) jobIdInput.value = '';
        const paperIdInput = document.getElementById('paperId');
        if (paperIdInput) paperIdInput.value = '';
        const marketItemIdInput = document.getElementById('marketItemId');
        if (marketItemIdInput) marketItemIdInput.value = '';
        ['logoName', 'circularName', 'imagesName', 'videosName'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.textContent = '';
        });
        if (type === 'schools') closeModal('schoolModal');
        if (type === 'events') closeModal('eventsModal');
        if (type === 'jobs') closeModal('jobsModal');
        if (type === 'papers') closeModal('papersModal');
        if (type === 'market') closeModal('marketModal');
    }

    async function deleteSchoolFromDB(id) {
        const params = new URLSearchParams();
        params.set('action', 'delete');
        params.set('school_id', id);
        const res = await fetch('connect.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: params.toString()
        });
        const payload = await res.json();
        if (!res.ok) {
            throw new Error(payload?.error || 'Delete failed');
        }
        return payload;
    }

    // ===== UNIVERSAL INITIALIZATION =====
    function initializeAllData() {
        initializeData('schools', [
            {
                id: 1,
                name: "Nile View Secondary School",
                district: "Jinja District",
                city: "Jinja",
                category: "Secondary",
                students: 820,
                contact_email: "admissions@nileview.sc.ug",
                contact_phone: "+256 702 111222",
                description: "A private secondary school with a strong STEM and arts curriculum serving Eastern Uganda.",
                website: "https://nileview.sc.ug",
                location: "Nile View Road, Jinja",
                faculty: 42,
                type: "private"
            },
            {
                id: 2,
                name: "EastBridge Primary Academy",
                district: "Nakawa",
                city: "Kampala",
                category: "Primary",
                students: 540,
                contact_email: "info@eastbridgeprimary.ug",
                contact_phone: "+256 701 555444",
                description: "Community-first primary school combining literacy, numeracy and creative arts for Kampala families.",
                website: "https://eastbridgeprimary.ug",
                location: "Kyambogo Road, Kampala",
                faculty: 26,
                type: "public"
            }
        ]);
        initializeData('events', []);
        initializeData('jobs', []);
        initializeData('papers', [
            { id:1, subject:"Mathematics", year:2024, level:"UCE", school:"Kampala High", file_path:"uploads/past_papers/Math_UCE_2024.pdf" },
            { id:2, subject:"English", year:2024, level:"UACE", school:"Jinja College", file_path:"uploads/past_papers/English_UACE_2024.pdf" }
        ]);
        initializeData('market', []);
    }

    function initializeData(type, defaults) {
        try {
            const stored = localStorage.getItem(`edubridge_${type}`);
            const data = stored ? JSON.parse(stored) : defaults;
            setDataArrayByType(type, data);
            saveDataToStorage(type);
        } catch (error) {
            console.error(`Error initializing ${type}:`, error);
            setDataArrayByType(type, defaults || []);
        }
    }

    function getDataArrayByType(type) {
        if (type === 'schools') return schoolsData;
        if (type === 'events') return eventsData;
        if (type === 'jobs') return jobsData;
        if (type === 'papers') return papersData;
        if (type === 'market') return marketData;
        return [];
    }

    function setDataArrayByType(type, data) {
        const arr = Array.isArray(data) ? data : [];
        if (type === 'schools') schoolsData = arr;
        else if (type === 'events') eventsData = arr;
        else if (type === 'jobs') jobsData = arr;
        else if (type === 'papers') papersData = arr;
        else if (type === 'market') marketData = arr;
    }

    function saveDataToStorage(type) {
        try {
            const data = getDataArrayByType(type);
            localStorage.setItem(`edubridge_${type}`, JSON.stringify(data));
            document.dispatchEvent(new CustomEvent(`${type}DataChanged`, { detail: { data } }));
        } catch (error) {
            console.error(`Error saving ${type}:`, error);
        }
    }

    // ===== UNIVERSAL CRUD FUNCTIONS =====
    async function loadData(type, forceRemote = false) {
        // Pull fresh data from PHP for DB-backed types
        if (['schools', 'events', 'jobs', 'papers', 'market'].includes(type)) {
            try {
                const res = await fetch(`connect.php?type=${type}`, { cache: 'no-store' });
                if (res.ok) {
                    const payload = await res.json();
                    const records = payload[type] || [];
                    if (type === 'schools') {
                        schoolsData = records.map((r, idx) => normalizeSchool(r, idx));
                        refreshSchoolCategoryOptions();
                    } else if (type === 'events') {
                        eventsData = records.map(r => ({
                            id: Number(r.event_id || r.id || 0),
                            name: r.event_name || '',
                            description: r.event_description || '',
                            date: r.event_date || '',
                            start_time: r.start_time || '',
                            end_time: r.end_time || '',
                            location: r.location || '',
                            venue: r.venue || '',
                            district: r.district || '',
                            country: r.country || 'Uganda',
                            organizer_email: r.organizer_email || '',
                            organizer_phone: r.organizer_phone || '',
                            event_image: r.event_image || '',
                            status: r.status || 'upcoming',
                            created_at: r.created_at || null,
                            updated_at: r.updated_at || null
                        }));
                    } else if (type === 'jobs') {
                        jobsData = records.map(r => ({
                            id: Number(r.job_id || r.id || 0),
                            title: r.job_title || '',
                            organization: r.organization || '',
                            location: r.location || '',
                            district: r.district || '',
                            country: r.country || 'Uganda',
                            salary_period: r.salary_period || 'monthly',
                            experience_level: r.experience_level || '',
                            education_level: r.education_level || '',
                            application_deadline: r.application_deadline || '',
                            contact_person: r.contact_person || '',
                            contact_email: r.contact_email || '',
                            contact_phone: r.contact_phone || '',
                            application_url: r.application_url || '',
                            job_image: r.job_image || '',
                            status: r.status || 'open',
                            created_at: r.created_at || null,
                            updated_at: r.updated_at || null
                        }));
                    } else if (type === 'papers') {
                        papersData = records.map(r => ({
                            id: Number(r.paper_id || r.id || 0),
                            subject: r.subject || '',
                            year: Number(r.year || 0),
                            level: r.level || '',
                            school: r.school || '',
                            file_path: r.file_path || '',
                            created_at: r.created_at || null,
                            updated_at: r.updated_at || null
                        }));
                    } else if (type === 'market') {
                        marketData = records.map(r => ({
                            id: Number(r.item_id || r.id || 0),
                            product_name: r.product_name || '',
                            product_description: r.product_description || '',
                            category: r.category || '',
                            price: r.price || 0,
                            currency: r.currency || 'UGX',
                            stock_qty: r.stock_qty === null || r.stock_qty === undefined ? '' : String(r.stock_qty),
                            product_image: r.product_image || '',
                            status: r.status || 'available',
                            created_at: r.created_at || null,
                            updated_at: r.updated_at || null
                        }));
                    }
                    saveDataToStorage(type);
                }
            } catch (error) {
                console.warn(`Using cached data for ${type}:`, error);
            }
        }

        if (!forceRemote) {
            const cached = localStorage.getItem(`edubridge_${type}`);
            if (cached) {
                setDataArrayByType(type, JSON.parse(cached));
            }
        }

        renderTable(type);
    }

    function renderTable(type) {
        const tbody = document.getElementById(`${type}TableBody`);
        if (!tbody) return;
        
        let data;
        if (type === 'schools') data = schoolsData;
        else if (type === 'events') data = eventsData;
        else if (type === 'jobs') data = jobsData;
       else if (type === 'papers') data = papersData;
        else if (type === 'market') data = marketData;
       
        const colspan = (type === 'market') ? 8 : 6;
        
        // Apply global filters (search text)
        const filterText = (mainFilter || '').toLowerCase().trim();

        let filtered = Array.isArray(data) ? data.slice() : [];
        if (filterText) {
            filtered = filtered.filter(item => JSON.stringify(item).toLowerCase().includes(filterText));
        }

        if (filtered.length === 0) {
            tbody.innerHTML = `<tr><td colspan="${colspan}" style="text-align: center; padding: 40px; color: #999;">No ${type} matched</td></tr>`;
            return;
        }

        if (type === 'schools') {
            tbody.innerHTML = filtered.map(item => {
                const safeId = JSON.stringify(item.id);
                const district = item.district || item.location || '&mdash;';
                return `<tr><td><strong>${item.name}</strong></td><td>${item.category || '&mdash;'}</td><td>${district}</td><td>${item.students || 0}</td><td>${item.contact_email || 'N/A'}</td><td><button class="btn-edit-table" onclick="editItem(${safeId}, 'schools')"><i class="fas fa-edit"></i></button><button class="btn-delete-table" onclick="deleteItem(${safeId}, 'schools')"><i class="fas fa-trash"></i></button></td></tr>`;
            }).join('');
        } else if (type === 'events') {
            tbody.innerHTML = filtered.map(item => {
                const safeId = JSON.stringify(item.id);
                const timeText = [item.start_time, item.end_time].filter(Boolean).join(' - ') || '&mdash;';
                const locText = item.location || item.venue || item.district || '&mdash;';
                return `<tr><td><strong>${item.name}</strong></td><td>${item.date || '&mdash;'}</td><td>${timeText}</td><td>${locText}</td><td>${item.status || 'upcoming'}</td><td><button class="btn-edit-table" onclick="editItem(${safeId}, 'events')"><i class="fas fa-edit"></i></button><button class="btn-delete-table" onclick="deleteItem(${safeId}, 'events')"><i class="fas fa-trash"></i></button></td></tr>`;
            }).join('');
        } else if (type === 'jobs') {
            tbody.innerHTML = filtered.map(item => {
                const safeId = JSON.stringify(item.id);
                const locText = item.location || item.district || '&mdash;';
                return `<tr><td><strong>${item.title}</strong></td><td>${item.organization || '&mdash;'}</td><td>${locText}</td><td>${item.application_deadline || '&mdash;'}</td><td>${item.status || 'open'}</td><td><button class="btn-edit-table" onclick="editItem(${safeId}, 'jobs')"><i class="fas fa-edit"></i></button><button class="btn-delete-table" onclick="deleteItem(${safeId}, 'jobs')"><i class="fas fa-trash"></i></button></td></tr>`;
            }).join('');
        } else if (type === 'market') {
            tbody.innerHTML = filtered.map(item => {
                const safeId = JSON.stringify(item.id);
                const category = item.category || '&mdash;';
                const price = `${item.currency || 'UGX'} ${Number(item.price || 0).toLocaleString()}`;
                const stock = (item.stock_qty === '' || item.stock_qty === null || item.stock_qty === undefined) ? '&mdash;' : item.stock_qty;
                const status = item.status || 'available';
                return `<tr><td><strong>${item.product_name || '&mdash;'}</strong></td><td>${category}</td><td>${price}</td><td>${stock}</td><td>${status}</td><td><button class="btn-edit-table" onclick="editItem(${safeId}, 'market')"><i class="fas fa-edit"></i></button><button class="btn-delete-table" onclick="deleteItem(${safeId}, 'market')"><i class="fas fa-trash"></i></button></td></tr>`;
            }).join('');
        } else if (type === 'papers') {
            tbody.innerHTML = filtered.map(item => {
                const safeId = JSON.stringify(item.id);
                const fileText = item.file_path || '&mdash;';
                return `<tr><td>${item.subject || '&mdash;'}</td><td>${item.year || '&mdash;'}</td><td>${item.level || '&mdash;'}</td><td>${item.school || 'N/A'}</td><td>${fileText}</td><td><button class="btn-edit-table" onclick="editItem(${safeId}, 'papers')"><i class="fas fa-edit"></i></button><button class="btn-delete-table" onclick="deleteItem(${safeId}, 'papers')"><i class="fas fa-trash"></i></button></td></tr>`;
            }).join('');
        } 
    }

    function formatSchoolCategoryLabel(value) {
        if (!value) return '';
        const normalized = value.toString().trim().toLowerCase();
        if (!normalized) return '';
        if (schoolCategoryLabels[normalized]) return schoolCategoryLabels[normalized];
        return normalized
            .split(/[-_]/)
            .map(part => part.charAt(0).toUpperCase() + part.slice(1))
            .join(' ');
    }

    function refreshSchoolCategoryOptions() {
        const select = document.getElementById('schoolCategory');
        if (!select) return;
        const currentValue = select.value || '';
        const normalizedValues = Array.from(new Set(
            schoolsData
                .map(item => (item.category || '').toString().trim().toLowerCase())
                .filter(Boolean)
        ));
        const orderedCategories = [...defaultSchoolCategories];
        normalizedValues.forEach(cat => {
            if (!orderedCategories.includes(cat)) {
                orderedCategories.push(cat);
            }
        });

        select.innerHTML = '';
        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = 'Category';
        placeholder.disabled = true;
        placeholder.selected = !currentValue;
        select.appendChild(placeholder);

        orderedCategories.forEach(cat => {
            const option = document.createElement('option');
            option.value = cat;
            option.textContent = formatSchoolCategoryLabel(cat);
            if (currentValue && currentValue.toLowerCase() === cat.toLowerCase()) {
                option.selected = true;
            }
            select.appendChild(option);
        });

        if (currentValue) {
            const match = Array.from(select.options).find(opt => opt.value.toLowerCase() === currentValue.toLowerCase());
            if (match) {
                match.selected = true;
            }
        } else {
            select.value = '';
        }
    }
    function openSectionModal(type) {
        editingId[type] = null;
        editingSectionType = type;
        
        if (type === 'schools') {
            openSchoolModal();
        } else if (type === 'events') {
            openModal('eventsModal');
            document.getElementById('eventsForm').reset();
        } else if (type === 'jobs') {
            openModal('jobsModal');
            document.getElementById('jobsForm').reset();
        } else if (type === 'papers') {
            openModal('papersModal');
            document.getElementById('papersForm').reset();
        } else if (type === 'market') {
            openModal('marketModal');
            document.getElementById('marketForm').reset();
        } 
    }

    // Market items are global (not tied to a school) after removing school_id from the DB.

    function editItem(id, type) {
        let item;
        if (type === 'schools') item = schoolsData.find(i => i.id === id);
        else if (type === 'events') item = eventsData.find(i => i.id === id);
        else if (type === 'jobs') item = jobsData.find(i => i.id === id);
        else if (type === 'papers') item = papersData.find(i => i.id === id);
        else if (type === 'market') item = marketData.find(i => i.id === id);
       
        
        if (!item) return;
        editingId[type] = id;
        editingSectionType = type;
        
        // Update modal title for schools
        if (type === 'schools') {
            const titleEl = document.getElementById('schoolModalTitle');
            if (titleEl) titleEl.textContent = 'Edit School';
            populateForm(type, item);
            openModal('schoolModal');
        } else if (type === 'events') {
            populateForm(type, item);
            openModal('eventsModal');
        } else if (type === 'jobs') {
            populateForm(type, item);
            openModal('jobsModal');
        
        } else if (type === 'papers') {
            populateForm(type, item);
            openModal('papersModal');
        } else if (type === 'market') {
            populateForm(type, item);
            openModal('marketModal');
        }
    }

    function populateForm(type, item) {
        const setSelectValue = (el, value) => {
            if (!el) return;
            const match = Array.from(el.options).find(opt => opt.value.toLowerCase() === String(value || '').toLowerCase());
            el.value = match ? match.value : '';
        };
        
        if (type === 'schools') {
            const schoolIdInput = document.getElementById('schoolId');
            if (schoolIdInput) schoolIdInput.value = item.id || '';
            document.getElementById('schoolName').value = item.name || '';
            setSelectValue(document.getElementById('schoolCategory'), item.category);
            document.getElementById('schoolCity').value = item.city || item.district || '';
            document.getElementById('schoolDistrict').value = item.district || item.location || '';
            document.getElementById('schoolCountry').value = item.country || 'Uganda';
            document.getElementById('schoolAddress').value = item.address || '';
            document.getElementById('schoolStudents').value = item.students || '';
            document.getElementById('schoolFaculty').value = item.faculty || '';
            document.getElementById('schoolRating').value = item.rating || '';
            document.getElementById('schoolWebsite').value = item.website || '';
            document.getElementById('schoolEmail').value = item.contact_email || '';
            document.getElementById('schoolPhone').value = item.contact_phone || '';
            document.getElementById('schoolDescription').value = item.description || '';
            document.getElementById('schoolVerified').checked = Boolean(item.is_verified);
        } else if (type === 'events') {
            const eventIdInput = document.getElementById('eventId');
            if (eventIdInput) eventIdInput.value = item.id || '';
            document.getElementById('eventName').value = item.name || '';
            document.getElementById('eventDate').value = item.date || '';
            document.getElementById('eventStartTime').value = item.start_time || '';
            document.getElementById('eventEndTime').value = item.end_time || '';
            document.getElementById('eventDescription').value = item.description || '';
            document.getElementById('eventLocation').value = item.location || '';
            document.getElementById('eventVenue').value = item.venue || '';
            document.getElementById('eventDistrict').value = item.district || '';
            document.getElementById('eventCountry').value = item.country || 'Uganda';
            document.getElementById('eventOrganizerEmail').value = item.organizer_email || '';
            document.getElementById('eventOrganizerPhone').value = item.organizer_phone || '';
            const statusEl = document.getElementById('eventStatus');
            if (statusEl) statusEl.value = item.status || 'upcoming';
        } else if (type === 'jobs') {
            const jobIdInput = document.getElementById('jobId');
            if (jobIdInput) jobIdInput.value = item.id || '';
            document.getElementById('jobTitle').value = item.title || '';
            document.getElementById('jobOrganization').value = item.organization || '';
            document.getElementById('jobLocation').value = item.location || '';
            document.getElementById('jobDistrict').value = item.district || '';
            document.getElementById('jobCountry').value = item.country || 'Uganda';
            const salaryPeriodEl = document.getElementById('jobSalaryPeriod');
            if (salaryPeriodEl) salaryPeriodEl.value = item.salary_period || 'monthly';
            document.getElementById('jobExperienceLevel').value = item.experience_level || '';
            document.getElementById('jobEducationLevel').value = item.education_level || '';
            document.getElementById('jobDeadline').value = item.application_deadline || '';
            const jobStatusEl = document.getElementById('jobStatus');
            if (jobStatusEl) jobStatusEl.value = item.status || 'open';
            document.getElementById('jobContactPerson').value = item.contact_person || '';
            document.getElementById('jobContactEmail').value = item.contact_email || '';
            document.getElementById('jobContactPhone').value = item.contact_phone || '';
            document.getElementById('jobApplicationUrl').value = item.application_url || '';
        
        } else if (type === 'papers') {
            const paperIdInput = document.getElementById('paperId');
            if (paperIdInput) paperIdInput.value = item.id || '';
            document.getElementById('paperSubject').value = item.subject || '';
            document.getElementById('paperYear').value = item.year || '';
            document.getElementById('paperLevel').value = item.level || '';
            document.getElementById('paperSchool').value = item.school || '';
        } else if (type === 'market') {
            const itemIdInput = document.getElementById('marketItemId');
            if (itemIdInput) itemIdInput.value = item.id || '';
            document.getElementById('marketProductName').value = item.product_name || '';
            document.getElementById('marketCategory').value = item.category || '';
            document.getElementById('marketPrice').value = item.price ?? '';
            document.getElementById('marketCurrency').value = item.currency || 'UGX';
            document.getElementById('marketStockQty').value = item.stock_qty ?? '';
            const st = document.getElementById('marketStatus');
            if (st) st.value = item.status || 'available';
            document.getElementById('marketDescription').value = item.product_description || '';
        }
    }

    async function handleSubmit(event, type) {
        event.preventDefault();
        
        const data = {};
        
      if (type === 'papers') {
            data.subject = document.getElementById('paperSubject').value;
            data.year = parseInt(document.getElementById('paperYear').value) || new Date().getFullYear();
            data.level = document.getElementById('paperLevel').value;
            data.school = document.getElementById('paperSchool').value;
            data.file = document.getElementById('paperFile').value;
       
        }

        const id = editingId[type];
        let dataArray;
        if (type === 'papers') dataArray = papersData;

        
        if (id) {
            const idx = dataArray.findIndex(i => i.id === id);
            if (idx >= 0) {
                dataArray[idx] = { ...dataArray[idx], ...data, id };
                showAlert(type, `${type.slice(0,-1)} updated!`, 'success');
            }
        } else {
            const newId = Math.max(...dataArray.map(i => i.id || 0), 0) + 1;
            const newItem = { id: newId, ...data };
            dataArray.push(newItem);
            showAlert(type, `${type.slice(0,-1)} added!`, 'success');
        }
        
        saveDataToStorage(type);
        renderTable(type);
        
        let modalId;

         if (type === 'papers') modalId = 'papersModal';
       
        
        closeModal(modalId);
    }

    async function deleteItem(id, type) {
        if (!confirm(`Delete this ${type.slice(0,-1)}?`)) return;
        
        if (type === 'schools') {
            try {
                await deleteSchoolFromDB(id);
                await loadData('schools', true);
                showAlert(type, 'School deleted!', 'success');
            } catch (error) {
                showAlert(type, `Failed to delete school. ${error.message}`, 'danger');
            }
            return;
        }

        try {
            const params = new URLSearchParams();
            if (type === 'events') {
                params.set('action', 'delete_event');
                params.set('event_id', id);
            } else if (type === 'jobs') {
                params.set('action', 'delete_job');
                params.set('job_id', id);
            } else if (type === 'papers') {
                params.set('action', 'delete_paper');
                params.set('paper_id', id);
            } else if (type === 'market') {
                params.set('action', 'delete_market_item');
                params.set('item_id', id);
            } else {
                return;
            }

            const res = await fetch('connect.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: params.toString()
            });
            const payload = await res.json();
            if (!res.ok) {
                throw new Error(payload?.error || `HTTP ${res.status}`);
            }

            await loadData(type, true);
            showAlert(type, `${type.slice(0,-1)} deleted!`, 'success');
        } catch (error) {
            showAlert(type, `Failed to delete ${type.slice(0,-1)}. ${error.message}`, 'danger');
        }
    }

    function showAlert(section, message, type) {
        const alertDiv = document.getElementById(`${section}Alert`);
        if (!alertDiv) return;
        const alert = document.createElement('div');
        alert.className = `alert alert-${type}`;
        alert.innerHTML = message;
        alertDiv.innerHTML = '';
        alertDiv.appendChild(alert);
        setTimeout(() => alert.remove(), 4000);
    }

    // ===== EVENT LISTENERS & UI =====
    function setupEventListeners() {
        // Navigation
        document.querySelectorAll('.nav-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const section = link.dataset.section;
                document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));
                link.classList.add('active');
                document.querySelectorAll('.section-content').forEach(c => c.classList.remove('active'));
                const target = document.getElementById(`${section}-section`);
                if (target) target.classList.add('active');
                document.getElementById('headerTitle').textContent = section.charAt(0).toUpperCase() + section.slice(1);
            });
        });

        // Add buttons
        const addSchoolBtn = document.getElementById('addSchoolBtn');
        if (addSchoolBtn) addSchoolBtn.addEventListener('click', () => openSectionModal('schools'));
        
        const addEventBtn = document.getElementById('addEventBtn');
        if (addEventBtn) addEventBtn.addEventListener('click', () => openSectionModal('events'));
        
        const addJobBtn = document.getElementById('addJobBtn');
        if (addJobBtn) addJobBtn.addEventListener('click', () => openSectionModal('jobs'));
        
        const addBursaryBtn = document.getElementById('addBursaryBtn');
        if (addBursaryBtn) addBursaryBtn.addEventListener('click', () => openSectionModal('bursaries'));
        
        const addAgentBtn = document.getElementById('addAgentBtn');
        if (addAgentBtn) addAgentBtn.addEventListener('click', () => openSectionModal('agents'));
        
        const addPaperBtn = document.getElementById('addPaperBtn');
        if (addPaperBtn) addPaperBtn.addEventListener('click', () => openSectionModal('papers'));

        const addMarketBtn = document.getElementById('addMarketBtn');
        if (addMarketBtn) addMarketBtn.addEventListener('click', () => openSectionModal('market'));
        
        const addSuggestionBtn = document.getElementById('addSuggestionBtn');
        if (addSuggestionBtn) addSuggestionBtn.addEventListener('click', () => openSectionModal('suggestions'));
        
        const addUserBtn = document.getElementById('addUserBtn');
        if (addUserBtn) addUserBtn.addEventListener('click', () => openSectionModal('users'));

        // Refresh
        const refreshBtn = document.getElementById('refreshBtn');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', async () => {
                const types = ['schools', 'events', 'jobs', 'papers', 'market'];
                try {
                    await Promise.all(types.map(t => loadData(t, true)));
                    updateStatsAndCalculations();
                    showAlert('schools', 'Dashboard refreshed from database', 'success');
                } catch (e) {
                    console.error('Refresh failed', e);
                    showAlert('schools', 'Failed to refresh from database', 'danger');
                }
            });
        }

        // Logout
        const logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', async () => {
                if (confirm('Logout?')) {
                    window.location.href = 'auth/login.php';
                }
            });
        }
    }

    // Header interactions: search, date filters, view toggle
    function attachHeaderInteractions() {
        mainFilter = '';
        mainDateStart = null;
        mainDateEnd = null;

        const search = document.getElementById('globalSearch');
        const clear = document.getElementById('clearSearch');
        const dateStart = document.getElementById('dateStart');
        const dateEnd = document.getElementById('dateEnd');
        const viewCompact = document.getElementById('viewCompact');
        const viewExpanded = document.getElementById('viewExpanded');

        if (search) {
            let t;
            search.addEventListener('input', (e) => {
                if (clear) {
                    clear.style.display = e.target.value ? 'block' : 'none';
                }
                mainFilter = e.target.value;
                clearTimeout(t);
                t = setTimeout(() => applyMainFilters(), 300);
            });
        }
        
        if (clear) {
            clear.addEventListener('click', () => { 
                if (search) search.value = ''; 
                mainFilter = ''; 
                applyMainFilters(); 
            });
        }

        if (dateStart) {
            dateStart.addEventListener('change', (e) => {
                mainDateStart = e.target.value ? new Date(e.target.value + 'T00:00:00') : null;
                applyMainFilters();
            });
        }
        if (dateEnd) {
            dateEnd.addEventListener('change', (e) => {
                mainDateEnd = e.target.value ? new Date(e.target.value + 'T23:59:59') : null;
                applyMainFilters();
            });
        }

        if (viewCompact && viewExpanded) {
            viewCompact.addEventListener('click', () => { 
                viewCompact.classList.add('active'); 
                viewExpanded.classList.remove('active'); 
                document.body.classList.add('compact'); 
            });
            viewExpanded.addEventListener('click', () => { 
                viewExpanded.classList.add('active'); 
                viewCompact.classList.remove('active'); 
                document.body.classList.remove('compact'); 
            });
        }
    }

    function applyMainFilters() {
        const active = document.querySelector('.section-content.active');
        if (!active) return;
        const id = active.id;
        const type = id ? id.replace('-section','') : null;
        if (type) renderTable(type);
        animateStatCards();
        updateStatsAndCalculations();
    }

    function animateStatCards() {
        document.querySelectorAll('.stat-value').forEach(el => {
            el.classList.add('pop');
            setTimeout(() => el.classList.remove('pop'), 650);
        });
    }

    // ===== DASHBOARD STATS =====
    function updateStatsAndCalculations() {
        // Parse DB timestamps safely (MariaDB "YYYY-MM-DD HH:MM:SS")
        const parseDbTs = (ts) => {
            const s = (ts || '').toString().trim();
            if (!s) return null;
            const iso = s.includes('T') ? s : s.replace(' ', 'T');
            const d = new Date(iso);
            return Number.isNaN(d.getTime()) ? null : d;
        };

        const pctChange = (current, previous) => {
            const prev = Number(previous || 0);
            const cur = Number(current || 0);
            if (prev <= 0 && cur <= 0) return 0;
            if (prev <= 0) return 100;
            return ((cur - prev) / prev) * 100;
        };

        const setChangeEl = (el, pct) => {
            if (!el) return;
            const p = Number(pct || 0);
            const up = p >= 0;
            const icon = up ? 'fa-arrow-up' : 'fa-arrow-down';
            const val = `${up ? '+' : ''}${p.toFixed(1)}%`;
            el.style.color = up ? '#10b981' : '#ef4444';
            el.innerHTML = `<i class="fas ${icon}"></i> ${val}`;
        };

        const now = new Date();
        const rangeEnd = now;
        const rangeStart = new Date(now);
        rangeStart.setDate(rangeStart.getDate() - 30);
        const prevEnd = new Date(rangeStart);
        const prevStart = new Date(rangeStart);
        prevStart.setDate(prevStart.getDate() - 30);

        const countInRange = (arr, dateGetter, from, to) => {
            const a = Array.isArray(arr) ? arr : [];
            let c = 0;
            for (const it of a) {
                const d = dateGetter(it);
                if (!d) continue;
                if (d >= from && d <= to) c++;
            }
            return c;
        };

        // Compute core metrics
        const totalSchools = (schoolsData || []).length;
        const totalStudents = (schoolsData || []).reduce((a,s) => a + (s.students || 0), 0);
        const avgStudents = totalSchools > 0 ? Math.round(totalStudents / totalSchools) : 0;

        const totalEvents = (eventsData || []).length;
        const totalJobs = (jobsData || []).length;
        const totalPapers = (papersData || []).length;
        const totalMarket = (marketData || []).length;

        // Change % (last 30 days vs previous 30 days) from created_at
        const schoolsNew30 = countInRange(schoolsData, (s) => parseDbTs(s?.created_at), rangeStart, rangeEnd);
        const schoolsPrev30 = countInRange(schoolsData, (s) => parseDbTs(s?.created_at), prevStart, prevEnd);
        const eventsNew30 = countInRange(eventsData, (e) => parseDbTs(e?.created_at) || (e?.date ? new Date(String(e.date)) : null), rangeStart, rangeEnd);
        const eventsPrev30 = countInRange(eventsData, (e) => parseDbTs(e?.created_at) || (e?.date ? new Date(String(e.date)) : null), prevStart, prevEnd);
        const jobsNew30 = countInRange(jobsData, (j) => parseDbTs(j?.created_at), rangeStart, rangeEnd);
        const jobsPrev30 = countInRange(jobsData, (j) => parseDbTs(j?.created_at), prevStart, prevEnd);
        const papersNew30 = countInRange(papersData, (p) => parseDbTs(p?.created_at), rangeStart, rangeEnd);
        const papersPrev30 = countInRange(papersData, (p) => parseDbTs(p?.created_at), prevStart, prevEnd);
        const marketNew30 = countInRange(marketData, (m) => parseDbTs(m?.created_at), rangeStart, rangeEnd);
        const marketPrev30 = countInRange(marketData, (m) => parseDbTs(m?.created_at), prevStart, prevEnd);

        // Upcoming events within 30 days (by event date)
        const in30 = new Date(); 
        in30.setDate(now.getDate() + 30);
        const upcomingEvents = (eventsData || []).filter(ev => {
            if (!ev || !ev.date) return false;
            const d = new Date(ev.date);
            return d >= now && d <= in30;
        }).length;

        // Schools verification breakdown
        const approved = (schoolsData || []).filter(s => Boolean(s?.is_verified)).length;
        const pending = totalSchools - approved;
        const featured = (schoolsData || []).filter(s => Number(s?.rating || 0) >= 4.5).length;

        // Most common "district" (fallback to city/location)
        const freq = new Map();
        (schoolsData || []).forEach(s => {
            const key = (s?.district || s?.city || s?.location || '').toString().trim();
            if (!key) return;
            freq.set(key, (freq.get(key) || 0) + 1);
        });
        let topCategory = 'N/A';
        let topCount = 0;
        for (const [k, v] of freq.entries()) {
            if (v > topCount) { topCount = v; topCategory = k; }
        }

        // Update DOM elements
        const totalSchoolsEl = document.getElementById('totalSchools');
        if (totalSchoolsEl) totalSchoolsEl.innerText = totalSchools;
        
        const totalStudentsEl = document.getElementById('totalStudents');
        if (totalStudentsEl) totalStudentsEl.innerText = totalStudents.toLocaleString();
        
        const avgStudentsEl = document.getElementById('avgStudents');
        if (avgStudentsEl) avgStudentsEl.innerText = avgStudents.toLocaleString();
        
        const pendingEl = document.getElementById('pendingSchools');
        if (pendingEl) pendingEl.innerText = pending.toLocaleString();
        const approvedEl = document.getElementById('approvedSchools');
        if (approvedEl) approvedEl.innerText = approved.toLocaleString();
        const featuredEl = document.getElementById('featuredSchools');
        if (featuredEl) featuredEl.innerText = featured.toLocaleString();

        const topCategoryEl = document.getElementById('topCategory');
        if (topCategoryEl) topCategoryEl.innerText = topCategory;

        const growthRateEl = document.getElementById('growthRate');
        if (growthRateEl) {
            const g = pctChange(schoolsNew30, schoolsPrev30);
            growthRateEl.innerText = `${g.toFixed(1)}%`;
        }

        // Stats grid
        const dashSchoolsCount = document.getElementById('dashSchoolsCount');
        if (dashSchoolsCount) dashSchoolsCount.innerText = totalSchools.toLocaleString();
        setChangeEl(document.getElementById('dashSchoolsChange'), pctChange(schoolsNew30, schoolsPrev30));

        const dashJobsCount = document.getElementById('dashJobsCount');
        if (dashJobsCount) dashJobsCount.innerText = totalJobs.toLocaleString();
        setChangeEl(document.getElementById('dashJobsChange'), pctChange(jobsNew30, jobsPrev30));

        const dashEventsCount = document.getElementById('dashEventsCount');
        if (dashEventsCount) dashEventsCount.innerText = totalEvents.toLocaleString();
        setChangeEl(document.getElementById('dashEventsChange'), pctChange(eventsNew30, eventsPrev30));

        const dashPapersCount = document.getElementById('dashPapersCount');
        if (dashPapersCount) dashPapersCount.innerText = totalPapers.toLocaleString();
        setChangeEl(document.getElementById('dashPapersChange'), pctChange(papersNew30, papersPrev30));

        const dashMarketCount = document.getElementById('dashMarketCount');
        if (dashMarketCount) dashMarketCount.innerText = totalMarket.toLocaleString();
        setChangeEl(document.getElementById('dashMarketChange'), pctChange(marketNew30, marketPrev30));

        // Recent activities (latest created records)
        const recentWrap = document.getElementById('recentActivitiesList');
        if (recentWrap) {
            const items = [];
            (schoolsData || []).forEach(s => {
                const d = parseDbTs(s?.created_at);
                if (!d) return;
                items.push({ t: d, icon: 'fa-school', color: '#10b981', label: `New school: ${s.name || 'School'}` });
            });
            (eventsData || []).forEach(e => {
                const d = parseDbTs(e?.created_at);
                if (!d) return;
                items.push({ t: d, icon: 'fa-calendar', color: '#3b82f6', label: `Event added: ${e.name || 'Event'}` });
            });
            (jobsData || []).forEach(j => {
                const d = parseDbTs(j?.created_at);
                if (!d) return;
                items.push({ t: d, icon: 'fa-briefcase', color: '#ef4444', label: `Job posted: ${j.title || 'Job'}` });
            });
            (papersData || []).forEach(p => {
                const d = parseDbTs(p?.created_at);
                if (!d) return;
                items.push({ t: d, icon: 'fa-file-pdf', color: '#0ea5e9', label: `Paper uploaded: ${p.subject || 'Paper'} (${p.year || ''})` });
            });
            (marketData || []).forEach(m => {
                const d = parseDbTs(m?.created_at);
                if (!d) return;
                items.push({ t: d, icon: 'fa-store', color: '#f59e0b', label: `Market item: ${m.product_name || 'Item'}` });
            });

            items.sort((a, b) => b.t.getTime() - a.t.getTime());
            const top = items.slice(0, 10);

            const fmtAgo = (d) => {
                const sec = Math.max(0, Math.round((now.getTime() - d.getTime()) / 1000));
                if (sec < 60) return `${sec}s ago`;
                const min = Math.round(sec / 60);
                if (min < 60) return `${min} min ago`;
                const hr = Math.round(min / 60);
                if (hr < 24) return `${hr} hour${hr === 1 ? '' : 's'} ago`;
                const days = Math.round(hr / 24);
                return `${days} day${days === 1 ? '' : 's'} ago`;
            };

            if (top.length === 0) {
                recentWrap.innerHTML = `<div style="color:#64748b; font-size:0.9rem;">No recent activity yet.</div>`;
            } else {
                recentWrap.innerHTML = top.map(it => `
                    <div style="display:flex; align-items:flex-start; gap:12px; padding:12px 0; border-bottom:1px solid #f0f0f0;">
                        <div style="background:${it.color}; color:white; width:40px; height:40px; border-radius:50%; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <i class="fas ${it.icon}"></i>
                        </div>
                        <div style="flex:1;">
                            <div style="font-weight:600; color:#0d3b66; font-size:0.9rem;">${it.label}</div>
                            <div style="font-size:0.8rem; color:#64748b;">${fmtAgo(it.t)}</div>
                        </div>
                    </div>
                `).join('');
            }
        }

        // Refresh visualizations
        initializeCharts();
    }

    function initializeCharts() {
        // Destroy existing charts if they exist
        if (window.growthBar) window.growthBar.destroy();
        if (window.appLine) window.appLine.destroy();
        if (window.resRadar) window.resRadar.destroy();
        
        // Set nicer global defaults
        Chart.defaults.font.family = "Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial";
        Chart.defaults.font.size = 12;
        Chart.defaults.color = '#334155';

        // Helper function for gradients
        function createGradient(ctx, w, h, c1, c2) {
            const g = ctx.createLinearGradient(0, 0, w, h);
            g.addColorStop(0, c1);
            g.addColorStop(1, c2);
            return g;
        }

        const parseDbTs = (ts) => {
            const s = (ts || '').toString().trim();
            if (!s) return null;
            const iso = s.includes('T') ? s : s.replace(' ', 'T');
            const d = new Date(iso);
            return Number.isNaN(d.getTime()) ? null : d;
        };

        const getDateRange = () => {
            const isValidDate = (d) => d instanceof Date && !Number.isNaN(d.getTime());
            let start = isValidDate(mainDateStart) ? new Date(mainDateStart) : null;
            let end = isValidDate(mainDateEnd) ? new Date(mainDateEnd) : null;
            if (!start && !end) return null;
            if (!start && end) {
                start = new Date(end);
                start.setHours(0, 0, 0, 0);
            }
            if (start && !end) {
                end = new Date(start);
                end.setHours(23, 59, 59, 999);
            }
            if (start && end && start > end) {
                const t = start;
                start = end;
                end = t;
            }
            start.setHours(0, 0, 0, 0);
            end.setHours(23, 59, 59, 999);
            return { start, end };
        };

        const countUpdatesInRange = (arr, range) => {
            if (!range) return 0;
            let c = 0;
            (Array.isArray(arr) ? arr : []).forEach(it => {
                const d = parseDbTs(it?.updated_at) || parseDbTs(it?.created_at);
                if (!d) return;
                if (d >= range.start && d <= range.end) c++;
            });
            return c;
        };

        // BAR CHART
        const barCtx = document.getElementById('growthBarChart');
        if (barCtx) {
            const w = barCtx.width || 400; 
            const h = barCtx.height || 300;
            const g = createGradient(barCtx.getContext('2d'), 0, h, 'rgba(16,185,129,0.95)', 'rgba(6,182,212,0.25)');
            const range = getDateRange();
            const barValues = range
                ? [
                    countUpdatesInRange(schoolsData, range),
                    countUpdatesInRange(eventsData, range),
                    countUpdatesInRange(jobsData, range),
                    countUpdatesInRange(papersData, range),
                    countUpdatesInRange(marketData, range),
                ]
                : [schoolsData.length, eventsData.length, jobsData.length, papersData.length, marketData.length];
            window.growthBar = new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: ['Schools', 'Events', 'Jobs', 'Papers', 'Market'],
                    datasets: [{ 
                        label: range ? 'Updates (selected range)' : 'Total records', 
                        data: barValues, 
                        backgroundColor: g, 
                        borderRadius: 8, 
                        maxBarThickness: 48 
                    }]
                },
                options: {
                    responsive: true, 
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false }, 
                        tooltip: { mode: 'index', intersect: false } 
                    },
                    interaction: { mode: 'nearest', intersect: false },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#64748b' } },
                        y: { beginAtZero: true, grid: { color: 'rgba(15,23,42,0.06)' }, ticks: { color: '#64748b' } }
                    },
                    animation: { duration: 800, easing: 'easeInOutQuart' }
                }
            });
        }

        // LINE CHART
        const lineCtx = document.getElementById('applicationsLineChart');
        if (lineCtx) {
            const lw = lineCtx.getContext('2d');
            const h = lineCtx.height || 300;
            const gradA = createGradient(lw, 0, h, 'rgba(16,185,129,0.18)', 'rgba(16,185,129,0.02)');

            // If date range is selected, show updates per day (updated_at fallback created_at).
            // Otherwise show created records per month (last 6 months).
            const range = getDateRange();
            let labels = [];
            let keys = [];

            const dayKey = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2,'0')}-${String(d.getDate()).padStart(2,'0')}`;
            const dayLabel = (d) => d.toLocaleDateString(undefined, { month: 'short', day: 'numeric' });
            const monthKey = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2,'0')}`;
            const monthLabel = (d) => d.toLocaleString(undefined, { month: 'short' });

            if (range) {
                const days = [];
                const cur = new Date(range.start);
                cur.setHours(0, 0, 0, 0);
                while (cur <= range.end) {
                    days.push(new Date(cur));
                    cur.setDate(cur.getDate() + 1);
                }
                keys = days.map(dayKey);
                labels = days.map(dayLabel);
            } else {
                const months = [];
                const base = new Date();
                base.setDate(1);
                base.setHours(0,0,0,0);
                for (let i = 5; i >= 0; i--) {
                    const m = new Date(base);
                    m.setMonth(base.getMonth() - i);
                    months.push(m);
                }
                keys = months.map(monthKey);
                labels = months.map((m) => `${monthLabel(m)} ${String(m.getFullYear()).slice(-2)}`);
            }

            const countByKey = (arr, dateGetter, keyFn) => {
                const map = new Map(keys.map(k => [k, 0]));
                (Array.isArray(arr) ? arr : []).forEach(it => {
                    const d = dateGetter(it);
                    if (!d) return;
                    const k = keyFn(d);
                    if (!map.has(k)) return;
                    map.set(k, (map.get(k) || 0) + 1);
                });
                return keys.map(k => map.get(k) || 0);
            };

            const getUpdateDate = (it) => parseDbTs(it?.updated_at) || parseDbTs(it?.created_at);
            const getCreateDate = (it) => parseDbTs(it?.created_at);

            const keyFn = range ? dayKey : monthKey;
            const dateFn = range ? getUpdateDate : getCreateDate;

            const schoolsSeries = countByKey(schoolsData, dateFn, keyFn);
            const eventsSeries = countByKey(eventsData, dateFn, keyFn);
            const jobsSeries = countByKey(jobsData, dateFn, keyFn);
            const papersSeries = countByKey(papersData, dateFn, keyFn);
            const marketSeries = countByKey(marketData, dateFn, keyFn);

            window.appLine = new Chart(lineCtx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [
                        { 
                            label: 'Schools', 
                            data: schoolsSeries, 
                            borderColor: '#059669', 
                            backgroundColor: gradA, 
                            fill: true, 
                            tension: 0.36, 
                            pointRadius: 3, 
                            pointHoverRadius: 6 
                        },
                        { 
                            label: 'Events', 
                            data: eventsSeries, 
                            borderColor: '#3b82f6', 
                            backgroundColor: 'rgba(59,130,246,0.12)', 
                            fill: true, 
                            tension: 0.36, 
                            pointRadius: 3, 
                            pointHoverRadius: 6 
                        },
                        { 
                            label: 'Jobs', 
                            data: jobsSeries, 
                            borderColor: '#d97706', 
                            backgroundColor: 'rgba(245,158,11,0.14)', 
                            fill: true, 
                            tension: 0.36, 
                            pointRadius: 3, 
                            pointHoverRadius: 6 
                        },
                        { 
                            label: 'Papers', 
                            data: papersSeries, 
                            borderColor: '#0ea5e9', 
                            backgroundColor: 'rgba(14,165,233,0.10)', 
                            fill: true, 
                            tension: 0.36, 
                            pointRadius: 3, 
                            pointHoverRadius: 6 
                        },
                        { 
                            label: 'Market', 
                            data: marketSeries, 
                            borderColor: '#f59e0b', 
                            backgroundColor: 'rgba(245,158,11,0.10)', 
                            fill: true, 
                            tension: 0.36, 
                            pointRadius: 3, 
                            pointHoverRadius: 6 
                        },
                    ]
                },
                options: {
                    responsive: true, 
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { position: 'bottom' }, 
                        tooltip: { mode: 'index', intersect: false } 
                    },
                    scales: { 
                        x: { grid: { display: false }, ticks: { color: '#64748b' } }, 
                        y: { grid: { color: 'rgba(15,23,42,0.06)' }, ticks: { color: '#64748b' } } 
                    },
                    animation: { duration: 900, easing: 'easeInOutQuart' }
                }
            });
        }

        // RADAR CHART
        const radarCtx = document.getElementById('resourceRadarChart');
        if (radarCtx) {
            const range = getDateRange();
            const radarValues = range
                ? [
                    countUpdatesInRange(schoolsData, range),
                    countUpdatesInRange(eventsData, range),
                    countUpdatesInRange(jobsData, range),
                    countUpdatesInRange(papersData, range),
                    countUpdatesInRange(marketData, range),
                ]
                : [schoolsData.length, eventsData.length, jobsData.length, papersData.length, marketData.length];
            window.resRadar = new Chart(radarCtx, {
                type: 'radar',
                data: {
                    labels: ['Schools', 'Events', 'Jobs', 'Papers', 'Market'],
                    datasets: [{ 
                        label: 'Platform Status', 
                        data: radarValues, 
                        backgroundColor: 'rgba(16,185,129,0.12)', 
                        borderColor: '#10b981', 
                        pointBackgroundColor: '#10b981', 
                        pointBorderColor: '#fff', 
                        pointHoverRadius: 6 
                    }]
                },
                options: {
                    responsive: true, 
                    maintainAspectRatio: false,
                    scales: { 
                        r: { 
                            beginAtZero: true, 
                            grid: { color: 'rgba(15,23,42,0.06)' }, 
                            angleLines: { color: 'rgba(15,23,42,0.04)' }, 
                            pointLabels: { color: '#64748b' } 
                        } 
                    },
                    plugins: { legend: { display: false } },
                    elements: { line: { borderWidth: 2 } },
                    animation: { duration: 700 }
                }
            });
        }
    }
</script>
</body>
</html>
