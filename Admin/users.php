<?php
$userSearchKeyword = isset($_GET['search']) ? trim($_GET['search']) : '';
$userStatusFilter  = isset($_GET['status']) ? $_GET['status'] : 'all';

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='create') {
    $newUserName      = trim($_POST['name']);
    $newUserUsername  = trim($_POST['username']);
    $newUserEmail     = trim($_POST['email']);
    $newUserPassword  = trim($_POST['password']);
    $newUserRole      = isset($_POST['role']) && $_POST['role']==='admin' ? 'admin' : 'user';
    $newUserImagePath = '';
    if (isset($_FILES['user_image']) && $_FILES['user_image']['error']===UPLOAD_ERR_OK) {
        $userImageDirectory = 'c:/xampp/htdocs/Project/front_web/image/Userimage/';
        if (!is_dir($userImageDirectory)) { @mkdir($userImageDirectory,0777,true); }
        $userImageExtension = strtolower(pathinfo($_FILES['user_image']['name'], PATHINFO_EXTENSION));
        $userImageFilename  = 'user_'.time().'.'.$userImageExtension;
        $userImageTarget    = $userImageDirectory.$userImageFilename;
        if (move_uploaded_file($_FILES['user_image']['tmp_name'], $userImageTarget)) {
            $newUserImagePath = 'image/Userimage/'.$userImageFilename;
        }
    }
    if ($newUserName!=='' && $newUserUsername!=='' && $newUserEmail!=='' && $newUserPassword!=='' && $newUserImagePath!=='') {
        mysqli_query($conn, "INSERT INTO users (name, username, email, password, image, role, status) VALUES ('$newUserName', '$newUserUsername', '$newUserEmail', '$newUserPassword', '$newUserImagePath', '$newUserRole', 0)");
    }
}

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='update') {
    $editUserId        = (int)$_POST['id'];
    $editUserName      = trim($_POST['name']);
    $editUserUsername  = trim($_POST['username']);
    $editUserEmail     = trim($_POST['email']);
    $editUserPassword  = trim($_POST['password']);
    $editUserRole      = isset($_POST['role']) && $_POST['role']==='admin' ? 'admin' : 'user';
    $editUserStatus    = isset($_POST['status']) && $_POST['status']==='1' ? 1 : 0;
    $updatePasswordSql = '';
    if ($editUserPassword!=='') {
        $updatePasswordSql = ", password='$editUserPassword'";
    }
    $updateImageSql = '';
    if (isset($_FILES['user_image']) && $_FILES['user_image']['error']===UPLOAD_ERR_OK) {
        $userImageDirectory = 'c:/xampp/htdocs/Project/front_web/image/Userimage/';
        if (!is_dir($userImageDirectory)) { @mkdir($userImageDirectory,0777,true); }
        $userImageExtension = strtolower(pathinfo($_FILES['user_image']['name'], PATHINFO_EXTENSION));
        $userImageFilename  = 'user_'.time().'.'.$userImageExtension;
        $userImageTarget    = $userImageDirectory.$userImageFilename;
        if (move_uploaded_file($_FILES['user_image']['tmp_name'], $userImageTarget)) {
            $editUserImagePath = 'image/Userimage/'.$userImageFilename;
            $updateImageSql    = ", image='$editUserImagePath'";
        }
    }
    mysqli_query($conn, "UPDATE users SET name='$editUserName', username='$editUserUsername', email='$editUserEmail', role='$editUserRole', status=$editUserStatus $updatePasswordSql $updateImageSql WHERE id=$editUserId");
    header('Location: ?section=users');
    exit;
}

if (isset($_GET['toggle_status'])) {
    $toggleUserId     = (int)$_GET['toggle_status'];
    $userStatusResult = mysqli_query($conn, "SELECT status FROM users WHERE id=$toggleUserId");
    if ($userStatusResult && mysqli_num_rows($userStatusResult)===1) {
        $userStatusRow = mysqli_fetch_assoc($userStatusResult);
        $newStatus     = ((int)$userStatusRow['status']===1) ? 0 : 1;
        mysqli_query($conn, "UPDATE users SET status=$newStatus WHERE id=$toggleUserId");
    }
    header('Location: ?section=users');
    exit;
}

