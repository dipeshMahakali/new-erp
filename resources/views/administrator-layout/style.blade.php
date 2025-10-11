<style>
        :root {
            --primary-blue: #3b82f6; /* Modern Blue */
            --secondary-blue: #60a5fa;
            --light-blue: #eff6ff;
            --dark-bg: #1f2937; /* Darker background for navbar */
            --card-bg: #ffffff;
            --text-dark: #111827;
            --text-muted: #6b7280;
            --border-color: #e5e7eb;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); /* Light, subtle background */
            min-height: 100vh;
            padding-top: 76px;
        }

        /* --- Navbar Professional Refinements (Kept) --- */
        .navbar {
            background: var(--dark-bg);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            padding: 0.75rem 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.6rem;
            color: white !important;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand .logo {
            background: var(--primary-blue);
            color: white;
            width: 36px;
            height: 36px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            font-size: 1.1rem;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: all 0.2s ease;
            border-radius: 6px;
        }

        .nav-link:hover {
            color: white !important;
            background: rgba(255, 255, 255, 0.1);
        }

        .main-content {
            padding: 2rem 1rem;
            max-width: 900px; /* Constrain width for better focus */
            margin: 0 auto;
        }

        /* --- Company Selection Card (Replaces Modal) --- */
        .company-card {
            background: var(--card-bg);
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .card-header-custom {
            background: var(--primary-blue);
            color: white;
            padding: 1.5rem 2rem;
            text-align: center;
        }

        .card-title-custom {
            font-size: 1.5rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .search-container {
            padding: 1rem 2rem;
            background: #f9fafb;
            border-bottom: 1px solid var(--border-color);
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem;
            background: white;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-dark);
            font-size: 0.95rem;
            outline: none;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .search-input:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .company-list-container {
            max-height: 500px; /* Increased height for page display */
            overflow-y: auto;
            padding: 0;
        }

        .company-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 2rem;
            border-bottom: 1px solid var(--border-color);
            cursor: pointer;
            transition: all 0.2s ease;
            background: white;
        }

        .company-item:last-child {
            border-bottom: none;
        }

        .company-item:hover {
            background: var(--light-blue);
        }

        .company-item.selected {
            background: var(--light-blue);
            box-shadow: inset 3px 0 0 0 var(--primary-blue);
        }

        .company-item.selected .company-name {
            color: var(--primary-blue);
            font-weight: 700;
        }

        .company-item-left {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .company-icon {
            color: var(--primary-blue);
            font-size: 1.2rem;
            width: 20px; /* Ensures alignment */
            text-align: center;
        }

        .company-details {
            display: flex;
            flex-direction: column;
        }

        .company-name {
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-dark);
        }

        /* STYLE for Code Display */
        .company-code {
            font-size: 0.8rem;
            color: var(--text-muted);
            font-family: monospace;
        }
        
        .company-item.selected .company-code {
            color: var(--secondary-blue); /* Lighter blue when selected */
        }
        /* END STYLE */

        .year-badge {
            background: #f3f4f6;
            color: var(--text-muted);
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            border: 1px solid var(--border-color);
        }
        
        .company-item.selected .year-badge {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
        }

        .card-footer-custom {
            padding: 1rem 2rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            gap: 1rem;
            justify-content: space-between;
            align-items: center;
            background: #f9fafb;
        }
        
        .btn-create {
            background: var(--primary-blue);
            color: white;
            padding: 0.6rem 1.25rem;
            border-radius: 6px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
        }

        .btn-create:hover {
            background: #2563eb;
            box-shadow: 0 4px 10px rgba(59, 130, 246, 0.4);
        }

        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-muted);
            background: white;
        }

        .empty-state i {
            font-size: 2.5rem;
            margin-bottom: 0.75rem;
            color: #d1d5db;
        }

        /* Keyboard hint styling remains the same */
        .keyboard-hint {
            font-size: 0.75rem;
            color: var(--text-muted);
        }

        .keyboard-hint strong {
            background: white;
            padding: 0.15rem 0.4rem;
            border-radius: 4px;
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 0 rgba(0,0,0,0.1);
            font-family: monospace;
            font-weight: 600;
            margin: 0 2px;
            color: var(--text-dark);
        }

    </style>