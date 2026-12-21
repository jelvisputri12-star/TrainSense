<?php
require_once __DIR__ . "/../includes/auth.php";
requireLogin();
require_once __DIR__ . "/../includes/database.php";

date_default_timezone_set("Asia/Jakarta");

$user = currentUser();
$userName = trim((string) ($user["name"] ?? "Pengguna"));
$firstName = explode(" ", $userName)[0] ?: "Pengguna";
$roleName = ucfirst((string) ($user["role"] ?? "user"));
$currentDate = date("d F Y");

if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

function stationEscape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

function stationRedirect(): void
{
    header("Location: stations.php");
    exit;
}

function setStationFlash(string $type, string $message): void
{
    $_SESSION["station_flash"] = [
        "type" => $type,
        "message" => $message
    ];
}

// CREATE, UPDATE, DELETE
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $submittedToken = (string) ($_POST["csrf_token"] ?? "");

    if (!hash_equals($_SESSION["csrf_token"], $submittedToken)) {
        setStationFlash("error", "Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.");
        stationRedirect();
    }

    $action = (string) ($_POST["action"] ?? "");

    try {
        if ($action === "create" || $action === "update") {
            $stationId = filter_var($_POST["station_id"] ?? null, FILTER_VALIDATE_INT);
            $stationCode = strtoupper(trim((string) ($_POST["station_code"] ?? "")));
            $stationName = trim((string) ($_POST["station_name"] ?? ""));
            $city = trim((string) ($_POST["city"] ?? ""));
            $lineName = trim((string) ($_POST["line_name"] ?? ""));
            $capacityRaw = (string) ($_POST["capacity"] ?? "0");
            $status = (string) ($_POST["status"] ?? "active");
            $capacity = filter_var($capacityRaw, FILTER_VALIDATE_INT);

            if ($action === "update" && (!$stationId || $stationId < 1)) {
                setStationFlash("error", "Data stasiun yang akan diperbarui tidak valid.");
                stationRedirect();
            }

            if ($stationCode === "" || $stationName === "" || $city === "") {
                setStationFlash("error", "Kode stasiun, nama stasiun, dan kota/wilayah wajib diisi.");
                stationRedirect();
            }

            if (strlen($stationCode) > 20 || strlen($stationName) > 100 || strlen($city) > 100 || strlen($lineName) > 80) {
                setStationFlash("error", "Ada isian yang melebihi batas karakter.");
                stationRedirect();
            }

            if ($capacity === false || $capacity < 0) {
                setStationFlash("error", "Kapasitas harus berupa angka bulat nol atau lebih.");
                stationRedirect();
            }

            if (!in_array($status, ["active", "inactive"], true)) {
                setStationFlash("error", "Status stasiun tidak valid.");
                stationRedirect();
            }

            if ($action === "create") {
                $stmt = $pdo->prepare(
                    "INSERT INTO stations
                        (station_code, station_name, city, line_name, capacity, status)
                     VALUES
                        (:station_code, :station_name, :city, :line_name, :capacity, :status)"
                );

                $stmt->execute([
                    "station_code" => $stationCode,
                    "station_name" => $stationName,
                    "city" => $city,
                    "line_name" => $lineName !== "" ? $lineName : null,
                    "capacity" => $capacity,
                    "status" => $status
                ]);

                setStationFlash("success", "Stasiun " . $stationName . " berhasil ditambahkan.");
                stationRedirect();
            }

            $stmt = $pdo->prepare(
                "UPDATE stations
                 SET station_code = :station_code,
                     station_name = :station_name,
                     city = :city,
                     line_name = :line_name,
                     capacity = :capacity,
                     status = :status
                 WHERE id = :id"
            );

            $stmt->execute([
                "station_code" => $stationCode,
                "station_name" => $stationName,
                "city" => $city,
                "line_name" => $lineName !== "" ? $lineName : null,
                "capacity" => $capacity,
                "status" => $status,
                "id" => $stationId
            ]);

            setStationFlash("success", "Data stasiun berhasil diperbarui.");
            stationRedirect();
        }

        if ($action === "delete") {
            $stationId = filter_var($_POST["station_id"] ?? null, FILTER_VALIDATE_INT);

            if (!$stationId || $stationId < 1) {
                setStationFlash("error", "Stasiun yang akan dihapus tidak valid.");
                stationRedirect();
            }

            $stmt = $pdo->prepare("DELETE FROM stations WHERE id = :id");
            $stmt->execute(["id" => $stationId]);

            if ($stmt->rowCount() > 0) {
                setStationFlash("success", "Stasiun berhasil dihapus.");
            } else {
                setStationFlash("error", "Stasiun tidak ditemukan atau sudah dihapus.");
            }

            stationRedirect();
        }

        setStationFlash("error", "Aksi tidak dikenali.");
        stationRedirect();

    } catch (PDOException $e) {
        // SQLSTATE 23000 biasanya berarti kode stasiun duplikat.
        if ($e->getCode() === "23000") {
            setStationFlash("error", "Kode stasiun sudah digunakan. Gunakan kode yang berbeda.");
        } else {
            error_log("TrainSense station error: " . $e->getMessage());
            setStationFlash("error", "Terjadi kesalahan database. Periksa konfigurasi dan tabel stations.");
        }
        stationRedirect();
    }
}