if (isset($_GET['delete_user'])) {
    $deleteUserId = (int)$_GET['delete_user'];
    mysqli_query($conn, "DELETE FROM users WHERE id=$deleteUserId");
    header('Location: ?section=users');
    exit;
}

if (isset($_GET['toggle_role'])) {
    $toggleRoleUserId = (int)$_GET['toggle_role'];
    $userRoleResult   = mysqli_query($conn, "SELECT role FROM users WHERE id=$toggleRoleUserId");
    if ($userRoleResult && mysqli_num_rows($userRoleResult)===1) {
        $userRoleRow  = mysqli_fetch_assoc($userRoleResult);
        $newRole      = (strtolower($userRoleRow['role'])==='admin') ? 'user' : 'admin';
        mysqli_query($conn, "UPDATE users SET role='$newRole' WHERE id=$toggleRoleUserId");
    }
    header('Location: ?section=users');
    exit;
}

$users = [];
$usersResult = mysqli_query($conn, "SELECT id, name, username, email, image, role, status FROM users ORDER BY id DESC");
if ($usersResult) {
    while ($userRow = mysqli_fetch_assoc($usersResult)) {
        $users[]    = $userRow;
    }
}

if ($userSearchKeyword !== '') {
    $users = array_filter($users, function ($userItem) use ($userSearchKeyword) {
        if (strpos($userItem['name'], $userSearchKeyword)     !== false) return true;
        if (strpos($userItem['username'], $userSearchKeyword) !== false) return true;
        if (strpos($userItem['email'], $userSearchKeyword)    !== false) return true;
        return false;
    });
}

if ($userStatusFilter === 'yes' || $userStatusFilter === 'no') {
    $targetStatus = $userStatusFilter === 'yes' ? 1 : 0;
    $users = array_filter($users, function ($userItem) use ($targetStatus) {
        return (int)$userItem['status'] === $targetStatus;
    });
}

