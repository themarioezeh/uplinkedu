<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <title>Uplift Education's Learn & Earn Scholarship program</title>
        <style>
            /* Password Protection Styles */
            #passwordOverlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, #002b56, #314ecb);
                z-index: 10000;
                display: flex;
                justify-content: center;
                align-items: center;
                backdrop-filter: blur(10px);
            }

            .password-container {
                background: white;
                padding: 40px;
                border-radius: 20px;
                box-shadow: 0 20px 40px rgba(0,0,0,0.3);
                text-align: center;
                max-width: 400px;
                width: 90%;
                animation: slideIn 0.5s ease-out;
            }

            @keyframes slideIn {
                from {
                    opacity: 0;
                    transform: translateY(-50px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .password-container img {
                max-width: 200px;
                margin-bottom: 20px;
            }

            .password-container h2 {
                color: #002b56;
                margin-bottom: 10px;
                font-weight: 700;
            }

            .password-container p {
                color: #666;
                margin-bottom: 30px;
                font-size: 16px;
            }

            .password-input {
                width: 100%;
                padding: 15px;
                border: 2px solid #ddd;
                border-radius: 10px;
                font-size: 16px;
                margin-bottom: 20px;
                transition: border-color 0.3s ease;
                text-align: center;
                letter-spacing: 2px;
            }

            .password-input:focus {
                outline: none;
                border-color: #667eea;
                box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            }

            .password-submit {
                width: 100%;
                padding: 15px;
                background: linear-gradient(135deg, #667eea, #764ba2);
                color: white;
                border: none;
                border-radius: 10px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                margin-bottom: 20px;
            }

            .password-submit:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
            }

            .password-submit:active {
                transform: translateY(0);
            }

            .error-message {
                color: #dc3545;
                font-size: 14px;
                margin-top: 10px;
                display: none;
                animation: shake 0.5s ease-in-out;
            }

            @keyframes shake {
                0%, 20%, 40%, 60%, 80% {
                    transform: translateX(-10px);
                }
                10%, 30%, 50%, 70%, 90% {
                    transform: translateX(10px);
                }
                100% {
                    transform: translateX(0);
                }
            }

            .success-message {
                color: #28a745;
                font-size: 14px;
                margin-top: 10px;
                display: none;
            }

            .protected-content {
                display: none;
            }

            .lock-icon {
                font-size: 24px;
                color: #667eea;
                margin-bottom: 15px;
            }

            /* Original styles */
            html {
                font-size: clamp(10px, 1vw, 15px);
            }
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: #002b56;
                min-height: 100vh;
                color: #333;
            }

            .container {
                background: #314ecb;
                max-width: 1200px;
                margin: 0 auto;
                padding: 20px;
            }

            .header {
                text-align: center;
                color: white;
                margin-bottom: 30px;
            }

            .header h1 {
                font-size: 2.5em;
                margin-bottom: 10px;
                text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            }

            .header p {
                font-size: 1.2em;
                opacity: 0.9;
            }

            .main-content {
                background: white;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                overflow: hidden;
            }

            .tabs {
                display: flex;
                background: #f8f9fa;
                border-bottom: 2px solid #e9ecef;
            }

            .tab {
                flex: 1;
                padding: 15px 20px;
                background: #f8f9fa;
                border: none;
                cursor: pointer;
                font-size: 16px;
                font-weight: 600;
                color: #666;
                transition: all 0.3s ease;
            }

            .tab.active {
                background: white;
                color: #667eea;
                border-bottom: 3px solid #667eea;
            }

            .tab:hover {
                background: #e9ecef;
            }

            .tab-content {
                display: none;
                padding: 30px;
            }

            .tab-content.active {
                display: block;
            }

            .upload-section {
                text-align: center;
                padding: 40px 20px;
                border: 3px dashed #ddd;
                border-radius: 10px;
                margin-bottom: 30px;
                background: #fafafa;
                transition: all 0.3s ease;
            }

            .upload-section:hover {
                border-color: #667eea;
                background: #f0f4ff;
            }

            .upload-section h3 {
                color: #667eea;
                margin-bottom: 15px;
                font-size: 1.5em;
            }

            .file-input {
                display: none;
            }

            .file-label {
                display: inline-block;
                padding: 12px 30px;
                background: #667eea;
                color: white;
                border-radius: 25px;
                cursor: pointer;
                font-weight: 600;
                transition: all 0.3s ease;
                margin: 10px;
            }

            .file-label:hover {
                background: #5a6fd8;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            }

            .btn {
                padding: 12px 25px;
                border: none;
                border-radius: 25px;
                cursor: pointer;
                font-weight: 600;
                transition: all 0.3s ease;
                margin: 5px;
            }

            .btn-primary {
                background: #667eea;
                color: white;
            }

            .btn-primary:hover {
                background: #5a6fd8;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            }

            .btn-secondary {
                background: #6c757d;
                color: white;
            }

            .btn-secondary:hover {
                background: #5a6268;
            }

            .btn-danger {
                background: #dc3545;
                color: white;
            }

            .btn-danger:hover {
                background: #c82333;
            }

            .data-table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
                background: white;
                border-radius: 10px;
                overflow: hidden;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            }

            .data-table th {
                background: #667eea;
                color: white;
                padding: 15px;
                text-align: left;
                font-weight: 600;
            }

            .data-table td {
                padding: 12px 15px;
                border-bottom: 1px solid #eee;
            }

            .data-table tr:hover {
                background: #f8f9fa;
            }

            .status-indicator {
                display: inline-block;
                width: 10px;
                height: 10px;
                border-radius: 50%;
                margin-right: 8px;
            }

            .status-active {
                background: #28a745;
            }

            .status-inactive {
                background: #dc3545;
            }

            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 20px;
                margin-bottom: 30px;
            }

            .stat-card {
                background: linear-gradient(135deg, #667eea, #764ba2);
                color: white;
                padding: 25px;
                border-radius: 15px;
                text-align: center;
                box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            }

            .stat-card h3 {
                font-size: 2.5em;
                margin-bottom: 10px;
            }

            .stat-card p {
                font-size: 1.1em;
                opacity: 0.9;
            }

            .form-group {
                margin-bottom: 20px;
            }

            .form-label {
                display: block;
                margin-bottom: 8px;
                font-weight: 600;
                color: #333;
            }

            .form-control {
                width: 100%;
                padding: 12px 15px;
                border: 2px solid #ddd;
                border-radius: 8px;
                font-size: 16px;
                transition: border-color 0.3s ease;
            }

            .form-control:focus {
                outline: none;
                border-color: #667eea;
                box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            }

            .template-preview {
                background: #f8f9fa;
                border: 1px solid #ddd;
                border-radius: 8px;
                padding: 20px;
                margin-top: 20px;
                font-family: 'Courier New', monospace;
                white-space: pre-line;
            }

            .merge-tags {
                background: #e3f2fd;
                border-left: 4px solid #2196f3;
                padding: 15px;
                margin: 20px 0;
                border-radius: 0 8px 8px 0;
            }

            .merge-tags h4 {
                color: #1976d2;
                margin-bottom: 10px;
            }

            .tag {
                display: inline-block;
                background: #2196f3;
                color: white;
                padding: 4px 8px;
                border-radius: 4px;
                margin: 2px;
                font-size: 12px;
                font-family: monospace;
            }

            .alert {
                padding: 15px;
                border-radius: 8px;
                margin-bottom: 20px;
            }

            .alert-success {
                background: #d4edda;
                border: 1px solid #c3e6cb;
                color: #155724;
            }

            .alert-error {
                background: #f8d7da;
                border: 1px solid #f5c6cb;
                color: #721c24;
            }

            .alert-warning {
                background: #fff3cd;
                border: 1px solid #ffeaa7;
                color: #856404;
            }

            .mail-preview {
                border: 1px solid #ddd;
                border-radius: 8px;
                padding: 20px;
                margin: 20px 0;
                background: white;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }

            .mail-subject {
                border: 1px solid #ddd;
                border-radius: 8px;
                padding: 10px;
                margin: 20px 0;
                background: white;
                box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            }

            .loading {
                text-align: center;
                padding: 40px;
            }

            .spinner {
                border: 4px solid #f3f3f3;
                border-top: 4px solid #667eea;
                border-radius: 50%;
                width: 40px;
                height: 40px;
                animation: spin 1s linear infinite;
                margin: 0 auto 20px;
            }

            @keyframes spin {
                0% {
                    transform: rotate(0deg);
                }
                100% {
                    transform: rotate(360deg);
                }
            }

            .url-display {
                background: #f8f9fa;
                border: 1px solid #ddd;
                border-radius: 8px;
                padding: 15px;
                margin: 10px 0;
                font-family: monospace;
                word-break: break-all;
            }

            .copy-btn {
                background: #28a745;
                color: white;
                border: none;
                padding: 5px 10px;
                border-radius: 4px;
                cursor: pointer;
                margin-left: 10px;
                font-size: 12px;
            }

            .copy-btn:hover {
                background: #218838;
            }

            @media (max-width: 768px) {
                .container {
                    padding: 10px;
                }

                .header h1 {
                    font-size: 2em;
                }

                .tabs {
                    flex-direction: column;
                }

                .tab-content {
                    padding: 20px;
                }

                .stats-grid {
                    grid-template-columns: 1fr;
                }

                .password-container {
                    padding: 30px 20px;
                }
            }

            .scrolling-navbar {
                overflow-x: auto;
                white-space: nowrap;
                -webkit-overflow-scrolling: touch;
                background: #fff;
                padding: 10px 0;
                border-radius: 8px;
            }

            .scrolling-navbar a {
                display: inline-block;
                color: #333;
                text-decoration: none;
                padding: 8px 16px;
                margin: 0 5px;
                border-radius: 5px;
                transition: 0.3s;
            }

            .scrolling-navbar a.active {
                background-color: #0d6efd;
                color: #fff !important;
            }

            .scrolling-navbar::-webkit-scrollbar {
                height: 6px;
            }
            .scrolling-navbar::-webkit-scrollbar-thumb {
                background: #ccc;
                border-radius: 10px;
            }

            #overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background-color: rgba(0,0,0,0.5);
                z-index: 9999;
                display: none;
            }

            #loader {
                position: absolute;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                color: white;
                font-size: 20px;
            }

            /* Navigation styles remain the same... */
            .navbar-dv,
            .mob-view {
                display: none;
            }

            .navbar {
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                flex-wrap: wrap;
                padding: 1rem;
                background-color: white;
                gap: clamp(0.3rem, 1vw, 1.5rem);
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
                height: clamp(4.2rem, 10vw, 6.3rem);
            }

            .logo img {
                height: 3rem;
                max-width: 100%;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: clamp(1rem, 2vw, 2rem);
                flex: 1 1 300px;
                min-width: 200px;
                height: 50px;
                justify-content: center;
                align-items: center;
            }

            .menu-item {
                position: relative;
            }

            .menu-item a {
                text-decoration: none;
                color: #005baa;
                font-weight: bold;
                font-size: 1.1rem;
            }

            .dropdown {
                display: none;
                position: absolute;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
                z-index: 100;
                min-width: 15rem;
                background-color: white;
            }

            .dropdown a {
                background-color: #006cb9;
                display: block;
                padding: 0.6rem 1rem;
                color: white;
                text-decoration: none;
                font-size: 0.95rem;
                font-weight: normal;
                margin-bottom: .06rem;
            }

            .dropdown a:last-child {
                margin-bottom: 0;
            }

            .menu-item .dropdown a:hover {
                background-color: #f0f0f0;
                color: #006cb9;
            }

            .menu-item a:hover{
                color: black;
            }

            .menu-item:hover .dropdown {
                display: block;
            }

            .right-section {
                display: flex;
                align-items: flex-start;
                gap: clamp(.2rem, 1vw, 3rem);
                flex-wrap: wrap;
                height: clamp(3.8rem, 5vw, 5.6rem);
            }

            .btn-group {
                display: flex;
                flex-direction: column;
                flex: 1 1 auto;
                gap: clamp(0.2rem, 1vw, .5rem);
            }

            .btn-group a:hover {
                background-color: #ffc425;
            }

            .btn-group a {
                height: 2rem;
            }

            .social-icons a:hover {
                background-color: #ffc425;
            }

            .btn-group .top-btn {
                background-color: #0067b1;
                color: white;
                padding: auto;
                font-weight: bold;
                border-radius: 0.4rem;
                text-align: center;
                text-decoration: none;
                font-size: clamp(7px, 1.5vw, 14px);
            }

            .btn-row {
                display: flex;
                gap: 0.2rem;
                flex-wrap: wrap;
            }

            .btn-row a {
                background-color: #0067b1;
                color: white;
                padding: 0.4rem 2.2rem;
                border-radius: 0.4rem;
                text-decoration: none;
                font-weight: bold;
                text-align: center;
                font-size: clamp(7px, 1.5vw, 14px);
            }

            .social-icons {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
            }

            .social-icons a {
                display: inline-block;
                background-color: #0067b1;
                color: white;
                padding: 0.5rem;
                border-radius: 0.3rem;
                text-align: center;
                font-size: 1rem;
                line-height: 1rem;
                text-decoration: none;
                width: 2rem;
                height: 2rem;
            }

            .topbar {
                background-color: #0066b3;
                padding: 10px;
                text-align: center;
            }

            .topbar a {
                color: white;
                margin: 0 10px;
                font-size: 20px;
                text-decoration: none;
            }

            .container-m {
                display: flex;
                flex-direction: row;
                text-align: center;
            }

            .logo-m {
                display: flex;
                justify-content: left;
                align-items: center;
                gap: 10px;
                margin: 15px;
            }

            .logo-m img {
                height: 50px;
            }

            .buttons {
                display: flex;
                flex-direction: column;
                gap: 10px;
                width: 100%;
                padding-left: 1.5rem;
                margin-left: 1.5rem;
                padding-right: 1.5rem;
                margin-right: .5rem;
                margin-top: 1.5rem;
                width: 70%;
            }

            .buttons a {
                background-color: #0066b3;
                color: white;
                border: none;
                padding: 12px;
                font-size: 16px;
                border-radius: 5px;
                font-weight: bold;
                width: 100%;
                text-decoration: none;
            }

            .buttons a:hover{
                background-color: #ffc425;
            }

            .menu-m {
                margin-left: 4rem;
                margin-top: 4rem;
                width: 30%;
            }

            .menu-text {
                font-weight: bold;
                color: #00599C;
                margin-bottom: 5px;
                font-size: 16px;
            }

            .menu-icon {
                font-size: 30px;
                cursor: pointer;
                color: #00599C;
            }

            .main-menu, .submenu {
                list-style: none;
                padding: 0;
                margin: 10px 0 0 0;
                display: none;
            }

            .main-menu li {
                background-color: #0066b3;
                color: white;
                cursor: pointer;
                font-size: 16px;
                width: 100%;
                margin-bottom: 2px;
                padding-bottom: 10px;
                padding-top: 10px;
            }

            .main-menu li a {
                text-decoration: none;
                color: white;
                display: block;
            }

            .main-menu li:hover {
                background-color: white;
                color: #0066b3;
            }

            .main-menu li a:hover {
                background-color: white;
                color: #0066b3;
            }

            .submenu {
                background-color: white;
            }

            .submenu li {
                padding-left: 30px;
                background-color: #0066b3;
                margin-bottom: 2px;
                padding-bottom: 10px;
                padding-top: 10px;
            }

            .submenu li:last-child{
                margin-bottom: 0px;
            }

            .submenu li a {
                text-decoration: none;
                color: white;
            }

            .submenu li a:hover {
                background-color: white;
                color: #0066b3;
            }

            .mob-view{
                margin-bottom: 2rem;
            }

            @media screen and (min-width: 1025px) {
                .navbar-dv {
                    display: block !important;
                }

                .mob-view {
                    display: none !important;
                }
            }

            @media screen and (max-width: 1024px) {
                .navbar-dv {
                    display: none !important;
                }

                .mob-view {
                    display: block !important;
                }
            }

            /* Footer styles remain the same... */
            footer {
                background-color: #fff;
                color: #003366;
                padding: 40px 20px 20px;
            }

            .footer-top {
                display: flex;
                flex-wrap: wrap;
                justify-content: space-between;
                max-width: 1200px;
                margin: auto;
                gap: 30px;
            }

            .footer-logo {
                flex: 1 1;
            }

            .footer-logo img {
                height: 60px;
            }

            .footer-desc {
                margin-top: 10px;
                font-size: 16px;
                line-height: 1.6;
                color: #333;
                font-weight: bold;
                color: #006cb9;
            }

            .footer-links {
                flex: 2 1;
                line-height: 1.6;
                margin-left: 30px;
                margin-right: 30px;
                text-align: center;
            }

            .footer-links h3 {
                color: #0056a3;
                margin-bottom: 10px;
            }

            .footer-links a {
                display: inline-block;
                margin: 4px 10px;
                text-decoration: none;
                color: #0056a3;
                font-size: 14px;
            }

            .footer-links a:hover {
                color: black;
            }

            .footer-bottom {
                background-color: #e6f2fb;
                padding: 30px;
                text-align: center;
            }

            .footer-buttons {
                display: flex;
                flex-direction: row;
                flex-wrap: wrap;
                justify-content: center;
                gap: clamp(2rem, 1vw, 5rem);
                text-decoration: none;
            }

            .footer-buttons a {
                display: block;
                color: white;
                text-decoration: none;
            }

            .btn-gray {
                background-color: #4e5255;
                color: white;
                padding: 15px;
                border-radius: 5px;
            }

            .btn-gray:hover {
                background-color: #757778;
            }

            .btn-green {
                background-color: #12833f;
                color: white;
                padding-top: 15px;
                padding-bottom: 15px;
                padding-left: 20px;
                padding-right: 20px;
                border-radius: 5px;
            }

            .btn-green:hover {
                background-color: #4ca871;
            }

            .btn-blue {
                background-color: #002b80;
                color: white;
                padding-top: 15px;
                padding-bottom: 15px;
                padding-left: 40px;
                padding-right: 40px;
                border-radius: 5px;
            }

            .btn-blue:hover {
                background-color: #3f64ac;
            }

            .footer-credits {
                background-color: #0066b3;
                color: white;
                font-size: 13px;
                padding: 40px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
            }

            .footer-credits .social-icons-f a {
                margin-left: 10px;
                color: white;
                font-size: 18px;
                text-decoration: none;
            }

            .social-icons-f a:hover{
                color: #e5b124;
            }
            .triangle-svg {
              width: 100%;
              height: 40px;
              overflow: hidden;
            }
            
            .triangle-svg svg {
              width: 100%;
              height: 100%;
              display: block;
            }
            
            .triangle-svg polygon {
              fill: #Ffc425;
            }

            @media (max-width: 600px) {
              .triangle-box {
                max-width: 100%;
              }
            }
            
            @media screen and (max-width: 768px) {
                .footer-top {
                    flex-direction: column;
                    text-align: center;
                    width: 100%;
                }

                .footer-links {
                    margin-top: 20px;
                }

                .footer-credits {
                    flex-direction: column;
                    gap: 10px;
                    text-align: center;
                }

                .footer-buttons {
                    display: flex;
                    flex-direction: column;
                    flex-wrap: wrap;
                }
            }
        </style>
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
        <script type="text/javascript">
            // Password Protection Variables
            let isAuthenticated = false;
            const correctPassword = "test123"; // Change this to your desired password

            // Original variables
            var noOfRec = 1;
            var currentPage = 1;
            var contentPerPage = 50;

            function checkPassword() {
                const passwordInput = document.getElementById('passwordInput');
                const errorMessage = document.getElementById('errorMessage');
                const successMessage = document.getElementById('successMessage');
                const enteredPassword = passwordInput.value;

                if (enteredPassword === correctPassword) {
                    successMessage.style.display = 'block';
                    errorMessage.style.display = 'none';
                    
                    setTimeout(() => {
                        isAuthenticated = true;
                        document.getElementById('passwordOverlay').style.display = 'none';
                        document.querySelectorAll('.protected-content').forEach(el => {
                            el.style.display = 'block';
                        });
                        // Initialize the original functionality
                        initializeApp();
                    }, 1000);
                } else {
                    errorMessage.style.display = 'block';
                    successMessage.style.display = 'none';
                    passwordInput.value = '';
                    passwordInput.classList.add('error');
                    setTimeout(() => {
                        passwordInput.classList.remove('error');
                    }, 500);
                }
            }

            function initializeApp() {
                // Original initialization code
                $('#previewSelect').change(function () {
                    LoadRecordDetails();
                });

                $('#myFrm').on('submit', function (e) {
                    e.preventDefault();

                    var fileInput = $('#excelFile')[0];
                    if (fileInput.files.length === 0) {
                        alert('Please select csv file.');
                        return;
                    }
                    var formData = new FormData(this);

                    $('#overlay').show();

                    $.ajax({
                        url: 'upload.php',
                        method: 'POST',
                        data: formData,
                        contentType: false,
                        processData: false,
                        success: function (response) {
                            alert(response);
                            if (response.indexOf('✅ Excel file uploaded successfully.') != -1) {
                                LoadNoOfRecords(1);
                            }
                            $('#fileName').html('');
                            $('#excelFile').val('');
                            $('#overlay').hide();
                        },
                        error: function () {
                            alert('❌ Upload failed. Please try again.');
                            $('#overlay').hide();
                        }
                    });
                });

                LoadNoOfRecords(1);
            }

            // Allow Enter key to submit password
            document.addEventListener('DOMContentLoaded', function() {
                document.getElementById('passwordInput').addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        checkPassword();
                    }
                });
            });

            // Original functions
            function LoadNoOfRecords(activeSheet) {
                if (!isAuthenticated) return;

                $('#overlay').show();

                $.ajax({
                    type: 'POST',
                    url: 'LoadNoOfRecords.php',
                    success: function (data)
                    {
                        document.getElementById('totalRecords').textContent = data;
                        document.getElementById('activePages').textContent = data;
                        noOfRec = data;

                        document.getElementById('numberList').innerHTML = '';

                        if (activeSheet > Math.ceil(noOfRec / contentPerPage)) {
                            activeSheet = Math.ceil(noOfRec / contentPerPage);
                        }

                        LoadRecordsList(activeSheet);

                        const numberList = document.getElementById('numberList');

                        for (let i = 1; i <= Math.ceil(noOfRec / contentPerPage); i++) {
                            const a = document.createElement('a');
                            a.href = '#';
                            a.textContent = i;
                            if (i === activeSheet) {
                                a.classList.add('active');
                            }

                            a.addEventListener('click', function (e) {
                                e.preventDefault();

                                document.querySelectorAll('.scrolling-navbar a').forEach(link => link.classList.remove('active'));

                                this.classList.add('active');
                                currentPage = this.textContent;

                                LoadRecordsTable(currentPage, contentPerPage);
                            });

                            numberList.appendChild(a);
                        }
                    },
                    error: function () {
                        $('#overlay').hide();
                    }
                });
            }

            function LoadRecordsList(activeSheet) {
                if (!isAuthenticated) return;

                $.ajax({
                    type: 'POST',
                    url: 'LoadRecordsList.php',
                    success: function (data)
                    {
                        $('#pagePreview').html('');
                        $('#pageUrl').html('');
                        $('#previewSelect').html(data);
                        LoadRecordsTable(activeSheet, contentPerPage);
                    },
                    error: function () {
                        $('#overlay').hide();
                    }
                });
            }

            function LoadRecordsTable(currentPage, contentPerPage) {
                if (!isAuthenticated) return;

                $('#overlay').show();

                $.ajax({
                    type: 'POST',
                    url: 'LoadRecordsTable.php',
                    data: {currentPage: currentPage, contentPerPage: contentPerPage},
                    success: function (data)
                    {
                        $('#tbl_Record_Table').html(data);
                        $('#overlay').hide();
                    },
                    error: function () {
                        $('#overlay').hide();
                    }
                });
            }

            function LoadRecordDetails() {
                if (!isAuthenticated) return;

                $.ajax({
                    type: 'POST',
                    url: 'LoadRecordDetails.php',
                    data: {scholar_sn: $('#previewSelect').val()},
                    success: function (data)
                    {
                        if (data != '') {
                            var record = jQuery.parseJSON(data);
                            var file_path = window.location.origin + window.location.pathname.replace(/\/[^\/]*$/, '');
                            $('#pagePreview').html("<h3>Page Preview</h3><div class='page-preview'><h1>Welcome " + record['scholar_fn'] + " " + record['scholar_ln'] + "</h1><div style='white-space: pre-line;'>Hello " + record['scholar_fn'] + "!" +
                                    `Welcome to your personalized page. Here are your details:
                             Name: ` + record['scholar_fn'] + " " + record['scholar_ln'] + `
                             Email: ` + record['email'] + `
                             Student No: ` + record['student_number'] + `
                             Company: ` + record['school_name'] + `
                             Thank you for being part of our community!` + "</div></div>");

                            $('#pageUrl').html(`<h4>Page URL</h4>
                            <div class="url-display">` + file_path + '/scholarshipdetails.php?tokenid=' + record['scholar_token'] +
                                    `<button class='copy-btn' onclick="copyToClipboard('` + file_path + '/scholarshipdetails.php?tokenid=' + record['scholar_token']
                                    + `')">Copy</button>` + `</div>`);
                        } else {
                            $('#pagePreview').html('');
                            $('#pageUrl').html('');
                        }
                    }
                });
            }

            function deleteRecord(scholar_sn, msg) {
                if (!isAuthenticated) return;

                if (confirm(msg)) {
                    $.ajax({
                        type: 'POST',
                        url: 'DeleteRecords.php',
                        data: {scholar_sn: scholar_sn},
                        success: function (data)
                        {
                            alert(data);
                            LoadNoOfRecords(currentPage);
                        }
                    });
                }
            }

            function bulkMailPHP() {
                if (!isAuthenticated) return;

                $('#overlay').show();
                $.ajax({
                    type: 'POST',
                    url: 'bulkMailPHP.php',
                    success: function (data)
                    {
                        alert(data);
                        $('#overlay').hide();
                    },
                    error: function () {
                        $('#overlay').hide();
                    }
                });
            }
        </script>   
    </head>
    <body>
        <!-- Password Protection Overlay -->
        <div id="passwordOverlay">
            <div class="password-container">
                <i class="fas fa-lock lock-icon"></i>
                <img src="https://uplifteducation.org/wp-content/uploads/2024/04/uplift-logo-svg.svg" alt="Uplift Education">
                <h2>Secure Access</h2>
                <p>Please enter the password to access the dashboard</p>
                <input 
                    type="password" 
                    id="passwordInput" 
                    class="password-input" 
                    placeholder="Enter Password"
                    autocomplete="current-password"
                >
                <button onclick="checkPassword()" class="password-submit">
                    <i class="fas fa-unlock"></i> Access Dashboard
                </button>
                <div id="errorMessage" class="error-message">
                    <i class="fas fa-exclamation-triangle"></i> Incorrect password. Please try again.
                </div>
                <div id="successMessage" class="success-message">
                    <i class="fas fa-check-circle"></i> Access granted! Loading dashboard...
                </div>
            </div>
        </div>

        <!-- Protected Content -->
        <div class="protected-content">
            <!-- Navigation -->
            <div class="navbar-dv">
                <div class="navbar">
                    <div class="logo">
                        <img src="https://uplifteducation.org/wp-content/uploads/2023/09/logo-blue-yellow_1.svg" alt="Logo" />
                    </div>

                    <div class="menu">
                        <div class="menu-item">
                            <a href="#">About Uplift Education ▾</a>
                            <div class="dropdown">
                                <a href="https://uplifteducation.org/about/">Learn Our Story</a>
                                <a href="https://uplifteducation.org/academics-ib/">Academics / IB</a>
                                <a href="https://uplifteducation.org/strong-scholar-culture/">Strong Scholar Culture</a>
                                <a href="https://uplifteducation.org/road-to-college-career/">Road to College &amp; Career</a>
                                <a href="https://uplifteducation.org/connected-families/">Connected Families</a>
                                <a href="https://uplifteducation.org/programs/">Programs</a>
                                <a href="https://uplifteducation.org/what-is-a-charter-school/">What Is A Charter School?</a>
                                <a href="https://uplifteducation.org/teachers/">Teachers</a>
                                <a href="https://www.upliftparent.org/domain/3171">2023-24 State Accountability</a>
                            </div>
                        </div>
                        <div class="menu-item">
                            <a href="#">School Locations ▾</a>
                            <div class="dropdown">
                                <a href="https://uplifteducation.org/schools/">View All Locations</a>
                                <a href="https://uplifteducation.org/schools/uplift-ascend/">Uplift Ascend</a>
                                <a href="https://uplifteducation.org/schools/uplift-atlas/">Uplift Atlas</a>
                                <!-- Additional school links... -->
                            </div>
                        </div>
                        <div class="menu-item">
                            <a href="#">Apply Info ▾</a>
                            <div class="dropdown">
                                <a href="https://uplifteducation.org/apply/">Apply Today</a>
                                <a href="https://uplifteducation.org/application-and-lottery-process/">Application &amp; Lottery Process</a>
                                <a href="https://uplifteducation.org/safety/">Safety</a>
                                <a href="https://uplifteducation.org/frequently-asked-questions/">FAQ</a>
                                <a href="https://uplifteducation.org/look-at-our-schools/">Find Your School</a>
                            </div>
                        </div>
                        <div class="menu-item">
                            <a href="https://uplifteducation.org/contact/">Contact</a>
                        </div>
                    </div>

                    <div class="right-section">
                        <div class="btn-group">
                            <a href="https://uplifteducation.org/apply/" class="top-btn">Apply Today</a>
                            <div class="btn-row">
                                <a href="https://uplifteducation.org/parents/">Parents</a>
                                <a href="https://uplifteducation.org/support/">Donate</a>
                                <a href="https://jobs.uplifteducation.org">Careers</a>
                            </div>
                        </div>
                        <div class="social-icons">
                            <div>
                                <a href="https://www.facebook.com/uplifteducation" class="fab fa-facebook-f"></a>
                                <a href="https://www.instagram.com/uplift_education/" class="fab fa-instagram"></a>
                            </div>
                            <div>
                                <a href="https://www.youtube.com/c/UpliftEducationVideos" class="fab fa-youtube"></a>
                                <a href="https://twitter.com/uplifteducation" class="fab fa-x-twitter"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mobile Navigation -->
            <div class="mob-view">
                <div class="topbar">
                    <a href="https://www.facebook.com/uplifteducation" class="fab fa-facebook-f"></a>
                    <a href="https://www.instagram.com/uplift_education/" class="fab fa-instagram"></a>
                    <a href="https://www.youtube.com/c/UpliftEducationVideos" class="fab fa-youtube"></a>
                    <a href="https://twitter.com/uplifteducation" class="fab fa-x-twitter"></a>
                </div>

                <div class="logo-m">
                    <img src="https://uplifteducation.org/wp-content/uploads/2023/09/logo-blue-yellow_1.svg" alt="Logo" />
                </div>
                <div class="container-m">
                    <div class="menu-m">
                        <div class="menu-text">MENU</div>
                        <div class="menu-icon" onclick="toggleMenu()">☰</div>
                    </div>

                    <div class="buttons">
                        <a href="https://uplifteducation.org/apply/" class="top-btn">Apply Today</a>
                        <a href="https://uplifteducation.org/parents/">Parents</a>
                        <a href="https://uplifteducation.org/support/">Donate</a>
                        <a href="https://jobs.uplifteducation.org">Careers</a>
                    </div>
                </div>

                <ul class="main-menu" id="mainMenu">
                    <li onclick="toggleSubMenu('submenuA')">About Uplift Education ▾
                        <ul class="submenu" id="submenuA">
                            <li><a href="https://uplifteducation.org/about/">Learn Our Story</a></li>
                            <li><a href="https://uplifteducation.org/academics-ib/">Academics / IB</a></li>
                            <!-- Additional menu items... -->
                        </ul>
                    </li>
                    <!-- Additional menu items... -->
                </ul>
            </div>

            <!-- Main Dashboard Content -->
            <div class="container">
                <div id="overlay">
                    <div id="loader">Please wait. Loading...</div>
                </div>

                <div class="header">
                    <img src="https://uplifteducation.org/wp-content/uploads/2024/04/uplift-logo-svg.svg" style="max-width: 300px;">
                    <h1>Dynamic Web Page Generator</h1>
                    <p>Create personalized web pages from Excel data(.csv)</p>
                </div>

                <div class="main-content">
                    <div class="tabs">
                        <button class="tab active" onclick="showTab('upload')">Upload Data</button>
                        <button class="tab" onclick="showTab('manage')">Manage Records</button>
                        <button class="tab" onclick="showTab('preview')">Preview Pages</button>
                    </div>

                    <!-- Upload Tab -->
                    <div id="upload" class="tab-content active">
                        <div class="stats-grid">
                            <div class="stat-card">
                                <h3 id="totalRecords">0</h3>
                                <p>Total Records</p>
                            </div>
                            <div class="stat-card">
                                <h3 id="activePages">0</h3>
                                <p>Active Pages</p>
                            </div>
                        </div>

                        <div class="upload-section">
                            <h3>Upload CSV File</h3>
                            <p>Upload your Excel file (csv) to generate personalized pages<br />
                        Need help converting? <a href="https://convertio.co/xls-csv/" target="_blank">Click here</a></p>
                            <form id="myFrm" method="POST" enctype="multipart/form-data">
                                <input type="file" name="excelFile" id="excelFile" class="file-input" accept=".csv">
                                <label for="excelFile" class="file-label">Choose Excel File(csv)</label>
                                <div id="fileName" style="margin-top: 10px; font-weight: bold;"></div>
                                <div style="margin-top: 20px;">
                                    <input type="submit" class="btn btn-primary" value="Upload" id="uploadBtn">
                                </div>
                            </form>
                        </div>

                        <div id="uploadStatus"></div>
                        <div id="dataPreview"></div>
                    </div>

                    <!-- Manage Records Tab -->
                    <div id="manage" class="tab-content">
                        <div style="margin-bottom: 20px;">
                            <button class="btn btn-primary" onclick="refreshRecords();">Refresh Data</button>
                            <button class="btn btn-danger" onclick="deleteRecord('0', 'Are you sure you want to delete all records?');">Clear All Records</button>
                            <button class="btn btn-primary" onclick="window.location.href = 'downloadCSVWithCredits.php'">Download csv(With credits)</button>
                            <button class="btn btn-primary" onclick="window.location.href = 'downloadCSVWithoutCredit.php'">Download csv(Without credit)</button>
                            <button class="btn btn-primary" onclick="window.location.href = 'downloadDuplicateWithCredit.php'">Download csv(Duplicate mail with credit)</button>
                        </div>

                        <div id="recordsTable">
                            <table id="tbl_Record_Table" class="data-table"></table>
                            <div class="scrolling-navbar" id="numberList" style="text-align: center;">
                            </div>
                        </div>
                    </div>

                    <!-- Preview Pages Tab -->
                    <div id="preview" class="tab-content">
                        <div class="form-group">
                            <label class="form-label">Select Record to Preview</label>
                            <select class="form-control" id="previewSelect">
                            </select>
                        </div>

                        <div id="pagePreview"></div>
                        <div id="pageUrl"></div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
