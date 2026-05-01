# DNS + Web + Database Infrastructure (3-Tier Architecture)

##  Overview

This project demonstrates a **3-tier architecture** built using Linux-based virtual machines. It simulates a real-world infrastructure where:

* A DNS server resolves internal domain names
* A web server handles HTTP requests and executes PHP
* A MariaDB database provides backend data

The system is designed to showcase **service integration, networking, and backend connectivity**.

---

##  Architecture

![Architecture](architecture/architecture.png)

### Components

| Layer      | Service      | IP Address   | Description             |
| ---------- | ------------ | ------------ | ----------------------- |
| DNS        | BIND         | 192.168.1.20 | Resolves domain names   |
| Web Server | Nginx/Apache | 192.168.1.21 | Hosts PHP application   |
| Database   | MariaDB      | 192.168.1.23 | Stores application data |

---

##  Domain Configuration

```text
company.local
```

### DNS Records

| Hostname          | IP Address   |
| ----------------- | ------------ |
| dns.company.local | 192.168.1.20 |
| web.company.local | 192.168.1.21 |
| db.company.local  | 192.168.1.23 |

---

##  Request Flow

```text
1. Client requests: http://web.company.local
2. DNS server resolves domain → 192.168.1.21
3. Web server receives HTTP request
4. PHP application executes
5. PHP connects to MariaDB (192.168.1.23)
6. Database returns data
7. Web server sends response to client
```

---

##  Tech Stack

* **DNS:** BIND
* **Web Server:** Nginx / Apache
* **Backend:** PHP
* **Database:** MariaDB
* **OS:** Linux (Ubuntu / Rocky Linux)
* **Networking:** TCP/IP, DNS, HTTP

---

## Project Structure

```text
dns-web-db-infrastructure/
│
├── dns/
│   ├── named.conf
│   └── company.local.db
│
├── web/
│   └── index.php
│
├── database/
│   └── schema.sql
│
├── setup/
│   ├── dns-setup.md
│   ├── web-setup.md
│   └── db-setup.md
│
├── architecture/
│   └── architecture.png
│
└── README.md
```

---

##  Setup Instructions

Detailed setup steps are available in the `setup/` directory:

* DNS setup → `setup/dns-setup.md`
* Web server setup → `setup/web-setup.md`
* Database setup → `setup/db-setup.md`

---

##  Testing & Verification

### DNS Resolution

```bash
nslookup web.company.local
```

### Web Access

```bash
http://web.company.local
```

### Database Connection

```bash
mysql -u webuser -p -h 192.168.1.23
```

---

##  Failure Scenarios (Understanding System Behavior)

| Component Failure | Impact                |
| ----------------- | --------------------- |
| DNS down          | Domain cannot resolve |
| Web server down   | Site inaccessible     |
| Database down     | Data not displayed    |
| PHP misconfigured | Application errors    |

---
##  Key Learnings

* DNS configuration and zone management
* Multi-tier architecture design
* Service-to-service communication
* Database connectivity from application layer
* Linux system configuration and debugging
* Networking fundamentals (DNS, HTTP, ports)

---

## Future Improvements

* Containerization using Docker
* Load balancing using HAProxy
* Monitoring with Prometheus and Grafana
* CI/CD pipeline integration

---

##  Author

Lokesh Singh
GitHub: https://github.com/lokisingh121

---

##  Note

This project is built in a controlled lab environment for learning and demonstration purposes. Sensitive credentials have been removed or replaced.

---