$usersPerPage = 5;
$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;
$totalUsers = count($users);
$totalPages = $totalUsers > 0 ? ceil($totalUsers / $usersPerPage) : 1;
if ($currentPage > $totalPages) $currentPage = $totalPages;
$usersOffset = ($currentPage - 1) * $usersPerPage;
$users       = array_slice(array_values($users), $usersOffset, $usersPerPage);
?>
<div class="row">
    <div class="col-lg-4">
        <h5 class="mb-3">افزودن کاربر جدید</h5>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="action" value="create">
            <div class="mb-3">
                <label class="form-label">نام</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">نام کاربری</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">ایمیل</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">رمز عبور</label>
                <input type="text" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">نقش</label>
                <select name="role" class="form-control">
                    <option value="user">کاربر معمولی</option>
                    <option value="admin">ادمین</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">عکس کاربر</label>
                <input type="file" name="user_image" class="form-control" accept=".jpg,.jpeg,.png" required>
            </div>
            <button class="btn btn-success w-100">ثبت</button>
        </form>
    </div>
    <div class="col-lg-8">
        <h5 class="mb-3">لیست کاربران</h5>
        <form method="get" class="mb-3">
            <input type="hidden" name="section" value="users">
            <div class="row">
                <div class="col">
                    <input type="search" class="form-control" name="search" value="<?php echo $userSearchKeyword; ?>">
                </div>
                <div class="col">
                    <select class="form-control" name="status">
                        <option value="all">همه</option>
                        <option value="yes" <?php echo $userStatusFilter==='yes' ? 'selected' : ''; ?>>فعال</option>
                        <option value="no" <?php echo $userStatusFilter==='no' ? 'selected' : ''; ?>>غیرفعال</option>
                    </select>
                </div>
                <div class="col">
                    <button type="submit" class="btn btn-primary w-100">جستجو</button>
                </div>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>تصویر</th>
                        <th>نام</th>
                        <th>نام کاربری</th>
                        <th>ایمیل</th>
                        <th>نقش</th>
                        <th>وضعیت</th>
                        <th>عملیات</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="8" class="text-center">کاربری یافت نشد</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $index => $user): ?>
                    <tr>
                        <td><?php echo $usersOffset + $index + 1; ?></td>
                        <td style="width:70px">
                            <img src="../<?php echo $user['image']; ?>?v=<?php echo time(); ?>" style="width:50px;height:50px;object-fit:cover" class="rounded-circle">
                        </td>
                        <td><?php echo $user['name']; ?></td>
                        <td><?php echo $user['username']; ?></td>
                        <td><?php echo $user['email']; ?></td>
                        <td><?php echo $user['role']; ?></td>
                        <td>
                            <?php if ((int)$user['status']===1): ?>
                                <span class="badge bg-success">فعال</span>
                            <?php else: ?>
                                <span class="badge bg-danger">غیرفعال</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a class="btn btn-sm btn-outline-secondary" href="?section=users&toggle_status=<?php echo $user['id']; ?>">
                                <?php echo (int)$user['status']===1 ? 'غیرفعال کردن' : 'فعال کردن'; ?>
                            </a>
                            <a class="btn btn-sm btn-outline-primary mt-1" data-bs-toggle="modal" data-bs-target="#editUser<?php echo $user['id']; ?>">
                                ویرایش
                            </a>
                            <a class="btn btn-sm btn-outline-danger mt-1" href="?section=users&delete_user=<?php echo $user['id']; ?>" onclick="return confirm('کاربر حذف شود؟');">
                                حذف
                            </a>
                            <a class="btn btn-sm btn-outline-info mt-1" href="?section=users&toggle_role=<?php echo $user['id']; ?>">
                                <?php echo strtolower($user['role'])==='admin' ? 'تبدیل به کاربر' : 'تبدیل به ادمین'; ?>
                            </a>
                        </td>
                    </tr>
                    <div class="modal fade" id="editUser<?php echo $user['id']; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">ویرایش کاربر</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="action" value="update">
                                    <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                    <div class="modal-body">
                                        <div class="mb-3 text-center">
                                            <img src="../<?php echo $user['image']; ?>?v=<?php echo time(); ?>" style="width:70px;height:70px;object-fit:cover" class="rounded-circle mb-2">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">نام</label>
                                            <input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">نام کاربری</label>
                                            <input type="text" name="username" class="form-control" value="<?php echo $user['username']; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">ایمیل</label>
                                            <input type="email" name="email" class="form-control" value="<?php echo $user['email']; ?>">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">رمز عبور جدید (در صورت تغییر)</label>
                                            <input type="text" name="password" class="form-control">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">نقش</label>
                                            <select name="role" class="form-control">
                                                <option value="user" <?php echo strtolower($user['role'])==='user' ? 'selected' : ''; ?>>کاربر معمولی</option>
                                                <option value="admin" <?php echo strtolower($user['role'])==='admin' ? 'selected' : ''; ?>>ادمین</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">وضعیت</label>
                                            <select name="status" class="form-control">
                                                <option value="1" <?php echo (int)$user['status']===1 ? 'selected' : ''; ?>>فعال</option>
                                                <option value="0" <?php echo (int)$user['status']===0 ? 'selected' : ''; ?>>غیرفعال</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">عکس جدید (در صورت تغییر)</label>
                                            <input type="file" name="user_image" class="form-control" accept=".jpg,.jpeg,.png">
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary">ذخیره</button>
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">بستن</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <nav>
            <ul class="pagination">
                <li class="page-item <?php echo $currentPage<=1 ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?section=users&page=<?php echo $currentPage<=1 ? 1 : $currentPage-1; ?>&search=<?php echo $userSearchKeyword; ?>&status=<?php echo $userStatusFilter; ?>">قبلی</a>
                </li>
                <?php for ($pageIndex=1; $pageIndex<=$totalPages; $pageIndex++): ?>
                <li class="page-item <?php echo $currentPage===$pageIndex ? 'active' : ''; ?>">
                    <a class="page-link" href="?section=users&page=<?php echo $pageIndex; ?>&search=<?php echo $userSearchKeyword; ?>&status=<?php echo $userStatusFilter; ?>"><?php echo $pageIndex; ?></a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?php echo $currentPage>=$totalPages ? 'disabled' : ''; ?>">
                    <a class="page-link" href="?section=users&page=<?php echo $currentPage>=$totalPages ? $totalPages : $currentPage+1; ?>&search=<?php echo $userSearchKeyword; ?>&status=<?php echo $userStatusFilter; ?>">بعدی</a>
                </li>
            </ul>
        </nav>
    </div>
</div>
