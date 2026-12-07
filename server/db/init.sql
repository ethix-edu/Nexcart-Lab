-- ============================================================
-- NexCart — schema + seed data
-- This whole file is INTENTIONALLY insecure. It exists to teach,
-- not to be copied into a real product. See README for the map
-- of which table/column backs which OWASP Top 10 (2021) category.
-- ============================================================

CREATE DATABASE IF NOT EXISTS nexcart;
USE nexcart;

-- ---------- customers (A02: weak/plaintext-adjacent storage) ----------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_plaintext VARCHAR(100) NOT NULL,   -- A02: never do this in real life
    phone VARCHAR(30),
    shipping_address VARCHAR(255),
    card_last_four VARCHAR(4),                   -- A02: sensitive data kept around for "convenience"
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (full_name, email, password_plaintext, phone, shipping_address, card_last_four) VALUES
('Priya Nair', 'priya.nair@example.com', 'Sunshine88', '+94 71 234 5678', '14 Galle Rd, Colombo', '4821'),
('Daniel Osei', 'daniel.osei@example.com', 'football7', '+233 24 555 1122', '9 Oxford St, Accra', '1190'),
('Mei Lin Tan', 'mei.tan@example.com', 'iloveyou2', '+65 8123 4567', '22 Orchard Rd, Singapore', '7734'),
('Carlos Ibarra', 'carlos.ibarra@example.com', 'elpibe10', '+54 11 4555 2233', 'Av. Corrientes 500, Buenos Aires', '2290'),
('Aisha Rahman', 'aisha.rahman@example.com', 'bluebird19', '+880 1711 223344', '5 Gulshan Ave, Dhaka', '6602'),
('Tom Fletcher', 'tom.fletcher@example.com', 'liverpool1', '+44 7700 900123', '18 Baker St, London', '9981');

-- ---------- product catalog ----------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL
);
INSERT INTO categories (name) VALUES ('Laptops & Desktops'), ('Components'), ('Networking'), ('Peripherals'), ('Managed Services'), ('Software Licenses');

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(120) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    short_desc VARCHAR(200),
    long_desc TEXT,
    specs TEXT,
    accent VARCHAR(7) DEFAULT '#3DD9C4',
    stock INT DEFAULT 25,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

