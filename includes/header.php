<!DOCTYPE html>
<html lang="lo">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title : 'ລະບົບຈັດການລາຍຊື່ວັດໃນລາວ' ?></title>
    
    <!-- ✅ Font Lao -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- ✅ Google Fonts for English -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- ✅ Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ✅ Font Awesome 6.5.0 -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <!-- ✅ SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- ✅ Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <!-- ✅ Custom CSS -->
    <style>
        :root {
            --temple-gold: #DAA520;
            --temple-dark-gold: #B8860B;
            --temple-brown: #8B4513;
            --temple-dark-brown: #654321;
            --temple-light-gold: #F5E6A3;
            --temple-cream: #FFF8DC;
            --temple-red: #DC143C;
            --temple-orange: #FF8C00;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Noto Sans Lao', 'Inter', sans-serif;
            background: linear-gradient(135deg, var(--temple-cream) 0%, #faf5e6 100%);
            color: #2c2c2c;
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Beautiful gradient background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(218, 165, 32, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(139, 69, 19, 0.1) 0%, transparent 50%),
                linear-gradient(135deg, var(--temple-cream) 0%, #faf5e6 100%);
            z-index: -1;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', 'Noto Sans Lao', serif;
            font-weight: 600;
            color: var(--temple-brown);
            text-shadow: 0 1px 2px rgba(0,0,0,0.1);
        }

        .main-content {
            min-height: calc(100vh - 200px);
            padding: 2rem 0;
        }

        /* Card Styling */
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 
                0 8px 25px rgba(139, 69, 19, 0.15),
                0 3px 10px rgba(218, 165, 32, 0.1);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
            overflow: hidden;
        }

       /* .card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--temple-gold), var(--temple-orange), var(--temple-red));
} */

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 
                0 15px 35px rgba(139, 69, 19, 0.2),
                0 5px 15px rgba(218, 165, 32, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, var(--temple-gold) 0%, var(--temple-dark-gold) 100%);
            color: white;
            border: none;
            padding: 1.5rem;
            font-weight: 600;
            text-align: center;
            position: relative;
        }

        .card-header::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 15px solid transparent;
            border-right: 15px solid transparent;
            border-top: 10px solid var(--temple-dark-gold);
        }

        /* Button Styling */
        .btn-temple {
            background: linear-gradient(135deg, var(--temple-gold) 0%, var(--temple-dark-gold) 100%);
            border: 2px solid var(--temple-gold);
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 25px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
        }

        .btn-temple::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-temple:hover::before {
            left: 100%;
        }

        .btn-temple:hover {
            background: linear-gradient(135deg, var(--temple-dark-gold) 0%, var(--temple-brown) 100%);
            border-color: var(--temple-brown);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(139, 69, 19, 0.3);
            color: white;
        }

        .btn-temple-outline {
            background: transparent;
            border: 2px solid var(--temple-gold);
            color: var(--temple-brown);
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .btn-temple-outline:hover {
            background: var(--temple-gold);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(218, 165, 32, 0.3);
        }

        /* Form Styling */
        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }

        .form-control:focus {
            border-color: var(--temple-gold);
            box-shadow: 0 0 0 0.2rem rgba(218, 165, 32, 0.25);
            background: white;
        }

        .form-label {
            font-weight: 600;
            color: var(--temple-brown);
            margin-bottom: 8px;
        }

        /* Table Styling */
        .table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .table thead th {
            background: linear-gradient(135deg, var(--temple-gold) 0%, var(--temple-dark-gold) 100%);
            color: white;
            font-weight: 600;
            border: none;
            padding: 18px 15px;
            text-align: center;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: rgba(218, 165, 32, 0.1);
            transform: scale(1.01);
        }

        .table tbody td {
            padding: 15px;
            border-color: #f0f0f0;
            vertical-align: middle;
        }

        /* Alert Styling */
        .alert {
            border: none;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            bottom: 0;
            width: 5px;
            background: currentColor;
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
            border-left: 5px solid #28a745;
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
            border-left: 5px solid #dc3545;
        }

        .alert-warning {
            background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
            color: #856404;
            border-left: 5px solid #ffc107;
        }

        .alert-info {
            background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
            color: #0c5460;
            border-left: 5px solid #17a2b8;
        }

        /* Animation */
        .fade-in {
            animation: fadeIn 0.8s ease-in;
        }

        .slide-up {
            animation: slideUp 0.6s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(30px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .card {
                margin-bottom: 1rem;
            }
            
            .btn-temple, .btn-temple-outline {
                padding: 10px 20px;
                font-size: 14px;
            }
            
            .table {
                font-size: 14px;
            }
            
            .main-content {
                padding: 1rem 0;
            }
        }

        /* Loading Animation */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, var(--temple-gold), var(--temple-brown));
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, var(--temple-brown), var(--temple-dark-brown));
        }
  .wrapper {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

main.flex-fill {
  flex: 1;

}

    </style>
</head>
<body class="fade-in">
 

  <div class="wrapper d-flex flex-column min-vh-100">
    