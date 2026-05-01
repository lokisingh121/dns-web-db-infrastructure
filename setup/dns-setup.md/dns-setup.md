# DNS Server Setup (BIND)

## Objective

Configure a DNS server to resolve internal domain `company.local` to corresponding VM IP addresses.

---

## 1. Install DNS Server

```bash
sudo apt update
sudo apt install bind9 -y
```

---

## 2. Configure Named Configuration

Edit:

```bash
sudo nano /etc/named.conf.local
```

Add:

```conf
zone "company.local" {
    type master;
    file "/var/named/company.local.db";
};
```

---

## 3. Create Zone File

```bash
sudo nano /var/named/company.local.db
```

Add:

```conf
$TTL 86400
@   IN  SOA dns.company.local. root.company.local. (
        20240601
        3600
        1800
        604800
        86400
)

@       IN  NS  dns.company.local.
dns     IN  A   192.168.1.20
web     IN  A   192.168.1.21
db      IN  A   192.168.1.23
employee IN A   192.168.1.21
```

---

## 4. Restart DNS Service

```bash
sudo systemctl restart bind9
sudo systemctl enable bind9
```

---

## 5. Test DNS Resolution

```bash
nslookup web.company.local 192.168.1.20
```

Expected:

* Resolves to `192.168.1.21`

---

## 6. Notes

* DNS server listens on port 53
* Zone file maps domain names to IP addresses
* Used for internal network resolution

