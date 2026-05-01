# Web Server Setup (Nginx/Apache + PHP)

## Objective

Deploy a web server that serves a PHP application and connects to a remote MariaDB database.

---

## 1. Install Web Server and PHP

For Nginx:

```bash
sudo apt update
sudo apt install nginx php-fpm php-mysql -y
```

For Apache:

```bash
sudo apt install apache2 php libapache2-mod-php php-mysql -y
```

---

## 2. Start and Enable Service

```bash
sudo systemctl start nginx
sudo systemctl enable nginx
```

---

## 3. Deploy Application

Place PHP file:

```bash
sudo nano /var/www/html/index.php
```

Example:

```php
<?php
$conn = new mysqli("192.168.1.23", "webuser", "password", "dbname");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM your_table");

while($row = $result->fetch_assoc()) {
    echo $row['name'] . "<br>";
}
?>
```

---

## 4. Set Permissions

```bash
sudo chmod -R 755 /var/www/html
```

---

## 5. Test Web Server

Open in browser:

```bash
http://192.168.1.21
```

---

## 6. Notes

* Web server handles HTTP requests
* PHP executes server-side logic
* Connects to database using IP and credentials

