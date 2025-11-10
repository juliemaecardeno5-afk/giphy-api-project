<form class="auth-form" method="POST">
    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
    <input type="hidden" name="action" value="<?php echo isset($_GET['login']) ? 'login' : 'register'; ?>">
    
    <?php if (isset($_GET['register'])): ?>
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" 
                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                   placeholder="Enter your email" required>
        </div>
    <?php endif; ?>
    
    <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" 
               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
               placeholder="Choose a username (3-20 characters, letters, numbers, _)" 
               pattern="[a-zA-Z0-9_]{3,20}" required>
    </div>
    
    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" 
               placeholder="Minimum 8 characters with uppercase, lowercase, number, and symbol" 
               minlength="8" required>
        <small style="color: var(--giphy-text-secondary); font-size: 0.8rem;">
            Must include: uppercase, lowercase, number, and special character
        </small>
    </div>
    
    <button type="submit" class="btn btn-primary">
        <?php echo isset($_GET['login']) ? 'Login' : 'Create Account'; ?>
    </button>
</form>