<footer>
<div class="triangle-svg">
    <svg viewBox="0 0 200 100" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
      <polygon points="0,0 0,100 200,50" />
    </svg>
  </div>
    <div style="background-color: #0067B1; min-height: 30px; width: 100%; margin-top: -20px;"></div>
    <div class="footer-top" style="padding-top: 50px;">
        <div class="footer-logo">
            <img src="https://uplifteducation.org/wp-content/uploads/2023/09/logo-blue-yellow_1.svg" alt="Uplift Logo">
            <div class="footer-desc">
                Uplift’s mission is to create and sustain public schools of excellence that empower students to reach their highest potential in college and the global marketplace and that inspire in students a life-long love of learning, achievement, and service in order to positively change their world.
            </div>
        </div>
        <div class="footer-links">
            <h3 style="text-align: center;">More Links</h3>
            <a href="https://uplifteducation.org/contact/">Contact us</a>
            <a href="https://uplifteducation.org/apply/">Apply</a>
            <a href="https://uplifteducation.org/about/leadership/">Leadership</a>
            <a href="https://www.upliftparent.org/Page/14389">Board of Directors</a>
            <a href="https://www.upliftparent.org/Page/17442">Alumni</a>
            <a href="https://uplifteducation.org/news-media/">News / Media</a>
            <a href="https://uplifteducation.org/annual-reports/">Annual Reports</a>
            <a href="https://uplifteducation.org/website-accessibility/">Website Accessibility</a>
            <a href="https://uplifteducation.org/mailing-list/">Sign Up For Emails</a>
            <a href="https://uplifteducation.org/privacy-policy/">Privacy Policy</a>
            <a href="https://www.upliftparent.org/domain/3128">Reports & Policies</a>
            <a href="https://uplifteducation.org/programs/social-emotional-health/report-discrimination/">Title IX</a>
            <a href="https://www.upliftparent.org/esser">ESSER/RIPICS</a>
            <a href="https://www.upliftparent.org/Page/15656">Report A Concern</a>
        </div>
    </div>

    <div class="footer-top" style="margin-top: 50px; color: #006cb9; font-size: 15px; line-height: 1.6; text-align: center;">
        <p><b>Uplift Education Board of Directors:</b> Rev. Dr. Lael Melville-Chairman, John McPherson-Vice Chairman, Marcia Aaron, Delina Barbosa, John Beckert, Dr. Michielle Benson, Melonee Berry, Justin Betzen, Tony Caesar, Simon Chen, Cullum Clark, Berenice Contreras, Adam Cox, Pilar Davies, Tony Dona, Scott Ewing, Ricky Garcia, Mandy Ginsberg, Rose Hawkins, Rusty Jaggers, Cameron Johnson, Sam Kang, Hanna Kim, Laura Martinez, Melissa McNeil, Harold Montgomery, Yanela Montoya, Todd Rapp, Giovanny Sanchez, James Stanton, Tracy Syler-Jones, Ed Tauriac, Christine VanDeVelde, Peter Zwick,  <b>Uplift Education CEO</b>: Yasmin Bhatia.</p>
    </div>

    <div class="footer-bottom">
        <div class="footer-buttons">
            <div class="btn-gray"><a href="http://upliftparent.org/">Visit Uplift Parent</a></div>
            <div class="btn-green"><a href="https://uplifteducation.org/support/">Support Uplift</a></div>
            <div class="btn-blue"><a href="https://jobs.uplifteducation.org/">Careers</a></div>
        </div>
    </div>

    <div class="footer-credits">
        <div style="color: #9ab5cb;">© Copyright 2025 Uplift Education</div>
        <div class="social-icons-f">
            <a href="https://www.facebook.com/uplifteducation" class="fab fa-facebook-f"></a>
            <a href="https://www.instagram.com/uplift_education/" class="fab fa-instagram"></a>
            <a href="https://www.youtube.com/c/UpliftEducationVideos" class="fab fa-youtube"></a>
            <a href="https://twitter.com/uplifteducation" class="fab fa-x-twitter"></a>
            <a href="https://twitter.com/uplifteducation" class="fas fa-blog"></a>
        </div>
    </div>