// Ambil notifikasi setelah redirect.
$flash = $_SESSION["station_flash"] ?? null;
unset($_SESSION["station_flash"]);

// Filter pencarian dan status.
$search = trim((string) ($_GET["q"] ?? ""));
$statusFilter = (string) ($_GET["status"] ?? "all");
if (!in_array($statusFilter, ["all", "active", "inactive"], true)) {
    $statusFilter = "all";
}

$where = [];
$params = [];

if ($search !== "") {
    $where[] = "(station_code LIKE :code_q OR station_name LIKE :name_q OR city LIKE :city_q OR line_name LIKE :line_q)";
    $keyword = "%" . $search . "%";
    $params["code_q"] = $keyword;
    $params["name_q"] = $keyword;
    $params["city_q"] = $keyword;
    $params["line_q"] = $keyword;
}

if ($statusFilter !== "all") {
    $where[] = "status = :status_filter";
    $params["status_filter"] = $statusFilter;
}

$sql = "SELECT id, station_code, station_name, city, line_name, capacity, status, created_at
        FROM stations";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}
$sql .= " ORDER BY station_name ASC";

$listStmt = $pdo->prepare($sql);
$listStmt->execute($params);
$stations = $listStmt->fetchAll();

$summaryStmt = $pdo->query(
    "SELECT
        COUNT(*) AS total_stations,
        SUM(CASE WHEN status = 'active' THEN 1 ELSE 0 END) AS active_stations,
        SUM(CASE WHEN status = 'inactive' THEN 1 ELSE 0 END) AS inactive_stations,
        COALESCE(SUM(capacity), 0) AS total_capacity
     FROM stations"
);
$summary = $summaryStmt->fetch() ?: [];
$totalStations = (int) ($summary["total_stations"] ?? 0);
$activeStations = (int) ($summary["active_stations"] ?? 0);
$inactiveStations = (int) ($summary["inactive_stations"] ?? 0);
$totalCapacity = (int) ($summary["total_capacity"] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Station Management | TrainSense</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="dashboard-body">
<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="dashboard-sidebar">
        <a href="index.php" class="dashboard-brand">
            <div class="dashboard-brand-icon">T</div>
            <div>
                <div class="dashboard-brand-name">TrainSense</div>
                <div class="dashboard-brand-subtitle">Passenger Flow Analytics</div>
            </div>
        </a>

        <div class="sidebar-label">WORKSPACE</div>
        <nav class="sidebar-nav">
            <a href="index.php" class="sidebar-link"><span class="sidebar-icon">▦</span><span>Dashboard</span></a>
            <a href="stations.php" class="sidebar-link active" aria-current="page"><span class="sidebar-icon">⌖</span><span>Stations</span></a>
            <a href="passenger-data.php" class="sidebar-link"><span class="sidebar-icon">♙</span><span>Passenger Data</span></a>
            <a href="analytics.php" class="sidebar-link"><span class="sidebar-icon">▥</span><span>Analytics</span></a>
            <a href="crowd-monitoring.php" class="sidebar-link"><span class="sidebar-icon">◉</span><span>Crowd Monitoring</span></a>
            <a href="prediction.php" class="sidebar-link"><span class="sidebar-icon">⌁</span><span>Prediction</span></a>
            <a href="reports.php" class="sidebar-link"><span class="sidebar-icon">▤</span><span>Reports</span></a>
        </nav>

        <div class="sidebar-bottom">
            <div class="sidebar-help-card">
                <span class="sidebar-help-icon">✦</span>
                <strong>Transit insights</strong>
                <small>Manage station information with TrainSense.</small>
            </div>
            <div class="sidebar-profile">
                <div class="profile-avatar"><?php echo strtoupper(substr($firstName, 0, 1)); ?></div>
                <div class="profile-info">
                    <strong><?php echo stationEscape($userName); ?></strong>
                    <span><?php echo stationEscape($roleName); ?> account</span>
                </div>
            </div>
            <a href="../logout.php" class="sidebar-logout"><span>↪</span> Logout</a>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="dashboard-main stations-main">
        <header class="dashboard-topbar">
            <div class="topbar-title-group">
                <span class="topbar-label">TrainSense WORKSPACE / DATA MANAGEMENT</span>
                <h2>Station Management</h2>
            </div>
            <div class="topbar-actions">
                <div class="dashboard-date-pill"><span>▦</span><?php echo stationEscape($currentDate); ?></div>
                <div class="topbar-user">
                    <div class="topbar-avatar"><?php echo strtoupper(substr($firstName, 0, 1)); ?></div>
                    <div><strong><?php echo stationEscape($firstName); ?></strong><span>Signed in</span></div>
                </div>
            </div>
        </header>

        <section class="stations-intro">
            <div>
                <div class="stations-eyebrow">STATION NETWORK</div>
                <h1>Manage your stations</h1>
                <p>Tambah, perbarui, cari, dan kelola informasi stasiun dalam satu tempat.</p>
            </div>
            <button type="button" class="stations-primary-button" id="openAddStation">
                <span>＋</span> Add New Station
            </button>
        </section>

        <?php if ($flash): ?>
            <div class="stations-alert <?php echo $flash["type"] === "success" ? "alert-success" : "alert-error"; ?>" role="status">
                <span><?php echo $flash["type"] === "success" ? "✓" : "!"; ?></span>
                <p><?php echo stationEscape($flash["message"]); ?></p>
                <button type="button" class="alert-close" aria-label="Tutup notifikasi" onclick="this.parentElement.remove()">×</button>
            </div>
        <?php endif; ?>

        <section class="station-metric-grid">
            <article class="station-metric-card">
                <div class="station-metric-icon metric-green">⌖</div>
                <div><span>Total Stations</span><strong><?php echo number_format($totalStations, 0, ",", "."); ?></strong><small>Semua stasiun terdaftar</small></div>
            </article>
            <article class="station-metric-card">
                <div class="station-metric-icon metric-blue">✓</div>
                <div><span>Active Stations</span><strong><?php echo number_format($activeStations, 0, ",", "."); ?></strong><small>Stasiun berstatus aktif</small></div>
            </article>
            <article class="station-metric-card">
                <div class="station-metric-icon metric-amber">Ⅱ</div>
                <div><span>Inactive Stations</span><strong><?php echo number_format($inactiveStations, 0, ",", "."); ?></strong><small>Stasiun nonaktif</small></div>
            </article>
            <article class="station-metric-card">
                <div class="station-metric-icon metric-navy">♙</div>
                <div><span>Total Capacity</span><strong><?php echo number_format($totalCapacity, 0, ",", "."); ?></strong><small>Total kapasitas tercatat</small></div>
            </article>
        </section>

        <section class="stations-table-card">
            <div class="stations-table-heading">
                <div>
                    <div class="card-eyebrow">STATION DIRECTORY</div>
                    <h3>Station list</h3>
                    <p>Daftar stasiun yang tersimpan pada database TrainSense.</p>
                </div>
                <span class="stations-total-chip"><?php echo count($stations); ?> result<?php echo count($stations) === 1 ? "" : "s"; ?></span>
            </div>

            <form method="GET" action="stations.php" class="stations-filter-form">
                <div class="stations-search-wrap">
                    <span>⌕</span>
                    <input type="search" name="q" value="<?php echo stationEscape($search); ?>" placeholder="Cari kode, nama, kota, atau jalur stasiun..." aria-label="Cari stasiun">
                </div>
                <select name="status" aria-label="Filter status stasiun">
                    <option value="all" <?php echo $statusFilter === "all" ? "selected" : ""; ?>>Semua status</option>
                    <option value="active" <?php echo $statusFilter === "active" ? "selected" : ""; ?>>Aktif</option>
                    <option value="inactive" <?php echo $statusFilter === "inactive" ? "selected" : ""; ?>>Nonaktif</option>
                </select>
                <button type="submit" class="stations-filter-button">Apply Filter</button>
                <?php if ($search !== "" || $statusFilter !== "all"): ?>
                    <a href="stations.php" class="stations-reset-filter">Reset</a>
                <?php endif; ?>
            </form>

            <div class="stations-table-wrap">
                <table class="stations-data-table">
                    <thead>
                        <tr>
                            <th>Station</th>
                            <th>Location</th>
                            <th>Line</th>
                            <th>Capacity</th>
                            <th>Status</th>
                            <th class="actions-heading">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!$stations): ?>
                        <tr>
                            <td colspan="6">
                                <div class="stations-empty-state">
                                    <div class="empty-state-icon">⌖</div>
                                    <strong><?php echo $search !== "" || $statusFilter !== "all" ? "No matching stations" : "No stations yet"; ?></strong>
                                    <p><?php echo $search !== "" || $statusFilter !== "all" ? "Coba ubah kata kunci atau filter pencarian." : "Mulai dengan menambahkan stasiun pertama ke database TrainSense."; ?></p>
                                    <?php if ($search === "" && $statusFilter === "all"): ?>
                                        <button type="button" class="stations-empty-button" id="openEmptyAddStation">＋ Add your first station</button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($stations as $station): ?>
                            <tr>
                                <td>
                                    <div class="station-name-cell">
                                        <span class="station-row-icon">⌖</span>
                                        <span><strong><?php echo stationEscape($station["station_name"]); ?></strong><small><?php echo stationEscape($station["station_code"]); ?></small></span>
                                    </div>
                                </td>
                                <td><?php echo stationEscape($station["city"]); ?></td>
                                <td><?php echo $station["line_name"] !== null && $station["line_name"] !== "" ? stationEscape($station["line_name"]) : "—"; ?></td>
                                <td><strong class="capacity-value"><?php echo number_format((int) $station["capacity"], 0, ",", "."); ?></strong><small class="capacity-unit">people</small></td>
                                <td><span class="station-status-badge <?php echo $station["status"] === "active" ? "is-active" : "is-inactive"; ?>"><span></span><?php echo $station["status"] === "active" ? "Active" : "Inactive"; ?></span></td>
                                <td>
                                    <div class="station-row-actions">
                                        <button
                                            type="button"
                                            class="station-action-button edit-station-button"
                                            title="Edit station"
                                            aria-label="Edit <?php echo stationEscape($station["station_name"]); ?>"
                                            data-edit-station
                                            data-id="<?php echo (int) $station["id"]; ?>"
                                            data-code="<?php echo stationEscape($station["station_code"]); ?>"
                                            data-name="<?php echo stationEscape($station["station_name"]); ?>"
                                            data-city="<?php echo stationEscape($station["city"]); ?>"
                                            data-line="<?php echo stationEscape($station["line_name"] ?? ""); ?>"
                                            data-capacity="<?php echo (int) $station["capacity"]; ?>"
                                            data-status="<?php echo stationEscape($station["status"]); ?>"
                                        >✎</button>
                                        <form
                                            method="POST"
                                            action="stations.php"
                                            class="station-delete-form"
                                            data-station-name="<?php echo stationEscape($station["station_name"]); ?>"
                                        >
                                            <input type="hidden" name="csrf_token" value="<?php echo stationEscape($_SESSION["csrf_token"]); ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="station_id" value="<?php echo (int) $station["id"]; ?>">
                                            <button type="submit" class="station-action-button delete-station-button" title="Hapus stasiun" aria-label="Hapus <?php echo stationEscape($station["station_name"]); ?>">⌫</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="stations-table-footer">
                <span>Menampilkan <?php echo count($stations); ?> stasiun dari <?php echo $totalStations; ?> total data.</span>
                <span><i></i> Data tersimpan di MySQL</span>
            </div>
        </section>

        <footer class="dashboard-footer">
            <span>TrainSense © <?php echo date("Y"); ?></span>
            <span>Station management · Independent portfolio prototype</span>
        </footer>
    </main>
