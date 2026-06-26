<style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body {
        background-color: #0a0b0f;
        font-family: 'Segoe UI', sans-serif;
        color: #e2e8f0;
    }

    /* NAVBAR */
    .navbar {
        background-color: #0f1117;
        border-bottom: 1px solid #1a1d2e;
        padding: 0 32px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .navbar-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .navbar-left img {
        width: 36px;
        height: 36px;
        object-fit: contain;
    }

    .navbar-left span {
        color: #ff8c00;
        font-weight: 800;
        font-size: 18px;
    }

    .navbar-right {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .navbar-right span {
        color: #94a3b8;
        font-size: 14px;
    }

    .logout-btn {
        background-color: #1a1d2e;
        color: #94a3b8;
        border: none;
        padding: 8px 16px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 13px;
        text-decoration: none;
    }

    .logout-btn:hover {
        background-color: #ff8c00;
        color: #0a0b0f;
    }

    /* LAYOUT */
    .layout {
        display: flex;
        min-height: calc(100vh - 64px);
    }

    /* SIDEBAR */
    .sidebar {
        width: 240px;
        background-color: #0f1117;
        border-right: 1px solid #1a1d2e;
        padding: 20px 0;
        position: sticky;
        top: 64px;
        height: calc(100vh - 64px);
        overflow-y: auto;
    }

    .sidebar-section {
        margin-bottom: 8px;
    }

    .sidebar-label {
        color: #3d4461;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.1em;
        padding: 8px 20px;
        text-transform: uppercase;
    }

    .sidebar a {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 20px;
        color: #94a3b8;
        text-decoration: none;
        font-size: 14px;
        transition: all 0.2s;
    }

    .sidebar a:hover {
        background-color: #15171f;
        color: #ff8c00;
    }

    .sidebar a.active {
        background-color: #15171f;
        color: #ff8c00;
        border-right: 2px solid #ff8c00;
    }

    /* MAIN */
    .main {
        flex: 1;
        padding: 32px;
    }

    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
    }

    .page-title {
        font-size: 24px;
        font-weight: 700;
        color: #fff;
    }

    .btn-add {
        background-color: #ff8c00;
        color: #0a0b0f;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
    }

    .btn-add:hover { opacity: 0.9; }

    /* TABLE */
    .table-container {
        background-color: #0f1117;
        border: 1px solid #1a1d2e;
        border-radius: 12px;
        overflow: hidden;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead tr {
        background-color: #0a0b0f;
    }

    th {
        padding: 14px 16px;
        text-align: left;
        color: #ff8c00;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    td {
        padding: 14px 16px;
        color: #94a3b8;
        font-size: 14px;
        border-top: 1px solid #1a1d2e;
    }

    tr:hover td {
        background-color: #15171f;
        color: #e2e8f0;
    }

    .btn-edit {
        background-color: #1a1d2e;
        color: #94a3b8;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 12px;
        margin-right: 6px;
    }

    .btn-edit:hover {
        background-color: #ff8c00;
        color: #0a0b0f;
    }

    .btn-delete {
        background-color: #2a0a0a;
        color: #ff4444;
        padding: 6px 12px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 12px;
    }

    .btn-delete:hover {
        background-color: #ff4444;
        color: #fff;
    }

    /* FORM */
    .form-container {
        background-color: #0f1117;
        border: 1px solid #1a1d2e;
        border-radius: 12px;
        padding: 32px;
        max-width: 600px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        color: #94a3b8;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 16px;
        background-color: #15171f;
        border: 1px solid #1a1d2e;
        border-radius: 8px;
        color: #e2e8f0;
        font-size: 14px;
        outline: none;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #ff8c00;
    }

    .btn-save {
        background-color: #ff8c00;
        color: #0a0b0f;
        border: none;
        padding: 12px 28px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 700;
    }

    .btn-save:hover { opacity: 0.9; }

    .btn-cancel {
        background-color: #1a1d2e;
        color: #94a3b8;
        border: none;
        padding: 12px 28px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 14px;
        text-decoration: none;
        margin-left: 10px;
    }

    /* CARDS */
    .cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 32px;
    }

    .card {
        background-color: #0f1117;
        border: 1px solid #1a1d2e;
        border-radius: 12px;
        padding: 20px;
    }

    .card-label {
        color: #3d4461;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 8px;
    }

    .card-value {
        color: #ff8c00;
        font-size: 28px;
        font-weight: 800;
    }

    .card-sub {
        color: #3d4461;
        font-size: 12px;
        margin-top: 4px;
    }

    .success {
        background-color: #0a2010;
        border: 1px solid #4ade80;
        color: #4ade80;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .error {
        background-color: #2a0a0a;
        border: 1px solid #ff4444;
        color: #ff4444;
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 13px;
        margin-bottom: 20px;
    }


    /* HAMBURGER BUTTON */
.hamburger {
    display: none;
    flex-direction: column;
    gap: 5px;
    cursor: pointer;
    background: transparent;
    border: none;
    padding: 4px;
}

.hamburger span {
    width: 22px;
    height: 2px;
    background: #fff;
    display: block;
}

/* MOBILE OVERLAY */
.sidebar-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.5);
    z-index: 99;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .hamburger {
        display: flex;
    }

    .sidebar {
        position: fixed;
        top: 0;
        left: -240px;
        height: 100%;
        z-index: 100;
        transition: left 0.3s ease;
    }

    .sidebar.open {
        left: 0;
    }

    .sidebar-overlay.open {
        display: block;
    }

    .main {
        padding: 16px;
    }

    .cards {
        grid-template-columns: repeat(2, 1fr);
    }

    .page-header {
        flex-direction: column;
        gap: 12px;
        align-items: flex-start;
    }

    .navbar-right span {
        display: none;
    }
}
    /* Modal for photo zoom */
.photo-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.9);
    z-index: 999;
    justify-content: center;
    align-items: center;
    cursor: pointer;
}

.photo-modal img {
    max-width: 90%;
    max-height: 90%;
    border-radius: 12px;
    object-fit: contain;
}

.photo-thumb {
    cursor: pointer;
    transition: opacity 0.2s;
}

.photo-thumb:hover {
    opacity: 0.8;
}
</style>