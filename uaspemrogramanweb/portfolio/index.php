<?php
session_start();
require 'koneksi.php';

$result = $conn->query('SELECT * FROM pengalaman ORDER BY id DESC');
$pengalaman = $result->fetch_all(MYSQLI_ASSOC);
$isLoggedIn = isset($_SESSION['user_id']);
$logoutMessage = '';

if (isset($_GET['logged_out']) && $_GET['logged_out'] == '1') {
    $logoutMessage = 'Anda berhasil logout.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['hapus_id'])) {
    $id = (int) $_POST['hapus_id'];
    $stmt = $conn->prepare('DELETE FROM pengalaman WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    header('Location: index.php');
    exit;
}
?>

<!-- penghubung html ke boot strap -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
         :root {
            --primary: #2563eb;
            --secondary: #38bdf8;
            --dark: #0f172a;
            --light: #f8fbff;
        }
        
        * {
            box-sizing: border-box;
        }
        
        a {
            text-decoration: none;
            color: inherit;
        }
        
        body {
            padding-top: 70px;
            background: linear-gradient(135deg, #e0f2fe 0%, #f8fbff 45%, #dbeafe 100%);
            color: var(--dark);
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.9) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        
        .navbar-brand {
            font-size: 1.1rem;
            letter-spacing: 0.04em;
        }
        
        .navbar .nav-link {
            font-weight: 600;
            color: #334155;
            transition: color 0.2s ease;
        }
        
        .navbar .nav-link:hover {
            color: var(--primary);
        }
        
        section {
            padding: 2rem 0;
        }
        
        #About_Me .container {
            min-height: 80vh;
            padding-block: 2rem;
        }
        
        #About_Me img {
            width: 220px;
            height: 220px;
            object-fit: cover;
            border: 6px solid #ffffff;
            box-shadow: 0 16px 40px rgba(15, 23, 42, 0.18);
        }
        
        #cv,
        #contac {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: 2px solid #ffffff;
        }
        
        #cv:hover,
        #contac:hover {
            background: linear-gradient(135deg, var(--secondary), var(--primary)) !important;
            color: white !important;
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
        }
        
        #cv a,
        #contac a {
            color: inherit;
            display: block;
            width: 100%;
        }
        
        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: 1px solid rgba(148, 163, 184, 0.2);
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.12);
        }
        
        .card-img-top {
            height: 250px;
            object-fit: cover;
        }
        
        .progress {
            height: 12px;
            border-radius: 999px;
            background-color: #e2e8f0;
            overflow: hidden;
        }
        
        .progress-bar {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 999px;
        }
        
        .social-card {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(6px);
        }
        
        @media (max-width: 768px) {
            body {
                padding-top: 60px;
            }
            #About_Me .d-sm-flex {
                flex-direction: column;
                text-align: center;
            }
            #About_Me img {
                width: 180px;
                height: 180px;
                margin-bottom: 1rem;
            }
            .p-5 {
                padding: 1rem !important;
            }
            .card-img-top {
                height: 200px;
            }
        }
        
        @media (max-width: 576px) {
            .navbar-brand {
                font-size: 1rem;
            }
            #About_Me .container {
                min-height: auto;
                padding-block: 1rem;
            }
            #cv,
            #contac {
                width: 100%;
                margin: 0.35rem 0 !important;
            }
        }
    </style>
</head>

