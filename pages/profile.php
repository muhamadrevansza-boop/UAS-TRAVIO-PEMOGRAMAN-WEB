<?php
require_once __DIR__ . '/../includes/auth.php';

$role    = $_SESSION['role'];
$uid     = (int)$_SESSION['user_id'];
$page_title      = $role === 'admin' ? 'Profile Admin' : 'Profile';
$breadcrumb_parent = 'Account';

// ── Ambil data user + profile dari DB ────────────────────────────────────────
$q = mysqli_query($conn,
    "SELECT u.id, u.username, u.nama_lengkap, u.email, u.no_telepon, u.foto_profil, u.role,
            up.bio, up.kota, up.negara, up.tanggal_lahir
     FROM users u
     LEFT JOIN user_profiles up ON up.user_id = u.id
     WHERE u.id = $uid LIMIT 1"
);
$user = $q ? mysqli_fetch_assoc($q) : [];

if (!$user) {
    // Fallback ke session jika query gagal
    $user = [
        'username'     => $_SESSION['username'],
        'nama_lengkap' => $_SESSION['nama_lengkap'] ?? '',
        'email'        => '',
        'no_telepon'   => '',
        'foto_profil'  => 'avatar5.png',
        'bio'          => '',
        'kota'         => '',
        'negara'       => 'Indonesia',
        'tanggal_lahir'=> '',
    ];
}

$foto = !empty($user['foto_profil']) ? $user['foto_profil'] : 'avatar5.png';
$nama = !empty($user['nama_lengkap']) ? $user['nama_lengkap'] : $user['username'];

// ── Rekening (user only) ──────────────────────────────────────────────────────
$rekenings = [];
if ($role === 'user') {
    $rq = mysqli_query($conn,
        "SELECT * FROM rekening WHERE user_id = $uid ORDER BY is_primary DESC, id ASC"
    );
    if ($rq) while ($r = mysqli_fetch_assoc($rq)) $rekenings[] = $r;
}

// ── Riwayat Booking (user only, hanya milik sendiri) ─────────────────────────
$bookings_user = [];
if ($role === 'user') {
    $bq = mysqli_query($conn,
        "SELECT b.booking_code, b.travel_date, b.total_harga, b.status, b.created_at,
                p.name AS package_name
         FROM bookings b
         JOIN packages p ON p.id = b.package_id
         WHERE b.user_id = $uid
         ORDER BY b.created_at DESC LIMIT 5"
    );
    if ($bq) while ($row = mysqli_fetch_assoc($bq)) $bookings_user[] = $row;
}

// ── Riwayat Refund (user only, hanya milik sendiri) ───────────────────────────
$refunds_user = [];
if ($role === 'user') {
    $rfq = mysqli_query($conn,
        "SELECT rf.id, rf.jumlah, rf.status, rf.catatan, rf.created_at,
                b.booking_code,
                rk.nama_bank, rk.no_rekening, rk.nama_pemilik
         FROM refunds rf
         JOIN bookings b ON b.id = rf.booking_id
         LEFT JOIN rekening rk ON rk.id = rf.rekening_id
         WHERE rf.user_id = $uid
         ORDER BY rf.created_at DESC LIMIT 5"
    );
    if ($rfq) while ($row = mysqli_fetch_assoc($rfq)) $refunds_user[] = $row;
}

