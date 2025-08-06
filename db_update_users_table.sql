-- Check if password column exists in users table
SET @columnExists = 0;
SELECT COUNT(*) INTO @columnExists 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = DATABASE() 
AND TABLE_NAME = 'users' 
AND COLUMN_NAME = 'password';

-- Add password column if it doesn't exist
SET @alterTableSQL = IF(@columnExists = 0, 
    'ALTER TABLE users ADD COLUMN password VARCHAR(255) NOT NULL AFTER email',
    'SELECT "Password column already exists" AS message');

PREPARE alterTableStmt FROM @alterTableSQL;
EXECUTE alterTableStmt;
DEALLOCATE PREPARE alterTableStmt;

-- Create a test user with password 'admin123' if no users exist
INSERT INTO users (name, email, password, created_at)
SELECT 'Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NOW()
FROM dual
WHERE NOT EXISTS (SELECT 1 FROM users LIMIT 1);

-- Display the updated table structure
DESCRIBE users;

-- Display users (without showing full password hashes)
SELECT id, name, email, 
       CONCAT(LEFT(password, 10), '...') AS password_preview, 
       created_at 
FROM users;
