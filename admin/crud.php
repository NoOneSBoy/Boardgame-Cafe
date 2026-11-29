<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

function renderCrudCell($column, $row)
{
    if (isset($column['render'])) {
        return $column['render']($row);
    }

    $value = $row[$column['key']] ?? '';

    switch ($column['format'] ?? '') {
        case 'rupiah':
            return escapeHtml(formatRupiah($value));
        case 'image':
            return $value === '' ? '' : '<img src="' . escapeHtml($value) . '" alt="" class="adm-thumb">';
        case 'logo':
            return $value === '' ? '' : '<img src="' . escapeHtml($value) . '" alt="" class="adm-thumb-logo">';
        case 'truncate':
            return escapeHtml(truncateText($value, 80));
        case 'time':
            return escapeHtml(substr((string) $value, 0, 5));
    }

    return escapeHtml(($column['prefix'] ?? '') . $value . ($column['suffix'] ?? ''));
}

function getCrudCellClasses($column)
{
    $classes = [];

    if (!empty($column['align_right'])) {
        $classes[] = 'adm-num';
    }

    if (!empty($column['nowrap'])) {
        $classes[] = 'whitespace-nowrap';
    }

    return implode(' ', $classes);
}

function getCrudOptions($connection, $options)
{
    if (is_array($options)) {
        return $options;
    }

    $resolvedOptions = [];
    foreach (fetchRows($connection, $options) as $optionRow) {
        $resolvedOptions[$optionRow['id']] = $optionRow['label'];
    }

    return $resolvedOptions;
}

function getCrudRows($connection, $config, $searchQuery)
{
    $sql = $config['select'];

    if ($searchQuery === '' || empty($config['search']) || strpos($sql, '{search}') === false) {
        return fetchRows($connection, str_replace('{search}', '', $sql));
    }

    $conditions = [];
    foreach ($config['search'] as $expression) {
        $conditions[] = $expression . ' LIKE ?';
    }

    $sql = str_replace('{search}', 'WHERE ' . implode(' OR ', $conditions), $sql);
    $searchTerm = '%' . addcslashes($searchQuery, '\\%_') . '%';
    $values = array_fill(0, count($conditions), $searchTerm);

    $statement = mysqli_prepare($connection, $sql);
    mysqli_stmt_bind_param($statement, str_repeat('s', count($values)), ...$values);
    mysqli_stmt_execute($statement);

    return mysqli_fetch_all(mysqli_stmt_get_result($statement), MYSQLI_ASSOC);
}