INSERT INTO products (category_id, name, price, short_desc, long_desc, specs, accent, stock) VALUES
(1, 'Forge 14 DevBook', 1849.00, 'Fanless 14" workstation laptop for engineers on the move.', 'The Forge 14 is built for people who compile things for a living. A fanless magnesium chassis keeps it silent under full load, and the 99Wh battery survives a full day of builds and video calls.', '14.5" 2880x1800 120Hz | Ryzen 9 8945HX | 32GB LPDDR5 | 1TB NVMe Gen4 | 99Wh battery', '#3DD9C4', 14),
(1, 'Nimbus Tower R7', 2399.00, 'Quiet mid-tower desktop tuned for local LLM inference and CAD.', 'Three low-RPM fans, a tempered glass side panel, and enough GPU headroom to run a 70B model locally without the room sounding like an airport.', 'RTX 4080 Super 16GB | Ryzen 9 7950X | 64GB DDR5 | 2TB NVMe + 4TB HDD | 850W Platinum PSU', '#7C5CFF', 9),
(2, 'Vector GPU RX-9800', 1099.00, '24GB GDDR6 graphics card for rendering and ML workloads.', 'Built around a custom triple-fan shroud with a swappable thermal pad kit, so it stays serviceable years after the warranty ends — the way hardware used to be.', '24GB GDDR6 | 2.6GHz boost | PCIe 5.0 x16 | 3x DisplayPort 2.1, 1x HDMI 2.1', '#FF8A3D', 21),
(2, 'Quanta NVMe 2TB Pro', 189.00, 'Gen5 NVMe SSD rated for 3 full drive writes per day.', 'Enterprise-grade NAND binning in a consumer form factor. Includes a graphene heat spreader so it will not throttle during sustained writes.', '2TB | PCIe Gen5 x4 | 12,400 MB/s read | 3 DWPD endurance | 5yr warranty', '#3DD9C4', 60),
(2, 'Helix 850W Platinum PSU', 159.00, 'Fully modular power supply, whisper quiet below 40% load.', 'Fanless until 40% load, then a single near-silent 120mm fan takes over. 10-year warranty because we expect it to outlive two builds.', '850W | 80+ Platinum | Fully modular | Zero-RPM mode | 10yr warranty', '#7C5CFF', 33),
(3, 'Meshline AX6 Router', 229.00, 'Mesh-ready Wi-Fi 6 router for small offices and studios.', 'Three of these cover most small offices without a single dead zone, and the admin app does not try to sell you a cloud subscription to use basic features.', 'Wi-Fi 6 AX5400 | 8x Gigabit LAN | 2.5G WAN | Mesh (up to 6 nodes) | OpenWRT-friendly', '#3DD9C4', 40),
(3, 'LinkFabric 24-Port Switch', 349.00, 'Managed L2+ switch with PoE+ for camera and AP deployments.', 'A managed switch that does not need a cloud account to configure — SSH or the local web UI, your choice.', '24x 1G PoE+ ports | 4x 10G SFP+ uplinks | 370W PoE budget | VLAN + LACP support', '#FF8A3D', 17),
(4, 'Keystroke TKL Mechanical', 139.00, 'Hot-swappable tenkeyless keyboard, built to be repaired, not replaced.', 'Every switch, stabilizer and keycap is a standard part you can buy separately in five years. No glue anywhere in this keyboard.', 'Hot-swap sockets | Gasket mount | USB-C detachable cable | South-facing RGB', '#7C5CFF', 48),
(4, 'Aperture 27" 4K Monitor', 479.00, '27" 4K IPS monitor calibrated at the factory to Delta E < 2.', 'Ships with its individual calibration report in the box, and a hardware KVM switch so two machines can share it without a software layer in between.', '27" 4K IPS | 144Hz | HDR600 | Factory calibrated | Built-in KVM', '#3DD9C4', 22),
(5, 'Managed Cloud Hosting — Starter', 79.00, 'Monthly managed hosting with backups and patching included.', 'We run the servers, you run the business. Weekly patching, nightly backups, and a human being who answers the phone during an incident.', '2 vCPU | 4GB RAM | 80GB NVMe | Daily backups | 24/7 on-call response', '#7C5CFF', 999),
(5, 'IT Support Retainer — SMB', 349.00, 'Monthly on-call IT support retainer for teams under 50 people.', 'Unlimited remote tickets, a quarterly on-site visit, and a dedicated Slack channel with our engineers instead of a ticket queue.', 'Unlimited remote support | 1 on-site visit / quarter | 4hr SLA | Dedicated Slack channel', '#FF8A3D', 999),
(6, 'DevSuite Pro License (5 seats)', 499.00, 'Annual license covering IDE, profiler and CI minutes for a 5-person team.', 'One license, five seats, no per-seat upsell emails. Includes 2,000 CI minutes/month pooled across the team.', '5 seats | Annual license | 2,000 pooled CI minutes/mo | Priority support', '#3DD9C4', 999);

-- ---------- orders (A01: IDOR target — order IDs are sequential & unchecked) ----------
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(30) DEFAULT 'Processing',
    placed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
INSERT INTO orders (user_id, total, status) VALUES
(1, 1849.00, 'Shipped'), (2, 1099.00, 'Processing'), (3, 2578.00, 'Delivered'),
(4, 159.00, 'Delivered'), (5, 479.00, 'Processing'), (6, 349.00, 'Shipped');

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);
INSERT INTO order_items (order_id, product_id, quantity) VALUES
(1,1,1), (2,3,1), (3,2,1), (3,4,2), (4,5,1), (5,9,1), (6,11,1);