</div>

<!-- ADD / EDIT MODAL -->
<div class="station-modal" id="stationModal" hidden>
    <div class="station-modal-backdrop" data-close-modal></div>
    <section class="station-modal-panel" role="dialog" aria-modal="true" aria-labelledby="stationModalTitle">
        <div class="station-modal-header">
            <div>
                <div class="card-eyebrow">STATION INFORMATION</div>
                <h3 id="stationModalTitle">Add new station</h3>
                <p id="stationModalDescription">Lengkapi informasi stasiun berikut.</p>
            </div>
            <button type="button" class="station-modal-close" data-close-modal aria-label="Tutup">×</button>
        </div>

        <form method="POST" action="stations.php" id="stationForm">
            <input type="hidden" name="csrf_token" value="<?php echo stationEscape($_SESSION["csrf_token"]); ?>">
            <input type="hidden" name="action" id="stationAction" value="create">
            <input type="hidden" name="station_id" id="stationId" value="">

            <div class="station-form-grid">
                <div class="station-form-group">
                    <label for="stationCode">Station code <span>*</span></label>
                    <input type="text" id="stationCode" name="station_code" placeholder="Contoh: MRT-001" maxlength="20" required>
                    <small>Kode harus unik untuk setiap stasiun.</small>
                </div>
                <div class="station-form-group">
                    <label for="stationName">Station name <span>*</span></label>
                    <input type="text" id="stationName" name="station_name" placeholder="Nama stasiun" maxlength="100" required>
                </div>
                <div class="station-form-group">
                    <label for="stationCity">City / Location <span>*</span></label>
                    <input type="text" id="stationCity" name="city" placeholder="Contoh: Jakarta Selatan" maxlength="100" required>
                </div>
                <div class="station-form-group">
                    <label for="stationLine">Line / Route</label>
                    <input type="text" id="stationLine" name="line_name" placeholder="Contoh: North-South Line" maxlength="80">
                </div>
                <div class="station-form-group">
                    <label for="stationCapacity">Capacity (people)</label>
                    <input type="number" id="stationCapacity" name="capacity" min="0" step="1" value="0" required>
                </div>
                <div class="station-form-group">
                    <label for="stationStatus">Station status</label>
                    <select id="stationStatus" name="status" required>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="station-modal-actions">
                <button type="button" class="station-cancel-button" data-close-modal>Cancel</button>
                <button type="submit" class="stations-primary-button" id="stationSubmitButton">Save Station</button>
            </div>
        </form>
    </section>
