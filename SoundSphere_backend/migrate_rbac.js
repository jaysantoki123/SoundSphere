import db from './utilities/connection.js';

async function migrateRBAC() {
    console.log('🚀 Starting RBAC Database Migration...\n');

    try {
        // 1. Create Permissions Table
        console.log('[1/4] Creating permissions tables...');
        await db.query(`
            CREATE TABLE IF NOT EXISTS permissions (
                permission_id INT PRIMARY KEY AUTO_INCREMENT,
                permission_name VARCHAR(100) UNIQUE NOT NULL,
                permission_slug VARCHAR(100) UNIQUE NOT NULL,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        `);

        // 2. Create Role Permissions Table
        await db.query(`
            CREATE TABLE IF NOT EXISTS role_permissions (
                account_type ENUM('listener', 'artist', 'admin') NOT NULL,
                permission_id INT NOT NULL,
                PRIMARY KEY (account_type, permission_id),
                FOREIGN KEY (permission_id) REFERENCES permissions(permission_id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        `);

        // 3. Clear and Reset Permissions (to avoid duplicates during repeat runs)
        console.log('[2/4] Initializing permission data...');
        await db.query('SET FOREIGN_KEY_CHECKS = 0');
        await db.query('TRUNCATE role_permissions');
        await db.query('TRUNCATE permissions');
        await db.query('SET FOREIGN_KEY_CHECKS = 1');

        await db.query(`
            INSERT INTO permissions (permission_name, permission_slug) VALUES
            ('Upload Music', 'music.upload'),
            ('Manage Songs', 'music.manage'),
            ('View Analytics', 'analytics.view'),
            ('Manage Users', 'users.manage'),
            ('Payout Access', 'financial.payout'),
            ('Global Settings', 'admin.settings')
        `);

        // 4. Map Roles to Permissions
        console.log('[3/4] Mapping roles to permissions...');
        await db.query(`
            INSERT INTO role_permissions (account_type, permission_id) 
            SELECT 'admin', permission_id FROM permissions
        `);

        await db.query(`
            INSERT INTO role_permissions (account_type, permission_id) 
            SELECT 'artist', permission_id FROM permissions 
            WHERE permission_slug IN ('music.upload', 'analytics.view', 'financial.payout')
        `);

        console.log('[4/4] Updating site branding...');
        await db.query("UPDATE site_settings SET setting_value = 'SoundSphere' WHERE setting_key = 'site_name'");

        console.log('\n✅ RBAC Database Changes Applied Successfully!');
        process.exit(0);
    } catch (error) {
        console.error('\n❌ Migration Failed:', error.message);
        process.exit(1);
    }
}

migrateRBAC();
