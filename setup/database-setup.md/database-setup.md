# Database Server Setup (MariaDB)

## Objective

Set up MariaDB to store application data and allow remote access from web server.

---

## 1. Install MariaDB

```bash
sudo apt update
sudo apt install mariadb-server -y
```

---

## 2. Start Service

```bash
sudo systemctl start mariadb
sudo systemctl enable mariadb
```

---

## 3. Secure Installation

```bash
sudo mysql_secure_installation
```

---

## 4. Access Database

```bash
sudo mysql
```

---

## 5. Create Database and User

```sql
CREATE DATABASE company_db;

CREATE USER 'webuser'@'192.168.1.21' IDENTIFIED BY 'password';

GRANT ALL PRIVILEGES ON company_db.* TO 'webuser'@'192.168.1.21';

FLUSH PRIVILEGES;
```

---

## 6. Allow Remote Connections

Edit:

```bash
sudo nano /etc/mysql/mariadb.conf.d/50-server.cnf
```

Change:

```conf
bind-address = 0.0.0.0
```

Restart:

```bash
sudo systemctl restart mariadb
```

---

## 7. Test Connection from Web Server

```bash
mysql -u webuser -p -h 192.168.1.23
```

---

## 8. Export Database

```bash
sudo mysqldump company_db > /tmp/schema.sql
```

---

## 9. Notes

* Database listens on port 3306
* User permissions restrict access
* Used by web server via PHP connection