</div>

<!-- DELETE CONFIRMATION MODAL -->
<div class="station-delete-modal" id="stationDeleteModal" hidden>
    <div class="station-delete-backdrop" data-close-delete-modal></div>

    <section
        class="station-delete-panel"
        role="dialog"
        aria-modal="true"
        aria-labelledby="stationDeleteTitle"
        aria-describedby="stationDeleteDescription"
    >
        <div class="station-delete-icon" aria-hidden="true">
            <span>⌫</span>
        </div>

        <div class="station-delete-content">
            <span class="station-delete-eyebrow">DELETE STATION</span>
            <h3 id="stationDeleteTitle">Hapus stasiun?</h3>
            <p id="stationDeleteDescription">
                Apakah kamu yakin ingin menghapus
                <strong id="stationDeleteName">stasiun ini</strong>?
                Data yang sudah dihapus tidak dapat dikembalikan.
            </p>
        </div>

        <div class="station-delete-actions">
            <button type="button" class="station-delete-cancel" data-close-delete-modal>
                Batal
            </button>
            <button type="button" class="station-delete-confirm" id="confirmStationDelete">
                <span aria-hidden="true">⌫</span>
                Ya, Hapus Stasiun
            </button>
        </div>
    </section>
</div>

<script>
(function () {
    const modal = document.getElementById("stationModal");
    const form = document.getElementById("stationForm");
    const actionInput = document.getElementById("stationAction");
    const idInput = document.getElementById("stationId");
    const title = document.getElementById("stationModalTitle");
    const description = document.getElementById("stationModalDescription");
    const submitButton = document.getElementById("stationSubmitButton");

    // Custom delete confirmation modal
    const deleteModal = document.getElementById("stationDeleteModal");
    const deleteName = document.getElementById("stationDeleteName");
    const confirmDeleteButton = document.getElementById("confirmStationDelete");
    let pendingDeleteForm = null;
    let lastDeleteTrigger = null;
    let allowDeleteSubmit = false;

    const fields = {
        code: document.getElementById("stationCode"),
        name: document.getElementById("stationName"),
        city: document.getElementById("stationCity"),
        line: document.getElementById("stationLine"),
        capacity: document.getElementById("stationCapacity"),
        status: document.getElementById("stationStatus")
    };

    function openModal() {
        modal.hidden = false;
        document.body.classList.add("station-modal-open");
        window.setTimeout(() => fields.code.focus(), 40);
    }

    function closeModal() {
        modal.hidden = true;
        document.body.classList.remove("station-modal-open");
    }

    function openCreateModal() {
        form.reset();
        actionInput.value = "create";
        idInput.value = "";
        fields.capacity.value = "0";
        fields.status.value = "active";
        title.textContent = "Add new station";
        description.textContent = "Lengkapi informasi stasiun berikut.";
        submitButton.textContent = "Save Station";
        openModal();
    }

    document.getElementById("openAddStation")?.addEventListener("click", openCreateModal);
    document.getElementById("openEmptyAddStation")?.addEventListener("click", openCreateModal);

    document.querySelectorAll("[data-edit-station]").forEach((button) => {
        button.addEventListener("click", () => {
            actionInput.value = "update";
            idInput.value = button.dataset.id || "";
            fields.code.value = button.dataset.code || "";
            fields.name.value = button.dataset.name || "";
            fields.city.value = button.dataset.city || "";
            fields.line.value = button.dataset.line || "";
            fields.capacity.value = button.dataset.capacity || "0";
            fields.status.value = button.dataset.status || "active";
            title.textContent = "Edit station";
            description.textContent = "Perbarui informasi stasiun yang dipilih.";
            submitButton.textContent = "Save Changes";
            openModal();
        });
    });

    document.querySelectorAll("[data-close-modal]").forEach((element) => {
        element.addEventListener("click", closeModal);
    });

    function openDeleteModal(form) {
        pendingDeleteForm = form;
        lastDeleteTrigger = form.querySelector("button[type='submit']");
        deleteName.textContent = form.dataset.stationName || "stasiun ini";
        deleteModal.hidden = false;
        document.body.classList.add("station-delete-open");
        confirmDeleteButton.focus();
    }

    function closeDeleteModal() {
        deleteModal.hidden = true;
        document.body.classList.remove("station-delete-open");
        pendingDeleteForm = null;

        if (lastDeleteTrigger) {
            lastDeleteTrigger.focus();
            lastDeleteTrigger = null;
        }
    }

    document.querySelectorAll(".station-delete-form").forEach((deleteForm) => {
        deleteForm.addEventListener("submit", (event) => {
            if (allowDeleteSubmit) {
                allowDeleteSubmit = false;
                return;
            }

            event.preventDefault();
            openDeleteModal(deleteForm);
        });
    });

    document.querySelectorAll("[data-close-delete-modal]").forEach((element) => {
        element.addEventListener("click", closeDeleteModal);
    });

    confirmDeleteButton.addEventListener("click", () => {
        if (!pendingDeleteForm) {
            return;
        }

        const formToSubmit = pendingDeleteForm;
        pendingDeleteForm = null;

        deleteModal.hidden = true;
        document.body.classList.remove("station-delete-open");
        allowDeleteSubmit = true;

        // Submit form asli agar CSRF token dan station_id tetap ikut terkirim.
        formToSubmit.requestSubmit();
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            if (!deleteModal.hidden) {
                closeDeleteModal();
            } else if (!modal.hidden) {
                closeModal();
            }
        }
    });
})();
</script>

</body>
</html>