$table = $config['table'];
$primaryKey = $config['primary_key'] ?? 'id';
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$pageTitle = 'List ' . $config['title'];
$canCreate = $config['can_create'] ?? true;
$canEdit = $config['can_edit'] ?? true;
$searchQuery = isset($_GET['search']) && is_string($_GET['search']) ? trim($_GET['search']) : '';
$error = '';
$mode = '';
$form = [];
$editId = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $operation = $_POST['operation'] ?? '';
    $postedId = trim((string) ($_POST['id'] ?? ''));

    if (!hash_equals($_SESSION['csrf'], (string) ($_POST['csrf'] ?? ''))) {
        $error = 'Sesi tidak valid, muat ulang halaman';
    } elseif ($operation === 'delete') {
        try {
            $deleteId = (int) $postedId;

            if ($table === 'users' && $deleteId === (int) ($_SESSION['user_id'] ?? 0)) {
                throw new Exception('Akun yang sedang login tidak bisa dihapus');
            }

            mysqli_begin_transaction($connection);

            foreach ($config['children'] ?? [] as $childTable) {
                $statement = mysqli_prepare($connection, "DELETE FROM `" . $childTable[0] . "` WHERE `" . $childTable[1] . "` = ?");
                mysqli_stmt_bind_param($statement, 'i', $deleteId);
                mysqli_stmt_execute($statement);
            }

            $statement = mysqli_prepare($connection, "DELETE FROM `$table` WHERE `$primaryKey` = ?");
            mysqli_stmt_bind_param($statement, 'i', $deleteId);
            mysqli_stmt_execute($statement);

            mysqli_commit($connection);

            $_SESSION['flash'] = ['success', 'Data berhasil dihapus'];
            header('Location: ' . $currentPage);
            exit;
        } catch (Throwable $exception) {
            try {
                mysqli_rollback($connection);
            } catch (Throwable $rollbackException) {
            }

            if ((int) $exception->getCode() === 1451) {
                $error = 'Data tidak bisa dihapus karena masih dipakai di tabel lain';
            } else {
                $error = 'Gagal menghapus: ' . $exception->getMessage();
            }
        }
    } elseif ($operation === 'save' && (($postedId === '' && !$canCreate) || ($postedId !== '' && !$canEdit))) {
        $error = 'Aksi ini tidak diizinkan';
    } elseif ($operation === 'save') {
        $mode = $postedId === '' ? 'create' : 'edit';
        $editId = $postedId;
        $form = $_POST;

        $columnNames = [];
        $values = [];

        foreach ($config['fields'] as $field) {
            $fieldName = $field['name'];
            $fieldType = $field['type'] ?? 'text';
            $value = trim((string) ($_POST[$fieldName] ?? ''));

            if ($fieldType === 'password') {
                if ($value === '') {
                    if ($mode === 'create') {
                        $error = $field['label'] . ' wajib diisi';
                        break;
                    }
                    continue;
                }
                $value = password_hash($value, PASSWORD_DEFAULT);
            } elseif ($value === '' && !empty($field['required'])) {
                $error = $field['label'] . ' wajib diisi';
                break;
            } elseif ($value !== '' && $fieldType === 'number' && !is_numeric($value)) {
                $error = $field['label'] . ' harus berupa angka';
                break;
            } elseif ($value !== '' && $fieldType === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                $error = 'Format ' . $field['label'] . ' tidak valid';
                break;
            } elseif ($value === '' && in_array($fieldType, ['number', 'select', 'date', 'time'], true)) {
                $value = null;
            }

            $columnNames[] = $fieldName;
            $values[] = $value;
        }

        if ($error === '') {
            try {
                if ($mode === 'create') {
                    $quotedColumnNames = [];
                    $placeholders = [];

                    foreach ($columnNames as $columnName) {
                        $quotedColumnNames[] = "`$columnName`";
                        $placeholders[] = '?';
                    }

                    foreach ($config['on_create'] ?? [] as $columnName => $expression) {
                        $quotedColumnNames[] = "`$columnName`";
                        $placeholders[] = $expression;
                    }

                    $sql = "INSERT INTO `$table` (" . implode(', ', $quotedColumnNames) . ") VALUES (" . implode(', ', $placeholders) . ")";
                    $statement = mysqli_prepare($connection, $sql);
                    mysqli_stmt_bind_param($statement, str_repeat('s', count($values)), ...$values);
                    mysqli_stmt_execute($statement);

                    $_SESSION['flash'] = ['success', 'Data berhasil ditambahkan'];
                } else {
                    $assignments = [];

                    foreach ($columnNames as $columnName) {
                        $assignments[] = "`$columnName` = ?";
                    }

                    $values[] = (int) $postedId;
                    $sql = "UPDATE `$table` SET " . implode(', ', $assignments) . " WHERE `$primaryKey` = ?";
                    $statement = mysqli_prepare($connection, $sql);
                    mysqli_stmt_bind_param($statement, str_repeat('s', count($values)), ...$values);
                    mysqli_stmt_execute($statement);

                    $_SESSION['flash'] = ['success', 'Data berhasil diperbarui'];
                }

                header('Location: ' . $currentPage);
                exit;
            } catch (Throwable $exception) {
                if ((int) $exception->getCode() === 1062) {
                    $error = 'Data duplikat, nilai tersebut sudah ada';
                } else {
                    $error = 'Gagal menyimpan: ' . $exception->getMessage();
                }
            }
        }
    }
}

if ($mode === '') {
    if (isset($_GET['create']) && $canCreate) {
        $mode = 'create';
    } elseif (isset($_GET['edit']) && $canEdit) {
        $editId = (int) $_GET['edit'];
        $statement = mysqli_prepare($connection, "SELECT * FROM `$table` WHERE `$primaryKey` = ? LIMIT 1");
        mysqli_stmt_bind_param($statement, 'i', $editId);
        mysqli_stmt_execute($statement);
        $existingRow = mysqli_fetch_assoc(mysqli_stmt_get_result($statement));

        if (!$existingRow) {
            $_SESSION['flash'] = ['error', 'Data tidak ditemukan'];
            header('Location: ' . $currentPage);
            exit;
        }

        $form = $existingRow;
        $mode = 'edit';
    }
}

$form = array_change_key_case($form, CASE_LOWER);

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$rows = getCrudRows($connection, $config, $searchQuery);
$rowCount = count($rows);
$columnCount = count($config['columns']) + 1;

include __DIR__ . '/header.php';
include __DIR__ . '/sidebar.php';
?>

<div class="adm-head">
    <div>
        <h1 class="adm-title"><?= escapeHtml($config['title']) ?></h1>
        <p class="adm-count"><?= $rowCount ?> Data<?= $searchQuery !== '' ? ' ditemukan untuk "' . escapeHtml($searchQuery) . '"' : '' ?></p>
    </div>
    <?php if ($mode === '' && $canCreate) { ?>
        <a href="<?= escapeHtml($currentPage) ?>?create=1" class="adm-btn-add">Tambah Data</a>
    <?php } ?>
</div>

<?php if ($flash) { ?>
    <p class="adm-alert <?= $flash[0] === 'success' ? 'adm-alert-ok' : 'adm-alert-err' ?>" role="status"><?= escapeHtml($flash[1]) ?></p>
<?php } ?>

<?php if ($error !== '') { ?>
    <p class="adm-alert adm-alert-err" role="alert"><?= escapeHtml($error) ?></p>
<?php } ?>