// ── Pesan flash dari query string ─────────────────────────────────────────────
$flash_ok  = $_GET['ok']  ?? '';
$flash_err = $_GET['err'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/png" href="../dist/img/logo.png">
    <title>Travio | <?= htmlspecialchars($page_title) ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,900"/>
    <link href="../dist/css/nucleo-icons.css" rel="stylesheet"/>
    <link href="../dist/css/nucleo-svg.css" rel="stylesheet"/>
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link id="pagestyle" href="../dist/css/material-dashboard.css" rel="stylesheet"/>
    <link rel="stylesheet" href="../dist/css/profile.css">
    <link rel="stylesheet" href="../dist/css/media.css">
    <style>
        .rekening-card { border:1.5px solid #e9ecef; border-radius:12px; padding:16px 18px; margin-bottom:12px; background:#fafafa; transition:box-shadow .2s; }
        .rekening-card:hover { box-shadow:0 4px 16px rgba(52,71,103,.10); }
        .rekening-card.primary { border-color:#344767; background:#f0f2f8; }
        .badge-primary-bank { background:#344767; color:#fff; font-size:10px; border-radius:20px; padding:2px 8px; }
        .flash-alert { border-radius:10px; padding:10px 16px; margin-bottom:16px; font-size:13px; font-weight:500; }
        .flash-ok  { background:#e8f5e9; color:#2e7d32; border:1px solid #c8e6c9; }
        .flash-err { background:#ffebee; color:#c62828; border:1px solid #ffcdd2; }
        .section-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:.07em; color:#8392a5; margin-bottom:10px; }
    </style>
</head>
<body class="g-sidenav-show bg-gray-100">
<?php include '../includes/sidebar.php'; ?>
<main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <?php include '../includes/navbar.php'; ?>
    <div class="container-fluid py-4">

        <?php if ($flash_ok): ?>
        <div class="flash-alert flash-ok"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($flash_ok) ?></div>
        <?php endif; ?>
        <?php if ($flash_err): ?>
        <div class="flash-alert flash-err"><i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($flash_err) ?></div>
        <?php endif; ?>

        <!-- ── Hero Profile ──────────────────────────────────────────── -->
        <div class="profile-hero card shadow-sm mb-4">
            <div class="profile-cover"></div>
            <div class="profile-info px-4 pb-4">
                <div class="d-flex align-items-end justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-end gap-3">
                        <div class="profile-avatar-wrap">
                            <img src="../dist/img/<?= htmlspecialchars($foto) ?>"
                                 alt="Avatar" class="profile-avatar" id="profileAvatar"
                                 onerror="this.src='../dist/img/avatar5.png'">
                            <label class="avatar-edit-btn" title="Ganti Foto" style="cursor:pointer">
                                <i class="material-symbols-rounded">photo_camera</i>
                                <input type="file" accept="image/*" id="avatarInput" hidden>
                            </label>
                        </div>
                        <div class="pb-2">
                            <h4 class="mb-0 fw-bold" id="displayName"><?= htmlspecialchars($nama) ?></h4>
                            <p class="text-sm text-secondary mb-0">
                                <?= $role === 'admin' ? 'Administrator' : 'Travel Enthusiast' ?>
                                · @<?= htmlspecialchars($user['username']) ?>
                            </p>
                        </div>
                    </div>
                    <button class="btn bg-gradient-dark btn-sm px-4" id="editProfileBtn">
                        <i class="material-symbols-rounded me-1" style="font-size:16px;vertical-align:-3px">edit</i> Edit Profile
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- ── Kolom Kiri: Personal Info ─────────────────────────── -->
            <div class="col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-header pb-0">
                        <h6 class="mb-0"><i class="material-symbols-rounded me-2 text-dark" style="font-size:18px;vertical-align:-4px">person</i>Informasi Pribadi</h6>
                    </div>
                    <div class="card-body pt-3">

                        <!-- Form Edit (hidden by default) -->
                        <form id="profileForm" action="../scripts/profile_save.php" method="POST" enctype="multipart/form-data" class="d-none">
                            <input type="hidden" name="foto_existing" value="<?= htmlspecialchars($foto) ?>">
                            <input type="file" name="foto_file" id="fotoFileInput" accept="image/*" style="display:none">

                            <div class="mb-2">
                                <label class="text-xs text-secondary fw-semibold text-uppercase">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control form-control-sm"
                                       value="<?= htmlspecialchars($user['nama_lengkap'] ?? '') ?>" required>
                            </div>
                            <div class="mb-2">
                                <label class="text-xs text-secondary fw-semibold text-uppercase">Email</label>
                                <input type="email" name="email" class="form-control form-control-sm"
                                       value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                            </div>
                            <div class="mb-2">
                                <label class="text-xs text-secondary fw-semibold text-uppercase">No. Telepon</label>
                                <input type="text" name="no_telepon" class="form-control form-control-sm"
                                       value="<?= htmlspecialchars($user['no_telepon'] ?? '') ?>">
                            </div>
                            <div class="mb-2">
                                <label class="text-xs text-secondary fw-semibold text-uppercase">Kota</label>
                                <input type="text" name="kota" class="form-control form-control-sm"
                                       value="<?= htmlspecialchars($user['kota'] ?? '') ?>">
                            </div>
                            <div class="mb-2">
                                <label class="text-xs text-secondary fw-semibold text-uppercase">Negara</label>
                                <input type="text" name="negara" class="form-control form-control-sm"
                                       value="<?= htmlspecialchars($user['negara'] ?? 'Indonesia') ?>">
                            </div>
                            <div class="mb-2">
                                <label class="text-xs text-secondary fw-semibold text-uppercase">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control form-control-sm"
                                       value="<?= htmlspecialchars($user['tanggal_lahir'] ?? '') ?>">
                            </div>
                            <div class="mb-3">
                                <label class="text-xs text-secondary fw-semibold text-uppercase">Bio</label>
                                <textarea name="bio" class="form-control form-control-sm" rows="3"
                                          placeholder="Ceritakan sedikit tentang dirimu..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                            </div>
                            <div class="d-flex gap-2">
                                <button type="submit" class="btn bg-gradient-dark btn-sm px-3">Simpan</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm px-3" id="cancelEditBtn">Batal</button>
                            </div>
                        </form>

                        <!-- View Mode -->
                        <div id="profileView">
                            <?php
                            $fields_view = [
                                ['label'=>'Nama Lengkap',  'val'=> $user['nama_lengkap'] ?? '-'],
                                ['label'=>'Username',       'val'=> $user['username']],
                                ['label'=>'Email',          'val'=> $user['email'] ?? '-'],
                                ['label'=>'No. Telepon',    'val'=> $user['no_telepon'] ?? '-'],
                                ['label'=>'Kota',           'val'=> $user['kota'] ?? '-'],
                                ['label'=>'Negara',         'val'=> $user['negara'] ?? 'Indonesia'],
                                ['label'=>'Tanggal Lahir',  'val'=> $user['tanggal_lahir'] ?? '-'],
                                ['label'=>'Bio',            'val'=> $user['bio'] ?? '-'],
                            ];
                            foreach ($fields_view as $i => $f):
                            ?>
                            <?php if ($i > 0): ?><hr class="horizontal dark my-2"><?php endif; ?>
                            <div class="profile-field mb-2">
                                <label class="text-xs text-secondary fw-semibold text-uppercase"><?= $f['label'] ?></label>
                                <p class="mb-0 fw-semibold"><?= htmlspecialchars($f['val'] ?: '-') ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ── Kolom Kanan ────────────────────────────────────────── -->
            <div class="col-lg-7">

                <?php if ($role === 'user'): ?>
                <!-- ── REKENING BANK (User only) ─────────────────────── -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0"><i class="material-symbols-rounded me-2 text-dark" style="font-size:18px;vertical-align:-4px">account_balance</i>Rekening Bank</h6>
                            <p class="text-xs text-secondary mb-0">Digunakan sebagai tujuan refund</p>
                        </div>
                        <button class="btn bg-gradient-dark btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahRekening">
                            <i class="material-symbols-rounded me-1" style="font-size:14px;vertical-align:-2px">add</i> Tambah
                        </button>
                    </div>
                    <div class="card-body pt-3">
                        <?php if (empty($rekenings)): ?>
                        <div class="text-center py-3">
                            <i class="material-symbols-rounded d-block mb-1" style="font-size:36px;color:#ccc">account_balance</i>
                            <p class="text-sm text-secondary mb-0">Belum ada rekening terdaftar</p>
                        </div>
                        <?php else: foreach ($rekenings as $rek): ?>
                        <div class="rekening-card <?= $rek['is_primary'] ? 'primary' : '' ?>">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <span class="fw-bold text-sm"><?= htmlspecialchars($rek['nama_bank']) ?></span>
                                        <?php if ($rek['is_primary']): ?>
                                        <span class="badge-primary-bank">Utama</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="text-sm mb-0 font-monospace"><?= htmlspecialchars($rek['no_rekening']) ?></p>
                                    <p class="text-xs text-secondary mb-0"><?= htmlspecialchars($rek['nama_pemilik']) ?></p>
                                </div>
                                <div class="d-flex gap-1">
                                    <?php if (!$rek['is_primary']): ?>
                                    <form method="POST" action="../scripts/rekening_primary.php" style="display:inline">
                                        <input type="hidden" name="id" value="<?= (int)$rek['id'] ?>">
                                        <button type="submit" class="btn btn-xs btn-outline-dark py-1 px-2" style="font-size:11px;border-radius:6px" title="Set Utama">
                                            <i class="bi bi-star"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    <button class="btn btn-xs btn-outline-warning py-1 px-2" style="font-size:11px;border-radius:6px"
                                            onclick="editRekening(<?= htmlspecialchars(json_encode($rek)) ?>)" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <form method="POST" action="../scripts/rekening_delete.php" style="display:inline"
                                          onsubmit="return confirm('Hapus rekening <?= htmlspecialchars(addslashes($rek['nama_bank'])) ?> - <?= htmlspecialchars($rek['no_rekening']) ?>?')">
                                        <input type="hidden" name="id" value="<?= (int)$rek['id'] ?>">
                                        <button type="submit" class="btn btn-xs btn-outline-danger py-1 px-2" style="font-size:11px;border-radius:6px" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; endif; ?>
                    </div>
                </div>

                <!-- ── RIWAYAT BOOKING (User only) ─────────────────────── -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header pb-0 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><i class="material-symbols-rounded me-2 text-dark" style="font-size:18px;vertical-align:-4px">calendar_month</i>Riwayat Booking</h6>
                        <a href="booking.php" class="btn btn-sm btn-outline-dark">Lihat Semua</a>
                    </div>
                    <div class="card-body px-0 pb-2">
                        <div class="table-responsive">
                            <table class="table table-sm align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-xs text-secondary ps-3">Kode</th>
                                        <th class="text-xs text-secondary">Paket</th>
                                        <th class="text-xs text-secondary">Tgl Travel</th>
                                        <th class="text-xs text-secondary">Total</th>
                                        <th class="text-xs text-secondary">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($bookings_user)): ?>
                                    <tr><td colspan="5" class="text-center py-3 text-xs text-secondary">Belum ada booking</td></tr>
                                <?php else: foreach ($bookings_user as $bk):
                                    $badge = ['pending'=>'warning','confirmed'=>'success','cancelled'=>'danger','completed'=>'info'][$bk['status']] ?? 'secondary';
                                ?>
                                    <tr>
                                        <td class="ps-3"><span class="text-xs font-weight-bold"><?= htmlspecialchars($bk['booking_code']) ?></span></td>
                                        <td><span class="text-xs"><?= htmlspecialchars($bk['package_name']) ?></span></td>
                                        <td><span class="text-xs"><?= htmlspecialchars($bk['travel_date']) ?></span></td>
                                        <td><span class="text-xs font-weight-bold">$<?= number_format($bk['total_harga']) ?></span></td>
                                        <td><span class="badge badge-sm bg-gradient-<?= $badge ?>"><?= ucfirst($bk['status']) ?></span></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- ── RIWAYAT REFUND (User only) ─────────────────────── -->
                <div class="card shadow-sm">
                    <div class="card-header pb-0">
                        <h6 class="mb-0"><i class="material-symbols-rounded me-2 text-dark" style="font-size:18px;vertical-align:-4px">currency_exchange</i>Riwayat Refund</h6>
                        <p class="text-xs text-secondary mb-0">Status pengembalian dana</p>
                    </div>
                    <div class="card-body px-0 pb-2">
                        <div class="table-responsive">
                            <table class="table table-sm align-items-center mb-0">
                                <thead>
                                    <tr>
                                        <th class="text-xs text-secondary ps-3">Booking</th>
                                        <th class="text-xs text-secondary">Jumlah</th>
                                        <th class="text-xs text-secondary">Rekening Tujuan</th>
                                        <th class="text-xs text-secondary">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if (empty($refunds_user)): ?>
                                    <tr><td colspan="4" class="text-center py-3 text-xs text-secondary">Belum ada refund</td></tr>
                                <?php else: foreach ($refunds_user as $rf):
                                    $rbadge = ['pending'=>'warning','approved'=>'success','rejected'=>'danger'][$rf['status']] ?? 'secondary';
                                    $rek_info = $rf['nama_bank'] ? "{$rf['nama_bank']} - {$rf['no_rekening']}" : 'Rekening tidak tersedia';
                                ?>
                                    <tr>
                                        <td class="ps-3"><span class="text-xs font-weight-bold"><?= htmlspecialchars($rf['booking_code']) ?></span></td>
                                        <td><span class="text-xs font-weight-bold">$<?= number_format($rf['jumlah']) ?></span></td>
                                        <td><span class="text-xs"><?= htmlspecialchars($rek_info) ?></span></td>
                                        <td>
                                            <span class="badge badge-sm bg-gradient-<?= $rbadge ?>"><?= ucfirst($rf['status']) ?></span>
                                            <?php if ($rf['catatan']): ?>
                                            <i class="bi bi-info-circle text-secondary ms-1" title="<?= htmlspecialchars($rf['catatan']) ?>" style="font-size:12px"></i>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <?php else: ?>
                <!-- ── INFO ADMIN (role=admin, tidak ada rekening) ────── -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body py-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="icon icon-md icon-shape bg-gradient-dark shadow-dark text-center border-radius-lg me-3">
                                <i class="material-symbols-rounded opacity-10">admin_panel_settings</i>
                            </div>
                            <div>
                                <h6 class="mb-0">Akun Administrator</h6>
                                <p class="text-xs text-secondary mb-0">Akses penuh ke seluruh sistem Travio</p>
                            </div>
                        </div>
                        <hr class="horizontal dark my-2">
                        <div class="row g-3 mt-1">
                            <div class="col-6">
                                <?php
                                $rd = mysqli_query($conn, "SELECT COUNT(*) AS c FROM destinations");
                                $nd = $rd ? (int)(mysqli_fetch_assoc($rd)['c'] ?? 0) : 0;
                                ?>
                                <div class="text-center p-3 rounded" style="background:#f8f9fa">
                                    <h4 class="fw-bold mb-0"><?= $nd ?></h4>
                                    <p class="text-xs text-secondary mb-0">Destinasi Dikelola</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <?php
                                $rb2 = mysqli_query($conn, "SELECT COUNT(*) AS c FROM bookings");
                                $nb  = $rb2 ? (int)(mysqli_fetch_assoc($rb2)['c'] ?? 0) : 0;
                                ?>
                                <div class="text-center p-3 rounded" style="background:#f8f9fa">
                                    <h4 class="fw-bold mb-0"><?= $nb ?></h4>
                                    <p class="text-xs text-secondary mb-0">Total Booking</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-3 d-flex gap-2">
                            <a href="destinations_manage.php" class="btn bg-gradient-dark btn-sm">Manage Destination</a>
                            <a href="bookings_manage.php" class="btn btn-outline-dark btn-sm">Manage Booking</a>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

            </div><!-- /col-lg-7 -->
        </div><!-- /row -->
    </div>

    <?php include '../includes/footer.php'; ?>
</main>

<!-- ── Modal Tambah Rekening ──────────────────────────────────────────────── -->
<?php if ($role === 'user'): ?>
<div class="modal fade" id="modalTambahRekening" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title" id="modalRekeningTitle">Tambah Rekening Bank</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="../scripts/rekening_save.php" id="formRekening">
                <div class="modal-body">
                    <input type="hidden" name="id" id="rek_id" value="">
                    <div class="mb-3">
                        <label class="form-label text-xs fw-semibold text-uppercase text-secondary">Nama Bank</label>
                        <select name="nama_bank" id="rek_nama_bank" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Bank --</option>
                            <?php foreach (['BCA','BNI','BRI','Mandiri','BSI','CIMB Niaga','Permata','Danamon','BTN','Jenius','OVO','GoPay','Dana','SeaBank','Jago'] as $bank): ?>
                            <option value="<?= $bank ?>"><?= $bank ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs fw-semibold text-uppercase text-secondary">Nomor Rekening</label>
                        <input type="text" name="no_rekening" id="rek_no" class="form-control form-control-sm font-monospace"
                               placeholder="Contoh: 1234567890" required maxlength="30">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-xs fw-semibold text-uppercase text-secondary">Nama Pemilik Rekening</label>
                        <input type="text" name="nama_pemilik" id="rek_pemilik" class="form-control form-control-sm"
                               placeholder="Sesuai buku tabungan" required maxlength="100">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_primary" id="rek_primary" value="1"
                               <?= empty($rekenings) ? 'checked' : '' ?>>
                        <label class="form-check-label text-sm" for="rek_primary">Jadikan rekening utama</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn bg-gradient-dark btn-sm" id="btnSimpanRekening">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include '../includes/settings-panel.php'; ?>
<script src="../dist/js/core/popper.min.js"></script>
<script src="../dist/js/core/bootstrap.min.js"></script>
<script src="../dist/js/plugins/perfect-scrollbar.min.js"></script>
<script src="../dist/js/plugins/smooth-scrollbar.min.js"></script>
<script>
if (navigator.platform.indexOf('Win') > -1 && document.querySelector('#sidenav-scrollbar')) {
    Scrollbar.init(document.querySelector('#sidenav-scrollbar'), { damping: '0.5' });
}

// ── Toggle edit profile ────────────────────────────────────────────────────
const btnEdit   = document.getElementById('editProfileBtn');
const btnCancel = document.getElementById('cancelEditBtn');
const formEl    = document.getElementById('profileForm');
const viewEl    = document.getElementById('profileView');

btnEdit?.addEventListener('click', () => {
    formEl.classList.remove('d-none');
    viewEl.classList.add('d-none');
    btnEdit.classList.add('d-none');
});
btnCancel?.addEventListener('click', () => {
    formEl.classList.add('d-none');
    viewEl.classList.remove('d-none');
    btnEdit.classList.remove('d-none');
});

// ── Preview foto sebelum upload ───────────────────────────────────────────
const avatarInput = document.getElementById('avatarInput');
const fotoInput   = document.getElementById('fotoFileInput');
avatarInput?.addEventListener('change', function() {
    if (!this.files[0]) return;
    // Copy file ke hidden input form
    const dt = new DataTransfer();
    dt.items.add(this.files[0]);
    if (fotoInput) fotoInput.files = dt.files;
    // Preview
    const reader = new FileReader();
    reader.onload = e => document.getElementById('profileAvatar').src = e.target.result;
    reader.readAsDataURL(this.files[0]);
});

// ── Edit Rekening: isi modal dengan data existing ────────────────────────
function editRekening(data) {
    document.getElementById('modalRekeningTitle').textContent = 'Edit Rekening Bank';
    document.getElementById('rek_id').value        = data.id;
    document.getElementById('rek_nama_bank').value = data.nama_bank;
    document.getElementById('rek_no').value        = data.no_rekening;
    document.getElementById('rek_pemilik').value   = data.nama_pemilik;
    document.getElementById('rek_primary').checked = data.is_primary == '1';
    const modal = new bootstrap.Modal(document.getElementById('modalTambahRekening'));
    modal.show();
}

// Reset modal saat tutup (untuk add baru setelah edit)
document.getElementById('modalTambahRekening')?.addEventListener('hidden.bs.modal', function() {
    document.getElementById('modalRekeningTitle').textContent = 'Tambah Rekening Bank';
    document.getElementById('formRekening').reset();
    document.getElementById('rek_id').value = '';
});

// ── Auto-hide flash alert ─────────────────────────────────────────────────
document.querySelectorAll('.flash-alert').forEach(el => {
    setTimeout(() => el.style.display = 'none', 4000);
});
</script>
<script async defer src="https://buttons.github.io/buttons.js"></script>
<script src="../dist/js/material-dashboard.min.js?v=3.2.0"></script>
</body>
</html>
