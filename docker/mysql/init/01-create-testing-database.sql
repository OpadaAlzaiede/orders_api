-- Runs once, on first start of an empty mysql-data volume.
-- A separate database for tests, so RefreshDatabase never wipes dev data.
CREATE DATABASE IF NOT EXISTS order_api_testing;
GRANT ALL PRIVILEGES ON order_api_testing.* TO 'order_api'@'%';