<body style="background-color: lightblue;">
    <?php if ($logoutMessage): ?>
        <div class="container mt-3">
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($logoutMessage) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Navbar start -->
    <nav class="navbar navbar-expand-sm bg-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <span class="fw-bold">M. Riski</span> <span class="fw-bold">Maulidi</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="#About_Me">About_Me</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#skills">Skills</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#Exverience">Exverience</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#My_sosmed">My_sosmed</a>
                    </li>
                    <?php if ($isLoggedIn): ?>
                        <li class="nav-item ms-2">
                            <a class="btn btn-outline-danger rounded-pill px-3" href="logout.php">Logout</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item ms-2">
                            <a class="btn btn-primary rounded-pill px-3" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <!-- Navbar end -->
    <!-- hero banner start -->
    <section id="About_Me">
        <div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
            <div class="d-sm-flex align-items-center">
                <div class="p-0  ">
                    <img src="maulidi.jpeg" alt="M._Riski_Maulidi" height="200" width="200px" class="rounded-circle" <span class="border border-5"></span>>
                </div>
                <div class="p-5">
                    <h3 class="lead">fullstack Develover</h3>
                    <h1 class="fw-bold">M. Riski maulidi</h1>
                    <p style="text-align: justify;">
                        Hello, let me introduce myself. My name is M. Riski Maulidi, familiarly known as Maulidi. I come from East Lombok Regency, West Nusa Tenggara Province. I am currently studying at Hamzanwadi University, majoring in Informatics Education, in my fourth semester.
                        I am passionate about pursuing knowledge, seeking new experiences, and enjoying learning new things, filling my days with productive activities. I am currently developing my graphic design, language, organizational skills, public
                        relations, and English skills. Furthermore, I am focused on seeking new experiences that can help me improve my skills so that in the future, these skills can be useful to those in need.
                    </p>
                    <button class="btn btn-info bg-white rounded-pill border-2 m-2 px-4" id="cv">
                    <a href="https://drive.google.com/file/d/1-QfawSsoC70qrP1M4lzVTAo4j8F8vvUx/view?usp=sharing">My cv</a>
                </button>
                    <button class="btn btn-info bg-white rounded-pill border-2 m-2 px-4" id="contac">
                    <a  href="https://mail.google.com/mail/?view=cm&fs=1&to=riskimaulidi685@gmail.com"
                 target="_blank">Contac Me</a>
                </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Hero Banner end -->
    <!-- SKILS STAR -->
    <section id="skills">
        <div class="container p-5">
            <div class="row justify-content-evenly g-5">
                <h2 class="border-bottom">skills</h2>
                <!-- div public speaking start -->
                <div class="col-md-5 border border-3 p-5 rounded-4">
                    <h4 class="text-center">Public speaking</h4>
                    <div class="p-3">
                        <h6>Verbal:</h6>
                        <div class="progress " role="progressbar" aria-label="Example with label" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: 95%">95%</div>
                        </div>
                    </div>
                    <div class="p-3">
                        <h6>Visual:</h6>
                        <div class="progress " role="progressbar" aria-label="Example with label" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: 90%">90%</div>
                        </div>
                    </div>
                    <div class="p-3">
                        <h6>Vokal:</h6>
                        <div class="progress " role="progressbar" aria-label="Example with label" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: 85%">85%</div>
                        </div>
                    </div>
                    <div class="p-3">
                        <h6>Mental:</h6>
                        <div class="progress " role="progressbar" aria-label="Example with label" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: 100%">100%</div>
                        </div>
                    </div>
                </div>

                <!-- div public speaking end -->
                <div class="col-md-5 border border-3 p-5 rounded-4">
                    <h4 class="text-center">Fullstack Develover</h4>
                    <div class="p-4">
                        <h6>Front End:</h6>
                        <div class="progress " role="progressbar" aria-label="Example with label" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: 80%">80%</div>
                        </div>
                    </div>
                    <div class="p-4">
                        <h6>Back End:</h6>
                        <div class="progress " role="progressbar" aria-label="Example with label" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: 85%">85%</div>
                        </div>
                    </div>
                    <div class="p-4">
                        <h6>UI/UX:</h6>
                        <div class="progress " role="progressbar" aria-label="Example with label" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar" style="width: 90%">90%</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SKILS END -->

    <!-- Exverience start -->
    <section id="Exverience">
        <div class="container p-5">
            <h2 class="border-bottom mb-5">Experience</h2>

            <?php if ($isLoggedIn): ?>
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <a href="admin.php" class="btn btn-primary">Tambah Pengalaman</a>
                    <span class="text-muted">Anda sedang login. Tambah atau hapus pengalaman dari halaman ini.</span>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-3 rounded-4 shadow h-100">
                        <img src="B.jpeg" class="card-img-top rounded-top-4" alt="Experience 1">
                        <div class="card-body">
                            <h5 class="card-title">Duta Bahasa NTB</h5>
                            <p class="card-text">
                                Menjadi finalis Duta Bahasa Provinsi Nusa Tenggara Barat dan berpartisipasi dalam berbagai kegiatan kebahasaan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-3 rounded-4 shadow h-100">
                        <img src="I.jpeg" class="card-img-top rounded-top-4" alt="Experience 2">
                        <div class="card-body">
                            <h5 class="card-title">Guru Informatika</h5>
                            <p class="card-text">
                                Menjadi pengajar mata pelajaran Informatika di SMKS NW Teros
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-3 rounded-4 shadow h-100">
                        <img src="P.JPG" class="card-img-top rounded-top-4" alt="Experience 3">
                        <div class="card-body">
                            <h5 class="card-title">Web Development</h5>
                            <p class="card-text">
                                Mengembangkan website menggunakan HTML, CSS, Bootstrap, JavaScript, Flask, dan MySQL.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-3 rounded-4 shadow h-100">
                        <img src="E.jpg" class="card-img-top rounded-top-4" alt="Experience 4">
                        <div class="card-body">
                            <h5 class="card-title">Community Service</h5>
                            <p class="card-text">
                                Terlibat dalam berbagai kegiatan pengabdian masyarakat dan pemberdayaan literasi digital dan penguasaan Bahasa Inggris.
                            </p>
                        </div>
                    </div>
                </div>

                <?php foreach ($pengalaman as $item): ?>
                    <div class="col-md-6">
                        <div class="card border-3 rounded-4 shadow h-100 position-relative">
                            <?php if ($isLoggedIn): ?>
                                <form method="post" class="position-absolute top-0 end-0 m-2">
                                    <input type="hidden" name="hapus_id" value="<?= (int)$item['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus pengalaman ini?')">Hapus</button>
                                </form>
                            <?php endif; ?>
                            <?php if (!empty($item['nama_file'])): ?>
                                <img src="uploads/<?= htmlspecialchars($item['nama_file']) ?>" class="card-img-top rounded-top-4" alt="<?= htmlspecialchars($item['judul']) ?>">
                            <?php else: ?>
                                <img src="maulidi.jpeg" class="card-img-top rounded-top-4" alt="Default experience">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($item['judul']) ?></h5>
                                <p class="card-text">
                                    <?= nl2br(htmlspecialchars($item['keterangan'])) ?>
                                </p>
                                <?php if (!empty($item['caption'])): ?>
                                    <p class="text-muted small mb-0"><strong>Caption:</strong> <?= htmlspecialchars($item['caption']) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <!-- Exverience end -->
    <!-- sosmed start -->
    <section id="My_sosmed" class="py-5">
        <div class="container">

            <h2 class="border-bottom pb-3 mb-5">
                My Social Media
            </h2>

            <div class="row justify-content-center g-4">

                <!-- Instagram -->
                <div class="col-md-4">
                    <div class="card border-0 shadow rounded-4 h-100 text-center social-card">
                        <div class="card-body p-4">

                            <i class="bi bi-instagram display-3 text-danger"></i>

                            <h4 class="mt-3">
                                Instagram
                            </h4>

                            <p class="text-muted">
                                Follow my activities and portfolio updates.
                            </p>

                            <a href="https://www.instagram.com/maul1diy?igsh=MWQ1YXJyOWh3d3Vicw==" target="_blank" class="btn btn-danger rounded-pill px-4">
                            Visit Instagram
                        </a>

                        </div>
                    </div>
                </div>

                <!-- WhatsApp -->
                <div class="col-md-4">
                    <div class="card border-0 shadow rounded-4 h-100 text-center social-card">
                        <div class="card-body p-4">

                            <i class="bi bi-whatsapp display-3 text-success"></i>

                            <h4 class="mt-3">
                                WhatsApp
                            </h4>

                            <p class="text-muted">
                                Contact me directly for collaboration or projects.
                            </p>

                            <a href="https://wa.me/6283871345907" target="_blank" class="btn btn-success rounded-pill px-4">
                            Chat WhatsApp
                        </a>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </section>
    <!-- sosmed end -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>