-- Source
-- https://dzone.com/articles/multiple-mysql-databases-with-one-mysql-container

-- # Create second_db database if it doesn't exist
DROP DATABASE IF EXISTS rta;
CREATE DATABASE IF NOT EXISTS rta;

-- # Grant all privilidges on second_db to org_user
GRANT ALL PRIVILEGES ON rta.* TO 'rta'@'%';