<?php if ($mode !== '') { ?>
    <div class="adm-panel">
        <h2 class="adm-panel-title"><?= $mode === 'edit' ? 'Edit Data' : 'Tambah Data' ?></h2>

        <form method="post" action="<?= escapeHtml($currentPage) ?>">
            <input type="hidden" name="csrf" value="<?= escapeHtml($_SESSION['csrf']) ?>">
            <input type="hidden" name="operation" value="save">
            <input type="hidden" name="id" value="<?= $mode === 'edit' ? escapeHtml($editId) : '' ?>">

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <?php foreach ($config['fields'] as $field) {
                    $fieldName = $field['name'];
                    $fieldType = $field['type'] ?? 'text';
                    $fieldValue = $fieldType === 'password' ? '' : ($form[strtolower($fieldName)] ?? '');
                    $isRequired = !empty($field['required']) || ($fieldType === 'password' && $mode === 'create');
                ?>
                    <div class="<?= $fieldType === 'textarea' ? 'sm:col-span-2' : '' ?>">
                        <label class="adm-label" for="field_<?= escapeHtml($fieldName) ?>"><?= escapeHtml($field['label']) ?></label>

                        <?php if ($fieldType === 'select') { ?>
                            <select id="field_<?= escapeHtml($fieldName) ?>" name="<?= escapeHtml($fieldName) ?>" <?= $isRequired ? 'required' : '' ?> class="adm-input">
                                <option value="">- Pilih -</option>
                                <?php foreach (getCrudOptions($connection, $field['options']) as $optionValue => $optionLabel) { ?>
                                    <option value="<?= escapeHtml($optionValue) ?>" <?= (string) $fieldValue === (string) $optionValue ? 'selected' : '' ?>><?= escapeHtml($optionLabel) ?></option>
                                <?php } ?>
                            </select>
                        <?php } elseif ($fieldType === 'textarea') { ?>
                            <textarea id="field_<?= escapeHtml($fieldName) ?>" name="<?= escapeHtml($fieldName) ?>" rows="4" <?= $isRequired ? 'required' : '' ?> class="adm-input"><?= escapeHtml($fieldValue) ?></textarea>
                        <?php } else { ?>
                            <input id="field_<?= escapeHtml($fieldName) ?>" type="<?= escapeHtml($fieldType) ?>" name="<?= escapeHtml($fieldName) ?>" value="<?= escapeHtml($fieldValue) ?>" <?= $fieldType === 'number' ? 'step="any"' : '' ?> <?= $fieldType === 'password' && $mode === 'edit' ? 'placeholder="Kosongkan jika tidak diubah"' : '' ?> <?= $isRequired ? 'required' : '' ?> class="adm-input">
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>

            <div class="flex items-center gap-3 mt-6">
                <button type="submit" class="adm-btn-save">Simpan</button>
                <a href="<?= escapeHtml($currentPage) ?>" class="adm-btn-ghost">Batal</a>
            </div>
        </form>
    </div>
<?php } ?>

<?php if (!empty($config['search'])) { ?>
    <form method="get" action="<?= escapeHtml($currentPage) ?>" class="adm-search">
        <input type="text" name="search" value="<?= escapeHtml($searchQuery) ?>" placeholder="<?= escapeHtml($config['search_hint'] ?? 'Cari data...') ?>" aria-label="Cari data" class="adm-input">
        <button type="submit" class="adm-btn-save">Cari</button>
        <?php if ($searchQuery !== '') { ?>
            <a href="<?= escapeHtml($currentPage) ?>" class="adm-btn-ghost">Reset</a>
        <?php } ?>
    </form>
<?php } ?>

<div class="adm-table-wrap">
    <table class="adm-table">
        <thead>
            <tr>
                <?php foreach ($config['columns'] as $column) { ?>
                    <th class="<?= escapeHtml(getCrudCellClasses($column)) ?>"><?= escapeHtml($column['label']) ?></th>
                <?php } ?>
                <th class="text-right">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($rowCount == 0) { ?>
                <tr>
                    <td colspan="<?= $columnCount ?>" class="adm-td-empty"><?= $searchQuery !== '' ? 'Data tidak ditemukan' : 'Belum ada data' ?></td>
                </tr>
            <?php } ?>

            <?php foreach ($rows as $index => $row) {
                $row['_row_number'] = $index + 1;
            ?>
                <tr>
                    <?php foreach ($config['columns'] as $column) { ?>
                        <td class="<?= escapeHtml(getCrudCellClasses($column)) ?><?= !empty($column['bold']) ? ' adm-td-strong' : '' ?>"><?= renderCrudCell($column, $row) ?></td>
                    <?php } ?>
                    <td>
                        <div class="adm-actions">
                            <?php if ($canEdit) { ?>
                                <a href="<?= escapeHtml($currentPage) ?>?edit=<?= escapeHtml($row[$primaryKey]) ?>" class="adm-btn-edit">Edit</a>
                            <?php } ?>
                            <form method="post" action="<?= escapeHtml($currentPage) ?>" class="inline" onsubmit="return confirm('Hapus data ini?')">
                                <input type="hidden" name="csrf" value="<?= escapeHtml($_SESSION['csrf']) ?>">
                                <input type="hidden" name="operation" value="delete">
                                <input type="hidden" name="id" value="<?= escapeHtml($row[$primaryKey]) ?>">
                                <button type="submit" class="adm-btn-del">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/footer.php'; ?>