-- ---------- NexCart store admin (A03: SQL injection target) ----------
-- The login query in admin/login.php concatenates these directly into SQL.
CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password_md5 VARCHAR(32) NOT NULL   -- A02: fast, unsalted hash
);
-- username: storeadmin / password: StoreAdmin!2023 (md5 below) — crackable,
-- but you don't even need the password: the login query is injectable.
INSERT INTO admins (username, password_md5) VALUES ('storeadmin', MD5('StoreAdmin!2023'));

-- ---------- hidden out-of-band ops console account ----------
-- This is the account whose username+hash leak via the file the webshell
-- reads (/var/www/secret/.hidden_admin_notice). Matches that file exactly.
CREATE TABLE hidden_admin_accounts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_sha1 VARCHAR(40) NOT NULL
);
-- username: root_ops / password: password123 (yes — crackable with rockyou.txt)
INSERT INTO hidden_admin_accounts (username, password_sha1) VALUES ('root_ops', SHA1('password123'));

-- ---------- hidden panel: "who else is logged in" (A07 / A09) ----------
CREATE TABLE hidden_admin_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    device_label VARCHAR(100),
    ip_address VARCHAR(45),
    user_agent VARCHAR(200),
    login_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_seen TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO hidden_admin_sessions (device_label, ip_address, user_agent, login_time, last_seen) VALUES
('WIN-OPS-02 (Infra desk)', '10.20.4.17', 'Windows NT 10.0 / Chrome 118', NOW() - INTERVAL 3 DAY, NOW() - INTERVAL 11 MINUTE),
('mbp-dennis.local', '10.20.4.91', 'Macintosh / Safari 17', NOW() - INTERVAL 1 DAY, NOW() - INTERVAL 48 MINUTE);

-- ---------- hidden panel: server log viewer (A09 Logging & Monitoring) ----------
CREATE TABLE hidden_admin_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ts TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actor VARCHAR(50),
    action VARCHAR(255)
);
INSERT INTO hidden_admin_logs (ts, actor, action) VALUES
(NOW() - INTERVAL 9 DAY,  'root_ops',   'Rotated TLS certificate on edge proxy'),
(NOW() - INTERVAL 8 DAY,  'system',     'Nightly backup completed (2.1GB)'),
(NOW() - INTERVAL 6 DAY,  'root_ops',   'Patched MySQL minor version 8.0.33 -> 8.0.35'),
(NOW() - INTERVAL 5 DAY,  'dennis.k',   'Reviewed storeadmin audit log, no action needed'),
(NOW() - INTERVAL 4 DAY,  'system',     'Nightly backup completed (2.2GB)'),
(NOW() - INTERVAL 3 DAY,  'root_ops',   'Logged in from 10.20.4.17'),
(NOW() - INTERVAL 2 DAY,  'system',     'Disk usage check: /var 41% used'),
(NOW() - INTERVAL 1 DAY,  'dennis.k',   'Logged in from 10.20.4.91'),
(NOW() - INTERVAL 10 HOUR,'system',     'Nightly backup completed (2.2GB)'),
(NOW() - INTERVAL 3 HOUR, 'storeadmin', 'Updated product: Aperture 27" 4K Monitor'),
(NOW() - INTERVAL 40 MINUTE, 'system',  'New file written under /admin/uploads/ (unreviewed)');

-- ---------- simple key/value settings (backs the hidden panel's logging toggle) ----------
CREATE TABLE app_settings (
    setting_key VARCHAR(50) PRIMARY KEY,
    value VARCHAR(100)
);
INSERT INTO app_settings (setting_key, value) VALUES ('logging_enabled', '1');

-- ---------- a "settings" row the SSRF-reachable internal endpoint uses ----------
CREATE TABLE internal_notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    note TEXT
);
INSERT INTO internal_notes (note) VALUES
('Reminder: the legacy ops console at /sysop-9f3a-panel/ is only supposed to be reachable from localhost. The nginx ACL for that got removed during the Oct migration and nobody re-added it. — infra team');
