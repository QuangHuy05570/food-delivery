<?php include '../includes/header.php'; ?>

<div class="container" style="margin-top:140px;max-width:400px;">
    <div style="background:#fff;padding:2.5rem 2rem 2rem 2rem;border-radius:18px;box-shadow:0 8px 32px rgba(0,0,0,0.12);">
        <h2 class="text-center" style="margin-bottom:2rem;color:#e74c3c;font-weight:700;">Đăng ký</h2>
        <?php if(isset($_SESSION['register_error'])): ?>
            <div style="background:#ffeaea;color:#e74c3c;padding:10px 16px;border-radius:8px;margin-bottom:1rem;text-align:center;font-weight:500;">
                <?php echo $_SESSION['register_error']; unset($_SESSION['register_error']); ?>
            </div>
        <?php endif; ?>
        <form action="../actions/register.php" method="POST" autocomplete="off">
            <div class="form-group">
                <label for="username">Tên đăng nhập</label>
                <div style="position:relative;">
                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#e74c3c;">
                        <i class="fas fa-user"></i>
                    </span>
                    <input type="text" id="username" name="username" class="form-control" required placeholder="Nhập tên đăng nhập" style="padding-left:38px;">
                </div>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <div style="position:relative;">
                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#e74c3c;">
                        <i class="fas fa-envelope"></i>
                    </span>
                    <input type="email" id="email" name="email" class="form-control" required placeholder="Nhập email" style="padding-left:38px;">
                </div>
            </div>
            <div class="form-group">
                <label for="phone">Số điện thoại</label>
                <div style="position:relative;">
                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#e74c3c;">
                        <i class="fas fa-phone"></i>
                    </span>
                    <input type="text" id="phone" name="phone" class="form-control" required placeholder="Nhập số điện thoại" style="padding-left:38px;">
                </div>
            </div>
            <div class="form-group">
                <label for="address">Địa chỉ</label>
                <div style="position:relative;">
                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#e74c3c;">
                        <i class="fas fa-map-marker-alt"></i>
                    </span>
                    <input type="text" id="address" name="address" class="form-control" required placeholder="Nhập địa chỉ" style="padding-left:38px;">
                </div>
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu</label>
                <div style="position:relative;">
                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#e74c3c;">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" id="password" name="password" class="form-control" required placeholder="Nhập mật khẩu" style="padding-left:38px;">
                </div>
            </div>
            <div class="form-group">
                <label for="confirm_password">Nhập lại mật khẩu</label>
                <div style="position:relative;">
                    <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#e74c3c;">
                        <i class="fas fa-lock"></i>
                    </span>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" required placeholder="Nhập lại mật khẩu" style="padding-left:38px;">
                </div>
            </div>
            <div class="form-group" style="margin-bottom:1rem;">
                <button type="submit" class="btn btn-primary w-100" style="width:100%;font-size:1.1rem;">Đăng ký</button>
            </div>
            <div class="text-center">
                <span>Đã có tài khoản? <a href="login.php" style="color:#e74c3c;font-weight:500;">Đăng nhập</a></span>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