</footer>
        </div>

        <script>
            // Tab functionality
            function showTab(tabName) {
                if (!isAuthenticated) return;

                const tabContents = document.querySelectorAll('.tab-content');
                tabContents.forEach(content => content.classList.remove('active'));

                const tabs = document.querySelectorAll('.tab');
                tabs.forEach(tab => tab.classList.remove('active'));

                document.getElementById(tabName).classList.add('active');
                event.target.classList.add('active');
            }

            // File upload functionality
            function setupFileUpload() {
                document.getElementById('excelFile').addEventListener('change', function (e) {
                    const file = e.target.files[0];
                    if (file) {
                        document.getElementById('fileName').textContent = `Selected: ${file.name}`;
                        document.getElementById('uploadBtn').disabled = false;
                    } else {
                        document.getElementById('fileName').textContent = '';
                        document.getElementById('uploadBtn').disabled = true;
                    }
                });
            }

            function refreshRecords() {
                if (!isAuthenticated) return;
                LoadNoOfRecords(currentPage);
                showAlert('Records refreshed!', 'success');
            }

            function showAlert(message, type) {
                const alertDiv = document.getElementById('uploadStatus');
                alertDiv.innerHTML = `<div class="alert alert-${type}">${message}</div>`;

                setTimeout(() => {
                    alertDiv.innerHTML = '';
                }, 5000);
            }

            function copyToClipboard(text) {
                navigator.clipboard.writeText(text).then(() => {
                    showAlert('URL copied to clipboard!', 'success');
                });
            }

            function toggleMenu() {
                const menu = document.getElementById("mainMenu");
                menu.style.display = menu.style.display === "block" ? "none" : "block";
            }

            function toggleSubMenu(a) {
                const submenu = document.getElementById(a);
                submenu.style.display = submenu.style.display === "block" ? "none" : "block";
            }

            // Initialize once authenticated
            document.addEventListener('DOMContentLoaded', function() {
                setupFileUpload();
            });
        </script>
    </body>
<script>'undefined'=== typeof _trfq || (window._trfq = []);'undefined'=== typeof _trfd && (window._trfd=[]),_trfd.push({'tccl.baseHost':'secureserver.net'},{'ap':'cpbh-mt'},{'server':'p3plmcpnl502372'},{'dcenter':'p3'},{'cp_id':'10245059'},{'cp_cl':'8'}) // Monitoring performance to make your website faster. If you want to opt-out, please contact web hosting support.</script><script src='https://img1.wsimg.com/traffic-assets/js/tccl.min.js'></script></html>